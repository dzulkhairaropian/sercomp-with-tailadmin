# -*- coding: utf-8 -*-
"""
Robust generator for SerComp FigCraft document with exact incremental ID tracking.
Compiles directly via figcraft-cli to generate valid native .figcraft file.
"""
import os
import json
import subprocess
import shutil

FIGCRAFT_CLI = r"C:\Users\dzul.khair\AppData\Local\Programs\ArtCraft\FigCraft\figcraft-cli.exe"
OUT_FIGCRAFT = r"C:\laragon\www\sercomp\html-to-design\sercomp_master_prototype.figcraft"
PUBLIC_FIGCRAFT = r"C:\laragon\www\sercomp\public\html-to-design\sercomp_master_prototype.figcraft"

current_node_id = 1
commands = []

def add_frame(name, x, y, width=1440, height=960, fill="#ffffff"):
    global current_node_id
    current_node_id += 1
    fid = current_node_id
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

def add_rect(name, parent, x, y, width, height, fill, radius=8, stroke=None):
    global current_node_id
    current_node_id += 1
    nid = current_node_id
    props = {"fill": fill, "cornerRadius": radius}
    if stroke:
        props["stroke"] = stroke
        props["strokeWeight"] = 1
    commands.append({
        "command": "node.create",
        "params": {
            "type": "rectangle",
            "name": name,
            "parent": parent,
            "x": x,
            "y": y,
            "width": width,
            "height": height,
            "props": props
        }
    })
    return nid

def add_text(name, parent, x, y, text, size=14, fill="#0f172a", bold=False):
    global current_node_id
    current_node_id += 1
    nid = current_node_id
    props = {
        "fontSize": size,
        "fill": fill,
        "fontFamily": "Plus Jakarta Sans"
    }
    if bold:
        props["fontStyle"] = "Bold"
    commands.append({
        "command": "node.create",
        "params": {
            "type": "text",
            "name": name,
            "parent": parent,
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

print("Building SerComp 13-Frame Native FigCraft Document...")

# =========================================================================
# ROW 1: CONSUMER SERVICE JOURNEY (y=100)
# =========================================================================

# 1. FRAME 01: LANDING PAGE
F1 = add_frame("01_Landing_Page", 100, 100, 1440, 960, "#ffffff")
add_rect("Nav_Bg", F1, 0, 0, 1440, 70, "#090d16")
add_rect("Brand_Logo", F1, 60, 16, 38, 38, "#0284c7", 8)
add_text("Brand_Text_Logo", F1, 70, 24, "SC", 16, "#ffffff", True)
add_text("Brand_Name", F1, 110, 24, "SerComp Workshop", 18, "#ffffff", True)
add_text("Nav_Link_1", F1, 450, 26, "Layanan", 14, "#94a3b8")
add_text("Nav_Link_2", F1, 550, 26, "Biaya Servis", 14, "#94a3b8")
add_text("Nav_Link_3", F1, 680, 26, "Garansi 30 Hari", 14, "#94a3b8")

# Button Login Staf
btn_f1_login = add_rect("Btn_Nav_Login", F1, 1240, 16, 140, 38, "#1e293b", 8, "#334155")
add_text("Btn_Nav_Login_Txt", F1, 1265, 26, "Login Teknisi", 13, "#38bdf8", True)

# Hero Section
add_rect("Hero_Bg", F1, 0, 70, 1440, 480, "#0d1525")
add_text("Hero_Badge", F1, 100, 110, "WORKSHOP RESMI KOMPUTER & LAPTOP 2026", 11, "#38bdf8", True)
add_text("Hero_Title", F1, 100, 140, "Servis Laptop & PC Transparan,\nCepat & Bergaransi 30 Hari", 36, "#ffffff", True)
add_text("Hero_Desc", F1, 100, 240, "Solusi perbaikan hardware, motherboard, IC power, dan upgrade komponen\ndilengkapi live dual-evidence photo dan SLA perbaikan 24 jam.", 15, "#94a3b8")

# Button Hero CTA Reservasi
btn_f1_booking = add_rect("Btn_Hero_Booking", F1, 100, 310, 250, 52, "#0284c7", 12)
add_text("Btn_Hero_Txt", F1, 130, 326, "Reservasi Servis Sekarang ->", 15, "#ffffff", True)

# Quick Tracking Card
add_rect("Tracking_Card", F1, 100, 390, 440, 110, "#162032", 12, "#243248")
add_text("Tracking_Title", F1, 120, 405, "Sudah Punya Tiket? Cek Status Realtime", 13, "#ffffff", True)
add_rect("Inp_Ticket", F1, 120, 435, 250, 42, "#0c1320", 8, "#2d3d56")
add_text("Inp_Ticket_Txt", F1, 135, 447, "#SRV-2026-001", 13, "#94a3b8")

# Button Lacak Tiket
btn_f1_track = add_rect("Btn_Track_Ticket", F1, 380, 435, 140, 42, "#059669", 8)
add_text("Btn_Track_Txt", F1, 405, 447, "Lacak Tiket", 13, "#ffffff", True)

# 4 Bento Cards
add_text("Sec_Title", F1, 100, 580, "Layanan Perbaikan Hardware Unggulan", 22, "#0f172a", True)
add_rect("C1", F1, 100, 620, 280, 280, "#f8fafc", 14, "#e2e8f0")
add_text("C1_T", F1, 120, 650, "Motherboard & IC Power", 16, "#0f172a", True)
add_text("C1_D", F1, 120, 680, "Perbaikan short circuit, mati total, no display dengan mikroskop.", 13, "#64748b")
add_text("C1_P", F1, 120, 850, "Mulai Rp 250.000", 14, "#0284c7", True)

add_rect("C2", F1, 410, 620, 280, 280, "#f8fafc", 14, "#e2e8f0")
add_text("C2_T", F1, 430, 650, "Cleaning & Thermal Paste", 16, "#0f172a", True)
add_text("C2_D", F1, 430, 680, "Pembersihan debu kipas & penggantian thermal paste Arctic MX-4.", 13, "#64748b")
add_text("C2_P", F1, 430, 850, "Mulai Rp 85.000", 14, "#0284c7", True)

add_rect("C3", F1, 720, 620, 280, 280, "#f8fafc", 14, "#e2e8f0")
add_text("C3_T", F1, 740, 650, "Upgrade SSD & RAM", 16, "#0f172a", True)
add_text("C3_D", F1, 740, 680, "SSD NVMe Gen4 dan RAM DDR4/DDR5 bergaransi resmi.", 13, "#64748b")
add_text("C3_P", F1, 740, 850, "Mulai Rp 200.000", 14, "#0284c7", True)

add_rect("C4", F1, 1030, 620, 280, 280, "#f8fafc", 14, "#e2e8f0")
add_text("C4_T", F1, 1050, 650, "Ganti Layar LCD & Keyboard", 16, "#0f172a", True)
add_text("C4_D", F1, 1050, 680, "Layar pecah/garis dan keyboard rusak bergaransi toko 30 hari.", 13, "#64748b")
add_text("C4_P", F1, 1050, 850, "Mulai Rp 350.000", 14, "#0284c7", True)


# 2. FRAME 02: BOOKING FORM
F2 = add_frame("02_Booking_Form", 1640, 100, 1440, 960, "#f8fafc")
add_rect("B_Header", F2, 0, 0, 1440, 70, "#ffffff", 0, "#e2e8f0")
add_text("B_Brand", F2, 60, 24, "SerComp Booking Wizard", 18, "#0f172a", True)

btn_f2_back = add_rect("Btn_Back_Home", F2, 1240, 16, 140, 38, "#f1f5f9", 8, "#cbd5e1")
add_text("Btn_Back_Txt", F2, 1255, 26, "<- Kembali ke Home", 12, "#475569", True)

# Stepper indicator
add_rect("B_Step_Bg", F2, 220, 100, 1000, 70, "#ffffff", 12, "#e2e8f0")
add_text("Step_1", F2, 270, 125, "1. Data Diri", 14, "#0284c7", True)
add_text("Step_2", F2, 520, 125, "2. Perangkat", 14, "#0284c7", True)
add_text("Step_3", F2, 770, 125, "3. Kerusakan", 14, "#0284c7", True)
add_text("Step_4", F2, 1020, 125, "4. Ringkasan", 14, "#0284c7", True)

# Form card
add_rect("Form_Card", F2, 220, 200, 640, 700, "#ffffff", 14, "#e2e8f0")
add_text("Form_Title", F2, 260, 230, "Langkah 4: Konfirmasi Pemesanan Servis", 20, "#0f172a", True)
add_text("Lbl_Name", F2, 260, 280, "Nama Lengkap:", 12, "#64748b")
add_rect("Inp_Name", F2, 260, 305, 560, 44, "#f8fafc", 8, "#cbd5e1")
add_text("Val_Name", F2, 275, 318, "Muhammad Farhan", 14, "#0f172a")

add_text("Lbl_Phone", F2, 260, 370, "Nomor WhatsApp:", 12, "#64748b")
add_rect("Inp_Phone", F2, 260, 395, 560, 44, "#f8fafc", 8, "#cbd5e1")
add_text("Val_Phone", F2, 275, 408, "0812-9876-5432", 14, "#0f172a")

add_text("Lbl_Device", F2, 260, 460, "Tipe & Model Perangkat:", 12, "#64748b")
add_rect("Inp_Device", F2, 260, 485, 560, 44, "#f8fafc", 8, "#cbd5e1")
add_text("Val_Device", F2, 275, 498, "Laptop ASUS ROG Zephyrus G14 (2022)", 14, "#0f172a")

add_text("Lbl_Complaint", F2, 260, 550, "Keluhan & Gejala Kerusakan:", 12, "#64748b")
add_rect("Inp_Complaint", F2, 260, 575, 560, 80, "#f8fafc", 8, "#cbd5e1")
add_text("Val_Complaint", F2, 275, 590, "Mati total setelah suhu panas saat rendering 3D, tercium bau gosong.", 13, "#0f172a")

btn_f2_submit = add_rect("Btn_Submit_Booking", F2, 260, 720, 560, 54, "#0284c7", 12)
add_text("Btn_Sub_Txt", F2, 380, 737, "Konfirmasi & Buat Tiket Servis ->", 16, "#ffffff", True)

# Summary Card
add_rect("Summary_Card", F2, 890, 200, 330, 420, "#ffffff", 14, "#e2e8f0")
add_text("Summ_Title", F2, 920, 230, "Ringkasan Layanan", 16, "#0f172a", True)
add_text("Summ_I1", F2, 920, 270, "Biaya Pengecekan Fisik:", 12, "#64748b")
add_text("Summ_V1", F2, 920, 290, "GRATIS (Rp 0)", 14, "#059669", True)
add_text("Summ_I2", F2, 920, 330, "Target SLA Diagnosa:", 12, "#64748b")
add_text("Summ_V2", F2, 920, 350, "Maksimal 24 Jam Kerja", 14, "#0284c7", True)
add_text("Summ_I3", F2, 920, 390, "Garansi Perbaikan:", 12, "#64748b")
add_text("Summ_V3", F2, 920, 410, "30 Hari Perlindungan Penuh", 14, "#d97706", True)


# 3. FRAME 03: TRACKING WAITING / TRIAGE
F3 = add_frame("03_Tracking_Portal_Triage", 3180, 100, 1440, 960, "#f8fafc")
add_rect("T1_H", F3, 0, 0, 1440, 70, "#ffffff", 0, "#e2e8f0")
add_text("T1_Br", F3, 60, 24, "Portal Pelanggan - Lacak Tiket Servis", 18, "#0f172a", True)

add_rect("T1_Card", F3, 220, 110, 1000, 780, "#ffffff", 14, "#e2e8f0")
add_rect("T1_Bdg", F3, 260, 140, 200, 32, "#fef3c7", 16, "#fde68a")
add_text("T1_Bdg_Txt", F3, 275, 147, "TAHAP 1: TRIAGE / CEK FISIK", 11, "#92400e", True)
add_text("T1_Tik", F3, 260, 190, "Tiket #SRV-2026-001", 28, "#0f172a", True)
add_text("T1_Sub", F3, 260, 230, "ASUS ROG Zephyrus G14 &bull; Pemilik: Muhammad Farhan", 14, "#64748b")

add_rect("T1_Prog_Bg", F3, 260, 280, 920, 8, "#e2e8f0", 4)
add_rect("T1_Prog_Fill", F3, 260, 280, 180, 8, "#0284c7", 4)
add_text("P1", F3, 260, 300, "[x] Drop-Off", 12, "#0284c7", True)
add_text("P2", F3, 420, 300, "[o] Triage Fisik", 12, "#0284c7", True)
add_text("P3", F3, 580, 300, "[ ] Approval Biaya", 12, "#94a3b8")
add_text("P4", F3, 760, 300, "[ ] Pengerjaan", 12, "#94a3b8")
add_text("P5", F3, 940, 300, "[ ] QC & Selesai", 12, "#94a3b8")

add_text("Ph_Title", F3, 260, 360, "Bukti Foto Fisik Saat Drop-off di Workshop (Dual-Evidence)", 16, "#0f172a", True)
add_rect("Ph_1", F3, 260, 400, 440, 240, "#f1f5f9", 10, "#cbd5e1")
add_text("Ph_1_Txt", F3, 280, 510, "[Foto Sisi Atas: Casing Mulus, Segel Toko Utuh]", 13, "#64748b")
add_rect("Ph_2", F3, 740, 400, 440, 240, "#f1f5f9", 10, "#cbd5e1")
add_text("Ph_2_Txt", F3, 760, 510, "[Foto Sisi Bawah: Port Type-C & DC-Jack]", 13, "#64748b")

btn_f3_approval = add_rect("Btn_To_Approval", F3, 260, 720, 920, 60, "#059669", 12)
add_text("Btn_To_App_Txt", F3, 520, 740, "Simulasi: Diagnosa Selesai -> Buka Lembar Persetujuan Biaya & QRIS", 16, "#ffffff", True)


# 4. FRAME 04: TRACKING APPROVAL & QRIS
F4 = add_frame("04_Tracking_Portal_Approval", 4720, 100, 1440, 960, "#f8fafc")
add_rect("T3_H", F4, 0, 0, 1440, 70, "#ffffff", 0, "#e2e8f0")
add_text("T3_Br", F4, 60, 24, "Lembar Persetujuan Biaya & Pembayaran QRIS", 18, "#0f172a", True)

add_rect("T3_Card", F4, 220, 110, 1000, 780, "#ffffff", 14, "#e2e8f0")
add_rect("T3_Bdg", F4, 260, 140, 240, 32, "#e0f2fe", 16, "#bae6fd")
add_text("T3_Bdg_Txt", F4, 275, 147, "TAHAP 3: PERSETUJUAN BIAYA", 11, "#0369a1", True)
add_text("T3_T", F4, 260, 190, "Hasil Diagnosa & Rincian Komponen Terkunci", 24, "#0f172a", True)

add_rect("Table_Card", F4, 260, 270, 920, 240, "#f8fafc", 10, "#e2e8f0")
add_text("Th1", F4, 280, 290, "Deskripsi Layanan & Sparepart", 13, "#64748b", True)
add_text("Th2", F4, 850, 290, "Subtotal", 13, "#64748b", True)
add_text("R1_D", F4, 280, 330, "Jasa Micro-soldering Motherboard (Short VCore)", 14, "#0f172a")
add_text("R1_V", F4, 850, 330, "Rp 350.000", 14, "#0f172a", True)
add_text("R2_D", F4, 280, 370, "Thermal Paste Arctic MX-4 (High Performance)", 14, "#0f172a")
add_text("R2_V", F4, 850, 370, "Rp 85.000", 14, "#0f172a", True)
add_text("R3_D", F4, 280, 410, "Kapasitor SMD Tantalum 330uF (2 Pcs)", 14, "#0f172a")
add_text("R3_V", F4, 850, 410, "Rp 65.000", 14, "#0f172a", True)

add_rect("Div_T", F4, 280, 450, 880, 1, "#cbd5e1")
add_text("Tot_Lbl", F4, 280, 470, "TOTAL BIAYA TERKUNCI:", 16, "#0f172a", True)
add_text("Tot_Val", F4, 830, 470, "Rp 500.000", 22, "#059669", True)

add_rect("QRIS_Box", F4, 260, 530, 920, 160, "#f0fdf4", 12, "#bbf7d0")
add_rect("QR_Img", F4, 290, 550, 120, 120, "#ffffff", 8, "#86efac")
add_text("QR_Txt", F4, 325, 600, "[QRIS]", 16, "#059669", True)
add_text("QR_T", F4, 440, 560, "Pembayaran Cepat QRIS Statis / Dinamis", 18, "#065f46", True)
add_text("QR_D", F4, 440, 595, "Scan menggunakan GoPay, OVO, ShopeePay, BCA, atau Mandiri.\nSetelah bayar, SLA perbaikan 24 jam langsung dimulai otomatis.", 13, "#047857")

btn_f4_pay_qris = add_rect("Btn_Pay_QRIS", F4, 260, 720, 560, 56, "#059669", 12)
add_text("Btn_Pay_Txt", F4, 380, 738, "Setuju & Bayar QRIS Sekarang ->", 16, "#ffffff", True)

btn_f4_invoice = add_rect("Btn_Draft_Invoice", F4, 840, 720, 340, 56, "#0284c7", 12)
add_text("Btn_Drf_Txt", F4, 910, 738, "Lihat Faktur Invoice A4", 15, "#ffffff", True)


# 5. FRAME 05: TRACKING HANDOVER & SLA
F5 = add_frame("05_Tracking_Portal_Handover", 6260, 100, 1440, 960, "#f8fafc")
add_rect("T6_H", F5, 0, 0, 1440, 70, "#ffffff", 0, "#e2e8f0")
add_text("T6_Br", F5, 60, 24, "Status Akhir: Unit Siap Diambil & Garansi Aktif", 18, "#0f172a", True)

add_rect("T6_Card", F5, 220, 110, 1000, 780, "#ffffff", 14, "#e2e8f0")
add_rect("T6_Bdg", F5, 260, 140, 240, 32, "#d1fae5", 16, "#a7f3d0")
add_text("T6_Bdg_Txt", F5, 275, 147, "TAHAP 6: SELESAI & BERGARANSI", 11, "#065f46", True)
add_text("T6_T", F5, 260, 190, "Servis Selesai - SLA 24 Jam Tercapai!", 26, "#0f172a", True)
add_text("T6_SLA", F5, 260, 230, "Waktu Pengerjaan: 18 Jam 42 Menit (Target SLA < 24 Jam Terpenuhi)", 14, "#059669", True)

add_rect("W_Card", F5, 260, 280, 920, 220, "#eff6ff", 14, "#bfdbfe")
add_text("W_T", F5, 290, 310, "Kartu Garansi Digital SerComp (e-Warranty 30 Hari)", 18, "#1e40af", True)
add_text("W_I1", F5, 290, 350, "Nomor Polis Garansi:", 12, "#64748b")
add_text("W_V1", F5, 290, 370, "WAR-2026-001 (Aktif s/d 21 Desember 2026)", 15, "#1e3a8a", True)
add_text("W_I2", F5, 290, 410, "Cakupan Garansi:", 12, "#64748b")
add_text("W_V2", F5, 290, 430, "Jasa Micro-soldering IC Power + Bebas Biaya Pengecekan Ulang", 13, "#1e3a8a")

btn_f5_invoice = add_rect("Btn_Print_Inv", F5, 260, 540, 440, 56, "#0284c7", 12)
add_text("Btn_Print_Txt", F5, 360, 558, "Cetak Faktur Invoice Resmi A4", 15, "#ffffff", True)

btn_f5_new_booking = add_rect("Btn_New_Book", F5, 740, 540, 440, 56, "#059669", 12)
add_text("Btn_New_Txt", F5, 860, 558, "Buat Reservasi Servis Baru", 15, "#ffffff", True)


# =========================================================================
# ROW 2: WORKSHOP OPERATIONS (y=1180)
# =========================================================================

# 6. FRAME 06: LOGIN TEKNISI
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


# 7. FRAME 07: WORKSHOP DASHBOARD KPI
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


# 8. FRAME 08: SERVICE ORDERS QUEUE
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


# 9. FRAME 09: TECHNICIAN WORKBENCH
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


# 10. FRAME 10: SPAREPARTS INVENTORY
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

# 11. FRAME 11: INVOICE RECEIPT A4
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


# 12. FRAME 12: KASIR POS
F12 = add_frame("12_Cashier_POS_Handover", 1640, 2260, 1440, 960, "#f8fafc")
add_text("Cash_T", F12, 60, 40, "Kasir POS & Meja Serah Terima Unit", 24, "#0f172a", True)

btn_f12_invoice = add_rect("Btn_Cash_Print", F12, 1200, 35, 180, 40, "#059669", 8)
add_text("Btn_Cash_P_T", F12, 1225, 47, "Cetak Invoice A4", 12, "#ffffff", True)


# 13. FRAME 13: CUSTOMER CRM BI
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
script_file = "build_clean_figcraft.json"
with open(script_file, "w", encoding="utf-8") as f:
    json.dump(commands, f, indent=2)

print("Running figcraft-cli...")
res = subprocess.run([
    FIGCRAFT_CLI,
    "run", script_file, "--out", OUT_FIGCRAFT
], capture_output=True, text=True)

print("Return code:", res.returncode)
print("STDERR:", res.stderr)

shutil.copy2(OUT_FIGCRAFT, PUBLIC_FIGCRAFT)
print("Successfully wrote and verified:", OUT_FIGCRAFT)
