<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\FaultCategory;
use App\Models\LeadSource;
use App\Models\OrderStatusMaster;
use App\Models\PaymentMethod;
use App\Models\ServiceAddon;
use App\Models\StockStatus;
use App\Models\SymptomCategory;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $addons = [
            [
                'code' => 'ADDON-CLEANING',
                'name' => 'Deep Cleaning & Dust Removal',
                'price' => 50000,
                'description' => 'Pembersihan debu menyeluruh pada kipas heatsink, exhaust, dan slot motherboard.',
                'is_active' => true,
            ],
            [
                'code' => 'ADDON-REPASTA',
                'name' => 'Repasta Thermal Arctic MX-4 High-Performance',
                'price' => 75000,
                'description' => 'Penggantian pasta pendingin performa tinggi pada CPU & GPU untuk mencegah overheat.',
                'is_active' => true,
            ],
            [
                'code' => 'ADDON-BACKUP',
                'name' => 'Backup & Migrasi Data (hingga 100GB)',
                'price' => 100000,
                'description' => 'Pencadangan data penting sebelum instalasi ulang atau penggantian storage.',
                'is_active' => true,
            ],
            [
                'code' => 'ADDON-OS',
                'name' => 'Instalasi OS + Driver Resmi',
                'price' => 150000,
                'description' => 'Instalasi sistem operasi bersih beserta seluruh driver perangkat keras.',
                'is_active' => true,
            ],
        ];

        foreach ($addons as $addon) {
            ServiceAddon::updateOrCreate(['code' => $addon['code']], $addon);
        }

        $branches = [
            [
                'code' => 'JKT-PST-01',
                'name' => 'SerComp Jakarta Pusat (Hub Utama)',
                'address' => 'Jl. Jend. Sudirman Kav. 21, Jakarta Pusat',
                'phone' => '0812-9876-5432',
                'is_active' => true,
            ],
            [
                'code' => 'JKT-SLT-02',
                'name' => 'SerComp Jakarta Selatan (Kemang)',
                'address' => 'Jl. Kemang Raya No. 88, Jakarta Selatan',
                'phone' => '0813-7788-9900',
                'is_active' => true,
            ],
            [
                'code' => 'BDG-01',
                'name' => 'SerComp Bandung (Dago)',
                'address' => 'Jl. Ir. H. Juanda No. 112, Bandung',
                'phone' => '0857-1122-3344',
                'is_active' => true,
            ],
        ];

        foreach ($branches as $branch) {
            Branch::updateOrCreate(['code' => $branch['code']], $branch);
        }

        // 3. Master Status Servis (9 Status Siklus Servis)
        $statuses = [
            ['code' => 'Booking', 'name' => 'Booking', 'step' => 1, 'badge_color' => 'gray', 'description' => 'Reservasi baru dibuat oleh pelanggan', 'is_terminal' => false, 'sort_order' => 1],
            ['code' => 'Di Workshop', 'name' => 'Di Workshop', 'step' => 2, 'badge_color' => 'brand', 'description' => 'Unit diterima di workshop dan ditugaskan ke teknisi', 'is_terminal' => false, 'sort_order' => 2],
            ['code' => 'Approval Biaya', 'name' => 'Approval Biaya', 'step' => 3, 'badge_color' => 'amber', 'description' => 'Estimasi biaya terkunci menunggu persetujuan pelanggan', 'is_terminal' => false, 'sort_order' => 3],
            ['code' => 'Paid', 'name' => 'Paid', 'step' => 4, 'badge_color' => 'emerald', 'description' => 'Pembayaran DP atau lunas telah terkonfirmasi', 'is_terminal' => false, 'sort_order' => 4],
            ['code' => 'Reparasi', 'name' => 'Reparasi', 'step' => 5, 'badge_color' => 'brand', 'description' => 'Teknisi sedang melakukan perbaikan hardware', 'is_terminal' => false, 'sort_order' => 5],
            ['code' => 'Selesai', 'name' => 'Selesai', 'step' => 6, 'badge_color' => 'emerald', 'description' => 'Perbaikan selesai & lolos Dual-Evidence QC', 'is_terminal' => false, 'sort_order' => 6],
            ['code' => 'Diserahkan', 'name' => 'Diserahkan', 'step' => 7, 'badge_color' => 'amber', 'description' => 'Unit diserahkan ke penerima; timer SLA 24 jam aktif', 'is_terminal' => false, 'sort_order' => 7],
            ['code' => 'Closed', 'name' => 'Closed', 'step' => 7, 'badge_color' => 'emerald', 'description' => 'Tiket ditutup permanen & e-Warranty 90 hari aktif', 'is_terminal' => true, 'sort_order' => 8],
            ['code' => 'Dibatalkan', 'name' => 'Dibatalkan', 'step' => 0, 'badge_color' => 'red', 'description' => 'Dibatalkan oleh pelanggan sebelum reparasi', 'is_terminal' => true, 'sort_order' => 9],
        ];

        foreach ($statuses as $st) {
            OrderStatusMaster::updateOrCreate(['code' => $st['code']], $st);
        }

        // 4. Master Metode Pembayaran
        $paymentMethods = [
            ['code' => 'CASH', 'name' => 'Tunai / Kasir', 'channel' => 'cashier', 'is_active' => true],
            ['code' => 'EDC_TRANSFER', 'name' => 'Transfer Bank / EDC', 'channel' => 'cashier', 'is_active' => true],
            ['code' => 'QRIS', 'name' => 'QRIS Dinamis', 'channel' => 'both', 'is_active' => true],
        ];

        foreach ($paymentMethods as $pm) {
            PaymentMethod::updateOrCreate(['code' => $pm['code']], $pm);
        }

        // 5. Master Sumber Pelanggan (lead_sources)
        $leadSources = [
            ['code' => 'Website Direct', 'name' => 'Website Direct', 'description' => 'Pelanggan datang langsung melalui website resmi SerComp'],
            ['code' => 'Google Ads', 'name' => 'Google Ads', 'description' => 'Kampanye pencarian Google Search & Maps'],
            ['code' => 'Instagram', 'name' => 'Instagram', 'description' => 'Konten & iklan Instagram @sercomp.id'],
            ['code' => 'Walk-in', 'name' => 'Walk-in Workshop', 'description' => 'Pelanggan datang langsung ke gerai workshop'],
            ['code' => 'Corporate B2B', 'name' => 'Corporate B2B', 'description' => 'Klien perusahaan & kontrak maintenance'],
        ];
        foreach ($leadSources as $ls) {
            LeadSource::updateOrCreate(['code' => $ls['code']], $ls);
        }

        // 6. Master Kategori Gejala Kerusakan (symptom_categories)
        $symptoms = [
            ['code' => 'Power Failure', 'name' => 'Power Failure (Mati Total / No Power)', 'description' => 'Unit tidak menyala atau mati mendadak'],
            ['code' => 'Thermal/Overheat', 'name' => 'Thermal / Overheat / Throttling', 'description' => 'Suhu CPU/GPU tinggi dan kipas berisik'],
            ['code' => 'Display Artifact', 'name' => 'Display Artifact / Blank / Bergaris', 'description' => 'Layar blank, berkedip, atau bergaris'],
            ['code' => 'Storage Crash', 'name' => 'Storage Crash / Boot Lambat / BSOD', 'description' => 'OS gagal boot, lambat, atau blue screen'],
            ['code' => 'Fluid Spill', 'name' => 'Fluid Spill (Ketumpahan Cairan)', 'description' => 'Kerusakan akibat air, kopi, atau cairan lain'],
        ];
        foreach ($symptoms as $sym) {
            SymptomCategory::updateOrCreate(['code' => $sym['code']], $sym);
        }

        // 7. Master Kategori Kerusakan Teknis (fault_categories)
        $faults = [
            ['code' => 'IC Power / Mosfet', 'name' => 'IC Power / Mosfet / Short VCore', 'description' => 'Korsleting jalur daya pada motherboard'],
            ['code' => 'Cooling Hardware', 'name' => 'Cooling Hardware (Fan / Heatsink / Paste)', 'description' => 'Kipas macet atau pasta termal kering'],
            ['code' => 'Panel Substrate', 'name' => 'Panel Substrate / Kabel eDP / LVDS', 'description' => 'Panel LCD retak atau kabel fleksibel rusak'],
            ['code' => 'Storage Sector', 'name' => 'Storage Sector / SSD / RAM', 'description' => 'Bad sector HDD/SSD atau modul RAM error'],
            ['code' => 'Fluid Corrosion', 'name' => 'Fluid Corrosion / Korosi Motherboard', 'description' => 'Korosi pin dan jalur PCB akibat cairan'],
        ];
        foreach ($faults as $flt) {
            FaultCategory::updateOrCreate(['code' => $flt['code']], $flt);
        }

        // 8. Master Status Stok Suku Cadang (stock_statuses)
        $stockStatuses = [
            ['code' => 'OUT_OF_STOCK', 'name' => 'Habis', 'min_qty' => 0, 'max_qty' => 0, 'badge_color' => 'red', 'sort_order' => 1, 'is_active' => true],
            ['code' => 'LOW_STOCK', 'name' => 'Menipis', 'min_qty' => 1, 'max_qty' => 3, 'badge_color' => 'amber', 'sort_order' => 2, 'is_active' => true],
            ['code' => 'AVAILABLE', 'name' => 'Tersedia', 'min_qty' => 4, 'max_qty' => null, 'badge_color' => 'emerald', 'sort_order' => 3, 'is_active' => true],
        ];
        foreach ($stockStatuses as $ss) {
            StockStatus::updateOrCreate(['code' => $ss['code']], $ss);
        }
    }
}
