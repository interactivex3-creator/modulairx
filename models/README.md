# Albi 1500 Back-to-Wall Corner Bath (RH) — 3D model

3D assets for the product page on **freestandingbathsonline.com.au**.

## Files

| File | Use |
|---|---|
| `albi-1500-rh.glb` | Web 3D viewer (`<model-viewer>`, three.js, Shopify, WooCommerce 3D plugins) |
| `albi-1500-rh.usdz` | iOS AR Quick Look (`ios-src`) |
| `albi-1500-rh.blend` | Blender source — edit here, re-export |
| `viewer.html` | Working viewer page, ready to lift into the product template |
| `preview-*.png` | Studio renders — poster frame, gallery images |
| `build/albi_model.py` | The script that generates the whole model |

## Model facts

- Built to drawing **HC-ALBI-1500-RH-01** (`/drawings`). Same dimensions, same source.
- **Real-world scale, metres.** 1.500 × 0.720 × 0.569 m. Drop it into AR and it is the right size.
- Origin is centred on the footprint with the base at `y = 0`, so it sits on the floor with no offset.
- ~11,500 triangles, 2 materials, ~220 KB. Loads fast on mobile.
- Three named parts: `Albi_1500_Corner_Bath_RH`, `Waste_Outlet`, `Overflow`.
- Manifold, no loose or non-manifold edges.

## Embedding

```html
<script type="module"
  src="https://ajax.googleapis.com/ajax/libs/model-viewer/4.0.0/model-viewer.min.js"></script>

<model-viewer
    src="albi-1500-rh.glb"
    ios-src="albi-1500-rh.usdz"
    poster="preview-hero.png"
    alt="Albi 1500 back-to-wall corner bath, right hand"
    camera-controls touch-action="pan-y"
    auto-rotate auto-rotate-delay="2500"
    camera-orbit="42deg 68deg auto"
    environment-image="neutral" shadow-intensity="0.9"
    ar ar-modes="webxr scene-viewer quick-look" ar-scale="fixed" ar-placement="floor">
</model-viewer>
```

Serve `.glb` as `model/gltf-binary` and `.usdz` as `model/vnd.usdz+zip`, and enable
gzip/brotli on `.glb`. On Apple hardware the `ios-src` is what drives "View in your
bathroom"; without it AR silently falls back to the 3D view.

## Regenerating

```bash
python3.13 -m venv venv && ./venv/bin/pip install bpy
```

```bash
./venv/bin/python build/albi_model.py
```

Dimensions live in the constants at the top of the script. Change one and the model,
the GLB and the USDZ all follow. For the **left-hand** version, mirror on X and flip
the normals — do not re-model it.

## Caveats

- The outer taper, bowl profile and rim radius are a faithful but interpreted reading of
  the manufacturer outline; they are not a scan. Overall sizes, bathing well, depth and
  waste position come straight from the drawing and are exact.
- Finish is modelled as gloss white acrylic with chrome fittings. No tap is included —
  tapware is specified separately.
