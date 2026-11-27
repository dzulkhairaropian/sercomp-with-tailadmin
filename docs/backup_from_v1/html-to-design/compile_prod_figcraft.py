# -*- coding: utf-8 -*-
"""
Compile 100% Production-Identical SerComp FigCraft Document
Combines pixel-perfect production screenshots with interactive prototype hotspot wires.
"""
import os
import json
import subprocess
import shutil

FIGCRAFT_CLI = r"C:\Users\dzul.khair\AppData\Local\Programs\ArtCraft\FigCraft\figcraft-cli.exe"
BASE_DIR = r"C:\laragon\www\sercomp\html-to-design"
SHOTS_DIR = os.path.join(BASE_DIR, "screenshots")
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

def add_image_bg(parent_id, img_name, width=1440, height=960):
    global current_id
    current_id += 1
    iid = current_id
    img_path = os.path.join(SHOTS_DIR, img_name).replace(os.sep, "/")
    commands.append({
        "command": "image.place",
        "params": {
            "path": img_path,
            "parent": parent_id,
            "x": 0,
            "y": 0,
            "width": width,
            "height": height,
            "mode": "fill"
        }
    })
    return iid

def add_hotspot(name, parent_id, x, y, width, height):
    global current_id
    current_id += 1
    hid = current_id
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
            "props": {
                "fill": "#0284c7",
                "opacity": 0.01,
                "cornerRadius": 8
            }
        }
    })
    return hid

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

print("Generating 100% Production-Identical FigCraft Nodes...")

# =========================================================================
# ROW 1: CONSUMER JOURNEY (y=100)
# =========================================================================

# 1. Landing Page
F1 = add_frame("01_Landing_Page", 100, 100, 1440, 960)
add_image_bg(F1, "shot_01.png", 1440, 960)
hs_f1_booking = add_hotspot("Hotspot_Hero_Reservasi", F1, 130, 395, 230, 52)
hs_f1_track = add_hotspot("Hotspot_Lacak_Tiket", F1, 130, 470, 230, 48)
hs_f1_login = add_hotspot("Hotspot_Nav_Login", F1, 1260, 16, 120, 38)

# 2. Booking Form
F2 = add_frame("02_Booking_Form", 1640, 100, 1440, 960)
add_image_bg(F2, "shot_02.png", 1440, 960)
hs_f2_submit = add_hotspot("Hotspot_Submit_Booking", F2, 1000, 840, 280, 56)
hs_f2_back = add_hotspot("Hotspot_Back_Home", F2, 60, 16, 160, 38)

# 3. Tracking Portal: Triage
F3 = add_frame("03_Tracking_Portal_Triage", 3180, 100, 1440, 960)
add_image_bg(F3, "shot_03.png", 1440, 960)
hs_f3_approval = add_hotspot("Hotspot_To_Approval", F3, 1140, 240, 240, 54)
hs_f3_home = add_hotspot("Hotspot_T1_Home", F3, 60, 16, 160, 38)

# 4. Tracking Portal: Approval & QRIS
F4 = add_frame("04_Tracking_Portal_Approval", 4720, 100, 1440, 960)
add_image_bg(F4, "shot_04.png", 1440, 960)
hs_f4_pay_qris = add_hotspot("Hotspot_Pay_QRIS", F4, 1030, 840, 290, 60)
hs_f4_invoice = add_hotspot("Hotspot_View_Draft_Invoice", F4, 750, 840, 260, 60)

# 5. Tracking Portal: Handover & SLA
F5 = add_frame("05_Tracking_Portal_Handover", 6260, 100, 1440, 960)
add_image_bg(F5, "shot_05.png", 1440, 960)
hs_f5_invoice = add_hotspot("Hotspot_Print_Invoice_A4", F5, 370, 830, 260, 54)
hs_f5_new_booking = add_hotspot("Hotspot_New_Booking", F5, 660, 830, 240, 54)


# =========================================================================
# ROW 2: WORKSHOP OPERATIONS (y=1180)
# =========================================================================

# 6. Technician Login
F6 = add_frame("06_Technician_Login", 100, 1180, 1440, 960, "#090d16")
add_image_bg(F6, "shot_06.png", 1440, 960)
hs_f6_admin = add_hotspot("Hotspot_Login_Admin", F6, 540, 595, 360, 50)
hs_f6_tech = add_hotspot("Hotspot_Login_Tech", F6, 540, 660, 360, 46)
hs_f6_home = add_hotspot("Hotspot_Login_Back_Home", F6, 540, 725, 360, 38)

# 7. Dashboard KPI
F7 = add_frame("07_Technician_Dashboard_KPI", 1640, 1180, 1440, 960)
add_image_bg(F7, "shot_07.png", 1440, 960)
hs_f7_orders = add_hotspot("Hotspot_Nav_Orders", F7, 15, 170, 230, 42)
hs_f7_workbench = add_hotspot("Hotspot_Nav_Workbench", F7, 15, 220, 230, 42)
hs_f7_sparepart = add_hotspot("Hotspot_Nav_Sparepart", F7, 15, 270, 230, 42)
hs_f7_cashier = add_hotspot("Hotspot_Nav_Cashier", F7, 15, 320, 230, 42)
hs_f7_crm = add_hotspot("Hotspot_Nav_CRM", F7, 15, 370, 230, 42)
hs_f7_logout = add_hotspot("Hotspot_Nav_Logout", F7, 15, 900, 230, 38)

# 8. Service Orders Queue
F8 = add_frame("08_Service_Orders_Queue", 3180, 1180, 1440, 960)
add_image_bg(F8, "shot_08.png", 1440, 960)
hs_f8_open_wb = add_hotspot("Hotspot_Open_Workbench_001", F8, 1220, 305, 160, 40)
hs_f8_dash = add_hotspot("Hotspot_Orders_To_Dash", F8, 15, 120, 230, 42)

# 9. Technician Workbench
F9 = add_frame("09_Technician_Workbench", 4720, 1180, 1440, 960)
add_image_bg(F9, "shot_09.png", 1440, 960)
hs_f9_parts = add_hotspot("Hotspot_Get_Parts", F9, 1160, 235, 240, 46)
hs_f9_invoice = add_hotspot("Hotspot_Finish_Invoice", F9, 1160, 850, 240, 52)
hs_f9_cashier = add_hotspot("Hotspot_Send_Cashier", F9, 890, 850, 240, 52)

# 10. Spareparts Inventory
F10 = add_frame("10_Spareparts_Inventory", 6260, 1180, 1440, 960)
add_image_bg(F10, "shot_10.png", 1440, 960)
hs_f10_back_wb = add_hotspot("Hotspot_Back_Workbench", F10, 320, 75, 200, 40)
hs_f10_dash = add_hotspot("Hotspot_Parts_To_Dash", F10, 15, 120, 230, 42)


# =========================================================================
# ROW 3: BILLING, POS & BI (y=2260)
# =========================================================================

# 11. Invoice Receipt A4
F11 = add_frame("11_Invoice_Receipt_A4", 100, 2260, 794, 1123)
add_image_bg(F11, "shot_11.png", 794, 1123)
hs_f11_dash = add_hotspot("Hotspot_Inv_To_Dash", F11, 620, 35, 140, 38)
hs_f11_cashier = add_hotspot("Hotspot_Inv_To_Cashier", F11, 460, 35, 140, 38)

# 12. Cashier POS
F12 = add_frame("12_Cashier_POS_Handover", 1640, 2260, 1440, 960)
add_image_bg(F12, "shot_12.png", 1440, 960)
hs_f12_invoice = add_hotspot("Hotspot_Cash_Print_Inv", F12, 1200, 310, 160, 40)
hs_f12_dash = add_hotspot("Hotspot_Cash_To_Dash", F12, 15, 120, 230, 42)

# 13. Customer CRM BI
F13 = add_frame("13_Customer_CRM_BI", 3180, 2260, 1440, 960)
add_image_bg(F13, "shot_13.png", 1440, 960)
hs_f13_orders = add_hotspot("Hotspot_CRM_View_Orders", F13, 1220, 320, 160, 40)
hs_f13_dash = add_hotspot("Hotspot_CRM_To_Dash", F13, 15, 120, 230, 42)


# =========================================================================
# PROTOTYPE CONNECTIONS (WIRES)
# =========================================================================
print("Wiring Prototype Interactions...")

# Flow 1: Consumer
add_interaction(hs_f1_booking, F2, "onClick", "slideIn", 300)
add_interaction(hs_f1_track, F3, "onClick", "smartAnimate", 250)
add_interaction(hs_f1_login, F6, "onClick", "dissolve", 200)

add_interaction(hs_f2_submit, F3, "onClick", "smartAnimate", 350)
add_interaction(hs_f2_back, F1, "onClick", "slideIn", 250)

add_interaction(hs_f3_approval, F4, "onClick", "smartAnimate", 300)
add_interaction(hs_f3_home, F1, "onClick", "slideIn", 250)

add_interaction(hs_f4_pay_qris, F5, "onClick", "smartAnimate", 350)
add_interaction(hs_f4_invoice, F11, "onClick", "dissolve", 200)

add_interaction(hs_f5_invoice, F11, "onClick", "dissolve", 200)
add_interaction(hs_f5_new_booking, F2, "onClick", "slideIn", 300)

# Flow 2: Workshop
add_interaction(hs_f6_admin, F7, "onClick", "slideIn", 300)
add_interaction(hs_f6_tech, F8, "onClick", "slideIn", 300)
add_interaction(hs_f6_home, F1, "onClick", "slideIn", 250)

add_interaction(hs_f7_orders, F8, "onClick", "smartAnimate", 250)
add_interaction(hs_f7_workbench, F9, "onClick", "smartAnimate", 250)
add_interaction(hs_f7_sparepart, F10, "onClick", "smartAnimate", 250)
add_interaction(hs_f7_cashier, F12, "onClick", "smartAnimate", 250)
add_interaction(hs_f7_crm, F13, "onClick", "smartAnimate", 250)
add_interaction(hs_f7_logout, F6, "onClick", "dissolve", 200)

add_interaction(hs_f8_open_wb, F9, "onClick", "slideIn", 300)
add_interaction(hs_f8_dash, F7, "onClick", "smartAnimate", 250)

add_interaction(hs_f9_parts, F10, "onClick", "slideIn", 300)
add_interaction(hs_f9_invoice, F11, "onClick", "smartAnimate", 350)
add_interaction(hs_f9_cashier, F12, "onClick", "slideIn", 300)

add_interaction(hs_f10_back_wb, F9, "onClick", "slideIn", 250)
add_interaction(hs_f10_dash, F7, "onClick", "smartAnimate", 250)

# Flow 3: Billing & POS
add_interaction(hs_f11_dash, F7, "onClick", "dissolve", 200)
add_interaction(hs_f11_cashier, F12, "onClick", "slideIn", 250)

add_interaction(hs_f12_invoice, F11, "onClick", "dissolve", 200)
add_interaction(hs_f12_dash, F7, "onClick", "smartAnimate", 250)

add_interaction(hs_f13_orders, F8, "onClick", "slideIn", 250)
add_interaction(hs_f13_dash, F7, "onClick", "smartAnimate", 250)

# Flow Entry Points
add_flow(F1, "Alur 1: Konsumen & Reservasi")
add_flow(F6, "Alur 2: Workshop Teknisi")
add_flow(F7, "Alur 3: Kasir, Faktur & BI")

print(f"Total commands: {len(commands)}")

script_path = "build_prod_pixel_perfect_figcraft.json"
with open(script_path, "w", encoding="utf-8") as f:
    json.dump(commands, f, indent=2)

print("Compiling with figcraft-cli...")
res = subprocess.run([
    FIGCRAFT_CLI,
    "run", script_path, "--out", OUT_FIGCRAFT
], capture_output=True, text=True)

print("Return code:", res.returncode)
print("STDERR:", res.stderr)

shutil.copy2(OUT_FIGCRAFT, PUBLIC_FIGCRAFT)
print("100% Production FigCraft file created at:", OUT_FIGCRAFT)
