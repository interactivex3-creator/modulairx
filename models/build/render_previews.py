import bpy, math, os, json, struct
OUT='/home/user/modulairx/models'

with open(os.path.join(OUT,'albi-1500-rh.glb'),'rb') as f: data=f.read()
off=12; j=None
while off < len(data):
    ln,ty = struct.unpack_from('<II', data, off)
    if ty==0x4E4F534A: j=json.loads(data[off+8:off+8+ln]); break
    off += 8+ln
mins=[a['min'] for a in j['accessors'] if 'min' in a and len(a['min'])==3]
maxs=[a['max'] for a in j['accessors'] if 'max' in a and len(a['max'])==3]
lo=[min(c[i] for c in mins) for i in range(3)]; hi=[max(c[i] for c in maxs) for i in range(3)]
print('GLB_SIZE_M %.4f %.4f %.4f  (floor y=%.4f)'%(hi[0]-lo[0],hi[1]-lo[1],hi[2]-lo[2],lo[1]))
print('GLB_MESHES', len(j.get('meshes',[])), 'MATERIALS', [m.get('name') for m in j.get('materials',[])])

bpy.ops.wm.open_mainfile(filepath=os.path.join(OUT,'albi-1500-rh.blend'))
sc=bpy.context.scene
sc.render.engine='CYCLES'; sc.cycles.device='CPU'
sc.cycles.samples=72; sc.cycles.use_denoising=True
sc.render.resolution_x=1280; sc.render.resolution_y=960
sc.view_settings.view_transform='AgX'; sc.view_settings.look='AgX - Medium High Contrast'

# gradient world: bright above, dark below -> gives white gloss something to reflect
w=bpy.data.worlds.new('studio'); sc.world=w; w.use_nodes=True
nt=w.node_tree; nt.nodes.clear()
tex=nt.nodes.new('ShaderNodeTexGradient'); tex.gradient_type='EASING'
mp=nt.nodes.new('ShaderNodeMapping'); mp.inputs['Rotation'].default_value=(math.radians(90),0,0)
co=nt.nodes.new('ShaderNodeTexCoord')
ramp=nt.nodes.new('ShaderNodeValToRGB')
ramp.color_ramp.elements[0].position=0.30; ramp.color_ramp.elements[0].color=(0.035,0.038,0.042,1)
ramp.color_ramp.elements[1].position=0.80; ramp.color_ramp.elements[1].color=(0.92,0.93,0.95,1)
bg=nt.nodes.new('ShaderNodeBackground'); bg.inputs[1].default_value=1.0
out=nt.nodes.new('ShaderNodeOutputWorld')
nt.links.new(co.outputs['Generated'],mp.inputs['Vector'])
nt.links.new(mp.outputs['Vector'],tex.inputs['Vector'])
nt.links.new(tex.outputs['Color'],ramp.inputs['Fac'])
nt.links.new(ramp.outputs['Color'],bg.inputs['Color'])
nt.links.new(bg.outputs['Background'],out.inputs['Surface'])

def area(name,loc,rot,energy,sx,sy):
    l=bpy.data.lights.new(name,'AREA'); l.energy=energy; l.shape='RECTANGLE'
    l.size=sx; l.size_y=sy
    o=bpy.data.objects.new(name,l); o.location=loc; o.rotation_euler=rot
    sc.collection.objects.link(o); return o
area('key',(-1.5,-2.0,2.6),(math.radians(48),0,math.radians(-36)),900,3.0,2.0)
area('fill',(2.6,-1.4,1.5),(math.radians(72),0,math.radians(64)),220,2.5,2.0)
area('top',(0,0.3,3.1),(0,0,0),500,4.0,2.5)

# dark card to give the gloss a reflection edge
bpy.ops.mesh.primitive_plane_add(size=7, location=(0,3.4,1.7), rotation=(math.radians(90),0,0))
card=bpy.context.object
cm=bpy.data.materials.new('card'); cm.use_nodes=True
cm.node_tree.nodes['Principled BSDF'].inputs['Base Color'].default_value=(0.05,0.055,0.06,1)
cm.node_tree.nodes['Principled BSDF'].inputs['Roughness'].default_value=0.6
card.data.materials.append(cm)

bpy.ops.mesh.primitive_plane_add(size=16, location=(0,0,0))
g=bpy.context.object
gm=bpy.data.materials.new('floor'); gm.use_nodes=True
gm.node_tree.nodes['Principled BSDF'].inputs['Base Color'].default_value=(0.30,0.295,0.285,1)
gm.node_tree.nodes['Principled BSDF'].inputs['Roughness'].default_value=0.42
g.data.materials.append(gm)

cd=bpy.data.cameras.new('cam'); cd.lens=62
cam=bpy.data.objects.new('cam',cd); sc.collection.objects.link(cam); sc.camera=cam
tgt=bpy.data.objects.new('tgt',None); tgt.location=(0,0,0.27); sc.collection.objects.link(tgt)
c=cam.constraints.new('TRACK_TO'); c.target=tgt; c.track_axis='TRACK_NEGATIVE_Z'; c.up_axis='UP_Y'

shots=[('hero',(2.25,-2.10,1.55),(0,0,0.27)),
       ('detail',(1.05,-1.35,2.35),(0.05,-0.05,0.30)),
       ('end',(-2.45,-1.70,1.20),(0,0,0.28))]
for tag,loc,look in shots:
    cam.location=loc; tgt.location=look
    sc.render.filepath=os.path.join(OUT,'preview-%s.png'%tag)
    bpy.ops.render.render(write_still=True)
    print('RENDERED',tag)
print('RENDER_DONE')
