<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PickupStatus;
use App\Http\Controllers\Controller;
use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class PickupController extends Controller
{
    private function orders(Request $request): Builder
    {
        return ServiceOrder::where('delivery_method', ServiceOrder::PICKUP)
            ->when($request->user()->role === 'technician',
                fn ($orders) => $orders->where('technician_id', $request->user()->id));
    }

    public function index(Request $request)
    {
        $request->validate(['ticket' => 'nullable|string|max:64']);
        $history = $request->query('filter') === 'received';
        $orders = $this->orders($request)->with(['customer', 'technician', 'pickup.technician']);

        if ($history) {
            $orders->whereHas('pickup', fn ($pickup) => $pickup->whereNotNull('received_at'))->latest('updated_at');
        } else {
            $orders->where('order_status', OrderStatus::Booking->value)->oldest();
        }

        if ($request->filled('ticket')) {
            $orders->byTicketNumber(trim($request->query('ticket')));
        }

        return view('admin.pickups', [
            'history' => $history,
            'orders' => $orders->paginate(12)->withQueryString(),
            'technicians' => ! $history && $request->user()->role === 'admin'
                ? User::where('role', 'technician')->where('is_active', true)->orderBy('name')->get()
                : collect(),
        ]);
    }

    public function update(Request $request, string $ticket, string $action)
    {
        $required = match ($action) {
            'depart' => PickupStatus::Assigned,
            'collect' => PickupStatus::Departed,
            'receive' => PickupStatus::Collected,
        };
        $photo = null;

        try {
            $message = DB::transaction(function () use ($request, $ticket, $required, &$photo) {
                $order = $this->orders($request)->byTicketNumber($ticket)->lockForUpdate()->firstOrFail();

                if ($order->pickupStatus() !== $required) {
                    throw ValidationException::withMessages(['pickup' => 'Status sudah berubah. Periksa kembali tahap penjemputan.']);
                }

                if ($required === PickupStatus::Assigned) {
                    $order->pickup()->create(['technician_id' => $request->user()->id, 'departed_at' => now()]);

                    return 'Teknisi berangkat ke lokasi pelanggan.';
                }

                if ($required === PickupStatus::Departed) {
                    $request->validate(['photo' => 'required|image|mimes:jpeg,png,webp|max:5120']);
                    $photo = $request->file('photo')->store(is_demo() ? 'demo/pickups' : 'pickups', 'local');
                    if (! $photo) {
                        throw ValidationException::withMessages(['photo' => 'Foto gagal disimpan. Silakan coba lagi.']);
                    }
                    $order->pickup->update(['photo_path' => $photo, 'collected_at' => now()]);

                    return 'Bukti tersimpan. Konfirmasi kedatangan saat perangkat tiba di workshop.';
                }

                $order->pickup->update(['received_at' => now(), 'received_by' => $request->user()->id]);
                $order->transitionTo(OrderStatus::DiWorkshop, $request->user()->id, 'Perangkat jemputan diterima di workshop.');

                return 'Perangkat diterima di workshop. Pemeriksaan dapat dimulai.';
            });
        } catch (Throwable $exception) {
            if ($photo) {
                Storage::disk('local')->delete($photo);
            }
            throw $exception;
        }

        if ($action === 'receive') {
            return redirect(portal_route(staff_portal() === 'admin' ? 'admin.meja-kerja' : 'admin.workbench', ['ticket' => $ticket]))
                ->with('success', $message);
        }

        return back()->with('success', $message);
    }

    public function photo(Request $request, string $ticket)
    {
        $order = $this->orders($request)->byTicketNumber($ticket)->firstOrFail();
        $path = $order->pickup?->photo_path;
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path, null, ['Cache-Control' => 'private, no-store']);
    }
}
