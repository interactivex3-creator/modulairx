# -*- coding: utf-8 -*-
"""Professional spec drawing: 1500 back-to-wall corner bath (LH).
A3 landscape, viewBox in millimetres, drawing scale 1:10."""
import math, datetime, sys
WEB = '--web' in sys.argv

S = 0.1                      # drawing scale 1:10  (model mm -> sheet mm)
def sx(v): return PX + v * S
def sy(v): return PY + v * S

# ---------------------------------------------------------------- model data
L, W   = 1500.0, 720.0       # overall plan
RAD    = 350.0               # curved end radius, fitted from the manufacturer plan
CX     = L - RAD             # 1150 : arc centre x
CY     = W - RAD             # 370  : arc centre y (straight edge runs 0..370)
RIM_T, RIM_B = 80.0, 20.0    # rim width back / front
SHW    = W - RIM_T - RIM_B   # 620 shell width
WELL_L, WELL_W = 1020.0, 420.0
WX0, WX1 = 245.0, 245.0 + WELL_L                      # 245 .. 1265
WELL_CY  = 370.0                                      # well centreline
WY0, WY1 = WELL_CY - WELL_W/2, WELL_CY + WELL_W/2     # 160 .. 580
OPEN_CY  = (RIM_T + (W - RIM_B)) / 2.0                # 390 : opening centreline
WASTE_X, WASTE_Y, WASTE_D = 750.0, 260.0, 52.0
OF_W = 85.0                                            # overflow slot
H_OA, H_INT = 569.0, 439.0                             # elevation heights
BASE_W = 1410.0
H_FLOOR = H_OA - H_INT                                 # 130 internal floor

LOGO_SRC = open('/tmp/claude-0/s/966298895047/scratchpad/logo_inner.svg').read()
LOGO_W, LOGO_H = 1068.0, 320.0

def place_logo(x, y, w):
    k = w / LOGO_W
    A(f'<g transform="translate({x:.3f},{y:.3f}) scale({k:.6f})">' + LOGO_SRC + '</g>')

out = []
A = out.append

# ---------------------------------------------------------------- helpers
def esc(t): return t.replace('&','&amp;').replace('<','&lt;').replace('>','&gt;')

def txt(x, y, s, size=2.5, anchor='middle', weight='400', rot=None,
        fill='#1a1a1a', ls='0', family=None, baseline=None):
    tr = f' transform="rotate({rot} {x:.2f} {y:.2f})"' if rot is not None else ''
    bl = f' dominant-baseline="{baseline}"' if baseline else ''
    fam = family or 'font-s'
    A(f'<text class="{fam}" x="{x:.2f}" y="{y:.2f}" font-size="{size}" '
      f'text-anchor="{anchor}" font-weight="{weight}" fill="{fill}" '
      f'letter-spacing="{ls}"{bl}{tr}>{esc(s)}</text>')

def line(x1, y1, x2, y2, cls):
    A(f'<line class="{cls}" x1="{x1:.2f}" y1="{y1:.2f}" x2="{x2:.2f}" y2="{y2:.2f}"/>')

def dim_h(x1, x2, y, label, ext_from=None, flip=False, tick=1.6, size=2.5):
    """Horizontal dimension between sheet-x x1,x2 on sheet-y y."""
    if ext_from is not None:
        for x in (x1, x2):
            yy0, yy1 = (ext_from, y + (tick if flip else -tick))
            line(x, yy0 + (1.0 if yy1 > yy0 else -1.0), x, yy1, 'ext')
    A(f'<line class="dim" x1="{x1:.2f}" y1="{y:.2f}" x2="{x2:.2f}" y2="{y:.2f}" '
      f'marker-start="url(#ar)" marker-end="url(#ar)"/>')
    txt((x1 + x2) / 2, y - 1.1 if not flip else y + 3.3, label, size=size)

def dim_v(y1, y2, x, label, ext_from=None, flip=False, tick=1.6, size=2.5):
    if ext_from is not None:
        for y in (y1, y2):
            xx1 = x + (tick if flip else -tick)
            line(ext_from + (1.0 if xx1 > ext_from else -1.0), y, xx1, y, 'ext')
    A(f'<line class="dim" x1="{x:.2f}" y1="{y1:.2f}" x2="{x:.2f}" y2="{y2:.2f}" '
      f'marker-start="url(#ar)" marker-end="url(#ar)"/>')
    tx = x - 1.1 if not flip else x + 3.3
    txt(tx, (y1 + y2) / 2, label, size=size, rot=-90)

# ---------------------------------------------------------------- sheet
SW, SH = (300.0, 300.0) if WEB else (420.0, 297.0)
A(f'<svg xmlns="http://www.w3.org/2000/svg" width="{SW}mm" height="{SH}mm" '
  f'viewBox="0 0 {SW} {SH}">')
A('''<defs>
<style>
  text{font-family:"DejaVu Sans","Helvetica Neue",Arial,sans-serif}
  .outline{fill:none;stroke:#111;stroke-width:.55;stroke-linejoin:round;stroke-linecap:round}
  .inner  {fill:none;stroke:#111;stroke-width:.35;stroke-linejoin:round;stroke-linecap:round}
  .thin   {fill:none;stroke:#111;stroke-width:.25;stroke-linejoin:round;stroke-linecap:round}
  .hidden {fill:none;stroke:#555;stroke-width:.25;stroke-dasharray:1.6 1.1}
  .ctr    {fill:none;stroke:#1F4A52;stroke-width:.2;stroke-dasharray:4 1.2 .8 1.2}
  .dim    {stroke:#1F4A52;stroke-width:.18;fill:none}
  .ext    {stroke:#1F4A52;stroke-width:.18;fill:none}
  .frame  {fill:none;stroke:#111;stroke-width:.7}
  .tb     {fill:none;stroke:#111;stroke-width:.35}
  .tbh    {fill:none;stroke:#111;stroke-width:.2}
  .wash   {fill:#F7FAFA}
  .wash2  {fill:#E3ECEC}
</style>
<marker id="ar" markerWidth="9" markerHeight="9" refX="8.6" refY="3" orient="auto"
        markerUnits="strokeWidth"><path d="M0,0.55 L9,3 L0,5.45 Z" fill="#1F4A52"/></marker>
<pattern id="floor" width="3.2" height="3.2" patternUnits="userSpaceOnUse"
         patternTransform="rotate(45)">
  <line x1="0" y1="0" x2="0" y2="3.2" stroke="#444" stroke-width=".22"/></pattern>
</defs>''')
A(f'<rect x="0" y="0" width="{SW}" height="{SH}" fill="#ffffff"/>')
if not WEB:
    A(f'<rect class="frame" x="8" y="8" width="{SW-16}" height="{SH-16}"/>')
    A(f'<rect class="tbh" x="11" y="11" width="{SW-22}" height="{SH-22}"/>')

# ================================================================= PLAN VIEW
PX, PY = (75.0, 52.0) if WEB else (68.0, 46.0)

# outer outline
A(f'<path class="outline" d="M {sx(0):.2f} {sy(0):.2f} H {sx(L):.2f} '
  f'V {sy(CY):.2f} A {RAD*S:.2f} {RAD*S:.2f} 0 0 1 {sx(CX):.2f} {sy(W):.2f} '
  f'H {sx(0):.2f} Z"/>')

# shell / rim inner line  (620 band, 20 rim to front-left-right, 80 to back wall)
# The right-hand end of the opening is TWO tangent arcs, measured off the plan:
# R330 (a true 20 mm offset of the outer R350) carries the front edge round to the
# rightmost point, and an R290 fillet takes that point back up to the 80 mm ledge.
RSH  = RAD - RIM_B                 # 330 : front / curved opening arc
RXE  = CX + RSH                    # 1480 : rightmost point of the opening
RFIL = CY - RIM_T                  # 290 : back fillet radius
FCX  = RXE - RFIL                  # 1190 : fillet centre x, where it meets y=80
LC   = 330.0                                            # left shell arc centre x
RL   = (W - RIM_T - RIM_B) / 2.0                        # 310
A(f'<path class="inner" d="M {sx(LC):.2f} {sy(RIM_T):.2f} '
  f'H {sx(FCX):.2f} '
  f'A {RFIL*S:.2f} {RFIL*S:.2f} 0 0 1 {sx(RXE):.2f} {sy(CY):.2f} '
  f'A {RSH*S:.2f} {RSH*S:.2f} 0 0 1 {sx(CX):.2f} {sy(W-RIM_B):.2f} '
  f'H {sx(LC):.2f} '
  f'A {RL*S:.2f} {RL*S:.2f} 0 0 1 {sx(LC):.2f} {sy(RIM_T):.2f} Z"/>')

# internal bathing well (stadium 1020 x 420)
rw = WELL_W / 2.0
A(f'<path class="inner" d="M {sx(WX0+rw):.2f} {sy(WY0):.2f} '
  f'H {sx(WX1-rw):.2f} A {rw*S:.2f} {rw*S:.2f} 0 0 1 {sx(WX1-rw):.2f} {sy(WY1):.2f} '
  f'H {sx(WX0+rw):.2f} A {rw*S:.2f} {rw*S:.2f} 0 0 1 {sx(WX0+rw):.2f} {sy(WY0):.2f} Z"/>')

# waste outlet
wx, wy = sx(WASTE_X), sy(WASTE_Y)
A(f'<circle class="inner" cx="{wx:.2f}" cy="{wy:.2f}" r="{(WASTE_D/2)*S:.2f}"/>')
A(f'<circle class="thin"  cx="{wx:.2f}" cy="{wy:.2f}" r="{(86/2)*S:.2f}"/>')
line(wx - 6, wy, wx + 6, wy, 'ctr'); line(wx, wy - 6, wx, wy + 6, 'ctr')

# overflow slot on back rim line
A(f'<rect class="inner" x="{sx(L/2-OF_W/2):.2f}" y="{sy(RIM_T)-0.55:.2f}" '
  f'width="{OF_W*S:.2f}" height="1.1" rx="0.5"/>')

# --- plan dimensions
dim_h(sx(0), sx(L), sy(0) - 14, '1500', ext_from=sy(0))
dim_h(sx(WX0), sx(WX1), sy(W) + 9.5, '1020', ext_from=sy(W), flip=True)
dim_v(sy(0), sy(W), sx(0) - 31, '720', ext_from=sx(0))
dim_v(sy(RIM_T), sy(W - RIM_B), sx(0) - 22, '620', ext_from=sx(0))
dim_v(sy(WY0), sy(WY1), sx(0) - 13, '420', ext_from=sx(0))
dim_v(sy(0), sy(RIM_T), sx(0) - 5, '80', ext_from=sx(0), size=2.1)
dim_v(sy(W - RIM_B), sy(W), sx(0) - 5, '20', ext_from=sx(0), size=2.1)
dim_v(sy(0), sy(CY), sx(L) + 8, '370', ext_from=sx(L), flip=True)

# radius leader
ang = math.radians(28)
rx1, ry1 = sx(CX) + RAD * S * math.cos(ang), sy(CY) + RAD * S * math.sin(ang)
A(f'<line class="dim" x1="{sx(CX):.2f}" y1="{sy(CY):.2f}" x2="{rx1:.2f}" y2="{ry1:.2f}" '
  f'marker-end="url(#ar)"/>')
txt(sx(1330), sy(545), 'R350', size=2.5, anchor='middle')
A(f'<circle cx="{sx(CX):.2f}" cy="{sy(CY):.2f}" r=".45" fill="#0d5bb8"/>')

# waste position dims
dim_h(sx(0), wx, sy(0) - 7.0, '750', ext_from=sy(0))
line(wx, sy(0) - 7.0, wx, wy - 6, 'ext')
line(wx + 6, wy, sx(L) + 17 + 1.6, wy, 'ext')
dim_v(sy(0), wy, sx(L) + 17, '260', ext_from=None, flip=True)
line(sx(L), sy(0), sx(L) + 17 + 1.6, sy(0), 'ext')

# leaders / labels
def leader(x1, y1, x2, y2, label, anchor='start', dy=-1.0, size=2.3):
    A(f'<path class="dim" d="M {x1:.2f} {y1:.2f} L {x2:.2f} {y2:.2f}" marker-start="url(#ar)"/>')
    A(f'<line class="dim" x1="{x2:.2f}" y1="{y2:.2f}" x2="{x2 + (5 if anchor=="start" else -5):.2f}" y2="{y2:.2f}"/>')
    txt(x2 + (5.4 if anchor == 'start' else -5.4), y2 + dy, label, size=size, anchor=anchor)

leader(sx(L/2 + OF_W/2), sy(RIM_T), sx(L/2) + 26, sy(0) - 3.6, 'OVERFLOW', anchor='start')
leader(wx + (86/2)*S*0.71, wy + (86/2)*S*0.71, wx + 14, wy + 12, 'Ø52 WASTE OUTLET', anchor='start')

txt(sx(L/2), sy(W) + 19.0, 'PLAN  —  LEFT HAND (LH)', size=4.0, weight='700', ls='0.5')

# ============================================================ FRONT ELEVATION
EPX, EFLOOR = (75.0, 232.0) if WEB else (68.0, 222.0)
def ex(v): return EPX + v * S
def ey(h): return EFLOOR - h * S          # h = height above floor

# floor line + hatch
A(f'<rect x="{ex(-70):.2f}" y="{EFLOOR:.2f}" width="{(L+140)*S:.2f}" height="4" fill="url(#floor)"/>')
line(ex(-70), EFLOOR, ex(L + 70), EFLOOR, 'outline')

# outer body: left edge vertical, right edge tapers in 90mm to the floor
A(f'<path class="outline" d="M {ex(0):.2f} {ey(H_OA):.2f} H {ex(L):.2f} '
  f'L {ex(BASE_W):.2f} {ey(0):.2f} H {ex(0):.2f} Z"/>')

# internal profile
A(f'<path class="inner" d="M {ex(26):.2f} {ey(H_OA-8):.2f} '
  f'C {ex(120):.2f} {ey(368):.2f} {ex(168):.2f} {ey(236):.2f} {ex(232):.2f} {ey(H_FLOOR+26):.2f} '
  f'C {ex(252):.2f} {ey(H_FLOOR+6):.2f} {ex(262):.2f} {ey(H_FLOOR):.2f} {ex(288):.2f} {ey(H_FLOOR):.2f} '
  f'H {ex(1196):.2f} '
  f'C {ex(1282):.2f} {ey(H_FLOOR):.2f} {ex(1388):.2f} {ey(228):.2f} {ex(1470):.2f} {ey(H_OA-8):.2f}"/>')
# internal floor fall line
A(f'<path class="thin" d="M {ex(292):.2f} {ey(H_FLOOR-9):.2f} '
  f'C {ex(620):.2f} {ey(H_FLOOR-16):.2f} {ex(900):.2f} {ey(H_FLOOR-16):.2f} {ex(1192):.2f} {ey(H_FLOOR-9):.2f}"/>')
# overflow on far wall + waste
A(f'<rect class="inner" x="{ex(L/2-OF_W/2):.2f}" y="{ey(H_OA-62):.2f}" '
  f'width="{OF_W*S:.2f}" height="1.3" rx="0.6"/>')
A(f'<rect class="hidden" x="{ex(WASTE_X-WASTE_D/2):.2f}" y="{ey(H_FLOOR-4):.2f}" '
  f'width="{WASTE_D*S:.2f}" height="2.6"/>')
line(ex(WASTE_X), ey(H_FLOOR+62), ex(WASTE_X), ey(-34), 'ctr')
leader(ex(WASTE_X+WASTE_D/2), ey(H_FLOOR-10), ex(WASTE_X)+30, ey(238), 'WASTE OUTLET', anchor='start')

# --- elevation dimensions
dim_h(ex(0), ex(BASE_W), EFLOOR + 12, '1410', ext_from=EFLOOR, flip=True)
dim_h(ex(0), ex(L), ey(H_OA) - 9.0, '1500', ext_from=ey(H_OA))
dim_v(ey(H_OA), ey(0), ex(0) - 23, '569', ext_from=ex(0))
dim_v(ey(H_OA), ey(H_FLOOR), ex(0) - 14, '439', ext_from=ex(0))
dim_v(ey(H_FLOOR), ey(0), ex(0) - 5.5, '130', ext_from=ex(0), size=2.1)
leader(ex(L/2 - OF_W/2), ey(H_OA-62), ex(L/2) - 34, ey(H_OA) - 4.5, 'OVERFLOW (FAR WALL)', anchor='end')

txt(ex(L/2), EFLOOR + 21.0, 'FRONT ELEVATION', size=4.0, weight='700', ls='0.5')

# projection link lines (plan <-> elevation)
for v in (0.0, L):
    line(ex(v), sy(W) + 3.0, ex(v), ey(H_OA) - 3.0, 'ctr')

if not WEB:
    # ================================================================= SIDE PANEL
    PANX, PANW = 296.0, 112.0
    def panel(y, h, title):
        A(f'<rect class="tb" x="{PANX:.2f}" y="{y:.2f}" width="{PANW:.2f}" height="{h:.2f}" fill="none"/>')
        A(f'<rect class="wash2" x="{PANX:.2f}" y="{y:.2f}" width="{PANW:.2f}" height="7"/>')
        A(f'<line class="tb" x1="{PANX:.2f}" y1="{y+7:.2f}" x2="{PANX+PANW:.2f}" y2="{y+7:.2f}"/>')
        txt(PANX + 3, y + 4.9, title, size=3.1, anchor='start', weight='700', ls='0.6', fill='#1F4A52')

    # -- specification table
    SPY, SPH = 20.0, 114.0
    panel(SPY, SPH, 'SPECIFICATION')
    rows = [('Brand', 'Hettie & Co'),
        ('Product', 'Albi 1500 corner bath'),
            ('Orientation', 'Left hand (LH) shown'),
            ('Overall length', '1500 mm'),
            ('Overall width', '720 mm'),
            ('Overall height', '569 mm'),
            ('Base contact width', '1410 mm'),
            ('Internal well (L × W)', '1020 × 420 mm'),
            ('Internal depth', '439 mm'),
            ('Internal floor height', '130 mm'),
            ('Rim — back / front', '80 mm / 20 mm'),
            ('Curved end radius', 'R350 mm'),
            ('Waste position', '750 from LH end'),
            ('', '260 from back edge'),
            ('Overflow', 'Back wall, 62 below rim'),
            ('Waste outlet', 'Ø52 mm')]
    yy = SPY + 12.0
    for i, (k, v) in enumerate(rows):
        if i % 2 == 0:
            A(f'<rect class="wash" x="{PANX+0.6:.2f}" y="{yy-3.5:.2f}" width="{PANW-1.2:.2f}" height="6.4"/>')
        txt(PANX + 3, yy, k, size=2.5, anchor='start', fill='#444')
        txt(PANX + PANW - 3, yy, v, size=2.5, anchor='end', weight='600')
        yy += 6.4
    A(f'<line class="tbh" x1="{PANX+50:.2f}" y1="{SPY+7:.2f}" x2="{PANX+50:.2f}" y2="{SPY+SPH:.2f}"/>')

    # -- notes
    NY, NH = 138.0, 60.0
    panel(NY, NH, 'NOTES')
    notes = ['1.  All dimensions in millimetres (mm).',
             '2.  Do not scale from this drawing.',
             '3.  Dimensions transcribed from the manufacturer',
             '     outline drawing; verify against the delivered',
             '     product before cutting, framing or tiling.',
             '4.  Curved end R350, rim opening and bathing well',
             '     measured from the manufacturer outline; internal',
             '     floor height and overflow size are derived.',
             '5.  Right hand (RH) version is a mirror image of this',
             '     drawing about the vertical centreline.',
             '6.  Allow clearance below the bath for the waste,',
             '     trap and a removable access panel.']
    yy = NY + 12.0
    for n in notes:
        txt(PANX + 3, yy, n, size=2.35, anchor='start')
        yy += 4.0

    # -- key
    KY, KH = 204.0, 32.0
    panel(KY, KH, 'LINE KEY')
    keys = [('outline', 'Outline / visible edge'), ('inner', 'Rim & internal well'),
            ('hidden', 'Hidden detail'), ('ctr', 'Centreline / projection')]
    yy = KY + 12.5
    for cls, lab in keys:
        A(f'<line class="{cls}" x1="{PANX+3:.2f}" y1="{yy-0.8:.2f}" x2="{PANX+20:.2f}" y2="{yy-0.8:.2f}"/>')
        txt(PANX + 24, yy, lab, size=2.4, anchor='start')
        yy += 5.0

    # ================================================================ TITLE BLOCK
    TBX, TBY, TBW, TBH = 296.0, 242.0, 112.0, 44.0
    A(f'<rect class="tb" x="{TBX:.2f}" y="{TBY:.2f}" width="{TBW:.2f}" height="{TBH:.2f}"/>')
    A(f'<rect class="wash2" x="{TBX:.2f}" y="{TBY:.2f}" width="{TBW:.2f}" height="15"/>')
    A(f'<rect fill="#E0694A" x="{TBX:.2f}" y="{TBY:.2f}" width="{TBW:.2f}" height="1.1"/>')
    place_logo(TBX + 3.5, TBY + 4.0, 33.0)
    A(f'<line class="tbh" x1="{TBX+40:.2f}" y1="{TBY+3.4:.2f}" '
      f'x2="{TBX+40:.2f}" y2="{TBY+12.6:.2f}"/>')
    txt(TBX + 44, TBY + 8.1, 'ALBI 1500', size=4.3, anchor='start', weight='700',
        ls='0.4', fill='#1F4A52')
    txt(TBX + 44, TBY + 12.4, 'BACK-TO-WALL CORNER BATH — LH', size=2.6,
        anchor='start', weight='600', ls='0.35', fill='#52706f')
    A(f'<line class="tb" x1="{TBX:.2f}" y1="{TBY+15:.2f}" x2="{TBX+TBW:.2f}" y2="{TBY+15:.2f}"/>')

    cells = [(0, 15, 56, 10, 'DRAWING No.', 'HC-ALBI-1500-LH-01'),
             (56, 15, 56, 10, 'REVISION', 'A'),
             (0, 25, 37.3, 10, 'SCALE', '1:10 @ A3'),
             (37.3, 25, 37.4, 10, 'UNITS', 'mm'),
             (74.7, 25, 37.3, 10, 'DATE', datetime.date.today().strftime('%d.%m.%Y')),
             (0, 35, 56, 9, 'DRAWN', ''),
             (56, 35, 56, 9, 'PROJECTION', '')]
    for cx_, cy_, cw, ch, k, v in cells:
        A(f'<rect class="tbh" x="{TBX+cx_:.2f}" y="{TBY+cy_:.2f}" width="{cw:.2f}" '
          f'height="{ch:.2f}" fill="none"/>')
        txt(TBX + cx_ + 2.2, TBY + cy_ + 3.4, k, size=2.0, anchor='start',
            fill='#7b8f8e', ls='0.5')
        if v:
            txt(TBX + cx_ + 2.2, TBY + cy_ + 8.0, v, size=2.75, anchor='start',
                weight='600', fill='#1F4A52')

    # third-angle projection symbol
    sxc, syc = TBX + 56 + 31, TBY + 35 + 5.6
    A(f'<circle class="thin" cx="{sxc-9:.2f}" cy="{syc:.2f}" r="2.9"/>')
    A(f'<circle class="thin" cx="{sxc-9:.2f}" cy="{syc:.2f}" r="1.6"/>')
    A(f'<path class="thin" d="M {sxc-2:.2f} {syc-2.9:.2f} L {sxc+6:.2f} {syc-1.6:.2f} '
      f'L {sxc+6:.2f} {syc+1.6:.2f} L {sxc-2:.2f} {syc+2.9:.2f} Z"/>')
    line(sxc - 13.2, syc, sxc + 9, syc, 'ctr')
    txt(TBX + 56 + 2.2, TBY + 35 + 8.0, '3rd', size=2.6, anchor='start',
        weight='600', fill='#1F4A52')

# ------------------------------------------------- brand mark on web variant
if WEB:
    place_logo(SW - 66.0, SH - 30.0, 54.0)
    txt(SW - 39.0, SH - 12.0, 'ALBI 1500 CORNER BATH — LH', size=2.9,
        weight='600', ls='0.5', fill='#52706f')

A('</svg>')
fn = 'albi-1500-lh-views.svg' if WEB else 'albi-1500-lh-spec.svg'
open('/home/user/modulairx/drawings/' + fn, 'w').write('\n'.join(out))
print('ok')
