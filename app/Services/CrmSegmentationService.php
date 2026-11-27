<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Collection;

class CrmSegmentationService
{
    /**
     * Classify a customer's CRM segment based on paid orders and total lifetime spend.
     *
     * @return array{segment: string, badge: string, total_orders: int, paid_orders: int, cancelled_orders: int, total_spent: float}
     */
    public function classifyCustomer(User $customer): array
    {
        $orders = $customer->orders ?? collect();
        $totalOrders = $orders->count();
        $paidOrders = $orders->filter(
            fn ($order) => in_array($order->order_status, ['Paid', 'Reparasi', 'Selesai', 'Diserahkan', 'Closed'], true)
        )->count();
        $cancelledOrders = $orders->where('order_status', 'Dibatalkan')->count();
        $bookingOnly = $orders->filter(
            fn ($order) => in_array($order->order_status, ['Booking', 'Di Workshop', 'Approval Biaya'], true)
                && (! $order->invoice || $order->invoice->payment_status !== 'Paid')
        )->count();

        $totalSpent = (float) $orders->sum(
            fn ($order) => ($order->invoice && $order->invoice->payment_status === 'Paid')
                ? (float) $order->invoice->amount_total
                : 0.0
        );

        if ($paidOrders >= 2 || $totalSpent >= 750000) {
            $segment = 'Customer Setia';
            $badge = 'bg-success text-white';
        } elseif ($paidOrders === 1 || ($totalOrders > 0 && $bookingOnly > 0)) {
            $segment = 'Customer Aktif';
            $badge = 'bg-primary text-white';
        } else {
            $segment = 'Tanya-tanya Aja (Leads)';
            $badge = 'bg-warning text-dark';
        }

        return [
            'segment' => $segment,
            'badge' => $badge,
            'total_orders' => $totalOrders,
            'paid_orders' => $paidOrders,
            'cancelled_orders' => $cancelledOrders,
            'total_spent' => $totalSpent,
        ];
    }

    /**
     * Summarize segment counts across a collection of customer Users.
     *
     * @param  Collection<int, User>  $customers
     * @return array{setia: int, aktif: int, leads: int}
     */
    public function summarizeCounts(Collection $customers): array
    {
        $setia = 0;
        $aktif = 0;
        $leads = 0;

        foreach ($customers as $customer) {
            $classified = $this->classifyCustomer($customer);
            if ($classified['segment'] === 'Customer Setia') {
                $setia++;
            } elseif ($classified['segment'] === 'Customer Aktif') {
                $aktif++;
            } else {
                $leads++;
            }
        }

        return [
            'setia' => $setia,
            'aktif' => $aktif,
            'leads' => $leads,
        ];
    }
}
