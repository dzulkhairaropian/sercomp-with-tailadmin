import subprocess

svg_content = """<svg xmlns="http://www.w3.org/2000/svg" width="400" height="200" viewBox="0 0 400 200">
  <rect x="20" y="20" width="360" height="160" rx="16" fill="#2563eb" />
  <text x="50" y="100" font-family="Inter" font-size="24" fill="#ffffff" font-weight="bold">Test Hello World</text>
</svg>"""

with open("test_svg.svg", "w") as f:
    f.write(svg_content)

r = subprocess.run([r"C:\Users\dzul.khair\AppData\Local\Programs\ArtCraft\FigCraft\figcraft-cli.exe", "convert", "test_svg.svg", "test_svg.figcraft"], capture_output=True, text=True)
print("RC:", r.returncode, "STDERR:", r.stderr)

r2 = subprocess.run([r"C:\Users\dzul.khair\AppData\Local\Programs\ArtCraft\FigCraft\figcraft-cli.exe", "info", "test_svg.figcraft"], capture_output=True, text=True)
print("INFO:\n", r2.stdout)
