import os
import json
from playwright.sync_api import sync_playwright

HTML_PATH = r"C:\laragon\www\sercomp\html-to-design\06_technician_login.html"

def test_extract():
    with sync_playwright() as p:
        browser = p.chromium.launch(channel='chrome')
        page = browser.new_page(viewport={"width": 1440, "height": 960})
        page.goto(f"file:///{HTML_PATH.replace(os.sep, '/')}")
        page.wait_for_load_state("networkidle")
        
        js_code = """
        () => {
            const nodes = [];
            const walk = (el) => {
                if (!el || el.nodeType !== 1) return;
                const style = window.getComputedStyle(el);
                if (style.display === 'none' || style.visibility === 'hidden' || style.opacity === '0') return;
                
                const rect = el.getBoundingClientRect();
                if (rect.width <= 0 || rect.height <= 0) return;
                
                // Check background or border
                const bg = style.backgroundColor;
                const hasBg = bg && bg !== 'rgba(0, 0, 0, 0)' && bg !== 'transparent';
                const bw = parseFloat(style.borderWidth) || 0;
                const hasBorder = bw > 0 && style.borderStyle !== 'none' && style.borderColor && style.borderColor !== 'rgba(0, 0, 0, 0)';
                const radius = parseFloat(style.borderRadius) || 0;
                
                if (hasBg || hasBorder) {
                    nodes.push({
                        type: 'rectangle',
                        tagName: el.tagName,
                        className: (el.className || '').toString().slice(0, 50),
                        x: Math.round(rect.left),
                        y: Math.round(rect.top),
                        w: Math.round(rect.width),
                        h: Math.round(rect.height),
                        bg: bg,
                        borderColor: hasBorder ? style.borderColor : null,
                        borderWidth: bw,
                        borderRadius: radius,
                        opacity: parseFloat(style.opacity) || 1
                    });
                }
                
                // Check text nodes directly in this element
                for (let child of el.childNodes) {
                    if (child.nodeType === 3) {
                        const txt = child.textContent.trim();
                        if (txt.length > 0) {
                            const range = document.createRange();
                            range.selectNodeContents(child);
                            const tRect = range.getBoundingClientRect();
                            if (tRect.width > 0 && tRect.height > 0) {
                                nodes.push({
                                    type: 'text',
                                    text: txt,
                                    x: Math.round(tRect.left),
                                    y: Math.round(tRect.top),
                                    w: Math.round(tRect.width),
                                    h: Math.round(tRect.height),
                                    color: style.color,
                                    fontSize: parseFloat(style.fontSize) || 14,
                                    fontWeight: parseInt(style.fontWeight) || 400,
                                    fontFamily: style.fontFamily
                                });
                            }
                        }
                    }
                }
                
                // SVG elements
                if (el.tagName.toLowerCase() === 'svg') {
                    // Extract paths if any
                    const path = el.querySelector('path');
                    if (path) {
                        const d = path.getAttribute('d');
                        if (d) {
                            nodes.push({
                                type: 'vector',
                                path: d,
                                x: Math.round(rect.left),
                                y: Math.round(rect.top),
                                w: Math.round(rect.width),
                                h: Math.round(rect.height),
                                fill: style.color || style.fill
                            });
                        }
                    }
                    return; // don't recurse into SVG children
                }
                
                for (let child of el.children) {
                    walk(child);
                }
            };
            
            walk(document.body);
            return nodes;
        }
        """
        data = page.evaluate(js_code)
        browser.close()
        return data

nodes = test_extract()
print(f"Extracted {len(nodes)} visual nodes!")
print("Sample nodes:")
for n in nodes[:10]:
    print(n)
