<?php

namespace Tests\Feature;

use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PickupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Mail::fake();
        Storage::fake('local');
    }

    private function book(string $method = ServiceOrder::PICKUP): ServiceOrder
    {
        $response = $this->postJson(route('booking.store'), [
            'device_type' => 'Laptop', 'device_brand' => 'Asus', 'device_model' => 'A1',
            'issue_chronology' => 'Tidak menyala', 'delivery_method' => $method,
            'customer_name' => 'Pelanggan', 'customer_phone' => '081234567890',
            'pickup_address' => 'Jalan Contoh 35',
        ])->assertSuccessful();
        $this->flushSession();

        return ServiceOrder::byTicketNumber($response->json('ticket_no'))->firstOrFail();
    }

    private function staff(string $role = 'technician'): User
    {
        return User::factory()->create(['role' => $role, 'is_active' => true]);
    }

    public function test_pickup_from_booking_through_customer_confirmation_and_workshop_receipt(): void
    {
        $admin = $this->staff('admin');
        $tech = $this->staff();
        $other = $this->staff();
        $order = $this->book();
        $ticket = $order->ticket_no;
        $panel = route('user.panel', ['ticket' => $ticket]);
        $assign = route('admin.assign.technician', $ticket);
        $depart = route('teknisi.pickups.update', [$ticket, 'depart']);
        $collect = route('teknisi.pickups.update', [$ticket, 'collect']);
        $receive = route('admin.pickups.update', [$ticket, 'receive']);
        $confirm = route('user.pickup.confirm', $ticket);
        $this->get($panel)->assertOk()->assertSee('Menunggu penjemputan')
            ->assertDontSee('Jalan Contoh 35')->assertDontSee('Total Tagihan')->assertDontSee('TERJAMIN');
        $this->actingAs($admin)->get(route('admin.pickups'))->assertOk()->assertSee($ticket)->assertSee('Jalan Contoh 35');
        $this->postJson($assign, ['technician_id' => $admin->id])->assertUnprocessable();
        $this->postJson($assign, ['technician_id' => $tech->id])->assertSuccessful();
        $this->assertSame('Booking', $order->fresh()->order_status);
        $this->get($panel)->assertSee('Teknisi ditugaskan')->assertSee($tech->name);
        $this->get(route('admin.meja-kerja', $ticket))->assertRedirect(route('admin.pickups', ['ticket' => $ticket]));
        $this->postJson($receive)->assertUnprocessable();
        $this->postJson(route('admin.diagnosis.save', $ticket))->assertJsonPath('message', 'Perangkat belum tiba di workshop.');
        $this->postJson(route('user.approve', $ticket), ['security_pin' => $order->security_pin])->assertUnprocessable();
        $this->actingAs($other)->get(route('teknisi.pickups'))->assertDontSee($ticket);
        $this->postJson($depart)->assertNotFound();
        $this->actingAs($tech)->get(route('teknisi.pickups'))->assertOk()->assertSee('Mulai penjemputan')->assertSee('Google Maps')->assertSee('wa.me/6281234567890');
        $this->postJson($collect)->assertUnprocessable();
        $this->post($depart)->assertRedirect();
        $this->get($panel)->assertSee('Menuju lokasi pelanggan');
        $this->postJson($depart)->assertUnprocessable();
        $this->postJson($confirm)->assertUnprocessable();
        $this->actingAs($admin)->postJson($assign, ['technician_id' => $other->id])->assertUnprocessable();
        $this->actingAs($tech)->postJson($collect, ['photo' => UploadedFile::fake()->create('invalid.txt')])->assertUnprocessable();
        $this->post($collect, ['photo' => UploadedFile::fake()->image('bukti.jpg')])->assertRedirect();
        $pickup = $order->fresh()->pickup;
        Storage::disk('local')->assertExists($pickup->photo_path);
        $this->get(route('teknisi.pickups.photo', $ticket))->assertOk();
        $this->actingAs($other)->get(route('teknisi.pickups.photo', $ticket))->assertNotFound();
        $this->get($panel)->assertSee('Perangkat dijemput')->assertSee('PIN tiket')->assertDontSee($pickup->photo_path);
        $this->postJson($confirm, ['security_pin' => 'xxxx'])->assertUnprocessable();
        $this->assertNull($pickup->fresh()->customer_confirmed_at);
        $this->post($confirm, ['security_pin' => $order->security_pin])->assertRedirect($panel);
        $this->assertNotNull($pickup->fresh()->customer_confirmed_at);
        $this->assertSame('Booking', $order->fresh()->order_status);
        $this->actingAs($admin)->get(route('admin.pickups'))->assertSee('Terima di workshop');
        $this->post($receive)->assertRedirect(route('admin.meja-kerja', $ticket));
        $this->assertSame('Di Workshop', $order->fresh()->order_status);
        $this->assertSame($admin->id, $pickup->fresh()->received_by);
        $this->get(route('admin.pickups'))->assertDontSee($ticket);
        $this->get(route('admin.pickups', ['filter' => 'received']))->assertSee($ticket);
        $this->get($panel)->assertOk()->assertSee('Tiba di workshop')->assertSee('Diagnosis dan estimasi biaya');
        $this->postJson($receive)->assertUnprocessable();
        $this->assertSame(1, $order->statusHistories()->where('status_to', 'Di Workshop')->count());
    }

    public function test_self_delivery_skips_pickup_and_address_is_required_for_collection(): void
    {
        $this->postJson(route('booking.store'), ['delivery_method' => ServiceOrder::PICKUP])
            ->assertJsonValidationErrors('pickup_address');
        $order = $this->book('Diantar Sendiri');
        $this->assertNull($order->pickup_address);
        $tech = $this->staff();
        $this->actingAs($this->staff('admin'))->postJson(route('admin.assign.technician', $order->ticket_no),
            ['technician_id' => $tech->id])->assertSuccessful();
        $this->assertSame('Di Workshop', $order->fresh()->order_status);
        $this->actingAs($tech)->postJson(route('teknisi.pickups.update', [$order->ticket_no, 'depart']))->assertNotFound();
        $this->get(route('user.panel', ['ticket' => $order->ticket_no]))->assertOk()->assertDontSee('Penjemputan perangkat');
    }
}
