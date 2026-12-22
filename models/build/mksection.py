import json
P=json.load(open('section_mm.json'))
T='#1F4A52'; A='#E0694A'; G='#52706f'
X=lambda y:250+y; Y=lambda z:800-z
o=['<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1230 930" width="1230" height="930">',
   '<rect width="1230" height="930" fill="#fff"/>','<g font-family="Helvetica,Arial,sans-serif">',
   '<g stroke="#15343a" stroke-width="2.4" stroke-linecap="round" fill="none">']
for a,b in P: o.append(f'<line x1="{X(a[0]):.2f}" y1="{Y(a[1]):.2f}" x2="{X(b[0]):.2f}" y2="{Y(b[1]):.2f}"/>')
o.append('</g>')
def dimh(y1,y2,zl,label,flip=False):
    x1,x2,yy=X(y1),X(y2),Y(zl)
    o.append(f'<line x1="{x1}" y1="{yy}" x2="{x2}" y2="{yy}" stroke="{T}" stroke-width="1.1"/>')
    for x,d in ((x1,1),(x2,-1)): o.append(f'<path d="M{x} {yy} l{7*d} -2.6 l0 5.2 z" fill="{T}"/>')
    o.append(f'<text x="{(x1+x2)/2:.1f}" y="{yy+19 if flip else yy-8}" fill="{T}" font-size="17" font-weight="600" text-anchor="middle">{label}</text>')
def dimv(z1,z2,yl,label):
    y1,y2,xx=Y(z1),Y(z2),X(yl); m=(y1+y2)/2
    o.append(f'<line x1="{xx}" y1="{y1}" x2="{xx}" y2="{y2}" stroke="{T}" stroke-width="1.1"/>')
    for y,d in ((y1,1),(y2,-1)): o.append(f'<path d="M{xx} {y} l-2.6 {7*d} l5.2 0 z" fill="{T}"/>')
    o.append(f'<text x="{xx-9}" y="{m+5:.1f}" fill="{T}" font-size="17" font-weight="600" text-anchor="middle" transform="rotate(-90 {xx-9} {m+5:.1f})">{label}</text>')
for yv,zt,zb in ((0,569,-60),(80,569,660),(700,569,660),(720,569,-60),(160,130,-20),(580,130,-20)):
    o.append(f'<line x1="{X(yv)}" y1="{Y(zt)}" x2="{X(yv)}" y2="{Y(zb)}" stroke="{T}" stroke-width="0.7" stroke-dasharray="3 3" opacity="0.6"/>')
dimh(0,80,660,'80'); dimh(80,700,660,'620'); dimh(700,720,615,'20')
dimh(160,580,-45,'420 well'); dimh(0,720,-100,'720')
dimv(0,569,-40,'569'); dimv(130,569,770,'439 internal'); dimv(0,130,770,'130')
o.append(f'<line x1="{X(710)}" y1="{Y(640)}" x2="{X(712)}" y2="{Y(578)}" stroke="{A}" stroke-width="1.5"/>')
o.append(f'<text x="{X(770)}" y="{Y(648)}" fill="{A}" font-size="15" font-weight="700" text-anchor="middle">front rim 20</text>')
o.append(f'<text x="{X(40)}" y="{Y(700)}" fill="{A}" font-size="15" font-weight="700" text-anchor="middle">wall ledge 80</text>')
o.append(f'<text x="250" y="40" fill="{T}" font-size="26" font-weight="700">Albi 1500 LH — cross-section at mid-length</text>')
o.append(f'<text x="250" y="66" fill="{G}" font-size="15">Cut from the delivered mesh, not drawn by hand. Dimensions in mm. Back / wall side at left.</text>')
o.append(f'<text x="250" y="88" fill="{G}" font-size="14">Well centred on 370, not on the 720 body centreline, as measured from the manufacturer plan.</text>')
o.append('</g></svg>')
open('section.svg','w').write('\n'.join(o)); print('ok')
