# -*- coding: utf-8 -*-
import os
import shutil

index_path = r"c:\laragon\www\sercomp\html-to-design\index.html"
public_index_path = r"c:\laragon\www\sercomp\public\html-to-design\index.html"

with open(index_path, "r", encoding="utf-8") as f:
    content = f.read()

# 1. Update Header Badge: 12 Files -> 14 Files & FigCraft
content = content.replace(
    '12 Files &bull; Figma / Artboard Ready',
    '14 Files &bull; FigCraft Interactive Studio Ready'
)

# 2. Add FigCraft Hero Card before <!-- FEATURED MASTER CANVAS CARD -->
figcraft_card = """    <!-- FEATURED FIGCRAFT INTERACTIVE PROTOTYPE CARD -->
    <div class="p-6 rounded-3xl bg-gradient-to-r from-sky-950 via-slate-900 to-emerald-950 border-2 border-sky-500/50 shadow-2xl flex flex-wrap items-center justify-between gap-6 relative overflow-hidden">
      <div class="flex items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-sky-600 to-emerald-500 text-white flex items-center justify-center text-3xl shadow-lg shadow-sky-600/30">
          <i class="bi bi-diagram-3-fill"></i>
        </div>
        <div>
          <div class="flex items-center gap-2">
            <span class="px-2.5 py-0.5 rounded bg-sky-500/20 text-sky-300 text-xs font-mono font-bold border border-sky-500/40">FIGCRAFT ENGINE</span>
            <span class="px-2.5 py-0.5 rounded bg-emerald-500/20 text-emerald-300 text-xs font-mono font-bold border border-emerald-500/40">INTERACTIVE PROTOTYPE</span>
            <h3 class="text-xl font-black text-white">figcraft_prototype.html &bull; Studio &amp; Connected Wires</h3>
          </div>
          <p class="text-xs text-slate-300 mt-1 max-w-2xl">
            Kanvas Interaktif FigCraft dengan <strong>28 Kabel Koneksi Prototype (SVG Noodles)</strong> yang menghubungkan seluruh 13 layar (Alur Konsumen, Workshop Teknisi, hingga Kasir &amp; CRM BI) lengkap dengan mode presentasi interaktif yang dapat diklik langsung.
          </p>
        </div>
      </div>

      <div class="flex items-center gap-3">
        <a href="figcraft_prototype.html" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-sky-600 to-emerald-600 hover:from-sky-500 hover:to-emerald-500 text-white font-bold text-xs shadow-lg shadow-sky-600/30 flex items-center gap-2 transition transform hover:-translate-y-0.5">
          <i class="bi bi-play-circle-fill text-sm"></i>
          <span>Buka FigCraft Studio</span>
        </a>
        <a href="sercomp_master_prototype.figcraft" download class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white border border-slate-700 font-bold text-xs flex items-center gap-1.5 transition">
          <i class="bi bi-download text-sky-400"></i>
          <span>Unduh .figcraft</span>
        </a>
      </div>
    </div>
"""

content = content.replace('    <!-- FEATURED MASTER CANVAS CARD -->', figcraft_card + '\n    <!-- FEATURED MASTER CANVAS CARD -->')

# 3. Update Gallery Title
content = content.replace(
    'Daftar 11 Berkas Antarmuka Mandiri (Screens Pack)',
    'Daftar 13 Berkas Antarmuka Mandiri (Screens Pack)'
)
content = content.replace(
    '11 Berkas &bull; Siap Drag & Drop ke Figma',
    '13 Berkas &bull; Siap Drag & Drop ke Figma & FigCraft'
)

# 4. Add Screen 12 and Screen 13 Cards after Screen 11
screens_12_13 = """
        <!-- SCREEN 12 -->
        <div class="bg-slate-900 border border-slate-800 hover:border-amber-500/50 rounded-2xl p-5 shadow-lg flex flex-col justify-between transition group">
          <div class="space-y-3">
            <div class="flex items-center justify-between">
              <span class="w-8 h-8 rounded-lg bg-amber-500/20 text-amber-400 font-black text-sm flex items-center justify-center font-mono">12</span>
              <span class="text-[11px] font-mono text-slate-400 bg-slate-800 px-2 py-0.5 rounded">1440 × 960 px</span>
            </div>
            <div>
              <h4 class="text-sm font-bold text-white group-hover:text-amber-300 transition">Kasir POS &amp; Meja Serah Terima Unit</h4>
              <p class="text-xs text-slate-400 mt-1 line-clamp-2">
                Penerimaan pelunasan perbaikan (Tunai, EDC, QRIS Dinamis), serah terima unit bergaransi, dan pencetakan kuitansi kasir.
              </p>
            </div>
            <div class="flex items-center gap-2 text-[10px] font-mono text-slate-400">
              <span class="px-2 py-0.5 rounded bg-slate-800 text-slate-300">Kasir &amp; POS</span>
            </div>
          </div>
          <div class="pt-4 mt-4 border-t border-slate-800 flex items-center justify-between">
            <span class="text-[11px] font-mono text-slate-500 truncate max-w-[150px]">12_technician_cashier.html</span>
            <a href="12_technician_cashier.html" target="_blank" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-sky-600 text-slate-200 hover:text-white font-bold text-xs flex items-center gap-1 transition">
              <span>Buka</span> <i class="bi bi-box-arrow-up-right"></i>
            </a>
          </div>
        </div>

        <!-- SCREEN 13 -->
        <div class="bg-slate-900 border border-slate-800 hover:border-sky-500/50 rounded-2xl p-5 shadow-lg flex flex-col justify-between transition group">
          <div class="space-y-3">
            <div class="flex items-center justify-between">
              <span class="w-8 h-8 rounded-lg bg-sky-500/20 text-sky-400 font-black text-sm flex items-center justify-center font-mono">13</span>
              <span class="text-[11px] font-mono text-slate-400 bg-slate-800 px-2 py-0.5 rounded">1440 × 960 px</span>
            </div>
            <div>
              <h4 class="text-sm font-bold text-white group-hover:text-sky-300 transition">Customer CRM &amp; Analitik BI</h4>
              <p class="text-xs text-slate-400 mt-1 line-clamp-2">
                Segmentasi 42 pelanggan personal &amp; corporate, metrik loyalitas CSAT 4.92/5, dan ekspor data analitik Business Intelligence (.csv).
              </p>
            </div>
            <div class="flex items-center gap-2 text-[10px] font-mono text-slate-400">
              <span class="px-2 py-0.5 rounded bg-slate-800 text-slate-300">Eksekutif &amp; BI</span>
            </div>
          </div>
          <div class="pt-4 mt-4 border-t border-slate-800 flex items-center justify-between">
            <span class="text-[11px] font-mono text-slate-500 truncate max-w-[150px]">13_admin_crm_bi.html</span>
            <a href="13_admin_crm_bi.html" target="_blank" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-sky-600 text-slate-200 hover:text-white font-bold text-xs flex items-center gap-1 transition">
              <span>Buka</span> <i class="bi bi-box-arrow-up-right"></i>
            </a>
          </div>
        </div>
"""

content = content.replace('        <!-- SCREEN 11 -->', screens_12_13 + '        <!-- SCREEN 11 -->')

with open(index_path, "w", encoding="utf-8") as f:
    f.write(content)

shutil.copy2(index_path, public_index_path)
print("Updated index.html in both html-to-design and public/html-to-design successfully!")
