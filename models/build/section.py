import bpy, bmesh, json, mathutils
bpy.ops.wm.open_mainfile(filepath='/home/user/modulairx/models/albi-1500-lh.blend')
o = bpy.data.objects['Albi_1500_Corner_Bath_LH']
bm = bmesh.new(); bm.from_mesh(o.data); bm.transform(o.matrix_world)
res = bmesh.ops.bisect_plane(bm, geom=list(bm.verts)+list(bm.edges)+list(bm.faces),
        plane_co=(0,0,0), plane_no=(1,0,0), clear_inner=False, clear_outer=False)
edges = [g for g in res['geom_cut'] if isinstance(g, bmesh.types.BMEdge)]
segs = [((e.verts[0].co.y, e.verts[0].co.z), (e.verts[1].co.y, e.verts[1].co.z)) for e in edges]
json.dump(segs, open('section.json','w'))
print('SEGMENTS', len(segs))
