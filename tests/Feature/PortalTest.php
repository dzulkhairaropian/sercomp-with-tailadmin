<?php

namespace Tests\Feature;

use App\Models\PaymentMethod;
use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    public function createApplication()
    {
        $_ENV['SERCOMP_DOMAIN'] = 'sercomp.test';
        try {
            return parent::createApplication();
        } finally {
            unset($_ENV['SERCOMP_DOMAIN']);
        }
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['database.connections.demo.database' => ':memory:']);
    }

    public function test_domains_limit_routes_and_generate_links(): void
    {
        $this->get('https://sercomp.test/')->assertOk()->assertSee('https://customer.sercomp.test/booking');
        $this->get('https://sercomp.test/booking')->assertNotFound();
        $this->get('https://customer.sercomp.test/')->assertOk();
        $this->get('https://customer.sercomp.test/booking')->assertOk();
        $this->get('https://customer.sercomp.test/servis')->assertNotFound();
        $this->get('https://admin.sercomp.test/')->assertRedirect('https://admin.sercomp.test/login');
        $this->get('https://teknisi.sercomp.test/')->assertRedirect('https://teknisi.sercomp.test/login');
        $this->get('https://teknisi.sercomp.test/kasir')->assertNotFound();
        $this->postJson('https://customer.sercomp.test/user-panel/SC-1/pay-qris')->assertNotFound();
        $this->postJson('https://teknisi.sercomp.test/meja-kerja/SC-1/trigger-sla')->assertNotFound();
        $this->get('https://admin.sercomp.test/login')->assertOk()->assertDontSee('admin123')->assertDontSee('teknisi123');
    }

    public function test_admin_cannot_sign_in_through_technician_portal(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $credentials = ['tech_id' => $user->email, 'password' => 'password'];
        $this->post('https://teknisi.sercomp.test/login', $credentials)->assertSessionHasErrors('tech_id');
        $this->assertGuest();
        $this->post('https://admin.sercomp.test/login', $credentials)->assertRedirect('https://admin.sercomp.test');
        $this->get('https://admin.sercomp.test/')->assertOk()->assertSee('https://admin.sercomp.test/logout');
        $this->get('https://teknisi.sercomp.test/')->assertForbidden();
        $this->post('https://admin.sercomp.test/logout')->assertRedirect('https://admin.sercomp.test/login');
        $this->assertGuest();
    }

    public function test_technician_only_sees_assigned_orders(): void
    {
        $this->seed();
        $user = User::where('role', 'technician')->firstOrFail();
        $other = ServiceOrder::where('technician_id', '!=', $user->id)->firstOrFail();
        $this->post('https://teknisi.sercomp.test/login', ['tech_id' => $user->tech_code, 'password' => 'teknisi123'])
            ->assertRedirect('https://teknisi.sercomp.test/dashboard');
        $this->get('https://teknisi.sercomp.test/')->assertOk()->assertDontSee($other->ticket_no);
        $this->get('https://teknisi.sercomp.test/meja-kerja/'.$other->ticket_no)->assertNotFound();
        $this->get('https://admin.sercomp.test/')->assertForbidden();
        $this->get('https://customer.sercomp.test/')->assertDontSee($other->ticket_no);
    }

    public function test_approved_ticket_can_be_paid_at_the_cashier_without_demo_controls(): void
    {
        $this->seed();
        $order = ServiceOrder::where('order_status', 'Approval Biaya')->whereHas('diagnostic')->firstOrFail();
        $ticket = $order->ticket_no;
        $this->get("https://customer.sercomp.test/user-panel?ticket=$ticket")
            ->assertOk()->assertDontSee('simulatePaymentSuccess')->assertDontSee('"security_pin":', false);
        $this->postJson("https://customer.sercomp.test/user-panel/$ticket/approve", [
            'security_pin' => $order->security_pin,
        ])->assertSuccessful();
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        $this->get('https://admin.sercomp.test/kasir')->assertOk()->assertSee($ticket);
        $this->get("https://admin.sercomp.test/meja-kerja/$ticket")->assertOk()->assertDontSee('triggerSlaTimeout');
        $this->get("https://customer.sercomp.test/invoice?ticket=$ticket")->assertOk()->assertSee('Belum dibayar');
        Mail::fake();
        $method = PaymentMethod::whereIn('channel', ['cashier', 'both'])->firstOrFail();
        $this->postJson("https://admin.sercomp.test/kasir/$ticket/pay-cash", ['payment_method' => $method->name])
            ->assertSuccessful();
        $this->assertSame('Paid', $order->fresh()->invoice->payment_status);
        $this->postJson("https://admin.sercomp.test/kasir/$ticket/pay-cash", ['payment_method' => $method->name])
            ->assertUnprocessable();
        $this->get("https://customer.sercomp.test/invoice?ticket=$ticket")->assertOk()->assertSee('Lunas');
        $this->get("https://customer.sercomp.test/riwayat-transaksi?ticket=$ticket")->assertOk()->assertSee($method->name);
    }

    public function test_demo_reads_and_writes_only_its_own_data(): void
    {
        Mail::fake();
        $this->artisan('migrate', ['--database' => 'demo', '--seed' => true])->assertSuccessful();
        User::factory()->create(['role' => 'admin', 'email' => 'private@example.test']);
        $this->get('https://demo.sercomp.test/')->assertOk()
            ->assertSee('https://demo.sercomp.test/booking')->assertSee('budi@sercomp.id')
            ->assertDontSee('private@example.test')->assertDontSee('customer.sercomp.test');
        $this->get('https://demo.sercomp.test/admin/login')->assertOk()->assertSee('admin123')
            ->assertCookie(config('session.cookie').'_demo');
        $this->get('https://demo.sercomp.test/user-panel?ticket=SC-2026-9042')
            ->assertOk()->assertSee('simulatePaymentSuccess')->assertDontSee('customer.sercomp.test');
        $this->postJson('https://demo.sercomp.test/booking', [
            'device_type' => 'Laptop', 'device_brand' => 'Asus', 'device_model' => 'A1',
            'issue_chronology' => 'Tidak menyala', 'delivery_method' => 'Diantar Sendiri',
            'customer_name' => 'Test', 'customer_email' => 'demo@example.test', 'customer_phone' => '0800012345',
        ])->assertSuccessful()->assertJsonPath('redirect_url', fn ($url) => str_starts_with($url, 'https://demo.sercomp.test/user-panel?ticket='));
        $this->assertDatabaseHas('users', ['email' => 'demo@example.test'], 'demo');
        $this->assertSame('sqlite', DB::getDefaultConnection());
        $this->assertDatabaseCount('service_orders', 0);
        Mail::assertNothingSent();
    }

    public function test_demo_technician_can_receive_pickup_without_touching_live_data(): void
    {
        Storage::fake('local');
        $this->artisan('migrate', ['--database' => 'demo', '--seed' => true])->assertSuccessful();
        $host = 'https://demo.sercomp.test';
        $ticket = $this->postJson("$host/booking", [
            'device_type' => 'Laptop', 'device_brand' => 'Test', 'device_model' => 'Demo',
            'issue_chronology' => 'Layar mati', 'delivery_method' => ServiceOrder::PICKUP,
            'customer_name' => 'Pelanggan demo', 'customer_phone' => '0800012345',
            'pickup_address' => 'Jalan Demo 1',
        ])->assertSuccessful()->json('ticket_no');
        $tech = User::on('demo')->where('role', 'technician')->firstOrFail();
        $this->actingAs(User::on('demo')->where('role', 'admin')->firstOrFail())
            ->postJson("$host/admin/meja-kerja/$ticket/assign", ['technician_id' => $tech->id])->assertSuccessful();

        $queue = "$host/teknisi/penjemputan";
        $this->actingAs($tech)->get($queue)->assertOk()->assertSee("$queue/$ticket/depart");
        $this->post("$queue/$ticket/depart")->assertRedirect();
        $this->post("$queue/$ticket/collect", ['photo' => UploadedFile::fake()->image('tes.png')])->assertRedirect();
        $this->post("$queue/$ticket/receive")->assertRedirect("$host/teknisi/meja-kerja/$ticket");
        $this->get("$host/teknisi/meja-kerja/$ticket")->assertOk()->assertSee($ticket);
        $this->assertDatabaseHas('pickups', ['received_by' => $tech->id], 'demo');
        $this->assertDatabaseCount('pickups', 0);
        $this->assertDatabaseCount('service_orders', 0);
        $this->assertCount(1, Storage::disk('local')->files('demo/pickups'));
    }

    public function test_demo_does_not_fall_back_to_live_database(): void
    {
        config(['database.connections.demo.database' => database_path('nonexistent-demo.sqlite')]);
        $this->get('https://demo.sercomp.test/')->assertStatus(503);
    }
}
