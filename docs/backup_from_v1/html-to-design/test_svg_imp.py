import subprocess
import json

svg_content = """<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300" viewBox="0 0 400 300">
  <rect width="400" height="300" fill="#090d16" rx="16"/>
  <text x="30" y="60" fill="#ffffff" font-size="20" font-family="sans-serif" font-weight="bold">SerComp Workshop</text>
  <rect x="30" y="100" width="180" height="44" fill="#0284c7" rx="8"/>
  <text x="50" y="128" fill="#ffffff" font-size="14" font-family="sans-serif">Reservasi Sekarang</text>
</svg>"""

with open("test_vector.svg", "w", encoding="utf-8") as f:
    f.write(svg_content)

script = [
    {"command": "file.import", "params": {"path": "test_vector.svg", "name": "test_vector.svg"}}
]

with open("test_import.json", "w", encoding="utf-8") as f:
    json.dump(script, f)

res = subprocess.run([
    r"C:\Users\dzul.khair\AppData\Local\Programs\ArtCraft\FigCraft\figcraft-cli.exe",
    "run", "test_import.json", "--out", "test_import.figcraft"
], capture_output=True, text=True)

print("STDOUT:", res.stdout)
print("STDERR:", res.stderr)
