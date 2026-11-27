<?php

use App\Enums\OrderStatus;
use App\Models\Invoice;
use App\Models\ServiceOrder;
use App\Models\Sparepart;
use App\Models\User;
use App\Models\Warranty;
use App\Services\WarrantyService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('sercomp:sla-close', function () {
    $now = Carbon::now();
    $ordersToClose = ServiceOrder::query()
        ->where('unit_handed_over', true)
        ->where('order_status', '!=', 'Closed')
        ->whereNotNull('sla_auto_close_at')
        ->where('sla_auto_close_at', '<=', $now)
        ->with('invoice.warranty')
        ->get();

    $warrantyService = app(WarrantyService::class);
    $count = 0;
    foreach ($ordersToClose as $order) {
        $order->transitionTo(OrderStatus::Closed, null, 'Auto-closed oleh SLA 24 jam pasca serah terima.', true);
        $warrantyService->issueForInvoice($order->invoice);
        $count++;
    }

    $this->info("Processed {$count} orders auto-closed by 24h SLA.");
})->purpose('Auto close service orders past 24h SLA deadline and issue 90-day e-Warranty');

Artisan::command('sercomp:export-bi {--path= : Lokasi path output file CSV}', function () {
    $path = $this->option('path') ?: storage_path('app/sercomp_bi_dataset.csv');
    $dir = dirname($path);
    if (! is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $handle = fopen($path, 'w');
    fputcsv($handle, [
        'ticket_no',
        'order_date',
        'customer_name',
        'device_type',
        'device_brand',
        'device_model',
        'delivery_method',
        'order_status',
        'technician_name',
        'technician_specialization',
        'labor_cost',
        'parts_cost',
        'addon_cleaning_cost',
        'addon_repasta_cost',
        'net_total_cost',
        'payment_status',
        'payment_method',
        'paid_at',
        'unit_handed_over',
        'handed_over_at',
        'sla_auto_close_at',
        'warranty_code',
        'warranty_duration_days',
        'warranty_status',
    ]);

    $orders = ServiceOrder::with(['customer', 'technician', 'diagnostic', 'invoice.warranty'])->get();
    foreach ($orders as $o) {
        fputcsv($handle, [
            $o->ticket_no,
            $o->created_at?->format('Y-m-d H:i:s'),
            $o->customer?->name ?? 'Guest',
            $o->device_type,
            $o->device_brand,
            $o->device_model,
            $o->delivery_method,
            $o->order_status,
            $o->technician?->name ?? 'Unassigned',
            $o->technician?->specialization ?? '-',
            $o->diagnostic?->labor_cost ?? 0,
            $o->diagnostic?->parts_cost ?? 0,
            $o->diagnostic?->addon_cleaning_cost ?? 0,
            $o->diagnostic?->addon_repasta_cost ?? 0,
            $o->diagnostic?->net_total_cost ?? ($o->invoice?->amount_total ?? 0),
            $o->invoice?->payment_status ?? 'Unpaid',
            $o->invoice?->payment_method ?? 'QRIS Dinamis',
            $o->invoice?->paid_at?->format('Y-m-d H:i:s') ?? '',
            $o->unit_handed_over ? '1' : '0',
            $o->handed_over_at?->format('Y-m-d H:i:s') ?? '',
            $o->sla_auto_close_at?->format('Y-m-d H:i:s') ?? '',
            $o->invoice?->warranty?->warranty_code ?? '',
            $o->invoice?->warranty?->warranty_duration_days ?? '',
            $o->invoice?->warranty?->warranty_status ?? '',
        ]);
    }
    fclose($handle);

    $this->info('Dataset Business Intelligence berhasil diekstrak ('.count($orders).' baris) ke:');
    $this->line($path);
})->purpose('Ekspor dataset transaksional servis 3NF ke format CSV untuk analisis Business Intelligence II');

Schedule::call(function () {
    $ordersToClose = ServiceOrder::query()
        ->where('unit_handed_over', true)
        ->where('order_status', '!=', 'Closed')
        ->whereNotNull('sla_auto_close_at')
        ->where('sla_auto_close_at', '<=', Carbon::now())
        ->with('invoice.warranty')
        ->get();

    foreach ($ordersToClose as $order) {
        $order->update(['order_status' => 'Closed']);

        if ($order->invoice && ! $order->invoice->warranty) {
            Warranty::create([
                'invoice_id' => $order->invoice->id,
                'warranty_code' => 'WAR-'.date('Y').'-'.strtoupper(substr(uniqid(), -6)),
                'warranty_duration_days' => 90,
                'starts_at' => Carbon::today(),
                'expires_at' => Carbon::today()->addDays(90),
                'warranty_status' => 'Active',
            ]);
        }
    }
})->hourly();

Artisan::command('sercomp:export-prod-html', function () {
    $this->info('Configuring sqlite in-memory database and seeding demo data...');
    config([
        'database.default' => 'sqlite',
        'database.connections.sqlite.database' => ':memory:',
        'session.driver' => 'array',
    ]);

    Artisan::call('migrate:fresh', ['--force' => true]);
    Artisan::call('db:seed', ['--force' => true]);

    $cssThemePath = public_path('css/sercomp-theme.css');
    $cssThemeContent = file_exists($cssThemePath) ? file_get_contents($cssThemePath) : '';

    $processHtml = function (string $html, string $title = '') use ($cssThemeContent): string {
        // Embed the exact production CSS directly into the HTML head so it is 100% self-contained
        if (! empty($cssThemeContent)) {
            $embeddedCss = "<style id=\"sercomp-prod-theme\">\n".$cssThemeContent."\n</style>";
            if (str_contains($html, 'sercomp-theme.css')) {
                $html = preg_replace('/<link[^>]*href=[\'"][^\'"]*sercomp-theme\.css[\'"][^>]*>/i', $embeddedCss, $html);
            } else {
                $html = str_replace('</head>', $embeddedCss."\n</head>", $html);
            }
        }

        return $html;
    };

    $exportDir = base_path('html-to-design');
    if (! is_dir($exportDir)) {
        mkdir($exportDir, 0755, true);
    }

    // 1. Landing Page
    $this->info('Rendering 01_landing_page.html...');
    $html01 = $processHtml(view('landing')->render());
    file_put_contents($exportDir.'/01_landing_page.html', $html01);

    // 2. Booking Form
    $this->info('Rendering 02_booking_form.html...');
    $html02 = $processHtml(view('booking')->render());
    file_put_contents($exportDir.'/02_booking_form.html', $html02);

    // 3. Tracking Portal - Step 1: Waiting / In Workshop
    $this->info('Rendering 03_tracking_portal_step1_waiting.html...');
    $ticket9042 = ServiceOrder::with(['customer', 'technician', 'diagnostic', 'items.sparepart', 'invoice.warranty', 'invoice.payments'])
        ->where('ticket_no', 'SC-2026-9042')->first();
    $html03 = $processHtml(view('user-panel', ['ticket' => $ticket9042, 'isVerified' => true])->render());
    file_put_contents($exportDir.'/03_tracking_portal_step1_waiting.html', $html03);

    // 4. Tracking Portal - Step 3: Approval Biaya & QRIS
    $this->info('Rendering 04_tracking_portal_step3_approval.html...');
    // Create or clone ticket with Approval Biaya status
    $ticketApproval = clone $ticket9042;
    $ticketApproval->order_status = 'Approval Biaya';
    if ($ticketApproval->diagnostic) {
        $ticketApproval->diagnostic->is_approved = false;
    }
    $html04 = $processHtml(view('user-panel', ['ticket' => $ticketApproval, 'isVerified' => true])->render());
    file_put_contents($exportDir.'/04_tracking_portal_step3_approval.html', $html04);

    // 5. Tracking Portal - Step 6: Handover, SLA & e-Warranty 90 Days
    $this->info('Rendering 05_tracking_portal_step6_handover_sla.html...');
    $ticket8812 = ServiceOrder::with(['customer', 'technician', 'diagnostic', 'items.sparepart', 'invoice.warranty', 'invoice.payments'])
        ->where('ticket_no', 'SC-2026-8812')->first() ?? $ticket9042;
    $html05 = $processHtml(view('user-panel', ['ticket' => $ticket8812, 'isVerified' => true])->render());
    file_put_contents($exportDir.'/05_tracking_portal_step6_handover_sla.html', $html05);

    // 6. Login Staf Internal (Teknisi & Admin)
    $this->info('Rendering 06_technician_login.html...');
    $html06 = $processHtml(view('auth.login-teknisi')->render());
    file_put_contents($exportDir.'/06_technician_login.html', $html06);

    // 7. Dashboard KPI Workshop (Admin)
    $this->info('Rendering 07_technician_dashboard_kpi.html...');
    $totalOrders = ServiceOrder::count();
    $inAnalysis = ServiceOrder::whereIn('order_status', ['Booking', 'Di Workshop'])->count();
    $waitingApproval = ServiceOrder::where('order_status', 'Approval Biaya')->count();
    $waitingNego = ServiceOrder::where('negotiation_status', 'Requested')->count();
    $inProgress = ServiceOrder::where('order_status', 'Reparasi')->count();
    $completed = ServiceOrder::whereIn('order_status', ['Selesai', 'Diserahkan', 'Closed'])->count();
    $totalRevenue = Invoice::where('payment_status', 'Paid')->sum('amount_total');
    $activeTicket = $ticket9042;
    $recentTickets = ServiceOrder::with(['customer', 'technician', 'diagnostic', 'invoice'])->latest()->take(6)->get();
    $totalCustomers = User::where('role', 'customer')->count();
    $countSetia = 3;
    $countAktif = 2;
    $countTanyaTanya = 1;

    $html07 = $processHtml(view('admin.dashboard', compact(
        'totalOrders', 'inAnalysis', 'waitingApproval', 'waitingNego', 'inProgress',
        'completed', 'totalRevenue', 'activeTicket', 'recentTickets', 'totalCustomers',
        'countSetia', 'countAktif', 'countTanyaTanya'
    ))->render());
    file_put_contents($exportDir.'/07_technician_dashboard_kpi.html', $html07);

    // 8. Service Orders List
    $this->info('Rendering 08_technician_service_orders.html...');
    $tickets = ServiceOrder::with(['customer', 'technician', 'diagnostic', 'invoice'])->latest()->get();
    $countAll = $tickets->count();
    $countLaptop = $tickets->where('device_type', 'Laptop')->count();
    $countPc = $tickets->where('device_type', 'PC Desktop')->count();
    $countApproval = $tickets->where('order_status', 'Approval Biaya')->count();
    $countProgress = $tickets->where('order_status', 'Reparasi')->count();
    $countCompleted = $tickets->whereIn('order_status', ['Selesai', 'Diserahkan', 'Closed'])->count();
    $countCancelled = $tickets->where('order_status', 'Dibatalkan')->count();
    $technicians = User::where('role', 'technician')->get();

    $html08 = $processHtml(view('admin.service-list', compact(
        'tickets', 'countAll', 'countLaptop', 'countPc', 'countApproval',
        'countProgress', 'countCompleted', 'countCancelled', 'technicians'
    ))->render());
    file_put_contents($exportDir.'/08_technician_service_orders.html', $html08);

    // 9. Technician Workbench
    $this->info('Rendering 09_technician_workbench.html...');
    $ticket = $ticket9042;
    $spareparts = Sparepart::orderBy('part_name')->get();
    $html09 = $processHtml(view('admin.workbench', compact('ticket', 'spareparts', 'technicians'))->render());
    file_put_contents($exportDir.'/09_technician_workbench.html', $html09);

    // 10. Spareparts Inventory
    $this->info('Rendering 10_technician_spareparts.html...');
    $sparepartsList = $spareparts;
    $totalSku = $sparepartsList->count();
    $totalPcs = $sparepartsList->sum('stock_qty');
    $lowStockCount = $sparepartsList->where('stock_qty', '<=', 3)->count();
    $totalValuation = $sparepartsList->sum(fn ($p) => $p->stock_qty * $p->unit_price);

    $html10 = $processHtml(view('admin.spareparts', [
        'spareparts' => $sparepartsList,
        'totalSku' => $totalSku,
        'totalPcs' => $totalPcs,
        'lowStockCount' => $lowStockCount,
        'totalValuation' => $totalValuation,
    ])->render());
    file_put_contents($exportDir.'/10_technician_spareparts.html', $html10);

    // 11. Invoice Receipt A4
    $this->info('Rendering 11_invoice_receipt_a4.html...');
    $html11 = $processHtml(view('invoice', ['ticket' => $ticket8812])->render());
    file_put_contents($exportDir.'/11_invoice_receipt_a4.html', $html11);

    // 14. Riwayat Transaksi & Pembayaran Konsumen
    $this->info('Rendering 14_riwayat_transaksi_pembayaran.html...');
    $html14 = $processHtml(view('riwayat-transaksi', ['ticket' => $ticket8812])->render());
    file_put_contents($exportDir.'/14_riwayat_transaksi_pembayaran.html', $html14);

    // Sync to public/html-to-design for browser preview
    $publicExportDir = public_path('html-to-design');
    if (! is_dir($publicExportDir)) {
        mkdir($publicExportDir, 0755, true);
    }
    foreach (glob($exportDir.'/*.html') as $file) {
        copy($file, $publicExportDir.'/'.basename($file));
    }

    $this->info('All 12 production views rendered with real data and inlined theme CSS!');
});
