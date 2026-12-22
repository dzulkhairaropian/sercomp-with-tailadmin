<?php

namespace App\Http\Controllers;

use App\Actions\Payments\RecordPaymentAction;
use App\Enums\OrderStatus;
use App\Models\ServiceOrder;
use App\Services\NotificationService;
use App\Services\WarrantyService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TrackingController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['ticket' => 'nullable|string|max:64']);
        $ticketNo = trim((string) $request->query('ticket'));
        $ticket = $ticketNo === '' ? null : ServiceOrder::with([
            'customer', 'technician:id,name', 'diagnostic', 'items.sparepart:id,part_code',
            'invoice.warranty', 'invoice.payments',
        ])->byTicketNumber($ticketNo)->first();

        $ticket?->makeHidden(['security_pin', 'customer_phone', 'customer_email', 'customer', 'pickup_address']);
        $ticket?->diagnostic?->setVisible(['evidence_running_test_photo', 'evidence_replaced_part_photo', 'admin_notes']);
        $ticket?->items->makeHidden(['cost_price', 'margin_total']);
        $ticket?->invoice?->payments->makeHidden(['notes', 'received_by']);

        $isVerified = $ticket ? ($request->session()->get('verified_ticket_'.$ticket->ticket_no) === true) : false;

        if (! $isVerified) {
            $ticket?->makeHidden('signature_data');
        }

        return view('user-panel', compact('ticket', 'isVerified'));
    }

    protected function verifyCustomerOwnership(Request $request, ServiceOrder $order): bool
    {
        $sessionKey = 'verified_ticket_'.$order->ticket_no;
        if ($request->session()->get($sessionKey) === true) {
            return true;
        }

        $inputPin = trim((string) $request->input('security_pin', $request->input('phone_verification', '')));
        $actualPin = (string) ($order->security_pin ?? '');

        if (empty($inputPin)) {
            return false;
        }

        // 1. Verifikasi utama: Cocokkan 4 kode PIN rahasia tiket
        if (! empty($actualPin) && $actualPin === $inputPin) {
            $request->session()->put($sessionKey, true);

            return true;
        }

        // 2. Fallback darurat: 4 digit nomor telepon pelanggan
        $actualPhone = preg_replace('/[^0-9]/', '', $order->customer?->phone ?? '');
        if (! empty($actualPhone) && strlen($inputPin) >= 4 && str_ends_with($actualPhone, $inputPin)) {
            $request->session()->put($sessionKey, true);

            return true;
        }

        return false;
    }

    public function confirmPickup(Request $request, string $ticket)
    {
        $request->validate(['security_pin' => 'nullable|string|max:10']);
        DB::transaction(function () use ($request, $ticket) {
            $order = ServiceOrder::byTicketNumber($ticket)->where('delivery_method', ServiceOrder::PICKUP)
                ->lockForUpdate()->firstOrFail();
            abort_unless($order->pickup?->collected_at, 422, 'Perangkat belum dijemput.');
            $sessionKey = 'verified_ticket_'.$order->ticket_no;
            if ($request->session()->get($sessionKey) !== true) {
                if (! $order->security_pin || ! hash_equals($order->security_pin, (string) $request->input('security_pin'))) {
                    throw ValidationException::withMessages(['security_pin' => 'PIN tiket tidak cocok.']);
                }
                $request->session()->put($sessionKey, true);
            }
            if (! $order->pickup->customer_confirmed_at) {
                $order->pickup->update(['customer_confirmed_at' => now()]);
            }
        });

        return redirect(portal_route('user.panel', ['ticket' => $ticket]))
            ->with('success', 'Penyerahan perangkat ke teknisi telah dikonfirmasi.');
    }

    public function approve(Request $request, $ticketNo)
    {
        $ticketNoClean = ltrim($ticketNo, '#');
        $order = ServiceOrder::where('ticket_no', $ticketNoClean)
            ->orWhere('ticket_no', '#'.$ticketNoClean)
            ->with(['diagnostic', 'invoice'])
            ->firstOrFail();
        abort_if($order->awaitingPickup(), 422, 'Perangkat belum tiba di workshop.');

        if (! $this->verifyCustomerOwnership($request, $order)) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'require_verification' => true,
                    'message' => 'Otorisasi ditolak. Masukkan 4 digit Kode PIN Keamanan tiket ini.',
                ], 403);
            }

            return back()->withErrors(['security_pin' => 'Kode PIN Keamanan 4 digit tidak cocok.']);
        }
        if ($order->diagnostic) {
            $order->diagnostic->update([
                'is_approved_by_user' => true,
                'approved_at' => Carbon::now(),
            ]);
        }

        $order->update([
            'order_status' => 'Approval Biaya',
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Estimasi biaya berhasil disetujui.',
                'ticket' => $order,
            ]);
        }

        return back()->with('success', 'Rincian biaya berhasil disetujui.');
    }

    public function reject(Request $request, $ticketNo)
    {
        $ticketNoClean = ltrim($ticketNo, '#');
        $order = ServiceOrder::where('ticket_no', $ticketNoClean)
            ->orWhere('ticket_no', '#'.$ticketNoClean)
            ->with(['diagnostic', 'invoice'])
            ->firstOrFail();
        abort_if($order->awaitingPickup(), 422, 'Perangkat belum tiba di workshop.');

        if (! $this->verifyCustomerOwnership($request, $order)) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'require_verification' => true,
                    'message' => 'Otorisasi ditolak. Masukkan 4 digit Kode PIN Keamanan tiket ini.',
                ], 403);
            }

            return back()->withErrors(['security_pin' => 'Kode PIN Keamanan 4 digit tidak cocok.']);
        }
        if ($order->diagnostic) {
            $order->diagnostic->update([
                'is_approved_by_user' => false,
            ]);
        }

        $order->transitionTo(OrderStatus::Dibatalkan, null, 'Pengerjaan dibatalkan oleh pelanggan.');

        if ($order->invoice) {
            $order->invoice->update([
                'payment_status' => 'Cancelled',
                'amount_total' => 0,
            ]);
        }
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Pengerjaan servis dibatalkan. Unit akan dirakit kembali tanpa biaya reparasi.',
                'ticket' => $order,
            ]);
        }

        return back()->with('info', 'Pengerjaan servis dibatalkan.');
    }

    public function negotiate(Request $request, $ticketNo)
    {
        $ticketNoClean = ltrim($ticketNo, '#');
        $order = ServiceOrder::where('ticket_no', $ticketNoClean)
            ->orWhere('ticket_no', '#'.$ticketNoClean)
            ->with(['diagnostic', 'invoice', 'customer'])
            ->firstOrFail();
        abort_if($order->awaitingPickup(), 422, 'Perangkat belum tiba di workshop.');

        if (! $this->verifyCustomerOwnership($request, $order)) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'require_verification' => true,
                    'message' => 'Otorisasi ditolak. Masukkan 4 digit Kode PIN Keamanan tiket ini.',
                ], 403);
            }

            return back()->withErrors(['security_pin' => 'Kode PIN Keamanan 4 digit tidak cocok.']);
        }

        $validated = $request->validate([
            'negotiation_notes' => 'required|string|max:500',
            'negotiation_budget' => 'nullable|numeric|min:0',
        ]);

        $order->update([
            'negotiation_status' => 'Requested',
            'negotiation_notes' => $validated['negotiation_notes'],
            'negotiation_budget' => $validated['negotiation_budget'] ?? null,
        ]);

        $notifData = NotificationService::notifyNegotiationRequested($order);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Pengajuan negosiasi Anda berhasil dikirim ke Admin Workshop. Notifikasi otomatis terkirim via WA & Email.',
                'wa_link' => $notifData['wa_link'] ?? null,
                'ticket' => $order->fresh(['diagnostic', 'invoice']),
            ]);
        }

        return back()->with('success', 'Pengajuan negosiasi biaya telah dikirim ke Admin Workshop.');
    }

    public function payQris(Request $request, string $ticketNo, RecordPaymentAction $recordPayment)
    {
        $order = ServiceOrder::byTicketNumber($ticketNo)
            ->with(['diagnostic', 'invoice.payments'])
            ->firstOrFail();
        abort_if($order->awaitingPickup(), 422, 'Perangkat belum tiba di workshop.');

        $paymentMode = $request->input('payment_mode', 'full'); // 'dp' (50%) atau 'full' (100%)
        $result = $recordPayment->execute($order, 'QRIS Dinamis', $paymentMode);

        $pType = $result['payment_type'];
        $payAmount = $result['amount_paid'];

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'payment_type' => $pType,
                'amount_paid' => $payAmount,
                'outstanding' => $result['outstanding'],
                'payment_status' => $result['payment_status'],
                'message' => "Pembayaran {$pType} sebesar Rp ".number_format($payAmount, 0, ',', '.').' Berhasil Diverifikasi! Teknisi melanjutkan perbaikan hardware.',
                'ticket' => $order->fresh(['diagnostic', 'invoice.payments']),
            ]);
        }

        return back()->with('success', "Pembayaran {$pType} berhasil diverifikasi.");
    }

    public function closeTicket(Request $request, string $ticketNo, WarrantyService $warrantyService)
    {
        $order = ServiceOrder::byTicketNumber($ticketNo)
            ->with('invoice.warranty')
            ->firstOrFail();
        abort_if($order->awaitingPickup(), 422, 'Perangkat belum tiba di workshop.');

        if (! $this->verifyCustomerOwnership($request, $order)) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'require_verification' => true,
                    'message' => 'Otorisasi ditolak. Masukkan 4 digit Kode PIN Keamanan tiket ini.',
                ], 403);
            }

            return back()->withErrors(['security_pin' => 'Kode PIN Keamanan 4 digit tidak cocok.']);
        }

        $order->transitionTo(OrderStatus::Closed, null, 'Tiket ditutup manual oleh pelanggan.', true);
        $warranty = $warrantyService->issueForInvoice($order->invoice);
        $warrantyCode = $warranty?->warranty_code;

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Terima kasih! Tiket resmi ditutup. Sertifikat digital garansi {$warrantyCode} aktif 90 hari.",
                'ticket' => $order,
            ]);
        }

        return back()->with('success', 'Tiket resmi ditutup dan garansi 90 hari aktif.');
    }
}
