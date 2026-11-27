# -*- coding: utf-8 -*-
"""
Take high-fidelity pixel-perfect production screenshots of all 13 screens using Edge
"""
import os
import subprocess

EDGE = r"C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe"
BASE_DIR = r"C:\laragon\www\sercomp\html-to-design"
SHOTS_DIR = os.path.join(BASE_DIR, "screenshots")
os.makedirs(SHOTS_DIR, exist_ok=True)

SCREENS = [
    ("01_landing_page.html", "shot_01.png", 1440, 960),
    ("02_booking_form.html", "shot_02.png", 1440, 960),
    ("03_tracking_portal_step1_waiting.html", "shot_03.png", 1440, 960),
    ("04_tracking_portal_step3_approval.html", "shot_04.png", 1440, 960),
    ("05_tracking_portal_step6_handover_sla.html", "shot_05.png", 1440, 960),
    ("06_technician_login.html", "shot_06.png", 1440, 960),
    ("07_technician_dashboard_kpi.html", "shot_07.png", 1440, 960),
    ("08_technician_service_orders.html", "shot_08.png", 1440, 960),
    ("09_technician_workbench.html", "shot_09.png", 1440, 960),
    ("10_technician_spareparts.html", "shot_10.png", 1440, 960),
    ("11_invoice_receipt_a4.html", "shot_11.png", 794, 1123),
    ("12_technician_cashier.html", "shot_12.png", 1440, 960),
    ("13_admin_crm_bi.html", "shot_13.png", 1440, 960),
]

for html_file, png_file, width, height in SCREENS:
    html_path = os.path.join(BASE_DIR, html_file).replace(os.sep, "/")
    out_png = os.path.join(SHOTS_DIR, png_file).replace(os.sep, "/")
    
    cmd = [
        EDGE,
        "--headless=new",
        "--disable-gpu",
        "--hide-scrollbars",
        f"--window-size={width},{height}",
        f"--screenshot={out_png}",
        f"file:///{html_path}"
    ]
    print(f"Rendering {html_file} -> {png_file} ({width}x{height})...")
    res = subprocess.run(cmd, capture_output=True, text=True, timeout=15)
    if os.path.exists(out_png):
        print(f"  OK: {os.path.getsize(out_png)} bytes")
    else:
        print(f"  FAILED to render {html_file}")

print("All screenshots completed!")
