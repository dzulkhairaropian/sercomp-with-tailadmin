# -*- coding: utf-8 -*-
"""
Master FigCraft Generator for SerComp - Clean, Proportional & Production-Exact
Constructs all 13 production views with pixel-perfect visual hierarchy:
- Clear container cards with 1px keylines (#e2e8f0) and soft fills
- Consistent typography hierarchy with Inter font (no overlapping texts)
- Proportional table column widths and neat row cards
- Clean badges, status chips, inputs, and primary action buttons
- Intact prototype interaction wires and 3 flow starting points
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

def add_rect(name, parent_id, x, y, width, height, fill="#ffffff", radius=12, stroke="#e2e8f0", stroke_w=1):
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

def add_button(name, parent_id, x, y, width, height, text, fill="#2563eb", text_color="#ffffff", radius=8, bold=True):
    # Container box
    btn_id = add_rect(name, parent_id, x, y, width, height, fill=fill, radius=radius, stroke=None)
    # Centered-ish text label
    text_y = y + (height // 2) - 8
    text_x = x + 16
    add_text(f"{name}_label", parent_id, text_x, text_y, text, size=14, fill=text_color, bold=bold)
    return btn_id

def add_badge(parent_id, x, y, text, fill="#eff6ff", text_color="#2563eb", stroke="#bfdbfe", width=120, height=26):
    add_rect("badge_bg", parent_id, x, y, width, height, fill=fill, radius=13, stroke=stroke, stroke_w=1)
    add_text("badge_txt", parent_id, x + 10, y + 5, text, size=11, fill=text_color, bold=True)

def add_input(name, parent_id, x, y, width, height, placeholder, label=None):
    if label:
        add_text(f"{name}_lbl", parent_id, x, y - 22, label, size=13, fill="#334155", bold=True)
    box_id = add_rect(f"{name}_box", parent_id, x, y, width, height, fill="#ffffff", radius=8, stroke="#cbd5e1", stroke_w=1)
    add_text(f"{name}_ph", parent_id, x + 14, y + (height // 2) - 8, placeholder, size=14, fill="#64748b")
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

def add_sidebar(parent_id, active_item="Dashboard"):
    # Clean sidebar width 250px
    add_rect("sidebar_bg", parent_id, 0, 0, 250, 960, fill="#ffffff", radius=0, stroke="#e2e8f0")
    # Brand
    add_rect("brand_box", parent_id, 24, 24, 38, 38, fill="#0f172a", radius=8, stroke=None)
    add_text("brand_sc", parent_id, 32, 33, "SC", size=16, fill="#38bdf8", bold=True)
    add_text("brand_ser", parent_id, 70, 26, "Ser", size=20, fill="#0f172a", bold=True)
    add_text("brand_comp", parent_id, 102, 26, "Comp", size=20, fill="#2563eb", bold=True)
    add_text("brand_tag", parent_id, 70, 48, "Workshop & Reparasi 2026", size=11, fill="#64748b")
    
    # Nav items
    items = [
        ("Dashboard KPI", 100),
        ("Antrian Servis", 146),
        ("Meja Kerja Teknisi", 192),
        ("Stok Sparepart", 238),
        ("Kasir & Serah Terima", 284),
        ("CRM & Bisnis Intelijen", 330)
    ]
    
    nav_buttons = {}
    for label, iy in items:
        is_active = (label.split()[0] in active_item)
        if is_active:
            btn = add_rect(f"nav_{label}", parent_id, 16, iy, 218, 38, fill="#eff6ff", radius=8, stroke="#bfdbfe")
            add_text(f"nav_txt_{label}", parent_id, 32, iy + 10, label, size=13, fill="#2563eb", bold=True)
        else:
            btn = add_rect(f"nav_{label}", parent_id, 16, iy, 218, 38, fill="#ffffff", radius=8, stroke=None)
            add_text(f"nav_txt_{label}", parent_id, 32, iy + 10, label, size=13, fill="#475569", bold=False)
        nav_buttons[label] = btn
        
    # User info at bottom
    add_rect("user_box", parent_id, 16, 840, 218, 54, fill="#f8fafc", radius=8, stroke="#e2e8f0")
    add_rect("user_avatar", parent_id, 26, 850, 34, 34, fill="#2563eb", radius=17, stroke=None)
    add_text("user_initial", parent_id, 38, 858, "B", size=14, fill="#ffffff", bold=True)
    add_text("user_name", parent_id, 68, 850, "Budi Santoso", size=13, fill="#0f172a", bold=True)
    add_text("user_role", parent_id, 68, 868, "Teknisi Senior #01", size=11, fill="#64748b")
    
    btn_logout = add_rect("btn_logout", parent_id, 16, 904, 218, 36, fill="#fff1f2", radius=8, stroke="#fecdd3")
    add_text("logout_txt", parent_id, 80, 913, "Keluar Sistem", size=12, fill="#e11d48", bold=True)
    nav_buttons["Logout"] = btn_logout

    return nav_buttons

print("Starting Clean Proportional FigCraft Generation...")

# --- FRAME 1: 01_Landing_Page (x=0, y=0, w=1440, h=960) ---
F1 = add_frame("01_Landing_Page", 0, 0, 1440, 960, fill="#f8fafd")

# Navbar
add_rect("navbar", F1, 0, 0, 1440, 72, fill="#ffffff", radius=0, stroke="#e2e8f0")
add_rect("nav_logo_bg", F1, 80, 18, 36, 36, fill="#0f172a", radius=8, stroke=None)
add_text("nav_logo_sc", F1, 88, 26, "SC", size=15, fill="#38bdf8", bold=True)
add_text("nav_brand_ser", F1, 124, 23, "Ser", size=20, fill="#0f172a", bold=True)
add_text("nav_brand_comp", F1, 156, 23, "Comp", size=20, fill="#2563eb", bold=True)

nav_links = [("Layanan Reparasi", 260), ("Cek Estimasi Biaya", 400), ("Lacak Status Resi", 560), ("Testimoni", 720)]
for txt, lx in nav_links:
    add_text(f"nav_{txt}", F1, lx, 26, txt, size=14, fill="#475569")

btn_f1_login = add_button("btn_nav_login", F1, 1070, 16, 130, 40, "Login Teknisi", fill="#ffffff", text_color="#2563eb", radius=8, bold=True)
add_rect("btn_nav_login_border", F1, 1070, 16, 130, 40, fill="none", radius=8, stroke="#2563eb", stroke_w=1)
btn_f1_book = add_button("btn_nav_book", F1, 1215, 16, 145, 40, "Booking Servis", fill="#2563eb", text_color="#ffffff", radius=8, bold=True)

# Hero Section
add_badge(F1, 80, 110, "⭐ Workshop Reparasi Digital 2026", fill="#eff6ff", text_color="#2563eb", stroke="#bfdbfe", width=230, height=28)
add_text("hero_title", F1, 80, 150, "Solusi Servis Komputer Cepat, Transparan & Bergaransi", size=32, fill="#0f172a", bold=True)
add_text("hero_sub", F1, 80, 195, "Lacak setiap tahapan diagnosa dan pergantian suku cadang secara real-time via WhatsApp & Web.", size=15, fill="#475569")
add_text("hero_sub2", F1, 80, 220, "Estimasi biaya terkunci di muka tanpa biaya tersembunyi dengan jaminan garansi 90 hari penuh.", size=15, fill="#475569")

btn_f1_hero_book = add_button("btn_hero_book", F1, 80, 260, 220, 48, "Booking Servis Sekarang →", fill="#2563eb", text_color="#ffffff", radius=10, bold=True)
add_button("btn_hero_wa", F1, 315, 260, 200, 48, "Konsultasi WhatsApp", fill="#ffffff", text_color="#0f172a", radius=10, bold=True)
add_rect("btn_hero_wa_border", F1, 315, 260, 200, 48, fill="none", radius=10, stroke="#cbd5e1", stroke_w=1)

# Quick Tracking Floating Card
add_rect("track_card", F1, 80, 335, 1280, 96, fill="#ffffff", radius=16, stroke="#cbd5e1", stroke_w=1)
add_text("track_title", F1, 110, 355, "Lacak Status Reparasi Unit Anda", size=14, fill="#0f172a", bold=True)
add_text("track_desc", F1, 110, 378, "Pantau live progress unit Anda langsung dari teknisi bengkel", size=13, fill="#64748b")
add_input("input_resi", F1, 550, 355, 480, 48, "Masukkan Nomor Resi (misal: SC-2024-001) / No. WA")
btn_f1_track = add_button("btn_track_submit", F1, 1045, 355, 185, 48, "Lacak Status Unit →", fill="#0f172a", text_color="#ffffff", radius=8, bold=True)

# 3 Trust Cards
trust_items = [
    ("Biaya Terkunci di Muka", "Persetujuan biaya di awal sebelum pengerjaan dimulai.", 80),
    ("Garansi 90 Hari Penuh", "Jaminan penggantian suku cadang dan proteksi unit.", 520),
    ("Privasi Data 100% Aman", "Integritas data penyimpanan tidak disentuh teknisi.", 960)
]
for t_title, t_desc, tx in trust_items:
    add_rect(f"trust_{t_title}", F1, tx, 455, 400, 90, fill="#ffffff", radius=12, stroke="#e2e8f0")
    add_rect(f"dot_{t_title}", F1, tx + 20, 475, 12, 12, fill="#2563eb", radius=6, stroke=None)
    add_text(f"ttxt_{t_title}", F1, tx + 42, 470, t_title, size=15, fill="#0f172a", bold=True)
    add_text(f"tdesc_{t_title}", F1, tx + 42, 498, t_desc, size=13, fill="#64748b")

# 4 Service Cards
service_items = [
    ("Hardware & IC Motherboard", "Perbaikan mati total, reballing chip, & konslet", 80),
    ("Upgrade SSD & Memory RAM", "Tingkatkan performa laptop hingga 10x lebih cepat", 400),
    ("Deep Cleaning & Thermal Paste", "Atasi overheat, kipas bising, & penggantian pasta", 720),
    ("Install Ulang OS & Recovery", "Windows 11 orisinil, driver lengkap & restore data", 1040)
]
for s_title, s_desc, sx in service_items:
    add_rect(f"srv_{s_title}", F1, sx, 570, 300, 160, fill="#ffffff", radius=12, stroke="#e2e8f0")
    add_badge(F1, sx + 20, 590, "Servis Unggulan", fill="#ecfdf5", text_color="#059669", stroke="#a7f3d0", width=110, height=24)
    add_text(f"stxt_{s_title}", F1, sx + 20, 625, s_title, size=15, fill="#0f172a", bold=True)
    add_text(f"sdesc_{s_title}", F1, sx + 20, 655, s_desc, size=13, fill="#64748b")
    add_text(f"slink_{s_title}", F1, sx + 20, 700, "Lihat Estimasi Biaya →", size=13, fill="#2563eb", bold=True)

# Process Steps Banner
add_rect("step_banner", F1, 80, 755, 1280, 160, fill="#0f172a", radius=16, stroke=None)
add_text("sb_title", F1, 110, 775, "Alur Transparan Pengerjaan di SerComp", size=18, fill="#ffffff", bold=True)
steps = [
    ("1. Reservasi", "Input keluhan via web", 110),
    ("2. Cek Fisik", "Triage & diagnosa 1 jam", 410),
    ("3. Approval", "Persetujuan biaya di muka", 710),
    ("4. Selesai", "QC 24h & Garansi 90 hari", 1010)
]
for st_title, st_desc, stx in steps:
    add_rect(f"scircle_{st_title}", F1, stx, 815, 36, 36, fill="#2563eb", radius=18, stroke=None)
    add_text(f"snum_{st_title}", F1, stx + 13, 824, st_title[:1], size=14, fill="#ffffff", bold=True)
    add_text(f"stitle_{st_title}", F1, stx + 48, 815, st_title[3:], size=14, fill="#ffffff", bold=True)
    add_text(f"sdesc_{st_title}", F1, stx + 48, 836, st_desc, size=12, fill="#94a3b8")


# --- FRAME 2: 02_Booking_Form (x=1600, y=0, w=1440, h=960) ---
F2 = add_frame("02_Booking_Form", 1600, 0, 1440, 960, fill="#f8fafd")

# Header
add_rect("f2_header", F2, 0, 0, 1440, 72, fill="#ffffff", radius=0, stroke="#e2e8f0")
add_text("f2_h_title", F2, 80, 23, "Formulir Booking Servis Baru - SerComp", size=18, fill="#0f172a", bold=True)
btn_f2_back = add_button("f2_btn_back", F2, 1220, 16, 140, 40, "← Kembali", fill="#ffffff", text_color="#0f172a", radius=8)
add_rect("f2_btn_back_b", F2, 1220, 16, 140, 40, fill="none", radius=8, stroke="#cbd5e1", stroke_w=1)

# Stepper Wizard
add_rect("f2_step_box", F2, 80, 96, 1280, 60, fill="#ffffff", radius=12, stroke="#e2e8f0")
w_steps = [("1. Kontak Pelanggan", 120, True), ("2. Detail Perangkat", 440, False), ("3. Keluhan & Kerusakan", 760, False), ("4. Konfirmasi", 1080, False)]
for w_name, wx, is_active in w_steps:
    fill_col = "#2563eb" if is_active else "#f1f5f9"
    txt_col = "#ffffff" if is_active else "#64748b"
    add_rect(f"f2_w_circle_{w_name}", F2, wx, 112, 28, 28, fill=fill_col, radius=14, stroke=None)
    add_text(f"f2_w_num_{w_name}", F2, wx + 10, 118, w_name[:1], size=12, fill=txt_col, bold=True)
    add_text(f"f2_w_txt_{w_name}", F2, wx + 38, 116, w_name[3:], size=14, fill="#0f172a" if is_active else "#64748b", bold=is_active)

# Form Left Card
add_rect("f2_form_card", F2, 80, 180, 800, 740, fill="#ffffff", radius=16, stroke="#e2e8f0")
add_text("f2_fc_title", F2, 112, 208, "Data Pelanggan & Spesifikasi Unit", size=18, fill="#0f172a", bold=True)
add_text("f2_fc_sub", F2, 112, 234, "Lengkapi data di bawah ini untuk pembuatan tiket resi otomatis", size=13, fill="#64748b")

add_input("f2_name", F2, 112, 290, 360, 44, "Hendra Wijaya", label="Nama Lengkap Pelanggan")
add_input("f2_phone", F2, 512, 290, 336, 44, "081234567890", label="Nomor WhatsApp Aktif")
add_input("f2_brand", F2, 112, 380, 360, 44, "Asus ROG Strix G15 (G513)", label="Merek & Tipe Laptop")
add_input("f2_sn", F2, 512, 380, 336, 44, "SN-AS778920194", label="Nomor Seri / Serial Number")

add_text("f2_lbl_cat", F2, 112, 450, "Kategori Kerusakan Utama", size=13, fill="#334155", bold=True)
cats = [("Mati Total / Konslet", 112), ("Layar / Display Blank", 360), ("Overheat / Kipas Rusak", 600)]
for c_txt, cx in cats:
    add_rect(f"f2_c_box_{c_txt}", F2, cx, 474, 230, 40, fill="#eff6ff" if "Mati" in c_txt else "#ffffff", radius=8, stroke="#2563eb" if "Mati" in c_txt else "#cbd5e1")
    add_text(f"f2_c_txt_{c_txt}", F2, cx + 16, 485, c_txt, size=13, fill="#2563eb" if "Mati" in c_txt else "#334155", bold=("Mati" in c_txt))

add_text("f2_lbl_desc", F2, 112, 540, "Deskripsi Rinci Gejala Kerusakan", size=13, fill="#334155", bold=True)
add_rect("f2_desc_box", F2, 112, 564, 736, 90, fill="#ffffff", radius=8, stroke="#cbd5e1")
add_text("f2_desc_txt", F2, 126, 578, "Laptop mendadak mati saat render video. Bau sangit dari ventilasi samping. Tidak bisa di-charge.", size=13, fill="#0f172a")

add_text("f2_lbl_method", F2, 112, 676, "Metode Penyerahan Unit", size=13, fill="#334155", bold=True)
add_rect("f2_m1", F2, 112, 700, 350, 44, fill="#eff6ff", radius=8, stroke="#2563eb")
add_text("f2_m1_t", F2, 130, 712, "Antar Sendiri ke Workshop (Drop-off)", size=13, fill="#2563eb", bold=True)
add_rect("f2_m2", F2, 498, 700, 350, 44, fill="#ffffff", radius=8, stroke="#cbd5e1")
add_text("f2_m2_t", F2, 516, 712, "Jemput via Kurir SerComp (Jabodetabek)", size=13, fill="#334155")

btn_f2_submit = add_button("f2_btn_submit", F2, 112, 780, 736, 50, "Kirim Tiket & Dapatkan Nomor Resi Live →", fill="#2563eb", text_color="#ffffff", radius=10, bold=True)

# Form Right Info Card
add_rect("f2_info_card", F2, 910, 180, 450, 520, fill="#ffffff", radius=16, stroke="#e2e8f0")
add_text("f2_ic_title", F2, 940, 208, "Ketentuan & Standar Workshop", size=16, fill="#0f172a", bold=True)

f2_infos = [
    ("Estimasi Diagnosa Cepat", "Diagnosa awal dan pembongkaran casing selesai dalam 1 - 2 jam kerja."),
    ("Biaya Terkunci Transparan", "Tidak ada pergantian suku cadang tanpa persetujuan Anda."),
    ("Bebas Biaya Jika Batal", "Jika tidak menyetujui estimasi biaya, unit dapat diambil tanpa biaya pengerjaan."),
    ("Alamat Workshop Utama", "SerComp Workshop Tech Hub, Jl. Boulevard Timur No. 45, Jakarta Selatan.")
]
iy = 250
for ititle, idesc in f2_infos:
    add_rect(f"f2_idot_{ititle}", F2, 940, iy + 4, 10, 10, fill="#2563eb", radius=5, stroke=None)
    add_text(f"f2_ititle_{ititle}", F2, 960, iy, ititle, size=14, fill="#0f172a", bold=True)
    add_text(f"f2_idesc_{ititle}", F2, 960, iy + 22, idesc, size=12, fill="#64748b")
    iy += 68

add_rect("f2_wa_box", F2, 940, 560, 390, 100, fill="#eff6ff", radius=12, stroke="#bfdbfe")
add_text("f2_wa_t", F2, 960, 578, "Butuh Bantuan Cepat?", size=14, fill="#1e40af", bold=True)
add_text("f2_wa_d", F2, 960, 602, "Hubungi tim teknisi kami via Hotline WhatsApp: 0812-9988-7766", size=12, fill="#3b82f6")


# --- FRAME 3: 03_Tracking_Portal_Triage (x=3200, y=0, w=1440, h=960) ---
F3 = add_frame("03_Tracking_Portal_Triage", 3200, 0, 1440, 960, fill="#f8fafd")

# Header Resi
add_rect("f3_header", F3, 0, 0, 1440, 72, fill="#ffffff", radius=0, stroke="#e2e8f0")
add_text("f3_ht", F3, 80, 23, "Pelacakan Tiket Servis: #SC-2024-001", size=18, fill="#0f172a", bold=True)
add_badge(F3, 440, 23, "Tahap 1: Triage Aktif", fill="#eff6ff", text_color="#2563eb", stroke="#bfdbfe", width=150, height=26)

# Stepper 6 Steps
add_rect("f3_step_box", F3, 80, 96, 1280, 72, fill="#ffffff", radius=12, stroke="#e2e8f0")
s6 = [
    ("1. Masuk", True, True),
    ("2. Triage & Cek Fisik", True, False),
    ("3. Estimasi Biaya", False, False),
    ("4. Pengerjaan", False, False),
    ("5. Quality Control", False, False),
    ("6. Serah Terima", False, False)
]
sx = 100
for sname, is_done, is_active in s6:
    scol = "#059669" if is_done else ("#2563eb" if is_active else "#94a3b8")
    sbg = "#ecfdf5" if is_done else ("#eff6ff" if is_active else "#f1f5f9")
    add_rect(f"f3_s_c_{sname}", F3, sx, 116, 28, 28, fill=sbg, radius=14, stroke=scol)
    add_text(f"f3_s_n_{sname}", F3, sx + 9, 122, sname[:1], size=12, fill=scol, bold=True)
    add_text(f"f3_s_t_{sname}", F3, sx + 36, 122, sname[3:], size=13, fill="#0f172a" if (is_done or is_active) else "#94a3b8", bold=(is_done or is_active))
    sx += 200

# Main Status Card (Blue highlight)
add_rect("f3_status_card", F3, 80, 190, 1280, 220, fill="#eff6ff", radius=16, stroke="#bfdbfe")
add_badge(F3, 112, 218, "Sedang Dikerjakan Teknisi", fill="#2563eb", text_color="#ffffff", stroke=None, width=170, height=28)
add_text("f3_sc_title", F3, 112, 260, "Teknisi Sedang Melakukan Diagnosa & Uji Multimeter", size=22, fill="#1e3a8a", bold=True)
add_text("f3_sc_sub", F3, 112, 295, "Unit Asus ROG Strix G15 (Hendra Wijaya) telah dibongkar casing bawah. Ditemukan indikasi short pada IC Power.", size=14, fill="#1e40af")
add_text("f3_sc_sub2", F3, 112, 320, "Estimasi waktu diagnosa dan rincian komponen: ~35 Menit lagi.", size=14, fill="#1e40af")

btn_f3_approval = add_button("f3_btn_appr", F3, 112, 350, 320, 44, "Tinjau Estimasi Biaya & Persetujuan →", fill="#2563eb", text_color="#ffffff", radius=8, bold=True)

# 2 Column Info Cards
add_rect("f3_info_unit", F3, 80, 435, 620, 480, fill="#ffffff", radius=16, stroke="#e2e8f0")
add_text("f3_iu_t", F3, 112, 460, "Rincian Unit & Pemilik", size=16, fill="#0f172a", bold=True)
u_rows = [
    ("Nomor Tiket", "#SC-2024-001"),
    ("Nama Pelanggan", "Hendra Wijaya"),
    ("WhatsApp", "0812-3456-7890"),
    ("Perangkat", "Asus ROG Strix G15 (G513)"),
    ("Serial Number", "SN-AS778920194"),
    ("Keluhan Masuk", "Mati mendadak saat render, bau sangit, tidak bisa di-charge"),
    ("Metode", "Drop-off Langsung di Workshop")
]
ry = 500
for rlbl, rval in u_rows:
    add_text(f"f3_lbl_{rlbl}", F3, 112, ry, rlbl, size=13, fill="#64748b")
    add_text(f"f3_val_{rlbl}", F3, 300, ry, rval, size=13, fill="#0f172a", bold=True)
    ry += 42

add_rect("f3_info_triage", F3, 740, 435, 620, 480, fill="#ffffff", radius=16, stroke="#e2e8f0")
add_text("f3_it_t", F3, 772, 460, "Catatan Temuan Fisik (Dual-Evidence)", size=16, fill="#0f172a", bold=True)

# Evidence Photo placeholders
add_rect("f3_photo1", F3, 772, 500, 260, 160, fill="#f1f5f9", radius=8, stroke="#cbd5e1")
add_text("f3_p1_t", F3, 810, 570, "📷 Foto Segel & Casing Awal", size=12, fill="#64748b")
add_rect("f3_photo2", F3, 1052, 500, 260, 160, fill="#f1f5f9", radius=8, stroke="#cbd5e1")
add_text("f3_p2_t", F3, 1090, 570, "📷 Foto Jalur Motherboard IC", size=12, fill="#64748b")

add_text("f3_log_t", F3, 772, 680, "Log Teknisi (Budi Santoso - PIC):", size=13, fill="#0f172a", bold=True)
add_text("f3_log_1", F3, 772, 706, "• 10:15 WIB - Unit diterima di meja triage, casing diperiksa utuh.", size=12, fill="#475569")
add_text("f3_log_2", F3, 772, 730, "• 10:35 WIB - Pengukuran voltase adaptor normal 20V, resistansi jalur 19V short.", size=12, fill="#475569")
add_text("f3_log_3", F3, 772, 754, "• 10:50 WIB - Motherboard diangkat, pasta pendingin kering dan IC power gosong.", size=12, fill="#475569")
add_text("f3_log_4", F3, 772, 778, "• 11:00 WIB - Menyiapkan lembar estimasi biaya suku cadang pengganti.", size=12, fill="#475569")


# --- FRAME 4: 04_Tracking_Portal_Approval (x=4800, y=0, w=1440, h=960) ---
F4 = add_frame("04_Tracking_Portal_Approval", 4800, 0, 1440, 960, fill="#f8fafd")

add_rect("f4_header", F4, 0, 0, 1440, 72, fill="#ffffff", radius=0, stroke="#e2e8f0")
add_text("f4_ht", F4, 80, 23, "Persetujuan Estimasi Biaya & Suku Cadang - #SC-2024-001", size=18, fill="#0f172a", bold=True)
add_badge(F4, 720, 23, "Tahap 3: Menunggu Keputusan", fill="#fffbeb", text_color="#d97706", stroke="#fde68a", width=190, height=26)

# Main Approval Box
add_rect("f4_main_box", F4, 80, 100, 1280, 820, fill="#ffffff", radius=16, stroke="#e2e8f0")
add_text("f4_mb_title", F4, 120, 130, "Ringkasan Diagnosa & Rincian Biaya Servis", size=20, fill="#0f172a", bold=True)
add_text("f4_mb_sub", F4, 120, 158, "Mohon konfirmasi persetujuan pengerjaan. Tidak ada biaya yang dikenakan sebelum Anda menyetujui.", size=14, fill="#64748b")

# Table of costs
add_rect("f4_tbl_header", F4, 120, 200, 1200, 44, fill="#f8fafc", radius=8, stroke="#e2e8f0")
add_text("f4_th_no", F4, 140, 214, "No", size=13, fill="#475569", bold=True)
add_text("f4_th_desc", F4, 200, 214, "Deskripsi Tindakan & Suku Cadang", size=13, fill="#475569", bold=True)
add_text("f4_th_qty", F4, 750, 214, "Qty", size=13, fill="#475569", bold=True)
add_text("f4_th_price", F4, 880, 214, "Harga Satuan", size=13, fill="#475569", bold=True)
add_text("f4_th_total", F4, 1120, 214, "Subtotal", size=13, fill="#475569", bold=True)

cost_rows = [
    ("1", "Jasa Perbaikan Jalur Power Motherboard & Reballing IC", "1 Jasa", "Rp 350.000", "Rp 350.000"),
    ("2", "Penggantian Thermal Paste High-Performance Noctua NT-H1", "1 Unit", "Rp 75.000", "Rp 75.000"),
    ("3", "Deep Cleaning Kipas & Heatsink Laptop (Free Promo)", "1 Paket", "Rp 0", "GRATIS")
]
cy = 255
for no, desc, qty, prc, tot in cost_rows:
    add_rect(f"f4_row_{no}", F4, 120, cy, 1200, 48, fill="#ffffff", radius=4, stroke="#f1f5f9")
    add_text(f"f4_c_no_{no}", F4, 140, cy + 14, no, size=13, fill="#0f172a")
    add_text(f"f4_c_desc_{no}", F4, 200, cy + 14, desc, size=13, fill="#0f172a", bold=True)
    add_text(f"f4_c_qty_{no}", F4, 750, cy + 14, qty, size=13, fill="#64748b")
    add_text(f"f4_c_prc_{no}", F4, 880, cy + 14, prc, size=13, fill="#64748b")
    add_text(f"f4_c_tot_{no}", F4, 1120, cy + 14, tot, size=13, fill="#0f172a", bold=True)
    cy += 54

# Total Card
add_rect("f4_tot_box", F4, 820, 420, 500, 110, fill="#eff6ff", radius=12, stroke="#bfdbfe")
add_text("f4_tot_lbl", F4, 850, 440, "Total Estimasi Biaya Servis:", size=14, fill="#1e40af")
add_text("f4_tot_val", F4, 850, 468, "Rp 425.000", size=28, fill="#1e3a8a", bold=True)
add_text("f4_tot_gar", F4, 1070, 478, "(Termasuk Garansi 90 Hari)", size=12, fill="#3b82f6")

# Decision Action Buttons
btn_f4_pay_qris = add_button("f4_btn_agree", F4, 120, 560, 400, 54, "Setujui Estimasi & Lanjutkan Servis ✓", fill="#059669", text_color="#ffffff", radius=10, bold=True)
add_button("f4_btn_wa", F4, 540, 560, 360, 54, "Konsultasi Negosiasi via WA", fill="#ffffff", text_color="#0f172a", radius=10, bold=True)
add_rect("f4_btn_wa_b", F4, 540, 560, 360, 54, fill="none", radius=10, stroke="#cbd5e1", stroke_w=1)
add_button("f4_btn_reject", F4, 920, 560, 400, 54, "Tolak & Ambil Unit (Bebas Biaya)", fill="#fff1f2", text_color="#e11d48", radius=10, bold=True)
add_rect("f4_btn_rej_b", F4, 920, 560, 400, 54, fill="none", radius=10, stroke="#fecdd3", stroke_w=1)

# QRIS Down Payment Section
add_rect("f4_qris_box", F4, 120, 650, 1200, 220, fill="#f8fafc", radius=12, stroke="#e2e8f0")
add_rect("f4_qris_qr", F4, 150, 675, 170, 170, fill="#ffffff", radius=8, stroke="#cbd5e1")
add_text("f4_qr_icon", F4, 195, 750, "📱 QRIS DINAMIS", size=11, fill="#64748b", bold=True)

add_text("f4_qr_title", F4, 350, 680, "Bayar Uang Muka (DP) Minimal Rp 100.000 via QRIS", size=16, fill="#0f172a", bold=True)
add_text("f4_qr_desc", F4, 350, 710, "Pindai menggunakan BCA, Mandiri Livin, GoPay, OVO, atau ShopeePay untuk proses instan.", size=13, fill="#64748b")
add_text("f4_qr_stat", F4, 350, 738, "Status Pembayaran: Menunggu Scan QRIS...", size=13, fill="#d97706", bold=True)
btn_f4_invoice = add_button("f4_btn_preview_inv", F4, 350, 780, 240, 44, "Pratinjau Faktur Estimasi", fill="#ffffff", text_color="#2563eb", radius=8)
add_rect("f4_b_inv_b", F4, 350, 780, 240, 44, fill="none", radius=8, stroke="#2563eb", stroke_w=1)


# --- FRAME 5: 05_Tracking_Portal_Handover (x=6400, y=0, w=1440, h=960) ---
F5 = add_frame("05_Tracking_Portal_Handover", 6400, 0, 1440, 960, fill="#f8fafd")

add_rect("f5_header", F5, 0, 0, 1440, 72, fill="#ffffff", radius=0, stroke="#e2e8f0")
add_text("f5_ht", F5, 80, 23, "Unit Siap Diambil - Servis Berhasil! - #SC-2024-001", size=18, fill="#0f172a", bold=True)
add_badge(F5, 580, 23, "Tahap 6: Siap Diambil (Lulus QC)", fill="#ecfdf5", text_color="#059669", stroke="#a7f3d0", width=210, height=26)

# Success Hero Banner
add_rect("f5_hero", F5, 80, 100, 1280, 230, fill="#ecfdf5", radius=16, stroke="#a7f3d0")
add_badge(F5, 112, 126, "Pengerjaan Selesai & Lulus QC", fill="#059669", text_color="#ffffff", stroke=None, width=200, height=28)
add_text("f5_h_title", F5, 112, 170, "Asus ROG Strix G15 Telah Berhasil Diperbaiki & Stabil!", size=24, fill="#065f46", bold=True)
add_text("f5_h_sub", F5, 112, 208, "Lulus pengujian stres 24 jam dengan FurMark & Cinebench. Suhu maksimal 68°C stabil.", size=14, fill="#047857")

btn_f5_invoice = add_button("f5_btn_inv", F5, 112, 250, 260, 46, "Cetak Bukti Faktur (PDF) 📄", fill="#059669", text_color="#ffffff", radius=8, bold=True)
btn_f5_new_booking = add_button("f5_btn_new", F5, 390, 250, 240, 46, "Reservasi Unit Lainnya +", fill="#ffffff", text_color="#065f46", radius=8, bold=True)
add_rect("f5_btn_new_b", F5, 390, 250, 240, 46, fill="none", radius=8, stroke="#059669", stroke_w=1)

# Handover PIN Card
add_rect("f5_pin_card", F5, 80, 360, 620, 530, fill="#ffffff", radius=16, stroke="#e2e8f0")
add_text("f5_pin_t", F5, 112, 388, "PIN Verifikasi Pengambilan Unit", size=18, fill="#0f172a", bold=True)
add_text("f5_pin_d", F5, 112, 414, "Tunjukkan PIN ini ke kasir SerComp untuk serah terima fisik laptop", size=13, fill="#64748b")

add_rect("f5_pin_box", F5, 112, 450, 556, 100, fill="#f8fafc", radius=12, stroke="#cbd5e1")
add_text("f5_pin_val", F5, 230, 482, "#PIN-8821", size=36, fill="#2563eb", bold=True)

add_text("f5_warr_t", F5, 112, 576, "Kartu Garansi Resmi Digital", size=15, fill="#0f172a", bold=True)
add_text("f5_warr_d1", F5, 112, 604, "• Durasi Garansi: 90 Hari Penuh", size=13, fill="#334155")
add_text("f5_warr_d2", F5, 112, 628, "• Masa Berlaku: 21 November 2026 s/d 21 Februari 2027", size=13, fill="#334155")
add_text("f5_warr_d3", F5, 112, 652, "• Cakupan: Komponen IC Power & Kestabilan Motherboard", size=13, fill="#334155")
add_text("f5_warr_d4", F5, 112, 676, "• Lokasi Kasir: Meja Kasir 01 - Flagship Workshop SerComp", size=13, fill="#334155")

# Rating & Feedback Card
add_rect("f5_rev_card", F5, 740, 360, 620, 530, fill="#ffffff", radius=16, stroke="#e2e8f0")
add_text("f5_rc_t", F5, 772, 388, "Beri Ulasan & Nilai Layanan Teknisi", size=18, fill="#0f172a", bold=True)
add_text("f5_rc_d", F5, 772, 414, "Masukan Anda membantu kami mempertahankan mutu pelayanan bengkel", size=13, fill="#64748b")

add_text("f5_stars", F5, 772, 460, "⭐⭐⭐⭐⭐  5.0 / 5.0 (Sangat Puas)", size=18, fill="#d97706", bold=True)
add_rect("f5_fb_box", F5, 772, 500, 556, 120, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("f5_fb_txt", F5, 790, 520, "Servis sangat cepat dan transparan! Teknisi Budi menjelaskan kerusakan detail sekali. Laptop kembali normal dan dingin.", size=13, fill="#0f172a")

add_button("f5_btn_send_rev", F5, 772, 640, 240, 44, "Kirim Ulasan Pelanggan", fill="#0f172a", text_color="#ffffff", radius=8)


# --- FRAME 6: 06_Technician_Login (x=0, y=1120, w=1440, h=960) ---
F6 = add_frame("06_Technician_Login", 0, 1120, 1440, 960, fill="#f8fafd")

# Centered Card
add_rect("f6_card", F6, 500, 120, 440, 720, fill="#ffffff", radius=20, stroke="#e2e8f0")
add_rect("f6_logo_bg", F6, 540, 160, 42, 42, fill="#0f172a", radius=10, stroke=None)
add_text("f6_l_sc", F6, 550, 171, "SC", size=17, fill="#38bdf8", bold=True)
add_text("f6_l_ser", F6, 592, 168, "Ser", size=22, fill="#0f172a", bold=True)
add_text("f6_l_comp", F6, 628, 168, "Comp", size=22, fill="#2563eb", bold=True)
add_badge(F6, 720, 168, "Internal Workshop Staf", fill="#eff6ff", text_color="#2563eb", stroke="#bfdbfe", width=170, height=28)

add_text("f6_title", F6, 540, 226, "Login Teknisi & Admin", size=22, fill="#0f172a", bold=True)
add_text("f6_sub", F6, 540, 256, "Autentikasi staf workshop untuk diagnosa & approval unit.", size=13, fill="#64748b")

# Quick Account Picker
add_rect("f6_demo_box", F6, 540, 296, 360, 96, fill="#f8fafc", radius=10, stroke="#e2e8f0")
add_text("f6_db_lbl", F6, 556, 310, "Pilih Akun Demo Cepat:", size=12, fill="#475569", bold=True)
btn_f6_admin = add_button("f6_btn_adm", F6, 556, 335, 155, 36, "Admin Bengkel", fill="#2563eb", text_color="#ffffff", radius=6)
btn_f6_tech = add_button("f6_btn_tch", F6, 730, 335, 155, 36, "Teknisi Senior", fill="#ffffff", text_color="#0f172a", radius=6)
add_rect("f6_btn_tch_b", F6, 730, 335, 155, 36, fill="none", radius=6, stroke="#cbd5e1", stroke_w=1)

add_input("f6_uid", F6, 540, 440, 360, 46, "TEK-2026-01", label="ID Karyawan / Kode Staf")
add_input("f6_pwd", F6, 540, 526, 360, 46, "••••••••", label="Kata Sandi Staf")

btn_f6_submit = add_button("f6_btn_submit", F6, 540, 600, 360, 50, "Masuk ke Panel Workshop →", fill="#2563eb", text_color="#ffffff", radius=10, bold=True)

btn_f6_home = add_button("f6_btn_home", F6, 540, 670, 360, 42, "← Kembali ke Beranda Pelanggan", fill="#ffffff", text_color="#64748b", radius=8)
add_rect("f6_btn_home_b", F6, 540, 670, 360, 42, fill="none", radius=8, stroke="#e2e8f0", stroke_w=1)


# --- FRAME 7: 07_Technician_Dashboard_KPI (x=1600, y=1120, w=1440, h=960) ---
F7 = add_frame("07_Technician_Dashboard_KPI", 1600, 1120, 1440, 960, fill="#f8fafd")
nav_f7 = add_sidebar(F7, active_item="Dashboard")

# Top Header
add_rect("f7_top", F7, 250, 0, 1190, 72, fill="#ffffff", radius=0, stroke="#e2e8f0")
add_text("f7_bc", F7, 280, 26, "Workshop  /  Dashboard Monitoring KPI", size=15, fill="#0f172a", bold=True)
add_text("f7_date", F7, 1020, 26, "21 November 2026", size=13, fill="#64748b")
btn_f7_export = add_button("f7_btn_exp", F7, 1260, 16, 150, 40, "Ekspor CSV BI", fill="#ffffff", text_color="#2563eb", radius=8)
add_rect("f7_btn_exp_b", F7, 1260, 16, 150, 40, fill="none", radius=8, stroke="#2563eb", stroke_w=1)

# Alert Banner
add_rect("f7_alert", F7, 280, 96, 1130, 54, fill="#fffbeb", radius=10, stroke="#fde68a")
add_text("f7_alt_t", F7, 305, 114, "⚠️  Perhatian Admin: 1 Pelanggan Mengajukan Pertanyaan Biaya #SC-2024-001 (Hendra Wijaya)", size=13, fill="#b45309", bold=True)

# 4 Stat Cards
kpis = [
    ("Total Antrean", "8 Unit", "Terdokumentasi", "#2563eb", 280),
    ("Sedang Dikerjakan", "2 Unit", "Di Meja Kerja", "#059669", 570),
    ("Menunggu Approval", "1 Unit", "Konfirmasi Konsumen", "#d97706", 860),
    ("Omzet Servis Lunas", "Rp 2.470.000", "Bulan Ini", "#2563eb", 1150)
]
for k_lbl, k_val, k_sub, k_col, kx in kpis:
    add_rect(f"f7_kpi_{k_lbl}", F7, kx, 170, 260, 110, fill="#ffffff", radius=12, stroke="#e2e8f0")
    add_text(f"f7_kl_{k_lbl}", F7, kx + 18, 188, k_lbl, size=13, fill="#64748b")
    add_text(f"f7_kv_{k_lbl}", F7, kx + 18, 215, k_val, size=24, fill=k_col, bold=True)
    add_text(f"f7_ks_{k_lbl}", F7, kx + 18, 252, k_sub, size=11, fill="#94a3b8")

# Middle Cards: Priority Unit & SLA
add_rect("f7_prio_card", F7, 280, 300, 550, 260, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_badge(F7, 305, 320, "Unit Prioritas Meja Kerja", fill="#eff6ff", text_color="#2563eb", stroke="#bfdbfe", width=170, height=26)
add_text("f7_pc_dev", F7, 305, 360, "Asus ROG Strix G15 (G513)", size=18, fill="#0f172a", bold=True)
add_text("f7_pc_own", F7, 305, 390, "Pelanggan: Hendra Wijaya  |  Tiket: #SC-2024-001", size=13, fill="#475569")
add_text("f7_pc_diag", F7, 305, 420, "Diagnosa: Jalur 19V short circuit & Thermal paste kering.", size=13, fill="#334155")
btn_f7_workbench = add_button("f7_btn_to_wb", F7, 305, 470, 250, 44, "Buka Meja Kerja Reparasi →", fill="#2563eb", text_color="#ffffff", radius=8, bold=True)

add_rect("f7_sla_card", F7, 860, 300, 550, 260, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f7_sla_title", F7, 885, 325, "Kepatuhan SLA & Kualitas Bengkel 2026", size=16, fill="#0f172a", bold=True)
sla_rows = [
    ("Respon Triage & Cek Fisik (< 60 Menit)", "98.5%", "#059669"),
    ("Akurasi Estimasi Biaya di Muka", "96.0%", "#059669"),
    ("Lulus Uji QC 24 Jam Tanpa Retur", "100%", "#059669"),
    ("Skor Kepuasan Konsumen (CSAT)", "4.92 / 5.0", "#2563eb")
]
sy = 360
for slbl, sval, scol in sla_rows:
    add_text(f"f7_sl_{slbl}", F7, 885, sy, slbl, size=13, fill="#475569")
    add_text(f"f7_sv_{slbl}", F7, 1340, sy, sval, size=13, fill=scol, bold=True)
    sy += 38

# Table of 5 Recent Units
add_rect("f7_tbl_card", F7, 280, 580, 1130, 350, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f7_tc_t", F7, 305, 605, "Ringkasan 5 Tiket Antrean Terkini", size=16, fill="#0f172a", bold=True)
btn_f7_orders = add_button("f7_btn_all_orders", F7, 1180, 595, 200, 36, "Lihat Semua Antrian →", fill="#eff6ff", text_color="#2563eb", radius=6)

add_rect("f7_th_bg", F7, 305, 645, 1080, 36, fill="#f8fafc", radius=6, stroke="#e2e8f0")
add_text("f7_th_1", F7, 325, 656, "No. Tiket", size=12, fill="#475569", bold=True)
add_text("f7_th_2", F7, 440, 656, "Perangkat", size=12, fill="#475569", bold=True)
add_text("f7_th_3", F7, 680, 656, "Pelanggan", size=12, fill="#475569", bold=True)
add_text("f7_th_4", F7, 860, 656, "Status", size=12, fill="#475569", bold=True)
add_text("f7_th_5", F7, 1080, 656, "Aksi", size=12, fill="#475569", bold=True)

recents = [
    ("#SC-2024-001", "Asus ROG Strix G15", "Hendra Wijaya", "Di Workshop (Triage)", "#eff6ff", "#2563eb"),
    ("#SC-2024-002", "Apple MacBook Pro 14 M1", "Fajar Ramadhan", "Approval Biaya", "#fffbeb", "#d97706"),
    ("#SC-2024-003", "Acer Swift 3 SF314", "Clarissa Putri", "Selesai (QC Passed)", "#ecfdf5", "#059669"),
    ("#SC-2024-004", "HP Pavilion Gaming 15", "Siti Nurhaliza", "Menunggu Sparepart", "#fff1f2", "#e11d48"),
    ("#SC-2024-005", "Dell OptiPlex 7080 Workstation", "Bayu Wicaksono", "Di Meja Kasir", "#f1f5f9", "#475569")
]
ry = 690
for r_tik, r_dev, r_own, r_st, r_bg, r_col in recents:
    add_text(f"f7_rt_{r_tik}", F7, 325, ry + 8, r_tik, size=13, fill="#0f172a", bold=True)
    add_text(f"f7_rd_{r_tik}", F7, 440, ry + 8, r_dev, size=13, fill="#334155")
    add_text(f"f7_ro_{r_tik}", F7, 680, ry + 8, r_own, size=13, fill="#64748b")
    add_badge(F7, 860, ry + 4, r_st, fill=r_bg, text_color=r_col, stroke=None, width=170, height=24)
    add_button(f"f7_rb_{r_tik}", F7, 1080, ry + 2, 90, 28, "Buka", fill="#eff6ff", text_color="#2563eb", radius=6)
    ry += 46


# --- FRAME 8: 08_Service_Orders_Queue (x=3200, y=1120, w=1440, h=960) ---
F8 = add_frame("08_Service_Orders_Queue", 3200, 1120, 1440, 960, fill="#f8fafd")
nav_f8 = add_sidebar(F8, active_item="Antrian")

# Top Header
add_rect("f8_top", F8, 250, 0, 1190, 72, fill="#ffffff", radius=0, stroke="#e2e8f0")
add_text("f8_bc", F8, 280, 26, "Antrean Pengerjaan & Tiket Servis Workshop", size=18, fill="#0f172a", bold=True)
add_button("f8_btn_add", F8, 1220, 16, 180, 40, "+ Tambah Tiket Manual", fill="#2563eb", text_color="#ffffff", radius=8)

# Filter Tabs
add_rect("f8_filter_box", F8, 280, 96, 1130, 50, fill="#ffffff", radius=10, stroke="#e2e8f0")
tabs = [("Semua Tiket (8)", 300, True), ("Menunggu Diagnosa (3)", 480, False), ("Dalam Pengerjaan (2)", 720, False), ("Selesai Siap Ambil (3)", 970, False)]
for tname, tx, is_act in tabs:
    add_text(f"f8_tab_{tname}", F8, tx, 112, tname, size=14, fill="#2563eb" if is_act else "#64748b", bold=is_act)

# Table Full Queue
add_rect("f8_tbl_bg", F8, 280, 165, 1130, 760, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_rect("f8_th_box", F8, 295, 180, 1100, 40, fill="#f8fafc", radius=6, stroke="#e2e8f0")
add_text("f8_th1", F8, 315, 193, "No. Tiket", size=12, fill="#475569", bold=True)
add_text("f8_th2", F8, 430, 193, "Pelanggan / WA", size=12, fill="#475569", bold=True)
add_text("f8_th3", F8, 670, 193, "Perangkat Laptop/PC", size=12, fill="#475569", bold=True)
add_text("f8_th4", F8, 880, 193, "Kendala Utama", size=12, fill="#475569", bold=True)
add_text("f8_th5", F8, 1100, 193, "Status", size=12, fill="#475569", bold=True)
add_text("f8_th6", F8, 1260, 193, "Aksi", size=12, fill="#475569", bold=True)

queue_rows = [
    ("#SC-2024-001", "Hendra Wijaya (081234567890)", "Asus ROG Strix G15", "Mati Total / Short IC", "Di Workshop", "#eff6ff", "#2563eb"),
    ("#SC-2024-002", "Fajar Ramadhan (081298765432)", "MacBook Pro 14 M1", "Keyboard macet & Spasi error", "Approval Biaya", "#fffbeb", "#d97706"),
    ("#SC-2024-003", "Clarissa Putri (081311223344)", "Acer Swift 3 SF314", "Baterai drop & Touchpad", "QC Passed", "#ecfdf5", "#059669"),
    ("#SC-2024-004", "Siti Nurhaliza (081599887766)", "HP Pavilion Gaming 15", "Engsel patah & LCD kedip", "Menunggu Part", "#fff1f2", "#e11d48"),
    ("#SC-2024-005", "Bayu Wicaksono (081744556677)", "Dell OptiPlex Workstation", "PC Blue Screen berkala", "Siap Kasir", "#f1f5f9", "#475569"),
    ("#SC-2024-006", "Bpk. Gunawan (PT Sinergi)", "10x Dell OptiPlex 7090", "Perawatan berkala 10 unit kantor", "Reparasi", "#eff6ff", "#2563eb"),
    ("#SC-2024-007", "Rian Hidayat (085612347890)", "Lenovo Legion 5 15ACH", "Kipas GPU macet berisik", "Di Workshop", "#eff6ff", "#2563eb"),
    ("#SC-2024-008", "Dewi Lestari (081809876543)", "Asus ZenBook 14 UX425", "Upgrade SSD NVMe 1TB", "QC Passed", "#ecfdf5", "#059669")
]

qy = 235
btn_f8_open_wb = None
for q_tik, q_own, q_dev, q_prob, q_st, q_bg, q_col in queue_rows:
    add_text(f"f8_qt_{q_tik}", F8, 315, qy + 12, q_tik, size=13, fill="#0f172a", bold=True)
    add_text(f"f8_qo_{q_tik}", F8, 430, qy + 12, q_own, size=13, fill="#475569")
    add_text(f"f8_qd_{q_tik}", F8, 670, qy + 12, q_dev, size=13, fill="#0f172a", bold=True)
    add_text(f"f8_qp_{q_tik}", F8, 880, qy + 12, q_prob, size=13, fill="#64748b")
    add_badge(F8, 1100, qy + 8, q_st, fill=q_bg, text_color=q_col, stroke=None, width=140, height=26)
    
    btn = add_button(f"f8_qb_{q_tik}", F8, 1250, qy + 6, 110, 30, "Meja Kerja →", fill="#2563eb", text_color="#ffffff", radius=6)
    if q_tik == "#SC-2024-001":
        btn_f8_open_wb = btn
    qy += 58


# --- FRAME 9: 09_Technician_Workbench (x=4800, y=1120, w=1440, h=960) ---
F9 = add_frame("09_Technician_Workbench", 4800, 1120, 1440, 960, fill="#f8fafd")
nav_f9 = add_sidebar(F9, active_item="Meja Kerja")

# Header
add_rect("f9_top", F9, 250, 0, 1190, 72, fill="#ffffff", radius=0, stroke="#e2e8f0")
add_text("f9_bc", F9, 280, 26, "Meja Kerja Reparasi: Tiket #SC-2024-001 (Asus ROG Strix G15)", size=18, fill="#0f172a", bold=True)
add_badge(F9, 1200, 24, "Teknisi PIC: Budi Santoso", fill="#eff6ff", text_color="#2563eb", stroke="#bfdbfe", width=180, height=26)

# Left Column: Checklist & Action Log
add_rect("f9_left_card", F9, 280, 96, 680, 830, fill="#ffffff", radius=16, stroke="#e2e8f0")
add_text("f9_lc_t", F9, 310, 126, "Checklist Diagnosa Hardware", size=18, fill="#0f172a", bold=True)

hw_checks = [
    ("Power / Motherboard Jalur 19V", "KONSLET (Short Circuit IC)", "#fff1f2", "#e11d48"),
    ("Thermal Paste & Pendingin", "KERING TOTAL (Overheat)", "#fffbeb", "#d97706"),
    ("Memory RAM DDR4 16GB", "LULUS UJI (MemTest OK)", "#ecfdf5", "#059669"),
    ("Storage SSD NVMe 512GB", "KESEHATAN 100% (SMART OK)", "#ecfdf5", "#059669"),
    ("Display LCD 144Hz", "NORMAL (Tidak Ada Retak)", "#ecfdf5", "#059669"),
    ("Baterai & Port Type-C", "NORMAL (Charging Cycle 89%)", "#ecfdf5", "#059669")
]
hy = 170
for h_name, h_stat, h_bg, h_col in hw_checks:
    add_rect(f"f9_h_box_{h_name}", F9, 310, hy, 620, 42, fill="#f8fafc", radius=6, stroke="#e2e8f0")
    add_text(f"f9_hn_{h_name}", F9, 330, hy + 12, h_name, size=13, fill="#0f172a", bold=True)
    add_badge(F9, 680, hy + 8, h_stat, fill=h_bg, text_color=h_col, stroke=None, width=230, height=26)
    hy += 50

add_text("f9_log_title", F9, 310, 490, "Form Input Log Tindakan Reparasi", size=16, fill="#0f172a", bold=True)
add_rect("f9_log_input", F9, 310, 520, 620, 120, fill="#ffffff", radius=8, stroke="#cbd5e1")
add_text("f9_li_txt1", F9, 326, 538, "Telah dilakukan penggantian IC Power PWM regulator pada jalur VCORE motherboard.", size=13, fill="#0f172a")
add_text("f9_li_txt2", F9, 326, 564, "Pembersihan total residu pasta lama dan aplikasi Noctua NT-H1 pada CPU & GPU.", size=13, fill="#0f172a")
add_text("f9_li_txt3", F9, 326, 590, "Laptop menyala normal, display aktif. Lanjut stress test 24 jam.", size=13, fill="#0f172a")

add_text("f9_ev_t", F9, 310, 665, "Bukti Foto Pengerjaan (Dual-Evidence)", size=15, fill="#0f172a", bold=True)
add_rect("f9_ev1", F9, 310, 695, 295, 130, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("f9_ev1_t", F9, 350, 755, "📷 Foto IC Sebelum Ganti", size=12, fill="#64748b")
add_rect("f9_ev2", F9, 635, 695, 295, 130, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("f9_ev2_t", F9, 675, 755, "📷 Foto IC Selesai Solder", size=12, fill="#64748b")

add_button("f9_btn_save_log", F9, 310, 845, 240, 44, "Simpan Log Pengerjaan ✓", fill="#0f172a", text_color="#ffffff", radius=8)

# Right Column: Sparepart Usage & Billing Action
add_rect("f9_right_card", F9, 990, 96, 420, 830, fill="#ffffff", radius=16, stroke="#e2e8f0")
add_text("f9_rc_t", F9, 1020, 126, "Suku Cadang & Biaya Terpakai", size=18, fill="#0f172a", bold=True)

parts_used = [
    ("Jasa Reparasi IC Motherboard", "Rp 350.000"),
    ("Thermal Paste Noctua NT-H1", "Rp 75.000"),
    ("Thermal Pad K5 Pro 10g", "Rp 0 (Bonus)")
]
py = 170
for p_n, p_c in parts_used:
    add_rect(f"f9_p_{p_n}", F9, 1020, py, 360, 46, fill="#f8fafc", radius=6, stroke="#e2e8f0")
    add_text(f"f9_pn_{p_n}", F9, 1036, py + 14, p_n, size=13, fill="#0f172a")
    add_text(f"f9_pc_{p_n}", F9, 1280, py + 14, p_c, size=13, fill="#2563eb", bold=True)
    py += 56

btn_f9_parts = add_button("f9_btn_add_part", F9, 1020, 350, 360, 44, "+ Ambil Sparepart Gudang", fill="#eff6ff", text_color="#2563eb", radius=8)
add_rect("f9_b_ap_b", F9, 1020, 350, 360, 44, fill="none", radius=8, stroke="#bfdbfe", stroke_w=1)

add_rect("f9_tot_box", F9, 1020, 420, 360, 100, fill="#0f172a", radius=12, stroke=None)
add_text("f9_tb_lbl", F9, 1045, 442, "Total Tagihan Servis:", size=13, fill="#94a3b8")
add_text("f9_tb_val", F9, 1045, 468, "Rp 425.000", size=26, fill="#38bdf8", bold=True)

add_text("f9_act_t", F9, 1020, 550, "Aksi Pengerjaan Tiket:", size=15, fill="#0f172a", bold=True)
btn_f9_cashier = add_button("f9_btn_finish", F9, 1020, 580, 360, 50, "Selesai & Teruskan ke Kasir ✓", fill="#059669", text_color="#ffffff", radius=10, bold=True)
btn_f9_invoice = add_button("f9_btn_inv", F9, 1020, 646, 360, 46, "Pratinjau Faktur Resmi A4 📄", fill="#ffffff", text_color="#2563eb", radius=8)
add_rect("f9_bi_b", F9, 1020, 646, 360, 46, fill="none", radius=8, stroke="#2563eb", stroke_w=1)


# --- FRAME 10: 10_Spareparts_Inventory (x=6400, y=1120, w=1440, h=960) ---
F10 = add_frame("10_Spareparts_Inventory", 6400, 1120, 1440, 960, fill="#f8fafd")
nav_f10 = add_sidebar(F10, active_item="Stok")

add_rect("f10_top", F10, 250, 0, 1190, 72, fill="#ffffff", radius=0, stroke="#e2e8f0")
add_text("f10_bc", F10, 280, 26, "Katalog & Manajemen Stok Suku Cadang Bengkel", size=18, fill="#0f172a", bold=True)
btn_f10_back_wb = add_button("f10_btn_wb", F10, 1180, 16, 220, 40, "← Kembali ke Meja Kerja", fill="#2563eb", text_color="#ffffff", radius=8)

# 3 Summary Cards
sp_cards = [
    ("Total SKU Sparepart", "16 Item", "Tercatat di Gudang", 280),
    ("Alert Stok Menipis", "3 Item", "Perlu Restock Segera", 660),
    ("Total Nilai Aset Gudang", "Rp 18.450.000", "Harga Modal Bengkel", 1040)
]
for sc_t, sc_v, sc_s, scx in sp_cards:
    add_rect(f"f10_sc_{sc_t}", F10, scx, 96, 360, 96, fill="#ffffff", radius=12, stroke="#e2e8f0")
    add_text(f"f10_sct_{sc_t}", F10, scx + 20, 114, sc_t, size=13, fill="#64748b")
    add_text(f"f10_scv_{sc_t}", F10, scx + 20, 138, sc_v, size=24, fill="#0f172a", bold=True)
    add_text(f"f10_scs_{sc_t}", F10, scx + 20, 166, sc_s, size=11, fill="#94a3b8")

# Inventory Table
add_rect("f10_tbl_card", F10, 280, 215, 1130, 710, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_rect("f10_th_box", F10, 295, 230, 1100, 40, fill="#f8fafc", radius=6, stroke="#e2e8f0")
add_text("f10_th1", F10, 315, 243, "SKU Kode", size=12, fill="#475569", bold=True)
add_text("f10_th2", F10, 440, 243, "Nama Suku Cadang", size=12, fill="#475569", bold=True)
add_text("f10_th3", F10, 720, 243, "Kategori", size=12, fill="#475569", bold=True)
add_text("f10_th4", F10, 880, 243, "Sisa Stok", size=12, fill="#475569", bold=True)
add_text("f10_th5", F10, 1020, 243, "Harga Jual", size=12, fill="#475569", bold=True)
add_text("f10_th6", F10, 1200, 243, "Status", size=12, fill="#475569", bold=True)

inventory_items = [
    ("PRT-THR-001", "Thermal Paste Noctua NT-H1 (3.5g)", "Pendingin", "14 Unit", "Rp 75.000", "Tersedia", "#ecfdf5", "#059669"),
    ("PRT-IC-002", "IC Power PWM RT8206B QFN-32", "Komponen IC", "4 Unit", "Rp 120.000", "Menipis", "#fffbeb", "#d97706"),
    ("PRT-SSD-003", "SSD NVMe Samsung 980 500GB Gen3", "Storage", "8 Unit", "Rp 680.000", "Tersedia", "#ecfdf5", "#059669"),
    ("PRT-RAM-004", "RAM SODIMM DDR4 8GB 3200MHz Kingston", "Memory", "12 Unit", "Rp 320.000", "Tersedia", "#ecfdf5", "#059669"),
    ("PRT-FAN-005", "Cooling Fan Asus ROG Strix G15 Pair", "Fan Laptop", "2 Set", "Rp 185.000", "Menipis", "#fffbeb", "#d97706"),
    ("PRT-PAD-006", "Thermal Pad K5 Pro Viscous 10g", "Pendingin", "22 Jar", "Rp 95.000", "Tersedia", "#ecfdf5", "#059669"),
    ("PRT-BAT-007", "Baterai Laptop Asus C41N1908 Original", "Baterai", "1 Unit", "Rp 850.000", "Kritis", "#fff1f2", "#e11d48"),
    ("PRT-KBD-008", "Keyboard MacBook Pro 14 M1 Replacement", "Keyboard", "3 Unit", "Rp 650.000", "Tersedia", "#ecfdf5", "#059669")
]
sy = 285
for sk, sn, sc, sq, sp, st, sbg, scol in inventory_items:
    add_text(f"f10_sk_{sk}", F10, 315, sy + 10, sk, size=13, fill="#0f172a", bold=True)
    add_text(f"f10_sn_{sk}", F10, 440, sy + 10, sn, size=13, fill="#334155")
    add_text(f"f10_sc_{sk}", F10, 720, sy + 10, sc, size=13, fill="#64748b")
    add_text(f"f10_sq_{sk}", F10, 880, sy + 10, sq, size=13, fill="#0f172a", bold=True)
    add_text(f"f10_sp_{sk}", F10, 1020, sy + 10, sp, size=13, fill="#2563eb", bold=True)
    add_badge(F10, 1200, sy + 6, st, fill=sbg, text_color=scol, stroke=None, width=110, height=24)
    sy += 52


# --- FRAME 11: 11_Invoice_Receipt_A4 (x=0, y=2240, w=794, h=1123) ---
F11 = add_frame("11_Invoice_Receipt_A4", 0, 2240, 794, 1123, fill="#ffffff")

# A4 Paper Card
add_rect("f11_paper_border", F11, 40, 40, 714, 1043, fill="#ffffff", radius=12, stroke="#cbd5e1", stroke_w=1)

# Header Invoice
add_rect("f11_logo_bg", F11, 70, 70, 40, 40, fill="#0f172a", radius=8, stroke=None)
add_text("f11_l_sc", F11, 80, 80, "SC", size=16, fill="#38bdf8", bold=True)
add_text("f11_brand", F11, 120, 75, "SerComp Digital Workshop", size=18, fill="#0f172a", bold=True)
add_text("f11_addr1", F11, 120, 98, "Jl. Boulevard Timur No. 45, Tech Center Lt. 2, Jakarta", size=11, fill="#64748b")
add_text("f11_addr2", F11, 120, 114, "WhatsApp: 0812-9988-7766  |  Email: billing@sercomp.id", size=11, fill="#64748b")

add_text("f11_inv_title", F11, 520, 70, "FAKTUR RESMI", size=22, fill="#0f172a", bold=True)
add_text("f11_inv_num", F11, 520, 98, "No: INV-2026-0891", size=12, fill="#2563eb", bold=True)
add_text("f11_inv_date", F11, 520, 116, "Tanggal: 21 November 2026", size=11, fill="#64748b")

# Line divider
add_rect("f11_div1", F11, 70, 145, 654, 2, fill="#e2e8f0", radius=0, stroke=None)

# Customer & Unit Box
add_rect("f11_cust_box", F11, 70, 160, 654, 110, fill="#f8fafc", radius=8, stroke="#e2e8f0")
add_text("f11_cb_lbl1", F11, 90, 175, "DITUJUKAN KEPADA:", size=11, fill="#64748b", bold=True)
add_text("f11_cb_name", F11, 90, 195, "Hendra Wijaya (081234567890)", size=13, fill="#0f172a", bold=True)
add_text("f11_cb_dev", F11, 90, 215, "Unit: Asus ROG Strix G15 (G513)", size=12, fill="#334155")
add_text("f11_cb_sn", F11, 90, 235, "Serial: SN-AS778920194  |  Tiket: #SC-2024-001", size=12, fill="#64748b")

add_text("f11_cb_lbl2", F11, 460, 175, "INFORMASI TEKNISI:", size=11, fill="#64748b", bold=True)
add_text("f11_cb_tech", F11, 460, 195, "Teknisi PIC: Budi Santoso (#01)", size=12, fill="#0f172a")
add_text("f11_cb_met", F11, 460, 215, "Metode: Drop-off Workshop Kasir", size=12, fill="#475569")
add_text("f11_cb_gar", F11, 460, 235, "Garansi: 90 Hari (s/d 21 Feb 2027)", size=12, fill="#059669", bold=True)

# Table Header
add_rect("f11_th_box", F11, 70, 290, 654, 32, fill="#0f172a", radius=4, stroke=None)
add_text("f11_th_1", F11, 85, 300, "No", size=11, fill="#ffffff", bold=True)
add_text("f11_th_2", F11, 120, 300, "Deskripsi Layanan / Suku Cadang", size=11, fill="#ffffff", bold=True)
add_text("f11_th_3", F11, 480, 300, "Qty", size=11, fill="#ffffff", bold=True)
add_text("f11_th_4", F11, 545, 300, "Harga Satuan", size=11, fill="#ffffff", bold=True)
add_text("f11_th_5", F11, 650, 300, "Total", size=11, fill="#ffffff", bold=True)

inv_lines = [
    ("1", "Jasa Perbaikan Jalur Power IC PWM Motherboard", "1 Jasa", "Rp 350.000", "Rp 350.000"),
    ("2", "Penggantian Thermal Paste High-Performance Noctua NT-H1", "1 Unit", "Rp 75.000", "Rp 75.000"),
    ("3", "Deep Cleaning Fan Heatsink & Maintenance", "1 Paket", "Rp 0", "GRATIS"),
    ("4", "Diskon Loyalitas Pelanggan Pertama", "1 Promo", "- Rp 25.000", "- Rp 25.000")
]
iy = 330
for no, desc, qty, prc, tot in inv_lines:
    add_text(f"f11_l_no_{no}", F11, 85, iy + 6, no, size=11, fill="#475569")
    add_text(f"f11_l_desc_{no}", F11, 120, iy + 6, desc, size=11, fill="#0f172a", bold=True)
    add_text(f"f11_l_qty_{no}", F11, 480, iy + 6, qty, size=11, fill="#64748b")
    add_text(f"f11_l_prc_{no}", F11, 545, iy + 6, prc, size=11, fill="#64748b")
    add_text(f"f11_l_tot_{no}", F11, 650, iy + 6, tot, size=11, fill="#0f172a", bold=True)
    iy += 32

add_rect("f11_div2", F11, 70, iy + 10, 654, 1, fill="#e2e8f0", radius=0, stroke=None)

# Total Calculation Box
add_rect("f11_tot_box", F11, 430, iy + 25, 294, 110, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("f11_sub_lbl", F11, 450, iy + 40, "Subtotal Biaya:", size=11, fill="#64748b")
add_text("f11_sub_val", F11, 640, iy + 40, "Rp 425.000", size=11, fill="#0f172a")

add_text("f11_disc_lbl", F11, 450, iy + 62, "Potongan Diskon:", size=11, fill="#059669")
add_text("f11_disc_val", F11, 640, iy + 62, "- Rp 25.000", size=11, fill="#059669")

add_text("f11_gtot_lbl", F11, 450, iy + 92, "GRAND TOTAL:", size=13, fill="#0f172a", bold=True)
add_text("f11_gtot_val", F11, 620, iy + 90, "Rp 400.000", size=16, fill="#2563eb", bold=True)

# QRIS and Signatures
add_rect("f11_qris_card", F11, 70, iy + 25, 330, 110, fill="#eff6ff", radius=8, stroke="#bfdbfe")
add_text("f11_qc_t", F11, 90, iy + 45, "STATUS: LUNAS (QRIS MANDIRI)", size=12, fill="#1e40af", bold=True)
add_text("f11_qc_d1", F11, 90, iy + 70, "Ref: TRX-20261121-889102", size=11, fill="#3b82f6")
add_text("f11_qc_d2", F11, 90, iy + 90, "PIN Pengambilan Kasir: #PIN-8821", size=11, fill="#1e40af", bold=True)

# Navigation Buttons
btn_f11_dash = add_button("f11_btn_dash", F11, 70, 1000, 310, 44, "← Kembali ke Dashboard", fill="#ffffff", text_color="#0f172a", radius=8)
add_rect("f11_bd_b", F11, 70, 1000, 310, 44, fill="none", radius=8, stroke="#cbd5e1", stroke_w=1)
btn_f11_cashier = add_button("f11_btn_cashier", F11, 414, 1000, 310, 44, "Buka Kasir Pelunasan →", fill="#2563eb", text_color="#ffffff", radius=8, bold=True)


# --- FRAME 12: 12_Cashier_POS_Handover (x=1600, y=2240, w=1440, h=960) ---
F12 = add_frame("12_Cashier_POS_Handover", 1600, 2240, 1440, 960, fill="#f8fafd")
nav_f12 = add_sidebar(F12, active_item="Kasir")

add_rect("f12_top", F12, 250, 0, 1190, 72, fill="#ffffff", radius=0, stroke="#e2e8f0")
add_text("f12_bc", F12, 280, 26, "Point of Sales (POS) & Serah Terima Kasir Bengkel", size=18, fill="#0f172a", bold=True)

# Left Column: Order Bill Summary
add_rect("f12_left_card", F12, 280, 96, 560, 830, fill="#ffffff", radius=16, stroke="#e2e8f0")
add_text("f12_lc_t", F12, 310, 126, "Rincian Tagihan Servis #SC-2024-001", size=18, fill="#0f172a", bold=True)
add_text("f12_lc_d", F12, 310, 154, "Pelanggan: Hendra Wijaya  |  Unit: Asus ROG Strix G15", size=13, fill="#64748b")

add_rect("f12_item1", F12, 310, 190, 500, 60, fill="#f8fafc", radius=8, stroke="#e2e8f0")
add_text("f12_i1_t", F12, 330, 205, "Jasa Servis IC Power Motherboard", size=14, fill="#0f172a", bold=True)
add_text("f12_i1_p", F12, 700, 212, "Rp 350.000", size=14, fill="#2563eb", bold=True)

add_rect("f12_item2", F12, 310, 260, 500, 60, fill="#f8fafc", radius=8, stroke="#e2e8f0")
add_text("f12_i2_t", F12, 330, 275, "Thermal Paste Noctua NT-H1", size=14, fill="#0f172a", bold=True)
add_text("f12_i2_p", F12, 715, 282, "Rp 75.000", size=14, fill="#2563eb", bold=True)

add_rect("f12_item3", F12, 310, 330, 500, 60, fill="#f8fafc", radius=8, stroke="#e2e8f0")
add_text("f12_i3_t", F12, 330, 345, "Diskon Promo Pelanggan Baru", size=14, fill="#059669", bold=True)
add_text("f12_i3_p", F12, 705, 352, "- Rp 25.000", size=14, fill="#059669", bold=True)

add_rect("f12_tot_card", F12, 310, 420, 500, 120, fill="#0f172a", radius=12, stroke=None)
add_text("f12_tc_lbl", F12, 336, 445, "TOTAL HARUS DIBAYAR:", size=13, fill="#94a3b8")
add_text("f12_tc_val", F12, 336, 475, "Rp 400.000", size=32, fill="#38bdf8", bold=True)

add_text("f12_pin_lbl", F12, 310, 570, "Masukkan PIN Pengambilan Konsumen:", size=14, fill="#0f172a", bold=True)
add_input("f12_pin", F12, 310, 600, 500, 50, "Masukkan 8-digit PIN (Contoh: PIN-8821)")

btn_f12_invoice = add_button("f12_btn_inv", F12, 310, 680, 500, 48, "Lihat & Cetak Faktur Resmi A4 📄", fill="#ffffff", text_color="#2563eb", radius=8)
add_rect("f12_bi_b", F12, 310, 680, 500, 48, fill="none", radius=8, stroke="#2563eb", stroke_w=1)

# Right Column: Payment Methods
add_rect("f12_right_card", F12, 870, 96, 540, 830, fill="#ffffff", radius=16, stroke="#e2e8f0")
add_text("f12_rc_t", F12, 900, 126, "Pilih Metode Pembayaran", size=18, fill="#0f172a", bold=True)

methods = [
    ("QRIS Statis / Dinamis (BCA, Mandiri, GoPay)", True),
    ("Transfer Virtual Account Bank", False),
    ("Debit / Kartu Kredit Mesin EDC", False),
    ("Uang Tunai (Cash di Kasir)", False)
]
my = 170
for m_name, is_sel in methods:
    add_rect(f"f12_m_{m_name}", F12, 900, my, 480, 52, fill="#eff6ff" if is_sel else "#ffffff", radius=8, stroke="#2563eb" if is_sel else "#cbd5e1")
    add_text(f"f12_mt_{m_name}", F12, 920, my + 16, m_name, size=13, fill="#2563eb" if is_sel else "#334155", bold=is_sel)
    my += 64

add_input("f12_pay_amt", F12, 900, 450, 480, 50, "Rp 400.000", label="Nominal Uang Diterima Kasir")
add_input("f12_change", F12, 900, 530, 480, 50, "Rp 0 (Pas)", label="Kembalian Pelanggan")

add_button("f12_btn_pay", F12, 900, 620, 480, 54, "Selesaikan Transaksi & Terbitkan Garansi ✓", fill="#059669", text_color="#ffffff", radius=10, bold=True)


# --- FRAME 13: 13_Customer_CRM_BI (x=3200, y=2240, w=1440, h=960) ---
F13 = add_frame("13_Customer_CRM_BI", 3200, 2240, 1440, 960, fill="#f8fafd")
nav_f13 = add_sidebar(F13, active_item="CRM")

add_rect("f13_top", F13, 250, 0, 1190, 72, fill="#ffffff", radius=0, stroke="#e2e8f0")
add_text("f13_bc", F13, 280, 26, "Analitik Pelanggan, Retensi & Business Intelligence 2026", size=18, fill="#0f172a", bold=True)
btn_f13_orders = add_button("f13_btn_orders", F13, 1200, 16, 200, 40, "← Kembali ke Antrean", fill="#2563eb", text_color="#ffffff", radius=8)

# 4 CRM Metric Cards
crm_metrics = [
    ("Total Pelanggan Terdaftar", "342 Orang", "+12% dari bulan lalu", 280),
    ("Repeat Order Rate", "41.8%", "Pelanggan datang kembali", 570),
    ("Rata-rata Nilai Servis (AOV)", "Rp 385.000", "Per unit laptop/PC", 860),
    ("Net Promoter Score (NPS)", "78 / 100", "Kategori Sangat Puas", 1150)
]
for c_l, c_v, c_s, cx in crm_metrics:
    add_rect(f"f13_crm_{c_l}", F13, cx, 96, 260, 100, fill="#ffffff", radius=12, stroke="#e2e8f0")
    add_text(f"f13_cl_{c_l}", F13, cx + 18, 114, c_l, size=13, fill="#64748b")
    add_text(f"f13_cv_{c_l}", F13, cx + 18, 138, c_v, size=24, fill="#0f172a", bold=True)
    add_text(f"f13_cs_{c_l}", F13, cx + 18, 168, c_s, size=11, fill="#059669")

# 2 Analytics Visual Cards
add_rect("f13_card_brand", F13, 280, 215, 550, 260, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f13_cb_t", F13, 305, 235, "Distribusi Merek Laptop Masuk (YTD)", size=16, fill="#0f172a", bold=True)
brands = [("Asus (ROG, TUF, ZenBook)", "34%", 180), ("Lenovo (Legion, IdeaPad)", "28%", 150), ("Acer (Swift, Nitro)", "18%", 95), ("MacBook (Pro, Air)", "12%", 65), ("Dell & HP", "8%", 45)]
by = 275
for b_name, b_pct, b_w in brands:
    add_text(f"f13_bn_{b_name}", F13, 305, by, b_name, size=12, fill="#334155")
    add_rect(f"f13_bar_{b_name}", F13, 500, by, b_w, 14, fill="#2563eb", radius=7, stroke=None)
    add_text(f"f13_bp_{b_name}", F13, 790, by, b_pct, size=12, fill="#0f172a", bold=True)
    by += 34

add_rect("f13_card_issues", F13, 860, 215, 550, 260, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f13_ci_t", F13, 885, 235, "Kerusakan Terbanyak Bengkel 2026", size=16, fill="#0f172a", bold=True)
issues = [("Overheat & Thermal Fan", "42%", 220, "#d97706"), ("Short Motherboard & IC", "26%", 140, "#e11d48"), ("Display LCD Blank / Garis", "18%", 95, "#2563eb"), ("OS Corrupt & Recovery", "14%", 75, "#059669")]
iy = 275
for i_name, i_pct, i_w, i_col in issues:
    add_text(f"f13_in_{i_name}", F13, 885, iy, i_name, size=12, fill="#334155")
    add_rect(f"f13_bar_{i_name}", F13, 1080, iy, i_w, 14, fill=i_col, radius=7, stroke=None)
    add_text(f"f13_ip_{i_name}", F13, 1340, iy, i_pct, size=12, fill="#0f172a", bold=True)
    iy += 38

# Table Top Loyal Customers
add_rect("f13_tbl_card", F13, 280, 500, 1130, 420, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f13_tc_t", F13, 305, 525, "Top 5 Pelanggan & Riwayat Loyalitas Servis", size=16, fill="#0f172a", bold=True)

add_rect("f13_th_bg", F13, 305, 560, 1080, 36, fill="#f8fafc", radius=6, stroke="#e2e8f0")
add_text("f13_th1", F13, 325, 572, "Nama Pelanggan", size=12, fill="#475569", bold=True)
add_text("f13_th2", F13, 580, 572, "Total Kunjungan", size=12, fill="#475569", bold=True)
add_text("f13_th3", F13, 730, 572, "Total Belanja Servis", size=12, fill="#475569", bold=True)
add_text("f13_th4", F13, 900, 572, "Status Pelanggan", size=12, fill="#475569", bold=True)
add_text("f13_th5", F13, 1080, 572, "Rating CSAT", size=12, fill="#475569", bold=True)

top_custs = [
    ("Bpk. Hendra Gunawan (PT Sinergi)", "4 Kali", "Rp 6.850.000", "Corporate VIP", "#eff6ff", "#2563eb", "⭐⭐⭐⭐⭐ 5.0"),
    ("Hendra Wijaya", "2 Kali", "Rp 1.150.000", "Gold Member", "#ecfdf5", "#059669", "⭐⭐⭐⭐⭐ 5.0"),
    ("Clarissa Putri", "2 Kali", "Rp 850.000", "Silver Member", "#f1f5f9", "#475569", "⭐⭐⭐⭐⭐ 4.9"),
    ("Fajar Ramadhan", "1 Kali", "Rp 650.000", "Member Baru", "#fffbeb", "#d97706", "⭐⭐⭐⭐⭐ 5.0"),
    ("Siti Nurhaliza", "1 Kali", "Rp 420.000", "Member Baru", "#fffbeb", "#d97706", "⭐⭐⭐⭐ 4.8")
]
cy = 608
for c_n, c_k, c_b, c_s, c_bg, c_col, c_r in top_custs:
    add_text(f"f13_cn_{c_n}", F13, 325, cy + 8, c_n, size=13, fill="#0f172a", bold=True)
    add_text(f"f13_ck_{c_n}", F13, 580, cy + 8, c_k, size=13, fill="#334155")
    add_text(f"f13_cb_{c_n}", F13, 730, cy + 8, c_b, size=13, fill="#2563eb", bold=True)
    add_badge(F13, 900, cy + 4, c_s, fill=c_bg, text_color=c_col, stroke=None, width=150, height=24)
    add_text(f"f13_cr_{c_n}", F13, 1080, cy + 8, c_r, size=12, fill="#d97706")
    cy += 50


# --- CONNECT PROTOTYPE INTERACTIONS ---
print("Connecting Prototype Interaction Wires...")

# Flow 1: Consumer
add_interaction(btn_f1_book, F2, "slideIn", 300)
add_interaction(btn_f1_hero_book, F2, "slideIn", 300)
add_interaction(btn_f1_track, F3, "smartAnimate", 250)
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
add_interaction(btn_f6_home, F1, "slideIn", 250)

add_interaction(btn_f7_orders, F8, "smartAnimate", 250)
add_interaction(btn_f7_workbench, F9, "smartAnimate", 250)
add_interaction(nav_f7["Antrian Servis"], F8, "smartAnimate", 250)
add_interaction(nav_f7["Meja Kerja Teknisi"], F9, "smartAnimate", 250)
add_interaction(nav_f7["Stok Sparepart"], F10, "smartAnimate", 250)
add_interaction(nav_f7["Kasir & Serah Terima"], F12, "smartAnimate", 250)
add_interaction(nav_f7["CRM & Bisnis Intelijen"], F13, "smartAnimate", 250)
add_interaction(nav_f7["Logout"], F6, "dissolve", 200)

add_interaction(btn_f8_open_wb, F9, "slideIn", 300)
add_interaction(nav_f8["Dashboard KPI"], F7, "smartAnimate", 250)
add_interaction(nav_f8["Meja Kerja Teknisi"], F9, "smartAnimate", 250)
add_interaction(nav_f8["Stok Sparepart"], F10, "smartAnimate", 250)
add_interaction(nav_f8["Kasir & Serah Terima"], F12, "smartAnimate", 250)
add_interaction(nav_f8["CRM & Bisnis Intelijen"], F13, "smartAnimate", 250)

add_interaction(btn_f9_parts, F10, "slideIn", 300)
add_interaction(btn_f9_invoice, F11, "smartAnimate", 350)
add_interaction(btn_f9_cashier, F12, "slideIn", 300)
add_interaction(nav_f9["Dashboard KPI"], F7, "smartAnimate", 250)
add_interaction(nav_f9["Antrian Servis"], F8, "smartAnimate", 250)

add_interaction(btn_f10_back_wb, F9, "slideIn", 250)
add_interaction(nav_f10["Dashboard KPI"], F7, "smartAnimate", 250)
add_interaction(nav_f10["Antrian Servis"], F8, "smartAnimate", 250)

# Flow 3: Billing, POS & CRM
add_interaction(btn_f11_dash, F7, "dissolve", 200)
add_interaction(btn_f11_cashier, F12, "slideIn", 250)

add_interaction(btn_f12_invoice, F11, "dissolve", 200)
add_interaction(nav_f12["Dashboard KPI"], F7, "smartAnimate", 250)

add_interaction(btn_f13_orders, F8, "slideIn", 250)
add_interaction(nav_f13["Dashboard KPI"], F7, "smartAnimate", 250)

# Flow Starting Points
add_flow(F1, "Alur 1: Konsumen & Reservasi")
add_flow(F6, "Alur 2: Workshop Teknisi")
add_flow(F7, "Alur 3: Kasir, Faktur & BI")

print(f"Total commands constructed: {len(commands)}")

# Write to JSON
script_file = "build_proportional_clean.json"
with open(script_file, "w", encoding="utf-8") as f:
    json.dump(commands, f, indent=2)

print("Compiling cleanly with figcraft-cli...")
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
    print("SUCCESS: Clean & Proportional Master Prototype written to:", OUT_FIGCRAFT)
