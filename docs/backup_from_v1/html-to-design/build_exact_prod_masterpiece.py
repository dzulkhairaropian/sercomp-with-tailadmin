# -*- coding: utf-8 -*-
"""
SerComp Masterpiece FigCraft Builder - 100% Exact to Production
Accurately replicates all 13 production views matching screenshots and live templates:
- Exact typography, copywriting, labels, numbers, and layout
- Clean, proportional card containers, tables, badges, and progress bars
- 100% editable vector rectangles and text layers (Zero flattened images)
- All 28+ prototype interactions connected across 3 primary user flows
"""
import os
import json
import subprocess
import shutil

FIGCRAFT_CLI = r"C:\Users\dzul.khair\AppData\Local\Programs\ArtCraft\FigCraft\figcraft-cli.exe"
BASE_DIR = r"C:\laragon\www\sercomp\html-to-design"
OUT_FIGCRAFT = os.path.join(BASE_DIR, "sercomp_master_prototype.figcraft")
PUBLIC_FIGCRAFT = r"C:\laragon\www\sercomp\public\html-to-design\sercomp_master_prototype.figcraft"

current_id = 1
commands = []

def add_frame(name, x, y, width=1440, height=960, fill="#f8fafd"):
    global current_id
    current_id += 1
    fid = current_id
    commands.append({
        "command": "frame.create",
        "params": {
            "name": name,
            "x": x,
            "y": y,
            "width": width,
            "height": height,
            "props": {
                "fill": fill,
                "cornerRadius": 16,
                "clip": True
            }
        }
    })
    return fid

def add_rect(name, parent_id, x, y, width, height, fill="#ffffff", radius=10, stroke="#e2e8f0", stroke_w=1):
    global current_id
    current_id += 1
    nid = current_id
    props = {"fill": fill, "cornerRadius": radius}
    if stroke:
        props["stroke"] = stroke
        props["strokeWeight"] = stroke_w
    commands.append({
        "command": "node.create",
        "params": {
            "type": "rectangle",
            "name": name,
            "parent": parent_id,
            "x": x,
            "y": y,
            "width": width,
            "height": height,
            "props": props
        }
    })
    return nid

def add_text(name, parent_id, x, y, text, size=14, fill="#0f172a", bold=False, font="Inter"):
    global current_id
    current_id += 1
    nid = current_id
    props = {
        "fontSize": size,
        "fill": fill,
        "fontFamily": font
    }
    if bold:
        props["fontStyle"] = "Bold"
    commands.append({
        "command": "node.create",
        "params": {
            "type": "text",
            "name": name,
            "parent": parent_id,
            "x": x,
            "y": y,
            "text": text,
            "props": props
        }
    })
    return nid

def add_button(name, parent_id, x, y, width, height, text, fill="#0d6efd", text_color="#ffffff", radius=8, bold=True):
    btn_id = add_rect(name, parent_id, x, y, width, height, fill=fill, radius=radius, stroke=None)
    text_y = y + (height // 2) - 8
    text_x = x + 16
    add_text(f"{name}_label", parent_id, text_x, text_y, text, size=13, fill=text_color, bold=bold)
    return btn_id

def add_badge(parent_id, x, y, text, fill="#eff6ff", text_color="#0d6efd", stroke=None, width=120, height=24):
    add_rect("badge_bg", parent_id, x, y, width, height, fill=fill, radius=12, stroke=stroke, stroke_w=1 if stroke else 0)
    add_text("badge_txt", parent_id, x + 10, y + 5, text, size=11, fill=text_color, bold=True)

def add_input(name, parent_id, x, y, width, height, placeholder, label=None):
    if label:
        add_text(f"{name}_lbl", parent_id, x, y - 22, label, size=13, fill="#334155", bold=True)
    box_id = add_rect(f"{name}_box", parent_id, x, y, width, height, fill="#ffffff", radius=8, stroke="#cbd5e1", stroke_w=1)
    add_text(f"{name}_ph", parent_id, x + 14, y + (height // 2) - 8, placeholder, size=13, fill="#64748b")
    return box_id

def add_interaction(source_btn_id, target_frame_id, anim="slideIn", dur=300, trigger="onClick"):
    commands.append({
        "command": "proto.interaction.add",
        "params": {
            "id": source_btn_id,
            "trigger": {"type": trigger},
            "action": {"type": "navigate", "dest": target_frame_id},
            "transition": {"type": anim, "direction": "left"},
            "durationMs": dur,
            "easing": "easeOut"
        }
    })

def add_flow(start_frame_id, flow_name):
    commands.append({
        "command": "proto.flow.add",
        "params": {
            "start": start_frame_id,
            "name": flow_name
        }
    })

def build_workshop_sidebar(parent_id, active_label="Dashboard"):
    add_rect("sidebar_bg", parent_id, 0, 0, 240, 960, fill="#ffffff", radius=0, stroke="#e2e8f0")
    
    # Brand Box
    add_rect("sb_brand_box", parent_id, 20, 20, 36, 36, fill="#0f172a", radius=8, stroke=None)
    add_text("sb_sc", parent_id, 28, 29, "SC", size=15, fill="#38bdf8", bold=True)
    add_text("sb_ser", parent_id, 64, 22, "Ser", size=18, fill="#0f172a", bold=True)
    add_text("sb_comp", parent_id, 94, 22, "Comp", size=18, fill="#0d6efd", bold=True)
    add_text("sb_sub", parent_id, 64, 42, "MEJA KERJA TEKNISI", size=10, fill="#64748b", bold=True)
    
    # Section 1
    add_text("sb_sec1", parent_id, 20, 90, "MENU OPERASIONAL TEKNISI", size=10, fill="#94a3b8", bold=True)
    
    nav_items = [
        ("Dashboard Teknisi", 115),
        ("Meja Kerja Diagnosa", 160),
        ("Antrean Servis Unit", 205),
        ("Cek Stok Suku Cadang", 275),
        ("Lihat Website Utama", 320)
    ]
    
    btns = {}
    for label, iy in nav_items:
        if iy == 275:
            add_text("sb_sec2", parent_id, 20, 252, "OPERASIONAL WORKSHOP", size=10, fill="#94a3b8", bold=True)
            
        is_act = (label.split()[0] in active_label)
        if is_act:
            b = add_rect(f"sb_nav_{label}", parent_id, 14, iy, 212, 38, fill="#eff6ff", radius=8, stroke="#bfdbfe")
            add_text(f"sb_nt_{label}", parent_id, 30, iy + 10, label, size=13, fill="#0d6efd", bold=True)
        else:
            b = add_rect(f"sb_nav_{label}", parent_id, 14, iy, 212, 38, fill="#ffffff", radius=8, stroke=None)
            add_text(f"sb_nt_{label}", parent_id, 30, iy + 10, label, size=13, fill="#334155")
        btns[label] = b
        
        # Badge for Antrean Servis Unit
        if "Antrean" in label:
            add_rect("sb_antrean_badge", parent_id, 195, iy + 9, 20, 20, fill="#0d6efd", radius=10, stroke=None)
            add_text("sb_ab_txt", parent_id, 201, iy + 12, "8", size=11, fill="#ffffff", bold=True)

    # Bottom User Card
    add_rect("sb_u_card", parent_id, 14, 840, 212, 54, fill="#f8fafc", radius=8, stroke="#e2e8f0")
    add_rect("sb_u_av", parent_id, 24, 850, 34, 34, fill="#0d6efd", radius=17, stroke=None)
    add_text("sb_u_init", parent_id, 36, 858, "👤", size=12, fill="#ffffff")
    add_text("sb_u_name", parent_id, 66, 850, "Staf Teknisi", size=13, fill="#0f172a", bold=True)
    add_text("sb_u_role", parent_id, 66, 868, "Teknisi Workshop", size=11, fill="#64748b")
    
    btns["Logout"] = add_rect("sb_btn_out", parent_id, 14, 904, 212, 34, fill="#fff1f2", radius=6, stroke="#fecdd3")
    add_text("sb_out_t", parent_id, 76, 912, "🚪 Keluar Sistem", size=12, fill="#e11d48", bold=True)
    
    return btns

print("Starting Exact Production Masterpiece Generation...")

# --- FRAME 1: 01_Landing_Page (x=0, y=0, w=1440, h=960) ---
F1 = add_frame("01_Landing_Page", 0, 0, 1440, 960, fill="#f8fafd")

# Navbar
add_rect("f1_nav", F1, 0, 0, 1440, 72, fill="#ffffff", radius=0, stroke="#e2e8f0")
add_rect("f1_logo_bg", F1, 80, 18, 36, 36, fill="#0f172a", radius=8, stroke=None)
add_text("f1_sc", F1, 88, 26, "SC", size=15, fill="#38bdf8", bold=True)
add_text("f1_ser", F1, 124, 23, "Ser", size=20, fill="#0f172a", bold=True)
add_text("f1_comp", F1, 156, 23, "Comp", size=20, fill="#0d6efd", bold=True)
add_text("f1_hub", F1, 124, 46, "HARDWARE & SERVICE HUB", size=9, fill="#64748b", bold=True)

nav_items_f1 = [("Beranda", 320, True), ("Layanan & Estimasi", 400, False), ("Alur Transparan", 540, False), ("Garansi 90 Hari", 680, False)]
for l_txt, lx, is_act in nav_items_f1:
    add_text(f"f1_nl_{l_txt}", F1, lx, 26, l_txt, size=14, fill="#0d6efd" if is_act else "#475569", bold=is_act)

btn_f1_track_top = add_button("f1_btn_track_top", F1, 850, 16, 120, 40, "🔍 Lacak Tiket", fill="#ffffff", text_color="#0f172a", radius=8)
add_rect("f1_btt_b", F1, 850, 16, 120, 40, fill="none", radius=8, stroke="#cbd5e1", stroke_w=1)

btn_f1_login = add_button("f1_btn_login_top", F1, 985, 16, 120, 40, "Login Staf", fill="#ffffff", text_color="#0d6efd", radius=8)
add_rect("f1_blt_b", F1, 985, 16, 120, 40, fill="none", radius=8, stroke="#0d6efd", stroke_w=1)

btn_f1_book = add_button("f1_btn_book_top", F1, 1120, 16, 160, 40, "📅 Reservasi Servis", fill="#0d6efd", text_color="#ffffff", radius=8, bold=True)

# Hero Section
add_badge(F1, 80, 110, "🛡 Standar Servis Teruji • Estimasi di Muka • Garansi 90 Hari", fill="#eff6ff", text_color="#0d6efd", stroke="#bfdbfe", width=360, height=28)
add_text("f1_h1_1", F1, 80, 150, "Servis Laptop & PC Desktop Transparan.", size=34, fill="#0f172a", bold=True)
add_text("f1_h1_2", F1, 80, 195, "Estimasi Terkunci Sebelum Dibongkar.", size=34, fill="#0d6efd", bold=True)

add_text("f1_sub1", F1, 80, 248, "Pemeriksaan fisik langsung di meja kerja workshop. Konsumen menyetujui rincian biaya di muka sebelum", size=15, fill="#475569")
add_text("f1_sub2", F1, 80, 272, "suku cadang diganti, lengkap dengan dokumentasi foto purnajual dan masa uji kepuasan 24 jam.", size=15, fill="#475569")

btn_f1_hero_book = add_button("f1_btn_h_book", F1, 80, 310, 220, 48, "📅 Reservasi Servis Baru", fill="#0d6efd", text_color="#ffffff", radius=10, bold=True)
btn_f1_hero_track = add_button("f1_btn_h_track", F1, 315, 310, 200, 48, "🔍 Lacak Status Tiket", fill="#ffffff", text_color="#0f172a", radius=10, bold=True)
add_rect("f1_bht_b", F1, 315, 310, 200, 48, fill="none", radius=10, stroke="#cbd5e1", stroke_w=1)

# 3 Trust Icons
add_text("f1_tr1", F1, 80, 385, "🔒 Biaya Terkunci di Muka", size=13, fill="#334155", bold=True)
add_text("f1_tr2", F1, 280, 385, "✓ Garansi 90 Hari Penuh", size=13, fill="#334155", bold=True)
add_text("f1_tr3", F1, 480, 385, "🛡 Privasi Storage 100% Aman", size=13, fill="#334155", bold=True)

# Floating Mockup Browser Window
add_rect("f1_mockup_bg", F1, 80, 430, 1280, 500, fill="#ffffff", radius=16, stroke="#cbd5e1", stroke_w=1)
# Dark Top Bar
add_rect("f1_mb_bar", F1, 80, 430, 1280, 44, fill="#1e293b", radius=16, stroke=None)
add_rect("f1_dot_r", F1, 104, 448, 10, 10, fill="#ef4444", radius=5, stroke=None)
add_rect("f1_dot_y", F1, 122, 448, 10, 10, fill="#f59e0b", radius=5, stroke=None)
add_rect("f1_dot_g", F1, 140, 448, 10, 10, fill="#10b981", radius=5, stroke=None)
add_text("f1_mb_url", F1, 170, 444, "sercomp.id/portal/ticket/sc-2026-9042", size=12, fill="#94a3b8")
add_badge(F1, 1100, 438, "🟢 LIVE TRACKING WORKSHOP", fill="#0f172a", text_color="#10b981", stroke=None, width=190, height=24)

# Inside Mockup Content
add_rect("f1_mc_brand", F1, 110, 495, 36, 36, fill="#0f172a", radius=8, stroke=None)
add_text("f1_mc_sc", F1, 118, 504, "SC", size=15, fill="#38bdf8", bold=True)
add_text("f1_mc_dev", F1, 158, 495, "Asus ROG Strix G15", size=18, fill="#0f172a", bold=True)
add_badge(F1, 335, 495, "#SC-2026-9042", fill="#eff6ff", text_color="#0d6efd", stroke=None, width=120, height=24)
add_text("f1_mc_own", F1, 158, 520, "Pemilik: Dzul Khair Aropian • Masuk: 27 Okt 2026", size=12, fill="#64748b")

add_badge(F1, 980, 500, "✓ Unit Siap Diserahkan", fill="#ecfdf5", text_color="#059669", stroke=None, width=150, height=26)
add_button("f1_btn_portal", F1, 1145, 496, 120, 32, "Buka Portal ↗", fill="#ffffff", text_color="#0d6efd", radius=6)
add_rect("f1_bp_b", F1, 1145, 496, 120, 32, fill="none", radius=6, stroke="#cbd5e1", stroke_w=1)

# Two Sub-tables inside mockup
add_rect("f1_st_left", F1, 110, 555, 600, 240, fill="#f8fafc", radius=10, stroke="#e2e8f0")
add_text("f1_stl_t", F1, 130, 570, "⚙ HASIL PEMERIKSAAN MEJA KERJA", size=12, fill="#0f172a", bold=True)
add_badge(F1, 560, 566, "Teknisi: Budi Santoso", fill="#ffffff", text_color="#475569", stroke="#e2e8f0", width=130, height=22)
add_text("f1_stl_d1", F1, 130, 605, "TEMUAN FISIK HARDWARE:", size=11, fill="#64748b", bold=True)
add_text("f1_stl_d2", F1, 130, 626, "• Bearing kipas pendingin GPU macet total berkerak debu tebal.", size=12, fill="#334155")
add_text("f1_stl_d3", F1, 130, 648, "• Thermal paste mengeras jadi bubuk, memicu overheat & throttling.", size=12, fill="#334155")
add_text("f1_stl_d4", F1, 130, 670, "• Jalur VCORE short circuit pada IC Power PWM RT8206B.", size=12, fill="#334155")
add_text("f1_stl_d5", F1, 130, 700, "TINDAKAN: Ganti modul fan cooler Asus, deep cleaning, & repaste Arctic MX-4.", size=12, fill="#059669", bold=True)

add_rect("f1_st_right", F1, 730, 555, 600, 240, fill="#f8fafc", radius=10, stroke="#e2e8f0")
add_text("f1_str_t", F1, 750, 570, "RINCIAN BIAYA TERKUNCI", size=12, fill="#0f172a", bold=True)
add_badge(F1, 1180, 566, "ZERO HIDDEN COST", fill="#0d6efd", text_color="#ffffff", stroke=None, width=130, height=22)
add_text("f1_r1_n", F1, 750, 608, "Modul Fan Cooler Asus", size=12, fill="#334155")
add_text("f1_r1_v", F1, 1200, 608, "Rp 220.000", size=12, fill="#0f172a", bold=True)
add_text("f1_r2_n", F1, 750, 634, "Jasa Teknisi & Stress-test", size=12, fill="#334155")
add_text("f1_r2_v", F1, 1200, 634, "Rp 150.000", size=12, fill="#0f172a", bold=True)
add_text("f1_r3_n", F1, 750, 660, "Thermal Paste Arctic MX-4", size=12, fill="#334155")
add_text("f1_r3_v", F1, 1200, 660, "Rp 75.000", size=12, fill="#0f172a", bold=True)
add_rect("f1_r_div", F1, 750, 686, 560, 1, fill="#cbd5e1", radius=0, stroke=None)
add_text("f1_rt_l", F1, 750, 702, "TOTAL ESTIMASI BIAYA:", size=13, fill="#0f172a", bold=True)
add_text("f1_rt_v", F1, 1180, 700, "Rp 445.000", size=16, fill="#0d6efd", bold=True)


# --- FRAME 2: 02_Booking_Form (x=1600, y=0, w=1440, h=960) ---
F2 = add_frame("02_Booking_Form", 1600, 0, 1440, 960, fill="#f8fafd")

# Header
add_rect("f2_nav", F2, 0, 0, 1440, 72, fill="#ffffff", radius=0, stroke="#e2e8f0")
add_rect("f2_logo_bg", F2, 80, 18, 36, 36, fill="#0f172a", radius=8, stroke=None)
add_text("f2_sc", F2, 88, 26, "SC", size=15, fill="#38bdf8", bold=True)
add_text("f2_ser", F2, 124, 23, "Ser", size=20, fill="#0f172a", bold=True)
add_text("f2_comp", F2, 156, 23, "Comp", size=20, fill="#0d6efd", bold=True)
btn_f2_back = add_button("f2_btn_back", F2, 1220, 16, 140, 40, "← Kembali", fill="#ffffff", text_color="#0f172a", radius=8)
add_rect("f2_btn_back_b", F2, 1220, 16, 140, 40, fill="none", radius=8, stroke="#cbd5e1", stroke_w=1)

# Breadcrumbs & Title
add_text("f2_bc", F2, 80, 90, "Beranda  /  Reservasi Servis", size=13, fill="#0d6efd", bold=True)
add_text("f2_title", F2, 80, 115, "Formulir Reservasi Servis", size=24, fill="#0f172a", bold=True)
add_text("f2_sub", F2, 80, 145, "Daftarkan kendala unit Anda untuk mendapatkan nomor resi pelacakan dan estimasi di meja kerja workshop.", size=14, fill="#64748b")
add_badge(F2, 1140, 115, "⏱ Respon Awal < 15 Menit", fill="#eff6ff", text_color="#0d6efd", stroke="#bfdbfe", width=180, height=28)

# Left Column: Form Wizard
add_rect("f2_form_card", F2, 80, 185, 780, 735, fill="#ffffff", radius=16, stroke="#e2e8f0")
add_text("f2_fc_title", F2, 112, 210, "Rincian Reservasi Unit", size=18, fill="#0f172a", bold=True)
add_text("f2_fc_sub", F2, 112, 235, "Data ini menjadi acuan pemeriksaan fisik awal teknisi di meja kerja.", size=13, fill="#64748b")
add_badge(F2, 700, 210, "Langkah 1 dari 2", fill="#eff6ff", text_color="#0d6efd", stroke=None, width=130, height=24)

# Section 1: Device Choice
add_text("f2_s1_t", F2, 112, 275, "💻 1. JENIS PERANGKAT", size=13, fill="#0f172a", bold=True)
add_rect("f2_dev1", F2, 112, 298, 340, 72, fill="#eff6ff", radius=10, stroke="#0d6efd", stroke_w=2)
add_text("f2_d1_icon", F2, 130, 314, "💻", size=18, fill="#0d6efd")
add_text("f2_d1_t", F2, 160, 310, "Laptop / Notebook", size=14, fill="#0d6efd", bold=True)
add_text("f2_d1_d", F2, 160, 332, "Asus, Lenovo, Acer, HP, Dell, MSI, ThinkPad", size=11, fill="#64748b")

add_rect("f2_dev2", F2, 480, 298, 340, 72, fill="#ffffff", radius=10, stroke="#cbd5e1", stroke_w=1)
add_text("f2_d2_icon", F2, 498, 314, "🖥", size=18, fill="#64748b")
add_text("f2_d2_t", F2, 528, 310, "PC Desktop / AIO / Tower", size=14, fill="#0f172a", bold=True)
add_text("f2_d2_d", F2, 528, 332, "Custom Gaming/Editing, All-In-One, Mini PC", size=11, fill="#64748b")

add_input("f2_brand", F2, 112, 410, 340, 44, "Contoh: Asus / Lenovo / ROG", label="Merek / Brand *")
add_input("f2_model", F2, 480, 410, 340, 44, "Contoh: ROG Strix G15 (G513)", label="Model / Seri Perangkat *")

# Section 2: Kerusakan
add_text("f2_s2_t", F2, 112, 480, "📄 2. URAIAN GEJALA KERUSAKAN", size=13, fill="#0f172a", bold=True)
add_rect("f2_desc_box", F2, 112, 504, 708, 90, fill="#ffffff", radius=8, stroke="#cbd5e1")
add_text("f2_desc_t", F2, 126, 520, "Ceritakan kronologi kendala (contoh: Laptop mati mendadak saat rendering 3D, tercium bau sangit", size=13, fill="#0f172a")
add_text("f2_desc_t2", F2, 126, 542, "dari ventilasi belakang, kipas tidak berputar saat charger dicolokkan)...", size=13, fill="#0f172a")
add_text("f2_desc_note", F2, 112, 600, "Catatan ini dikunci pada berita acara pengerjaan teknisi.", size=12, fill="#64748b")

# Upload Box
add_rect("f2_up_box", F2, 112, 630, 708, 70, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("f2_up_icon", F2, 440, 642, "☁️", size=18, fill="#0d6efd")
add_text("f2_up_t", F2, 360, 665, "Klik atau tekan Enter untuk melampirkan foto fisik / error", size=12, fill="#0d6efd", bold=True)

btn_f2_submit = add_button("f2_btn_submit", F2, 112, 720, 708, 48, "Kirim Formulir Reservasi & Dapatkan Resi →", fill="#0d6efd", text_color="#ffffff", radius=10, bold=True)

# Right Column: Summary Card
add_rect("f2_right_card", F2, 890, 185, 470, 480, fill="#ffffff", radius=16, stroke="#e2e8f0")
add_text("f2_rc_t", F2, 920, 210, "Ringkasan Estimasi", size=18, fill="#0f172a", bold=True)
add_badge(F2, 1220, 210, "Pra-Diagnosa", fill="#eff6ff", text_color="#0d6efd", stroke=None, width=110, height=24)

r_rows = [("Perangkat:", "Laptop"), ("Merek / Seri:", "Asus ROG Strix G15"), ("Pelanggan:", "Hendra Wijaya"), ("Metode:", "Diantar Sendiri")]
ry = 250
for rl, rv in r_rows:
    add_text(f"f2_rl_{rl}", F2, 920, ry, rl, size=13, fill="#64748b")
    add_text(f"f2_rv_{rl}", F2, 1160, ry, rv, size=13, fill="#0f172a", bold=True)
    ry += 32

add_rect("f2_est_box", F2, 920, 385, 410, 90, fill="#f8fafc", radius=8, stroke="#e2e8f0")
add_text("f2_eb_l1", F2, 936, 400, "Biaya Pemeriksaan Awal:", size=13, fill="#0f172a", bold=True)
add_text("f2_eb_v1", F2, 1270, 400, "GRATIS", size=13, fill="#059669", bold=True)
add_text("f2_eb_l2", F2, 936, 428, "Estimasi Awal:", size=13, fill="#0f172a", bold=True)
add_text("f2_eb_v2", F2, 1285, 426, "Rp 0", size=16, fill="#0d6efd", bold=True)
add_text("f2_eb_sub", F2, 936, 452, "*Biaya jasa utama & part ditetapkan pasca-cek fisik di workshop.", size=11, fill="#64748b")

add_text("f2_t_point1", F2, 920, 495, "🛡 Garansi 90 hari suku cadang & jasa", size=12, fill="#334155")
add_text("f2_t_point2", F2, 920, 520, "🔒 Data storage tidak dibuka tanpa izin", size=12, fill="#334155")
add_text("f2_t_point3", F2, 920, 545, "📱 Pembayaran QRIS setelah biaya disetujui", size=12, fill="#334155")

# Help box below
add_rect("f2_help_box", F2, 890, 680, 470, 80, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f2_hb_icon", F2, 915, 705, "🎧", size=20, fill="#0d6efd")
add_text("f2_hb_t", F2, 955, 698, "Butuh Bantuan?", size=14, fill="#0f172a", bold=True)
add_text("f2_hb_d", F2, 955, 722, "Hubungi hotline teknisi di WhatsApp 0812-9876-5432.", size=12, fill="#64748b")


# --- FRAME 3: 03_Tracking_Portal_Triage (x=3200, y=0, w=1440, h=960) ---
F3 = add_frame("03_Tracking_Portal_Triage", 3200, 0, 1440, 960, fill="#f8fafd")

# Header
add_rect("f3_nav", F3, 0, 0, 1440, 72, fill="#ffffff", radius=0, stroke="#e2e8f0")
add_rect("f3_logo_bg", F3, 80, 18, 36, 36, fill="#0f172a", radius=8, stroke=None)
add_text("f3_sc", F3, 88, 26, "SC", size=15, fill="#38bdf8", bold=True)
add_text("f3_ser", F3, 124, 23, "Ser", size=20, fill="#0f172a", bold=True)
add_text("f3_comp", F3, 156, 23, "Comp", size=20, fill="#0d6efd", bold=True)
add_text("f3_tag", F3, 124, 46, "PORTAL PELACAKAN PELANGGAN", size=9, fill="#64748b", bold=True)

add_input("f3_search_resi", F3, 580, 18, 220, 36, "SC-2026-9042")
add_button("f3_btn_lacak", F3, 808, 18, 70, 36, "Lacak", fill="#ffffff", text_color="#0f172a", radius=6)
add_rect("f3_bl_b", F3, 808, 18, 70, 36, fill="none", radius=6, stroke="#cbd5e1", stroke_w=1)
add_button("f3_btn_home", F3, 890, 18, 110, 36, "🏠 Beranda", fill="#ffffff", text_color="#0f172a", radius=6)
add_rect("f3_bh_b", F3, 890, 18, 110, 36, fill="none", radius=6, stroke="#cbd5e1", stroke_w=1)
add_button("f3_btn_new_res", F3, 1010, 18, 150, 36, "⊕ Reservasi Baru", fill="#0d6efd", text_color="#ffffff", radius=6, bold=True)

# Top Ticket Summary Box
add_rect("f3_ticket_box", F3, 80, 96, 1280, 96, fill="#ffffff", radius=16, stroke="#e2e8f0")
add_text("f3_lbl_nomor", F3, 110, 118, "NOMOR TIKET:", size=12, fill="#64748b", bold=True)
add_text("f3_val_nomor", F3, 210, 112, "SC-2026-9042", size=24, fill="#0d6efd", bold=True)
add_badge(F3, 400, 116, "📋 Salin", fill="#ffffff", text_color="#475569", stroke="#cbd5e1", width=70, height=24)
add_badge(F3, 480, 116, "Di Workshop", fill="#eff6ff", text_color="#0d6efd", stroke=None, width=110, height=24)

add_text("f3_tb_info", F3, 110, 152, "Perangkat: Laptop Asus ROG Strix G15 (G513)  •  Pelanggan: Hendra Wijaya", size=14, fill="#0f172a", bold=True)

# Right Hourglass Box
add_rect("f3_hg_box", F3, 900, 108, 430, 72, fill="#fffbeb", radius=10, stroke="#fde68a")
add_text("f3_hg_icon", F3, 920, 126, "⏳", size=22, fill="#d97706")
add_text("f3_hg_t", F3, 955, 120, "SLA Auto-Close (Pasca-Terima Unit)", size=13, fill="#0f172a", bold=True)
add_text("f3_hg_st", F3, 955, 138, "Menunggu Unit Diserahkan", size=13, fill="#b45309", bold=True)
add_text("f3_hg_sub", F3, 955, 156, "Masa toleransi uji 24 jam sebelum tiket resmi diselesaikan", size=11, fill="#64748b")

# 7-Step Stepper Card
add_rect("f3_stepper_card", F3, 80, 210, 1280, 120, fill="#ffffff", radius=16, stroke="#e2e8f0")
add_text("f3_stp_lbl", F3, 110, 226, "PELACAKAN TAHAPAN SERVIS REAL-TIME:", size=11, fill="#64748b", bold=True)
add_badge(F3, 1200, 222, "7 SIKLUS WORKSHOP", fill="#f8fafc", text_color="#64748b", stroke="#e2e8f0", width=140, height=22)

steps_7 = [
    ("1. Booking", "Kronologi & Foto", 110, True, False),
    ("2. Workshop", "Cek Fisik", 280, False, True),
    ("3. Approval", "Biaya Terkunci", 460, False, False),
    ("4. Bayar QRIS", "Lunas di Muka", 640, False, False),
    ("5. Reparasi", "Troubleshoot", 820, False, False),
    ("6. Selesai", "Running Test", 1000, False, False),
    ("7. Garansi", "SLA 24h & E-Warranty", 1170, False, False)
]
for st_name, st_sub, stx, is_done, is_act in steps_7:
    s_col = "#0d6efd" if is_act else ("#059669" if is_done else "#94a3b8")
    s_bg = "#eff6ff" if is_act else ("#ecfdf5" if is_done else "#f1f5f9")
    add_rect(f"f3_sc_{st_name}", F3, stx, 258, 28, 28, fill=s_bg, radius=14, stroke=s_col)
    add_text(f"f3_sn_{st_name}", F3, stx + 8, 264, "✓" if is_done else st_name[:1], size=12, fill=s_col, bold=True)
    add_text(f"f3_st_{st_name}", F3, stx, 292, st_name, size=13, fill="#0f172a" if (is_act or is_done) else "#94a3b8", bold=(is_act or is_done))
    add_text(f"f3_ss_{st_name}", F3, stx, 310, st_sub, size=11, fill="#64748b")

# Main Diagnostic Document Card
add_rect("f3_doc_card", F3, 80, 350, 1280, 580, fill="#ffffff", radius=16, stroke="#e2e8f0")
add_text("f3_doc_title", F3, 110, 375, "Lembar Persetujuan Kerusakan & Estimasi Biaya", size=18, fill="#0f172a", bold=True)
add_text("f3_doc_sub", F3, 110, 400, "Biaya wajib disetujui di muka sebelum unit dibongkar teknisi", size=13, fill="#64748b")
add_badge(F3, 1180, 375, "ZERO HIDDEN COST", fill="#eff6ff", text_color="#0d6efd", stroke=None, width=150, height=24)

# Left Column: User Statement
add_rect("f3_u_box", F3, 110, 435, 590, 120, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("f3_ub_h", F3, 126, 448, "👤 KRONOLOGI KELUHAN KONSUMEN", size=12, fill="#0f172a", bold=True)
add_badge(F3, 560, 444, "User Statement", fill="#ffffff", text_color="#475569", stroke="#cbd5e1", width=120, height=22)
add_text("f3_ub_t1", F3, 126, 480, "Laptop mati mendadak saat rendering 3D, tercium bau sangit dari ventilasi exhaust", size=12, fill="#334155")
add_text("f3_ub_t2", F3, 126, 500, "belakang.", size=12, fill="#334155")
add_text("f3_ub_m", F3, 126, 530, "Metode Penyerahan: Diantar Sendiri", size=11, fill="#64748b")

# Right Column: Meja Kerja Findings
add_rect("f3_mk_box", F3, 730, 435, 600, 120, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("f3_mk_h", F3, 746, 448, "⚙ HASIL DIAGNOSA MEJA KERJA", size=12, fill="#0f172a", bold=True)
add_badge(F3, 1180, 444, "Teknisi Hardware", fill="#eff6ff", text_color="#0d6efd", stroke=None, width=130, height=22)
add_text("f3_mk_t1", F3, 746, 480, "Bearing kipas pendingin GPU macet total berkerak debu tebal, thermal paste mengeras", size=12, fill="#334155")
add_text("f3_mk_t2", F3, 746, 500, "jadi bubuk.", size=12, fill="#334155")
add_text("f3_mk_p", F3, 746, 530, "Teknisi Pemeriksa: Budi Santoso", size=11, fill="#64748b", bold=True)

# Rencana Tindakan
add_rect("f3_act_box", F3, 110, 575, 1220, 60, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("f3_ab_h", F3, 126, 586, "🔧 RENCANA TINDAKAN PERBAIKAN", size=12, fill="#0f172a", bold=True)
add_badge(F3, 1180, 582, "SOP Terverifikasi", fill="#ecfdf5", text_color="#059669", stroke=None, width=130, height=22)
add_text("f3_ab_d", F3, 126, 610, "Ganti modul dual fan cooler, deep cleaning heatsink, dan repasta thermal Arctic MX-4.", size=13, fill="#0f172a", bold=True)

# Table Header
add_rect("f3_th_bg", F3, 110, 655, 1220, 36, fill="#f1f5f9", radius=6, stroke="#e2e8f0")
add_text("f3_th1", F3, 130, 666, "Komponen Layanan / Suku Cadang", size=12, fill="#475569", bold=True)
add_text("f3_th2", F3, 780, 666, "Kategori", size=12, fill="#475569", bold=True)
add_text("f3_th3", F3, 1180, 666, "Biaya (Rp)", size=12, fill="#475569", bold=True)

cost_f3 = [
    ("Modul Fan Cooler Asus ROG Strix G15 (Pair)", "Suku Cadang", "Rp 220.000"),
    ("Jasa Bongkar Pasang, Cleaning & Stress-test 24h", "Jasa Teknisi", "Rp 150.000"),
    ("Thermal Paste Arctic MX-4 High Performance", "Konsumabel", "Rp 75.000")
]
fy = 705
for cn, ck, cv in cost_f3:
    add_text(f"f3_cn_{cn}", F3, 130, fy, cn, size=13, fill="#0f172a", bold=True)
    add_text(f"f3_ck_{cn}", F3, 780, fy, ck, size=13, fill="#64748b")
    add_text(f"f3_cv_{cn}", F3, 1180, fy, cv, size=13, fill="#0f172a", bold=True)
    fy += 32

btn_f3_approval = add_button("f3_btn_appr", F3, 110, 840, 380, 50, "Tinjau Estimasi Biaya & Persetujuan Konsumen →", fill="#0d6efd", text_color="#ffffff", radius=10, bold=True)


# --- FRAME 4: 04_Tracking_Portal_Approval (x=4800, y=0, w=1440, h=960) ---
F4 = add_frame("04_Tracking_Portal_Approval", 4800, 0, 1440, 960, fill="#f8fafd")

# Header
add_rect("f4_nav", F4, 0, 0, 1440, 72, fill="#ffffff", radius=0, stroke="#e2e8f0")
add_rect("f4_logo_bg", F4, 80, 18, 36, 36, fill="#0f172a", radius=8, stroke=None)
add_text("f4_sc", F4, 88, 26, "SC", size=15, fill="#38bdf8", bold=True)
add_text("f4_ser", F4, 124, 23, "Ser", size=20, fill="#0f172a", bold=True)
add_text("f4_comp", F4, 156, 23, "Comp", size=20, fill="#0d6efd", bold=True)
add_text("f4_tag", F4, 124, 46, "PORTAL PELACAKAN PELANGGAN", size=9, fill="#64748b", bold=True)

# Top Ticket Box (Approval Biaya Active)
add_rect("f4_ticket_box", F4, 80, 96, 1280, 96, fill="#ffffff", radius=16, stroke="#e2e8f0")
add_text("f4_lbl_nomor", F4, 110, 118, "NOMOR TIKET:", size=12, fill="#64748b", bold=True)
add_text("f4_val_nomor", F4, 210, 112, "SC-2026-9042", size=24, fill="#0d6efd", bold=True)
add_badge(F4, 400, 116, "📋 Salin", fill="#ffffff", text_color="#475569", stroke="#cbd5e1", width=70, height=24)
add_badge(F4, 480, 116, "Approval Biaya", fill="#fffbeb", text_color="#d97706", stroke=None, width=130, height=24)
add_text("f4_tb_info", F4, 110, 152, "Perangkat: Laptop Asus ROG Strix G15 (G513)  •  Pelanggan: Hendra Wijaya", size=14, fill="#0f172a", bold=True)

# Right Hourglass
add_rect("f4_hg_box", F4, 900, 108, 430, 72, fill="#fffbeb", radius=10, stroke="#fde68a")
add_text("f4_hg_icon", F4, 920, 126, "⏳", size=22, fill="#d97706")
add_text("f4_hg_t", F4, 955, 120, "SLA Auto-Close (Pasca-Terima Unit)", size=13, fill="#0f172a", bold=True)
add_text("f4_hg_st", F4, 955, 138, "Menunggu Konfirmasi Biaya", size=13, fill="#b45309", bold=True)
add_text("f4_hg_sub", F4, 955, 156, "Biaya terkunci. Unit tidak akan dibongkar sebelum disetujui.", size=11, fill="#64748b")

# Stepper (Step 3 Approval Active)
add_rect("f4_stepper_card", F4, 80, 210, 1280, 120, fill="#ffffff", radius=16, stroke="#e2e8f0")
add_text("f4_stp_lbl", F4, 110, 226, "PELACAKAN TAHAPAN SERVIS REAL-TIME:", size=11, fill="#64748b", bold=True)
add_badge(F4, 1200, 222, "7 SIKLUS WORKSHOP", fill="#f8fafc", text_color="#64748b", stroke="#e2e8f0", width=140, height=22)

steps_7_f4 = [
    ("1. Booking", "Kronologi & Foto", 110, True, False),
    ("2. Workshop", "Cek Fisik", 280, True, False),
    ("3. Approval", "Biaya Terkunci", 460, False, True),
    ("4. Bayar QRIS", "Lunas di Muka", 640, False, False),
    ("5. Reparasi", "Troubleshoot", 820, False, False),
    ("6. Selesai", "Running Test", 1000, False, False),
    ("7. Garansi", "SLA 24h & E-Warranty", 1170, False, False)
]
for st_name, st_sub, stx, is_done, is_act in steps_7_f4:
    s_col = "#d97706" if is_act else ("#059669" if is_done else "#94a3b8")
    s_bg = "#fffbeb" if is_act else ("#ecfdf5" if is_done else "#f1f5f9")
    add_rect(f"f4_sc_{st_name}", F4, stx, 258, 28, 28, fill=s_bg, radius=14, stroke=s_col)
    add_text(f"f4_sn_{st_name}", F4, stx + 8, 264, "✓" if is_done else st_name[:1], size=12, fill=s_col, bold=True)
    add_text(f"f4_st_{st_name}", F4, stx, 292, st_name, size=13, fill="#0f172a" if (is_act or is_done) else "#94a3b8", bold=(is_act or is_done))
    add_text(f"f4_ss_{st_name}", F4, stx, 310, st_sub, size=11, fill="#64748b")

# Main Cost Approval Card
add_rect("f4_main_card", F4, 80, 350, 1280, 580, fill="#ffffff", radius=16, stroke="#e2e8f0")
add_text("f4_mc_title", F4, 110, 375, "Rincian Biaya Perbaikan Resmi & Opsi Keputusan Konsumen", size=18, fill="#0f172a", bold=True)
add_text("f4_mc_sub", F4, 110, 400, "Sesuai SOP SerComp, jika Anda menolak biaya ini, unit dikembalikan bebas biaya pengerjaan.", size=13, fill="#64748b")

# Table
add_rect("f4_th_bg", F4, 110, 435, 1220, 36, fill="#f8fafc", radius=6, stroke="#e2e8f0")
add_text("f4_th1", F4, 130, 446, "Komponen Suku Cadang & Jasa Reparasi", size=12, fill="#475569", bold=True)
add_text("f4_th2", F4, 850, 446, "Garansi", size=12, fill="#475569", bold=True)
add_text("f4_th3", F4, 1150, 446, "Biaya Satuan", size=12, fill="#475569", bold=True)

costs_f4 = [
    ("Modul Fan Cooler Original Asus ROG Strix G15 (Pair)", "90 Hari", "Rp 220.000"),
    ("Jasa Reparasi Motherboard, Deep Cleaning, & QC 24h", "90 Hari", "Rp 150.000"),
    ("Aplikasi Thermal Paste Arctic MX-4 High Performance", "90 Hari", "Rp 75.000")
]
ay = 485
for ac_n, ac_g, ac_v in costs_f4:
    add_text(f"f4_acn_{ac_n}", F4, 130, ay, ac_n, size=13, fill="#0f172a", bold=True)
    add_badge(F4, 850, ay - 4, ac_g, fill="#ecfdf5", text_color="#059669", stroke=None, width=90, height=22)
    add_text(f"f4_acv_{ac_n}", F4, 1150, ay, ac_v, size=13, fill="#0f172a", bold=True)
    ay += 36

add_rect("f4_div_tot", F4, 110, ay + 10, 1220, 1, fill="#cbd5e1", radius=0, stroke=None)

# Total Box
add_rect("f4_tot_box", F4, 850, ay + 20, 480, 80, fill="#eff6ff", radius=10, stroke="#bfdbfe")
add_text("f4_tbl_l", F4, 870, ay + 36, "TOTAL BIAYA TERKUNCI:", size=13, fill="#1e40af", bold=True)
add_text("f4_tbl_v", F4, 870, ay + 60, "Rp 445.000", size=26, fill="#0d6efd", bold=True)
add_text("f4_tbl_note", F4, 1050, ay + 65, "(Termasuk PPN 0% & Garansi 90 Hari)", size=11, fill="#3b82f6")

# Action Decision Buttons
btn_f4_pay_qris = add_button("f4_btn_agree_pay", F4, 110, 720, 380, 52, "Setujui Estimasi & Bayar DP QRIS ✓", fill="#059669", text_color="#ffffff", radius=10, bold=True)
add_button("f4_btn_wa_nego", F4, 510, 720, 360, 52, "Konsultasi Nego via WhatsApp", fill="#ffffff", text_color="#0f172a", radius=10, bold=True)
add_rect("f4_bwn_b", F4, 510, 720, 360, 52, fill="none", radius=10, stroke="#cbd5e1", stroke_w=1)
add_button("f4_btn_reject_unit", F4, 890, 720, 340, 52, "Tolak Servis (Bebas Biaya)", fill="#fff1f2", text_color="#e11d48", radius=10, bold=True)
add_rect("f4_bru_b", F4, 890, 720, 340, 52, fill="none", radius=10, stroke="#fecdd3", stroke_w=1)

# QRIS Preview Box
add_rect("f4_qris_deck", F4, 110, 790, 1220, 120, fill="#f8fafc", radius=10, stroke="#e2e8f0")
add_text("f4_qd_qr", F4, 140, 840, "📱 QRIS DINAMIS", size=13, fill="#0d6efd", bold=True)
add_text("f4_qd_t", F4, 280, 810, "Kunci Antrean Servis dengan Pembayaran QRIS Dinamis", size=14, fill="#0f172a", bold=True)
add_text("f4_qd_d", F4, 280, 832, "Teknisi akan langsung mulai pengerjaan saat pembayaran tervalidasi otomatis oleh sistem.", size=12, fill="#64748b")
btn_f4_invoice = add_button("f4_btn_prat_inv", F4, 280, 860, 240, 36, "Pratinjau Faktur Estimasi 📄", fill="#ffffff", text_color="#0d6efd", radius=6)
add_rect("f4_bpi_b", F4, 280, 860, 240, 36, fill="none", radius=6, stroke="#0d6efd", stroke_w=1)


# --- FRAME 5: 05_Tracking_Portal_Handover (x=6400, y=0, w=1440, h=960) ---
F5 = add_frame("05_Tracking_Portal_Handover", 6400, 0, 1440, 960, fill="#f8fafd")

# Header
add_rect("f5_nav", F5, 0, 0, 1440, 72, fill="#ffffff", radius=0, stroke="#e2e8f0")
add_rect("f5_logo_bg", F5, 80, 18, 36, 36, fill="#0f172a", radius=8, stroke=None)
add_text("f5_sc", F5, 88, 26, "SC", size=15, fill="#38bdf8", bold=True)
add_text("f5_ser", F5, 124, 23, "Ser", size=20, fill="#0f172a", bold=True)
add_text("f5_comp", F5, 156, 23, "Comp", size=20, fill="#0d6efd", bold=True)
add_text("f5_tag", F5, 124, 46, "PORTAL PELACAKAN PELANGGAN", size=9, fill="#64748b", bold=True)

# Top Ticket Box (Closed Ticket Rina Kartika)
add_rect("f5_ticket_box", F5, 80, 96, 1280, 96, fill="#ffffff", radius=16, stroke="#e2e8f0")
add_text("f5_lbl_nomor", F5, 110, 118, "NOMOR TIKET:", size=12, fill="#64748b", bold=True)
add_text("f5_val_nomor", F5, 210, 112, "SC-2026-8812", size=24, fill="#0d6efd", bold=True)
add_badge(F5, 400, 116, "📋 Salin", fill="#ffffff", text_color="#475569", stroke="#cbd5e1", width=70, height=24)
add_badge(F5, 480, 116, "Closed", fill="#ecfdf5", text_color="#059669", stroke=None, width=90, height=24)
add_text("f5_tb_info", F5, 110, 152, "Perangkat: Laptop Lenovo Ideapad Slim 3 14ALC6  •  Pelanggan: Rina Kartika", size=14, fill="#0f172a", bold=True)

# Right SLA Closed Box
add_rect("f5_hg_box", F5, 900, 108, 430, 72, fill="#ecfdf5", radius=10, stroke="#a7f3d0")
add_text("f5_hg_icon", F5, 920, 126, "⏳", size=22, fill="#059669")
add_text("f5_hg_t", F5, 955, 120, "SLA Auto-Close (Pasca-Terima Unit)", size=13, fill="#0f172a", bold=True)
add_text("f5_hg_st", F5, 955, 138, "Tiket Selesai Permanen", size=13, fill="#059669", bold=True)
add_text("f5_hg_sub", F5, 955, 156, "Masa toleransi uji 24 jam sebelum tiket resmi diselesaikan", size=11, fill="#64748b")

# Stepper (All 7 steps completed with checkmarks)
add_rect("f5_stepper_card", F5, 80, 210, 1280, 120, fill="#ffffff", radius=16, stroke="#e2e8f0")
add_text("f5_stp_lbl", F5, 110, 226, "PELACAKAN TAHAPAN SERVIS REAL-TIME:", size=11, fill="#64748b", bold=True)
add_badge(F5, 1200, 222, "7 SIKLUS WORKSHOP", fill="#f8fafc", text_color="#64748b", stroke="#e2e8f0", width=140, height=22)

for st_name, st_sub, stx, _, _ in steps_7:
    add_rect(f"f5_sc_{st_name}", F5, stx, 258, 28, 28, fill="#ecfdf5", radius=14, stroke="#059669")
    add_text(f"f5_sn_{st_name}", F5, stx + 8, 264, "✓", size=12, fill="#059669", bold=True)
    add_text(f"f5_st_{st_name}", F5, stx, 292, st_name, size=13, fill="#0f172a", bold=True)
    add_text(f"f5_ss_{st_name}", F5, stx, 310, st_sub, size=11, fill="#64748b")

# Handover Document Card
add_rect("f5_doc_card", F5, 80, 350, 1280, 580, fill="#ffffff", radius=16, stroke="#e2e8f0")
add_text("f5_dc_t", F5, 110, 375, "Berita Acara Serah Terima Unit & Garansi Aktif", size=18, fill="#0f172a", bold=True)
add_text("f5_dc_s", F5, 110, 400, "Unit telah diserahkan kembali kepada konsumen dalam kondisi normal dan teruji.", size=13, fill="#64748b")
add_badge(F5, 1180, 375, "UNIT TELAH DIAMBIL", fill="#ecfdf5", text_color="#059669", stroke=None, width=160, height=24)

# 2 Columns
add_rect("f5_c1", F5, 110, 435, 590, 220, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("f5_c1_h", F5, 130, 452, "📋 KRONOLOGI KELUHAN KONSUMEN", size=12, fill="#0f172a", bold=True)
add_badge(F5, 560, 448, "User Statement", fill="#ffffff", text_color="#475569", stroke="#cbd5e1", width=120, height=22)
add_text("f5_c1_t1", F5, 130, 485, "Layar bergaris vertikal ungu-hijau setelah laptop tertindih buku tebal di ransel.", size=12, fill="#334155")
add_text("f5_c1_m", F5, 130, 520, "Metode Penyerahan: Diantar Sendiri", size=11, fill="#64748b")
add_text("f5_c1_w", F5, 130, 545, "Garansi Digital: WAR-SC-2026-8812 (Aktif s/d 25 Jan 2027)", size=12, fill="#059669", bold=True)

add_rect("f5_c2", F5, 730, 435, 600, 220, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("f5_c2_h", F5, 750, 452, "⚙ HASIL DIAGNOSA MEJA KERJA", size=12, fill="#0f172a", bold=True)
add_badge(F5, 1180, 448, "Teknisi Hardware", fill="#eff6ff", text_color="#0d6efd", stroke=None, width=130, height=22)
add_text("f5_c2_t1", F5, 750, 485, "Panel IPS mengalami crack internal pada substrate kaca driver gate COF kanan.", size=12, fill="#334155")
add_text("f5_c2_t2", F5, 750, 508, "TINDAKAN: Penggantian modul panel layar LCD 14.0 FHD IPS slim original.", size=12, fill="#059669", bold=True)
add_text("f5_c2_p", F5, 750, 545, "Teknisi Pemeriksa: Agus Prasetyo", size=11, fill="#64748b", bold=True)

# Bottom Actions
btn_f5_invoice = add_button("f5_btn_unduh_pdf", F5, 110, 680, 340, 50, "🖨 Unduh Faktur Resmi (PDF)", fill="#059669", text_color="#ffffff", radius=10, bold=True)
btn_f5_new_booking = add_button("f5_btn_new_res", F5, 470, 680, 280, 50, "⊕ Buat Reservasi Baru", fill="#ffffff", text_color="#0f172a", radius=10, bold=True)
add_rect("f5_bnr_b", F5, 470, 680, 280, 50, fill="none", radius=10, stroke="#cbd5e1", stroke_w=1)


# --- FRAME 6: 06_Technician_Login (x=0, y=1120, w=1440, h=960) ---
F6 = add_frame("06_Technician_Login", 0, 1120, 1440, 960, fill="#f8fafd")

# Centered Auth Card
add_rect("f6_card", F6, 500, 110, 440, 740, fill="#ffffff", radius=20, stroke="#e2e8f0")
add_rect("f6_logo_bg", F6, 536, 145, 38, 38, fill="#0f172a", radius=8, stroke=None)
add_text("f6_sc", F6, 544, 154, "SC", size=15, fill="#38bdf8", bold=True)
add_text("f6_ser", F6, 580, 148, "Ser", size=20, fill="#0f172a", bold=True)
add_text("f6_comp", F6, 612, 148, "Comp", size=20, fill="#0d6efd", bold=True)
add_badge(F6, 715, 150, "🛡 Internal Workshop Staf", fill="#eff6ff", text_color="#0d6efd", stroke=None, width=175, height=26)

add_text("f6_title", F6, 536, 206, "Login Teknisi & Admin", size=22, fill="#0f172a", bold=True)
add_text("f6_sub1", F6, 536, 236, "Autentikasi staf teknisi untuk input diagnosa,", size=13, fill="#64748b")
add_text("f6_sub2", F6, 536, 256, "estimasi biaya, & approval pengerjaan.", size=13, fill="#64748b")

# Demo Quick Picker Box
add_rect("f6_demo_box", F6, 536, 290, 368, 100, fill="#f8fafc", radius=10, stroke="#e2e8f0")
add_text("f6_db_lbl", F6, 552, 304, "Pilih Akun Demo Cepat:", size=12, fill="#475569", bold=True)
btn_f6_admin = add_button("f6_btn_adm", F6, 552, 326, 160, 34, "🛡 Admin", fill="#0d6efd", text_color="#ffffff", radius=6)
btn_f6_tech = add_button("f6_btn_tch", F6, 726, 326, 160, 34, "🔧 Teknisi", fill="#ffffff", text_color="#0d6efd", radius=6)
add_rect("f6_bt_b", F6, 726, 326, 160, 34, fill="none", radius=6, stroke="#cbd5e1", stroke_w=1)

add_text("f6_demo_t1", F6, 552, 368, "Admin: admin@sercomp.id / admin123 (Manajemen & Harga)", size=10, fill="#64748b")
add_text("f6_demo_t2", F6, 552, 384, "Teknisi: TEK-2026-01 / teknisi123 (Budi - Pengerjaan Unit)", size=10, fill="#64748b")

add_input("f6_uid", F6, 536, 435, 368, 46, "👤  TEK-2026-01", label="ID Karyawan / Kode Staf Teknisi")
add_input("f6_pwd", F6, 536, 520, 368, 46, "🔑  ••••••••••", label="Kata Sandi Staf")

btn_f6_submit = add_button("f6_btn_submit", F6, 536, 595, 368, 48, "→] Masuk ke Panel Workshop", fill="#0d6efd", text_color="#ffffff", radius=8, bold=True)

add_text("f6_foot1", F6, 550, 670, "Pelanggan ingin lacak unit servis?", size=12, fill="#64748b")
btn_f6_home = add_button("f6_btn_lacak_tiket", F6, 730, 665, 160, 26, "Lacak Nomor Tiket di sini", fill="#ffffff", text_color="#0d6efd", radius=4)


# --- FRAME 7: 07_Technician_Dashboard_KPI (x=1600, y=1120, w=1440, h=960) ---
F7 = add_frame("07_Technician_Dashboard_KPI", 1600, 1120, 1440, 960, fill="#f8fafd")
nav_f7 = build_workshop_sidebar(F7, active_label="Dashboard")

# Header
add_text("f7_title", F7, 270, 24, "Dashboard KPI & Ringkasan Workshop", size=22, fill="#0f172a", bold=True)
add_text("f7_sub", F7, 270, 52, "Monitoring indikator performa perbaikan, kepatuhan SLA 1x24 jam, dan omzet bengkel.", size=13, fill="#64748b")
add_button("f7_btn_date", F7, 890, 24, 150, 38, "📅 19 November 2026", fill="#ffffff", text_color="#475569", radius=8)
add_rect("f7_bd_b", F7, 890, 24, 150, 38, fill="none", radius=8, stroke="#cbd5e1", stroke_w=1)
add_button("f7_btn_exp", F7, 1050, 24, 190, 38, "Ekspor CSV (Business Intelligence)", fill="#ffffff", text_color="#059669", radius=8)
add_rect("f7_be_b", F7, 1050, 24, 190, 38, fill="none", radius=8, stroke="#059669", stroke_w=1)
btn_f7_orders_top = add_button("f7_btn_orders_top", F7, 1250, 24, 160, 38, "Kelola Antrean Servis", fill="#0d6efd", text_color="#ffffff", radius=8, bold=True)

# Amber Card: Permintaan Nego
add_rect("f7_nego_card", F7, 270, 96, 1140, 64, fill="#fffbeb", radius=10, stroke="#fde68a")
add_text("f7_nc_icon", F7, 290, 116, "💬", size=20, fill="#d97706")
add_text("f7_nc_t", F7, 325, 108, "Perhatian Admin: 1 Pelanggan Mengajukan Negosiasi Biaya!", size=13, fill="#0f172a", bold=True)
add_text("f7_nc_d", F7, 325, 130, "Pelanggan meminta penyesuaian biaya jasa & suku cadang. Tinjau lembar estimasi untuk memberikan respon/diskon.", size=12, fill="#475569")
add_button("f7_btn_nego", F7, 1220, 110, 170, 36, "→ Tinjau Permintaan Nego", fill="#f59e0b", text_color="#0f172a", radius=6, bold=True)

# CRM Banner Card
add_rect("f7_crm_card", F7, 270, 172, 1140, 54, fill="#ffffff", radius=10, stroke="#e2e8f0")
add_text("f7_cc_icon", F7, 290, 188, "📊", size=18, fill="#0d6efd")
add_text("f7_cc_t", F7, 325, 180, "Database & Analisis Pelanggan CRM", size=13, fill="#0f172a", bold=True)
add_text("f7_cc_d", F7, 325, 200, "Segmentasi loyalitas pelanggan: pelanggan setia, aktif, dan prospek baru", size=11, fill="#64748b")
add_badge(F7, 900, 186, "★ Setia: 3", fill="#ecfdf5", text_color="#059669", stroke=None, width=90, height=24)
add_badge(F7, 1000, 186, "⚡ Aktif: 2", fill="#eff6ff", text_color="#0d6efd", stroke=None, width=90, height=24)
add_badge(F7, 1100, 186, "💬 Prospek: 1", fill="#fffbeb", text_color="#d97706", stroke=None, width=100, height=24)
btn_f7_crm = add_button("f7_btn_crm", F7, 1210, 182, 100, 32, "Buka CRM →", fill="#ffffff", text_color="#0f172a", radius=6)
add_rect("f7_bc_b", F7, 1210, 182, 100, 32, fill="none", radius=6, stroke="#cbd5e1", stroke_w=1)

# 4 Stat Cards
kpis_f7 = [
    ("TOTAL ANTREAN UNIT", "8 Unit", "↗ Terdata di Database", "#0f172a", "#eff6ff", "#0d6efd", 270),
    ("SEDANG DIKERJAKAN", "2 Unit", "Lunas QRIS: Di meja reparasi", "#0f172a", "#ecfdf5", "#059669", 565),
    ("MENUNGGU APPROVAL / BAYAR", "1 Unit", "Menunggu konfirmasi konsumen", "#d97706", "#fffbeb", "#d97706", 860),
    ("TOTAL OMZET SERVIS LUNAS", "Rp 2.470.000", "Berdasarkan transaksi QRIS tervalidasi", "#0d6efd", "#eff6ff", "#0d6efd", 1155)
]
for kt, kv, ks, kc, kbg, kic, kx in kpis_f7:
    is_blue_deck = ("OMZET" in kt)
    bg_card = "#eff6ff" if is_blue_deck else "#ffffff"
    add_rect(f"f7_kc_{kt}", F7, kx, 240, 255, 120, fill=bg_card, radius=12, stroke="#bfdbfe" if is_blue_deck else "#e2e8f0")
    add_text(f"f7_kt_{kt}", F7, kx + 16, 254, kt, size=10, fill="#64748b" if not is_blue_deck else "#1e40af", bold=True)
    add_rect(f"f7_kic_{kt}", F7, kx + 205, 250, 32, 32, fill=kbg, radius=16, stroke=None)
    add_text(f"f7_kv_{kt}", F7, kx + 16, 280, kv, size=24, fill=kc, bold=True)
    add_text(f"f7_ks_{kt}", F7, kx + 16, 324, ks, size=10, fill="#059669" if ("Terdata" in ks or "Lunas" in ks) else "#64748b")

# Middle Row: Priority Unit & SLA
add_rect("f7_prio_box", F7, 270, 375, 550, 270, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f7_pb_t", F7, 290, 395, "Unit Prioritas di Meja Kerja", size=16, fill="#0f172a", bold=True)
add_text("f7_pb_s", F7, 290, 418, "Tiket terkini yang siap ditindaklanjuti teknisi.", size=12, fill="#64748b")
add_badge(F7, 710, 395, "SC-2026-9042", fill="#0d6efd", text_color="#ffffff", stroke=None, width=95, height=22)

add_rect("f7_pb_inner", F7, 290, 442, 510, 70, fill="#f8fafc", radius=8, stroke="#e2e8f0")
add_text("f7_pbi_lbl", F7, 305, 452, "PERANGKAT KONSUMEN:", size=10, fill="#64748b", bold=True)
add_text("f7_pbi_dev", F7, 305, 468, "Asus ROG Strix G15 (G513)", size=14, fill="#0f172a", bold=True)
add_text("f7_pbi_own", F7, 305, 488, "Hendra Wijaya (081234567890)", size=12, fill="#64748b")
add_badge(F7, 710, 455, "Di Workshop", fill="#fffbeb", text_color="#d97706", stroke=None, width=80, height=22)
add_text("f7_pbi_met", F7, 680, 485, "Metode: Diantar Sendiri", size=10, fill="#64748b")

add_text("f7_pb_klh", F7, 290, 520, "Keluhan Konsumen / Diagnosa Fisik:", size=11, fill="#0f172a", bold=True)
add_text("f7_pb_txt", F7, 290, 536, "Bearing kipas pendingin GPU macet total berkerak debu tebal, thermal paste mengeras jadi bubuk.", size=11, fill="#475569")

btn_f7_workbench = add_button("f7_btn_wb", F7, 290, 575, 260, 42, "☑ Buka Lembar Diagnosa di Meja Kerja", fill="#0d6efd", text_color="#ffffff", radius=6, bold=True)
btn_f7_invoice = add_button("f7_btn_inv_preview", F7, 565, 575, 140, 42, "📄 Pratinjau Invoice", fill="#ffffff", text_color="#0f172a", radius=6)
add_rect("f7_bip_b", F7, 565, 575, 140, 42, fill="none", radius=6, stroke="#cbd5e1", stroke_w=1)

# Middle Right: SLA Kualitas
add_rect("f7_sla_box", F7, 850, 375, 560, 270, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f7_sla_t", F7, 875, 395, "Kepatuhan SLA & Kualitas Layanan", size=16, fill="#0f172a", bold=True)
add_text("f7_sla_s", F7, 875, 418, "Standarisasi mutu Proyek Sistem Informasi 2.", size=12, fill="#64748b")

add_text("f7_sla_r1", F7, 875, 452, "Respon Cek Fisik Awal (< 15 Menit)", size=12, fill="#0f172a", bold=True)
add_text("f7_sla_v1", F7, 1315, 452, "98.5% Tepat Waktu", size=11, fill="#059669", bold=True)
add_rect("f7_bar1_bg", F7, 875, 470, 510, 8, fill="#e2e8f0", radius=4, stroke=None)
add_rect("f7_bar1_fill", F7, 875, 470, 500, 8, fill="#059669", radius=4, stroke=None)

add_text("f7_sla_r2", F7, 875, 492, "Toleransi Uji 1x24 Jam Auto-Close", size=12, fill="#0f172a", bold=True)
add_text("f7_sla_v2", F7, 1335, 492, "100% Terlaksana", size=11, fill="#0d6efd", bold=True)
add_rect("f7_bar2_bg", F7, 875, 510, 510, 8, fill="#e2e8f0", radius=4, stroke=None)
add_rect("f7_bar2_fill", F7, 875, 510, 510, 8, fill="#0d6efd", radius=4, stroke=None)

add_text("f7_sla_r3", F7, 875, 532, "Akurasi Estimasi Biaya di Muka", size=12, fill="#0f172a", bold=True)
add_text("f7_sla_v3", F7, 1345, 532, "96.0% Sesuai", size=11, fill="#0284c7", bold=True)
add_rect("f7_bar3_bg", F7, 875, 550, 510, 8, fill="#e2e8f0", radius=4, stroke=None)
add_rect("f7_bar3_fill", F7, 875, 550, 490, 8, fill="#0284c7", radius=4, stroke=None)

# CSAT Box
add_rect("f7_csat_box", F7, 875, 570, 510, 60, fill="#f8fafc", radius=8, stroke="#e2e8f0")
add_text("f7_csat_star", F7, 895, 582, "⭐⭐⭐⭐⭐  4.92 / 5.0", size=14, fill="#0f172a", bold=True)
add_text("f7_csat_sub", F7, 895, 604, "Berdasarkan ulasan kepuasan pelanggan purnajual", size=11, fill="#64748b")
add_badge(F7, 1280, 584, "Top Rating", fill="#059669", text_color="#ffffff", stroke=None, width=95, height=24)


# --- FRAME 8: 08_Service_Orders_Queue (x=3200, y=1120, w=1440, h=960) ---
F8 = add_frame("08_Service_Orders_Queue", 3200, 1120, 1440, 960, fill="#f8fafd")
nav_f8 = build_workshop_sidebar(F8, active_label="Antrean")

# Header
add_text("f8_title", F8, 270, 24, "Daftar Servis Unit (Job Orders)", size=22, fill="#0f172a", bold=True)
add_text("f8_sub", F8, 270, 52, "Manajemen seluruh perangkat servis, filter kategori unit, dan kontrol tahapan perbaikan.", size=13, fill="#64748b")
add_button("f8_btn_date", F8, 1080, 24, 150, 38, "📅 19 November 2026", fill="#ffffff", text_color="#475569", radius=8)
add_rect("f8_b8d_b", F8, 1080, 24, 150, 38, fill="none", radius=8, stroke="#cbd5e1", stroke_w=1)
add_button("f8_btn_add", F8, 1245, 24, 165, 38, "⊕ Input Tiket Baru", fill="#0d6efd", text_color="#ffffff", radius=8, bold=True)

# 2 Rows of Tabs
add_button("f8_tab_all", F8, 270, 85, 100, 32, "Semua (8)", fill="#0d6efd", text_color="#ffffff", radius=6)
add_button("f8_tab_lap", F8, 380, 85, 110, 32, "💻 Laptop (5)", fill="#ffffff", text_color="#475569", radius=6)
add_rect("f8_tl_b", F8, 380, 85, 110, 32, fill="none", radius=6, stroke="#cbd5e1", stroke_w=1)
add_button("f8_tab_pc", F8, 500, 85, 130, 32, "🖥 PC Desktop (3)", fill="#ffffff", text_color="#475569", radius=6)
add_rect("f8_tpc_b", F8, 500, 85, 130, 32, fill="none", radius=6, stroke="#cbd5e1", stroke_w=1)
add_button("f8_tab_act", F8, 640, 85, 150, 32, "⌛ Butuh Tindakan (1)", fill="#ffffff", text_color="#475569", radius=6)
add_rect("f8_ta_b", F8, 640, 85, 150, 32, fill="none", radius=6, stroke="#cbd5e1", stroke_w=1)

add_input("f8_search", F8, 860, 85, 550, 36, "🔍 Cari nomor tiket, nama, perangkat...")

add_button("f8_tab_r2_1", F8, 270, 125, 130, 30, "🔧 Dikerjakan (2)", fill="#ffffff", text_color="#475569", radius=6)
add_rect("f8_tr21_b", F8, 270, 125, 130, 30, fill="none", radius=6, stroke="#cbd5e1", stroke_w=1)
add_button("f8_tab_r2_2", F8, 410, 125, 160, 30, "✓ Selesai & Closed (3)", fill="#ffffff", text_color="#475569", radius=6)
add_rect("f8_tr22_b", F8, 410, 125, 160, 30, fill="none", radius=6, stroke="#cbd5e1", stroke_w=1)
add_button("f8_tab_r2_3", F8, 580, 125, 130, 30, "✕ Dibatalkan (0)", fill="#ffffff", text_color="#e11d48", radius=6)
add_rect("f8_tr23_b", F8, 580, 125, 130, 30, fill="none", radius=6, stroke="#fecdd3", stroke_w=1)

# Full Queue Table
add_rect("f8_tbl_card", F8, 270, 175, 1140, 750, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_rect("f8_th_box", F8, 285, 190, 1110, 36, fill="#f8fafc", radius=6, stroke="#e2e8f0")
add_text("f8_th_1", F8, 300, 202, "NO. TIKET", size=11, fill="#475569", bold=True)
add_text("f8_th_2", F8, 385, 202, "TGL MASUK", size=11, fill="#475569", bold=True)
add_text("f8_th_3", F8, 470, 202, "PELANGGAN", size=11, fill="#475569", bold=True)
add_text("f8_th_4", F8, 620, 202, "PERANGKAT & SPESIFIKASI", size=11, fill="#475569", bold=True)
add_text("f8_th_5", F8, 800, 202, "GEJALA KENDALA / DIAGNOSA", size=11, fill="#475569", bold=True)
add_text("f8_th_6", F8, 1020, 202, "TEKNISI PJ", size=11, fill="#475569", bold=True)
add_text("f8_th_7", F8, 1170, 202, "STATUS", size=11, fill="#475569", bold=True)
add_text("f8_th_8", F8, 1300, 202, "AKSI", size=11, fill="#475569", bold=True)

q_real = [
    ("SC-2026-9077", "19 Nov 2026", "Fajar Ramadhan", "Apple MacBook Pro 14 M1", "Keyboard tombol spacebar macet...", "Belum Di-assign", "#f1f5f9", "#64748b", "Booking", "#eff6ff", "#0d6efd"),
    ("SC-2026-9051", "19 Nov 2026", "Clarissa Putri", "Acer Swift 3 SF314", "Baterai kembung menekan trackpad", "👤 Budi Santoso", "#eff6ff", "#0d6efd", "Approval Biaya", "#fffbeb", "#d97706"),
    ("SC-2026-9042", "19 Nov 2026", "Hendra Wijaya", "Asus ROG Strix G15 (G513)", "Bearing kipas GPU macet berkerak", "👤 Budi Santoso", "#eff6ff", "#0d6efd", "Di Workshop", "#eff6ff", "#0d6efd"),
    ("SC-2026-9035", "18 Nov 2026", "Siti Nurhaliza", "HP Pavilion Gaming 15-dk", "Kuningan baut hinge frame pecah", "👤 Agus Prasetyo", "#eff6ff", "#0d6efd", "Reparasi", "#eff6ff", "#0d6efd"),
    ("SC-2026-9029", "17 Nov 2026", "Bayu Wicaksono", "Dell Optiplex Tower 7080", "Kapasitor rel 12V power supply bocor", "👤 Dodi Firmansyah", "#eff6ff", "#0d6efd", "Selesai", "#0d6efd", "#ffffff"),
    ("SC-2026-9060", "16 Nov 2026", "Bpk. Hendra Gunawan", "Dell Optiplex 7090 Micro (10)", "RAM 8GB bottleneck 95% SAP ERP", "👤 Dodi Firmansyah", "#eff6ff", "#0d6efd", "Reparasi", "#eff6ff", "#0d6efd"),
    ("SC-2026-8812", "12 Nov 2026", "Rina Kartika", "Lenovo Ideapad Slim 3 14ALC6", "Panel IPS crack internal substrate", "👤 Agus Prasetyo", "#eff6ff", "#0d6efd", "Closed", "#ecfdf5", "#059669")
]

qy = 240
btn_f8_open_wb = None
for qtik, qdt, qown, qdev, qdiag, qpj, qpj_bg, qpj_col, qst, qst_bg, qst_col in q_real:
    add_text(f"f8_qt_{qtik}", F8, 300, qy + 12, qtik, size=12, fill="#0d6efd", bold=True)
    add_text(f"f8_qd_{qtik}", F8, 385, qy + 12, qdt, size=11, fill="#64748b")
    add_text(f"f8_qo_{qtik}", F8, 470, qy + 12, qown, size=12, fill="#0f172a", bold=True)
    add_text(f"f8_qdv_{qtik}", F8, 620, qy + 12, qdev, size=12, fill="#0f172a", bold=True)
    add_text(f"f8_qdg_{qtik}", F8, 800, qy + 12, qdiag[:32] + "...", size=11, fill="#475569")
    add_badge(F8, 1020, qy + 8, qpj, fill=qpj_bg, text_color=qpj_col, stroke=None, width=130, height=24)
    add_badge(F8, 1170, qy + 8, qst, fill=qst_bg, text_color=qst_col, stroke=None, width=110, height=24)
    
    b = add_button(f"f8_btn_{qtik}", F8, 1300, qy + 6, 95, 30, "🔧 Meja Kerja", fill="#0d6efd", text_color="#ffffff", radius=6)
    if qtik == "SC-2026-9042":
        btn_f8_open_wb = b
    qy += 68


# --- FRAME 9: 09_Technician_Workbench (x=4800, y=1120, w=1440, h=960) ---
F9 = add_frame("09_Technician_Workbench", 4800, 1120, 1440, 960, fill="#f8fafd")
nav_f9 = build_workshop_sidebar(F9, active_label="Meja Kerja")

# Header
add_text("f9_title", F9, 270, 24, "Meja Kerja Diagnosa Fisik Teknisi", size=22, fill="#0f172a", bold=True)
add_text("f9_sub", F9, 270, 52, "Pemeriksaan fisik meja kerja, identifikasi kerusakan hardware, dan dokumentasi foto dual-evidence running test.", size=13, fill="#64748b")
add_button("f9_btn_date", F9, 1060, 24, 150, 38, "📅 19 November 2026", fill="#ffffff", text_color="#475569", radius=8)
add_rect("f9_b9d_b", F9, 1060, 24, 150, 38, fill="none", radius=8, stroke="#cbd5e1", stroke_w=1)
btn_f9_back_orders = add_button("f9_btn_back_orders", F9, 1225, 24, 185, 38, "← Kembali ke Daftar Servis", fill="#ffffff", text_color="#0f172a", radius=8)
add_rect("f9_bbo_b", F9, 1225, 24, 185, 38, fill="none", radius=8, stroke="#cbd5e1", stroke_w=1)

# SLA Banner
add_rect("f9_sla_ban", F9, 270, 96, 1140, 68, fill="#ffffff", radius=10, stroke="#e2e8f0")
add_text("f9_sb_icon", F9, 290, 118, "⏱", size=22, fill="#0d6efd")
add_text("f9_sb_t", F9, 325, 110, "Otomasi SLA 24 Jam Pasca-Penyerahan Unit", size=13, fill="#0f172a", bold=True)
add_text("f9_sb_d", F9, 325, 132, "Setelah serah-terima unit ber-tandatangan kurir, masa uji 24 jam berjalan. Bila tanpa keluhan, sistem otomatis", size=11, fill="#64748b")
add_text("f9_sb_d2", F9, 325, 148, "menutup tiket dan mengaktifkan e-Warranty 90 hari.", size=11, fill="#64748b")
add_button("f9_btn_timeout", F9, 1160, 112, 230, 36, "⏱ Uji Timeout SLA (Auto-Close)", fill="#ffffff", text_color="#d97706", radius=6)
add_rect("f9_bt_b", F9, 1160, 112, 230, 36, fill="none", radius=6, stroke="#fde68a", stroke_w=1)

# Left Column: Ticket Info
add_rect("f9_left_box", F9, 270, 185, 420, 740, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f9_lb_lbl", F9, 290, 205, "TIKET DI MEJA KERJA", size=10, fill="#64748b", bold=True)
add_text("f9_lb_tik", F9, 290, 224, "SC-2026-9042", size=22, fill="#0d6efd", bold=True)
add_badge(F9, 580, 222, "Di Workshop", fill="#fffbeb", text_color="#d97706", stroke=None, width=95, height=24)

add_rect("f9_lb_sub1", F9, 290, 260, 380, 66, fill="#f8fafc", radius=8, stroke="#e2e8f0")
add_text("f9_s1_l", F9, 305, 272, "PERANGKAT: Laptop Asus ROG Strix G15 (G513)", size=12, fill="#0f172a", bold=True)
add_text("f9_s1_o", F9, 305, 296, "PEMILIK UNIT: Hendra Wijaya (081234567890)", size=12, fill="#475569")

add_rect("f9_lb_sub2", F9, 290, 335, 380, 80, fill="#f8fafc", radius=8, stroke="#e2e8f0")
add_text("f9_s2_t", F9, 305, 348, "🪪 TEKNISI PENANGGUNG JAWAB (PJ):", size=11, fill="#64748b", bold=True)
add_badge(F9, 305, 370, "✓ Budi Santoso (TEK-2026-01)", fill="#eff6ff", text_color="#0d6efd", stroke=None, width=190, height=22)
add_text("f9_s2_sub", F9, 510, 372, "Spesialisasi: Hardware Level 3", size=10, fill="#64748b")

add_rect("f9_lb_sub3", F9, 290, 425, 380, 80, fill="#f8fafc", radius=8, stroke="#e2e8f0")
add_text("f9_s3_t", F9, 305, 438, "💬 KRONOLOGI KERUSAKAN DARI KONSUMEN:", size=11, fill="#64748b", bold=True)
add_text("f9_s3_d", F9, 305, 460, "\"Laptop mati mendadak saat rendering 3D, tercium bau sangit", size=11, fill="#0f172a")
add_text("f9_s3_d2", F9, 305, 478, "dari ventilasi exhaust belakang.\"", size=11, fill="#0f172a")

add_rect("f9_row_m", F9, 290, 515, 380, 36, fill="#f8fafc", radius=6, stroke="#e2e8f0")
add_text("f9_rm_l", F9, 305, 526, "Metode Pengantaran:", size=12, fill="#64748b")
add_text("f9_rm_v", F9, 550, 526, "Diantar Sendiri", size=12, fill="#0f172a", bold=True)

add_rect("f9_row_c", F9, 290, 560, 380, 36, fill="#f8fafc", radius=6, stroke="#e2e8f0")
add_text("f9_rc_l", F9, 305, 571, "Add-on Deep Cleaning:", size=12, fill="#64748b")
add_text("f9_rc_v", F9, 540, 571, "Ya (+Rp 50.000)", size=12, fill="#0d6efd", bold=True)

add_rect("f9_row_p", F9, 290, 605, 380, 36, fill="#f8fafc", radius=6, stroke="#e2e8f0")
add_text("f9_rp_l", F9, 305, 616, "Add-on Repasta Arctic:", size=12, fill="#64748b")
add_text("f9_rp_v", F9, 540, 616, "Ya (+Rp 75.000)", size=12, fill="#0d6efd", bold=True)

# Yellow Alert Status
add_rect("f9_pay_alert", F9, 290, 655, 380, 100, fill="#fffbeb", radius=8, stroke="#fde68a")
add_text("f9_pa_lbl", F9, 305, 668, "STATUS PEMBAYARAN QRIS KONSUMEN:", size=10, fill="#b45309", bold=True)
add_text("f9_pa_t", F9, 305, 686, "Menunggu Pelanggan Menyetujui Biaya & Bayar QRIS", size=11, fill="#0f172a", bold=True)
add_text("f9_pa_d", F9, 305, 712, "SOP Workshop: Teknisi dilarang membongkar motherboard sebelum", size=10, fill="#64748b")
add_text("f9_pa_d2", F9, 305, 728, "pembayaran QRIS diverifikasi.", size=10, fill="#64748b")

# Right Column: Technical Diagnosis Form & Photo Evidence
add_rect("f9_right_box", F9, 710, 185, 700, 740, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f9_rb_t", F9, 735, 205, "🔧 Form Diagnosa Teknis Kerusakan (Meja Kerja Teknisi)", size=16, fill="#0f172a", bold=True)
add_badge(F9, 1310, 202, "Tahap 2 - 3", fill="#eff6ff", text_color="#0d6efd", stroke=None, width=80, height=22)
add_text("f9_rb_s", F9, 735, 230, "Laporkan temuan fisik dan rencana tindakan perbaikan. Penentuan harga komersial akan diproses oleh Admin.", size=12, fill="#64748b")

add_text("f9_f_lbl1", F9, 735, 268, "HASIL DIAGNOSA KERUSAKAN FISIK:", size=10, fill="#64748b", bold=True)
add_rect("f9_f_b1", F9, 735, 285, 650, 54, fill="#ffffff", radius=6, stroke="#cbd5e1")
add_text("f9_f_t1", F9, 750, 302, "Bearing kipas pendingin GPU macet total berkerak debu tebal, thermal paste mengeras jadi bubuk.", size=12, fill="#0f172a")

add_text("f9_f_lbl2", F9, 735, 355, "RENCANA TINDAKAN PERBAIKAN:", size=10, fill="#64748b", bold=True)
add_rect("f9_f_b2", F9, 735, 372, 650, 54, fill="#ffffff", radius=6, stroke="#cbd5e1")
add_text("f9_f_t2", F9, 750, 390, "Ganti modul dual fan cooler, deep cleaning heatsink, dan repasta thermal Arctic MX-4.", size=12, fill="#0f172a")

btn_f9_save_diag = add_button("f9_btn_save_diag", F9, 735, 445, 650, 44, "📥 Simpan Hasil Pemeriksaan Fisik & Laporkan ke Admin", fill="#0d6efd", text_color="#ffffff", radius=8, bold=True)

# Dual-Evidence Photos Box
add_text("f9_ev_title", F9, 735, 515, "📷 Lampiran Bukti Selesai Servis & Cetak Invoice", size=15, fill="#0f172a", bold=True)
add_badge(F9, 1310, 512, "Tahap 5 - 6", fill="#ecfdf5", text_color="#059669", stroke=None, width=80, height=22)
add_text("f9_ev_sub", F9, 735, 540, "Wajib melampirkan foto laptop menyala normal dan suku cadang lama.", size=12, fill="#64748b")

add_rect("f9_ev_card1", F9, 735, 570, 310, 180, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("f9_ec1_t", F9, 770, 585, "BUKTI 1: UNIT NYALA (RUNNING TEST)", size=10, fill="#0f172a", bold=True)
add_rect("f9_ec1_img", F9, 750, 608, 280, 125, fill="#1e293b", radius=6, stroke=None)
add_text("f9_ec1_txt", F9, 810, 668, "💻 LAPTOP RUNNING OK", size=12, fill="#10b981", bold=True)

add_rect("f9_ev_card2", F9, 1075, 570, 310, 180, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("f9_ec2_t", F9, 1100, 585, "BUKTI 2: MODUL SUKU CADANG RUSAK", size=10, fill="#0f172a", bold=True)
add_rect("f9_ec2_img", F9, 1090, 608, 280, 125, fill="#334155", radius=6, stroke=None)
add_text("f9_ec2_txt", F9, 1140, 668, "⚙ FAN MODULE REPLACED", size=12, fill="#fbbf24", bold=True)


# --- FRAME 10: 10_Spareparts_Inventory (x=6400, y=1120, w=1440, h=960) ---
F10 = add_frame("10_Spareparts_Inventory", 6400, 1120, 1440, 960, fill="#f8fafd")
nav_f10 = build_workshop_sidebar(F10, active_label="Cek Stok")

add_text("f10_title", F10, 270, 24, "Katalog Suku Cadang Workshop", size=22, fill="#0f172a", bold=True)
add_text("f10_sub", F10, 270, 52, "Informasi ketersediaan stok fisik suku cadang original dan pasta pendingin untuk meja kerja perbaikan.", size=13, fill="#64748b")
add_button("f10_btn_date", F10, 1260, 24, 150, 38, "📅 19 November 2026", fill="#ffffff", text_color="#475569", radius=8)
add_rect("f10_bd_b", F10, 1260, 24, 150, 38, fill="none", radius=8, stroke="#cbd5e1", stroke_w=1)

# 3 Stat Cards
add_rect("f10_k1", F10, 270, 96, 360, 100, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f10_k1_l", F10, 290, 114, "TOTAL SKU ITEM", size=10, fill="#64748b", bold=True)
add_text("f10_k1_v", F10, 290, 138, "16 Jenis", size=24, fill="#0f172a", bold=True)
add_text("f10_k1_s", F10, 290, 168, "Suku Cadang & Add-on", size=11, fill="#0d6efd")

add_rect("f10_k2", F10, 660, 96, 360, 100, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f10_k2_l", F10, 680, 114, "TOTAL UNIT FISIK", size=10, fill="#64748b", bold=True)
add_text("f10_k2_v", F10, 680, 138, "101 Pcs", size=24, fill="#059669", bold=True)
add_text("f10_k2_s", F10, 680, 168, "Tersedia di Rak Workshop", size=11, fill="#059669")

add_rect("f10_k3", F10, 1050, 96, 360, 100, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f10_k3_l", F10, 1070, 114, "STOK MENIPIS", size=10, fill="#64748b", bold=True)
add_text("f10_k3_v", F10, 1070, 138, "2 Item", size=24, fill="#d97706", bold=True)
add_text("f10_k3_s", F10, 1070, 168, "Perlu Restock", size=11, fill="#d97706")

# Parts Table
add_rect("f10_card", F10, 270, 220, 1140, 700, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f10_ct", F10, 295, 240, "Daftar Komponen & Add-on Workshop", size=16, fill="#0f172a", bold=True)
add_text("f10_cs", F10, 295, 264, "Suku cadang bergaransi distributor resmi Indonesia.", size=12, fill="#64748b")
add_input("f10_search", F10, 980, 240, 400, 36, "Cari nama part / kode...")

add_rect("f10_th_bg", F10, 295, 295, 1090, 36, fill="#f8fafc", radius=6, stroke="#e2e8f0")
add_text("f10_th1", F10, 315, 307, "KODE PART", size=11, fill="#475569", bold=True)
add_text("f10_th2", F10, 480, 307, "NAMA KOMPONEN", size=11, fill="#475569", bold=True)
add_text("f10_th3", F10, 920, 307, "KATEGORI", size=11, fill="#475569", bold=True)
add_text("f10_th4", F10, 1070, 307, "STOK TERSEDIA", size=11, fill="#475569", bold=True)
add_text("f10_th5", F10, 1260, 307, "STATUS", size=11, fill="#475569", bold=True)

parts_real = [
    ("BAT-ACER-SF3", "Baterai Internal Acer Swift 3 AP18C8K 4-Cell 4200mAh", "Cable", "5 Pcs", "Tersedia", "#ecfdf5", "#059669"),
    ("FAN-LEN-L5", "Cooling Fan Blower Lenovo Legion 5 15ACH6", "Fan", "5 Pcs", "Tersedia", "#ecfdf5", "#059669"),
    ("CAB-EDP-30PIN", "Kabel Flexible Video LVDS / eDP 30-Pin Slim Screen", "Cable", "8 Pcs", "Tersedia", "#ecfdf5", "#059669"),
    ("CAB-DC-JACK", "Kabel Konektor DC Power Jack Harness Asus TUF Gaming", "Cable", "9 Pcs", "Tersedia", "#ecfdf5", "#059669"),
    ("FAN-ACER-N5", "Kipas Pendingin CPU/GPU Acer Nitro 5 AN515", "Fan", "4 Pcs", "Tersedia", "#ecfdf5", "#059669"),
    ("FAN-ASUS-G15", "Modul Dual Fan Cooler Original Asus ROG Strix G15", "Fan", "6 Pcs", "Tersedia", "#ecfdf5", "#059669"),
    ("LCD-140-FHD", "Panel Layar LCD 14.0 Inch IPS FHD 60Hz Slim 30-Pin", "Screen", "3 Pcs", "Menipis", "#fffbeb", "#d97706"),
    ("LCD-156-FHD", "Panel Layar LCD 15.6 Inch IPS FHD 144Hz Slim 40-Pin", "Screen", "4 Pcs", "Tersedia", "#ecfdf5", "#059669"),
    ("PSU-650W-80P", "Power Supply Unit 650W 80+ Bronze Aerocool Lux", "PSU", "5 Pcs", "Tersedia", "#ecfdf5", "#059669")
]
py = 345
for pk, pn, pc, pq, ps, pbg, pcol in parts_real:
    add_text(f"f10_pk_{pk}", F10, 315, py + 8, pk, size=12, fill="#0d6efd", bold=True)
    add_text(f"f10_pn_{pk}", F10, 480, py + 8, pn, size=12, fill="#0f172a", bold=True)
    add_badge(F10, 920, py + 4, pc, fill="#f1f5f9", text_color="#475569", stroke=None, width=80, height=22)
    add_text(f"f10_pq_{pk}", F10, 1070, py + 8, pq, size=12, fill="#0f172a", bold=True)
    add_badge(F10, 1260, py + 4, ps, fill=pbg, text_color=pcol, stroke=None, width=90, height=22)
    py += 42


# --- FRAME 11: 11_Invoice_Receipt_A4 (x=0, y=2240, w=794, h=1123) ---
F11 = add_frame("11_Invoice_Receipt_A4", 0, 2240, 794, 1123, fill="#f8fafd")

# Top Navigation Bar
add_rect("f11_top_nav", F11, 40, 20, 714, 52, fill="#ffffff", radius=8, stroke="#cbd5e1")
btn_f11_dash = add_button("f11_btn_portal", F11, 60, 30, 150, 32, "← Kembali ke Portal", fill="#ffffff", text_color="#0f172a", radius=6)
add_rect("f11_bp_b", F11, 60, 30, 150, 32, fill="none", radius=6, stroke="#cbd5e1", stroke_w=1)
add_badge(F11, 230, 32, "✓ Transaksi Terverifikasi Lunas", fill="#ecfdf5", text_color="#059669", stroke=None, width=190, height=26)
add_button("f11_btn_print", F11, 560, 30, 170, 32, "🖨 Cetak / Unduh PDF", fill="#0d6efd", text_color="#ffffff", radius=6, bold=True)

# A4 Paper Card
add_rect("f11_paper", F11, 40, 85, 714, 1000, fill="#ffffff", radius=8, stroke="#cbd5e1")
add_rect("f11_top_blue_line", F11, 40, 85, 714, 4, fill="#0d6efd", radius=0, stroke=None)

# Brand Header
add_rect("f11_logo_bg", F11, 70, 120, 38, 38, fill="#0f172a", radius=8, stroke=None)
add_text("f11_sc", F11, 78, 129, "SC", size=15, fill="#38bdf8", bold=True)
add_text("f11_brand_ser", F11, 120, 122, "Ser", size=22, fill="#0f172a", bold=True)
add_text("f11_brand_comp", F11, 154, 122, "Comp", size=22, fill="#0d6efd", bold=True)
add_text("f11_comp_sub", F11, 120, 148, "PT SERCOMP DIGITAL SOLUSINDO", size=10, fill="#64748b", bold=True)
add_text("f11_addr", F11, 70, 175, "Sentra Hardware & Workshop Reparasi Laptop • Jakarta Barat", size=11, fill="#64748b")
add_text("f11_contact", F11, 70, 192, "WhatsApp: 0812-9876-5432 • Surel: billing@sercomp.id", size=11, fill="#64748b")

add_badge(F11, 580, 120, "✓ LUNAS (PAID)", fill="#ecfdf5", text_color="#059669", stroke=None, width=125, height=24)
add_text("f11_inv_title", F11, 490, 150, "INV-SC-2026-8812", size=20, fill="#0d6efd", bold=True)
add_text("f11_inv_date", F11, 545, 175, "Tanggal: 27 Oktober 2026", size=11, fill="#64748b")
add_text("f11_inv_tik", F11, 545, 192, "No. Tiket: #SC-2026-8812", size=11, fill="#64748b")

add_rect("f11_div1", F11, 70, 220, 654, 1, fill="#e2e8f0", radius=0, stroke=None)

# Customer & Device Card
add_rect("f11_cust_card", F11, 70, 235, 654, 90, fill="#ffffff", radius=8, stroke="#e2e8f0")
add_text("f11_c_lbl1", F11, 90, 248, "PELANGGAN:", size=10, fill="#64748b", bold=True)
add_text("f11_c_val1", F11, 90, 268, "Rina Kartika", size=14, fill="#0f172a", bold=True)

add_text("f11_c_lbl2", F11, 240, 248, "KONTAK WHATSAPP:", size=10, fill="#64748b", bold=True)
add_text("f11_c_val2", F11, 240, 268, "081399881122", size=13, fill="#0f172a", bold=True)

add_text("f11_c_lbl3", F11, 400, 248, "UNIT PERANGKAT:", size=10, fill="#64748b", bold=True)
add_text("f11_c_val3", F11, 400, 268, "Laptop Lenovo Ideapad Slim 3", size=13, fill="#0f172a", bold=True)
add_text("f11_c_val3b", F11, 400, 286, "14ALC6", size=13, fill="#0f172a", bold=True)

add_text("f11_c_lbl4", F11, 580, 248, "METODE PENYERAHAN:", size=10, fill="#64748b", bold=True)
add_badge(F11, 580, 268, "Diantar Sendiri", fill="#eff6ff", text_color="#0d6efd", stroke=None, width=105, height=22)

# Table Header
add_rect("f11_th_bg", F11, 70, 345, 654, 32, fill="#f8fafc", radius=4, stroke="#e2e8f0")
add_text("f11_th1", F11, 85, 356, "NO", size=10, fill="#475569", bold=True)
add_text("f11_th2", F11, 130, 356, "DESKRIPSI PEKERJAAN & SUKU CADANG", size=10, fill="#475569", bold=True)
add_text("f11_th3", F11, 480, 356, "QTY", size=10, fill="#475569", bold=True)
add_text("f11_th4", F11, 560, 356, "BIAYA SATUAN", size=10, fill="#475569", bold=True)
add_text("f11_th5", F11, 660, 356, "SUBTOTAL", size=10, fill="#475569", bold=True)

# Item 1
add_text("f11_i1_n", F11, 85, 395, "1", size=12, fill="#0f172a")
add_text("f11_i1_t", F11, 130, 395, "Jasa Diagnosa & Reparasi Hardware Meja Kerja", size=12, fill="#0f172a", bold=True)
add_text("f11_i1_d", F11, 130, 412, "Bongkar pasang modul, thermal test 24h, dan sertifikasi teknisi SerComp", size=10, fill="#64748b")
add_text("f11_i1_q", F11, 485, 395, "1", size=12, fill="#0f172a")
add_text("f11_i1_p", F11, 560, 395, "Rp 125.000", size=12, fill="#0f172a")
add_text("f11_i1_s", F11, 650, 395, "Rp 125.000", size=12, fill="#0f172a", bold=True)

# Item 2
add_text("f11_i2_n", F11, 85, 450, "2", size=12, fill="#0f172a")
add_text("f11_i2_t", F11, 130, 450, "Modul Fan Cooler Original DC 5V Brushless", size=12, fill="#0f172a", bold=True)
add_text("f11_i2_d", F11, 130, 467, "Penggantian modul baru grade OEM resmi (Garansi Terproteksi 90 Hari)", size=10, fill="#64748b")
add_text("f11_i2_q", F11, 485, 450, "1", size=12, fill="#0f172a")
add_text("f11_i2_p", F11, 560, 450, "Rp 720.000", size=12, fill="#0f172a")
add_text("f11_i2_s", F11, 650, 450, "Rp 720.000", size=12, fill="#0f172a", bold=True)

add_rect("f11_div2", F11, 70, 505, 654, 1, fill="#e2e8f0", radius=0, stroke=None)

# Calculation
add_text("f11_c_sl", F11, 540, 525, "SUBTOTAL:", size=11, fill="#64748b", bold=True)
add_text("f11_c_sv", F11, 650, 525, "Rp 845.000", size=12, fill="#0f172a", bold=True)
add_text("f11_c_pl", F11, 540, 550, "PAJAK / PPN (0%):", size=11, fill="#64748b", bold=True)
add_text("f11_c_pv", F11, 690, 550, "Rp 0", size=12, fill="#0f172a")
add_text("f11_c_tl", F11, 540, 585, "TOTAL TAGIHAN:", size=13, fill="#0f172a", bold=True)
add_text("f11_c_tv", F11, 635, 582, "Rp 845.000", size=16, fill="#0d6efd", bold=True)

# 2 Bottom Cards: QRIS & Warranty
add_rect("f11_b_qris", F11, 70, 630, 310, 120, fill="#ffffff", radius=8, stroke="#cbd5e1")
add_text("f11_bq_t", F11, 90, 646, "✓ Verifikasi Transaksi QRIS Dinamis", size=12, fill="#0f172a", bold=True)
add_text("f11_bq_d1", F11, 90, 672, "Waktu Pembayaran: 27 Okt 2026, 14:22 WIB", size=11, fill="#64748b")
add_text("f11_bq_d2", F11, 90, 695, "Status Settlement:", size=11, fill="#64748b")
add_badge(F11, 200, 690, "SETTLED (LUNAS)", fill="#ecfdf5", text_color="#059669", stroke=None, width=130, height=22)

add_rect("f11_b_warr", F11, 414, 630, 310, 120, fill="#ffffff", radius=8, stroke="#cbd5e1")
add_text("f11_bw_t", F11, 434, 646, "🛡 Sertifikat e-Warranty Resmi (90 Hari)", size=12, fill="#0f172a", bold=True)
add_text("f11_bw_d1", F11, 434, 672, "Kode Garansi Digital:", size=11, fill="#64748b")
add_text("f11_bw_c", F11, 555, 672, "WAR-SC-2026-8812", size=11, fill="#0d6efd", bold=True)
add_text("f11_bw_d2", F11, 434, 695, "Masa Berlaku: Hingga 25 Jan 2027", size=11, fill="#059669", bold=True)


# --- FRAME 12: 12_Cashier_POS_Handover (x=1600, y=2240, w=1440, h=960) ---
F12 = add_frame("12_Cashier_POS_Handover", 1600, 2240, 1440, 960, fill="#f8fafd")
nav_f12 = build_workshop_sidebar(F12, active_label="Kasir")

# Header
add_text("f12_title", F12, 270, 24, "Kasir POS & Meja Serah Terima Unit", size=22, fill="#0f172a", bold=True)
add_text("f12_sub", F12, 270, 52, "Penerimaan pelunasan (Tunai, EDC, Transfer, QRIS), cetak faktur invoice A4, dan serah terima unit bergaransi.", size=13, fill="#64748b")
add_button("f12_btn_a4", F12, 1080, 24, 150, 38, "🖨 Format Cetak A4", fill="#ffffff", text_color="#0f172a", radius=8)
add_rect("f12_ba4_b", F12, 1080, 24, 150, 38, fill="none", radius=8, stroke="#cbd5e1", stroke_w=1)
add_button("f12_btn_pos", F12, 1245, 24, 165, 38, "Kasir Cepat POS", fill="#0d6efd", text_color="#ffffff", radius=8, bold=True)

# 3 Stat Cards
add_rect("f12_k1", F12, 270, 96, 360, 100, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f12_k1_l", F12, 290, 114, "BELUM LUNAS (SIAP BAYAR)", size=10, fill="#64748b", bold=True)
add_badge(F12, 510, 110, "Menunggu Kasir", fill="#fffbeb", text_color="#d97706", stroke=None, width=105, height=22)
add_text("f12_k1_v", F12, 290, 138, "3 Unit Menunggu Pembayaran", size=14, fill="#0f172a", bold=True)
add_text("f12_k1_s", F12, 290, 168, "📁 Total Tagihan: Rp 2.450.000", size=11, fill="#64748b")

add_rect("f12_k2", F12, 660, 96, 360, 100, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f12_k2_l", F12, 680, 114, "SIAP SERAH TERIMA", size=10, fill="#64748b", bold=True)
add_badge(F12, 920, 110, "Handover", fill="#eff6ff", text_color="#0d6efd", stroke=None, width=80, height=22)
add_text("f12_k2_v", F12, 680, 138, "5 Unit Siap Diambil Pelanggan", size=14, fill="#0f172a", bold=True)
add_text("f12_k2_s", F12, 680, 168, "📦 Dilengkapi e-Warranty 30 Hari", size=11, fill="#64748b")

add_rect("f12_k3", F12, 1050, 96, 360, 100, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f12_k3_l", F12, 1070, 114, "TOTAL TRANSAKSI HARI INI", size=10, fill="#64748b", bold=True)
add_badge(F12, 1315, 110, "Lunas", fill="#ecfdf5", text_color="#059669", stroke=None, width=70, height=22)
add_text("f12_k3_v", F12, 1070, 138, "Rp 6.850.000", size=24, fill="#059669", bold=True)
add_text("f12_k3_s", F12, 1070, 168, "✓ 100% SLA Pembayaran Terpenuhi", size=11, fill="#059669")

# Table Antrean Kasir
add_rect("f12_card", F12, 270, 220, 1140, 700, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f12_ct", F12, 295, 240, "Antrean Kasir & Serah Terima Unit Selesai", size=16, fill="#0f172a", bold=True)
add_text("f12_cs", F12, 295, 264, "Daftar unit yang telah selesai diperbaiki teknisi dan siap ditransaksikan.", size=12, fill="#64748b")
add_badge(F12, 1270, 240, "Live Workshop Sync", fill="#eff6ff", text_color="#0d6efd", stroke=None, width=125, height=24)

add_rect("f12_th_bg", F12, 295, 295, 1090, 36, fill="#f8fafc", radius=6, stroke="#e2e8f0")
add_text("f12_th1", F12, 315, 307, "NO. TIKET", size=11, fill="#475569", bold=True)
add_text("f12_th2", F12, 420, 307, "PELANGGAN", size=11, fill="#475569", bold=True)
add_text("f12_th3", F12, 570, 307, "PERANGKAT", size=11, fill="#475569", bold=True)
add_text("f12_th4", F12, 730, 307, "TEKNISI PJ", size=11, fill="#475569", bold=True)
add_text("f12_th5", F12, 870, 307, "TOTAL TAGIHAN", size=11, fill="#475569", bold=True)
add_text("f12_th6", F12, 1000, 307, "STATUS BAYAR", size=11, fill="#475569", bold=True)
add_text("f12_th7", F12, 1130, 307, "SERAH TERIMA", size=11, fill="#475569", bold=True)
add_text("f12_th8", F12, 1260, 307, "AKSI KASIR", size=11, fill="#475569", bold=True)

cashier_rows = [
    ("#SRV-2026-001", "Muhammad Farhan (0812-9876-5432)", "Laptop ASUS ROG Zephyrus G14", "👤 Andi", "Rp 650.000", "✓ Lunas (QRIS)", "#ecfdf5", "#059669", "Siap Diambil", "#f8fafc", "#475569"),
    ("#SRV-2026-002", "Siti Rahmawati (0856-1122-3344)", "Lenovo ThinkPad X1 Carbon", "👤 Bambang", "Rp 1.450.000", "⏳ Belum Lunas", "#fff1f2", "#e11d48", "Menunggu Bayar", "#fffbeb", "#d97706"),
    ("#SRV-2026-003", "PT Digital Solusi Mandiri (Corp)", "PC Workstation HP Z4 G4", "👤 Andi Wijaya", "Rp 1.850.000", "✓ Lunas (Transfer)", "#ecfdf5", "#059669", "Sudah Diserahkan", "#ecfdf5", "#059669")
]

cy = 350
btn_f12_invoice = None
for ct, co, cd, cp, ctot, cst, cst_bg, cst_col, ch, ch_bg, ch_col in cashier_rows:
    add_text(f"f12_ct_{ct}", F12, 315, cy + 12, ct, size=12, fill="#0d6efd", bold=True)
    add_text(f"f12_co_{ct}", F12, 420, cy + 12, co[:18], size=12, fill="#0f172a", bold=True)
    add_text(f"f12_cd_{ct}", F12, 570, cy + 12, cd[:20], size=12, fill="#0f172a", bold=True)
    add_badge(F12, 730, cy + 6, cp, fill="#f1f5f9", text_color="#475569", stroke=None, width=95, height=24)
    add_text(f"f12_ctot_{ct}", F12, 870, cy + 12, ctot, size=13, fill="#059669" if "Lunas" in cst else "#e11d48", bold=True)
    add_badge(F12, 1000, cy + 6, cst, fill=cst_bg, text_color=cst_col, stroke=None, width=115, height=24)
    add_badge(F12, 1130, cy + 6, ch, fill=ch_bg, text_color=ch_col, stroke=None, width=110, height=24)
    
    if "001" in ct:
        btn_f12_invoice = add_button(f"f12_b1_{ct}", F12, 1260, cy + 6, 110, 30, "📄 Invoice", fill="#ffffff", text_color="#0f172a", radius=6)
        add_rect(f"f12_b1b_{ct}", F12, 1260, cy + 6, 110, 30, fill="none", radius=6, stroke="#cbd5e1", stroke_w=1)
    elif "002" in ct:
        add_button(f"f12_b2_{ct}", F12, 1260, cy + 6, 110, 30, "💵 Bayar Kasir", fill="#059669", text_color="#ffffff", radius=6, bold=True)
    else:
        add_button(f"f12_b3_{ct}", F12, 1260, cy + 6, 110, 30, "Arsip Faktur", fill="#ffffff", text_color="#64748b", radius=6)
        add_rect(f"f12_b3b_{ct}", F12, 1260, cy + 6, 110, 30, fill="none", radius=6, stroke="#cbd5e1", stroke_w=1)
    cy += 70


# --- FRAME 13: 13_Customer_CRM_BI (x=3200, y=2240, w=1440, h=960) ---
F13 = add_frame("13_Customer_CRM_BI", 3200, 2240, 1440, 960, fill="#f8fafd")
nav_f13 = build_workshop_sidebar(F13, active_label="CRM")

# Header
add_text("f13_title", F13, 270, 24, "Customer Relationship Management (CRM) & Tugas BI", size=22, fill="#0f172a", bold=True)
add_text("f13_sub", F13, 270, 52, "Segmentasi pelanggan loyal, retensi repeat-order servis, dan integrasi analitik Business Intelligence.", size=13, fill="#64748b")
add_button("f13_btn_add_crm", F13, 1070, 24, 160, 38, "👤+ Tambah Akun CRM", fill="#0d6efd", text_color="#ffffff", radius=8, bold=True)
add_button("f13_btn_exp_bi", F13, 1245, 24, 165, 38, "📊 Export Dataset BI (.csv)", fill="#ffffff", text_color="#059669", radius=8)
add_rect("f13_beb_b", F13, 1245, 24, 165, 38, fill="none", radius=8, stroke="#059669", stroke_w=1)

# 4 Stat Cards
crm_kpis = [
    ("TOTAL DATABASE PELANGGAN", "42 Orang", "Personal: 34  •  Corporate: 8", 270),
    ("PELANGGAN SETIA (LOYAL)", "16 Member", "↗ +24% Retensi Kuartal Ini", 565),
    ("RATA-RATA CSAT RATING", "4.92 / 5.0", "Dari 68 Ulasan Positif", 860),
    ("LIFETIME VALUE (LTV)", "Rp 1.15M", "Rata-rata pendapatan/pelanggan", 1155)
]
for c_l, c_v, c_s, cx in crm_kpis:
    add_rect(f"f13_k_{c_l}", F13, cx, 96, 255, 110, fill="#ffffff", radius=12, stroke="#e2e8f0")
    add_text(f"f13_kl_{c_l}", F13, cx + 18, 114, c_l, size=10, fill="#64748b", bold=True)
    add_text(f"f13_kv_{c_l}", F13, cx + 18, 138, c_v, size=24, fill="#0f172a", bold=True)
    add_text(f"f13_ks_{c_l}", F13, cx + 18, 172, c_s, size=11, fill="#059669" if ("+" in c_s or "LTV" in c_l) else "#64748b")

# Table Customer Database
add_rect("f13_card", F13, 270, 230, 1140, 690, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f13_ct", F13, 295, 250, "Database Pelanggan & Riwayat Servis Multi-Unit", size=16, fill="#0f172a", bold=True)

add_rect("f13_th_bg", F13, 295, 290, 1090, 36, fill="#f8fafc", radius=6, stroke="#e2e8f0")
add_text("f13_th1", F13, 315, 302, "NAMA PELANGGAN", size=11, fill="#475569", bold=True)
add_text("f13_th2", F13, 530, 302, "TIPE AKUN", size=11, fill="#475569", bold=True)
add_text("f13_th3", F13, 670, 302, "KONTAK / WHATSAPP", size=11, fill="#475569", bold=True)
add_text("f13_th4", F13, 850, 302, "TOTAL SERVIS", size=11, fill="#475569", bold=True)
add_text("f13_th5", F13, 1000, 302, "TOTAL PEMBAYARAN", size=11, fill="#475569", bold=True)
add_text("f13_th6", F13, 1170, 302, "CSAT SCORE", size=11, fill="#475569", bold=True)
add_text("f13_th7", F13, 1300, 302, "AKSI BI", size=11, fill="#475569", bold=True)

crm_rows = [
    ("Muhammad Farhan", "Terdaftar: Jan 2026", "Personal VIP", "#eff6ff", "#0d6efd", "0812-9876-5432", "3 Servis Selesai", "Rp 1.850.000", "★ 5.0"),
    ("PT Solusi Teknologi Bersama", "PIC: Ibu Cindy", "Corporate Enterprise", "#0f172a", "#ffffff", "021-5544-3322", "12 Unit PC & Laptop", "Rp 14.200.000", "★ 4.9"),
    ("Hendra Wijaya", "Terdaftar: Okt 2026", "Personal VIP", "#eff6ff", "#0d6efd", "0812-3456-7890", "2 Servis Selesai", "Rp 1.150.000", "★ 5.0"),
    ("Clarissa Putri", "Terdaftar: Nov 2026", "Personal Reguler", "#f1f5f9", "#475569", "0813-1122-3344", "1 Servis Selesai", "Rp 850.000", "★ 4.9")
]
cy = 345
btn_f13_orders = None
for crn, crd, crt, cbg, ccol, crw, crs, crp, crr in crm_rows:
    add_text(f"f13_crn_{crn}", F13, 315, cy + 6, crn, size=13, fill="#0f172a", bold=True)
    add_text(f"f13_crd_{crn}", F13, 315, cy + 24, crd, size=11, fill="#64748b")
    add_badge(F13, 530, cy + 10, crt, fill=cbg, text_color=ccol, stroke=None, width=130, height=24)
    add_text(f"f13_crw_{crn}", F13, 670, cy + 14, crw, size=12, fill="#334155")
    add_badge(F13, 850, cy + 10, crs, fill="#f8fafc", text_color="#475569", stroke="#cbd5e1", width=130, height=24)
    add_text(f"f13_crp_{crn}", F13, 1000, cy + 14, crp, size=13, fill="#059669", bold=True)
    add_text(f"f13_crr_{crn}", F13, 1170, cy + 14, crr, size=12, fill="#d97706", bold=True)
    
    b = add_button(f"f13_b_{crn}", F13, 1300, cy + 10, 85, 28, "Lihat Tiket", fill="#ffffff", text_color="#0d6efd", radius=6)
    add_rect(f"f13_bb_{crn}", F13, 1300, cy + 10, 85, 28, fill="none", radius=6, stroke="#0d6efd", stroke_w=1)
    if "Farhan" in crn:
        btn_f13_orders = b
    cy += 60


# --- CONNECT PROTOTYPE INTERACTIONS ---
print("Connecting Master Prototype Interactions...")

# Flow 1: Customer
add_interaction(btn_f1_book, F2, "slideIn", 300)
add_interaction(btn_f1_hero_book, F2, "slideIn", 300)
add_interaction(btn_f1_track_top, F3, "smartAnimate", 250)
add_interaction(btn_f1_hero_track, F3, "smartAnimate", 250)
add_interaction(btn_f1_login, F6, "dissolve", 200)

add_interaction(btn_f2_submit, F3, "smartAnimate", 350)
add_interaction(btn_f2_back, F1, "slideIn", 250)

add_interaction(btn_f3_approval, F4, "smartAnimate", 300)

add_interaction(btn_f4_pay_qris, F5, "smartAnimate", 350)
add_interaction(btn_f4_invoice, F11, "dissolve", 200)

add_interaction(btn_f5_invoice, F11, "dissolve", 200)
add_interaction(btn_f5_new_booking, F2, "slideIn", 300)

# Flow 2: Workshop Staff
add_interaction(btn_f6_admin, F7, "slideIn", 300)
add_interaction(btn_f6_tech, F8, "slideIn", 300)
add_interaction(btn_f6_submit, F7, "slideIn", 300)
add_interaction(btn_f6_home, F3, "slideIn", 250)

add_interaction(btn_f7_orders_top, F8, "smartAnimate", 250)
add_interaction(btn_f7_workbench, F9, "smartAnimate", 250)
add_interaction(btn_f7_invoice, F11, "dissolve", 200)
add_interaction(btn_f7_crm, F13, "smartAnimate", 250)
add_interaction(nav_f7["Antrean Servis Unit"], F8, "smartAnimate", 250)
add_interaction(nav_f7["Meja Kerja Diagnosa"], F9, "smartAnimate", 250)
add_interaction(nav_f7["Cek Stok Suku Cadang"], F10, "smartAnimate", 250)
add_interaction(nav_f7["Logout"], F6, "dissolve", 200)

add_interaction(btn_f8_open_wb, F9, "slideIn", 300)
add_interaction(nav_f8["Dashboard Teknisi"], F7, "smartAnimate", 250)
add_interaction(nav_f8["Meja Kerja Diagnosa"], F9, "smartAnimate", 250)
add_interaction(nav_f8["Cek Stok Suku Cadang"], F10, "smartAnimate", 250)

add_interaction(btn_f9_back_orders, F8, "slideIn", 250)
add_interaction(nav_f9["Dashboard Teknisi"], F7, "smartAnimate", 250)
add_interaction(nav_f9["Antrean Servis Unit"], F8, "smartAnimate", 250)

add_interaction(nav_f10["Dashboard Teknisi"], F7, "smartAnimate", 250)
add_interaction(nav_f10["Antrean Servis Unit"], F8, "smartAnimate", 250)

# Flow 3: Billing, POS & CRM
add_interaction(btn_f11_dash, F7, "dissolve", 200)
add_interaction(btn_f12_invoice, F11, "dissolve", 200)
add_interaction(btn_f13_orders, F8, "slideIn", 250)

# Flow Starting Points
add_flow(F1, "Alur 1: Konsumen & Reservasi")
add_flow(F6, "Alur 2: Workshop Teknisi")
add_flow(F7, "Alur 3: Kasir, Faktur & BI")

print(f"Total commands built: {len(commands)}")

# Write JSON
script_file = "build_masterpiece.json"
with open(script_file, "w", encoding="utf-8") as f:
    json.dump(commands, f, indent=2)

print("Compiling Masterpiece with figcraft-cli...")
res = subprocess.run([
    FIGCRAFT_CLI,
    "run", script_file, "--out", OUT_FIGCRAFT
], capture_output=True, text=True)

print("Return code:", res.returncode)
if res.returncode != 0:
    print("STDERR error:", res.stderr)
else:
    print("STDERR:", res.stderr)
    shutil.copy2(OUT_FIGCRAFT, PUBLIC_FIGCRAFT)
    print("SUCCESS: 100% Production-Exact Masterpiece Prototype synced!")
