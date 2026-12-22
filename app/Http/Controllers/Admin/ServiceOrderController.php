<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Payments\RecordPaymentAction;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Diagnostic;
use App\Models\OrderItem;
use App\Models\PaymentMethod;
use App\Models\ServiceOrder;
use App\Models\Sparepart;
use App\Models\User;
use App\Services\NotificationService;
use App\Services\WarrantyService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ServiceOrderController extends Controller
{
    private function workshopOrders(): \Illuminate\Database\Eloquent\Builder
    {
        return ServiceOrder::query()->when(auth()->user()->role === 'technician',
            fn ($query) => $query->where('technician_id', auth()->id())
        );
    }

    public function cashierIndex(Request $request)
    {
        $orders = ServiceOrder::with(['customer', 'technician', 'diagnostic', 'invoice.warranty'])
            ->where(fn ($orders) => $orders
                ->whereIn('order_status', ['Selesai', 'Diserahkan', 'Closed'])
                ->orWhere(fn ($approved) => $approved
                    ->where('order_status', 'Approval Biaya')
                    ->whereHas('diagnostic', fn ($diagnostic) => $diagnostic->where('is_approved_by_user', true))
                )
            )
            ->latest()
            ->get();

        $countUnpaidReady = $orders->filter(fn ($order) => $order->invoice && $order->invoice->payment_status !== 'Paid')->count();

        $countReadyHandover = ServiceOrder::where('order_status', 'Selesai')
            ->where('unit_handed_over', false)
            ->count();

        $paymentMethods = PaymentMethod::where('is_active', true)
            ->whereIn('channel', ['cashier', 'both'])
            ->orderBy('id')
            ->get();

        return view('admin.cashier', compact('orders', 'countUnpaidReady', 'countReadyHandover', 'paymentMethods'));
    }

    public function payCashOrPos(Request $request, string $ticketNo, RecordPaymentAction $recordPayment)
    {
        $order = $this->workshopOrders()->byTicketNumber($ticketNo)
            ->with(['invoice.payments', 'customer', 'diagnostic'])
            ->firstOrFail();

        abort_unless($order->invoice && $order->outstanding > 0, 422, 'Tidak ada sisa tagihan.');
        abort_unless(in_array($order->order_status, ['Selesai', 'Diserahkan', 'Closed'], true)
            || ($order->order_status === 'Approval Biaya' && $order->is_approved), 422, 'Tiket belum siap dibayar.');

        $validated = $request->validate([
            'payment_method' => 'required|string|exists:payment_methods,name',
        ]);

        $recordPayment->execute(
            $order,
            $validated['payment_method'],
            'full',
            auth()->id(),
            'Pembayaran di Kasir Workshop'
        );

        NotificationService::notifyPaymentReceived($order);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil dicatat oleh Kasir Workshop!',
                'ticket' => $order->fresh(['invoice.payments']),
            ]);
        }

        return back()->with('success', 'Pembayaran sebesar Rp '.number_format($order->invoice?->amount_total ?? 0, 0, ',', '.').' berhasil diverifikasi!');
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $query = ServiceOrder::with(['customer', 'technician', 'diagnostic', 'invoice', 'pickup'])->latest();

        // Jika teknisi, HANYA tampilkan tiket yang ditugaskan ke dirinya
        if ($user && $user->role === 'technician') {
            $query->where('technician_id', $user->id);
        }

        if ($request->query('negotiation') === 'Requested') {
            $query->where('negotiation_status', 'Requested');
        }

        if ($request->filled('device')) {
            $query->where('device_type', $request->device);
        }

        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('ticket_no', 'like', "%{$search}%")
                    ->orWhere('device_brand', 'like', "%{$search}%")
                    ->orWhere('device_model', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($cq) use ($search) {
                        $cq->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        $tickets = $query->get();

        $baseCountQuery = ServiceOrder::query();
        if ($user && $user->role === 'technician') {
            $baseCountQuery->where('technician_id', $user->id);
        }

        $countAll = (clone $baseCountQuery)->count();
        $countLaptop = (clone $baseCountQuery)->where('device_type', 'Laptop')->count();
        $countPc = (clone $baseCountQuery)->where('device_type', 'PC Desktop')->count();
        $countApproval = (clone $baseCountQuery)->where('order_status', 'Approval Biaya')->count();
        $countProgress = (clone $baseCountQuery)->where('order_status', 'Reparasi')->count();
        $countCompleted = (clone $baseCountQuery)->whereIn('order_status', ['Selesai', 'Diserahkan', 'Closed'])->count();
        $countCancelled = (clone $baseCountQuery)->where('order_status', 'Dibatalkan')->count();

        // Ambil daftar teknisi untuk modal assign oleh admin
        $technicians = $user?->role === 'admin' ? User::where('role', 'technician')->where('is_active', true)->get() : collect();

        return view('admin.service-list', compact(
            'tickets',
            'countAll',
            'countLaptop',
            'countPc',
            'countApproval',
            'countProgress',
            'countCompleted',
            'countCancelled',
            'technicians'
        ));
    }

    public function showWorkbench(Request $request, ?string $ticketNo = null)
    {
        $ticketNo = $ticketNo ?? $request->query('ticket');
        $relations = ['customer', 'technician', 'diagnostic', 'items.sparepart', 'invoice.warranty', 'statusHistories.user'];

        $query = $this->workshopOrders()->with($relations);
        $ticket = $ticketNo
            ? $query->byTicketNumber($ticketNo)->firstOrFail()
            : $query->whereNotIn('order_status', ['Closed', 'Dibatalkan'])
                ->orderByRaw('CASE WHEN delivery_method = ? AND order_status = ? THEN 1 ELSE 0 END', [ServiceOrder::PICKUP, OrderStatus::Booking->value])
                ->latest()->first();

        if ($ticket?->awaitingPickup()) {
            return redirect(portal_route(staff_portal().'.pickups', ['ticket' => $ticket->ticket_no]));
        }

        $spareparts = Sparepart::orderBy('part_name')->get();
        $technicians = auth()->user()?->role === 'admin' ? User::where('role', 'technician')->where('is_active', true)->get() : collect();

        return view('admin.workbench', compact('ticket', 'spareparts', 'technicians'));
    }

    public function assignTechnician(Request $request, string $ticketNo)
    {
        $validated = $request->validate([
            'technician_id' => ['required', 'integer', Rule::exists('users', 'id')
                ->where('role', 'technician')->where('is_active', true)],
        ]);
        $tech = User::findOrFail($validated['technician_id']);

        $order = DB::transaction(function () use ($ticketNo, $tech) {
            $order = $this->workshopOrders()->byTicketNumber($ticketNo)->lockForUpdate()->firstOrFail();
            if ($order->awaitingPickup() && $order->pickup) {
                throw ValidationException::withMessages([
                    'technician_id' => 'Teknisi sudah berangkat. Penugasan dapat diubah setelah perangkat tiba.',
                ]);
            }
            $order->update(['technician_id' => $tech->id]);
            if ($order->statusEnum() === OrderStatus::Booking && ! $order->awaitingPickup()) {
                $order->transitionTo(OrderStatus::DiWorkshop, auth()->id(), 'Unit ditugaskan kepada teknisi '.$tech->name.'.');
            }

            return $order;
        });

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Teknisi '.($tech?->name ?? '').' berhasil ditugaskan untuk tiket '.$order->ticket_no,
                'ticket' => $order->fresh('technician'),
            ]);
        }

        return back()->with('success', 'Teknisi '.($tech?->name ?? '').' berhasil ditugaskan untuk tiket '.$order->ticket_no);
    }

    public function updateDiagnosis(Request $request, string $ticketNo)
    {
        $order = $this->workshopOrders()->byTicketNumber($ticketNo)
            ->with(['diagnostic', 'invoice'])
            ->firstOrFail();
        abort_if($order->awaitingPickup(), 422, 'Perangkat belum tiba di workshop.');

        $isAdmin = auth()->user()?->role === 'admin';

        if (! $isAdmin) {
            // Teknisi hanya boleh menginput diagnosa fisik & rekomendasi part (tidak boleh menetapkan harga komersial)
            $validated = $request->validate([
                'diagnosis' => 'required|string',
                'action_plan' => 'required|string',
                'sparepart_id' => 'nullable|exists:spareparts,id',
            ]);
            $priceSetByAdmin = false;
        } else {
            $validated = $request->validate([
                'diagnosis' => 'required|string',
                'action_plan' => 'required|string',
                'cost_labor' => 'required|numeric|min:0',
                'cost_parts' => 'required|numeric|min:0',
                'sparepart_id' => 'nullable|exists:spareparts,id',
            ]);
            $priceSetByAdmin = true;
        }

        DB::transaction(function () use ($order, $validated, $isAdmin, $priceSetByAdmin, $request): void {
            $diagnostic = $order->diagnostic ?? new Diagnostic(['service_order_id' => $order->id]);
            $labor = $isAdmin ? (float) $validated['cost_labor'] : (float) ($diagnostic->labor_cost ?? 0);
            $parts = $isAdmin ? (float) $validated['cost_parts'] : (float) ($diagnostic->parts_cost ?? 0);
            $addonCleaning = (float) ($diagnostic->addon_cleaning_cost ?? ($order->addon_cleaning ? 50000 : 0));
            $addonRepasta = (float) ($diagnostic->addon_repasta_cost ?? ($order->addon_repasta ? 75000 : 0));
            $netTotal = $labor + $parts + $addonCleaning + $addonRepasta;

            $diagnostic->fill([
                'physical_damage_analysis' => $validated['diagnosis'],
                'action_plan' => $validated['action_plan'],
                'labor_cost' => $labor,
                'parts_cost' => $parts,
                'addon_cleaning_cost' => $addonCleaning,
                'addon_repasta_cost' => $addonRepasta,
                'net_total_cost' => $netTotal,
                'estimated_by' => $isAdmin ? auth()->id() : $diagnostic->estimated_by,
                'admin_notes' => $isAdmin ? $request->input('admin_notes', $diagnostic->admin_notes) : $diagnostic->admin_notes,
                'is_price_locked' => $isAdmin ? true : (bool) ($diagnostic->is_price_locked ?? false),
            ])->save();

            // Tambah item sparepart jika dipilih & belum ada, sambil kurangi stok secara atomik
            if (! empty($validated['sparepart_id'])) {
                $part = Sparepart::lockForUpdate()->find($validated['sparepart_id']);
                $alreadyAdded = OrderItem::where('service_order_id', $order->id)
                    ->where('sparepart_id', $validated['sparepart_id'])
                    ->exists();

                if ($part && ! $alreadyAdded) {
                    OrderItem::create([
                        'service_order_id' => $order->id,
                        'sparepart_id' => $part->id,
                        'item_name' => $part->part_name,
                        'quantity' => 1,
                        'unit_price' => $part->unit_price,
                        'subtotal' => $part->unit_price,
                    ]);
                    if ($part->stock_qty > 0) {
                        $part->decrement('stock_qty', 1);
                    }
                }
            }

            if ($order->invoice) {
                $order->invoice->update([
                    'amount_total' => $netTotal,
                ]);
            }

            if ($priceSetByAdmin) {
                $order->transitionTo(
                    OrderStatus::ApprovalBiaya,
                    auth()->id(),
                    'Estimasi biaya ditetapkan oleh Admin Workshop.',
                    true
                );
            } elseif ($order->order_status === OrderStatus::Booking->value) {
                $order->transitionTo(
                    OrderStatus::DiWorkshop,
                    auth()->id(),
                    'Diagnosa fisik awal disimpan oleh Teknisi.'
                );
            }
        });

        if ($priceSetByAdmin) {
            NotificationService::notifyEstimateReady($order->fresh(['customer', 'diagnostic']));
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $priceSetByAdmin
                    ? 'Lembar persetujuan berhasil diperbarui dan disinkronkan ke portal pelanggan!'
                    : 'Diagnosa fisik teknisi berhasil disimpan dan diteruskan ke Admin untuk penetapan harga.',
                'ticket' => $order->fresh(['diagnostic', 'invoice', 'items']),
            ]);
        }

        return back()->with('success', 'Lembar diagnosa dan persetujuan biaya berhasil disimpan.');
    }

    public function complete(Request $request, string $ticketNo)
    {
        $order = $this->workshopOrders()->byTicketNumber($ticketNo)
            ->with('diagnostic')
            ->firstOrFail();

        if (! $order->statusEnum()->canTransitionTo(OrderStatus::Selesai)) {
            $msg = "Unit berstatus '{$order->order_status}' belum dapat ditandai Selesai. Pastikan unit sudah dalam tahap Reparasi.";
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }

            return back()->withErrors(['status' => $msg]);
        }

        $request->validate([
            'evidence_running_test' => 'nullable|image|max:5120',
            'evidence_replaced_part' => 'nullable|image|max:5120',
        ]);

        $diagnostic = $order->diagnostic ?? new Diagnostic(['service_order_id' => $order->id]);

        if ($request->hasFile('evidence_running_test')) {
            $diagnostic->evidence_running_test_photo = $request->file('evidence_running_test')->store(is_demo() ? 'demo/evidence' : 'evidence', 'public');
        }
        if ($request->hasFile('evidence_replaced_part')) {
            $diagnostic->evidence_replaced_part_photo = $request->file('evidence_replaced_part')->store(is_demo() ? 'demo/evidence' : 'evidence', 'public');
        }
        $diagnostic->save();

        $order->transitionTo(OrderStatus::Selesai, auth()->id(), 'Perbaikan selesai dan lolos running test QC.');

        NotificationService::notifyOrderCompleted($order);
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Servis unit ditandai selesai! Bukti foto running test & part lama terlampir.',
                'ticket' => $order->fresh(['diagnostic', 'invoice']),
            ]);
        }

        return back()->with('success', 'Servis unit selesai dikerjakan.');
    }

    public function handover(Request $request, string $ticketNo)
    {
        $order = $this->workshopOrders()->byTicketNumber($ticketNo)->firstOrFail();

        if (! $order->statusEnum()->canTransitionTo(OrderStatus::Diserahkan)) {
            $msg = "Unit berstatus '{$order->order_status}' belum siap untuk serah terima.";
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }

            return back()->withErrors(['status' => $msg]);
        }

        $now = Carbon::now();
        $order->update([
            'unit_handed_over' => true,
            'handed_over_at' => $now,
            'sla_auto_close_at' => $now->copy()->addHours(24),
            'courier_name' => $request->input('courier_name', $order->courier_name ?? 'Kurir Workshop SerComp'),
            'receiver_name' => $request->input('receiver_name', $order->customer?->name ?? 'Pelanggan'),
            'signature_data' => $request->input('signature_data', $order->signature_data),
        ]);

        $order->transitionTo(OrderStatus::Diserahkan, auth()->id(), 'Unit diserahkan ke penerima. Timer SLA 24 jam aktif.');

        NotificationService::notifyOrderHandedOver($order);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Unit diserahkan ke pelanggan. Timer toleransi uji 1x24 jam aktif!',
                'ticket' => $order,
            ]);
        }

        return back()->with('success', 'Unit diserahkan. SLA timer 24 jam aktif.');
    }

    public function resolveNegotiation(Request $request, string $ticketNo)
    {
        $order = $this->workshopOrders()->byTicketNumber($ticketNo)
            ->with(['diagnostic', 'invoice'])
            ->firstOrFail();
        abort_if($order->awaitingPickup(), 422, 'Perangkat belum tiba di workshop.');

        $validated = $request->validate([
            'decision' => 'required|in:approve,reject',
            'admin_notes' => 'required|string',
            'adjusted_labor' => 'nullable|numeric|min:0',
            'adjusted_parts' => 'nullable|numeric|min:0',
        ]);

        $diagnostic = $order->diagnostic ?? new Diagnostic(['service_order_id' => $order->id]);
        $isApproved = $validated['decision'] === 'approve';

        if ($isApproved) {
            $labor = $validated['adjusted_labor'] !== null ? (float) $validated['adjusted_labor'] : (float) $diagnostic->labor_cost;
            $parts = $validated['adjusted_parts'] !== null ? (float) $validated['adjusted_parts'] : (float) $diagnostic->parts_cost;
            $addonCleaning = (float) ($diagnostic->addon_cleaning_cost ?? 0);
            $addonRepasta = (float) ($diagnostic->addon_repasta_cost ?? 0);
            $netTotal = $labor + $parts + $addonCleaning + $addonRepasta;

            $diagnostic->labor_cost = $labor;
            $diagnostic->parts_cost = $parts;
            $diagnostic->net_total_cost = $netTotal;
            $diagnostic->admin_notes = $validated['admin_notes'];
            $diagnostic->save();

            if ($order->invoice) {
                $order->invoice->update(['amount_total' => $netTotal]);
            }

            $order->update(['negotiation_status' => 'Approved']);
            $order->transitionTo(OrderStatus::ApprovalBiaya, auth()->id(), 'Negosiasi biaya disetujui Admin.', true);
        } else {
            $diagnostic->admin_notes = $validated['admin_notes'];
            $diagnostic->save();

            $order->update([
                'negotiation_status' => 'Rejected',
            ]);
        }

        NotificationService::notifyNegotiationResolved($order, $isApproved);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $isApproved ? 'Negosiasi biaya disetujui dan harga diperbarui.' : 'Negosiasi ditolak. Customer dinotifikasi via WA & Email.',
                'ticket' => $order->fresh(['diagnostic', 'invoice']),
            ]);
        }

        return back()->with('success', $isApproved ? 'Negosiasi disetujui & harga disesuaikan.' : 'Negosiasi ditolak dengan catatan.');
    }

    public function triggerSla(Request $request, string $ticketNo, WarrantyService $warrantyService)
    {
        $order = $this->workshopOrders()->byTicketNumber($ticketNo)
            ->with('invoice.warranty')
            ->firstOrFail();
        abort_if($order->awaitingPickup(), 422, 'Perangkat belum tiba di workshop.');

        $past = Carbon::now()->subHours(25);
        $order->update([
            'unit_handed_over' => true,
            'handed_over_at' => $past,
            'sla_auto_close_at' => $past->copy()->addHours(24),
        ]);
        $order->transitionTo(OrderStatus::Closed, auth()->id(), 'Simulasi SLA 1x24 jam auto-close dijalankan.', true);

        $warranty = $warrantyService->issueForInvoice($order->invoice);
        $warrantyCode = $warranty?->warranty_code;

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "SLA 1x24 Jam Lewat: Tiket otomatis ditutup (Auto-Closed) dan e-Warranty {$warrantyCode} resmi diaktifkan!",
                'ticket' => $order->fresh(['invoice.warranty']),
            ]);
        }

        return back()->with('success', 'Simulasi SLA 1x24 jam auto-close berhasil dijalankan.');
    }
}
