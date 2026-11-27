# -*- coding: utf-8 -*-
"""
Generate 100% Fully Editable Native FigCraft Document for SerComp
Every text layer, card, badge, input, table, and button is an editable layer.
Includes all 13 frames and 28 connected prototype wires.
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

def add_frame(name, x, y, width=1440, height=960, fill="#ffffff"):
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

def add_rect(name, parent_id, x, y, width, height, fill, radius=8, stroke=None, stroke_w=1):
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

def add_interaction(source_btn_id, target_frame_id, trigger="onClick", anim="slideIn", dur=300):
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

def add_flow(start_frame_id, name):
    commands.append({
        "command": "proto.flow.add",
        "params": {
            "start": start_frame_id,
            "name": name
        }
    })

print("Constructing 13 fully-editable production frames...")

# =========================================================================
# ROW 1: CONSUMER JOURNEY (y=100)
# =========================================================================

# -------------------------------------------------------------------------
# FRAME 01: LANDING PAGE
# -------------------------------------------------------------------------
F1 = add_frame("01_Landing_Page", 100, 100, 1440, 960, "#090d16")

# Navbar
add_rect("Navbar_Bg", F1, 0, 0, 1440, 72, "#070b12", 0, "#1e293b")
add_rect("Brand_Box", F1, 60, 16, 40, 40, "#0284c7", 10)
add_text("Brand_SC", F1, 71, 26, "SC", 18, "#ffffff", True)
add_text("Brand_Title", F1, 115, 26, "SerComp Workshop", 20, "#ffffff", True)
add_text("Nav_1", F1, 420, 28, "Layanan Servis", 14, "#94a3b8")
add_text("Nav_2", F1, 570, 28, "Katalog Biaya", 14, "#94a3b8")
add_text("Nav_3", F1, 720, 28, "Garansi 30 Hari", 14, "#94a3b8")

# Button Login Teknisi (Navbar)
btn_f1_login = add_rect("Btn_Nav_Login", F1, 1240, 16, 140, 40, "#1e293b", 8, "#334155")
add_text("Btn_Nav_Login_Txt", F1, 1265, 27, "Login Teknisi", 13, "#38bdf8", True)

# Hero Section Card
add_rect("Hero_Card", F1, 60, 95, 1320, 420, "#0d1726", 20, "#1e2d42")
add_rect("Hero_Badge_Bg", F1, 100, 130, 270, 28, "#162338", 14, "#0284c7")
add_text("Hero_Badge_Txt", F1, 115, 137, "WORKSHOP RESMI KOMPUTER 2026", 10, "#38bdf8", True)
add_text("Hero_H1", F1, 100, 175, "Servis Laptop & PC Transparan,\nCepat & Bergaransi 30 Hari", 34, "#ffffff", True)
add_text("Hero_P", F1, 100, 270, "Solusi perbaikan motherboard, IC power, dan upgrade komponen\ndilengkapi live dual-evidence photo dan SLA perbaikan 24 jam.", 15, "#94a3b8")

# Button Hero CTA Reservasi
btn_f1_booking = add_rect("Btn_Hero_Booking", F1, 100, 340, 260, 52, "#0284c7", 12)
add_text("Btn_Hero_Txt", F1, 130, 356, "Reservasi Servis Sekarang ->", 15, "#ffffff", True)

# Quick Tracking Widget
add_rect("Track_Widget", F1, 100, 415, 450, 80, "#162235", 12, "#24334a")
add_text("Track_Lbl", F1, 120, 425, "Lacak Tiket Servis Cepat:", 11, "#94a3b8", True)
add_rect("Inp_Track", F1, 120, 445, 230, 40, "#0a121e", 8, "#2d3d56")
add_text("Inp_Track_Txt", F1, 135, 456, "#SRV-2026-001", 13, "#cbd5e1")

# Button Lacak Tiket
btn_f1_track = add_rect("Btn_Track_Ticket", F1, 360, 445, 170, 40, "#059669", 8)
add_text("Btn_Track_Txt", F1, 405, 456, "Lacak Tiket", 13, "#ffffff", True)

# 4 Bento Cards
add_text("Sec_Layanan", F1, 60, 545, "Layanan Perbaikan Hardware Unggulan", 22, "#ffffff", True)

add_rect("Bento_1", F1, 60, 585, 305, 340, "#111a2e", 16, "#1e2d44")
add_text("B1_Title", F1, 85, 615, "Motherboard & IC Power", 17, "#ffffff", True)
add_text("B1_Desc", F1, 85, 650, "Perbaikan mati total, no display, short circuit VCore dengan mikroskop & multimeter.", 13, "#94a3b8")
add_text("B1_Price", F1, 85, 880, "Mulai Rp 250.000", 15, "#38bdf8", True)

add_rect("Bento_2", F1, 395, 585, 305, 340, "#111a2e", 16, "#1e2d44")
add_text("B2_Title", F1, 420, 615, "Cleaning & Thermal Paste", 17, "#ffffff", True)
add_text("B2_Desc", F1, 420, 650, "Pembersihan debu kipas pendingin & repaste Arctic MX-4 suhu dingin maksimal.", 13, "#94a3b8")
add_text("B2_Price", F1, 420, 880, "Mulai Rp 85.000", 15, "#38bdf8", True)

add_rect("Bento_3", F1, 730, 585, 305, 340, "#111a2e", 16, "#1e2d44")
add_text("B3_Title", F1, 755, 615, "Upgrade SSD & RAM", 17, "#ffffff", True)
add_text("B3_Desc", F1, 755, 650, "Upgrade SSD NVMe PCIe Gen4 dan RAM DDR4/DDR5 garansi toko 30 hari.", 13, "#94a3b8")
add_text("B3_Price", F1, 755, 880, "Mulai Rp 200.000", 15, "#38bdf8", True)

add_rect("Bento_4", F1, 1065, 585, 305, 340, "#111a2e", 16, "#1e2d44")
add_text("B4_Title", F1, 1090, 615, "Ganti Layar LCD & Keyboard", 17, "#ffffff", True)
add_text("B4_Desc", F1, 1090, 650, "Penggantian layar pecah/blank dan tombol keyboard rusak bergaransi resmi.", 13, "#94a3b8")
add_text("B4_Price", F1, 1090, 880, "Mulai Rp 350.000", 15, "#38bdf8", True)


# -------------------------------------------------------------------------
# FRAME 02: BOOKING FORM WIZARD
# -------------------------------------------------------------------------
F2 = add_frame("02_Booking_Form", 1640, 100, 1440, 960, "#f8fafc")

add_rect("B_Nav", F2, 0, 0, 1440, 72, "#ffffff", 0, "#e2e8f0")
add_text("B_Title", F2, 60, 24, "SerComp Booking Wizard - 4 Langkah Cepat", 18, "#0f172a", True)

btn_f2_back = add_rect("Btn_Back_Home", F2, 1240, 16, 140, 40, "#f1f5f9", 8, "#cbd5e1")
add_text("Btn_Back_Txt", F2, 1255, 27, "<- Kembali ke Home", 12, "#475569", True)

# Stepper
add_rect("Step_Card", F2, 160, 95, 1120, 60, "#ffffff", 12, "#e2e8f0")
add_text("S1", F2, 210, 115, "1. Data Diri", 14, "#0284c7", True)
add_text("S2", F2, 490, 115, "2. Perangkat", 14, "#0284c7", True)
add_text("S3", F2, 770, 115, "3. Kerusakan", 14, "#0284c7", True)
add_text("S4", F2, 1050, 115, "4. Ringkasan", 14, "#0284c7", True)

# Form Fields Card
add_rect("F_Card", F2, 160, 180, 740, 740, "#ffffff", 16, "#e2e8f0")
add_text("F_H1", F2, 200, 215, "Konfirmasi Data Reservasi Servis", 22, "#0f172a", True)

add_text("FL_1", F2, 200, 270, "Nama Lengkap Konsumen:", 13, "#64748b", True)
add_rect("FI_1", F2, 200, 295, 660, 46, "#f8fafc", 8, "#cbd5e1")
add_text("FV_1", F2, 215, 310, "Muhammad Farhan", 14, "#0f172a")

add_text("FL_2", F2, 200, 360, "Nomor WhatsApp (Aktif):", 13, "#64748b", True)
add_rect("FI_2", F2, 200, 385, 660, 46, "#f8fafc", 8, "#cbd5e1")
add_text("FV_2", F2, 215, 400, "0812-9876-5432", 14, "#0f172a")

add_text("FL_3", F2, 200, 450, "Tipe & Model Perangkat:", 13, "#64748b", True)
add_rect("FI_3", F2, 200, 475, 660, 46, "#f8fafc", 8, "#cbd5e1")
add_text("FV_3", F2, 215, 490, "Laptop ASUS ROG Zephyrus G14 (2022)", 14, "#0f172a")

add_text("FL_4", F2, 200, 540, "Keluhan & Gejala Kerusakan:", 13, "#64748b", True)
add_rect("FI_4", F2, 200, 565, 660, 80, "#f8fafc", 8, "#cbd5e1")
add_text("FV_4", F2, 215, 580, "Mati total setelah rendering 3D, suhu sangat panas dan tercium bau gosong.", 13, "#0f172a")

btn_f2_submit = add_rect("Btn_Submit_Booking", F2, 200, 820, 660, 56, "#0284c7", 12)
add_text("Btn_Sub_Txt", F2, 400, 838, "Konfirmasi & Buat Tiket Servis ->", 16, "#ffffff", True)

# Sidebar Card
add_rect("S_Card", F2, 940, 180, 340, 420, "#ffffff", 16, "#e2e8f0")
add_text("SC_Title", F2, 970, 215, "Ringkasan Jaminan Layanan", 16, "#0f172a", True)
add_text("SC_I1", F2, 970, 260, "Biaya Cek Fisik Awal:", 12, "#64748b")
add_text("SC_V1", F2, 970, 280, "GRATIS (Rp 0)", 16, "#059669", True)
add_text("SC_I2", F2, 970, 330, "Target Batas SLA Diagnosa:", 12, "#64748b")
add_text("SC_V2", F2, 970, 350, "Maksimal 24 Jam Kerja", 16, "#0284c7", True)
add_text("SC_I3", F2, 970, 400, "Garansi Resmi Toko:", 12, "#64748b")
add_text("SC_V3", F2, 970, 420, "30 Hari Perlindungan Penuh", 16, "#d97706", True)


# -------------------------------------------------------------------------
# FRAME 03: TRACKING PORTAL TRIAGE
# -------------------------------------------------------------------------
F3 = add_frame("03_Tracking_Portal_Triage", 3180, 100, 1440, 960, "#f8fafc")

add_rect("T1_Nav", F3, 0, 0, 1440, 72, "#ffffff", 0, "#e2e8f0")
add_text("T1_Brand", F3, 60, 24, "Portal Konsumen - Lacak Tiket Servis", 18, "#0f172a", True)

add_rect("T1_Main", F3, 160, 110, 1120, 800, "#ffffff", 16, "#e2e8f0")
add_rect("T1_Badge_Bg", F3, 200, 145, 230, 32, "#fef3c7", 16, "#fde68a")
add_text("T1_Badge_Txt", F3, 215, 153, "TAHAP 1: TRIAGE / CEK FISIK", 11, "#92400e", True)

add_text("T1_Ticket", F3, 200, 195, "Tiket #SRV-2026-001", 28, "#0f172a", True)
add_text("T1_Sub", F3, 200, 240, "ASUS ROG Zephyrus G14 &bull; Pemilik: Muhammad Farhan (0812-9876-5432)", 14, "#64748b")

# Stepper line
add_rect("Prog_Bg", F3, 200, 290, 1040, 8, "#e2e8f0", 4)
add_rect("Prog_Active", F3, 200, 290, 200, 8, "#0284c7", 4)
add_text("PS1", F3, 200, 310, "[x] Drop-Off", 12, "#0284c7", True)
add_text("PS2", F3, 400, 310, "[o] Triage Fisik", 12, "#0284c7", True)
add_text("PS3", F3, 610, 310, "[ ] Approval Biaya", 12, "#94a3b8")
add_text("PS4", F3, 820, 310, "[ ] Pengerjaan", 12, "#94a3b8")
add_text("PS5", F3, 1040, 310, "[ ] Selesai", 12, "#94a3b8")

# Intake Photos Card
add_text("Photo_Head", F3, 200, 370, "Bukti Foto Fisik Saat Drop-off di Workshop (Dual-Evidence)", 16, "#0f172a", True)
add_rect("Photo_1", F3, 200, 410, 500, 260, "#f1f5f9", 12, "#cbd5e1")
add_text("P1_Txt", F3, 220, 520, "[Foto Sisi Atas: Casing Mulus, Segel Toko Terpasang]", 14, "#475569")
add_rect("Photo_2", F3, 740, 410, 500, 260, "#f1f5f9", 12, "#cbd5e1")
add_text("P2_Txt", F3, 760, 520, "[Foto Sisi Bawah: Port Type-C & DC-Jack]", 14, "#475569")

btn_f3_approval = add_rect("Btn_To_Approval", F3, 200, 780, 1040, 60, "#059669", 12)
add_text("Btn_To_App_Txt", F3, 480, 800, "Simulasi: Diagnosa Selesai -> Buka Lembar Persetujuan Biaya & QRIS", 16, "#ffffff", True)


# -------------------------------------------------------------------------
# FRAME 04: TRACKING PORTAL APPROVAL & QRIS
# -------------------------------------------------------------------------
F4 = add_frame("04_Tracking_Portal_Approval", 4720, 100, 1440, 960, "#f8fafc")

add_rect("T4_Nav", F4, 0, 0, 1440, 72, "#ffffff", 0, "#e2e8f0")
add_text("T4_Brand", F4, 60, 24, "Lembar Persetujuan Biaya & Pembayaran QRIS", 18, "#0f172a", True)

add_rect("T4_Main", F4, 160, 110, 1120, 800, "#ffffff", 16, "#e2e8f0")
add_rect("T4_Badge", F4, 200, 145, 250, 32, "#e0f2fe", 16, "#bae6fd")
add_text("T4_Badge_Txt", F4, 215, 153, "TAHAP 3: PERSETUJUAN BIAYA", 11, "#0369a1", True)

add_text("T4_Title", F4, 200, 195, "Hasil Diagnosa & Rincian Komponen Terkunci", 24, "#0f172a", True)

# Table breakdown
add_rect("Tbl_Card", F4, 200, 250, 1040, 240, "#f8fafc", 12, "#e2e8f0")
add_text("Th_Desc", F4, 230, 275, "Deskripsi Layanan & Sparepart", 13, "#64748b", True)
add_text("Th_Sub", F4, 980, 275, "Subtotal", 13, "#64748b", True)

add_text("R1_D", F4, 230, 315, "Jasa Micro-soldering Motherboard (Short VCore)", 14, "#0f172a")
add_text("R1_V", F4, 980, 315, "Rp 350.000", 14, "#0f172a", True)

add_text("R2_D", F4, 230, 355, "Thermal Paste Arctic MX-4 (High Performance)", 14, "#0f172a")
add_text("R2_V", F4, 980, 355, "Rp 85.000", 14, "#0f172a", True)

add_text("R3_D", F4, 230, 395, "Kapasitor SMD Tantalum 330uF (2 Pcs)", 14, "#0f172a")
add_text("R3_V", F4, 980, 395, "Rp 65.000", 14, "#0f172a", True)

add_rect("Div_Tbl", F4, 230, 435, 980, 1, "#cbd5e1")
add_text("Tot_Lbl", F4, 230, 450, "TOTAL ESTIMASI BIAYA TERKUNCI:", 16, "#0f172a", True)
add_text("Tot_Val", F4, 960, 450, "Rp 500.000", 22, "#059669", True)

# QRIS Card
add_rect("QR_Card", F4, 200, 510, 1040, 170, "#f0fdf4", 14, "#bbf7d0")
add_rect("QR_Box", F4, 230, 530, 130, 130, "#ffffff", 10, "#86efac")
add_text("QR_Txt", F4, 270, 585, "[QRIS]", 18, "#059669", True)
add_text("QR_H", F4, 380, 545, "Pembayaran Cepat QRIS Statis / Dinamis", 18, "#065f46", True)
add_text("QR_P", F4, 380, 580, "Scan menggunakan GoPay, OVO, ShopeePay, BCA, atau Mandiri.\nSetelah bayar, SLA perbaikan 24 jam langsung dimulai otomatis.", 14, "#047857")

btn_f4_pay_qris = add_rect("Btn_Pay_QRIS", F4, 200, 780, 680, 56, "#059669", 12)
add_text("Btn_Pay_Txt", F4, 430, 798, "Setuju & Bayar QRIS Sekarang ->", 16, "#ffffff", True)

btn_f4_invoice = add_rect("Btn_Draft_Invoice", F4, 910, 780, 330, 56, "#0284c7", 12)
add_text("Btn_Drf_Txt", F4, 970, 798, "Lihat Faktur Invoice A4", 15, "#ffffff", True)


# -------------------------------------------------------------------------
# FRAME 05: TRACKING PORTAL HANDOVER & SLA
# -------------------------------------------------------------------------
F5 = add_frame("05_Tracking_Portal_Handover", 6260, 100, 1440, 960, "#f8fafc")

add_rect("T5_Nav", F5, 0, 0, 1440, 72, "#ffffff", 0, "#e2e8f0")
add_text("T5_Brand", F5, 60, 24, "Status Akhir: Unit Siap Diambil & Garansi Aktif", 18, "#0f172a", True)

add_rect("T5_Main", F5, 160, 110, 1120, 800, "#ffffff", 16, "#e2e8f0")
add_rect("T5_Badge", F5, 200, 145, 250, 32, "#d1fae5", 16, "#a7f3d0")
add_text("T5_Badge_Txt", F5, 215, 153, "TAHAP 6: SELESAI & BERGARANSI", 11, "#065f46", True)

add_text("T5_Title", F5, 200, 195, "Servis Selesai - SLA 24 Jam Tercapai!", 26, "#0f172a", True)
add_text("T5_SLA", F5, 200, 240, "Waktu Pengerjaan: 18 Jam 42 Menit (Target SLA < 24 Jam Terpenuhi)", 15, "#059669", True)

# e-Warranty Card
add_rect("W_Card", F5, 200, 290, 1040, 230, "#eff6ff", 14, "#bfdbfe")
add_text("W_T", F5, 230, 320, "Kartu Garansi Digital SerComp (e-Warranty 30 Hari)", 18, "#1e40af", True)
add_text("W_I1", F5, 230, 360, "Nomor Polis Garansi:", 12, "#64748b")
add_text("W_V1", F5, 230, 380, "WAR-2026-001 (Aktif s/d 21 Desember 2026)", 16, "#1e3a8a", True)
add_text("W_I2", F5, 230, 420, "Cakupan Garansi:", 12, "#64748b")
add_text("W_V2", F5, 230, 440, "Jasa Micro-soldering IC Power + Bebas Biaya Pengecekan Ulang", 14, "#1e3a8a")

btn_f5_invoice = add_rect("Btn_Print_Inv", F5, 200, 560, 500, 56, "#0284c7", 12)
add_text("Btn_Print_Txt", F5, 330, 578, "Cetak Faktur Invoice Resmi A4", 15, "#ffffff", True)

btn_f5_new_booking = add_rect("Btn_New_Book", F5, 740, 560, 500, 56, "#059669", 12)
add_text("Btn_New_Txt", F5, 870, 578, "Buat Reservasi Servis Baru", 15, "#ffffff", True)


# =========================================================================
# ROW 2: WORKSHOP OPERATIONS (y=1180)
# =========================================================================

# -------------------------------------------------------------------------
# FRAME 06: TECHNICIAN LOGIN
# -------------------------------------------------------------------------
F6 = add_frame("06_Technician_Login", 100, 1180, 1440, 960, "#090d16")

add_rect("L_Box", F6, 470, 180, 500, 600, "#121a29", 20, "#1e293b")
add_rect("L_Logo", F6, 690, 220, 60, 60, "#0284c7", 14)
add_text("L_Logo_Txt", F6, 705, 235, "SC", 24, "#ffffff", True)
add_text("L_Title", F6, 560, 310, "Login Portal Workshop", 24, "#ffffff", True)
add_text("L_Sub", F6, 550, 350, "Khusus Staf Teknisi & Administrator", 14, "#94a3b8")

add_text("L_User", F6, 520, 400, "Email / NIP:", 12, "#94a3b8")
add_rect("Inp_U", F6, 520, 425, 400, 46, "#090d16", 8, "#2d3d56")
add_text("Val_U", F6, 540, 440, "admin@sercomp.com", 14, "#ffffff")

add_text("L_Pass", F6, 520, 490, "Kata Sandi:", 12, "#94a3b8")
add_rect("Inp_P", F6, 520, 515, 400, 46, "#090d16", 8, "#2d3d56")
add_text("Val_P", F6, 540, 530, "••••••••••••", 14, "#ffffff")

btn_f6_admin = add_rect("Btn_Log_Admin", F6, 520, 590, 400, 50, "#0284c7", 10)
add_text("Btn_Adm_Txt", F6, 620, 606, "Masuk sebagai Admin ->", 14, "#ffffff", True)

btn_f6_tech = add_rect("Btn_Log_Tech", F6, 520, 655, 400, 46, "#059669", 10)
add_text("Btn_Tech_Txt", F6, 615, 670, "Masuk sebagai Teknisi ->", 14, "#ffffff", True)

btn_f6_home = add_rect("Btn_Back_Cons", F6, 520, 715, 400, 40, "#1e293b", 10)
add_text("Btn_Home_Txt", F6, 630, 726, "<- Kembali ke Beranda", 12, "#94a3b8")


# -------------------------------------------------------------------------
# FRAME 07: TECHNICIAN DASHBOARD KPI
# -------------------------------------------------------------------------
F7 = add_frame("07_Technician_Dashboard_KPI", 1640, 1180, 1440, 960, "#f8fafc")

add_rect("Dash_Side", F7, 0, 0, 260, 960, "#ffffff", 0, "#e2e8f0")
add_text("Dash_Br", F7, 30, 30, "SerComp Admin", 18, "#0f172a", True)

add_rect("Nav_D_Dash", F7, 15, 80, 230, 40, "#e0f2fe", 8)
add_text("Nav_D_Dash_Txt", F7, 30, 92, "Dashboard KPI", 13, "#0284c7", True)

btn_f7_orders = add_rect("Nav_D_Orders", F7, 15, 130, 230, 40, "#ffffff", 8)
add_text("Nav_D_Orders_Txt", F7, 30, 142, "Antrean Servis (24)", 13, "#475569")

btn_f7_workbench = add_rect("Nav_D_WB", F7, 15, 180, 230, 40, "#ffffff", 8)
add_text("Nav_D_WB_Txt", F7, 30, 192, "Meja Kerja Diagnosa", 13, "#475569")

btn_f7_sparepart = add_rect("Nav_D_SP", F7, 15, 230, 230, 40, "#ffffff", 8)
add_text("Nav_D_SP_Txt", F7, 30, 242, "Stok Suku Cadang", 13, "#475569")

btn_f7_cashier = add_rect("Nav_D_Cash", F7, 15, 280, 230, 40, "#ffffff", 8)
add_text("Nav_D_Cash_Txt", F7, 30, 292, "Kasir & Penyerahan", 13, "#475569")

btn_f7_crm = add_rect("Nav_D_CRM", F7, 15, 330, 230, 40, "#ffffff", 8)
add_text("Nav_D_CRM_Txt", F7, 30, 342, "Customer CRM & BI", 13, "#475569")

btn_f7_logout = add_rect("Nav_D_Logout", F7, 15, 900, 230, 36, "#fee2e2", 8)
add_text("Nav_D_Log_Txt", F7, 80, 910, "Keluar Sistem", 12, "#991b1b", True)

add_text("Dash_Head", F7, 290, 40, "Dasbor KPI Workshop Eksekutif", 24, "#0f172a", True)

add_rect("KPI1", F7, 290, 90, 260, 120, "#ffffff", 12, "#e2e8f0")
add_text("K1_T", F7, 310, 110, "Total Omzet Servis", 12, "#64748b")
add_text("K1_V", F7, 310, 140, "Rp 48.750.000", 22, "#059669", True)

add_rect("KPI2", F7, 570, 90, 260, 120, "#ffffff", 12, "#e2e8f0")
add_text("K2_T", F7, 590, 110, "Kepatuhan SLA 24h", 12, "#64748b")
add_text("K2_V", F7, 590, 140, "98.2%", 22, "#0284c7", True)

add_rect("KPI3", F7, 850, 90, 260, 120, "#ffffff", 12, "#e2e8f0")
add_text("K3_T", F7, 870, 110, "Kepuasan CSAT", 12, "#64748b")
add_text("K3_V", F7, 870, 140, "4.92 / 5.0", 22, "#d97706", True)

add_rect("KPI4", F7, 1130, 90, 260, 120, "#ffffff", 12, "#e2e8f0")
add_text("K4_T", F7, 1150, 110, "Antrean Tiket Aktif", 12, "#64748b")
add_text("K4_V", F7, 1150, 140, "24 Unit", 22, "#7c3aed", True)


# -------------------------------------------------------------------------
# FRAME 08: SERVICE ORDERS QUEUE
# -------------------------------------------------------------------------
F8 = add_frame("08_Service_Orders_Queue", 3180, 1180, 1440, 960, "#f8fafc")

add_text("Ord_T", F8, 60, 40, "Daftar 24 Antrean Servis Unit Workshop", 24, "#0f172a", True)

add_rect("Tbl_O", F8, 60, 100, 1320, 800, "#ffffff", 14, "#e2e8f0")
add_text("O1", F8, 90, 130, "No. Tiket", 13, "#64748b", True)
add_text("O2", F8, 260, 130, "Pelanggan", 13, "#64748b", True)
add_text("O3", F8, 480, 130, "Perangkat & Kerusakan", 13, "#64748b", True)
add_text("O4", F8, 850, 130, "Status Pengerjaan", 13, "#64748b", True)
add_text("O5", F8, 1150, 130, "Aksi Teknisi", 13, "#64748b", True)

add_text("R1_T", F8, 90, 190, "#SRV-2026-001", 14, "#0284c7", True)
add_text("R1_C", F8, 260, 190, "Muhammad Farhan", 14, "#0f172a", True)
add_text("R1_D", F8, 480, 190, "ASUS ROG Zephyrus G14 (Short VCore)", 14, "#0f172a")
add_rect("R1_S", F8, 850, 180, 160, 30, "#e0f2fe", 8)
add_text("R1_ST", F8, 870, 187, "Sedang Dikerjakan", 11, "#0369a1", True)

btn_f8_open_wb = add_rect("Btn_Open_WB", F8, 1140, 175, 180, 38, "#0284c7", 8)
add_text("Btn_WB_T", F8, 1160, 186, "Buka Meja Kerja ->", 12, "#ffffff", True)


# -------------------------------------------------------------------------
# FRAME 09: TECHNICIAN WORKBENCH
# -------------------------------------------------------------------------
F9 = add_frame("09_Technician_Workbench", 4720, 1180, 1440, 960, "#f8fafc")

add_text("WB_T", F9, 60, 40, "Meja Kerja Diagnosa & Hardware Repair - #SRV-2026-001", 24, "#0f172a", True)

add_rect("M_Card", F9, 60, 100, 600, 380, "#ffffff", 14, "#e2e8f0")
add_text("M_T", F9, 90, 130, "Log Pengukuran Multimeter & Osiloskop", 18, "#0f172a", True)
add_text("M_L1", F9, 90, 180, "Tegangan Utama 19V DC-IN:", 14, "#64748b")
add_text("M_V1", F9, 400, 180, "NORMAL (19.4V)", 14, "#059669", True)
add_text("M_L2", F9, 90, 230, "Jalur 3.3V / 5V Standby:", 14, "#64748b")
add_text("M_V2", F9, 400, 230, "NORMAL (Stable)", 14, "#059669", True)
add_text("M_L3", F9, 90, 280, "Jalur VCore CPU 1.05V:", 14, "#64748b")
add_text("M_V3", F9, 400, 280, "SHORT (0.02 Ohm)", 14, "#dc2626", True)

btn_f9_parts = add_rect("Btn_Get_Parts", F9, 90, 380, 540, 50, "#0284c7", 10)
add_text("Btn_Get_P_T", F9, 240, 396, "Ambil Part dari Gudang Spareparts ->", 14, "#ffffff", True)

add_rect("Fin_Card", F9, 700, 100, 680, 180, "#f0fdf4", 14, "#bbf7d0")
add_text("Fin_T", F9, 740, 130, "Penyelesaian Servis & Penerbitan Faktur", 18, "#065f46", True)
add_text("Fin_D", F9, 740, 170, "Unit telah lolos uji QC 3DMark & stress-test 1 jam. Terbitkan faktur invoice.", 13, "#047857")

btn_f9_invoice = add_rect("Btn_Done_Inv", F9, 740, 210, 300, 46, "#059669", 10)
add_text("Btn_D_Inv_T", F9, 780, 225, "Selesaikan & Buka Faktur A4", 13, "#ffffff", True)

btn_f9_cashier = add_rect("Btn_Send_Cash", F9, 1060, 210, 280, 46, "#d97706", 10)
add_text("Btn_S_Cash_T", F9, 1100, 225, "Serahkan ke Kasir POS", 13, "#ffffff", True)


# -------------------------------------------------------------------------
# FRAME 10: SPAREPARTS INVENTORY
# -------------------------------------------------------------------------
F10 = add_frame("10_Spareparts_Inventory", 6260, 1180, 1440, 960, "#f8fafc")

add_text("SP_T", F10, 60, 40, "Manajemen Stok Suku Cadang (16 SKU)", 24, "#0f172a", True)

btn_f10_back_wb = add_rect("Btn_Back_WB", F10, 1200, 35, 180, 40, "#0284c7", 8)
add_text("Btn_Back_WB_Txt", F10, 1220, 47, "<- Kembali ke Meja Kerja", 12, "#ffffff", True)

add_rect("P1", F10, 60, 100, 300, 180, "#ffffff", 12, "#e2e8f0")
add_text("P1_N", F10, 80, 130, "SSD NVMe 512GB Gen4", 16, "#0f172a", True)
add_text("P1_S", F10, 80, 160, "Stok: 14 Pcs", 14, "#059669", True)
add_text("P1_P", F10, 80, 220, "Rp 550.000", 16, "#0284c7", True)

add_rect("P2", F10, 400, 100, 300, 180, "#ffffff", 12, "#e2e8f0")
add_text("P2_N", F10, 420, 130, "RAM DDR4 16GB 3200MHz", 16, "#0f172a", True)
add_text("P2_S", F10, 420, 160, "Stok: 8 Pcs", 14, "#059669", True)
add_text("P2_P", F10, 420, 220, "Rp 450.000", 16, "#0284c7", True)


# =========================================================================
# ROW 3: BILLING, POS & ANALYTICS (y=2260)
# =========================================================================

# -------------------------------------------------------------------------
# FRAME 11: INVOICE RECEIPT A4
# -------------------------------------------------------------------------
F11 = add_frame("11_Invoice_Receipt_A4", 100, 2260, 794, 1123, "#ffffff")

add_text("Inv_B", F11, 50, 50, "SerComp Workshop", 24, "#0284c7", True)
add_text("Inv_T", F11, 500, 50, "FAKTUR INVOICE RESMI", 18, "#0f172a", True)
add_text("Inv_N", F11, 500, 80, "No: INV-2026-001", 14, "#64748b")
add_rect("Inv_St", F11, 500, 110, 120, 36, "#d1fae5", 8, "#059669")
add_text("Inv_St_T", F11, 535, 122, "LUNAS", 14, "#059669", True)

btn_f11_dash = add_rect("Btn_Inv_Dash", F11, 50, 1020, 320, 50, "#0284c7", 10)
add_text("Btn_Inv_D_T", F11, 120, 1037, "<- Kembali ke Dashboard KPI", 14, "#ffffff", True)

btn_f11_cashier = add_rect("Btn_Inv_Cash", F11, 400, 1020, 340, 50, "#059669", 10)
add_text("Btn_Inv_C_T", F11, 490, 1037, "Buka Kasir POS ->", 14, "#ffffff", True)


# -------------------------------------------------------------------------
# FRAME 12: KASIR POS
# -------------------------------------------------------------------------
F12 = add_frame("12_Cashier_POS_Handover", 1640, 2260, 1440, 960, "#f8fafc")

add_text("Cash_T", F12, 60, 40, "Kasir POS & Meja Serah Terima Unit", 24, "#0f172a", True)

btn_f12_invoice = add_rect("Btn_Cash_Print", F12, 1200, 35, 180, 40, "#059669", 8)
add_text("Btn_Cash_P_T", F12, 1225, 47, "Cetak Invoice A4", 12, "#ffffff", True)


# -------------------------------------------------------------------------
# FRAME 13: CUSTOMER CRM BI
# -------------------------------------------------------------------------
F13 = add_frame("13_Customer_CRM_BI", 3180, 2260, 1440, 960, "#f8fafc")

add_text("CRM_T", F13, 60, 40, "Customer Relationship Management (CRM) & Tugas BI", 24, "#0f172a", True)

btn_f13_orders = add_rect("Btn_CRM_Orders", F13, 1200, 35, 180, 40, "#0284c7", 8)
add_text("Btn_CRM_O_T", F13, 1220, 47, "Lihat Antrean Tiket", 12, "#ffffff", True)


# =========================================================================
# PROTOTYPE INTERACTIONS (CONNECTED WIRES)
# =========================================================================
print("Connecting Prototype Interactions with exact node IDs...")

# Flow 1: Consumer
add_interaction(btn_f1_booking, F2, "onClick", "slideIn", 300)
add_interaction(btn_f1_track, F3, "onClick", "smartAnimate", 250)
add_interaction(btn_f1_login, F6, "onClick", "dissolve", 200)

add_interaction(btn_f2_submit, F3, "onClick", "smartAnimate", 350)
add_interaction(btn_f2_back, F1, "onClick", "slideIn", 250)

add_interaction(btn_f3_approval, F4, "onClick", "smartAnimate", 300)

add_interaction(btn_f4_pay_qris, F5, "onClick", "smartAnimate", 350)
add_interaction(btn_f4_invoice, F11, "onClick", "dissolve", 200)

add_interaction(btn_f5_invoice, F11, "onClick", "dissolve", 200)
add_interaction(btn_f5_new_booking, F2, "onClick", "slideIn", 300)

# Flow 2: Workshop
add_interaction(btn_f6_admin, F7, "onClick", "slideIn", 300)
add_interaction(btn_f6_tech, F8, "onClick", "slideIn", 300)
add_interaction(btn_f6_home, F1, "onClick", "slideIn", 250)

add_interaction(btn_f7_orders, F8, "onClick", "smartAnimate", 250)
add_interaction(btn_f7_workbench, F9, "onClick", "smartAnimate", 250)
add_interaction(btn_f7_sparepart, F10, "onClick", "smartAnimate", 250)
add_interaction(btn_f7_cashier, F12, "onClick", "smartAnimate", 250)
add_interaction(btn_f7_crm, F13, "onClick", "smartAnimate", 250)
add_interaction(btn_f7_logout, F6, "onClick", "dissolve", 200)

add_interaction(btn_f8_open_wb, F9, "onClick", "slideIn", 300)

add_interaction(btn_f9_parts, F10, "onClick", "slideIn", 300)
add_interaction(btn_f9_invoice, F11, "onClick", "smartAnimate", 350)
add_interaction(btn_f9_cashier, F12, "onClick", "slideIn", 300)

add_interaction(btn_f10_back_wb, F9, "onClick", "slideIn", 250)

# Flow 3: Billing & POS
add_interaction(btn_f11_dash, F7, "onClick", "dissolve", 200)
add_interaction(btn_f11_cashier, F12, "onClick", "slideIn", 250)

add_interaction(btn_f12_invoice, F11, "onClick", "dissolve", 200)
add_interaction(btn_f13_orders, F8, "onClick", "slideIn", 250)

# Flow Starting Points
add_flow(F1, "Alur 1: Konsumen & Reservasi")
add_flow(F6, "Alur 2: Workshop Teknisi")
add_flow(F7, "Alur 3: Kasir, Faktur & BI")

print(f"Total commands to execute: {len(commands)}")

# Write JSON
script_file = "build_fully_editable.json"
with open(script_file, "w", encoding="utf-8") as f:
    json.dump(commands, f, indent=2)

print("Compiling with figcraft-cli...")
res = subprocess.run([
    FIGCRAFT_CLI,
    "run", script_file, "--out", OUT_FIGCRAFT
], capture_output=True, text=True)

print("Return code:", res.returncode)
print("STDERR:", res.stderr)

shutil.copy2(OUT_FIGCRAFT, PUBLIC_FIGCRAFT)
print("Successfully generated fully-editable FigCraft document at:", OUT_FIGCRAFT)
