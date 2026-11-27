import os
import json
import subprocess
from playwright.sync_api import sync_playwright

HTML_PATH = r"C:\laragon\www\sercomp\html-to-design\06_technician_login.html"
FIGCRAFT_CLI = r"C:\Users\dzul.khair\AppData\Local\Programs\ArtCraft\FigCraft\figcraft-cli.exe"

def extract_page(html_path, width=1440, height=960):
    with sync_playwright() as p:
        browser = p.chromium.launch(channel='chrome')
        page = browser.new_page(viewport={"width": width, "height": height})
        page.goto(f"file:///{html_path.replace(os.sep, '/')}")
        page.wait_for_load_state("networkidle")
        
        js_code = """
        () => {
            const bodyBg = window.getComputedStyle(document.body).backgroundColor;
            const items = [];
            
            // Helper to convert rgb/rgba/hsl/oklch to hex/rgba
            const parseColor = (col) => {
                if (!col || col === 'transparent' || col === 'rgba(0, 0, 0, 0)') return null;
                // If it's already hex, return
                if (col.startsWith('#')) return col;
                // Use canvas to normalize
                const ctx = document.createElement('canvas').getContext('2d');
                ctx.fillStyle = col;
                const norm = ctx.fillStyle;
                if (norm.startsWith('#')) return norm;
                // If oklch or unhandled, parse numbers or fallback
                return col;
            };

            const walk = (el) => {
                if (!el || el.nodeType !== 1) return;
                const style = window.getComputedStyle(el);
                if (style.display === 'none' || style.visibility === 'hidden' || style.opacity === '0') return;
                
                const rect = el.getBoundingClientRect();
                if (rect.width <= 1 || rect.height <= 1) return;
                // Only within viewport
                if (rect.bottom < 0 || rect.top > 960 || rect.right < 0 || rect.left > 1440) return;
                
                const bg = parseColor(style.backgroundColor);
                const bw = parseFloat(style.borderWidth) || 0;
                const bCol = bw > 0 && style.borderStyle !== 'none' ? parseColor(style.borderColor) : null;
                const radius = parseFloat(style.borderRadius) || 0;
                const tag = el.tagName.toLowerCase();
                
                // If element has visual box (not body)
                if (el !== document.body && el !== document.documentElement) {
                    if (bg || bCol) {
                        items.push({
                            kind: 'rect',
                            name: (el.id ? '#' + el.id : (el.className ? '.' + el.className.split(' ')[0] : tag)),
                            x: Math.round(rect.left),
                            y: Math.round(rect.top),
                            w: Math.round(rect.width),
                            h: Math.round(rect.height),
                            bg: bg,
                            stroke: bCol,
                            strokeW: bw,
                            radius: Math.min(radius, Math.round(Math.min(rect.width, rect.height) / 2))
                        });
                    }
                }
                
                // SVG icons
                if (tag === 'svg') {
                    const paths = el.querySelectorAll('path');
                    const fill = parseColor(style.fill) || parseColor(style.color) || '#0d6efd';
                    for (let p of paths) {
                        const d = p.getAttribute('d');
                        if (d) {
                            items.push({
                                kind: 'vector',
                                name: 'icon',
                                x: Math.round(rect.left),
                                y: Math.round(rect.top),
                                w: Math.round(rect.width),
                                h: Math.round(rect.height),
                                path: d,
                                fill: fill
                            });
                        }
                    }
                    return; // SVG handled
                }
                
                // Input / Textarea placeholders or values
                if (tag === 'input' || tag === 'textarea') {
                    const val = el.value || el.placeholder;
                    if (val && val.trim()) {
                        items.push({
                            kind: 'text',
                            name: 'input_text',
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
                                    name: txt.slice(0, 20),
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
            return { bodyBg: parseColor(bodyBg) || '#ffffff', items };
        }
        """
        data = page.evaluate(js_code)
        browser.close()
        return data

res = extract_page(HTML_PATH)
print(f"Extracted {len(res['items'])} visual items! Body bg: {res['bodyBg']}")

# Now build figcraft commands
commands = []
current_id = 1

# Frame
current_id += 1
fid = current_id
commands.append({
    "command": "frame.create",
    "params": {
        "name": "06_Technician_Login",
        "x": 0,
        "y": 0,
        "width": 1440,
        "height": 960,
        "props": {
            "fill": res["bodyBg"],
            "clip": True
        }
    }
})

for it in res["items"]:
    current_id += 1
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
        commands.append({
            "command": "node.create",
            "params": {
                "type": "vector",
                "name": it["name"],
                "parent": fid,
                "x": it["x"],
                "y": it["y"],
                "path": it["path"],
                "props": {
                    "fill": it["fill"]
                }
            }
        })

print(f"Total commands: {len(commands)}")
with open("test_frame6.json", "w", encoding="utf-8") as f:
    json.dump(commands, f, indent=2)

r = subprocess.run([FIGCRAFT_CLI, "run", "test_frame6.json", "--out", "test_frame6.figcraft"], capture_output=True, text=True)
print("Figcraft compile RC:", r.returncode, "STDERR:", r.stderr)

# Render to check visual appearance
r2 = subprocess.run([FIGCRAFT_CLI, "render", "test_frame6.figcraft", "-o", "test_frame6.png", "--scale", "0.5"], capture_output=True, text=True)
print("Figcraft render RC:", r2.returncode, "STDERR:", r2.stderr)
