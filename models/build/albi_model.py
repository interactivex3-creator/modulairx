"""Albi 1500 back-to-wall corner bath (LH) — procedural Blender model.
Driven by the same dimensions as drawing HC-ALBI-1500-LH-01.
Geometry measured off the manufacturer plan: every arc fitted, not assumed.
Built in millimetres, exported in metres."""
import bpy, bmesh, math, os
from mathutils import Vector

OUT, N, BOWL_LOOPS = '/home/user/modulairx/models', 160, 18

L, W          = 1500.0, 720.0
R_OUT         = 350.0                    # outer curved-end radius (fitted)
CX, CY        = L - R_OUT, W - R_OUT     # 1150, 370 — arc centre
                                         # right edge straight 0..370; front straight 0..1150
RIM_T, RIM_B  = 80.0, 20.0
H_OA, H_INT   = 569.0, 439.0
H_FLOOR       = H_OA - H_INT             # 130
TAPER         = 90.0                     # inward lean of exposed faces
WELL_L, WELL_W= 1020.0, 420.0
WX0           = 245.0
WELL_CY       = 370.0                       # well centreline (not the body centreline)
WY0, WY1      = WELL_CY - WELL_W/2, WELL_CY + WELL_W/2   # 160 / 580
R_WELL        = WELL_W / 2.0
R_SHELL_L     = (W - RIM_T - RIM_B) / 2.0   # 310
OPEN_CY       = (RIM_T + (W - RIM_B)) / 2.0 # 390 — opening centreline
LC            = RIM_B + R_SHELL_L           # 330
R_SHELL_R     = R_OUT - RIM_B               # 330 — opening offset 20 from outer arc
WASTE_X, WASTE_Y, WASTE_R = 750.0, 260.0, 26.0
OF_W, OF_H, OF_DROP       = 85.0, 26.0, 62.0

# --------------------------------------------------------------- polylines
def arc(cx, cy, r, a0, a1, n):
    return [(cx + r*math.cos(math.radians(a)), cy + r*math.sin(math.radians(a)))
            for a in (a0 + (a1-a0)*i/(n-1) for i in range(n))]

def seg(p, q, n):
    return [(p[0] + (q[0]-p[0])*i/(n-1), p[1] + (q[1]-p[1])*i/(n-1)) for i in range(n)]

def resample(pts, n):
    out = [pts[0]]
    for p in pts[1:]:
        if math.dist(p, out[-1]) > 1e-6:
            out.append(p)
    pts = out
    if math.dist(pts[0], pts[-1]) > 1e-6:
        pts = pts + [pts[0]]
    d = [0.0]
    for i in range(1, len(pts)):
        d.append(d[-1] + math.dist(pts[i], pts[i-1]))
    total, res, j = d[-1], [], 0
    for i in range(n):
        t = total * i / n
        while j < len(d) - 2 and d[j+1] < t:
            j += 1
        span = d[j+1] - d[j]
        f = 0.0 if span < 1e-12 else (t - d[j]) / span
        res.append((pts[j][0] + (pts[j+1][0]-pts[j][0])*f,
                    pts[j][1] + (pts[j+1][1]-pts[j][1])*f))
    return res

def body_outline(r, xr, yf):
    return (seg((0, 0), (xr, 0), 40) + seg((xr, 0), (xr, CY), 8)[1:] +
            arc(CX, CY, r, 0, 90, 48)[1:] +
            seg((CX, yf), (0, yf), 40)[1:] + seg((0, yf), (0, 0), 18)[1:])

RIM_OUT  = resample(body_outline(R_OUT, L, W), N)
BASE_OUT = resample(body_outline(R_OUT - TAPER, L - TAPER, W - TAPER), N)

# The right-hand end of the opening is TWO tangent arcs, measured off the plan:
# R330 (a true 20 mm offset of the outer R350) carries the front edge round to the
# rightmost point, and an R290 fillet takes that point back up to the 80 mm ledge.
R_XEND = CX + R_SHELL_R                     # 1480 — rightmost point of the opening
R_FIL  = CY - RIM_T                         # 290  — back fillet radius
FIL_CX = R_XEND - R_FIL                     # 1190 — fillet centre x
OPENING = resample(
    seg((LC, RIM_T), (FIL_CX, RIM_T), 36) +
    arc(FIL_CX, CY, R_FIL, -90, 0, 32)[1:] +
    arc(CX, CY, R_SHELL_R, 0, 90, 36)[1:] +
    seg((CX, W - RIM_B), (LC, W - RIM_B), 40)[1:] +
    arc(LC, OPEN_CY, R_SHELL_L, 90, 270, 32)[1:], N)

FLOOR_IN = resample(
    seg((WX0 + R_WELL, WY0), (WX0 + WELL_L - R_WELL, WY0), 40) +
    arc(WX0 + WELL_L - R_WELL, WELL_CY, R_WELL, -90, 90, 32)[1:] +
    seg((WX0 + WELL_L - R_WELL, WY1), (WX0 + R_WELL, WY1), 40)[1:] +
    arc(WX0 + R_WELL, WELL_CY, R_WELL, 90, 270, 32)[1:], N)

def blend(t):
    return ((1.0 - math.cos(math.pi * t)) / 2.0) ** 1.12

def bowl_loop(t):
    s = blend(t)
    return [(OPENING[i][0] + (FLOOR_IN[i][0] - OPENING[i][0]) * s,
             OPENING[i][1] + (FLOOR_IN[i][1] - OPENING[i][1]) * s) for i in range(N)]

# --------------------------------------------------------------- mesh helpers
bpy.ops.wm.read_factory_settings(use_empty=True)

def solid(name, loops):
    """loops = [(points, z), ...] top to bottom; caps both ends."""
    bm = bmesh.new()
    rings = [[bm.verts.new((p[0], p[1], z)) for p in pts] for pts, z in loops]
    for a, b in zip(rings, rings[1:]):
        for i in range(len(a)):
            j = (i + 1) % len(a)
            bm.faces.new((a[i], a[j], b[j], b[i]))
    bm.faces.new(rings[0])
    bm.faces.new(list(reversed(rings[-1])))
    bmesh.ops.recalc_face_normals(bm, faces=bm.faces[:])
    me = bpy.data.meshes.new(name)
    bm.to_mesh(me); bm.free()
    ob = bpy.data.objects.new(name, me)
    bpy.context.collection.objects.link(ob)
    return ob

body = solid('Albi1500_Body', [(RIM_OUT, H_OA), (BASE_OUT, 0.0)])
cutter = solid('bowl_cutter',
               [(OPENING, H_OA + 25.0)] +
               [(bowl_loop(k / BOWL_LOOPS), H_OA - H_INT * k / BOWL_LOOPS)
                for k in range(BOWL_LOOPS + 1)])

bpy.context.view_layer.objects.active = body
m = body.modifiers.new('bowl', 'BOOLEAN')
m.operation, m.object, m.solver = 'DIFFERENCE', cutter, 'EXACT'
bpy.ops.object.modifier_apply(modifier='bowl')
bpy.data.objects.remove(cutter, do_unlink=True)

bv = body.modifiers.new('rim_radius', 'BEVEL')
bv.width, bv.segments, bv.limit_method, bv.angle_limit = 2.5, 3, 'ANGLE', math.radians(28)
bv.harden_normals = False
bpy.context.view_layer.objects.active = body
bpy.ops.object.modifier_apply(modifier='rim_radius')

# --------------------------------------------------------------- fittings
bpy.ops.mesh.primitive_cone_add(vertices=56, radius1=WASTE_R, radius2=WASTE_R - 3.0,
                                depth=5.0, location=(WASTE_X, WASTE_Y, H_FLOOR + 1.2))
waste = bpy.context.object; waste.name = 'Albi1500_Waste'

t_of = OF_DROP / H_INT
y_of = OPENING[0][1] + (FLOOR_IN[0][1] - OPENING[0][1]) * blend(t_of)
bpy.ops.mesh.primitive_cylinder_add(vertices=56, radius=OF_H / 2.0, depth=3.0,
                                    location=(WASTE_X, y_of + 1.2, H_OA - OF_DROP),
                                    rotation=(math.pi / 2, 0, 0))
ovf = bpy.context.object; ovf.name = 'Albi1500_Overflow'
ovf.scale = (OF_W / OF_H, 1.0, 1.0)
bpy.ops.object.transform_apply(scale=True)

# --------------------------------------------------------------- materials
def mat(name, base, rough, metal=0.0, coat=0.0):
    m = bpy.data.materials.new(name)
    m.use_nodes = True
    p = m.node_tree.nodes['Principled BSDF']
    p.inputs['Base Color'].default_value = (*base, 1.0)
    p.inputs['Roughness'].default_value = rough
    p.inputs['Metallic'].default_value = metal
    for k in ('Coat Weight', 'Coat'):
        if k in p.inputs:
            p.inputs[k].default_value = coat
            break
    return m

body.data.materials.clear()
body.data.materials.append(mat('Albi Gloss White Acrylic', (0.94, 0.945, 0.94), 0.05, 0.0, 0.4))
chrome = mat('Chrome', (0.72, 0.73, 0.75), 0.11, 1.0)
for o in (waste, ovf):
    o.data.materials.clear()
    o.data.materials.append(chrome)

# --------------------------------------------------------------- shade + place
PARTS = [body, waste, ovf]
bpy.ops.object.select_all(action='DESELECT')
for o in PARTS:
    o.select_set(True)
bpy.context.view_layer.objects.active = body
bpy.ops.object.transform_apply(location=True, rotation=True, scale=True)
bpy.ops.object.select_all(action='DESELECT')

for o in PARTS:
    me = o.data
    for p in me.polygons:
        p.use_smooth = True
    bm = bmesh.new(); bm.from_mesh(me)
    for e in bm.edges:
        e.smooth = (len(e.link_faces) == 2 and e.calc_face_angle() < math.radians(30))
    bm.to_mesh(me); bm.free()
    for v in me.vertices:
        v.co = Vector(((v.co.x - L / 2.0) * 0.001,
                       (v.co.y - W / 2.0) * 0.001,
                       v.co.z * 0.001))
    me.update()

body.name = body.data.name = 'Albi_1500_Corner_Bath_LH'
waste.name = waste.data.name = 'Waste_Outlet'
ovf.name = ovf.data.name = 'Overflow'

root = bpy.data.objects.new('Albi_1500_LH', None)
bpy.context.collection.objects.link(root)
for o in PARTS:
    o.parent = root

bpy.context.scene.unit_settings.system = 'METRIC'
bpy.context.scene.unit_settings.length_unit = 'METERS'
bpy.context.view_layer.update()

tris = 0
for o in PARTS:
    vs = [v.co for v in o.data.vertices]
    tris += sum(len(p.vertices) - 2 for p in o.data.polygons)
    print('%-26s verts %5d  x %.3f..%.3f  y %.3f..%.3f  z %.3f..%.3f' % (
        o.name, len(vs), min(v.x for v in vs), max(v.x for v in vs),
        min(v.y for v in vs), max(v.y for v in vs),
        min(v.z for v in vs), max(v.z for v in vs)))
print('TOTAL_TRIS', tris)
bm = bmesh.new(); bm.from_mesh(body.data)
print('NON_MANIFOLD_EDGES', sum(1 for e in bm.edges if len(e.link_faces) not in (1, 2)))
bm.free()

os.makedirs(OUT, exist_ok=True)
bpy.ops.wm.save_as_mainfile(filepath=os.path.join(OUT, 'albi-1500-lh.blend'))
bpy.ops.export_scene.gltf(filepath=os.path.join(OUT, 'albi-1500-lh.glb'),
                          export_format='GLB', export_apply=True)
try:
    bpy.ops.wm.usd_export(filepath=os.path.join(OUT, 'albi-1500-lh.usdz'))
except Exception as e:
    print('USDZ_SKIPPED', e)
for o in (body, waste, ovf):
    print('SLOTS', o.name, [(sl.material.name if sl.material else None) for sl in o.material_slots])
print('DONE')
