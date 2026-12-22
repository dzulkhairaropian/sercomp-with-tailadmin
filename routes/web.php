<?php

use App\Http\Controllers\Admin\CustomerCrmController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MasterDataController;
use App\Http\Controllers\Admin\PickupController;
use App\Http\Controllers\Admin\ServiceOrderController;
use App\Http\Controllers\Admin\SparepartController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

$domain = config('app.domain');

// Register the same controllers for the live portals and the isolated demo.
// Static host groups also work when the route cache is enabled.
$customer = function () {
    Route::get('/booking', [BookingController::class, 'create'])->name('booking');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

    Route::get('/user-panel', [TrackingController::class, 'index'])->name('user.panel');
    Route::post('/user-panel/{ticket}/pickup-confirm', [TrackingController::class, 'confirmPickup'])
        ->middleware('throttle:6,1')->name('user.pickup.confirm');
    Route::post('/user-panel/{ticket}/approve', [TrackingController::class, 'approve'])->name('user.approve');
    Route::post('/user-panel/{ticket}/reject', [TrackingController::class, 'reject'])->name('user.reject');
    Route::post('/user-panel/{ticket}/negotiate', [TrackingController::class, 'negotiate'])->name('user.negotiate');
    Route::post('/user-panel/{ticket}/close', [TrackingController::class, 'closeTicket'])->name('user.close');

    Route::get('/invoice/{invoice?}', [InvoiceController::class, 'show'])->name('invoice');

    Route::get('/riwayat-transaksi', [TransactionController::class, 'show'])->name('transaction.history');
};

$admin = function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/servis', [ServiceOrderController::class, 'index'])->name('admin.servis.list');
    Route::get('/export-bi', [DashboardController::class, 'exportBiCsv'])->name('admin.bi.export');
    Route::get('/export-bi-alias', [DashboardController::class, 'exportBiCsv'])->name('admin.export.bi');

    // Estimasi & Lembar Persetujuan (Otoritas Admin)
    Route::get('/meja-kerja/{ticket?}', [ServiceOrderController::class, 'showWorkbench'])->name('admin.meja-kerja');
    Route::post('/meja-kerja/{ticket}/assign', [ServiceOrderController::class, 'assignTechnician'])->name('admin.assign.technician');
    Route::post('/meja-kerja/{ticket}/diagnosis', [ServiceOrderController::class, 'updateDiagnosis'])->name('admin.diagnosis.save');
    Route::post('/meja-kerja/{ticket}/nego', [ServiceOrderController::class, 'resolveNegotiation'])->name('admin.nego.resolve');
    Route::post('/meja-kerja/{ticket}/handover', [ServiceOrderController::class, 'handover'])->name('admin.courier.handover');
    Route::post('/meja-kerja/{ticket}/complete', [ServiceOrderController::class, 'complete'])->name('admin.order.complete');

    // Customer Relationship Management (CRM) & Tugas BI
    Route::get('/crm', [CustomerCrmController::class, 'index'])->name('admin.crm');
    Route::post('/crm', [CustomerCrmController::class, 'store'])->name('admin.crm.store');

    // Kasir, Pembayaran di Tempat & Serah Terima Unit
    Route::get('/kasir', [ServiceOrderController::class, 'cashierIndex'])->name('admin.kasir');
    Route::post('/kasir/{ticket}/pay-cash', [ServiceOrderController::class, 'payCashOrPos'])->name('admin.kasir.pay');

    // Inventori Suku Cadang (Kelola Stok & Harga)
    Route::get('/sparepart', [SparepartController::class, 'index'])->name('admin.sparepart.index');
    Route::post('/sparepart', [SparepartController::class, 'store'])->name('admin.sparepart.store');
    Route::put('/sparepart/{id}', [SparepartController::class, 'update'])->name('admin.sparepart.update');

    // Master Data Modular (Kategori, Add-on, Cabang, Staf/Teknisi)
    Route::get('/master-data', [MasterDataController::class, 'index'])->name('admin.master.index');
    Route::post('/master-data/categories', [MasterDataController::class, 'storeCategory'])->name('admin.master.categories.store');
    Route::put('/master-data/categories/{id}', [MasterDataController::class, 'updateCategory'])->name('admin.master.categories.update');
    Route::delete('/master-data/categories/{id}', [MasterDataController::class, 'destroyCategory'])->name('admin.master.categories.destroy');

    Route::post('/master-data/addons', [MasterDataController::class, 'storeAddon'])->name('admin.master.addons.store');
    Route::put('/master-data/addons/{id}', [MasterDataController::class, 'updateAddon'])->name('admin.master.addons.update');
    Route::delete('/master-data/addons/{id}', [MasterDataController::class, 'destroyAddon'])->name('admin.master.addons.destroy');

    Route::post('/master-data/branches', [MasterDataController::class, 'storeBranch'])->name('admin.master.branches.store');
    Route::put('/master-data/branches/{id}', [MasterDataController::class, 'updateBranch'])->name('admin.master.branches.update');
    Route::delete('/master-data/branches/{id}', [MasterDataController::class, 'destroyBranch'])->name('admin.master.branches.destroy');

    Route::post('/master-data/staff', [MasterDataController::class, 'storeStaff'])->name('admin.master.staff.store');
    Route::put('/master-data/staff/{id}', [MasterDataController::class, 'updateStaff'])->name('admin.master.staff.update');

    Route::put('/master-data/statuses/{id}', [MasterDataController::class, 'updateStatus'])->name('admin.master.statuses.update');
    Route::put('/master-data/stock-statuses/{id}', [MasterDataController::class, 'updateStockStatus'])->name('admin.master.stock-statuses.update');

    Route::post('/master-data/payment-methods', [MasterDataController::class, 'storePaymentMethod'])->name('admin.master.payment-methods.store');
    Route::put('/master-data/payment-methods/{id}', [MasterDataController::class, 'updatePaymentMethod'])->name('admin.master.payment-methods.update');
    Route::delete('/master-data/payment-methods/{id}', [MasterDataController::class, 'destroyPaymentMethod'])->name('admin.master.payment-methods.destroy');

    Route::post('/master-data/lead-sources', [MasterDataController::class, 'storeLeadSource'])->name('admin.master.lead-sources.store');
    Route::delete('/master-data/lead-sources/{id}', [MasterDataController::class, 'destroyLeadSource'])->name('admin.master.lead-sources.destroy');

    Route::post('/master-data/symptoms', [MasterDataController::class, 'storeSymptom'])->name('admin.master.symptoms.store');
    Route::delete('/master-data/symptoms/{id}', [MasterDataController::class, 'destroySymptom'])->name('admin.master.symptoms.destroy');

    Route::post('/master-data/faults', [MasterDataController::class, 'storeFault'])->name('admin.master.faults.store');
    Route::delete('/master-data/faults/{id}', [MasterDataController::class, 'destroyFault'])->name('admin.master.faults.destroy');
};

$technician = function () {
    // Dashboard khusus teknisi (fokus operasional unit & perbaikan hardware)
    Route::get('/', [DashboardController::class, 'technicianDashboard'])->name('admin.teknisi');
    Route::get('/dashboard', [DashboardController::class, 'technicianDashboard'])->name('teknisi.dashboard');

    Route::get('/servis', [ServiceOrderController::class, 'index'])->name('admin.servis');
    Route::get('/meja-kerja/{ticket?}', [ServiceOrderController::class, 'showWorkbench'])->name('admin.workbench');
    Route::post('/meja-kerja/{ticket}/diagnosis', [ServiceOrderController::class, 'updateDiagnosis'])->name('admin.workbench.diagnosis');
    Route::post('/meja-kerja/{ticket}/complete', [ServiceOrderController::class, 'complete'])->name('admin.workbench.complete');
    Route::post('/meja-kerja/{ticket}/handover', [ServiceOrderController::class, 'handover'])->name('admin.workbench.handover');

    // Teknisi hanya bisa melihat stok katalog part tanpa modifikasi harga
    Route::get('/sparepart', [SparepartController::class, 'index'])->name('admin.sparepart');
};

$staff = function (string $portal, string $role, Closure $pages, ?string $host = null) {
    Route::group(array_filter(['portal' => $portal, 'domain' => $host, 'prefix' => $host ? '' : $portal]), function () use ($portal, $role, $pages) {
        Route::get('/login', [AuthController::class, 'showLogin'])->name($portal.'.login');
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name($portal.'.login.post');
        Route::post('/logout', [AuthController::class, 'logout'])->name($portal.'.logout');
        Route::middleware(['auth', 'role:'.$role])->group(function () use ($portal, $pages) {
            $pages();
            Route::get('/penjemputan', [PickupController::class, 'index'])->name($portal.'.pickups');
            Route::get('/penjemputan/{ticket}/foto', [PickupController::class, 'photo'])->name($portal.'.pickups.photo');
            Route::post('/penjemputan/{ticket}/{action}', [PickupController::class, 'update'])
                ->whereIn('action', $portal === 'admin' ? ['receive'] : ['depart', 'collect', 'receive'])
                ->name($portal.'.pickups.update');
        });
    });
};

Route::group(['domain' => $domain], function () {
    Route::get('/', fn () => view('landing'))->name('landing');
    Route::get('/login', fn () => redirect(portal_route('teknisi.login')))->name('login');
});

Route::group(['domain' => $domain ? 'customer.'.$domain : null], function () use ($customer, $domain) {
    if ($domain) {
        Route::get('/', [TrackingController::class, 'index'])->name('customer.home');
    }
    $customer();
});
$staff('admin', 'admin', $admin, $domain ? 'admin.'.$domain : null);
$staff('teknisi', 'technician', $technician, $domain ? 'teknisi.'.$domain : null);

Route::group([
    'domain' => $domain ? 'demo.'.$domain : null,
    'prefix' => $domain ? '' : 'demo',
    'as' => 'demo.',
], function () use ($customer, $staff, $admin, $technician) {
    Route::get('/', function () {
        $orders = \App\Models\ServiceOrder::with(['customer', 'technician', 'invoice', 'pickup'])
            ->latest()
            ->take(8)
            ->get();

        $staff = \App\Models\User::whereIn('role', ['admin', 'technician'])
            ->orderBy('role')
            ->get(['id', 'name', 'email', 'role']);

        $stats = [
            'orders' => \App\Models\ServiceOrder::count(),
            'branches' => \App\Models\Branch::count(),
            'addons' => \App\Models\ServiceAddon::count(),
            'spareparts' => \App\Models\Sparepart::count(),
        ];

        return view('demo', compact('orders', 'staff', 'stats'));
    })->name('index');

    Route::get('/beranda', fn () => view('landing'))->name('landing');
    $customer();
    $staff('admin', 'admin', $admin);
    $staff('teknisi', 'technician', $technician);

    // Only simulations may mark a mock payment successful or advance the SLA clock.
    Route::post('/user-panel/{ticket}/pay-qris', [TrackingController::class, 'payQris'])->name('user.payQris');
    Route::post('/admin/meja-kerja/{ticket}/trigger-sla', [ServiceOrderController::class, 'triggerSla'])->middleware(['auth', 'role:admin'])->name('admin.triggerSla');
    Route::post('/teknisi/meja-kerja/{ticket}/trigger-sla', [ServiceOrderController::class, 'triggerSla'])->middleware(['auth', 'role:technician'])->name('admin.workbench.triggerSla');

    // Academic Prototype Showcase Portal
    Route::get('/portal', function () {
        return view('portal');
    })->name('portal');

    // Figma Master Artboard Canvas & HTML-to-Design Pack
    Route::get('/figma-canvas', function () {
        return response()->file(public_path('html-to-design/00_master_figma_artboards.html'));
    })->name('figma.canvas');

    Route::get('/html-to-design', function () {
        return response()->file(public_path('html-to-design/index.html'));
    })->name('html.to.design');

    // FigCraft Interactive Prototype Studio & Connected Wires
    Route::get('/figcraft', function () {
        return response()->file(public_path('html-to-design/figcraft_prototype.html'));
    })->name('figcraft');

    Route::get('/figcraft-prototype', function () {
        return response()->file(public_path('html-to-design/figcraft_prototype.html'));
    })->name('figcraft.prototype');

    Route::get('/figcraft/download', function () {
        return response()->download(public_path('html-to-design/sercomp_master_prototype.figcraft'), 'sercomp_master_prototype.figcraft');
    })->name('figcraft.download');
});
