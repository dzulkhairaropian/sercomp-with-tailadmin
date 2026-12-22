<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Category;
use App\Models\FaultCategory;
use App\Models\LeadSource;
use App\Models\OrderStatusMaster;
use App\Models\PaymentMethod;
use App\Models\ServiceAddon;
use App\Models\Sparepart;
use App\Models\StockStatus;
use App\Models\SymptomCategory;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MasterDataController extends Controller
{
    /**
     * Tampilkan hub Master Data modular (Kategori, Add-ons, Cabang, Staf/Teknisi).
     */
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'categories');

        $categories = Category::withCount('spareparts')->orderBy('type')->orderBy('name')->get();
        $addons = ServiceAddon::orderBy('name')->get();
        $branches = Branch::orderBy('code')->get();
        $statuses = OrderStatusMaster::orderBy('sort_order')->get();
        $stockStatuses = StockStatus::orderBy('sort_order')->get();
        $paymentMethods = PaymentMethod::orderBy('code')->get();
        $leadSources = LeadSource::orderBy('name')->get();
        $symptomCategories = SymptomCategory::orderBy('name')->get();
        $faultCategories = FaultCategory::orderBy('name')->get();
        $staff = User::whereIn('role', ['admin', 'technician'])->orderBy('role')->orderBy('name')->get();
        $sparepartsCount = Sparepart::count();

        return view('admin.master-data', compact(
            'tab',
            'categories',
            'addons',
            'branches',
            'statuses',
            'stockStatuses',
            'paymentMethods',
            'leadSources',
            'symptomCategories',
            'faultCategories',
            'staff',
            'sparepartsCount'
        ));
    }

    // ==========================================
    // 1. MASTER KATEGORI
    // ==========================================
    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:80|unique:categories,name',
            'type' => 'required|in:sparepart,device,service',
            'description' => 'nullable|string|max:500',
        ]);

        Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'type' => $validated['type'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect(portal_route('admin.master.index', ['tab' => 'categories']))
            ->with('success', "Kategori '{$validated['name']}' berhasil ditambahkan.");
    }

    public function updateCategory(Request $request, int $id): RedirectResponse
    {
        $category = Category::findOrFail($id);
        $validated = $request->validate([
            'name' => "required|string|max:80|unique:categories,name,{$id}",
            'type' => 'required|in:sparepart,device,service',
            'description' => 'nullable|string|max:500',
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'type' => $validated['type'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect(portal_route('admin.master.index', ['tab' => 'categories']))
            ->with('success', "Kategori '{$category->name}' berhasil diperbarui.");
    }

    public function destroyCategory(int $id): RedirectResponse
    {
        $category = Category::withCount('spareparts')->findOrFail($id);
        if ($category->spareparts_count > 0) {
            return back()->with('error', "Kategori '{$category->name}' masih digunakan oleh {$category->spareparts_count} sparepart.");
        }
        $category->delete();

        return redirect(portal_route('admin.master.index', ['tab' => 'categories']))
            ->with('success', 'Kategori berhasil dihapus.');
    }

    // ==========================================
    // 2. MASTER LAYANAN ADD-ON
    // ==========================================
    public function storeAddon(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:30|unique:service_addons,code',
            'name' => 'required|string|max:120',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
        ]);

        ServiceAddon::create([
            'code' => strtoupper($validated['code']),
            'name' => $validated['name'],
            'price' => $validated['price'],
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect(portal_route('admin.master.index', ['tab' => 'addons']))
            ->with('success', "Layanan Add-on '{$validated['name']}' berhasil ditambahkan.");
    }

    public function updateAddon(Request $request, int $id): RedirectResponse
    {
        $addon = ServiceAddon::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
        ]);

        $addon->update([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect(portal_route('admin.master.index', ['tab' => 'addons']))
            ->with('success', "Layanan Add-on '{$addon->name}' berhasil diperbarui.");
    }

    public function destroyAddon(int $id): RedirectResponse
    {
        ServiceAddon::findOrFail($id)->delete();

        return redirect(portal_route('admin.master.index', ['tab' => 'addons']))
            ->with('success', 'Layanan Add-on berhasil dihapus.');
    }

    // ==========================================
    // 3. MASTER CABANG WORKSHOP
    // ==========================================
    public function storeBranch(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:30|unique:branches,code',
            'name' => 'required|string|max:120',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:30',
            'is_active' => 'nullable|boolean',
        ]);

        Branch::create([
            'code' => strtoupper($validated['code']),
            'name' => $validated['name'],
            'address' => $validated['address'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect(portal_route('admin.master.index', ['tab' => 'branches']))
            ->with('success', "Cabang '{$validated['name']}' berhasil ditambahkan.");
    }

    public function updateBranch(Request $request, int $id): RedirectResponse
    {
        $branch = Branch::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:30',
            'is_active' => 'nullable|boolean',
        ]);

        $branch->update([
            'name' => $validated['name'],
            'address' => $validated['address'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect(portal_route('admin.master.index', ['tab' => 'branches']))
            ->with('success', "Cabang '{$branch->name}' berhasil diperbarui.");
    }

    public function destroyBranch(int $id): RedirectResponse
    {
        Branch::findOrFail($id)->delete();

        return redirect(portal_route('admin.master.index', ['tab' => 'branches']))
            ->with('success', 'Cabang workshop berhasil dihapus.');
    }

    // ==========================================
    // 4. MASTER STAF & TEKNISI
    // ==========================================
    public function storeStaff(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email',
            'tech_code' => 'required|string|max:30|unique:users,tech_code',
            'role' => 'required|in:technician,admin',
            'phone' => 'nullable|string|max:30',
            'specialization' => 'nullable|string|max:120',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'tech_code' => strtoupper($validated['tech_code']),
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
            'specialization' => $validated['specialization'] ?? null,
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        return redirect(portal_route('admin.master.index', ['tab' => 'staff']))
            ->with('success', "Staf '{$validated['name']}' berhasil ditambahkan.");
    }

    public function updateStaff(Request $request, int $id): RedirectResponse
    {
        $staff = User::whereIn('role', ['admin', 'technician'])->findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => "required|email|max:100|unique:users,email,{$id}",
            'role' => 'required|in:technician,admin',
            'phone' => 'nullable|string|max:30',
            'specialization' => 'nullable|string|max:120',
            'password' => 'nullable|string|min:6',
            'is_active' => 'nullable|boolean',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
            'specialization' => $validated['specialization'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $staff->update($data);

        return redirect(portal_route('admin.master.index', ['tab' => 'staff']))
            ->with('success', "Data staf '{$staff->name}' berhasil diperbarui.");
    }

    // ==========================================
    // 5. MASTER STATUS SERVIS
    // ==========================================
    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $status = OrderStatusMaster::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:80',
            'step' => 'required|integer|min:0|max:7',
            'badge_color' => 'required|in:gray,brand,amber,emerald,red',
            'description' => 'nullable|string|max:255',
            'sort_order' => 'required|integer|min:1|max:99',
            'is_active' => 'nullable|boolean',
        ]);

        $status->update([
            'name' => $validated['name'],
            'step' => $validated['step'],
            'badge_color' => $validated['badge_color'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect(portal_route('admin.master.index', ['tab' => 'statuses']))
            ->with('success', "Status '{$status->name}' berhasil diperbarui.");
    }

    public function updateStockStatus(Request $request, int $id): RedirectResponse
    {
        $ss = StockStatus::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:80',
            'min_qty' => 'required|integer|min:0',
            'max_qty' => 'nullable|integer|min:0',
            'badge_color' => 'required|in:gray,brand,amber,emerald,red',
            'sort_order' => 'required|integer|min:1|max:99',
            'is_active' => 'nullable|boolean',
        ]);

        $ss->update([
            'name' => $validated['name'],
            'min_qty' => $validated['min_qty'],
            'max_qty' => $validated['max_qty'],
            'badge_color' => $validated['badge_color'],
            'sort_order' => $validated['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect(portal_route('admin.master.index', ['tab' => 'statuses']))
            ->with('success', "Status stok '{$ss->name}' berhasil diperbarui.");
    }

    // ==========================================
    // 6. MASTER METODE PEMBAYARAN
    // ==========================================
    public function storePaymentMethod(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:40|unique:payment_methods,code',
            'name' => 'required|string|max:80',
            'channel' => 'required|in:cashier,online,both',
            'is_active' => 'nullable|boolean',
        ]);

        PaymentMethod::create([
            'code' => strtoupper($validated['code']),
            'name' => $validated['name'],
            'channel' => $validated['channel'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect(portal_route('admin.master.index', ['tab' => 'payment-methods']))
            ->with('success', "Metode pembayaran '{$validated['name']}' berhasil ditambahkan.");
    }

    public function updatePaymentMethod(Request $request, int $id): RedirectResponse
    {
        $pm = PaymentMethod::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:80',
            'channel' => 'required|in:cashier,online,both',
            'is_active' => 'nullable|boolean',
        ]);

        $pm->update([
            'name' => $validated['name'],
            'channel' => $validated['channel'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect(portal_route('admin.master.index', ['tab' => 'payment-methods']))
            ->with('success', "Metode pembayaran '{$pm->name}' berhasil diperbarui.");
    }

    public function destroyPaymentMethod(int $id): RedirectResponse
    {
        PaymentMethod::findOrFail($id)->delete();

        return redirect(portal_route('admin.master.index', ['tab' => 'payment-methods']))
            ->with('success', 'Metode pembayaran berhasil dihapus.');
    }

    // ==========================================
    // 7. MASTER SUMBER PELANGGAN (lead_sources)
    // ==========================================
    public function storeLeadSource(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:lead_sources,code',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
        ]);
        LeadSource::create($validated + ['is_active' => true]);

        return redirect(portal_route('admin.master.index', ['tab' => 'lookups']))
            ->with('success', "Lead Source '{$validated['name']}' berhasil ditambahkan.");
    }

    public function destroyLeadSource(int $id): RedirectResponse
    {
        LeadSource::findOrFail($id)->delete();

        return redirect(portal_route('admin.master.index', ['tab' => 'lookups']))
            ->with('success', 'Lead Source berhasil dihapus.');
    }

    // ==========================================
    // 8. MASTER GEJALA KERUSAKAN (symptom_categories)
    // ==========================================
    public function storeSymptom(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:symptom_categories,code',
            'name' => 'required|string|max:120',
            'description' => 'nullable|string|max:255',
        ]);
        SymptomCategory::create($validated + ['is_active' => true]);

        return redirect(portal_route('admin.master.index', ['tab' => 'lookups']))
            ->with('success', "Gejala '{$validated['name']}' berhasil ditambahkan.");
    }

    public function destroySymptom(int $id): RedirectResponse
    {
        SymptomCategory::findOrFail($id)->delete();

        return redirect(portal_route('admin.master.index', ['tab' => 'lookups']))
            ->with('success', 'Kategori gejala berhasil dihapus.');
    }

    // ==========================================
    // 9. MASTER KERUSAKAN TEKNIS (fault_categories)
    // ==========================================
    public function storeFault(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:fault_categories,code',
            'name' => 'required|string|max:120',
            'description' => 'nullable|string|max:255',
        ]);
        FaultCategory::create($validated + ['is_active' => true]);

        return redirect(portal_route('admin.master.index', ['tab' => 'lookups']))
            ->with('success', "Fault Category '{$validated['name']}' berhasil ditambahkan.");
    }

    public function destroyFault(int $id): RedirectResponse
    {
        FaultCategory::findOrFail($id)->delete();

        return redirect(portal_route('admin.master.index', ['tab' => 'lookups']))
            ->with('success', 'Kategori kerusakan berhasil dihapus.');
    }
}
