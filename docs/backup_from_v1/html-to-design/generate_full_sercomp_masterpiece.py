# -*- coding: utf-8 -*-
"""
SerComp Full True Production Masterpiece Generator
Reconstructs all 14 production views based on actual SerComp Blade templates:
1. 01_Landing_Page
2. 02_Booking_Form
3. 03_Tracking_Portal_Triage
4. 04_Tracking_Portal_Approval
5. 05_Tracking_Portal_Handover
6. 06_Technician_Login
7. 07_Admin_Dashboard_KPI
8. 08_Technician_Dashboard
9. 09_Service_Orders_Queue
10. 10_Technician_Workbench
11. 11_Spareparts_Inventory
12. 12_Invoice_Receipt_A4
13. 13_Cashier_POS_Handover
14. 14_Customer_CRM_BI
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

def add_frame(name, x, y, width=1440, height=960, fill="#f8fafc"):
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

def add_rect(name, parent_id, x, y, width, height, fill="#ffffff", radius=8, stroke="#e2e8f0", stroke_w=1):
    global current_id
    current_id += 1
    rid = current_id
    props = {
        "fill": fill,
        "cornerRadius": radius
    }
    if stroke:
        props["stroke"] = stroke
        props["strokeWeight"] = stroke_w
    commands.append({
        "command": "shape.rectangle",
        "params": {
            "name": name,
            "parent": parent_id,
            "x": x,
            "y": y,
            "width": width,
            "height": height,
            "props": props
        }
    })
    return rid

def add_text(name, parent_id, x, y, text, size=14, fill="#0f172a", bold=False, font="Inter"):
    global current_id
    current_id += 1
    tid = current_id
    props = {
        "fontSize": size,
        "fontFamily": font,
        "fill": fill
    }
    if bold:
        props["fontStyle"] = "Bold"
    commands.append({
        "command": "text.create",
        "params": {
            "name": name,
            "parent": parent_id,
            "x": x,
            "y": y,
            "text": str(text),
            "props": props
        }
    })
    return tid

def add_badge(parent_id, x, y, text, fill="#e0f2fe", text_color="#0369a1", stroke="#bae6fd", width=130, height=26):
    add_rect("badge_bg", parent_id, x, y, width, height, fill=fill, radius=13, stroke=stroke, stroke_w=1)
    add_text("badge_txt", parent_id, x + 10, y + 5, text, size=11, fill=text_color, bold=True)

def add_btn(name, parent_id, x, y, width, height, text, bg="#0284c7", fg="#ffffff", radius=8, stroke=None):
    btn_id = add_rect(name, parent_id, x, y, width, height, fill=bg, radius=radius, stroke=stroke)
    approx_w = len(text) * 7
    tx = x + max(12, (width - approx_w) // 2)
    ty = y + (height // 2) - 8
    add_text(f"{name}_txt", parent_id, tx, ty, text, size=13, fill=fg, bold=True)
    return btn_id

def add_input(name, parent_id, x, y, width, height, placeholder, label=None):
    if label:
        add_text(f"{name}_lbl", parent_id, x, y - 20, label, size=12, fill="#334155", bold=True)
    box_id = add_rect(f"{name}_box", parent_id, x, y, width, height, fill="#ffffff", radius=8, stroke="#cbd5e1", stroke_w=1)
    add_text(f"{name}_ph", parent_id, x + 12, y + (height // 2) - 7, placeholder, size=13, fill="#64748b")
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

def add_public_navbar(parent_id, active_nav="Beranda"):
    add_rect("nav_bg", parent_id, 0, 0, 1440, 72, fill="#ffffff", radius=0, stroke="#e2e8f0")
    add_rect("brand_box", parent_id, 64, 17, 38, 38, fill="#0d233a", radius=9, stroke="#38bdf8", stroke_w=1)
    add_text("brand_sc", parent_id, 73, 27, "SC", size=15, fill="#38bdf8", bold=True)
    add_text("brand_sercomp", parent_id, 112, 20, "SerComp", size=18, fill="#0f172a", bold=True)
    add_text("brand_sub", parent_id, 112, 42, "HARDWARE & SERVICE HUB", size=9, fill="#64748b", bold=True)
    
    menus = [
        ("Beranda", 380),
        ("Layanan & Estimasi", 470),
        ("Alur Transparan", 640),
        ("Garansi 90 Hari", 790)
    ]
    for mtext, mx in menus:
        is_active = (mtext == active_nav)
        color = "#0284c7" if is_active else "#475569"
        add_text(f"nav_{mtext}", parent_id, mx, 26, mtext, size=14, fill=color, bold=is_active)
        
    btn_lacak = add_btn("btn_lacak_top", parent_id, 1080, 18, 120, 36, "Lacak Tiket", bg="#ffffff", fg="#0284c7", stroke="#0284c7")
    btn_reservasi = add_btn("btn_reservasi_top", parent_id, 1216, 18, 160, 36, "Reservasi Servis", bg="#0284c7", fg="#ffffff")
    return btn_lacak, btn_reservasi

def add_admin_sidebar(parent_id, active_item="Dashboard Eksekutif", role="admin"):
    add_rect("sidebar_bg", parent_id, 0, 0, 260, 960, fill="#ffffff", radius=0, stroke="#e2e8f0")
    add_rect("brand_box", parent_id, 24, 20, 38, 38, fill="#0d233a", radius=9, stroke="#38bdf8", stroke_w=1)
    add_text("brand_sc", parent_id, 33, 30, "SC", size=15, fill="#38bdf8", bold=True)
    add_text("brand_sercomp", parent_id, 72, 22, "SerComp", size=18, fill="#0f172a", bold=True)
    subtitle = "WORKSHOP ADMIN & MANAGER" if role == "admin" else "MEJA KERJA TEKNISI"
    add_text("brand_sub", parent_id, 72, 44, subtitle, size=8, fill="#64748b", bold=True)
    
    category = "MENU ADMINISTRASI & BISNIS" if role == "admin" else "MENU OPERASIONAL TEKNISI"
    add_text("menu_cat", parent_id, 24, 84, category, size=10, fill="#94a3b8", bold=True)
    
    if role == "admin":
        items = [
            ("Dashboard Eksekutif", 110),
            ("Estimasi & Persetujuan", 154),
            ("Daftar Servis Unit", 198),
            ("Kasir & Serah Terima", 242),
            ("Pelanggan & CRM", 286),
            ("Stok Suku Cadang", 346),
            ("Faktur Invoice A4", 390)
        ]
        add_text("sub_cat", parent_id, 24, 328, "INVENTORI & ANALITIK", size=10, fill="#94a3b8", bold=True)
    else:
        items = [
            ("Dashboard Teknisi", 110),
            ("Meja Kerja Diagnosa", 154),
            ("Antrean Servis Unit", 198),
            ("Cek Stok Suku Cadang", 258)
        ]
        add_text("sub_cat", parent_id, 24, 240, "OPERASIONAL WORKSHOP", size=10, fill="#94a3b8", bold=True)

    nav_btns = {}
    for label, iy in items:
        is_active = (label == active_item)
        if is_active:
            btn = add_rect(f"nav_{label}", parent_id, 16, iy, 228, 38, fill="#e0f2fe", radius=8, stroke="#bae6fd")
            add_text(f"nav_txt_{label}", parent_id, 32, iy + 11, label, size=13, fill="#0284c7", bold=True)
        else:
            btn = add_rect(f"nav_{label}", parent_id, 16, iy, 228, 38, fill="#ffffff", radius=8, stroke=None)
            add_text(f"nav_txt_{label}", parent_id, 32, iy + 11, label, size=13, fill="#475569", bold=False)
        nav_btns[label] = btn
        
    add_rect("user_card", parent_id, 16, 836, 228, 56, fill="#f8fafc", radius=8, stroke="#e2e8f0")
    add_rect("user_avatar", parent_id, 26, 846, 36, 36, fill="#0284c7", radius=18, stroke=None)
    add_text("user_av_txt", parent_id, 39, 856, "A" if role == "admin" else "B", size=14, fill="#ffffff", bold=True)
    u_name = "Admin SerComp" if role == "admin" else "Budi Santoso"
    u_role = "Workshop Manager" if role == "admin" else "Teknisi Senior (TEK-01)"
    add_text("user_name", parent_id, 70, 846, u_name, size=12, fill="#0f172a", bold=True)
    add_text("user_sub", parent_id, 70, 866, u_role, size=10, fill="#64748b")
    
    btn_logout = add_rect("btn_logout", parent_id, 16, 902, 228, 36, fill="#fee2e2", radius=8, stroke="#fecaca")
    add_text("logout_txt", parent_id, 86, 912, "Keluar Sistem", size=12, fill="#991b1b", bold=True)
    nav_btns["Logout"] = btn_logout
    return nav_btns

def add_admin_topbar(parent_id, title, subtitle, date_str="21 November 2026"):
    add_text("hdr_title", parent_id, 288, 28, title, size=22, fill="#0f172a", bold=True)
    add_text("hdr_subtitle", parent_id, 288, 56, subtitle, size=13, fill="#64748b")
    add_rect("date_pill", parent_id, 1260, 30, 150, 32, fill="#ffffff", radius=6, stroke="#e2e8f0")
    add_text("date_txt", parent_id, 1276, 38, date_str, size=11, fill="#475569", bold=True)

print("Constructing 14 Authentic SerComp Views...")

# ==========================================
# 1. 01_Landing_Page (x=0, y=0)
# ==========================================
f1 = add_frame("01_Landing_Page", 0, 0, 1440, 960)
f1_lacak, f1_res = add_public_navbar(f1, "Beranda")

# Trust Badge
add_rect("trust_badge", f1, 460, 96, 520, 32, fill="#ffffff", radius=16, stroke="#e2e8f0")
add_text("trust_txt", f1, 490, 104, "Standar Servis Teruji  •  Estimasi di Muka  •  Garansi 90 Hari", size=12, fill="#0284c7", bold=True)

# Main Heading
add_text("h1_1", f1, 330, 144, "Servis Laptop & PC Desktop Transparan.", size=36, fill="#0f172a", bold=True)
add_text("h1_2", f1, 410, 192, "Estimasi Terkunci Sebelum Dibongkar.", size=36, fill="#0284c7", bold=True)

# Subtitle
add_text("sub_hero", f1, 260, 244, "Pemeriksaan fisik langsung di meja kerja workshop. Konsumen menyetujui rincian biaya di muka sebelum", size=14, fill="#475569")
add_text("sub_hero2", f1, 320, 266, "suku cadang diganti, lengkap dengan dokumentasi foto purnajual dan masa uji kepuasan 24 jam.", size=14, fill="#475569")

# CTAs
btn_f1_res = add_btn("btn_hero_res", f1, 490, 304, 210, 48, "Reservasi Servis Baru", bg="#0284c7", fg="#ffffff", radius=10)
btn_f1_lacak = add_btn("btn_hero_lacak", f1, 720, 304, 210, 48, "Lacak Status Tiket", bg="#ffffff", fg="#0f172a", radius=10, stroke="#cbd5e1")

# 3 Guarantees
add_text("g1", f1, 400, 370, "🔒 Biaya Terkunci di Muka", size=12, fill="#0f172a", bold=True)
add_text("g2", f1, 620, 370, "🛡️ Garansi 90 Hari Penuh", size=12, fill="#166534", bold=True)
add_text("g3", f1, 840, 370, "📁 Privasi Storage 100% Aman", size=12, fill="#0369a1", bold=True)

# Live Browser Mockup Frame
add_rect("mock_win", f1, 140, 404, 1160, 520, fill="#ffffff", radius=16, stroke="#cbd5e1")
add_rect("win_bar", f1, 140, 404, 1160, 44, fill="#0d233a", radius=0)
add_rect("dot_r", f1, 160, 420, 12, 12, fill="#ef4444", radius=6, stroke=None)
add_rect("dot_y", f1, 180, 420, 12, 12, fill="#eab308", radius=6, stroke=None)
add_rect("dot_g", f1, 200, 420, 12, 12, fill="#22c55e", radius=6, stroke=None)
add_text("url_txt", f1, 230, 418, "sercomp.id/portal/ticket/SC-2026-9042", size=12, fill="#94a3b8", font="Inter")
add_badge(f1, 1080, 412, "LIVE TRACKING WORKSHOP", fill="#dcfce7", text_color="#166534", stroke="#86efac", width=180, height=26)

# Inside Mockup Content
add_rect("mock_head", f1, 170, 470, 1100, 70, fill="#f8fafc", radius=10, stroke="#e2e8f0")
add_text("t_num", f1, 190, 485, "Nomor Tiket: #SC-2026-9042", size=16, fill="#0284c7", bold=True)
add_text("t_meta", f1, 190, 510, "Perangkat: Laptop Asus ROG Strix G15  •  Pelanggan: Hendra Wijaya", size=12, fill="#64748b")
add_badge(f1, 1040, 485, "Menunggu Pemeriksaan", fill="#fef3c7", text_color="#92400e", stroke="#fde68a", width=170, height=28)

# 7 Step Preview in Mockup
steps = ["1. Booking", "2. Workshop", "3. Approval", "4. Bayar QRIS", "5. Reparasi", "6. Selesai", "7. Garansi"]
sx = 190
for i, s in enumerate(steps):
    color = "#166534" if i == 0 else ("#0284c7" if i == 1 else "#94a3b8")
    bg_step = "#dcfce7" if i == 0 else ("#e0f2fe" if i == 1 else "#f1f5f9")
    add_rect(f"s_node_{i}", f1, sx + 25, 560, 32, 32, fill=bg_step, radius=16, stroke=color)
    add_text(f"s_num_{i}", f1, sx + 37, 568, str(i + 1), size=12, fill=color, bold=True)
    add_text(f"s_lbl_{i}", f1, sx + 10, 600, s, size=11, fill="#334155", bold=(i <= 1))
    if i < 6:
        add_rect(f"s_line_{i}", f1, sx + 62, 575, 80, 2, fill="#cbd5e1", radius=0, stroke=None)
    sx += 145

# Mockup Lower Cards
add_rect("mock_box1", f1, 170, 640, 530, 240, fill="#ffffff", radius=10, stroke="#e2e8f0")
add_text("box1_t", f1, 190, 660, "Rincian Keluhan Pelanggan", size=14, fill="#0f172a", bold=True)
add_text("box1_c1", f1, 190, 690, "Kronologi: Layar tiba-tiba freeze lalu blank saat render 3D,", size=12, fill="#475569")
add_text("box1_c2", f1, 190, 712, "kipas pendingin berputar sangat kencang dan berbunyi berdecit kasar.", size=12, fill="#475569")
add_rect("box1_ph", f1, 190, 746, 490, 110, fill="#f8fafc", radius=6, stroke="#cbd5e1")
add_text("box1_pht", f1, 330, 792, "📸 Foto Fisik Unit Saat Masuk Workshop", size=12, fill="#64748b")

add_rect("mock_box2", f1, 740, 640, 530, 240, fill="#ffffff", radius=10, stroke="#e2e8f0")
add_text("box2_t", f1, 760, 660, "Estimasi & Hasil Diagnosa Meja Kerja", size=14, fill="#0f172a", bold=True)
add_text("box2_st", f1, 760, 690, "Status Meja Kerja: Sedang diperiksa oleh Teknisi Senior (TEK-01)", size=12, fill="#0284c7")
add_rect("box2_alert", f1, 760, 720, 490, 70, fill="#fef3c7", radius=8, stroke="#fde68a")
add_text("box2_al1", f1, 780, 735, "⚠️ Biaya Masih Terkunci (Rp 0)", size=13, fill="#92400e", bold=True)
add_text("box2_al2", f1, 780, 758, "Rincian estimasi part & jasa akan tampil setelah diagnosa selesai.", size=11, fill="#78350f")
btn_f1_mock_sim = add_btn("btn_mock_sim", f1, 760, 810, 490, 44, "Simulasi: Lihat State Lembar Approval Biaya ->", bg="#0284c7", fg="#ffffff")

# ==========================================
# 2. 02_Booking_Form (x=1600, y=0)
# ==========================================
f2 = add_frame("02_Booking_Form", 1600, 0, 1440, 960)
f2_lacak, f2_res = add_public_navbar(f2, "Layanan & Estimasi")

add_text("f2_bc", f2, 120, 90, "Beranda  /  Reservasi Servis Baru", size=12, fill="#64748b")
add_text("f2_title", f2, 120, 116, "Formulir Reservasi Servis Unit", size=24, fill="#0f172a", bold=True)
add_text("f2_sub", f2, 120, 146, "Daftarkan kendala unit Anda untuk mendapatkan nomor resi pelacakan dan estimasi di meja kerja workshop.", size=13, fill="#64748b")
add_badge(f2, 1120, 116, "Respon Awal < 15 Menit", fill="#e0f2fe", text_color="#0369a1", stroke="#bae6fd", width=170, height=28)

# Left Column: Main Form (w=760, h=720)
add_rect("f2_card_l", f2, 120, 180, 760, 740, fill="#ffffff", radius=14, stroke="#e2e8f0")
add_text("f2_cl_t", f2, 144, 204, "Rincian Reservasi Unit", size=16, fill="#0f172a", bold=True)
add_text("f2_cl_s", f2, 144, 226, "Data ini menjadi acuan pemeriksaan fisik awal teknisi di meja kerja.", size=12, fill="#64748b")
add_badge(f2, 720, 204, "Langkah 1 dari 2", fill="#f1f5f9", text_color="#475569", stroke="#cbd5e1", width=120, height=26)

# Step 1: Device Cards
add_text("f2_s1", f2, 144, 260, "1. JENIS PERANGKAT", size=11, fill="#0284c7", bold=True)
add_rect("dev_c1", f2, 144, 280, 340, 76, fill="#f0f9ff", radius=8, stroke="#0284c7", stroke_w=2)
add_text("dev_c1_t", f2, 164, 298, "💻 Laptop / Notebook", size=14, fill="#0284c7", bold=True)
add_text("dev_c1_s", f2, 164, 320, "Asus, Lenovo, Acer, HP, Dell, MSI, ThinkPad", size=11, fill="#64748b")

add_rect("dev_c2", f2, 500, 280, 340, 76, fill="#ffffff", radius=8, stroke="#cbd5e1", stroke_w=1)
add_text("dev_c2_t", f2, 520, 298, "🖥️ PC Desktop / AIO / Tower", size=14, fill="#334155", bold=True)
add_text("dev_c2_s", f2, 520, 320, "Custom Gaming/Editing, All-In-One, Mini PC", size=11, fill="#64748b")

# Step 2: Brand & Model
add_input("brand", f2, 144, 396, 340, 42, "Asus ROG", "Merek / Brand *")
add_input("model", f2, 500, 396, 340, 42, "Strix G15 G513RM", "Model / Seri Perangkat *")

# Step 3: Issue Description
add_input("issue", f2, 144, 480, 696, 56, "Layar tiba-tiba freeze lalu blank saat rendering 3D, kipas berputar kencang berdecit.", "2. Uraian Gejala Kerusakan *")

# Step 4: Attachment
add_text("att_lbl", f2, 144, 554, "Foto Fisik / Tampilan Layar Error (Opsional)", size=12, fill="#334155", bold=True)
add_rect("att_box", f2, 144, 574, 696, 46, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("att_txt", f2, 330, 588, "📁 Klik atau lepas foto unit kendala di sini (JPG, PNG)", size=12, fill="#64748b")

# Step 5: Add-ons
add_text("addon_lbl", f2, 144, 640, "3. Layanan Perawatan Tambahan (Opsional)", size=11, fill="#0284c7", bold=True)
add_rect("add_b1", f2, 144, 658, 340, 44, fill="#f8fafc", radius=6, stroke="#e2e8f0")
add_text("add_b1_t", f2, 160, 672, "☑ Deep Cleaning & Dust Removal (+Rp 50k)", size=12, fill="#0f172a", bold=True)
add_rect("add_b2", f2, 500, 658, 340, 44, fill="#f8fafc", radius=6, stroke="#e2e8f0")
add_text("add_b2_t", f2, 516, 672, "☑ Repasta Arctic MX-4 (+Rp 75k)", size=12, fill="#0f172a", bold=True)

# Step 6: Customer Info
add_input("cust_name", f2, 144, 736, 220, 40, "Hendra Wijaya", "Nama Lengkap *")
add_input("cust_phone", f2, 380, 736, 220, 40, "081234567890", "Nomor WhatsApp *")
add_input("cust_email", f2, 616, 736, 224, 40, "hendra@gmail.com", "Email")

# Submit Button
btn_f2_submit = add_btn("btn_f2_submit", f2, 144, 850, 696, 48, "Terbitkan Tiket & Dapatkan Nomor Resi ->", bg="#0284c7", fg="#ffffff", radius=10)

# Right Column: Sticky Summary (w=400, h=480)
add_rect("f2_card_r", f2, 910, 180, 400, 480, fill="#ffffff", radius=14, stroke="#e2e8f0")
add_text("f2_cr_t", f2, 934, 204, "Ringkasan Estimasi", size=16, fill="#0f172a", bold=True)
add_badge(f2, 1180, 200, "Pra-Diagnosa", fill="#e0f2fe", text_color="#0369a1", stroke="#bae6fd", width=110, height=26)

sum_items = [
    ("Perangkat:", "Laptop / Notebook"),
    ("Merek / Seri:", "Asus ROG Strix G15"),
    ("Pelanggan:", "Hendra Wijaya"),
    ("Metode Penyerahan:", "Diantar Sendiri")
]
sy = 244
for k, v in sum_items:
    add_text(f"sum_k_{k}", f2, 934, sy, k, size=13, fill="#64748b")
    add_text(f"sum_v_{k}", f2, 1140, sy, v, size=13, fill="#0f172a", bold=True)
    sy += 26

add_rect("sum_div", f2, 934, 360, 350, 1, fill="#e2e8f0", radius=0)
add_text("c1_k", f2, 934, 380, "Biaya Pemeriksaan Awal:", size=13, fill="#64748b")
add_text("c1_v", f2, 1210, 380, "Rp 0", size=13, fill="#166534", bold=True)
add_text("c2_k", f2, 934, 406, "Add-on Dipilih (Cleaning):", size=13, fill="#64748b")
add_text("c2_v", f2, 1170, 406, "Rp 50.000", size=13, fill="#0f172a")

add_rect("sum_total_box", f2, 934, 440, 350, 50, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("tot_lbl", f2, 950, 456, "Total Estimasi Awal:", size=13, fill="#0f172a", bold=True)
add_text("tot_val", f2, 1160, 454, "Rp 50.000", size=18, fill="#0284c7", bold=True)

# Trust Card below summary
add_rect("f2_trust", f2, 910, 680, 400, 240, fill="#ffffff", radius=14, stroke="#e2e8f0")
add_text("tr_t", f2, 934, 704, "🛡️ Komitmen Servis SerComp", size=15, fill="#0f172a", bold=True)
add_text("tr_1", f2, 934, 736, "✓ Biaya Terkunci: Tidak ada penambahan biaya tanpa approval.", size=12, fill="#475569")
add_text("tr_2", f2, 934, 764, "✓ Dual Evidence: Wajib foto part lama dan foto uji suhu normal.", size=12, fill="#475569")
add_text("tr_3", f2, 934, 792, "✓ Garansi 90 Hari: Penggantian suku cadang digaransi resmi.", size=12, fill="#475569")
add_text("tr_4", f2, 934, 820, "✓ SLA Toleransi Uji 24 Jam: Hak konsumen uji kestabilan unit.", size=12, fill="#475569")

# ==========================================
# 3. 03_Tracking_Portal_Triage (x=3200, y=0)
# ==========================================
f3 = add_frame("03_Tracking_Portal_Triage", 3200, 0, 1440, 960)
f3_lacak, f3_res = add_public_navbar(f3, "Lacak Tiket")

# Header Bar Ticket
add_rect("f3_hbar", f3, 80, 90, 1280, 80, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f3_tnum", f3, 110, 108, "Nomor Resi Tiket: #SC-2026-9042", size=20, fill="#0284c7", bold=True)
add_text("f3_tmeta", f3, 110, 138, "Perangkat: Laptop Asus ROG Strix G15  •  Pelanggan: Hendra Wijaya (081234567890)", size=13, fill="#64748b")
add_badge(f3, 1110, 106, "Menunggu Pemeriksaan", fill="#fef3c7", text_color="#92400e", stroke="#fde68a", width=180, height=30)
btn_f3_copy = add_btn("btn_copy3", f3, 1000, 106, 90, 30, "Salin Resi", bg="#f1f5f9", fg="#475569", radius=6)

# 7-Step Stepper
add_rect("f3_step_box", f3, 80, 186, 1280, 90, fill="#ffffff", radius=12, stroke="#e2e8f0")
sx = 130
for i, s in enumerate(steps):
    color = "#166534" if i == 0 else ("#0284c7" if i == 1 else "#94a3b8")
    bg_step = "#dcfce7" if i == 0 else ("#e0f2fe" if i == 1 else "#f1f5f9")
    add_rect(f"f3_sn_{i}", f3, sx + 25, 202, 34, 34, fill=bg_step, radius=17, stroke=color)
    add_text(f"f3_snum_{i}", f3, sx + 37, 211, str(i + 1), size=13, fill=color, bold=True)
    add_text(f"f3_slbl_{i}", f3, sx + 10, 246, s, size=11, fill="#334155", bold=(i <= 1))
    if i < 6:
        add_rect(f"f3_sline_{i}", f3, sx + 64, 218, 96, 2, fill="#cbd5e1", radius=0)
    sx += 160

# Main Triage Body
add_rect("f3_body_l", f3, 80, 292, 800, 620, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f3_bl_t", f3, 110, 318, "Status Unit di Meja Kerja Workshop", size=18, fill="#0f172a", bold=True)
add_rect("f3_alert", f3, 110, 350, 740, 70, fill="#f0f9ff", radius=8, stroke="#bae6fd")
add_text("f3_al1", f3, 130, 366, "ℹ️ Unit Telah Diterima Meja Workshop", size=14, fill="#0369a1", bold=True)
add_text("f3_al2", f3, 130, 390, "Teknisi sedang melakukan diagnosa fisik multitester & pembongkaran awal untuk identifikasi kerusakan.", size=12, fill="#075985")

add_text("f3_k1", f3, 110, 444, "Uraian Keluhan Konsumen:", size=13, fill="#334155", bold=True)
add_text("f3_v1", f3, 110, 468, "\"Layar tiba-tiba freeze lalu blank saat rendering 3D, kipas berputar sangat kencang dan berdecit kasar.\"", size=13, fill="#475569")

add_text("f3_k2", f3, 110, 510, "Foto Fisik Saat Penyerahan Unit:", size=13, fill="#334155", bold=True)
add_rect("f3_img1", f3, 110, 534, 350, 200, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("f3_img1_t", f3, 200, 624, "📷 Tampak Depan Laptop", size=13, fill="#64748b")
add_rect("f3_img2", f3, 480, 534, 350, 200, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("f3_img2_t", f3, 560, 624, "📷 Tampak Label Serial Number", size=13, fill="#64748b")

btn_f3_sim_next = add_btn("btn_f3_next", f3, 110, 770, 720, 46, "Simulasi Lanjutan: Buka Lembar Persetujuan Biaya (Step 3) ->", bg="#0284c7", fg="#ffffff")

# Right Column: SLA & Workshop Info
add_rect("f3_body_r", f3, 900, 292, 460, 620, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f3_br_t", f3, 924, 318, "Otomasi SLA & Purna Jual", size=16, fill="#0f172a", bold=True)

add_rect("f3_sla_box", f3, 924, 350, 410, 110, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("sla_b_t", f3, 944, 370, "⏱️ SLA Auto-Close 24 Jam", size=14, fill="#0f172a", bold=True)
add_text("sla_b_st", f3, 944, 394, "Status: Menunggu Selesai Servis", size=12, fill="#eab308", bold=True)
add_text("sla_b_d", f3, 944, 418, "Masa toleransi uji 24 jam diaktifkan setelah unit diserahkan kurir.", size=11, fill="#64748b")

add_text("tek_pj_t", f3, 924, 484, "Teknisi Penanggung Jawab:", size=13, fill="#334155", bold=True)
add_rect("tek_card", f3, 924, 508, 410, 76, fill="#f0f9ff", radius=8, stroke="#bae6fd")
add_text("tek_name", f3, 944, 526, "Budi Santoso (TEK-2026-01)", size=14, fill="#0284c7", bold=True)
add_text("tek_spec", f3, 944, 550, "Spesialis: Hardware & Motherboard Level 3", size=12, fill="#64748b")

add_rect("f3_help_box", f3, 924, 610, 410, 160, fill="#ffffff", radius=8, stroke="#e2e8f0")
add_text("help_t", f3, 944, 630, "Butuh Bantuan Langsung?", size=14, fill="#0f172a", bold=True)
add_text("help_d", f3, 944, 656, "Hubungi Workshop SerComp melalui WhatsApp:", size=12, fill="#64748b")
add_btn("btn_wa_help", f3, 944, 690, 370, 40, "💬 Chat WhatsApp Admin Workshop", bg="#22c55e", fg="#ffffff")

# ==========================================
# 4. 04_Tracking_Portal_Approval (x=4800, y=0)
# ==========================================
f4 = add_frame("04_Tracking_Portal_Approval", 4800, 0, 1440, 960)
f4_lacak, f4_res = add_public_navbar(f4, "Lacak Tiket")

add_rect("f4_hbar", f4, 80, 90, 1280, 80, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f4_tnum", f4, 110, 108, "Nomor Resi Tiket: #SC-2026-9042", size=20, fill="#0284c7", bold=True)
add_text("f4_tmeta", f4, 110, 138, "Perangkat: Laptop Asus ROG Strix G15  •  Pelanggan: Hendra Wijaya", size=13, fill="#64748b")
add_badge(f4, 1110, 106, "Approval Biaya", fill="#fef3c7", text_color="#92400e", stroke="#fde68a", width=170, height=30)

# Stepper (Step 1-2 Done, Step 3 Active)
add_rect("f4_step_box", f4, 80, 186, 1280, 90, fill="#ffffff", radius=12, stroke="#e2e8f0")
sx = 130
for i, s in enumerate(steps):
    color = "#166534" if i < 2 else ("#0284c7" if i == 2 else "#94a3b8")
    bg_step = "#dcfce7" if i < 2 else ("#e0f2fe" if i == 2 else "#f1f5f9")
    add_rect(f"f4_sn_{i}", f4, sx + 25, 202, 34, 34, fill=bg_step, radius=17, stroke=color)
    add_text(f"f4_snum_{i}", f4, sx + 37, 211, str(i + 1), size=13, fill=color, bold=True)
    add_text(f"f4_slbl_{i}", f4, sx + 10, 246, s, size=11, fill="#334155", bold=(i <= 2))
    if i < 6:
        add_rect(f"f4_sline_{i}", f4, sx + 64, 218, 96, 2, fill="#cbd5e1", radius=0)
    sx += 160

# Approval Left: Cost Sheet
add_rect("f4_body_l", f4, 80, 292, 840, 620, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f4_bl_t", f4, 110, 318, "Lembar Rincian Estimasi Biaya Meja Kerja", size=18, fill="#0f172a", bold=True)
add_text("f4_bl_s", f4, 110, 344, "Berdasarkan diagnosa fisik, biaya terkunci dan memerlukan otorisasi konsumen sebelum suku cadang diganti.", size=12, fill="#64748b")

# Table
add_rect("tbl_h", f4, 110, 380, 780, 36, fill="#f8fafc", radius=6, stroke="#cbd5e1")
add_text("th_item", f4, 130, 392, "Komponen Suku Cadang & Uraian Jasa", size=12, fill="#475569", bold=True)
add_text("th_qty", f4, 530, 392, "Qty", size=12, fill="#475569", bold=True)
add_text("th_cost", f4, 680, 392, "Subtotal (Rp)", size=12, fill="#475569", bold=True)

rows = [
    ("Reparasi Jalur Power Motherboard (Micro-Soldering)", "1 Jasa", "Rp 350.000"),
    ("Penggantian Modul Fan Cooler ROG Original", "1 Unit", "Rp 220.000"),
    ("Thermal Repaste High-Performance Arctic MX-4", "1 Paket", "Rp 75.000"),
]
ry = 426
for item, qty, cost in rows:
    add_rect(f"tr_{ry}", f4, 110, ry, 780, 44, fill="#ffffff", radius=0, stroke="#f1f5f9")
    add_text(f"td_i_{ry}", f4, 130, ry + 14, item, size=13, fill="#0f172a")
    add_text(f"td_q_{ry}", f4, 530, ry + 14, qty, size=13, fill="#64748b")
    add_text(f"td_c_{ry}", f4, 680, ry + 14, cost, size=13, fill="#0f172a", bold=True)
    ry += 46

add_rect("tot_box_4", f4, 110, 580, 780, 60, fill="#f0f9ff", radius=8, stroke="#bae6fd")
add_text("tb_l", f4, 130, 602, "TOTAL BIAYA REPARASI (TERKUNCI):", size=14, fill="#0369a1", bold=True)
add_text("tb_v", f4, 660, 598, "Rp 645.000", size=22, fill="#0284c7", bold=True)

# 3 Decision Buttons
btn_f4_approve = add_btn("btn_approve", f4, 110, 670, 270, 50, "✓ Setujui & Bayar QRIS (Rp 645.000)", bg="#166534", fg="#ffffff", radius=10)
btn_f4_nego = add_btn("btn_nego", f4, 390, 670, 240, 50, "💬 Ajukan Negosiasi Biaya", bg="#f59e0b", fg="#ffffff", radius=10)
btn_f4_reject = add_btn("btn_reject", f4, 640, 670, 250, 50, "✕ Tolak & Batalkan Servis", bg="#fee2e2", fg="#991b1b", radius=10, stroke="#fecaca")

# Right Column: Diagnostic Findings
add_rect("f4_body_r", f4, 940, 292, 420, 620, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f4_br_t", f4, 964, 318, "Catatan Meja Kerja Teknisi", size=16, fill="#0f172a", bold=True)

add_rect("tek_note_box", f4, 964, 350, 370, 180, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("tn_t", f4, 984, 370, "Hasil Diagnosa Fisik:", size=13, fill="#0f172a", bold=True)
add_text("tn_1", f4, 984, 396, "• Ditemukan short pada vCore GPU power rail.", size=12, fill="#475569")
add_text("tn_2", f4, 984, 422, "• Fan bearing macet karena penumpukan debu.", size=12, fill="#475569")
add_text("tn_3", f4, 984, 448, "• Thermal paste bawaan mengeras total.", size=12, fill="#475569")
add_text("tn_4", f4, 984, 480, "Rekomendasi: Ganti fan + re-solder power IC.", size=12, fill="#0284c7", bold=True)

add_rect("nego_info_box", f4, 964, 550, 370, 160, fill="#fef3c7", radius=8, stroke="#fde68a")
add_text("ni_t", f4, 984, 570, "💡 Ingin Menyesuaikan Biaya?", size=13, fill="#92400e", bold=True)
add_text("ni_d1", f4, 984, 596, "Gunakan tombol 'Ajukan Negosiasi Biaya' untuk", size=12, fill="#78350f")
add_text("ni_d2", f4, 984, 618, "meminta penyesuaian part aftermarket atau", size=12, fill="#78350f")
add_text("ni_d3", f4, 984, 640, "diskon khusus sebelum pengerjaan.", size=12, fill="#78350f")

# ==========================================
# 5. 05_Tracking_Portal_Handover (x=6400, y=0)
# ==========================================
f5 = add_frame("05_Tracking_Portal_Handover", 6400, 0, 1440, 960)
f5_lacak, f5_res = add_public_navbar(f5, "Lacak Tiket")

add_rect("f5_hbar", f5, 80, 90, 1280, 80, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f5_tnum", f5, 110, 108, "Nomor Resi Tiket: #SC-2026-9042", size=20, fill="#0284c7", bold=True)
add_text("f5_tmeta", f5, 110, 138, "Perangkat: Laptop Asus ROG Strix G15  •  Pelanggan: Hendra Wijaya", size=13, fill="#64748b")
add_badge(f5, 1100, 106, "Unit Telah Diserahkan", fill="#dcfce7", text_color="#166534", stroke="#86efac", width=180, height=30)

# Stepper (Steps 1-6 Done, Step 7 Active)
add_rect("f5_step_box", f5, 80, 186, 1280, 90, fill="#ffffff", radius=12, stroke="#e2e8f0")
sx = 130
for i, s in enumerate(steps):
    color = "#166534" if i < 6 else "#0284c7"
    bg_step = "#dcfce7" if i < 6 else "#e0f2fe"
    add_rect(f"f5_sn_{i}", f5, sx + 25, 202, 34, 34, fill=bg_step, radius=17, stroke=color)
    add_text(f"f5_snum_{i}", f5, sx + 37, 211, str(i + 1), size=13, fill=color, bold=True)
    add_text(f"f5_slbl_{i}", f5, sx + 10, 246, s, size=11, fill="#334155", bold=True)
    if i < 6:
        add_rect(f"f5_sline_{i}", f5, sx + 64, 218, 96, 2, fill="#166534", radius=0)
    sx += 160

# Handover Green Banner
add_rect("f5_succ_banner", f5, 80, 292, 1280, 100, fill="#dcfce7", radius=12, stroke="#86efac")
add_text("sb_t", f5, 120, 316, "✓ Unit Telah Diserahkan Oleh Kurir & Diterima Konsumen!", size=18, fill="#166534", bold=True)
add_text("sb_d", f5, 120, 348, "Sisa waktu toleransi uji: 23:59:59. Jika tidak ada keluhan, sistem otomatis menutup tiket dan mengaktifkan e-Warranty.", size=13, fill="#14532d")
btn_f5_confirm = add_btn("btn_confirm_close", f5, 1010, 318, 320, 48, "Konfirmasi Terima & Buka Invoice ->", bg="#166534", fg="#ffffff", radius=8)

# Dual-Evidence Photos Display
add_rect("f5_body_l", f5, 80, 412, 840, 500, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("de_t", f5, 110, 436, "Dokumentasi Dual Evidence Purna Jual SerComp", size=18, fill="#0f172a", bold=True)

add_rect("de_box1", f5, 110, 474, 380, 280, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("de_b1_t", f5, 130, 494, "📸 Bukti 1: Running Test Suhu Normal", size=13, fill="#0f172a", bold=True)
add_text("de_b1_d", f5, 130, 520, "CPU: 68°C  •  GPU: 71°C saat FurMark Stress Test 30 menit.", size=11, fill="#166534")

add_rect("de_box2", f5, 510, 474, 380, 280, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("de_b2_t", f5, 530, 494, "📸 Bukti 2: Fisik Komponen Lama Diganti", size=13, fill="#0f172a", bold=True)
add_text("de_b2_d", f5, 530, 520, "Modul Fan ROG lama macet & kapasitor power IC diganti.", size=11, fill="#64748b")

# Right Column: e-Warranty Active Card
add_rect("f5_body_r", f5, 940, 412, 420, 500, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("ew_t", f5, 964, 436, "Sertifikat Digital e-Warranty", size=16, fill="#0f172a", bold=True)
add_rect("ew_badge_box", f5, 964, 474, 370, 200, fill="#0d233a", radius=10, stroke="#38bdf8")
add_text("ew_brand", f5, 984, 496, "SERCOMP E-WARRANTY 90 HARI", size=13, fill="#38bdf8", bold=True)
add_text("ew_no", f5, 984, 526, "KODE: WAR-SC-2026-9042", size=14, fill="#ffffff", bold=True)
add_text("ew_period", f5, 984, 556, "Masa Berlaku: 21 Nov 2026 s/d 19 Feb 2027", size=12, fill="#94a3b8")
add_text("ew_cov", f5, 984, 586, "Cakupan: Sparepart Fan & Jalur IC Motherboard", size=12, fill="#86efac")

# ==========================================
# 6. 06_Technician_Login (x=0, y=1100)
# ==========================================
f6 = add_frame("06_Technician_Login", 0, 1100, 1440, 960)

# Academic Prototype Demo Top Bar
add_rect("demo_bar", f6, 0, 0, 1440, 40, fill="#0d233a", radius=0)
add_badge(f6, 40, 7, "PROTOTIPE AKADEMIK", fill="#fef3c7", text_color="#92400e", stroke="#fde68a", width=150, height=26)
add_text("demo_txt", f6, 210, 12, "Rintisan Bisnis Digital & Proyek Sistem Informasi 2", size=12, fill="#94a3b8")
btn_f6_pub = add_btn("btn_to_pub", f6, 1200, 5, 190, 30, "<- Kembali ke Web Publik", bg="#1e293b", fg="#ffffff", radius=6)

# Center Login Card (w=460, h=620)
add_rect("login_card", f6, 490, 160, 460, 640, fill="#ffffff", radius=16, stroke="#cbd5e1")
add_rect("l_brand_box", f6, 680, 200, 48, 48, fill="#0d233a", radius=12, stroke="#38bdf8", stroke_w=1)
add_text("l_sc", f6, 692, 214, "SC", size=18, fill="#38bdf8", bold=True)
add_text("l_title", f6, 560, 270, "Login Staf Workshop & Teknisi", size=20, fill="#0f172a", bold=True)
add_text("l_sub", f6, 520, 302, "Masuk menggunakan akun staf workshop untuk membuka meja kerja.", size=12, fill="#64748b")

# Role Selection Tabs
add_rect("role_tabs", f6, 530, 340, 380, 44, fill="#f1f5f9", radius=8)
btn_tab_adm = add_btn("btn_tab_adm", f6, 534, 344, 184, 36, "Admin Workshop", bg="#ffffff", fg="#0284c7", radius=6)
btn_tab_tek = add_btn("btn_tab_tek", f6, 722, 344, 188, 36, "Teknisi Perbaikan", bg="#f1f5f9", fg="#64748b", radius=6)

# Inputs
add_input("l_email", f6, 530, 430, 380, 44, "admin@sercomp.id", "Email / Kode Teknisi *")
add_input("l_pass", f6, 530, 514, 380, 44, "••••••••••••", "Kata Sandi *")

# Submit Button
btn_f6_login_adm = add_btn("btn_login_adm", f6, 530, 580, 380, 46, "Masuk sebagai Admin ->", bg="#0284c7", fg="#ffffff", radius=8)
btn_f6_login_tek = add_btn("btn_login_tek", f6, 530, 636, 380, 46, "Masuk sebagai Teknisi ->", bg="#166534", fg="#ffffff", radius=8)

# Quick Autofill Demo Credentials
add_rect("quick_cred", f6, 530, 700, 380, 74, fill="#f8fafc", radius=8, stroke="#e2e8f0")
add_text("qc_t", f6, 546, 712, "🔑 Kredensial Demo Cepat:", size=11, fill="#64748b", bold=True)
add_text("qc_1", f6, 546, 730, "• Admin: admin@sercomp.id (admin123)", size=11, fill="#0284c7")
add_text("qc_2", f6, 546, 748, "• Teknisi: TEK-2026-01 / budi@sercomp.id (teknisi123)", size=11, fill="#166534")

# ==========================================
# 7. 07_Admin_Dashboard_KPI (x=1600, y=1100)
# ==========================================
f7 = add_frame("07_Admin_Dashboard_KPI", 1600, 1100, 1440, 960)
f7_side = add_admin_sidebar(f7, "Dashboard Eksekutif", "admin")
add_admin_topbar(f7, "Dashboard KPI & Ringkasan Workshop", "Monitoring indikator performa perbaikan, kepatuhan SLA 1x24 jam, dan omzet bengkel.")

# Top Alert Nego
add_rect("alert_nego", f7, 288, 96, 1120, 60, fill="#fef3c7", radius=10, stroke="#fde68a")
add_text("an_t", f7, 310, 110, "⚠️ Perhatian Admin: 1 Pelanggan Mengajukan Negosiasi Biaya!", size=14, fill="#92400e", bold=True)
add_text("an_d", f7, 310, 132, "Pelanggan Hendra Wijaya (#SC-2026-9042) meminta penyesuaian biaya jasa fan cooler.", size=12, fill="#78350f")
btn_f7_nego = add_btn("btn_tinjau_nego", f7, 1220, 108, 170, 36, "Tinjau Permintaan ->", bg="#f59e0b", fg="#ffffff", radius=6)

# CRM Summary Bar
add_rect("crm_bar", f7, 288, 170, 1120, 54, fill="#ffffff", radius=10, stroke="#e2e8f0")
add_text("cb_t", f7, 310, 188, "📊 Database CRM:", size=13, fill="#0f172a", bold=True)
add_badge(f7, 440, 184, "Setia: 8", fill="#dcfce7", text_color="#166534", stroke="#86efac", width=80, height=26)
add_badge(f7, 530, 184, "Aktif: 14", fill="#e0f2fe", text_color="#0369a1", stroke="#bae6fd", width=80, height=26)
add_badge(f7, 620, 184, "Prospek: 6", fill="#fef3c7", text_color="#92400e", stroke="#fde68a", width=90, height=26)
btn_f7_crm = add_btn("btn_buka_crm", f7, 1240, 180, 150, 34, "Buka CRM BI ->", bg="#0284c7", fg="#ffffff", radius=6)

# 4 KPI Cards
kpis_adm = [
    ("TOTAL ANTREAN UNIT", "24", "Unit di Database", "#0284c7", "#e0f2fe"),
    ("SEDANG DIKERJAKAN", "5", "Unit Lunas QRIS", "#166534", "#dcfce7"),
    ("MENUNGGU APPROVAL", "3", "Unit Butuh Keputusan", "#eab308", "#fef3c7"),
    ("KEPATUHAN SLA", "98.1%", "SLA 24 Jam Purna Jual", "#0284c7", "#e0f2fe")
]
kx = 288
for title, val, sub, col, bg_pill in kpis_adm:
    add_rect(f"kpi_{kx}", f7, kx, 240, 265, 110, fill="#ffffff", radius=12, stroke="#e2e8f0")
    add_text(f"kpi_t_{kx}", f7, kx + 18, 258, title, size=11, fill="#64748b", bold=True)
    add_text(f"kpi_v_{kx}", f7, kx + 18, 282, val, size=28, fill=col, bold=True)
    add_text(f"kpi_s_{kx}", f7, kx + 18, 322, sub, size=11, fill="#475569")
    kx += 285

# Middle Section
add_rect("f7_sla_box", f7, 288, 370, 545, 260, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f7_sl_t", f7, 310, 392, "Kepatuhan SLA Operasional Workshop", size=16, fill="#0f172a", bold=True)

sla_bars = [
    ("SLA 1: Diagnosa Meja Kerja (< 4 Jam)", "98.5%", "#0284c7"),
    ("SLA 2: Pengerjaan Reparasi Pasca-Paid (< 24 Jam)", "100%", "#166534"),
    ("SLA 3: Running Test & Quality Check (< 2 Jam)", "96.0%", "#0284c7")
]
by = 430
for lbl, pct, col in sla_bars:
    add_text(f"bl_{by}", f7, 310, by, lbl, size=12, fill="#334155")
    add_text(f"bp_{by}", f7, 780, by, pct, size=12, fill=col, bold=True)
    add_rect(f"bg_b_{by}", f7, 310, by + 18, 500, 8, fill="#f1f5f9", radius=4, stroke=None)
    add_rect(f"fg_b_{by}", f7, 310, by + 18, 480, 8, fill=col, radius=4, stroke=None)
    by += 48

add_rect("f7_csat_box", f7, 853, 370, 555, 260, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f7_cs_t", f7, 875, 392, "Unit Prioritas Butuh Tindakan Admin", size=16, fill="#0f172a", bold=True)
add_rect("prio_card", f7, 875, 426, 510, 110, fill="#fef3c7", radius=8, stroke="#fde68a")
add_text("pc_t", f7, 895, 442, "TIKET: #SC-2026-9042 (Hendra Wijaya)", size=14, fill="#92400e", bold=True)
add_text("pc_d", f7, 895, 466, "Laptop Asus ROG Strix G15 - Menunggu resolusi negosiasi biaya fan cooler.", size=12, fill="#78350f")
btn_f7_open_prio = add_btn("btn_open_prio", f7, 895, 492, 190, 32, "Buka di Meja Kerja ->", bg="#0284c7", fg="#ffffff", radius=6)

# ==========================================
# 8. 08_Technician_Dashboard (x=3200, y=1100)
# ==========================================
f8 = add_frame("08_Technician_Dashboard", 3200, 1100, 1440, 960)
f8_side = add_admin_sidebar(f8, "Dashboard Teknisi", "technician")
add_admin_topbar(f8, "Dashboard Teknisi Workshop", "Monitoring Pengerjaan Hardware, Diagnosa Fisik & Bukti Purnajual.")

# 4 Task Cards for Tech
kpis_tek = [
    ("1. TUGAS BARU DI-ASSIGN", "2", "Perlu Dicek Fisik", "#991b1b", "#fee2e2"),
    ("2. SIAP DIKERJAKAN", "3", "QRIS Lunas (SOP Aman)", "#0284c7", "#e0f2fe"),
    ("3. BUTUH UPLOAD FOTO", "1", "Wajib Dual Evidence", "#0369a1", "#e0f2fe"),
    ("4. SERVIS SELESAI", "18", "Lulus Uji Kualitas", "#166534", "#dcfce7")
]
kx = 288
for title, val, sub, col, bg_pill in kpis_tek:
    add_rect(f"kpi_tek_{kx}", f8, kx, 96, 265, 110, fill="#ffffff", radius=12, stroke="#e2e8f0")
    add_text(f"kpi_tt_{kx}", f8, kx + 18, 114, title, size=11, fill="#64748b", bold=True)
    add_text(f"kpi_tv_{kx}", f8, kx + 18, 138, val, size=28, fill=col, bold=True)
    add_text(f"kpi_ts_{kx}", f8, kx + 18, 178, sub, size=11, fill="#475569")
    kx += 285

# Left Column: SOP Standar Teknisi
add_rect("f8_sop_box", f8, 288, 226, 400, 680, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f8_sop_t", f8, 310, 250, "SOP Standar Teknisi Workshop", size=16, fill="#0f172a", bold=True)
add_text("f8_sop_s", f8, 310, 274, "Pedoman kerja teknisi SerComp", size=12, fill="#64748b")

sops = [
    ("1. Penugasan Resmi Admin", "Teknisi hanya menangani tiket yang telah di-assign oleh Admin Workshop sesuai spesialisasi."),
    ("2. Diagnosa Tanpa Beban Harga", "Input kerusakan fisik & part rekomendasi. Otorisasi biaya ditangani oleh Admin."),
    ("3. Dilarang Bongkar Sebelum QRIS Paid", "Pastikan status unit minimal 'Reparasi' (konsumen telah menyetujui estimasi & bayar di muka)."),
    ("4. Wajib 2 Bukti Foto Dual Evidence", "Wajib upload foto running test suhu normal dan foto fisik part lama sebelum serah terima.")
]
sy = 310
for title, desc in sops:
    add_rect(f"sop_c_{sy}", f8, 310, sy, 356, 86, fill="#f8fafc", radius=8, stroke="#e2e8f0")
    add_text(f"sop_t_{sy}", f8, 324, sy + 14, title, size=12, fill="#0284c7", bold=True)
    add_text(f"sop_d1_{sy}", f8, 324, sy + 36, desc[:45], size=11, fill="#475569")
    add_text(f"sop_d2_{sy}", f8, 324, sy + 54, desc[45:], size=11, fill="#475569")
    sy += 96

btn_f8_to_wb = add_btn("btn_to_wb", f8, 310, 780, 356, 46, "Buka Meja Kerja Diagnosa ->", bg="#0284c7", fg="#ffffff")

# Right Column: Queue Table
add_rect("f8_q_box", f8, 708, 226, 700, 680, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f8_qb_t", f8, 730, 250, "Antrean Perbaikan Unit Teknisi", size=16, fill="#0f172a", bold=True)
add_btn("btn_see_all", f8, 1260, 244, 120, 32, "Lihat Semua", bg="#f1f5f9", fg="#0284c7", radius=6)

# Queue Table Header
add_rect("q_th", f8, 730, 290, 656, 36, fill="#f8fafc", radius=6, stroke="#cbd5e1")
add_text("qth_1", f8, 746, 302, "No. Tiket", size=12, fill="#475569", bold=True)
add_text("qth_2", f8, 870, 302, "Perangkat", size=12, fill="#475569", bold=True)
add_text("qth_3", f8, 1070, 302, "Status Pengerjaan", size=12, fill="#475569", bold=True)
add_text("qth_4", f8, 1280, 302, "Aksi", size=12, fill="#475569", bold=True)

q_rows = [
    ("#SC-2026-9042", "Laptop Asus ROG Strix", "Approval Biaya", "Buka Meja Kerja"),
    ("#SC-2026-8812", "Lenovo ThinkPad X1", "Selesai (Siap Invoice)", "Lihat Faktur"),
    ("#SC-2026-8740", "PC Desktop Core i7", "Reparasi (Running Test)", "Upload Bukti"),
    ("#SC-2026-8699", "Acer Predator Helios", "Di Workshop (Cek Fisik)", "Diagnosa Awal")
]
qy = 336
for tno, dev, stat, btn_label in q_rows:
    add_rect(f"qtr_{qy}", f8, 730, qy, 656, 56, fill="#ffffff", radius=0, stroke="#f1f5f9")
    add_text(f"qtd_1_{qy}", f8, 746, qy + 20, tno, size=13, fill="#0284c7", bold=True)
    add_text(f"qtd_2_{qy}", f8, 870, qy + 20, dev, size=13, fill="#0f172a")
    add_badge(f8, 1070, qy + 14, stat, fill="#e0f2fe", text_color="#0369a1", stroke="#bae6fd", width=160, height=26)
    add_btn(f"qbtn_{qy}", f8, 1260, qy + 12, 110, 32, btn_label, bg="#0284c7", fg="#ffffff", radius=6)
    qy += 62

# ==========================================
# 9. 09_Service_Orders_Queue (x=4800, y=1100)
# ==========================================
f9 = add_frame("09_Service_Orders_Queue", 4800, 1100, 1440, 960)
f9_side = add_admin_sidebar(f9, "Daftar Servis Unit", "admin")
add_admin_topbar(f9, "Daftar Servis Unit (Job Orders)", "Manajemen seluruh perangkat servis, filter kategori unit, dan kontrol tahapan perbaikan.")

# Filter Tabs Bar
add_rect("f9_filt_bar", f9, 288, 96, 1120, 54, fill="#ffffff", radius=10, stroke="#e2e8f0")
filter_tabs = [("Semua (24)", True), ("Laptop (16)", False), ("PC Desktop (8)", False), ("Butuh Tindakan (3)", False), ("Dikerjakan (5)", False), ("Selesai (14)", False)]
ftx = 304
for ftext, is_act in filter_tabs:
    bg_t = "#0284c7" if is_act else "#f8fafc"
    fg_t = "#ffffff" if is_act else "#475569"
    add_rect(f"ft_{ftx}", f9, ftx, 106, 120, 34, fill=bg_t, radius=6, stroke=None if is_act else "#cbd5e1")
    add_text(f"ftt_{ftx}", f9, ftx + 18, 116, ftext, size=12, fill=fg_t, bold=is_act)
    ftx += 130

# Full Table
add_rect("f9_tbl_card", f9, 288, 166, 1120, 750, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_rect("f9_th", f9, 304, 184, 1088, 38, fill="#f8fafc", radius=6, stroke="#cbd5e1")

headers_9 = [("No. Tiket", 320), ("Tgl", 440), ("Pelanggan", 520), ("Perangkat", 680), ("Diagnosa Meja Kerja", 860), ("Status", 1120), ("Aksi", 1280)]
for hname, hx in headers_9:
    add_text(f"h9_{hname}", f9, hx, 196, hname, size=12, fill="#475569", bold=True)

all_orders = [
    ("#SC-2026-9042", "21 Nov", "Hendra Wijaya", "Asus ROG Strix G15", "Short vCore & Fan Macet", "Approval Biaya"),
    ("#SC-2026-8812", "20 Nov", "Rina Kartika", "ThinkPad X1 Carbon", "Fan Bearing Rusak", "Selesai"),
    ("#SC-2026-8740", "19 Nov", "PT Solusi Kreasi", "Custom PC Core i7", "Kapasitor PSU Rusak", "Reparasi"),
    ("#SC-2026-8699", "18 Nov", "Budi Hartono", "Acer Predator Helios", "Overheating 98°C", "Di Workshop"),
    ("#SC-2026-8540", "17 Nov", "Siti Rahma", "MacBook Air M1", "Keyboard Tumpahan Air", "Selesai"),
    ("#SC-2026-8430", "16 Nov", "Dimas Setiawan", "Lenovo Legion 5", "Engsel Patah & Backlight", "Diserahkan"),
    ("#SC-2026-8311", "15 Nov", "Andi Pratama", "HP Pavilion 14", "SSD Rusak & BlueScreen", "Closed")
]
oy = 232
for tno, tgl, cust, dev, diag, stat in all_orders:
    add_rect(f"otr_{oy}", f9, 304, oy, 1088, 58, fill="#ffffff", radius=0, stroke="#f1f5f9")
    add_text(f"otd_1_{oy}", f9, 320, oy + 20, tno, size=13, fill="#0284c7", bold=True)
    add_text(f"otd_2_{oy}", f9, 440, oy + 20, tgl, size=12, fill="#64748b")
    add_text(f"otd_3_{oy}", f9, 520, oy + 20, cust, size=13, fill="#0f172a", bold=True)
    add_text(f"otd_4_{oy}", f9, 680, oy + 20, dev, size=12, fill="#334155")
    add_text(f"otd_5_{oy}", f9, 860, oy + 20, diag, size=12, fill="#475569")
    add_badge(f9, 1120, oy + 15, stat, fill="#e0f2fe", text_color="#0369a1", stroke="#bae6fd", width=120, height=26)
    add_btn(f"obtn_{oy}", f9, 1270, oy + 12, 100, 32, "Detail Meja", bg="#0284c7", fg="#ffffff", radius=6)
    oy += 66

# ==========================================
# 10. 10_Technician_Workbench (x=6400, y=1100)
# ==========================================
f10 = add_frame("10_Technician_Workbench", 6400, 1100, 1440, 960)
f10_side = add_admin_sidebar(f10, "Meja Kerja Diagnosa", "technician")
add_admin_topbar(f10, "Meja Kerja Diagnosa Fisik Teknisi", "Pemeriksaan fisik meja kerja, identifikasi kerusakan hardware, dan dokumentasi foto dual-evidence.")

# SLA Timeout Automation Banner
add_rect("sla_wb_ban", f10, 288, 96, 1120, 54, fill="#ffffff", radius=10, stroke="#e2e8f0")
add_text("swb_t", f10, 310, 114, "⏱️ Otomasi SLA 24 Jam Pasca-Penyerahan Unit: Masa toleransi aktif setelah serah terima.", size=12, fill="#0f172a", bold=True)
add_btn("btn_trig_sla", f10, 1210, 106, 180, 34, "Uji Timeout SLA ->", bg="#f59e0b", fg="#ffffff", radius=6)

# Left Column: Unit Detail & Customer Chronology (w=420)
add_rect("wb_card_l", f10, 288, 166, 420, 750, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("wb_cl_t", f10, 310, 190, "Detail Tiket di Meja Kerja", size=16, fill="#0f172a", bold=True)
add_text("wb_cl_no", f10, 310, 214, "No: #SC-2026-9042", size=20, fill="#0284c7", bold=True)
add_badge(f10, 540, 210, "Approval Biaya", fill="#fef3c7", text_color="#92400e", stroke="#fde68a", width=140, height=28)

add_text("wb_k1", f10, 310, 260, "Perangkat & Pemilik:", size=12, fill="#64748b", bold=True)
add_text("wb_v1", f10, 310, 280, "Laptop Asus ROG Strix G15 (Ryzen 7 / RTX 3060)", size=13, fill="#0f172a", bold=True)
add_text("wb_v1_c", f10, 310, 302, "Pemilik: Hendra Wijaya  •  WA: 081234567890", size=12, fill="#475569")

add_text("wb_k2", f10, 310, 340, "Teknisi Penanggung Jawab:", size=12, fill="#64748b", bold=True)
add_rect("wb_tek_box", f10, 310, 360, 376, 56, fill="#f0f9ff", radius=8, stroke="#bae6fd")
add_text("wb_tek_n", f10, 326, 374, "Budi Santoso (TEK-2026-01)", size=13, fill="#0284c7", bold=True)
add_text("wb_tek_s", f10, 326, 394, "Hardware Specialist Level 3", size=11, fill="#64748b")

add_text("wb_k3", f10, 310, 436, "Keluhan Awal Konsumen:", size=12, fill="#64748b", bold=True)
add_text("wb_v3_1", f10, 310, 458, "\"Layar tiba-tiba freeze lalu blank saat render 3D,", size=12, fill="#334155")
add_text("wb_v3_2", f10, 310, 478, "kipas berdecit kasar dan laptop panas abnormal.\"", size=12, fill="#334155")

add_text("wb_k4", f10, 310, 516, "Foto Fisik Masuk:", size=12, fill="#64748b", bold=True)
add_rect("wb_img_box", f10, 310, 538, 376, 210, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("wb_img_t", f10, 410, 640, "📷 Unit Asus ROG Strix Masuk", size=12, fill="#64748b")

# Right Column: Diagnostic & Dual-Evidence Form (w=680)
add_rect("wb_card_r", f10, 728, 166, 680, 750, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("wb_cr_t", f10, 752, 190, "Formulir Diagnosa Fisik Meja Kerja", size=16, fill="#0f172a", bold=True)

add_input("diag_inp", f10, 752, 238, 630, 44, "Short circuit pada vCore GPU power rail & Fan bearing aus.", "1. Kerusakan Fisik Terdeteksi *")

add_text("rec_part_t", f10, 752, 310, "2. Rekomendasi Suku Cadang & Jasa Reparasi:", size=13, fill="#0f172a", bold=True)
add_rect("rec_tbl_h", f10, 752, 334, 630, 32, fill="#f8fafc", radius=6, stroke="#cbd5e1")
add_text("rth_1", f10, 768, 344, "Komponen / Tindakan", size=11, fill="#475569", bold=True)
add_text("rth_2", f10, 1140, 344, "Biaya Part", size=11, fill="#475569", bold=True)
add_text("rth_3", f10, 1260, 344, "Biaya Jasa", size=11, fill="#475569", bold=True)

add_rect("rtr_1", f10, 752, 370, 630, 38, fill="#ffffff", radius=0, stroke="#f1f5f9")
add_text("rtd_1", f10, 768, 382, "Modul Fan Cooler ROG Original", size=12, fill="#0f172a")
add_text("rtd_2", f10, 1140, 382, "Rp 220.000", size=12, fill="#0f172a")
add_text("rtd_3", f10, 1260, 382, "Rp 50.000", size=12, fill="#0f172a")

add_rect("rtr_2", f10, 752, 410, 630, 38, fill="#ffffff", radius=0, stroke="#f1f5f9")
add_text("rtd_4", f10, 768, 422, "Reparasi Jalur Power IC Motherboard", size=12, fill="#0f172a")
add_text("rtd_5", f10, 1140, 422, "Rp 50.000", size=12, fill="#0f172a")
add_text("rtd_6", f10, 1260, 422, "Rp 300.000", size=12, fill="#0f172a")

# Dual-Evidence Upload Slots
add_text("de_up_t", f10, 752, 470, "3. Upload 2 Bukti Foto Dual-Evidence Purnajual *", size=13, fill="#0f172a", bold=True)
add_rect("up_slot1", f10, 752, 496, 305, 140, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("us1_t", f10, 770, 514, "📸 Bukti 1: Running Test", size=12, fill="#0284c7", bold=True)
add_text("us1_d", f10, 770, 536, "Upload screenshot FurMark / Cinebench suhu normal.", size=11, fill="#64748b")

add_rect("up_slot2", f10, 1077, 496, 305, 140, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("us2_t", f10, 1095, 514, "📸 Bukti 2: Part Lama", size=12, fill="#0284c7", bold=True)
add_text("us2_d", f10, 1095, 536, "Upload foto modul fan & IC lama yang diganti.", size=11, fill="#64748b")

# Action Buttons
btn_f10_save = add_btn("btn_wb_save", f10, 752, 660, 305, 46, "Simpan Draft Diagnosa", bg="#f1f5f9", fg="#334155", radius=8, stroke="#cbd5e1")
btn_f10_complete = add_btn("btn_wb_complete", f10, 1077, 660, 305, 46, "Selesaikan Reparasi & Buat Invoice ->", bg="#166534", fg="#ffffff", radius=8)

# ==========================================
# 11. 11_Spareparts_Inventory (x=0, y=2200)
# ==========================================
f11 = add_frame("11_Spareparts_Inventory", 0, 2200, 1440, 960)
f11_side = add_admin_sidebar(f11, "Stok Suku Cadang", "admin")
add_admin_topbar(f11, "Katalog & Inventori Suku Cadang", "Informasi ketersediaan stok fisik suku cadang original dan valuasi aset workshop.")

# 4 KPI Cards
kpis_part = [
    ("TOTAL SKU ITEM", "16 Jenis", "Suku Cadang & Add-on", "#0284c7"),
    ("TOTAL UNIT FISIK", "142 Pcs", "Tersedia di Rak Bengkel", "#166534"),
    ("STOK MENIPIS", "3 Item", "Perlu Restock Segera", "#eab308"),
    ("ESTIMASI VALUASI", "Rp 28.450.000", "Nilai Aset Komponen", "#0284c7")
]
kx = 288
for title, val, sub, col in kpis_part:
    add_rect(f"part_kpi_{kx}", f11, kx, 96, 265, 104, fill="#ffffff", radius=12, stroke="#e2e8f0")
    add_text(f"pk_t_{kx}", f11, kx + 18, 114, title, size=11, fill="#64748b", bold=True)
    add_text(f"pk_v_{kx}", f11, kx + 18, 138, val, size=24, fill=col, bold=True)
    add_text(f"pk_s_{kx}", f11, kx + 18, 172, sub, size=11, fill="#475569")
    kx += 285

# Inventory Table
add_rect("f11_tbl_card", f11, 288, 220, 1120, 700, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f11_tc_t", f11, 310, 244, "Daftar Komponen & Add-on Workshop", size=16, fill="#0f172a", bold=True)
add_btn("btn_add_part", f11, 1240, 238, 150, 34, "+ Tambah Item Part", bg="#0284c7", fg="#ffffff", radius=6)

add_rect("f11_th", f11, 310, 284, 1080, 36, fill="#f8fafc", radius=6, stroke="#cbd5e1")
headers_11 = [("SKU", 326), ("Nama Komponen", 430), ("Kategori", 680), ("Stok", 820), ("Harga Modal", 920), ("Harga Jual", 1080), ("Status", 1240)]
for hname, hx in headers_11:
    add_text(f"h11_{hname}", f11, hx, 296, hname, size=11, fill="#475569", bold=True)

parts_rows = [
    ("SP-FAN-ROG01", "Modul Fan Cooler Asus ROG Strix", "Cooling Fan", "8 Pcs", "Rp 150.000", "Rp 220.000", "Tersedia"),
    ("SP-PST-MX4", "Thermal Paste Arctic MX-4 4g", "Pasta & Thermal", "18 Pcs", "Rp 45.000", "Rp 75.000", "Tersedia"),
    ("SP-IC-PWR01", "Power IC Motherboard vCore Controller", "IC & Chipset", "2 Pcs", "Rp 35.000", "Rp 85.000", "Menipis"),
    ("SP-RAM-D416", "RAM SODIMM DDR4 16GB 3200MHz", "Memory RAM", "6 Pcs", "Rp 420.000", "Rp 550.000", "Tersedia"),
    ("SP-SSD-NV1T", "SSD NVMe M.2 1TB PCIe Gen4", "Storage SSD", "4 Pcs", "Rp 850.000", "Rp 1.100.000", "Tersedia"),
    ("SP-KBD-TPX1", "Keyboard Backlight ThinkPad X1", "Keyboard", "1 Pcs", "Rp 250.000", "Rp 350.000", "Menipis"),
    ("SP-PST-KRYO", "Thermal Grizzly Kryonaut 1g", "Pasta & Thermal", "12 Pcs", "Rp 65.000", "Rp 95.000", "Tersedia")
]
py = 330
for sku, pname, cat, stok, cmodal, cjual, stat in parts_rows:
    add_rect(f"ptr_{py}", f11, 310, py, 1080, 50, fill="#ffffff", radius=0, stroke="#f1f5f9")
    add_text(f"ptd_1_{py}", f11, 326, py + 16, sku, size=12, fill="#0284c7", bold=True)
    add_text(f"ptd_2_{py}", f11, 430, py + 16, pname, size=13, fill="#0f172a")
    add_text(f"ptd_3_{py}", f11, 680, py + 16, cat, size=12, fill="#64748b")
    add_text(f"ptd_4_{py}", f11, 820, py + 16, stok, size=12, fill="#0f172a", bold=True)
    add_text(f"ptd_5_{py}", f11, 920, py + 16, cmodal, size=12, fill="#64748b")
    add_text(f"ptd_6_{py}", f11, 1080, py + 16, cjual, size=12, fill="#166534", bold=True)
    add_badge(f11, 1230, py + 12, stat, fill="#e0f2fe", text_color="#0369a1", stroke="#bae6fd", width=100, height=24)
    py += 56

# ==========================================
# 12. 12_Invoice_Receipt_A4 (x=1600, y=2200, w=794, h=1123)
# ==========================================
f12 = add_frame("12_Invoice_Receipt_A4", 1600, 2200, 794, 1123, fill="#f1f5f9")

# White A4 Sheet (w=714, h=1043)
add_rect("inv_sheet", f12, 40, 40, 714, 1043, fill="#ffffff", radius=12, stroke="#cbd5e1")
add_rect("inv_top_bar", f12, 40, 40, 714, 6, fill="#0284c7", radius=0)

# Invoice Header
add_rect("inv_brand_b", f12, 70, 70, 44, 44, fill="#0d233a", radius=10, stroke="#38bdf8")
add_text("inv_sc", f12, 82, 82, "SC", size=16, fill="#38bdf8", bold=True)
add_text("inv_scomp", f12, 126, 74, "SerComp", size=22, fill="#0f172a", bold=True)
add_text("inv_scomp_s", f12, 126, 100, "Workshop Perbaikan Hardware & Komputer", size=11, fill="#64748b")

add_text("inv_title", f12, 530, 74, "FAKTUR INVOICE", size=20, fill="#0f172a", bold=True)
add_text("inv_no", f12, 530, 100, "No: INV-SC-2026-8812", size=12, fill="#0284c7", bold=True)

add_rect("inv_div1", f12, 70, 134, 654, 1, fill="#e2e8f0", radius=0)

# Billed To & Service Meta
add_text("inv_bto_lbl", f12, 70, 150, "DITUJUKAN KEPADA:", size=10, fill="#94a3b8", bold=True)
add_text("inv_bto_name", f12, 70, 168, "Rina Kartika", size=14, fill="#0f172a", bold=True)
add_text("inv_bto_wa", f12, 70, 188, "WhatsApp: 081399887766", size=12, fill="#475569")
add_text("inv_bto_dev", f12, 70, 206, "Unit: Lenovo ThinkPad X1 Carbon Gen 9", size=12, fill="#0284c7")

add_text("inv_meta_tgl", f12, 470, 168, "Tanggal: 21 November 2026", size=12, fill="#475569")
add_text("inv_meta_pay", f12, 470, 188, "Status: LUNAS DI MUKA (PAID)", size=12, fill="#166534", bold=True)
add_text("inv_meta_met", f12, 470, 206, "Metode: QRIS Merchant SerComp", size=12, fill="#475569")

# Itemized Table
add_rect("inv_tbl_h", f12, 70, 240, 654, 32, fill="#f8fafc", radius=6, stroke="#cbd5e1")
add_text("ith_1", f12, 86, 250, "Deskripsi Komponen / Jasa", size=11, fill="#475569", bold=True)
add_text("ith_2", f12, 430, 250, "Qty", size=11, fill="#475569", bold=True)
add_text("ith_3", f12, 590, 250, "Subtotal (Rp)", size=11, fill="#475569", bold=True)

inv_items = [
    ("Modul Fan Replacement ThinkPad X1 Carbon", "1 Pcs", "Rp 350.000"),
    ("Thermal Paste High-Performance Kryonaut", "1 Paket", "Rp 95.000"),
    ("Jasa Bongkar Pasang & Stress Test 24 Jam", "1 Jasa", "Rp 150.000"),
    ("Diskon Promo Voucher Reservasi Online", "1 Kupon", "-Rp 50.000")
]
iy = 280
for iname, iqty, icost in inv_items:
    add_rect(f"itr_{iy}", f12, 70, iy, 654, 38, fill="#ffffff", radius=0, stroke="#f1f5f9")
    add_text(f"itd_1_{iy}", f12, 86, iy + 12, iname, size=12, fill="#0f172a")
    add_text(f"itd_2_{iy}", f12, 430, iy + 12, iqty, size=12, fill="#64748b")
    add_text(f"itd_3_{iy}", f12, 590, iy + 12, icost, size=12, fill="#0f172a", bold=True)
    iy += 40

# Total Box
add_rect("inv_tot_b", f12, 400, 460, 324, 60, fill="#f0f9ff", radius=8, stroke="#bae6fd")
add_text("itot_l", f12, 416, 482, "TOTAL LUNAS:", size=13, fill="#0369a1", bold=True)
add_text("itot_v", f12, 560, 478, "Rp 545.000", size=20, fill="#0284c7", bold=True)

# QRIS Barcode Box & E-Warranty Stamp Box
add_rect("qris_b", f12, 70, 560, 300, 180, fill="#f8fafc", radius=8, stroke="#cbd5e1")
add_text("qris_t", f12, 90, 576, "📱 Verifikasi Keaslian Invoice", size=12, fill="#0f172a", bold=True)
add_rect("qr_code_ph", f12, 90, 602, 100, 100, fill="#0d233a", radius=6)
add_text("qr_lbl", f12, 106, 642, "QRIS", size=14, fill="#38bdf8", bold=True)
add_text("qr_scan", f12, 204, 642, "Scan untuk cek status garansi", size=11, fill="#64748b")

add_rect("ew_stamp_b", f12, 410, 560, 314, 180, fill="#dcfce7", radius=8, stroke="#86efac")
add_text("ews_t", f12, 430, 576, "🛡️ STEMPEL E-WARRANTY 90 HARI", size=12, fill="#166534", bold=True)
add_text("ews_1", f12, 430, 602, "Klaim garansi berlaku s/d 19 Feb 2027.", size=11, fill="#14532d")
add_text("ews_2", f12, 430, 624, "Suku cadang fan bergaransi ganti baru.", size=11, fill="#14532d")
add_text("ews_sig", f12, 430, 690, "Workshop Manager: SerComp ID", size=11, fill="#166534", bold=True)

btn_f12_next = add_btn("btn_inv_next", f12, 70, 770, 654, 46, "Lanjut ke Kasir & Meja Penyerahan POS ->", bg="#0284c7", fg="#ffffff")

# ==========================================
# 13. 13_Cashier_POS_Handover (x=2500, y=2200)
# ==========================================
f13 = add_frame("13_Cashier_POS_Handover", 2500, 2200, 1440, 960)
f13_side = add_admin_sidebar(f13, "Kasir & Serah Terima", "admin")
add_admin_topbar(f13, "Kasir & Meja Penyerahan Unit", "Penerimaan pelunasan (Tunai, EDC, Transfer, QRIS), pencetakan faktur, dan serah terima unit.")

# 3 KPI Cards
kpis_pos = [
    ("BELUM LUNAS (KASIR)", "2 Unit", "Selesai Servis, Tunggu Bayar", "#eab308"),
    ("SIAP DISERAHKAN", "4 Unit", "Telah Lunas, Siap Ambil", "#0284c7"),
    ("PELUNASAN HARI INI", "Rp 3.820.000", "Total Transaksi Masuk", "#166534")
]
kx = 288
for title, val, sub, col in kpis_pos:
    add_rect(f"pos_kpi_{kx}", f13, kx, 96, 355, 104, fill="#ffffff", radius=12, stroke="#e2e8f0")
    add_text(f"posk_t_{kx}", f13, kx + 18, 114, title, size=11, fill="#64748b", bold=True)
    add_text(f"posk_v_{kx}", f13, kx + 18, 138, val, size=24, fill=col, bold=True)
    add_text(f"posk_s_{kx}", f13, kx + 18, 172, sub, size=11, fill="#475569")
    kx += 380

# POS Table
add_rect("f13_tbl_card", f13, 288, 220, 1120, 700, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f13_tc_t", f13, 310, 244, "Daftar Serah Terima & Pelunasan Kasir", size=16, fill="#0f172a", bold=True)

add_rect("f13_th", f13, 310, 284, 1080, 36, fill="#f8fafc", radius=6, stroke="#cbd5e1")
headers_13 = [("No. Tiket", 326), ("Pelanggan", 450), ("Perangkat", 620), ("Total Tagihan", 800), ("Metode Bayar", 940), ("Status Unit", 1100), ("Aksi Kasir", 1260)]
for hname, hx in headers_13:
    add_text(f"h13_{hname}", f13, hx, 296, hname, size=11, fill="#475569", bold=True)

pos_rows = [
    ("#SC-2026-8812", "Rina Kartika", "ThinkPad X1 Carbon", "Rp 545.000", "QRIS Paid", "Siap Ambil", "Cetak Struk"),
    ("#SC-2026-9042", "Hendra Wijaya", "Asus ROG Strix G15", "Rp 645.000", "Pending Approval", "Di Workshop", "Input Bayar"),
    ("#SC-2026-8740", "PT Solusi Kreasi", "Custom PC Core i7", "Rp 1.450.000", "Transfer BCA", "Siap Ambil", "Cetak Struk"),
    ("#SC-2026-8540", "Siti Rahma", "MacBook Air M1", "Rp 850.000", "Tunai di Kasir", "Diserahkan", "Selesai")
]
pos_y = 330
for tno, cust, dev, tag, met, stat, act in pos_rows:
    add_rect(f"postr_{pos_y}", f13, 310, pos_y, 1080, 56, fill="#ffffff", radius=0, stroke="#f1f5f9")
    add_text(f"posd_1_{pos_y}", f13, 326, pos_y + 18, tno, size=13, fill="#0284c7", bold=True)
    add_text(f"posd_2_{pos_y}", f13, 450, pos_y + 18, cust, size=13, fill="#0f172a", bold=True)
    add_text(f"posd_3_{pos_y}", f13, 620, pos_y + 18, dev, size=12, fill="#334155")
    add_text(f"posd_4_{pos_y}", f13, 800, pos_y + 18, tag, size=13, fill="#166534", bold=True)
    add_badge(f13, 940, pos_y + 14, met, fill="#f1f5f9", text_color="#334155", stroke="#cbd5e1", width=120, height=26)
    add_badge(f13, 1100, pos_y + 14, stat, fill="#dcfce7", text_color="#166534", stroke="#86efac", width=110, height=26)
    add_btn(f"posb_{pos_y}", f13, 1260, pos_y + 12, 110, 32, act, bg="#0284c7", fg="#ffffff", radius=6)
    pos_y += 64

# ==========================================
# 14. 14_Customer_CRM_BI (x=4100, y=2200)
# ==========================================
f14 = add_frame("14_Customer_CRM_BI", 4100, 2200, 1440, 960)
f14_side = add_admin_sidebar(f14, "Pelanggan & CRM", "admin")
add_admin_topbar(f14, "Customer Relationship Management (CRM) & Tugas BI", "Segmentasi pelanggan setia, prospek tanya-tanya, dan pelacakan riwayat servis.")

# 4 KPI Cards
kpis_crm = [
    ("TOTAL DATABASE", "48 Orang", "Personal: 38  •  Corporate: 10", "#0284c7"),
    ("PELANGGAN SETIA", "12 Orang", ">= 3x Servis Selesai", "#166534"),
    ("PELANGGAN AKTIF", "24 Orang", "Memiliki Tiket Berjalan", "#0369a1"),
    ("PROSPEK BARU", "12 Orang", "Tahap Konsultasi", "#eab308")
]
kx = 288
for title, val, sub, col in kpis_crm:
    add_rect(f"crm_kpi_{kx}", f14, kx, 96, 265, 104, fill="#ffffff", radius=12, stroke="#e2e8f0")
    add_text(f"ck_t_{kx}", f14, kx + 18, 114, title, size=11, fill="#64748b", bold=True)
    add_text(f"ck_v_{kx}", f14, kx + 18, 138, val, size=24, fill=col, bold=True)
    add_text(f"ck_s_{kx}", f14, kx + 18, 172, sub, size=11, fill="#475569")
    kx += 285

# CRM Table
add_rect("f14_tbl_card", f14, 288, 220, 1120, 700, fill="#ffffff", radius=12, stroke="#e2e8f0")
add_text("f14_tc_t", f14, 310, 244, "Database Analitik Pelanggan SerComp", size=16, fill="#0f172a", bold=True)
add_btn("btn_exp_bi", f14, 1220, 238, 170, 34, "📥 Export CSV (BI)", bg="#166534", fg="#ffffff", radius=6)

add_rect("f14_th", f14, 310, 284, 1080, 36, fill="#f8fafc", radius=6, stroke="#cbd5e1")
headers_14 = [("Nama Pelanggan", 326), ("Tipe", 490), ("Tiket", 600), ("Total Belanja (LTV)", 710), ("Kunjungan", 890), ("Loyalitas", 1020), ("Follow-up", 1220)]
for hname, hx in headers_14:
    add_text(f"h14_{hname}", f14, hx, 296, hname, size=11, fill="#475569", bold=True)

crm_rows = [
    ("Hendra Wijaya", "Personal", "2 Tiket", "Rp 1.145.000", "2 Kali", "Pelanggan Aktif", "💬 WhatsApp"),
    ("Rina Kartika", "Personal", "3 Tiket", "Rp 1.820.000", "3 Kali", "Pelanggan Setia", "💬 WhatsApp"),
    ("PT Solusi Kreasi", "Corporate", "6 Tiket", "Rp 7.450.000", "6 Kali", "Pelanggan Setia", "💬 WhatsApp"),
    ("Budi Hartono", "Personal", "1 Tiket", "Rp 350.000", "1 Kali", "Prospek Baru", "💬 WhatsApp"),
    ("Siti Rahma", "Personal", "4 Tiket", "Rp 2.650.000", "4 Kali", "Pelanggan Setia", "💬 WhatsApp"),
    ("Dimas Setiawan", "Personal", "1 Tiket", "Rp 650.000", "1 Kali", "Pelanggan Aktif", "💬 WhatsApp"),
    ("Andi Pratama", "Personal", "1 Tiket", "Rp 450.000", "1 Kali", "Pelanggan Aktif", "💬 WhatsApp")
]
cy = 330
for cname, ctype, tkt, ltv, freq, loy, fup in crm_rows:
    add_rect(f"ctr_{cy}", f14, 310, cy, 1080, 50, fill="#ffffff", radius=0, stroke="#f1f5f9")
    add_text(f"ctd_1_{cy}", f14, 326, cy + 16, cname, size=13, fill="#0f172a", bold=True)
    add_text(f"ctd_2_{cy}", f14, 490, cy + 16, ctype, size=12, fill="#64748b")
    add_text(f"ctd_3_{cy}", f14, 600, cy + 16, tkt, size=12, fill="#0f172a")
    add_text(f"ctd_4_{cy}", f14, 710, cy + 16, ltv, size=13, fill="#166534", bold=True)
    add_text(f"ctd_5_{cy}", f14, 890, cy + 16, freq, size=12, fill="#475569")
    add_badge(f14, 1020, cy + 12, loy, fill="#dcfce7", text_color="#166534", stroke="#86efac", width=130, height=24)
    add_btn(f"cbtn_{cy}", f14, 1220, cy + 10, 110, 30, fup, bg="#22c55e", fg="#ffffff", radius=6)
    cy += 56

# ==========================================
# FLOW STARTING POINTS
# ==========================================
add_flow(f1, "Alur 1: Konsumen & Reservasi Unit")
add_flow(f6, "Alur 2: Login Staf Workshop & Teknisi")
add_flow(f7, "Alur 3: Panel Admin Eksekutif & KPI")
add_flow(f8, "Alur 4: Meja Kerja Diagnosa Teknisi")
add_flow(f12, "Alur 5: Faktur Invoice A4 & Kasir POS")

# ==========================================
# CONNECTED PROTOTYPE WIRES (INTERACTIONS)
# ==========================================
# F1 Landing -> F2 Booking & F3 Tracking
add_interaction(btn_f1_res, f2)
add_interaction(f1_res, f2)
add_interaction(btn_f1_lacak, f3)
add_interaction(f1_lacak, f3)
add_interaction(btn_f1_mock_sim, f4)

# F2 Booking -> F3 Tracking
add_interaction(btn_f2_submit, f3)
add_interaction(f2_lacak, f3)

# F3 Tracking -> F4 Approval
add_interaction(btn_f3_sim_next, f4)

# F4 Approval -> F5 Handover & F10 Workbench (Nego)
add_interaction(btn_f4_approve, f5)
add_interaction(btn_f4_nego, f10)

# F5 Handover -> F12 Invoice
add_interaction(btn_f5_confirm, f12)

# F6 Login -> F7 Admin Dashboard or F8 Technician Dashboard
add_interaction(btn_f6_login_adm, f7)
add_interaction(btn_tab_adm, f7)
add_interaction(btn_f6_login_tek, f8)
add_interaction(btn_tab_tek, f8)
add_interaction(btn_f6_pub, f1)

# F7 Admin Dashboard -> F10 Workbench (Prio / Nego), F9 Service Queue, F14 CRM
add_interaction(btn_f7_nego, f10)
add_interaction(btn_f7_open_prio, f10)
add_interaction(btn_f7_crm, f14)
add_interaction(f7_side["Daftar Servis Unit"], f9)
add_interaction(f7_side["Estimasi & Persetujuan"], f10)
add_interaction(f7_side["Kasir & Serah Terima"], f13)
add_interaction(f7_side["Pelanggan & CRM"], f14)
add_interaction(f7_side["Stok Suku Cadang"], f11)
add_interaction(f7_side["Faktur Invoice A4"], f12)
add_interaction(f7_side["Logout"], f6)

# F8 Technician Dashboard -> F10 Workbench & F9 Service Orders
add_interaction(btn_f8_to_wb, f10)
add_interaction(f8_side["Meja Kerja Diagnosa"], f10)
add_interaction(f8_side["Antrean Servis Unit"], f9)
add_interaction(f8_side["Cek Stok Suku Cadang"], f11)
add_interaction(f8_side["Logout"], f6)

# F9 Service Queue -> F10 Workbench
add_interaction(f9_side["Dashboard Eksekutif"], f7)
add_interaction(f9_side["Estimasi & Persetujuan"], f10)
add_interaction(f9_side["Kasir & Serah Terima"], f13)
add_interaction(f9_side["Pelanggan & CRM"], f14)
add_interaction(f9_side["Stok Suku Cadang"], f11)
add_interaction(f9_side["Logout"], f6)

# F10 Workbench -> F9 Service Queue & F12 Invoice
add_interaction(btn_f10_complete, f12)
add_interaction(f10_side["Dashboard Teknisi"], f8)
add_interaction(f10_side["Antrean Servis Unit"], f9)
add_interaction(f10_side["Cek Stok Suku Cadang"], f11)
add_interaction(f10_side["Logout"], f6)

# F11 Spareparts -> F7 Dashboard
add_interaction(f11_side["Dashboard Eksekutif"], f7)
add_interaction(f11_side["Daftar Servis Unit"], f9)
add_interaction(f11_side["Kasir & Serah Terima"], f13)
add_interaction(f11_side["Logout"], f6)

# F12 Invoice -> F13 Cashier POS
add_interaction(btn_f12_next, f13)

# F13 Cashier POS -> F12 Invoice & F14 CRM
add_interaction(f13_side["Dashboard Eksekutif"], f7)
add_interaction(f13_side["Daftar Servis Unit"], f9)
add_interaction(f13_side["Pelanggan & CRM"], f14)
add_interaction(f13_side["Stok Suku Cadang"], f11)
add_interaction(f13_side["Logout"], f6)

# F14 CRM -> F7 Dashboard
add_interaction(f14_side["Dashboard Eksekutif"], f7)
add_interaction(f14_side["Daftar Servis Unit"], f9)
add_interaction(f14_side["Kasir & Serah Terima"], f13)
add_interaction(f14_side["Stok Suku Cadang"], f11)
add_interaction(f14_side["Logout"], f6)

# Save JSON script
script_path = os.path.join(BASE_DIR, "production_masterpiece_script.json")
with open(script_path, "w", encoding="utf-8") as f:
    json.dump(commands, f, indent=2)

print(f"Generated {len(commands)} FigCraft commands in {script_path}.")

# Execute figcraft-cli run
cmd = [FIGCRAFT_CLI, "run", script_path, "--out", OUT_FIGCRAFT]
print(f"Running figcraft-cli: {' '.join(cmd)}")
res = subprocess.run(cmd, capture_output=True, text=True)

print("Return code:", res.returncode)
if res.returncode == 0:
    print("SUCCESS: Masterpiece FigCraft generated successfully!")
    shutil.copyfile(OUT_FIGCRAFT, PUBLIC_FIGCRAFT)
    print(f"Synced to {PUBLIC_FIGCRAFT} ({os.path.getsize(OUT_FIGCRAFT)} bytes).")
else:
    print("STDOUT:", res.stdout[:500])
    print("STDERR:", res.stderr[:500])
