# -*- coding: utf-8 -*-
"""
Generator for figcraft_prototype.html
Builds a complete, modern FigCraft Studio & Interactive Prototype Player for SerComp.
"""

import os
import shutil

HTML_DIR = r"c:\laragon\www\sercomp\html-to-design"
PUBLIC_HTML_DIR = r"c:\laragon\www\sercomp\public\html-to-design"

figcraft_studio_html = """<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SerComp - FigCraft Design &amp; Interactive Prototype Studio</title>

  <!-- Tailwind CSS & Bootstrap Icons & Google Fonts -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            fc: {
              bg: '#121620',
              canvas: '#0c0f17',
              panel: '#181e2b',
              border: '#273248',
              hover: '#222b3d',
              brand: '#0284c7',
              brandHover: '#0369a1',
              accent: '#38bdf8',
              wire: '#0ea5e9',
              wireWorkshop: '#10b981',
              wireAdmin: '#f59e0b'
            }
          },
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
            mono: ['"JetBrains Mono"', 'monospace']
          }
        }
      }
    }
  </script>

  <style>
    /* Dot Grid Canvas */
    .figcraft-grid {
      background-color: #0c0f17;
      background-image: radial-gradient(rgba(255, 255, 255, 0.1) 1.2px, transparent 1.2px);
      background-size: 24px 24px;
    }

    /* Scrollbars */
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: #121620; }
    ::-webkit-scrollbar-thumb { background: #273248; border-radius: 9999px; }
    ::-webkit-scrollbar-thumb:hover { background: #0284c7; }

    /* Animated Wire Pulse */
    @keyframes wireDash {
      to { stroke-dashoffset: -40; }
    }
    .wire-animated {
      stroke-dasharray: 8 6;
      animation: wireDash 1.2s linear infinite;
    }

    /* Hotspot hint flash */
    @keyframes pulseHotspot {
      0% { box-shadow: 0 0 0 0 rgba(2, 132, 199, 0.7); }
      70% { box-shadow: 0 0 0 16px rgba(2, 132, 199, 0); }
      100% { box-shadow: 0 0 0 0 rgba(2, 132, 199, 0); }
    }
    .hotspot-flash {
      animation: pulseHotspot 0.8s ease-out;
      border: 2px solid #38bdf8 !important;
      background: rgba(14, 165, 233, 0.25) !important;
    }
  </style>
</head>
<body class="bg-[#0c0f17] text-slate-100 font-sans antialiased h-screen flex flex-col overflow-hidden select-none">

  <!-- ========================================================================= -->
  <!-- 1. TOP APP BAR (FIGCRAFT STUDIO TOOLBAR) -->
  <!-- ========================================================================= -->
  <header class="h-14 bg-fc-panel border-b border-fc-border px-3 flex items-center justify-between gap-3 shrink-0 z-40 shadow-lg">
    
    <!-- Left: App Brand & Document Title -->
    <div class="flex items-center gap-3">
      <div class="flex items-center gap-2 pr-3 border-r border-fc-border">
        <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-sky-600 to-cyan-500 text-white font-black text-sm flex items-center justify-center shadow-md shadow-sky-500/20">
          FC
        </div>
        <div>
          <div class="flex items-center gap-1.5 leading-none">
            <span class="font-bold text-xs text-white">FigCraft</span>
            <span class="text-[9px] uppercase font-mono px-1.5 py-0.5 rounded bg-sky-500/20 text-sky-400 border border-sky-500/30">Pro Engine</span>
          </div>
          <span class="text-[10px] text-slate-400 font-mono">v1.0.0 &bull; Open-Source</span>
        </div>
      </div>

      <!-- Document Name -->
      <div class="flex items-center gap-2">
        <span class="text-xs font-semibold text-slate-200">SerComp_Master_System.figcraft</span>
        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
        <span class="text-[10px] text-slate-400 font-mono hidden md:inline">13 Layar &bull; 28 Koneksi Wires</span>
      </div>
    </div>

    <!-- Center: Mode Switcher & Tools -->
    <div class="flex items-center gap-2">
      <!-- Tools -->
      <div class="flex items-center bg-fc-bg p-1 rounded-lg border border-fc-border">
        <button id="tool-select" onclick="setTool('select')" class="tool-btn px-2.5 py-1 text-xs rounded font-medium text-slate-300 hover:text-white hover:bg-fc-hover active:bg-sky-600 transition" title="Select (V)">
          <i class="bi bi-cursor-fill"></i>
        </button>
        <button id="tool-hand" onclick="setTool('hand')" class="tool-btn px-2.5 py-1 text-xs rounded font-medium text-slate-300 hover:text-white hover:bg-fc-hover transition" title="Hand Tool (H)">
          <i class="bi bi-hand-index"></i>
        </button>
      </div>

      <!-- Mode Switcher: Design vs Prototype -->
      <div class="flex items-center bg-black/40 p-1 rounded-xl border border-fc-border">
        <button id="btn-mode-design" onclick="switchStudioMode('design')" class="px-3 py-1.5 text-xs font-bold rounded-lg transition flex items-center gap-1.5 text-slate-400 hover:text-white">
          <i class="bi bi-palette"></i>
          <span>Design</span>
        </button>
        <button id="btn-mode-prototype" onclick="switchStudioMode('prototype')" class="px-3 py-1.5 text-xs font-bold rounded-lg transition flex items-center gap-1.5 bg-gradient-to-r from-sky-600 to-blue-600 text-white shadow-md shadow-sky-600/30">
          <i class="bi bi-diagram-3-fill"></i>
          <span>Prototype</span>
          <span class="text-[9px] bg-white/20 px-1 rounded-full">Wires</span>
        </button>
      </div>

      <!-- Flow Filter (Prototype Mode) -->
      <div id="flow-filter-wrapper" class="flex items-center gap-1.5 bg-fc-bg px-2.5 py-1 rounded-lg border border-fc-border text-xs">
        <span class="text-slate-400 text-[10px] font-mono">FLOW:</span>
        <select id="flow-filter-select" onchange="filterPrototypeWires(this.value)" class="bg-transparent text-xs text-sky-400 font-semibold focus:outline-none cursor-pointer">
          <option value="all" class="bg-slate-900 text-white">Semua Alur (28 Koneksi)</option>
          <option value="consumer" class="bg-slate-900 text-sky-300">Alur 1: Konsumen &amp; Reservasi</option>
          <option value="workshop" class="bg-slate-900 text-emerald-300">Alur 2: Workshop Teknisi</option>
          <option value="admin_pos" class="bg-slate-900 text-amber-300">Alur 3: Kasir, Faktur &amp; CRM</option>
        </select>
      </div>
    </div>

    <!-- Right: Play Prototype & Export -->
    <div class="flex items-center gap-2">
      <!-- Zoom Controls -->
      <div class="flex items-center gap-1 bg-fc-bg px-2 py-1 rounded-lg border border-fc-border text-xs font-mono">
        <button onclick="adjustZoom(-0.1)" class="px-1 text-slate-400 hover:text-white">-</button>
        <span id="zoom-indicator" class="w-10 text-center font-bold text-sky-400">70%</span>
        <button onclick="adjustZoom(0.1)" class="px-1 text-slate-400 hover:text-white">+</button>
        <button onclick="resetZoom()" class="ml-1 px-1.5 py-0.5 rounded text-[10px] bg-slate-800 text-slate-300 hover:bg-slate-700">Fit</button>
      </div>

      <!-- PLAY PROTOTYPE BUTTON (Primary Action) -->
      <button onclick="launchInteractivePlayer('frame_01_landing')" class="px-3.5 py-1.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-500 hover:from-emerald-500 hover:to-teal-400 text-white font-bold text-xs flex items-center gap-2 shadow-lg shadow-emerald-600/30 transition transform hover:-translate-y-0.5 active:translate-y-0" title="Play Prototype (P)">
        <i class="bi bi-play-fill text-sm"></i>
        <span>Play Prototype</span>
        <kbd class="text-[9px] bg-black/30 px-1 py-0.5 rounded font-mono">P</kbd>
      </button>

      <!-- Download .figcraft -->
      <a href="sercomp_master_prototype.figcraft" download class="px-3 py-1.5 rounded-xl bg-fc-bg hover:bg-fc-hover text-slate-300 hover:text-white border border-fc-border text-xs font-semibold flex items-center gap-1.5 transition" title="Unduh Arsip .figcraft Asli">
        <i class="bi bi-download text-xs text-sky-400"></i>
        <span class="hidden sm:inline">.figcraft</span>
      </a>
    </div>
  </header>

  <!-- ========================================================================= -->
  <!-- 2. STUDIO WORKSPACE (3-COLUMN: LAYERS | CANVAS STAGE | INSPECTOR) -->
  <!-- ========================================================================= -->
  <div class="flex-1 flex overflow-hidden relative">

    <!-- LEFT PANEL: PAGES & LAYERS TREE -->
    <aside id="left-panel" class="w-72 bg-fc-panel border-r border-fc-border flex flex-col shrink-0 z-20">
      
      <!-- Panel Header Tabs -->
      <div class="flex items-center border-b border-fc-border text-xs font-bold text-slate-400">
        <button id="tab-layers-btn" class="flex-1 py-2.5 px-3 border-b-2 border-sky-500 text-white flex items-center justify-center gap-1.5">
          <i class="bi bi-layers-fill text-sky-400"></i>
          <span>Layar &amp; Frames (13)</span>
        </button>
      </div>

      <!-- Layers Tree List -->
      <div class="flex-1 overflow-y-auto p-2 space-y-3 text-xs">
        
        <!-- Section: Alur Konsumen -->
        <div>
          <div class="px-2 py-1 text-[10px] font-bold text-sky-400 font-mono tracking-wider uppercase flex items-center justify-between">
            <span>Alur 1: Konsumen &amp; Reservasi</span>
            <span class="text-slate-500">5 Frames</span>
          </div>
          <div class="space-y-0.5 mt-1">
            <button onclick="focusFrame('frame_01_landing')" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-fc-hover flex items-center justify-between group transition">
              <div class="flex items-center gap-2 truncate">
                <i class="bi bi-window text-sky-400 text-xs"></i>
                <span class="truncate font-medium text-slate-200">01. Landing Page</span>
              </div>
              <span class="text-[10px] font-mono text-slate-500 group-hover:text-sky-400">Start</span>
            </button>
            <button onclick="focusFrame('frame_02_booking')" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-fc-hover flex items-center justify-between group transition">
              <div class="flex items-center gap-2 truncate">
                <i class="bi bi-ui-checks text-sky-400 text-xs"></i>
                <span class="truncate font-medium text-slate-200">02. Form Reservasi</span>
              </div>
              <span class="text-[10px] font-mono text-slate-500">Wizard</span>
            </button>
            <button onclick="focusFrame('frame_03_waiting')" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-fc-hover flex items-center justify-between group transition">
              <div class="flex items-center gap-2 truncate">
                <i class="bi bi-clock-history text-sky-400 text-xs"></i>
                <span class="truncate font-medium text-slate-200">03. Portal: Triage / Cek Fisik</span>
              </div>
              <span class="text-[10px] font-mono text-slate-500">Step 1</span>
            </button>
            <button onclick="focusFrame('frame_04_approval')" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-fc-hover flex items-center justify-between group transition">
              <div class="flex items-center gap-2 truncate">
                <i class="bi bi-qr-code text-sky-400 text-xs"></i>
                <span class="truncate font-medium text-slate-200">04. Portal: Approval &amp; QRIS</span>
              </div>
              <span class="text-[10px] font-mono text-slate-500">Step 3</span>
            </button>
            <button onclick="focusFrame('frame_05_handover')" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-fc-hover flex items-center justify-between group transition">
              <div class="flex items-center gap-2 truncate">
                <i class="bi bi-shield-check text-sky-400 text-xs"></i>
                <span class="truncate font-medium text-slate-200">05. Portal: Handover &amp; SLA</span>
              </div>
              <span class="text-[10px] font-mono text-slate-500">Step 6</span>
            </button>
          </div>
        </div>

        <!-- Section: Alur Workshop -->
        <div>
          <div class="px-2 py-1 text-[10px] font-bold text-emerald-400 font-mono tracking-wider uppercase flex items-center justify-between">
            <span>Alur 2: Workshop Teknisi</span>
            <span class="text-slate-500">5 Frames</span>
          </div>
          <div class="space-y-0.5 mt-1">
            <button onclick="focusFrame('frame_06_login')" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-fc-hover flex items-center justify-between group transition">
              <div class="flex items-center gap-2 truncate">
                <i class="bi bi-lock-fill text-emerald-400 text-xs"></i>
                <span class="truncate font-medium text-slate-200">06. Login Teknisi &amp; Admin</span>
              </div>
              <span class="text-[10px] font-mono text-slate-500">Auth</span>
            </button>
            <button onclick="focusFrame('frame_07_dashboard')" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-fc-hover flex items-center justify-between group transition">
              <div class="flex items-center gap-2 truncate">
                <i class="bi bi-speedometer2 text-emerald-400 text-xs"></i>
                <span class="truncate font-medium text-slate-200">07. Dasbor KPI Workshop</span>
              </div>
              <span class="text-[10px] font-mono text-slate-500">KPI</span>
            </button>
            <button onclick="focusFrame('frame_08_orders')" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-fc-hover flex items-center justify-between group transition">
              <div class="flex items-center gap-2 truncate">
                <i class="bi bi-list-task text-emerald-400 text-xs"></i>
                <span class="truncate font-medium text-slate-200">08. Antrean Servis (24 Tiket)</span>
              </div>
              <span class="text-[10px] font-mono text-slate-500">Orders</span>
            </button>
            <button onclick="focusFrame('frame_09_workbench')" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-fc-hover flex items-center justify-between group transition">
              <div class="flex items-center gap-2 truncate">
                <i class="bi bi-tools text-emerald-400 text-xs"></i>
                <span class="truncate font-medium text-slate-200">09. Meja Kerja Diagnosa</span>
              </div>
              <span class="text-[10px] font-mono text-slate-500">Workbench</span>
            </button>
            <button onclick="focusFrame('frame_10_spareparts')" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-fc-hover flex items-center justify-between group transition">
              <div class="flex items-center gap-2 truncate">
                <i class="bi bi-box-seam text-emerald-400 text-xs"></i>
                <span class="truncate font-medium text-slate-200">10. Stok Suku Cadang (16 SKU)</span>
              </div>
              <span class="text-[10px] font-mono text-slate-500">Parts</span>
            </button>
          </div>
        </div>

        <!-- Section: Alur Admin & POS -->
        <div>
          <div class="px-2 py-1 text-[10px] font-bold text-amber-400 font-mono tracking-wider uppercase flex items-center justify-between">
            <span>Alur 3: Kasir, Faktur &amp; BI</span>
            <span class="text-slate-500">3 Frames</span>
          </div>
          <div class="space-y-0.5 mt-1">
            <button onclick="focusFrame('frame_11_invoice')" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-fc-hover flex items-center justify-between group transition">
              <div class="flex items-center gap-2 truncate">
                <i class="bi bi-receipt text-amber-400 text-xs"></i>
                <span class="truncate font-medium text-slate-200">11. Faktur Invoice Resmi A4</span>
              </div>
              <span class="text-[10px] font-mono text-slate-500">A4 Print</span>
            </button>
            <button onclick="focusFrame('frame_12_cashier')" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-fc-hover flex items-center justify-between group transition">
              <div class="flex items-center gap-2 truncate">
                <i class="bi bi-cash-stack text-amber-400 text-xs"></i>
                <span class="truncate font-medium text-slate-200">12. Kasir POS &amp; Serah Terima</span>
              </div>
              <span class="text-[10px] font-mono text-slate-500">POS</span>
            </button>
            <button onclick="focusFrame('frame_13_crm')" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-fc-hover flex items-center justify-between group transition">
              <div class="flex items-center gap-2 truncate">
                <i class="bi bi-pie-chart-fill text-amber-400 text-xs"></i>
                <span class="truncate font-medium text-slate-200">13. Customer CRM &amp; Analitik BI</span>
              </div>
              <span class="text-[10px] font-mono text-slate-500">BI CRM</span>
            </button>
          </div>
        </div>

      </div>

      <!-- Quick Info Footer in Left Panel -->
      <div class="p-3 border-t border-fc-border bg-fc-bg text-[11px] text-slate-400 space-y-1">
        <div class="flex justify-between items-center">
          <span>Target Engine:</span>
          <strong class="text-white font-mono">FigCraft 2026</strong>
        </div>
        <div class="flex justify-between items-center">
          <span>Interaction Flow:</span>
          <strong class="text-emerald-400">100% Fully Connected</strong>
        </div>
      </div>
    </aside>

    <!-- CENTER: INFINITE CANVAS STAGE -->
    <main id="canvas-container" class="flex-1 figcraft-grid overflow-auto relative cursor-grab active:cursor-grabbing">
      
      <!-- Transform Canvas Wrapper -->
      <div id="canvas-stage" class="p-16 relative" style="transform: scale(0.65); transform-origin: top left; width: 8500px; height: 4200px;">
        
        <!-- SVG PROTOTYPE CONNECTION NOODLES OVERLAY -->
        <svg id="prototype-svg-layer" class="absolute inset-0 pointer-events-none z-30" style="width: 8500px; height: 4200px;">
          <!-- SVG Definitions (Arrowheads, Gradients, Filters) -->
          <defs>
            <marker id="arrow-consumer" markerWidth="10" markerHeight="10" refX="7" refY="3.5" orient="auto">
              <polygon points="0 0, 10 3.5, 0 7" fill="#0284c7" />
            </marker>
            <marker id="arrow-workshop" markerWidth="10" markerHeight="10" refX="7" refY="3.5" orient="auto">
              <polygon points="0 0, 10 3.5, 0 7" fill="#10b981" />
            </marker>
            <marker id="arrow-admin" markerWidth="10" markerHeight="10" refX="7" refY="3.5" orient="auto">
              <polygon points="0 0, 10 3.5, 0 7" fill="#f59e0b" />
            </marker>
            <filter id="glow-wire" x="-20%" y="-20%" width="140%" height="140%">
              <feGaussianBlur stdDeviation="3" result="blur" />
              <feComposite in="SourceGraphic" in2="blur" operator="over" />
            </filter>
          </defs>

          <!-- PROTOTYPE WIRES WILL BE INJECTED OR DRAWN HERE DYNAMICALLY -->
          <g id="wires-group-consumer"></g>
          <g id="wires-group-workshop"></g>
          <g id="wires-group-admin"></g>
        </svg>

        <!-- FLOATING PROTOTYPE WIRE TRIGGER BADGES CONTAINER -->
        <div id="wire-badges-container" class="absolute inset-0 pointer-events-auto z-30"></div>

        <!-- ================================================================= -->
        <!-- ROW 1: CONSUMER JOURNEY (5 FRAMES) -->
        <!-- ================================================================= -->
        <div class="mb-4 flex items-center gap-3">
          <div class="w-3 h-8 bg-sky-500 rounded-full"></div>
          <div>
            <h2 class="text-xl font-black text-white tracking-wide">FLOW 1: CONSUMER SERVICE JOURNEY</h2>
            <p class="text-xs text-sky-400 font-mono">Alur Reservasi Servis &rarr; Diagnosa Triage &rarr; Lembar Persetujuan QRIS &rarr; SLA 24h &amp; Garansi</p>
          </div>
        </div>

        <div class="flex gap-16 mb-28">
          
          <!-- FRAME 01: LANDING PAGE -->
          <div id="frame_01_landing" class="artboard-box flex flex-col shrink-0" style="width: 1440px;">
            <div class="frame-header flex items-center justify-between px-4 py-2.5 bg-fc-panel border border-fc-border rounded-t-2xl">
              <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-sky-500"></span>
                <strong class="text-sm text-white font-bold">01. Landing Page (Beranda Konsumen)</strong>
                <span class="text-xs font-mono text-slate-400 bg-fc-bg px-2 py-0.5 rounded border border-fc-border">1440 × 960</span>
              </div>
              <button onclick="launchInteractivePlayer('frame_01_landing')" class="px-2.5 py-1 rounded bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold flex items-center gap-1 shadow">
                <i class="bi bi-play-fill"></i> Play Start
              </button>
            </div>
            <div class="frame-body bg-white rounded-b-2xl border-x border-b border-fc-border overflow-hidden shadow-2xl relative" style="height: 960px;">
              <iframe src="01_landing_page.html" class="w-full h-full border-0 pointer-events-none"></iframe>
              <!-- Hotspot Overlay Markers (Design & Wire Source Points) -->
              <div id="hs-01-booking" class="absolute left-[135px] top-[410px] w-56 h-14 rounded-xl border-2 border-sky-400 bg-sky-500/20 flex items-center justify-center font-bold text-xs text-sky-300 shadow-lg pointer-events-auto cursor-pointer hover:bg-sky-500/40" onclick="selectConnection('int_01_booking')">
                <span class="w-3 h-3 rounded-full bg-sky-400 animate-ping absolute -top-1 -right-1"></span>
                ● On Click: Booking Form
              </div>
              <div id="hs-01-track" class="absolute left-[135px] top-[490px] w-56 h-12 rounded-xl border-2 border-sky-400 bg-sky-500/20 flex items-center justify-center font-bold text-xs text-sky-300 shadow-lg pointer-events-auto cursor-pointer hover:bg-sky-500/40" onclick="selectConnection('int_01_tracking')">
                ● On Click: Lacak Tiket
              </div>
              <div id="hs-01-login" class="absolute right-12 top-4 w-36 h-10 rounded-lg border-2 border-emerald-400 bg-emerald-500/20 flex items-center justify-center font-bold text-[11px] text-emerald-300 shadow-lg pointer-events-auto cursor-pointer hover:bg-emerald-500/40" onclick="selectConnection('int_01_login')">
                ● Login Teknisi
              </div>
            </div>
          </div>

          <!-- FRAME 02: BOOKING FORM -->
          <div id="frame_02_booking" class="artboard-box flex flex-col shrink-0" style="width: 1440px;">
            <div class="frame-header flex items-center justify-between px-4 py-2.5 bg-fc-panel border border-fc-border rounded-t-2xl">
              <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-sky-500"></span>
                <strong class="text-sm text-white font-bold">02. Form Reservasi Servis 4 Langkah</strong>
                <span class="text-xs font-mono text-slate-400 bg-fc-bg px-2 py-0.5 rounded border border-fc-border">1440 × 960</span>
              </div>
              <button onclick="launchInteractivePlayer('frame_02_booking')" class="px-2.5 py-1 rounded bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold flex items-center gap-1 shadow">
                <i class="bi bi-play-fill"></i> Play
              </button>
            </div>
            <div class="frame-body bg-white rounded-b-2xl border-x border-b border-fc-border overflow-hidden shadow-2xl relative" style="height: 960px;">
              <iframe src="02_booking_form.html" class="w-full h-full border-0 pointer-events-none"></iframe>
              <div id="hs-02-submit" class="absolute right-[160px] bottom-[80px] w-72 h-14 rounded-xl border-2 border-sky-400 bg-sky-500/20 flex items-center justify-center font-bold text-xs text-sky-300 shadow-lg pointer-events-auto cursor-pointer hover:bg-sky-500/40" onclick="selectConnection('int_02_submit')">
                ● Submit &rarr; Lacak Tiket
              </div>
            </div>
          </div>

          <!-- FRAME 03: TRACKING WAITING -->
          <div id="frame_03_waiting" class="artboard-box flex flex-col shrink-0" style="width: 1440px;">
            <div class="frame-header flex items-center justify-between px-4 py-2.5 bg-fc-panel border border-fc-border rounded-t-2xl">
              <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-sky-500"></span>
                <strong class="text-sm text-white font-bold">03. Portal Konsumen - Tahap 1: Triage Cek Fisik</strong>
                <span class="text-xs font-mono text-slate-400 bg-fc-bg px-2 py-0.5 rounded border border-fc-border">1440 × 960</span>
              </div>
              <button onclick="launchInteractivePlayer('frame_03_waiting')" class="px-2.5 py-1 rounded bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold flex items-center gap-1 shadow">
                <i class="bi bi-play-fill"></i> Play
              </button>
            </div>
            <div class="frame-body bg-white rounded-b-2xl border-x border-b border-fc-border overflow-hidden shadow-2xl relative" style="height: 960px;">
              <iframe src="03_tracking_portal_step1_waiting.html" class="w-full h-full border-0 pointer-events-none"></iframe>
              <div id="hs-03-approval" class="absolute right-[120px] top-[260px] w-64 h-14 rounded-xl border-2 border-emerald-400 bg-emerald-500/20 flex items-center justify-center font-bold text-xs text-emerald-300 shadow-lg pointer-events-auto cursor-pointer hover:bg-emerald-500/40" onclick="selectConnection('int_03_approval')">
                ● Buka Persetujuan Biaya
              </div>
            </div>
          </div>

          <!-- FRAME 04: APPROVAL & QRIS -->
          <div id="frame_04_approval" class="artboard-box flex flex-col shrink-0" style="width: 1440px;">
            <div class="frame-header flex items-center justify-between px-4 py-2.5 bg-fc-panel border border-fc-border rounded-t-2xl">
              <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-sky-500"></span>
                <strong class="text-sm text-white font-bold">04. Portal Konsumen - Tahap 3: Persetujuan Biaya &amp; QRIS</strong>
                <span class="text-xs font-mono text-slate-400 bg-fc-bg px-2 py-0.5 rounded border border-fc-border">1440 × 960</span>
              </div>
              <button onclick="launchInteractivePlayer('frame_04_approval')" class="px-2.5 py-1 rounded bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold flex items-center gap-1 shadow">
                <i class="bi bi-play-fill"></i> Play
              </button>
            </div>
            <div class="frame-body bg-white rounded-b-2xl border-x border-b border-fc-border overflow-hidden shadow-2xl relative" style="height: 960px;">
              <iframe src="04_tracking_portal_step3_approval.html" class="w-full h-full border-0 pointer-events-none"></iframe>
              <div id="hs-04-pay-qris" class="absolute right-[100px] bottom-[110px] w-72 h-16 rounded-xl border-2 border-emerald-400 bg-emerald-500/30 flex items-center justify-center font-bold text-xs text-emerald-200 shadow-lg pointer-events-auto cursor-pointer hover:bg-emerald-500/50" onclick="selectConnection('int_04_pay_qris')">
                ● Setuju &amp; Bayar QRIS &rarr; SLA
              </div>
              <div id="hs-04-invoice" class="absolute right-[390px] bottom-[110px] w-48 h-16 rounded-xl border-2 border-slate-400 bg-slate-500/20 flex items-center justify-center font-bold text-xs text-slate-200 shadow-lg pointer-events-auto cursor-pointer hover:bg-slate-500/40" onclick="selectConnection('int_04_invoice')">
                ● Draft Invoice A4
              </div>
            </div>
          </div>

          <!-- FRAME 05: HANDOVER & SLA -->
          <div id="frame_05_handover" class="artboard-box flex flex-col shrink-0" style="width: 1440px;">
            <div class="frame-header flex items-center justify-between px-4 py-2.5 bg-fc-panel border border-fc-border rounded-t-2xl">
              <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-sky-500"></span>
                <strong class="text-sm text-white font-bold">05. Portal Konsumen - Tahap 6: Handover &amp; e-Warranty SLA</strong>
                <span class="text-xs font-mono text-slate-400 bg-fc-bg px-2 py-0.5 rounded border border-fc-border">1440 × 960</span>
              </div>
              <button onclick="launchInteractivePlayer('frame_05_handover')" class="px-2.5 py-1 rounded bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold flex items-center gap-1 shadow">
                <i class="bi bi-play-fill"></i> Play
              </button>
            </div>
            <div class="frame-body bg-white rounded-b-2xl border-x border-b border-fc-border overflow-hidden shadow-2xl relative" style="height: 960px;">
              <iframe src="05_tracking_portal_step6_handover_sla.html" class="w-full h-full border-0 pointer-events-none"></iframe>
              <div id="hs-05-invoice" class="absolute left-[380px] bottom-[130px] w-64 h-14 rounded-xl border-2 border-amber-400 bg-amber-500/20 flex items-center justify-center font-bold text-xs text-amber-200 shadow-lg pointer-events-auto cursor-pointer hover:bg-amber-500/40" onclick="selectConnection('int_05_invoice')">
                ● Cetak Faktur Lunas A4
              </div>
              <div id="hs-05-new-booking" class="absolute left-[660px] bottom-[130px] w-56 h-14 rounded-xl border-2 border-sky-400 bg-sky-500/20 flex items-center justify-center font-bold text-xs text-sky-200 shadow-lg pointer-events-auto cursor-pointer hover:bg-sky-500/40" onclick="selectConnection('int_05_new_booking')">
                ● Reservasi Baru
              </div>
            </div>
          </div>

        </div>

        <!-- ================================================================= -->
        <!-- ROW 2: WORKSHOP OPERATIONS & DIAGNOSIS (5 FRAMES) -->
        <!-- ================================================================= -->
        <div class="mb-4 flex items-center gap-3">
          <div class="w-3 h-8 bg-emerald-500 rounded-full"></div>
          <div>
            <h2 class="text-xl font-black text-white tracking-wide">FLOW 2: WORKSHOP &amp; TECHNICIAN OPERATIONS</h2>
            <p class="text-xs text-emerald-400 font-mono">Autentikasi Internal &rarr; Dasbor KPI Omzet &rarr; Antrean 24 Tiket &rarr; Meja Kerja Dual-Evidence &rarr; Gudang Spareparts</p>
          </div>
        </div>

        <div class="flex gap-16 mb-28">
          
          <!-- FRAME 06: LOGIN TEKNISI -->
          <div id="frame_06_login" class="artboard-box flex flex-col shrink-0" style="width: 1440px;">
            <div class="frame-header flex items-center justify-between px-4 py-2.5 bg-fc-panel border border-fc-border rounded-t-2xl">
              <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                <strong class="text-sm text-white font-bold">06. Login Teknisi &amp; Admin Workshop</strong>
                <span class="text-xs font-mono text-slate-400 bg-fc-bg px-2 py-0.5 rounded border border-fc-border">1440 × 960</span>
              </div>
              <button onclick="launchInteractivePlayer('frame_06_login')" class="px-2.5 py-1 rounded bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold flex items-center gap-1 shadow">
                <i class="bi bi-play-fill"></i> Play
              </button>
            </div>
            <div class="frame-body bg-white rounded-b-2xl border-x border-b border-fc-border overflow-hidden shadow-2xl relative" style="height: 960px;">
              <iframe src="06_technician_login.html" class="w-full h-full border-0 pointer-events-none"></iframe>
              <div id="hs-06-login-admin" class="absolute left-[540px] top-[600px] w-80 h-14 rounded-xl border-2 border-emerald-400 bg-emerald-500/20 flex items-center justify-center font-bold text-xs text-emerald-300 shadow-lg pointer-events-auto cursor-pointer hover:bg-emerald-500/40" onclick="selectConnection('int_06_login_admin')">
                ● Masuk sebagai Admin &rarr; Dashboard
              </div>
              <div id="hs-06-login-tech" class="absolute left-[540px] top-[665px] w-80 h-10 rounded-xl border-2 border-sky-400 bg-sky-500/20 flex items-center justify-center font-bold text-xs text-sky-300 shadow-lg pointer-events-auto cursor-pointer hover:bg-sky-500/40" onclick="selectConnection('int_06_login_tech')">
                ● Masuk sebagai Teknisi &rarr; Meja Kerja
              </div>
            </div>
          </div>

          <!-- FRAME 07: DASHBOARD KPI -->
          <div id="frame_07_dashboard" class="artboard-box flex flex-col shrink-0" style="width: 1440px;">
            <div class="frame-header flex items-center justify-between px-4 py-2.5 bg-fc-panel border border-fc-border rounded-t-2xl">
              <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                <strong class="text-sm text-white font-bold">07. Dasbor KPI Workshop (Omzet Rp 48.7M, SLA 98.2%)</strong>
                <span class="text-xs font-mono text-slate-400 bg-fc-bg px-2 py-0.5 rounded border border-fc-border">1440 × 960</span>
              </div>
              <button onclick="launchInteractivePlayer('frame_07_dashboard')" class="px-2.5 py-1 rounded bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold flex items-center gap-1 shadow">
                <i class="bi bi-play-fill"></i> Play
              </button>
            </div>
            <div class="frame-body bg-white rounded-b-2xl border-x border-b border-fc-border overflow-hidden shadow-2xl relative" style="height: 960px;">
              <iframe src="07_technician_dashboard_kpi.html" class="w-full h-full border-0 pointer-events-none"></iframe>
              <!-- Hotspots on sidebar -->
              <div id="hs-07-orders" class="absolute left-4 top-[170px] w-56 h-10 rounded-lg border-2 border-emerald-400 bg-emerald-500/20 flex items-center justify-center font-bold text-[11px] text-emerald-300 pointer-events-auto cursor-pointer hover:bg-emerald-500/40" onclick="selectConnection('int_07_orders')">
                ● Sidebar: Antrean (24)
              </div>
              <div id="hs-07-workbench" class="absolute left-4 top-[220px] w-56 h-10 rounded-lg border-2 border-emerald-400 bg-emerald-500/20 flex items-center justify-center font-bold text-[11px] text-emerald-300 pointer-events-auto cursor-pointer hover:bg-emerald-500/40" onclick="selectConnection('int_07_workbench')">
                ● Sidebar: Meja Kerja
              </div>
              <div id="hs-07-spareparts" class="absolute left-4 top-[270px] w-56 h-10 rounded-lg border-2 border-emerald-400 bg-emerald-500/20 flex items-center justify-center font-bold text-[11px] text-emerald-300 pointer-events-auto cursor-pointer hover:bg-emerald-500/40" onclick="selectConnection('int_07_spareparts')">
                ● Sidebar: Suku Cadang
              </div>
              <div id="hs-07-cashier" class="absolute left-4 top-[320px] w-56 h-10 rounded-lg border-2 border-amber-400 bg-amber-500/20 flex items-center justify-center font-bold text-[11px] text-amber-300 pointer-events-auto cursor-pointer hover:bg-amber-500/40" onclick="selectConnection('int_07_cashier')">
                ● Sidebar: Kasir POS
              </div>
              <div id="hs-07-crm" class="absolute left-4 top-[370px] w-56 h-10 rounded-lg border-2 border-amber-400 bg-amber-500/20 flex items-center justify-center font-bold text-[11px] text-amber-300 pointer-events-auto cursor-pointer hover:bg-amber-500/40" onclick="selectConnection('int_07_crm')">
                ● Sidebar: CRM &amp; BI
              </div>
            </div>
          </div>

          <!-- FRAME 08: SERVICE ORDERS QUEUE -->
          <div id="frame_08_orders" class="artboard-box flex flex-col shrink-0" style="width: 1440px;">
            <div class="frame-header flex items-center justify-between px-4 py-2.5 bg-fc-panel border border-fc-border rounded-t-2xl">
              <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                <strong class="text-sm text-white font-bold">08. Antrean Servis Unit (24 Tiket Laptop &amp; PC)</strong>
                <span class="text-xs font-mono text-slate-400 bg-fc-bg px-2 py-0.5 rounded border border-fc-border">1440 × 960</span>
              </div>
              <button onclick="launchInteractivePlayer('frame_08_orders')" class="px-2.5 py-1 rounded bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold flex items-center gap-1 shadow">
                <i class="bi bi-play-fill"></i> Play
              </button>
            </div>
            <div class="frame-body bg-white rounded-b-2xl border-x border-b border-fc-border overflow-hidden shadow-2xl relative" style="height: 960px;">
              <iframe src="08_technician_service_orders.html" class="w-full h-full border-0 pointer-events-none"></iframe>
              <div id="hs-08-open-ticket" class="absolute right-[40px] top-[320px] w-48 h-10 rounded-lg border-2 border-emerald-400 bg-emerald-500/30 flex items-center justify-center font-bold text-xs text-emerald-200 pointer-events-auto cursor-pointer hover:bg-emerald-500/50" onclick="selectConnection('int_08_open_ticket')">
                ● Buka Meja Kerja #001
              </div>
            </div>
          </div>

          <!-- FRAME 09: TECHNICIAN WORKBENCH -->
          <div id="frame_09_workbench" class="artboard-box flex flex-col shrink-0" style="width: 1440px;">
            <div class="frame-header flex items-center justify-between px-4 py-2.5 bg-fc-panel border border-fc-border rounded-t-2xl">
              <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                <strong class="text-sm text-white font-bold">09. Meja Kerja Diagnosa Multimeter &amp; Dual-Evidence</strong>
                <span class="text-xs font-mono text-slate-400 bg-fc-bg px-2 py-0.5 rounded border border-fc-border">1440 × 960</span>
              </div>
              <button onclick="launchInteractivePlayer('frame_09_workbench')" class="px-2.5 py-1 rounded bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold flex items-center gap-1 shadow">
                <i class="bi bi-play-fill"></i> Play
              </button>
            </div>
            <div class="frame-body bg-white rounded-b-2xl border-x border-b border-fc-border overflow-hidden shadow-2xl relative" style="height: 960px;">
              <iframe src="09_technician_workbench.html" class="w-full h-full border-0 pointer-events-none"></iframe>
              <div id="hs-09-parts" class="absolute right-[110px] top-[240px] w-64 h-12 rounded-lg border-2 border-sky-400 bg-sky-500/20 flex items-center justify-center font-bold text-xs text-sky-200 pointer-events-auto cursor-pointer hover:bg-sky-500/40" onclick="selectConnection('int_09_spareparts')">
                ● Ambil Part dari Gudang
              </div>
              <div id="hs-09-complete" class="absolute right-[110px] bottom-[100px] w-64 h-14 rounded-lg border-2 border-emerald-400 bg-emerald-500/30 flex items-center justify-center font-bold text-xs text-emerald-200 pointer-events-auto cursor-pointer hover:bg-emerald-500/50" onclick="selectConnection('int_09_complete')">
                ● Servis Selesai &rarr; Faktur
              </div>
              <div id="hs-09-cashier" class="absolute right-[390px] bottom-[100px] w-56 h-14 rounded-lg border-2 border-amber-400 bg-amber-500/20 flex items-center justify-center font-bold text-xs text-amber-200 pointer-events-auto cursor-pointer hover:bg-amber-500/40" onclick="selectConnection('int_09_cashier')">
                ● Kirim ke Kasir POS
              </div>
            </div>
          </div>

          <!-- FRAME 10: SPAREPARTS INVENTORY -->
          <div id="frame_10_spareparts" class="artboard-box flex flex-col shrink-0" style="width: 1440px;">
            <div class="frame-header flex items-center justify-between px-4 py-2.5 bg-fc-panel border border-fc-border rounded-t-2xl">
              <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                <strong class="text-sm text-white font-bold">10. Manajemen Stok Suku Cadang (16 SKU)</strong>
                <span class="text-xs font-mono text-slate-400 bg-fc-bg px-2 py-0.5 rounded border border-fc-border">1440 × 960</span>
              </div>
              <button onclick="launchInteractivePlayer('frame_10_spareparts')" class="px-2.5 py-1 rounded bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold flex items-center gap-1 shadow">
                <i class="bi bi-play-fill"></i> Play
              </button>
            </div>
            <div class="frame-body bg-white rounded-b-2xl border-x border-b border-fc-border overflow-hidden shadow-2xl relative" style="height: 960px;">
              <iframe src="10_technician_spareparts.html" class="w-full h-full border-0 pointer-events-none"></iframe>
              <div id="hs-10-back-workbench" class="absolute left-[320px] top-[75px] w-48 h-10 rounded-lg border-2 border-emerald-400 bg-emerald-500/20 flex items-center justify-center font-bold text-xs text-emerald-200 pointer-events-auto cursor-pointer hover:bg-emerald-500/40" onclick="selectConnection('int_10_back_workbench')">
                ● Kembali ke Meja Kerja
              </div>
            </div>
          </div>

        </div>

        <!-- ================================================================= -->
        <!-- ROW 3: BILLING, POS & ANALYTICS (3 FRAMES) -->
        <!-- ================================================================= -->
        <div class="mb-4 flex items-center gap-3">
          <div class="w-3 h-8 bg-amber-500 rounded-full"></div>
          <div>
            <h2 class="text-xl font-black text-white tracking-wide">FLOW 3: BILLING, POS &amp; BUSINESS INTELLIGENCE</h2>
            <p class="text-xs text-amber-400 font-mono">Faktur Cetak A4 Berstempel Lunas Digital &rarr; Meja Kasir POS &rarr; Database CRM &amp; Analitik BI</p>
          </div>
        </div>

        <div class="flex gap-16 mb-16">
          
          <!-- FRAME 11: INVOICE A4 PRINT -->
          <div id="frame_11_invoice" class="artboard-box flex flex-col shrink-0" style="width: 794px;">
            <div class="frame-header flex items-center justify-between px-4 py-2.5 bg-fc-panel border border-fc-border rounded-t-2xl">
              <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                <strong class="text-sm text-white font-bold">11. Faktur Invoice Resmi Format A4</strong>
                <span class="text-xs font-mono text-slate-400 bg-fc-bg px-2 py-0.5 rounded border border-fc-border">794 × 1123 (A4)</span>
              </div>
              <button onclick="launchInteractivePlayer('frame_11_invoice')" class="px-2.5 py-1 rounded bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold flex items-center gap-1 shadow">
                <i class="bi bi-play-fill"></i> Play
              </button>
            </div>
            <div class="frame-body bg-white rounded-b-2xl border-x border-b border-fc-border overflow-hidden shadow-2xl relative" style="height: 1123px;">
              <iframe src="11_invoice_receipt_a4.html" class="w-full h-full border-0 pointer-events-none"></iframe>
              <div id="hs-11-back-dash" class="absolute right-8 top-6 w-36 h-10 rounded-lg border-2 border-slate-400 bg-slate-500/20 flex items-center justify-center font-bold text-[11px] text-slate-300 pointer-events-auto cursor-pointer hover:bg-slate-500/40" onclick="selectConnection('int_11_back_dash')">
                ● Tutup &rarr; Dashboard
              </div>
            </div>
          </div>

          <!-- FRAME 12: KASIR POS -->
          <div id="frame_12_cashier" class="artboard-box flex flex-col shrink-0" style="width: 1440px;">
            <div class="frame-header flex items-center justify-between px-4 py-2.5 bg-fc-panel border border-fc-border rounded-t-2xl">
              <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                <strong class="text-sm text-white font-bold">12. Kasir POS &amp; Meja Serah Terima Unit</strong>
                <span class="text-xs font-mono text-slate-400 bg-fc-bg px-2 py-0.5 rounded border border-fc-border">1440 × 960</span>
              </div>
              <button onclick="launchInteractivePlayer('frame_12_cashier')" class="px-2.5 py-1 rounded bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold flex items-center gap-1 shadow">
                <i class="bi bi-play-fill"></i> Play
              </button>
            </div>
            <div class="frame-body bg-white rounded-b-2xl border-x border-b border-fc-border overflow-hidden shadow-2xl relative" style="height: 960px;">
              <iframe src="12_technician_cashier.html" class="w-full h-full border-0 pointer-events-none"></iframe>
              <div id="hs-12-invoice" class="absolute right-[120px] top-[330px] w-36 h-10 rounded-lg border-2 border-amber-400 bg-amber-500/20 flex items-center justify-center font-bold text-[11px] text-amber-200 pointer-events-auto cursor-pointer hover:bg-amber-500/40" onclick="selectConnection('int_12_print_invoice')">
                ● Cetak Invoice A4
              </div>
            </div>
          </div>

          <!-- FRAME 13: CUSTOMER CRM -->
          <div id="frame_13_crm" class="artboard-box flex flex-col shrink-0" style="width: 1440px;">
            <div class="frame-header flex items-center justify-between px-4 py-2.5 bg-fc-panel border border-fc-border rounded-t-2xl">
              <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                <strong class="text-sm text-white font-bold">13. Customer CRM &amp; Analitik BI</strong>
                <span class="text-xs font-mono text-slate-400 bg-fc-bg px-2 py-0.5 rounded border border-fc-border">1440 × 960</span>
              </div>
              <button onclick="launchInteractivePlayer('frame_13_crm')" class="px-2.5 py-1 rounded bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold flex items-center gap-1 shadow">
                <i class="bi bi-play-fill"></i> Play
              </button>
            </div>
            <div class="frame-body bg-white rounded-b-2xl border-x border-b border-fc-border overflow-hidden shadow-2xl relative" style="height: 960px;">
              <iframe src="13_admin_crm_bi.html" class="w-full h-full border-0 pointer-events-none"></iframe>
              <div id="hs-13-orders" class="absolute right-[50px] top-[340px] w-36 h-10 rounded-lg border-2 border-sky-400 bg-sky-500/20 flex items-center justify-center font-bold text-[11px] text-sky-200 pointer-events-auto cursor-pointer hover:bg-sky-500/40" onclick="selectConnection('int_13_orders')">
                ● Lihat Tiket
              </div>
            </div>
          </div>

        </div>

      </div>
    </main>

    <!-- RIGHT PANEL: DESIGN & PROTOTYPE INSPECTOR -->
    <aside id="right-panel" class="w-80 bg-fc-panel border-l border-fc-border flex flex-col shrink-0 z-20 overflow-y-auto">
      
      <!-- Panel Header -->
      <div class="p-3 border-b border-fc-border flex items-center justify-between">
        <div class="flex items-center gap-2">
          <i class="bi bi-sliders2 text-sky-400"></i>
          <span class="text-xs font-bold text-white uppercase tracking-wider">Inspector</span>
        </div>
        <span id="inspector-mode-tag" class="text-[10px] px-2 py-0.5 rounded-full bg-sky-500/20 text-sky-400 border border-sky-500/30 font-mono font-bold">Prototype Mode</span>
      </div>

      <div class="p-4 space-y-5 text-xs">
        
        <!-- Interactive Connection Details Card -->
        <div class="p-3.5 rounded-xl bg-fc-bg border border-fc-border space-y-3">
          <div class="flex items-center justify-between border-b border-fc-border pb-2">
            <span class="text-[10px] uppercase font-bold text-slate-400 font-mono">Selected Interaction</span>
            <span id="insp-status-badge" class="px-2 py-0.5 rounded text-[10px] bg-emerald-500/20 text-emerald-400 font-semibold font-mono">Active Wire</span>
          </div>
          
          <div>
            <label class="text-[10px] text-slate-400 font-medium">TRIGGER EVENT</label>
            <div id="insp-trigger" class="mt-1 flex items-center gap-2 px-2.5 py-1.5 rounded-lg bg-fc-panel border border-fc-border font-mono font-bold text-white">
              <i class="bi bi-hand-index-thumb text-sky-400"></i>
              <span>On Click (Tap)</span>
            </div>
          </div>

          <div>
            <label class="text-[10px] text-slate-400 font-medium">ACTION TYPE</label>
            <div id="insp-action" class="mt-1 flex items-center gap-2 px-2.5 py-1.5 rounded-lg bg-fc-panel border border-fc-border font-mono font-bold text-white">
              <i class="bi bi-arrow-right-circle-fill text-emerald-400"></i>
              <span>Navigate To</span>
            </div>
          </div>

          <div>
            <label class="text-[10px] text-slate-400 font-medium">DESTINATION SCREEN</label>
            <div id="insp-destination" class="mt-1 flex items-center gap-2 px-2.5 py-1.5 rounded-lg bg-fc-panel border border-fc-border font-semibold text-sky-300">
              <i class="bi bi-window text-sky-400"></i>
              <span id="insp-dest-name">02. Form Reservasi Servis</span>
            </div>
          </div>

          <div>
            <label class="text-[10px] text-slate-400 font-medium">ANIMATION TRANSITION</label>
            <div class="mt-1 grid grid-cols-2 gap-2 text-[11px] font-mono">
              <div class="px-2 py-1.5 rounded bg-fc-panel border border-fc-border text-slate-300">
                <span class="text-slate-500 block text-[9px]">TYPE</span>
                <span id="insp-anim-type" class="font-bold text-white">Smart Animate</span>
              </div>
              <div class="px-2 py-1.5 rounded bg-fc-panel border border-fc-border text-slate-300">
                <span class="text-slate-500 block text-[9px]">DURATION</span>
                <span id="insp-anim-dur" class="font-bold text-sky-400">300ms ease-out</span>
              </div>
            </div>
          </div>

          <!-- Test Button -->
          <button id="btn-test-connection" onclick="testCurrentConnection()" class="w-full py-2 rounded-xl bg-gradient-to-r from-sky-600 to-blue-600 hover:from-sky-500 hover:to-blue-500 text-white font-bold text-xs flex items-center justify-center gap-2 shadow-lg shadow-sky-600/20 transition">
            <i class="bi bi-play-circle-fill"></i>
            <span>Test Connection in Player</span>
          </button>
        </div>

        <!-- Design System Tokens Quick View -->
        <div class="p-3.5 rounded-xl bg-fc-bg border border-fc-border space-y-2.5">
          <span class="text-[10px] uppercase font-bold text-slate-400 font-mono block">Color Variables &amp; Tokens</span>
          <div class="grid grid-cols-2 gap-2 text-[10px] font-mono">
            <div class="flex items-center gap-2 p-1.5 rounded bg-fc-panel border border-fc-border">
              <span class="w-3.5 h-3.5 rounded bg-[#0284c7]"></span>
              <div>
                <span class="text-slate-300 font-bold block">Primary</span>
                <span class="text-slate-500">#0284c7</span>
              </div>
            </div>
            <div class="flex items-center gap-2 p-1.5 rounded bg-fc-panel border border-fc-border">
              <span class="w-3.5 h-3.5 rounded bg-[#059669]"></span>
              <div>
                <span class="text-slate-300 font-bold block">Success</span>
                <span class="text-slate-500">#059669</span>
              </div>
            </div>
            <div class="flex items-center gap-2 p-1.5 rounded bg-fc-panel border border-fc-border">
              <span class="w-3.5 h-3.5 rounded bg-[#d97706]"></span>
              <div>
                <span class="text-slate-300 font-bold block">Warning</span>
                <span class="text-slate-500">#d97706</span>
              </div>
            </div>
            <div class="flex items-center gap-2 p-1.5 rounded bg-fc-panel border border-fc-border">
              <span class="w-3.5 h-3.5 rounded bg-[#090d16]"></span>
              <div>
                <span class="text-slate-300 font-bold block">Dark Slate</span>
                <span class="text-slate-500">#090d16</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Academic & Architecture Badge -->
        <div class="p-3 rounded-xl bg-gradient-to-br from-slate-900 to-sky-950 border border-sky-900/50 text-[11px] space-y-1.5">
          <div class="flex items-center gap-1.5 text-sky-400 font-bold font-mono">
            <i class="bi bi-mortarboard-fill"></i>
            <span>RBD-2026 Nusa Mandiri</span>
          </div>
          <p class="text-slate-300 text-[10px] leading-relaxed">
            Prototipe SerComp mencakup seluruh alur konsumen, kasir, meja kerja teknisi hardware, hingga analisis bisnis digital.
          </p>
        </div>

      </div>
    </aside>

  </div>

  <!-- ========================================================================= -->
  <!-- 3. FULLSCREEN INTERACTIVE PROTOTYPE PLAYER (PRESENTATION VIEW) -->
  <!-- ========================================================================= -->
  <div id="interactive-player-modal" class="fixed inset-0 z-50 bg-[#090d16]/95 backdrop-blur-xl flex flex-col hidden transition-all duration-300">
    
    <!-- Player Top Bar -->
    <header class="h-14 bg-black/60 border-b border-slate-800 px-4 flex items-center justify-between gap-4 shrink-0">
      
      <!-- Left: Screen Info & Flow Name -->
      <div class="flex items-center gap-3">
        <button onclick="closeInteractivePlayer()" class="p-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition" title="Kembali ke Canvas (Esc)">
          <i class="bi bi-chevron-left text-sm"></i>
        </button>
        <div>
          <div class="flex items-center gap-2">
            <span id="player-screen-title" class="text-sm font-bold text-white">01. Landing Page</span>
            <span class="px-2 py-0.5 rounded text-[10px] bg-sky-500/20 text-sky-300 font-mono font-semibold">Interactive Prototype</span>
          </div>
          <div class="text-[11px] text-slate-400 font-mono">
            <span id="player-step-counter">Layar 1 dari 13</span> &bull; <span class="text-emerald-400">Klik tombol mana pun pada layar untuk simulasi alur</span>
          </div>
        </div>
      </div>

      <!-- Center: Screen Dropdown Switcher -->
      <div class="flex items-center gap-2">
        <button onclick="stepPlayer(-1)" class="p-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300" title="Layar Sebelumnya (&larr;)">
          <i class="bi bi-arrow-left text-xs"></i>
        </button>
        <select id="player-screen-select" onchange="navigateToFrame(this.value)" class="bg-slate-900 border border-slate-700 text-xs text-sky-400 font-semibold px-3 py-1.5 rounded-xl focus:outline-none cursor-pointer">
          <option value="frame_01_landing">01. Landing Page (Beranda)</option>
          <option value="frame_02_booking">02. Form Reservasi Servis 4 Langkah</option>
          <option value="frame_03_waiting">03. Portal: Triage / Cek Fisik</option>
          <option value="frame_04_approval">04. Portal: Approval Biaya &amp; QRIS</option>
          <option value="frame_05_handover">05. Portal: Handover &amp; SLA 24h</option>
          <option value="frame_06_login">06. Login Teknisi &amp; Admin</option>
          <option value="frame_07_dashboard">07. Dasbor KPI Workshop</option>
          <option value="frame_08_orders">08. Antrean Servis (24 Tiket)</option>
          <option value="frame_09_workbench">09. Meja Kerja Diagnosa</option>
          <option value="frame_10_spareparts">10. Stok Suku Cadang (16 SKU)</option>
          <option value="frame_11_invoice">11. Faktur Invoice Resmi A4</option>
          <option value="frame_12_cashier">12. Kasir POS &amp; Serah Terima</option>
          <option value="frame_13_crm">13. Customer CRM &amp; Analitik BI</option>
        </select>
        <button onclick="stepPlayer(1)" class="p-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300" title="Layar Selanjutnya (&rarr;)">
          <i class="bi bi-arrow-right text-xs"></i>
        </button>
      </div>

      <!-- Right: Device Controls & Restart -->
      <div class="flex items-center gap-2">
        <button onclick="toggleHotspotHints()" id="btn-toggle-hotspots" class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-medium flex items-center gap-1.5" title="Tampilkan Panduan Titik Klik">
          <i class="bi bi-lightbulb-fill text-amber-400"></i>
          <span>Hotspots</span>
        </button>

        <button onclick="restartPrototype()" class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-medium flex items-center gap-1.5" title="Mulai Ulang Alur (R)">
          <i class="bi bi-arrow-counterclockwise text-xs"></i>
          <span>Restart (R)</span>
        </button>

        <button onclick="closeInteractivePlayer()" class="px-3 py-1.5 rounded-lg bg-red-600/80 hover:bg-red-500 text-white text-xs font-bold transition flex items-center gap-1.5">
          <i class="bi bi-x-lg"></i>
          <span>Exit</span>
        </button>
      </div>

    </header>

    <!-- Player Screen Presentation Body -->
    <div id="player-viewport" class="flex-1 overflow-auto p-4 flex items-center justify-center relative bg-[#06090e]" onclick="flashHotspotHints(event)">
      
      <!-- Interactive Frame Display Shell (MacBook / Desktop Mockup) -->
      <div id="player-frame-shell" class="bg-white rounded-2xl shadow-2xl overflow-hidden relative border border-slate-700 transition-all duration-300" style="width: 1440px; height: 900px; max-width: 95vw; max-height: 85vh;">
        
        <iframe id="player-iframe" src="01_landing_page.html" class="w-full h-full border-0 select-auto"></iframe>
        
        <!-- Interactive Click Hotspots Layer -->
        <div id="player-hotspots-layer" class="absolute inset-0 pointer-events-auto">
          <!-- Hotspots dynamically generated for active screen -->
        </div>

      </div>

    </div>

    <!-- Player Bottom Navigation Pill -->
    <div class="h-10 bg-black/60 border-t border-slate-800 px-4 flex items-center justify-between text-xs text-slate-400 font-mono">
      <div>Tekan <kbd class="px-1.5 py-0.5 rounded bg-slate-800 text-slate-300 text-[10px]">Esc</kbd> untuk kembali ke kanvas &bull; Tekan <kbd class="px-1.5 py-0.5 rounded bg-slate-800 text-slate-300 text-[10px]">R</kbd> untuk restart alur</div>
      <div class="flex items-center gap-2">
        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
        <span class="text-emerald-400">FigCraft Interactive Presentation Engine Active</span>
      </div>
    </div>

  </div>

  <!-- ========================================================================= -->
  <!-- 4. JAVASCRIPT LOGIC (PROTOTYPE NOODLES, HOTSPOTS, INTERACTION GRAPH) -->
  <!-- ========================================================================= -->
  <script>
    // -------------------------------------------------------------
    // DATA GRAPH: SCREENS & PROTOTYPE CONNECTIONS
    // -------------------------------------------------------------
    const SCREENS = {
      frame_01_landing: {
        id: 'frame_01_landing',
        title: '01. Landing Page (Beranda Konsumen)',
        file: '01_landing_page.html',
        flow: 'consumer',
        index: 1,
        hotspots: [
          {
            id: 'hs_hero_booking',
            name: 'Tombol: Reservasi Servis Sekarang',
            target: 'frame_02_booking',
            style: 'left: 9%; top: 41%; width: 17%; height: 6%;',
            anim: 'SLIDE_LEFT'
          },
          {
            id: 'hs_track_btn',
            name: 'Tombol: Lacak Tiket',
            target: 'frame_03_waiting',
            style: 'left: 9%; top: 49%; width: 17%; height: 5%;',
            anim: 'SMART_ANIMATE'
          },
          {
            id: 'hs_login_staff',
            name: 'Navbar: Login Staf/Teknisi',
            target: 'frame_06_login',
            style: 'right: 3%; top: 1.5%; width: 10%; height: 4.5%;',
            anim: 'FADE'
          }
        ]
      },
      frame_02_booking: {
        id: 'frame_02_booking',
        title: '02. Form Reservasi Servis 4 Langkah',
        file: '02_booking_form.html',
        flow: 'consumer',
        index: 2,
        hotspots: [
          {
            id: 'hs_booking_submit',
            name: 'Konfirmasi & Buat Tiket Servis',
            target: 'frame_03_waiting',
            style: 'right: 11%; bottom: 8%; width: 20%; height: 6%;',
            anim: 'SMART_ANIMATE'
          },
          {
            id: 'hs_booking_back',
            name: 'Kembali ke Beranda',
            target: 'frame_01_landing',
            style: 'left: 4%; top: 2%; width: 12%; height: 4%;',
            anim: 'SLIDE_RIGHT'
          }
        ]
      },
      frame_03_waiting: {
        id: 'frame_03_waiting',
        title: '03. Portal Konsumen - Tahap 1: Triage Cek Fisik',
        file: '03_tracking_portal_step1_waiting.html',
        flow: 'consumer',
        index: 3,
        hotspots: [
          {
            id: 'hs_waiting_approval',
            name: 'Simulasi Diagnosa Selesai &rarr; Buka Lembar Persetujuan Biaya',
            target: 'frame_04_approval',
            style: 'right: 8%; top: 26%; width: 18%; height: 6%;',
            anim: 'SMART_ANIMATE'
          },
          {
            id: 'hs_waiting_home',
            name: 'Logo SerComp ke Beranda',
            target: 'frame_01_landing',
            style: 'left: 3%; top: 1.5%; width: 12%; height: 4.5%;',
            anim: 'SLIDE_RIGHT'
          }
        ]
      },
      frame_04_approval: {
        id: 'frame_04_approval',
        title: '04. Portal Konsumen - Tahap 3: Persetujuan Biaya & QRIS',
        file: '04_tracking_portal_step3_approval.html',
        flow: 'consumer',
        index: 4,
        hotspots: [
          {
            id: 'hs_approval_pay_qris',
            name: 'Setuju & Bayar QRIS Sekarang (SLA 24h Dimulai)',
            target: 'frame_05_handover',
            style: 'right: 7%; bottom: 11%; width: 20%; height: 7%;',
            anim: 'SMART_ANIMATE'
          },
          {
            id: 'hs_approval_invoice',
            name: 'Lihat Draft Faktur Invoice A4',
            target: 'frame_11_invoice',
            style: 'right: 28%; bottom: 11%; width: 14%; height: 7%;',
            anim: 'FADE'
          }
        ]
      },
      frame_05_handover: {
        id: 'frame_05_handover',
        title: '05. Portal Konsumen - Tahap 6: Handover & e-Warranty SLA',
        file: '05_tracking_portal_step6_handover_sla.html',
        flow: 'consumer',
        index: 5,
        hotspots: [
          {
            id: 'hs_handover_invoice',
            name: 'Cetak Faktur Lunas Resmi A4',
            target: 'frame_11_invoice',
            style: 'left: 26%; bottom: 13%; width: 18%; height: 6%;',
            anim: 'FADE'
          },
          {
            id: 'hs_handover_new_booking',
            name: 'Reservasi Servis Baru',
            target: 'frame_02_booking',
            style: 'left: 46%; bottom: 13%; width: 16%; height: 6%;',
            anim: 'SLIDE_LEFT'
          }
        ]
      },
      frame_06_login: {
        id: 'frame_06_login',
        title: '06. Login Teknisi & Admin Workshop',
        file: '06_technician_login.html',
        flow: 'workshop',
        index: 6,
        hotspots: [
          {
            id: 'hs_login_admin',
            name: 'Masuk sebagai Admin &rarr; Dashboard KPI',
            target: 'frame_07_dashboard',
            style: 'left: 37%; top: 62%; width: 26%; height: 6%;',
            anim: 'SLIDE_LEFT'
          },
          {
            id: 'hs_login_tech',
            name: 'Masuk sebagai Teknisi &rarr; Antrean Servis',
            target: 'frame_08_orders',
            style: 'left: 37%; top: 69%; width: 26%; height: 5%;',
            anim: 'SLIDE_LEFT'
          },
          {
            id: 'hs_login_home',
            name: 'Kembali ke Website Konsumen',
            target: 'frame_01_landing',
            style: 'left: 37%; top: 76%; width: 26%; height: 4.5%;',
            anim: 'SLIDE_RIGHT'
          }
        ]
      },
      frame_07_dashboard: {
        id: 'frame_07_dashboard',
        title: '07. Dasbor KPI Workshop (Omzet & SLA)',
        file: '07_technician_dashboard_kpi.html',
        flow: 'workshop',
        index: 7,
        hotspots: [
          {
            id: 'hs_dash_orders',
            name: 'Sidebar: Antrean Servis (24)',
            target: 'frame_08_orders',
            style: 'left: 1%; top: 17%; width: 16%; height: 4.5%;',
            anim: 'SMART_ANIMATE'
          },
          {
            id: 'hs_dash_workbench',
            name: 'Sidebar: Meja Kerja Diagnosa',
            target: 'frame_09_workbench',
            style: 'left: 1%; top: 22%; width: 16%; height: 4.5%;',
            anim: 'SMART_ANIMATE'
          },
          {
            id: 'hs_dash_parts',
            name: 'Sidebar: Cek Stok Sparepart',
            target: 'frame_10_spareparts',
            style: 'left: 1%; top: 27%; width: 16%; height: 4.5%;',
            anim: 'SMART_ANIMATE'
          },
          {
            id: 'hs_dash_cashier',
            name: 'Sidebar: Kasir & Serah Terima',
            target: 'frame_12_cashier',
            style: 'left: 1%; top: 32%; width: 16%; height: 4.5%;',
            anim: 'SMART_ANIMATE'
          },
          {
            id: 'hs_dash_crm',
            name: 'Sidebar: Pelanggan & CRM BI',
            target: 'frame_13_crm',
            style: 'left: 1%; top: 37%; width: 16%; height: 4.5%;',
            anim: 'SMART_ANIMATE'
          },
          {
            id: 'hs_dash_logout',
            name: 'Keluar Sistem Workshop',
            target: 'frame_06_login',
            style: 'left: 1%; bottom: 2%; width: 16%; height: 4.5%;',
            anim: 'FADE'
          }
        ]
      },
      frame_08_orders: {
        id: 'frame_08_orders',
        title: '08. Antrean Servis Unit (24 Tiket)',
        file: '08_technician_service_orders.html',
        flow: 'workshop',
        index: 8,
        hotspots: [
          {
            id: 'hs_orders_open_wb',
            name: 'Aksi: Buka Meja Kerja #SRV-2026-001',
            target: 'frame_09_workbench',
            style: 'right: 3%; top: 32%; width: 12%; height: 4.5%;',
            anim: 'SLIDE_LEFT'
          },
          {
            id: 'hs_orders_dash',
            name: 'Sidebar: Dashboard KPI',
            target: 'frame_07_dashboard',
            style: 'left: 1%; top: 12%; width: 16%; height: 4.5%;',
            anim: 'SMART_ANIMATE'
          }
        ]
      },
      frame_09_workbench: {
        id: 'frame_09_workbench',
        title: '09. Meja Kerja Diagnosa Multimeter & Dual-Evidence',
        file: '09_technician_workbench.html',
        flow: 'workshop',
        index: 9,
        hotspots: [
          {
            id: 'hs_wb_parts',
            name: 'Ambil Part dari Gudang Spareparts',
            target: 'frame_10_spareparts',
            style: 'right: 8%; top: 24%; width: 18%; height: 5%;',
            anim: 'SLIDE_LEFT'
          },
          {
            id: 'hs_wb_complete',
            name: 'Selesaikan Servis & Cetak Faktur Lunas',
            target: 'frame_11_invoice',
            style: 'right: 8%; bottom: 10%; width: 18%; height: 6%;',
            anim: 'SMART_ANIMATE'
          },
          {
            id: 'hs_wb_cashier',
            name: 'Serahkan Unit ke Kasir Workshop',
            target: 'frame_12_cashier',
            style: 'right: 27%; bottom: 10%; width: 16%; height: 6%;',
            anim: 'SLIDE_LEFT'
          }
        ]
      },
      frame_10_spareparts: {
        id: 'frame_10_spareparts',
        title: '10. Manajemen Stok Suku Cadang (16 SKU)',
        file: '10_technician_spareparts.html',
        flow: 'workshop',
        index: 10,
        hotspots: [
          {
            id: 'hs_parts_back_wb',
            name: 'Kembali ke Meja Kerja Diagnosa',
            target: 'frame_09_workbench',
            style: 'left: 22%; top: 7.5%; width: 14%; height: 4.5%;',
            anim: 'SLIDE_RIGHT'
          },
          {
            id: 'hs_parts_dash',
            name: 'Sidebar: Dashboard KPI',
            target: 'frame_07_dashboard',
            style: 'left: 1%; top: 12%; width: 16%; height: 4.5%;',
            anim: 'SMART_ANIMATE'
          }
        ]
      },
      frame_11_invoice: {
        id: 'frame_11_invoice',
        title: '11. Faktur Invoice Resmi Format Cetak A4',
        file: '11_invoice_receipt_a4.html',
        flow: 'admin_pos',
        index: 11,
        hotspots: [
          {
            id: 'hs_invoice_back_dash',
            name: 'Kembali ke Dashboard Workshop',
            target: 'frame_07_dashboard',
            style: 'right: 4%; top: 2.5%; width: 18%; height: 4%;',
            anim: 'FADE'
          },
          {
            id: 'hs_invoice_cashier',
            name: 'Buka Antrean Kasir POS',
            target: 'frame_12_cashier',
            style: 'right: 24%; top: 2.5%; width: 18%; height: 4%;',
            anim: 'SLIDE_LEFT'
          }
        ]
      },
      frame_12_cashier: {
        id: 'frame_12_cashier',
        title: '12. Kasir POS & Meja Serah Terima Unit',
        file: '12_technician_cashier.html',
        flow: 'admin_pos',
        index: 12,
        hotspots: [
          {
            id: 'hs_cashier_invoice',
            name: 'Cetak Faktur Invoice A4',
            target: 'frame_11_invoice',
            style: 'right: 8%; top: 33%; width: 10%; height: 4%;',
            anim: 'FADE'
          },
          {
            id: 'hs_cashier_dash',
            name: 'Sidebar: Dashboard KPI',
            target: 'frame_07_dashboard',
            style: 'left: 1%; top: 12%; width: 16%; height: 4.5%;',
            anim: 'SMART_ANIMATE'
          }
        ]
      },
      frame_13_crm: {
        id: 'frame_13_crm',
        title: '13. Customer CRM & Analitik BI',
        file: '13_admin_crm_bi.html',
        flow: 'admin_pos',
        index: 13,
        hotspots: [
          {
            id: 'hs_crm_orders',
            name: 'Lihat Detail Tiket Pelanggan',
            target: 'frame_08_orders',
            style: 'right: 3%; top: 34%; width: 10%; height: 4%;',
            anim: 'SLIDE_LEFT'
          },
          {
            id: 'hs_crm_dash',
            name: 'Sidebar: Dashboard KPI',
            target: 'frame_07_dashboard',
            style: 'left: 1%; top: 12%; width: 16%; height: 4.5%;',
            anim: 'SMART_ANIMATE'
          }
        ]
      }
    };

    // Connections List for Drawing Dynamic SVG Noodles
    const CONNECTIONS = [
      // Flow 1: Consumer
      { id: 'int_01_booking', from: 'hs-01-booking', to: 'frame_02_booking', flow: 'consumer', label: '⚡ On Click ➔ Form Reservasi', targetId: 'frame_02_booking', anim: 'Slide Left (300ms)' },
      { id: 'int_01_tracking', from: 'hs-01-track', to: 'frame_03_waiting', flow: 'consumer', label: '⚡ On Click ➔ Lacak Tiket', targetId: 'frame_03_waiting', anim: 'Smart Animate (250ms)' },
      { id: 'int_01_login', from: 'hs-01-login', to: 'frame_06_login', flow: 'workshop', label: '⚡ On Click ➔ Login Teknisi', targetId: 'frame_06_login', anim: 'Fade (200ms)' },
      { id: 'int_02_submit', from: 'hs-02-submit', to: 'frame_03_waiting', flow: 'consumer', label: '⚡ On Submit ➔ Triage Antrean', targetId: 'frame_03_waiting', anim: 'Smart Animate (350ms)' },
      { id: 'int_03_approval', from: 'hs-03-approval', to: 'frame_04_approval', flow: 'consumer', label: '⚡ On Click ➔ Approval & QRIS', targetId: 'frame_04_approval', anim: 'Smart Animate (300ms)' },
      { id: 'int_04_pay_qris', from: 'hs-04-pay-qris', to: 'frame_05_handover', flow: 'consumer', label: '⚡ Bayar QRIS ➔ SLA & Garansi', targetId: 'frame_05_handover', anim: 'Smart Animate (350ms)' },
      { id: 'int_04_invoice', from: 'hs-04-invoice', to: 'frame_11_invoice', flow: 'admin_pos', label: '⚡ On Click ➔ Draft Faktur A4', targetId: 'frame_11_invoice', anim: 'Fade (200ms)' },
      { id: 'int_05_invoice', from: 'hs-05-invoice', to: 'frame_11_invoice', flow: 'admin_pos', label: '⚡ On Click ➔ Cetak Faktur Lunas', targetId: 'frame_11_invoice', anim: 'Fade (200ms)' },
      { id: 'int_05_new_booking', from: 'hs-05-new-booking', to: 'frame_02_booking', flow: 'consumer', label: '⚡ On Click ➔ Reservasi Baru', targetId: 'frame_02_booking', anim: 'Slide Left (300ms)' },

      // Flow 2: Workshop
      { id: 'int_06_login_admin', from: 'hs-06-login-admin', to: 'frame_07_dashboard', flow: 'workshop', label: '⚡ Login Admin ➔ Dashboard KPI', targetId: 'frame_07_dashboard', anim: 'Slide Left (300ms)' },
      { id: 'int_06_login_tech', from: 'hs-06-login-tech', to: 'frame_08_orders', flow: 'workshop', label: '⚡ Login Teknisi ➔ Antrean Servis', targetId: 'frame_08_orders', anim: 'Slide Left (300ms)' },
      { id: 'int_07_orders', from: 'hs-07-orders', to: 'frame_08_orders', flow: 'workshop', label: '⚡ Sidebar ➔ Antrean (24)', targetId: 'frame_08_orders', anim: 'Smart Animate (250ms)' },
      { id: 'int_07_workbench', from: 'hs-07-workbench', to: 'frame_09_workbench', flow: 'workshop', label: '⚡ Sidebar ➔ Meja Kerja Diagnosa', targetId: 'frame_09_workbench', anim: 'Smart Animate (250ms)' },
      { id: 'int_07_spareparts', from: 'hs-07-spareparts', to: 'frame_10_spareparts', flow: 'workshop', label: '⚡ Sidebar ➔ Stok Suku Cadang', targetId: 'frame_10_spareparts', anim: 'Smart Animate (250ms)' },
      { id: 'int_07_cashier', from: 'hs-07-cashier', to: 'frame_12_cashier', flow: 'admin_pos', label: '⚡ Sidebar ➔ Kasir & Penyerahan', targetId: 'frame_12_cashier', anim: 'Smart Animate (250ms)' },
      { id: 'int_07_crm', from: 'hs-07-crm', to: 'frame_13_crm', flow: 'admin_pos', label: '⚡ Sidebar ➔ Pelanggan CRM', targetId: 'frame_13_crm', anim: 'Smart Animate (250ms)' },
      { id: 'int_08_open_ticket', from: 'hs-08-open-ticket', to: 'frame_09_workbench', flow: 'workshop', label: '⚡ Buka Meja Kerja #001', targetId: 'frame_09_workbench', anim: 'Slide Left (300ms)' },
      { id: 'int_09_spareparts', from: 'hs-09-parts', to: 'frame_10_spareparts', flow: 'workshop', label: '⚡ Ambil Part dari Gudang', targetId: 'frame_10_spareparts', anim: 'Slide Left (300ms)' },
      { id: 'int_09_complete', from: 'hs-09-complete', to: 'frame_11_invoice', flow: 'admin_pos', label: '⚡ Selesai Servis ➔ Faktur Lunas', targetId: 'frame_11_invoice', anim: 'Smart Animate (350ms)' },
      { id: 'int_09_cashier', from: 'hs-09-cashier', to: 'frame_12_cashier', flow: 'admin_pos', label: '⚡ Kirim ke Kasir POS', targetId: 'frame_12_cashier', anim: 'Slide Left (300ms)' },
      { id: 'int_10_back_workbench', from: 'hs-10-back-workbench', to: 'frame_09_workbench', flow: 'workshop', label: '⚡ Kembali ke Meja Kerja', targetId: 'frame_09_workbench', anim: 'Slide Right (250ms)' },

      // Flow 3: Admin & POS
      { id: 'int_11_back_dash', from: 'hs-11-back-dash', to: 'frame_07_dashboard', flow: 'admin_pos', label: '⚡ Tutup ➔ Dashboard KPI', targetId: 'frame_07_dashboard', anim: 'Fade (200ms)' },
      { id: 'int_12_print_invoice', from: 'hs-12-invoice', to: 'frame_11_invoice', flow: 'admin_pos', label: '⚡ Cetak Invoice A4', targetId: 'frame_11_invoice', anim: 'Fade (200ms)' },
      { id: 'int_13_orders', from: 'hs-13-orders', to: 'frame_08_orders', flow: 'admin_pos', label: '⚡ Lihat Tiket Servis', targetId: 'frame_08_orders', anim: 'Slide Left (250ms)' }
    ];

    // -------------------------------------------------------------
    // STUDIO STATE
    // -------------------------------------------------------------
    let currentZoom = 0.65;
    let activeStudioMode = 'prototype'; // 'design' or 'prototype'
    let selectedInteractionId = 'int_01_booking';
    let currentActiveFrameId = 'frame_01_landing';
    let showHotspotsInPlayer = true;

    // -------------------------------------------------------------
    // INITIALIZATION ON LOAD
    // -------------------------------------------------------------
    window.addEventListener('DOMContentLoaded', () => {
      drawAllPrototypeWires();
      selectConnection('int_01_booking');
      
      // Keyboard Shortcuts
      window.addEventListener('keydown', (e) => {
        if (e.key === 'p' || e.key === 'P') {
          launchInteractivePlayer(currentActiveFrameId);
        } else if (e.key === 'Escape') {
          closeInteractivePlayer();
        } else if (e.key === 'r' || e.key === 'R') {
          restartPrototype();
        } else if (e.key === 'ArrowRight') {
          stepPlayer(1);
        } else if (e.key === 'ArrowLeft') {
          stepPlayer(-1);
        }
      });
    });

    // -------------------------------------------------------------
    // ZOOM & CANVAS CONTROLS
    // -------------------------------------------------------------
    function adjustZoom(delta) {
      currentZoom = Math.min(Math.max(currentZoom + delta, 0.25), 1.5);
      applyZoom();
    }

    function resetZoom() {
      currentZoom = 0.65;
      applyZoom();
      const container = document.getElementById('canvas-container');
      container.scrollTo({ left: 0, top: 0, behavior: 'smooth' });
    }

    function applyZoom() {
      const stage = document.getElementById('canvas-stage');
      stage.style.transform = `scale(${currentZoom})`;
      document.getElementById('zoom-indicator').innerText = Math.round(currentZoom * 100) + '%';
    }

    function focusFrame(frameId) {
      const frameEl = document.getElementById(frameId);
      if (!frameEl) return;
      const container = document.getElementById('canvas-container');
      const offsetLeft = frameEl.offsetLeft * currentZoom - 100;
      const offsetTop = frameEl.offsetTop * currentZoom - 100;
      container.scrollTo({ left: offsetLeft, top: offsetTop, behavior: 'smooth' });
      
      // Flash outline
      frameEl.classList.add('ring-4', 'ring-sky-500');
      setTimeout(() => frameEl.classList.remove('ring-4', 'ring-sky-500'), 1500);
    }

    // -------------------------------------------------------------
    // DRAW PROTOTYPE WIRES (CURVED SVG NOODLES & BADGES)
    // -------------------------------------------------------------
    function drawAllPrototypeWires() {
      const stage = document.getElementById('canvas-stage');
      const badgesContainer = document.getElementById('wire-badges-container');
      badgesContainer.innerHTML = '';

      CONNECTIONS.forEach(conn => {
        const fromEl = document.getElementById(conn.from);
        const toEl = document.getElementById(conn.to);
        if (!fromEl || !toEl) return;

        // Coordinates relative to #canvas-stage
        const stageRect = stage.getBoundingClientRect();
        const fromRect = fromEl.getBoundingClientRect();
        const toRect = toEl.getBoundingClientRect();

        const x1 = (fromRect.left - stageRect.left) / currentZoom + (fromRect.width / currentZoom);
        const y1 = (fromRect.top - stageRect.top) / currentZoom + (fromRect.height / currentZoom) / 2;

        const x2 = (toRect.left - stageRect.left) / currentZoom;
        const y2 = (toRect.top - stageRect.top) / currentZoom + 100;

        // Cubic Bezier Control Points
        const dx = Math.abs(x2 - x1) * 0.55;
        const cp1x = x1 + dx;
        const cp1y = y1;
        const cp2x = x2 - dx;
        const cp2y = y2;

        const pathData = `M ${x1} ${y1} C ${cp1x} ${cp1y}, ${cp2x} ${cp2y}, ${x2} ${y2}`;

        // Color coding
        let strokeColor = '#0284c7';
        let markerId = 'url(#arrow-consumer)';
        let groupTarget = document.getElementById('wires-group-consumer');

        if (conn.flow === 'workshop') {
          strokeColor = '#10b981';
          markerId = 'url(#arrow-workshop)';
          groupTarget = document.getElementById('wires-group-workshop');
        } else if (conn.flow === 'admin_pos') {
          strokeColor = '#f59e0b';
          markerId = 'url(#arrow-admin)';
          groupTarget = document.getElementById('wires-group-admin');
        }

        // SVG Path
        const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        path.setAttribute('id', `wire-${conn.id}`);
        path.setAttribute('d', pathData);
        path.setAttribute('fill', 'none');
        path.setAttribute('stroke', strokeColor);
        path.setAttribute('stroke-width', '4');
        path.setAttribute('stroke-linecap', 'round');
        path.setAttribute('marker-end', markerId);
        path.setAttribute('class', 'wire-animated pointer-events-auto cursor-pointer transition-all hover:stroke-[7]');
        path.setAttribute('filter', 'url(#glow-wire)');
        path.onclick = () => selectConnection(conn.id);

        if (groupTarget) groupTarget.appendChild(path);

        // Floating Trigger Badge along the mid-point of bezier curve
        const midX = (x1 + x2) / 2;
        const midY = (y1 + y2) / 2;

        const badge = document.createElement('div');
        badge.id = `badge-${conn.id}`;
        badge.className = `absolute px-3 py-1 rounded-full text-[11px] font-bold font-mono shadow-xl border cursor-pointer pointer-events-auto transform -translate-x-1/2 -translate-y-1/2 transition-all hover:scale-110 flex items-center gap-1.5 z-40`;
        
        if (conn.flow === 'consumer') {
          badge.className += ` bg-sky-950/90 text-sky-200 border-sky-400`;
        } else if (conn.flow === 'workshop') {
          badge.className += ` bg-emerald-950/90 text-emerald-200 border-emerald-400`;
        } else {
          badge.className += ` bg-amber-950/90 text-amber-200 border-amber-400`;
        }

        badge.style.left = `${midX}px`;
        badge.style.top = `${midY}px`;
        badge.innerHTML = `<span>${conn.label}</span>`;
        badge.onclick = () => selectConnection(conn.id);

        badgesContainer.appendChild(badge);
      });
    }

    // -------------------------------------------------------------
    // INTERACTION SELECTION & RIGHT PANEL INSPECTOR
    // -------------------------------------------------------------
    function selectConnection(connId) {
      selectedInteractionId = connId;
      const conn = CONNECTIONS.find(c => c.id === connId);
      if (!conn) return;

      // Update Inspector Fields
      document.getElementById('insp-trigger').innerHTML = `<i class="bi bi-hand-index-thumb text-sky-400"></i><span>On Click (Tap)</span>`;
      document.getElementById('insp-action').innerHTML = `<i class="bi bi-arrow-right-circle-fill text-emerald-400"></i><span>Navigate To</span>`;
      
      const destScreen = SCREENS[conn.targetId];
      if (destScreen) {
        document.getElementById('insp-dest-name').innerText = destScreen.title;
      }
      document.getElementById('insp-anim-dur').innerText = conn.anim;

      // Highlight Selected Wire
      CONNECTIONS.forEach(c => {
        const wireEl = document.getElementById(`wire-${c.id}`);
        const badgeEl = document.getElementById(`badge-${c.id}`);
        if (wireEl) {
          if (c.id === connId) {
            wireEl.setAttribute('stroke-width', '7');
            wireEl.setAttribute('opacity', '1');
          } else {
            wireEl.setAttribute('stroke-width', '3');
            wireEl.setAttribute('opacity', '0.45');
          }
        }
        if (badgeEl) {
          if (c.id === connId) {
            badgeEl.classList.add('ring-4', 'ring-white');
          } else {
            badgeEl.classList.remove('ring-4', 'ring-white');
          }
        }
      });
    }

    function testCurrentConnection() {
      const conn = CONNECTIONS.find(c => c.id === selectedInteractionId);
      if (conn) {
        launchInteractivePlayer(conn.targetId);
      }
    }

    // -------------------------------------------------------------
    // FILTER PROTOTYPE WIRES
    // -------------------------------------------------------------
    function filterPrototypeWires(flowType) {
      const groupConsumer = document.getElementById('wires-group-consumer');
      const groupWorkshop = document.getElementById('wires-group-workshop');
      const groupAdmin = document.getElementById('wires-group-admin');

      groupConsumer.style.display = (flowType === 'all' || flowType === 'consumer') ? 'block' : 'none';
      groupWorkshop.style.display = (flowType === 'all' || flowType === 'workshop') ? 'block' : 'none';
      groupAdmin.style.display = (flowType === 'all' || flowType === 'admin_pos') ? 'block' : 'none';

      CONNECTIONS.forEach(c => {
        const badge = document.getElementById(`badge-${c.id}`);
        if (badge) {
          badge.style.display = (flowType === 'all' || c.flow === flowType) ? 'flex' : 'none';
        }
      });
    }

    // -------------------------------------------------------------
    // STUDIO MODE SWITCH (DESIGN vs PROTOTYPE)
    // -------------------------------------------------------------
    function switchStudioMode(mode) {
      activeStudioMode = mode;
      const btnDesign = document.getElementById('btn-mode-design');
      const btnProto = document.getElementById('btn-mode-prototype');
      const svgLayer = document.getElementById('prototype-svg-layer');
      const badgesContainer = document.getElementById('wire-badges-container');
      const flowWrapper = document.getElementById('flow-filter-wrapper');
      const inspTag = document.getElementById('inspector-mode-tag');

      if (mode === 'design') {
        btnDesign.className = 'px-3 py-1.5 text-xs font-bold rounded-lg transition flex items-center gap-1.5 bg-gradient-to-r from-sky-600 to-blue-600 text-white shadow-md shadow-sky-600/30';
        btnProto.className = 'px-3 py-1.5 text-xs font-bold rounded-lg transition flex items-center gap-1.5 text-slate-400 hover:text-white';
        svgLayer.style.opacity = '0.08';
        badgesContainer.style.opacity = '0';
        badgesContainer.style.pointerEvents = 'none';
        flowWrapper.style.display = 'none';
        inspTag.innerText = 'Design Mode';
        inspTag.className = 'text-[10px] px-2 py-0.5 rounded-full bg-slate-700 text-slate-300 border border-slate-600 font-mono font-bold';
      } else {
        btnProto.className = 'px-3 py-1.5 text-xs font-bold rounded-lg transition flex items-center gap-1.5 bg-gradient-to-r from-sky-600 to-blue-600 text-white shadow-md shadow-sky-600/30';
        btnDesign.className = 'px-3 py-1.5 text-xs font-bold rounded-lg transition flex items-center gap-1.5 text-slate-400 hover:text-white';
        svgLayer.style.opacity = '1';
        badgesContainer.style.opacity = '1';
        badgesContainer.style.pointerEvents = 'auto';
        flowWrapper.style.display = 'flex';
        inspTag.innerText = 'Prototype Mode';
        inspTag.className = 'text-[10px] px-2 py-0.5 rounded-full bg-sky-500/20 text-sky-400 border border-sky-500/30 font-mono font-bold';
      }
    }

    // -------------------------------------------------------------
    // INTERACTIVE PRESENTATION PLAYER (FULL CLICKABLE PROTOTYPE)
    // -------------------------------------------------------------
    function launchInteractivePlayer(frameId) {
      currentActiveFrameId = frameId || 'frame_01_landing';
      const modal = document.getElementById('interactive-player-modal');
      modal.classList.remove('hidden');
      renderPlayerScreen(currentActiveFrameId);
    }

    function closeInteractivePlayer() {
      const modal = document.getElementById('interactive-player-modal');
      modal.classList.add('hidden');
    }

    function navigateToFrame(frameId) {
      currentActiveFrameId = frameId;
      renderPlayerScreen(frameId);
    }

    function stepPlayer(direction) {
      const screenKeys = Object.keys(SCREENS);
      let currentIndex = screenKeys.indexOf(currentActiveFrameId);
      if (currentIndex === -1) currentIndex = 0;
      let nextIndex = currentIndex + direction;
      if (nextIndex < 0) nextIndex = screenKeys.length - 1;
      if (nextIndex >= screenKeys.length) nextIndex = 0;
      navigateToFrame(screenKeys[nextIndex]);
    }

    function restartPrototype() {
      navigateToFrame('frame_01_landing');
    }

    function renderPlayerScreen(frameId) {
      const screenData = SCREENS[frameId];
      if (!screenData) return;

      // Update Header Text & Select
      document.getElementById('player-screen-title').innerText = screenData.title;
      document.getElementById('player-step-counter').innerText = `Layar ${screenData.index} dari 13`;
      document.getElementById('player-screen-select').value = frameId;

      // Load Iframe Screen
      const iframe = document.getElementById('player-iframe');
      iframe.src = screenData.file;

      // Build Interactive Clickable Hotspots Overlay
      const hotspotsLayer = document.getElementById('player-hotspots-layer');
      hotspotsLayer.innerHTML = '';

      if (screenData.hotspots) {
        screenData.hotspots.forEach(hs => {
          const btn = document.createElement('div');
          btn.id = hs.id;
          btn.className = 'interactive-hotspot absolute rounded-xl cursor-pointer transition-all border-2 border-transparent hover:border-sky-400 hover:bg-sky-500/20';
          btn.style.cssText = hs.style;
          btn.title = `Klik untuk: ${hs.name}`;
          
          btn.onclick = (e) => {
            e.stopPropagation();
            // Smooth navigate
            navigateToFrame(hs.target);
          };

          hotspotsLayer.appendChild(btn);
        });
      }
    }

    // Flash Figma-like blue pulse when clicking outside hotspot
    function flashHotspotHints(e) {
      const hotspots = document.querySelectorAll('.interactive-hotspot');
      hotspots.forEach(hs => {
        hs.classList.remove('hotspot-flash');
        void hs.offsetWidth; // trigger reflow
        hs.classList.add('hotspot-flash');
        setTimeout(() => hs.classList.remove('hotspot-flash'), 900);
      });
    }

    function toggleHotspotHints() {
      showHotspotsInPlayer = !showHotspotsInPlayer;
      const hotspots = document.querySelectorAll('.interactive-hotspot');
      hotspots.forEach(hs => {
        hs.style.backgroundColor = showHotspotsInPlayer ? 'rgba(14, 165, 233, 0.15)' : 'transparent';
        hs.style.borderColor = showHotspotsInPlayer ? 'rgba(56, 189, 248, 0.6)' : 'transparent';
      });
    }

    function setTool(toolName) {
      document.querySelectorAll('.tool-btn').forEach(b => b.classList.remove('bg-sky-600', 'text-white'));
      const activeBtn = document.getElementById(`tool-${toolName}`);
      if (activeBtn) activeBtn.classList.add('bg-sky-600', 'text-white');
    }
  </script>
</body>
</html>"""

out_file = os.path.join(HTML_DIR, "figcraft_prototype.html")
with open(out_file, "w", encoding="utf-8") as f:
    f.write(figcraft_studio_html)

shutil.copy2(out_file, os.path.join(PUBLIC_HTML_DIR, "figcraft_prototype.html"))
print("Successfully generated figcraft_prototype.html at:", out_file)
print("And copied to:", os.path.join(PUBLIC_HTML_DIR, "figcraft_prototype.html"))
