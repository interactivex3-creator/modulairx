# Builds the Neston installation guide PDFs (HTML -> PDF via Playwright).
import base64, pathlib, subprocess, json
here = pathlib.Path(__file__).parent
logo = base64.b64encode((here/'img/logo-white.png').read_bytes()).decode()
PHONE = '07 3186 5715'

CSS = """
@font-face{font-family:G;src:url('fonts/geist-sans/Geist-Regular.woff2');font-weight:400}
@font-face{font-family:G;src:url('fonts/geist-sans/Geist-Medium.woff2');font-weight:500}
@font-face{font-family:G;src:url('fonts/geist-sans/Geist-SemiBold.woff2');font-weight:600}
@font-face{font-family:GM;src:url('fonts/geist-mono/GeistMono-Regular.woff2');font-weight:400}
:root{--ink:#14181c;--acc:#B08D57;--g1:#3e4850;--g2:#7d8993;--line:#d9d6cf;--panel:#f1efea}
*{box-sizing:border-box}
body{font-family:G;color:var(--ink);font-size:9.6pt;line-height:1.5;margin:0}
.eb{font-family:GM;font-size:7.4pt;letter-spacing:.2em;color:var(--acc);text-transform:uppercase;margin:0 0 1.5mm}
h1{font-size:22pt;font-weight:600;letter-spacing:-.01em;margin:0 0 2mm}
.lead{color:var(--g1);font-size:10pt;margin:0 0 5mm}
h2{font-size:13pt;font-weight:600;margin:6mm 0 2.5mm;padding-bottom:1.5mm;border-bottom:1px solid var(--acc);break-after:avoid}
h3{font-family:GM;font-size:7.4pt;letter-spacing:.18em;color:var(--acc);font-weight:400;margin:3mm 0 1.5mm;text-transform:uppercase;break-after:avoid}
ol{margin:0;padding-left:6mm}ol li{margin:0 0 1.6mm;padding-left:1mm}ol li::marker{color:var(--acc);font-weight:600}
ul{margin:0;padding-left:5mm}ul li{margin:0 0 1mm}ul li::marker{color:var(--acc)}
.box{background:var(--panel);border-left:3px solid var(--acc);padding:3mm 4mm;margin:3mm 0;break-inside:avoid}
.box b.t{display:block;font-family:GM;font-size:7.4pt;letter-spacing:.18em;color:var(--ink);margin-bottom:1.2mm}
.box ul{padding-left:4.5mm}
.new{background:#fbf4e6;border-left:3px solid var(--acc);padding:2mm 3mm;border-radius:1mm}
figure{margin:3mm 0 4mm;break-inside:avoid;text-align:center}
figure img{max-width:100%;max-height:78mm}
figcaption{font-size:8pt;color:var(--g2);font-style:italic;margin-top:1mm}
.check li{list-style:none;margin-left:-5mm}.check li::before{content:'\\2610  ';color:var(--acc)}
p{margin:0 0 2mm}
"""

def header():
    return f"""<div style="width:100%;margin:0 12mm;height:14mm;background:#14181c;display:flex;align-items:center;justify-content:space-between;padding:0 6mm;-webkit-print-color-adjust:exact">
<img src="data:image/png;base64,{logo}" style="height:6mm">
<span style="font-family:monospace;font-size:7px;letter-spacing:3px;color:#B08D57">INSTALLATION INSTRUCTIONS</span></div>"""

def footer():
    return f"""<div style="width:100%;margin:0 12mm;border-top:1px solid #d9d6cf;padding-top:2mm;font-family:sans-serif;font-size:7px;color:#7d8993;display:flex;justify-content:space-between">
<span>neston.com.au · {PHONE} · info@neston.com.au</span><span>NESTON · PREMIUM STAINLESS STEEL DRAINAGE · AUSTRALIA · Rev 1.1 · Dec 2026</span>
<span>Page <span class="pageNumber"></span> of <span class="totalPages"></span></span></div>"""

def build(name, body):
    html = f"<!doctype html><html><head><meta charset='utf-8'><style>{CSS}</style></head><body>{body}</body></html>"
    (here/f'{name}.html').write_text(html)
    js = f"""const {{chromium}}=require('playwright');(async()=>{{const b=await chromium.launch();const p=await b.newPage();
await p.goto('file://{here}/{name}.html');await p.waitForTimeout(700);
await p.pdf({{path:'{here}/{name}.pdf',format:'A4',printBackground:true,displayHeaderFooter:true,
headerTemplate:{json.dumps(header())},footerTemplate:{json.dumps(footer())},
margin:{{top:'26mm',bottom:'20mm',left:'16mm',right:'16mm'}}}});await b.close()}})();"""
    (here/'_print.js').write_text(js)
    subprocess.run(['node', str(here/'_print.js')], check=True, cwd=here)

TI = open(here/'tile-insert.body.html').read()
WW = open(here/'wedge-wire.body.html').read()
build('Neston-Linear-Tile-Insert-Drain-Installation-Instructions', TI)
build('Neston-Linear-Wedge-Wire-Drain-Installation-Instructions', WW)
