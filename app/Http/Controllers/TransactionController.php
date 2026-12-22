<?php

namespace App\Http\Controllers;

use App\Models\ServiceOrder;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function show(Request $request)
    {
        $ticketNo = $request->query('ticket');

        if ($ticketNo) {
            $ticketNoClean = ltrim($ticketNo, '#');
            $ticket = ServiceOrder::with([
                'customer',
                'diagnostic',
                'items.sparepart',
                'invoice.payments',
                'invoice.warranty',
            ])
                ->where('ticket_no', $ticketNoClean)
                ->orWhere('ticket_no', '#'.$ticketNoClean)
                ->first();
        } else {
            return redirect(portal_route('user.panel'));
        }

        abort_unless($ticket, 404);

        return view('riwayat-transaksi', compact('ticket'));
    }
}
