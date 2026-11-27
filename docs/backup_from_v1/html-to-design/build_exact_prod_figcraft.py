# -*- coding: utf-8 -*-
"""
Generate 100% Production-Exact, Fully-Editable Native FigCraft Document for SerComp
Extracts every visual container, button, card, input, table, text, and vector path
directly from the 13 production HTML files using headless Chrome.
"""
import os
import json
import subprocess
import shutil
from playwright.sync_api import sync_playwright

FIGCRAFT_CLI = r"C:\Users\dzul.khair\AppData\Local\Programs\ArtCraft\FigCraft\figcraft-cli.exe"
BASE_DIR = r"C:\laragon\www\sercomp\html-to-design"
OUT_FIGCRAFT = os.path.join(BASE_DIR, "sercomp_master_prototype.figcraft")
PUBLIC_FIGCRAFT = r"C:\laragon\www\sercomp\public\html-to-design\sercomp_master_prototype.figcraft"

VIEWS = [
    {
        "id": "F1",
        "file": "01_landing_page.html",
        "name": "01_Landing_Page",
        "w": 1440,
        "h": 3200,
        "x": 0,
        "y": 0
    },
    {
        "id": "F2",
        "file": "02_booking_form.html",
        "name": "02_Booking_Form",
        "w": 1440,
        "h": 1994,
        "x": 1600,
        "y": 0
    },
    {
        "id": "F3",
        "file": "03_tracking_portal_step1_waiting.html",
        "name": "03_Tracking_Portal_Triage",
        "w": 1440,
        "h": 1617,
        "x": 3200,
        "y": 0
    },
    {
        "id": "F4",
        "file": "04_tracking_portal_step3_approval.html",
        "name": "04_Tracking_Portal_Approval",
        "w": 1440,
        "h": 1577,
        "x": 4800,
        "y": 0
    },
    {
        "id": "F5",
        "file": "05_tracking_portal_step6_handover_sla.html",
        "name": "05_Tracking_Portal_Handover",
        "w": 1440,
        "h": 1326,
        "x": 6400,
        "y": 0
    },
    {
        "id": "F6",
        "file": "06_technician_login.html",
        "name": "06_Technician_Login",
        "w": 1440,
        "h": 960,
        "x": 0,
        "y": 3400
    },
    {
        "id": "F7",
        "file": "07_technician_dashboard_kpi.html",
        "name": "07_Technician_Dashboard_KPI",
        "w": 1440,
        "h": 1567,
        "x": 1600,
        "y": 3400
    },
    {
        "id": "F8",
        "file": "08_technician_service_orders.html",
        "name": "08_Service_Orders_Queue",
        "w": 1440,
        "h": 1145,
        "x": 3200,
        "y": 3400
    },
    {
        "id": "F9",
        "file": "09_technician_workbench.html",
        "name": "09_Technician_Workbench",
        "w": 1440,
        "h": 1214,
        "x": 4800,
        "y": 3400
    },
    {
        "id": "F10",
        "file": "10_technician_spareparts.html",
        "name": "10_Spareparts_Inventory",
        "w": 1440,
        "h": 1171,
        "x": 6400,
        "y": 3400
    },
    {
        "id": "F11",
        "file": "11_invoice_receipt_a4.html",
        "name": "11_Invoice_Receipt_A4",
        "w": 794,
        "h": 1123,
        "x": 0,
        "y": 4800
    },
    {
        "id": "F12",
        "file": "12_technician_cashier.html",
        "name": "12_Cashier_POS_Handover",
        "w": 1440,
        "h": 960,
        "x": 1600,
        "y": 4800
    },
    {
        "id": "F13",
        "file": "13_admin_crm_bi.html",
        "name": "13_Customer_CRM_BI",
        "w": 1440,
        "h": 960,
        "x": 3200,
        "y": 4800
    }
]

JS_EXTRACT = """
() => {
    const canvas = document.createElement('canvas');
    canvas.width = 1;
    canvas.height = 1;
    const ctx = canvas.getContext('2d', { willReadFrequently: true });

    const parseColor = (col) => {
        if (!col || col === 'transparent' || col === 'rgba(0, 0, 0, 0)') return null;
        if (col.startsWith('#') && (col.length === 7 || col.length === 9)) return col;
        try {
            ctx.clearRect(0, 0, 1, 1);
            ctx.fillStyle = '#000000';
            ctx.fillStyle = col;
            ctx.fillRect(0, 0, 1, 1);
            const d = ctx.getImageData(0, 0, 1, 1).data;
            return '#' + ((1 << 24) + (d[0] << 16) + (d[1] << 8) + d[2]).toString(16).slice(1);
        } catch(e) {
            return '#000000';
        }
    };

    const bodyStyle = window.getComputedStyle(document.body);
    const bodyBg = parseColor(bodyStyle.backgroundColor) || '#ffffff';
    const items = [];

    const walk = (el) => {
        if (!el || el.nodeType !== 1) return;
        const style = window.getComputedStyle(el);
        if (style.display === 'none' || style.visibility === 'hidden' || style.opacity === '0') return;

        const rect = el.getBoundingClientRect();
        if (rect.width <= 1 || rect.height <= 1) return;
        if (rect.left > 2000 || rect.top > 8000) return;

        const bg = parseColor(style.backgroundColor);
        const bw = parseFloat(style.borderTopWidth) || parseFloat(style.borderWidth) || 0;
        const bCol = bw > 0 && style.borderTopStyle !== 'none' && style.borderStyle !== 'none' ? parseColor(style.borderTopColor || style.borderColor) : null;
        const radius = parseFloat(style.borderRadius) || 0;
        const tag = el.tagName.toLowerCase();

        // Check if element has its own visual background or border
        if (el !== document.body && el !== document.documentElement) {
            if (bg || bCol) {
                const isBtn = tag === 'button' || tag === 'a' || el.classList.contains('btn') || style.cursor === 'pointer';
                items.push({
                    kind: 'rect',
                    name: (el.id ? '#' + el.id : (el.className ? '.' + el.className.toString().split(' ')[0] : tag)),
                    x: Math.round(rect.left),
                    y: Math.round(rect.top),
                    w: Math.round(rect.width),
                    h: Math.round(rect.height),
                    bg: bg,
                    stroke: bCol,
                    strokeW: bw,
                    radius: Math.min(radius, Math.round(Math.min(rect.width, rect.height) / 2)),
                    isBtn: isBtn,
                    btnText: isBtn ? (el.innerText || '').slice(0, 50).trim() : null
                });
            }
        }

        // SVG icons
        if (tag === 'svg') {
            const paths = el.querySelectorAll('path');
            let fill = parseColor(style.fill);
            let stroke = parseColor(style.stroke);
            if (!fill && !stroke) {
                fill = parseColor(style.color) || '#3b82f6';
            }
            const strokeW = parseFloat(style.strokeWidth) || 1.5;
            for (let p of paths) {
                const d = p.getAttribute('d');
                if (d && d.length > 5) {
                    items.push({
                        kind: 'vector',
                        name: 'icon',
                        x: Math.round(rect.left),
                        y: Math.round(rect.top),
                        w: Math.round(rect.width),
                        h: Math.round(rect.height),
                        path: d,
                        fill: fill,
                        stroke: stroke,
                        strokeW: strokeW
                    });
                }
            }
            return;
        }

        // Input / Textarea
        if (tag === 'input' || tag === 'textarea') {
            const val = el.value || el.placeholder;
            if (val && val.trim()) {
                items.push({
                    kind: 'text',
                    name: 'input_val',
                    text: val.trim(),
                    x: Math.round(rect.left + 12),
                    y: Math.round(rect.top + (rect.height / 2) - 8),
                    w: Math.round(rect.width - 24),
                    h: 20,
                    size: 14,
                    bold: false,
                    fill: '#64748b'
                });
            }
            return;
        }

        // Direct text child nodes
        for (let child of el.childNodes) {
            if (child.nodeType === 3) {
                const txt = child.textContent.replace(/\\s+/g, ' ').trim();
                if (txt.length > 0) {
                    const range = document.createRange();
                    range.selectNodeContents(child);
                    const tRect = range.getBoundingClientRect();
                    if (tRect.width > 1 && tRect.height > 1) {
                        items.push({
                            kind: 'text',
                            name: txt.slice(0, 25),
                            text: txt,
                            x: Math.round(tRect.left),
                            y: Math.round(tRect.top),
                            w: Math.round(tRect.width),
                            h: Math.round(tRect.height),
                            size: Math.round(parseFloat(style.fontSize)) || 14,
                            bold: (parseInt(style.fontWeight) || 400) >= 600,
                            fill: parseColor(style.color) || '#0f172a'
                        });
                    }
                }
            }
        }

        for (let child of el.children) {
            walk(child);
        }
    };

    walk(document.body);
    return { bodyBg, items };
}
"""

def extract_all():
    extracted = {}
    with sync_playwright() as p:
        browser = p.chromium.launch(channel="chrome")
        for v in VIEWS:
            print(f"Extracting visual DOM from {v['file']}...")
            page = browser.new_page(viewport={"width": v["w"], "height": v["h"]})
            file_path = os.path.join(BASE_DIR, v["file"]).replace("\\", "/")
            page.goto(f"file:///{file_path}")
            page.wait_for_load_state("networkidle")
            
            data = page.evaluate(JS_EXTRACT)
            extracted[v["id"]] = data
            print(f"  -> Extracted {len(data['items'])} items from {v['file']}")
            page.close()
        browser.close()
    return extracted

def build_figcraft_document(extracted):
    commands = []
    current_id = 1
    
    frame_ids = {}
    hotspot_ids = {}

    for v in VIEWS:
        vid = v["id"]
        data = extracted[vid]
        
        current_id += 1
        fid = current_id
        frame_ids[vid] = fid
        hotspot_ids[vid] = []
        
        commands.append({
            "command": "frame.create",
            "params": {
                "name": v["name"],
                "x": v["x"],
                "y": v["y"],
                "width": v["w"],
                "height": v["h"],
                "props": {
                    "fill": data["bodyBg"],
                    "cornerRadius": 16,
                    "clip": True
                }
            }
        })
        
        for it in data["items"]:
            current_id += 1
            nid = current_id
            
            if it["kind"] == "rect":
                props = {}
                if it["bg"]:
                    props["fill"] = it["bg"]
                else:
                    props["fill"] = "none"
                if it.get("stroke"):
                    props["stroke"] = it["stroke"]
                    props["strokeWeight"] = it.get("strokeW", 1)
                if it.get("radius"):
                    props["cornerRadius"] = it["radius"]
                    
                commands.append({
                    "command": "node.create",
                    "params": {
                        "type": "rectangle",
                        "name": it["name"],
                        "parent": fid,
                        "x": it["x"],
                        "y": it["y"],
                        "width": it["w"],
                        "height": it["h"],
                        "props": props
                    }
                })
                
                if it.get("isBtn") and it.get("btnText"):
                    hotspot_ids[vid].append((nid, it["btnText"].lower()))
                    
            elif it["kind"] == "text":
                props = {
                    "fontSize": it["size"],
                    "fill": it["fill"],
                    "fontFamily": "Inter"
                }
                if it["bold"]:
                    props["fontStyle"] = "Bold"
                    
                commands.append({
                    "command": "node.create",
                    "params": {
                        "type": "text",
                        "name": it["name"],
                        "parent": fid,
                        "x": it["x"],
                        "y": it["y"],
                        "text": it["text"],
                        "props": props
                    }
                })
            elif it["kind"] == "vector":
                vprops = {}
                if it.get("fill"):
                    vprops["fill"] = it["fill"]
                if it.get("stroke"):
                    vprops["stroke"] = it["stroke"]
                    vprops["strokeWeight"] = it.get("strokeW", 1.5)
                if not vprops.get("fill") and not vprops.get("stroke"):
                    vprops["fill"] = "#3b82f6"
                commands.append({
                    "command": "node.create",
                    "params": {
                        "type": "vector",
                        "name": it["name"],
                        "parent": fid,
                        "x": it["x"],
                        "y": it["y"],
                        "path": it["path"],
                        "props": vprops
                    }
                })

    print(f"Total frame & layer commands built: {len(commands)}")

    # Add Prototype Interactions
    def add_interaction(src_id, dest_frame_id, anim="slideIn", dur=300):
        commands.append({
            "command": "proto.interaction.add",
            "params": {
                "id": src_id,
                "trigger": {"type": "onClick"},
                "action": {"type": "navigate", "dest": dest_frame_id},
                "transition": {"type": anim, "direction": "left"},
                "durationMs": dur,
                "easing": "easeOut"
            }
        })

    def find_hotspot(vid, *keywords):
        for nid, txt in hotspot_ids.get(vid, []):
            if any(k.lower() in txt for k in keywords):
                return nid
        # Fallback to first hotspot or frame id
        if hotspot_ids.get(vid):
            return hotspot_ids[vid][0][0]
        return frame_ids[vid]

    # Flow 1: Customer
    h_f1_book = find_hotspot("F1", "booking", "reservasi", "mulai")
    h_f1_track = find_hotspot("F1", "lacak", "resi", "status")
    h_f1_login = find_hotspot("F1", "login", "staf", "teknisi")
    add_interaction(h_f1_book, frame_ids["F2"], "slideIn", 300)
    add_interaction(h_f1_track, frame_ids["F3"], "smartAnimate", 250)
    add_interaction(h_f1_login, frame_ids["F6"], "dissolve", 200)

    h_f2_submit = find_hotspot("F2", "kirim", "submit", "konfirmasi")
    h_f2_back = find_hotspot("F2", "batal", "kembali", "beranda")
    add_interaction(h_f2_submit, frame_ids["F3"], "smartAnimate", 350)
    add_interaction(h_f2_back, frame_ids["F1"], "slideIn", 250)

    h_f3_approval = find_hotspot("F3", "tinjau", "biaya", "estimasi")
    add_interaction(h_f3_approval, frame_ids["F4"], "smartAnimate", 300)

    h_f4_pay = find_hotspot("F4", "setujui", "bayar", "qris", "dp")
    h_f4_inv = find_hotspot("F4", "faktur", "invoice", "rincian")
    add_interaction(h_f4_pay, frame_ids["F5"], "smartAnimate", 350)
    add_interaction(h_f4_inv, frame_ids["F11"], "dissolve", 200)

    h_f5_inv = find_hotspot("F5", "cetak", "invoice", "faktur")
    h_f5_new = find_hotspot("F5", "baru", "booking", "selesai")
    add_interaction(h_f5_inv, frame_ids["F11"], "dissolve", 200)
    add_interaction(h_f5_new, frame_ids["F2"], "slideIn", 300)

    # Flow 2: Workshop Staff
    h_f6_admin = find_hotspot("F6", "admin")
    h_f6_tech = find_hotspot("F6", "teknisi")
    h_f6_home = find_hotspot("F6", "beranda", "kembali")
    add_interaction(h_f6_admin, frame_ids["F7"], "slideIn", 300)
    add_interaction(h_f6_tech, frame_ids["F8"], "slideIn", 300)
    add_interaction(h_f6_home, frame_ids["F1"], "slideIn", 250)

    h_f7_orders = find_hotspot("F7", "antrian", "order", "tiket")
    h_f7_wb = find_hotspot("F7", "workbench", "meja kerja")
    h_f7_part = find_hotspot("F7", "sparepart", "stok", "gudang")
    h_f7_cashier = find_hotspot("F7", "kasir", "pos")
    h_f7_crm = find_hotspot("F7", "crm", "pelanggan", "statistik")
    h_f7_logout = find_hotspot("F7", "logout", "keluar")
    add_interaction(h_f7_orders, frame_ids["F8"], "smartAnimate", 250)
    add_interaction(h_f7_wb, frame_ids["F9"], "smartAnimate", 250)
    add_interaction(h_f7_part, frame_ids["F10"], "smartAnimate", 250)
    add_interaction(h_f7_cashier, frame_ids["F12"], "smartAnimate", 250)
    add_interaction(h_f7_crm, frame_ids["F13"], "smartAnimate", 250)
    add_interaction(h_f7_logout, frame_ids["F6"], "dissolve", 200)

    h_f8_wb = find_hotspot("F8", "sc-2024", "diagnosa", "buka")
    add_interaction(h_f8_wb, frame_ids["F9"], "slideIn", 300)

    h_f9_part = find_hotspot("F9", "sparepart", "ambil part")
    h_f9_inv = find_hotspot("F9", "faktur", "invoice")
    h_f9_cashier = find_hotspot("F9", "kasir", "selesai")
    add_interaction(h_f9_part, frame_ids["F10"], "slideIn", 300)
    add_interaction(h_f9_inv, frame_ids["F11"], "smartAnimate", 350)
    add_interaction(h_f9_cashier, frame_ids["F12"], "slideIn", 300)

    h_f10_wb = find_hotspot("F10", "workbench", "kembali")
    add_interaction(h_f10_wb, frame_ids["F9"], "slideIn", 250)

    # Flow 3: Billing & CRM
    h_f11_dash = find_hotspot("F11", "dashboard", "kembali")
    h_f11_cashier = find_hotspot("F11", "kasir", "bayar")
    add_interaction(h_f11_dash, frame_ids["F7"], "dissolve", 200)
    add_interaction(h_f11_cashier, frame_ids["F12"], "slideIn", 250)

    h_f12_inv = find_hotspot("F12", "faktur", "struk", "cetak")
    add_interaction(h_f12_inv, frame_ids["F11"], "dissolve", 200)

    h_f13_orders = find_hotspot("F13", "antrian", "kembali")
    add_interaction(h_f13_orders, frame_ids["F8"], "slideIn", 250)

    # Flows
    commands.append({"command": "proto.flow.add", "params": {"start": frame_ids["F1"], "name": "Alur 1: Konsumen & Reservasi"}})
    commands.append({"command": "proto.flow.add", "params": {"start": frame_ids["F6"], "name": "Alur 2: Workshop Teknisi"}})
    commands.append({"command": "proto.flow.add", "params": {"start": frame_ids["F7"], "name": "Alur 3: Kasir, Faktur & BI"}})

    return commands

def main():
    print("=== Starting Production-Exact FigCraft Extraction ===")
    extracted = extract_all()
    commands = build_figcraft_document(extracted)
    
    script_file = "build_prod_exact.json"
    with open(script_file, "w", encoding="utf-8") as f:
        json.dump(commands, f, indent=2)
        
    print(f"Executing {len(commands)} commands with figcraft-cli...")
    res = subprocess.run([
        FIGCRAFT_CLI,
        "run", script_file, "--out", OUT_FIGCRAFT
    ], capture_output=True, text=True)
    
    print("Return code:", res.returncode)
    if res.returncode != 0:
        print("STDERR error:", res.stderr)
        return
    else:
        print("STDERR:", res.stderr)

    shutil.copy2(OUT_FIGCRAFT, PUBLIC_FIGCRAFT)
    print("SUCCESS: Synced production-exact .figcraft to:", OUT_FIGCRAFT)
    print("Public copy:", PUBLIC_FIGCRAFT)

if __name__ == "__main__":
    main()
