<?php

namespace App\Actions\Payments;

use App\Enums\OrderStatus;
use App\Models\Payment;
use App\Models\ServiceOrder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RecordPaymentAction
{
    /**
     * Record a payment (QRIS DP/Full or Cashier Cash/EDC) and synchronize invoice + order status.
     *
     * @return array{payment_type: string, amount_paid: float, outstanding: float, payment_status: string}
     */
    public function execute(
        ServiceOrder $order,
        string $paymentMethod,
        string $paymentMode = 'full',
        ?int $actorUserId = null,
        ?string $notesPrefix = null
    ): array {
        return DB::transaction(function () use ($order, $paymentMethod, $paymentMode, $actorUserId, $notesPrefix): array {
            $order->loadMissing(['diagnostic', 'invoice.payments']);

            if ($order->diagnostic && ! $order->diagnostic->is_approved_by_user) {
                $order->diagnostic->update([
                    'is_approved_by_user' => true,
                    'approved_at' => $order->diagnostic->approved_at ?? Carbon::now(),
                ]);
            }

            $totalCost = (float) ($order->invoice?->amount_total ?? $order->diagnostic?->net_total_cost ?? 0);
            $currentOutstanding = (float) ($order->invoice?->outstanding ?? $totalCost);

            if ($paymentMode === 'dp') {
                $payAmount = round($totalCost * 0.5, 2);
                if ($payAmount > $currentOutstanding) {
                    $payAmount = $currentOutstanding;
                }
                $pType = Payment::TYPE_DP;
                $note = ($notesPrefix ?? 'Pembayaran Uang Muka / Down Payment (DP) 50%')." via {$paymentMethod}.";
            } else {
                $payAmount = $currentOutstanding > 0 ? $currentOutstanding : $totalCost;
                $pType = ($order->invoice?->total_paid ?? 0) > 0 ? Payment::TYPE_PELUNASAN : Payment::TYPE_FULL;
                $note = ($notesPrefix ?? 'Pembayaran Lunas')." via {$paymentMethod}.";
            }

            $prefix = str_contains(strtoupper($paymentMethod), 'QRIS') ? 'QRIS-' : 'KASIR-';
            $trxRef = $prefix.strtoupper(Str::random(10));

            if ($order->invoice) {
                $order->invoice->payments()->create([
                    'payment_reference' => $trxRef,
                    'payment_type' => $pType,
                    'amount' => $payAmount,
                    'payment_method' => $paymentMethod,
                    'status' => 'Success',
                    'paid_at' => Carbon::now(),
                    'notes' => $note,
                ]);

                $order->invoice->refresh();
                $derivedStatus = $order->invoice->derived_payment_status;

                $order->invoice->update([
                    'payment_status' => $derivedStatus,
                    'payment_method' => $paymentMethod,
                    'qris_transaction_id' => str_contains(strtoupper($paymentMethod), 'QRIS') ? $trxRef : $order->invoice->qris_transaction_id,
                    'paid_at' => $derivedStatus === 'Paid' ? Carbon::now() : ($order->invoice->paid_at ?? null),
                ]);
            }

            if (in_array($order->order_status, [OrderStatus::ApprovalBiaya->value, OrderStatus::Booking->value, OrderStatus::DiWorkshop->value], true)) {
                $order->transitionTo(
                    OrderStatus::Reparasi,
                    $actorUserId,
                    "Pembayaran {$pType} Rp ".number_format($payAmount, 0, ',', '.').' terkonfirmasi.'
                );
            }

            return [
                'payment_type' => $pType,
                'amount_paid' => $payAmount,
                'outstanding' => (float) ($order->invoice?->outstanding ?? 0),
                'payment_status' => (string) ($order->invoice?->derived_payment_status ?? 'Unpaid'),
            ];
        });
    }
}
