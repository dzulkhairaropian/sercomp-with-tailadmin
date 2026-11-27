<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Warranty;
use Carbon\Carbon;

class WarrantyService
{
    /**
     * Issue a 90-day e-Warranty for an invoice idempotently.
     */
    public function issueForInvoice(?Invoice $invoice, int $durationDays = 90): ?Warranty
    {
        if (! $invoice) {
            return null;
        }

        if ($invoice->warranty) {
            return $invoice->warranty;
        }

        return Warranty::create([
            'invoice_id' => $invoice->id,
            'warranty_code' => 'WAR-'.date('Y').'-'.strtoupper(substr(uniqid(), -6)),
            'warranty_duration_days' => $durationDays,
            'starts_at' => Carbon::today(),
            'expires_at' => Carbon::today()->addDays($durationDays),
            'warranty_status' => 'Active',
        ]);
    }
}
