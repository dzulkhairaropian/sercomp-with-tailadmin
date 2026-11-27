<?php

namespace App\Http\Controllers;

use App\Models\ServiceOrder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function show(Request $request): View
    {
        $ticketNo = $request->query('ticket');

        if ($ticketNo) {
            $ticketNoClean = ltrim($ticketNo, '#');
            $ticket = ServiceOrder::with([
                'customer',
                'technician',
                'items.sparepart',
                'invoice.payments',
                'invoice.warranty',
            ])
                ->where('ticket_no', $ticketNoClean)
                ->orWhere('ticket_no', '#'.$ticketNoClean)
                ->first();
        } else {
            $ticket = ServiceOrder::with([
                'customer',
                'technician',
                'items.sparepart',
                'invoice.payments',
                'invoice.warranty',
            ])
                ->where('ticket_no', 'SC-2026-9042')
                ->first()
                ?? ServiceOrder::with([
                    'customer',
                    'technician',
                    'items.sparepart',
                    'invoice.payments',
                    'invoice.warranty',
                ])->latest()->first();
        }

        return view('riwayat-transaksi', compact('ticket'));
    }
}
