# -*- coding: utf-8 -*-
"""
SerComp True Production FigCraft Generator
Constructs all 14 authentic production views matching actual SerComp Blade templates:
- 100% native editable vector cards, buttons, badges, inputs, and typography.
- Exact copywriting from landing.blade, booking.blade, user-panel.blade, login-teknisi.blade,
  dashboard.blade, technician-dashboard.blade, service-list.blade, workbench.blade,
  spareparts.blade, invoice.blade, cashier.blade, crm.blade.
- Complete connected prototype interactions across customer, staff, admin, and cashier workflows.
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
        props["strokeWidth"] = stroke_w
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
    commands.append({
        "command": "text.create",
        "params": {
            "name": name,
            "parent": parent_id,
            "x": x,
            "y": y,
            "text": str(text),
            "props": {
                "fontSize": size,
                "fontFamily": font,
                "fill": fill,
                "fontWeight": "bold" if bold else "normal"
            }
        }
    })
    return tid

def add_badge(parent_id, x, y, text, fill="#e0f2fe", text_color="#0369a1", stroke="#bae6fd", width=130, height=26):
    add_rect("badge_bg", parent_id, x, y, width, height, fill=fill, radius=13, stroke=stroke, stroke_w=1)
    add_text("badge_txt", parent_id, x + 10, y + 5, text, size=11, fill=text_color, bold=True)

def add_btn(name, parent_id, x, y, width, height, text, bg="#0284c7", fg="#ffffff", radius=8, stroke=None):
    btn_id = add_rect(name, parent_id, x, y, width, height, fill=bg, radius=radius, stroke=stroke)
    # Estimate text centering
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

# ==========================================
# REUSABLE PRODUCTION COMPONENTS
# ==========================================

def add_public_navbar(parent_id, active_nav="Beranda"):
    # Navbar container: 1440 x 72
    add_rect("nav_bg", parent_id, 0, 0, 1440, 72, fill="#ffffff", radius=0, stroke="#e2e8f0")
    
    # Brand Box: SC Navy with Cyan accent
    add_rect("brand_box", parent_id, 64, 17, 38, 38, fill="#0d233a", radius=9, stroke="#38bdf8", stroke_w=1)
    add_text("brand_sc", parent_id, 73, 27, "SC", size=15, fill="#38bdf8", bold=True)
    add_text("brand_sercomp", parent_id, 112, 20, "SerComp", size=18, fill="#0f172a", bold=True)
    add_text("brand_sub", parent_id, 112, 42, "HARDWARE & SERVICE HUB", size=9, fill="#64748b", bold=True)
    
    # Nav Links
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
        
    # Buttons Right
    btn_lacak = add_btn("btn_lacak_top", parent_id, 1080, 18, 120, 36, "Lacak Tiket", bg="#ffffff", fg="#0284c7", stroke="#0284c7")
    btn_reservasi = add_btn("btn_reservasi_top", parent_id, 1216, 18, 160, 36, "Reservasi Servis", bg="#0284c7", fg="#ffffff")
    return btn_lacak, btn_reservasi

def add_admin_sidebar(parent_id, active_item="Dashboard Eksekutif", role="admin"):
    # Sidebar: width 260px, h=960px
    add_rect("sidebar_bg", parent_id, 0, 0, 260, 960, fill="#ffffff", radius=0, stroke="#e2e8f0")
    
    # Brand Box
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
        
    # User Profile at Bottom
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
    # Header area (x=284, y=24)
    add_text("hdr_title", parent_id, 288, 28, title, size=22, fill="#0f172a", bold=True)
    add_text("hdr_subtitle", parent_id, 288, 56, subtitle, size=13, fill="#64748b")
    
    # Date Pill
    add_rect("date_pill", parent_id, 1260, 30, 150, 32, fill="#ffffff", radius=6, stroke="#e2e8f0")
    add_text("date_txt", parent_id, 1276, 38, date_str, size=11, fill="#475569", bold=True)

print("Compiling 14 True Production Views...")

