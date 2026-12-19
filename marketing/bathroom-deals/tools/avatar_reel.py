"""Usage: python3 avatar_reel.py storyboard.json  (keys: avatar, out, cover, cover_at, crop [x,y,w,h], music, music_volume, broll [{start,end,image|images}], optional speech = a voice file to use instead of the avatar video's own sound).
Avatar video as the base, with full-frame product B-roll cut in at set times, logo card, music under the voice."""
import json, os, subprocess, sys
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
import make_reel as mr
from PIL import Image

sb = json.load(open(sys.argv[1])); base = os.path.dirname(os.path.abspath(sys.argv[1]))
src = os.path.join(base, sb["avatar"]); out = os.path.join(base, sb["out"])
W, H, FPS = mr.W, mr.H, mr.FPS
dur = mr.probe(src)
n = int(dur * FPS)
cx, cy, cw, ch = sb["crop"]  # crop box in the source (removes the watermark), then scaled to 1080x1920
dec = subprocess.Popen(["ffmpeg", "-loglevel", "error", "-i", src, "-vf",
    f"crop={cw}:{ch}:{cx}:{cy},scale={W}:{H}:flags=lanczos,fps={FPS}", "-f", "rawvideo", "-pix_fmt", "rgb24", "-"],
    stdout=subprocess.PIPE)
logo = Image.open(mr.DEFAULT_LOGO).convert("RGBA")
overlay = mr.text_layer({}, logo)
broll = []
for b in sb["broll"]:
    if b.get("images"):
        photo = mr.load_grid([os.path.join(base, p) for p in b["images"]], "full")
    else:
        photo = mr.load_photo(os.path.join(base, b["image"]), b.get("fit", "full"))
    broll.append((b["start"], b["end"], photo))
silent = out + ".silent.mp4"
enc = subprocess.Popen(["ffmpeg", "-y", "-loglevel", "error", "-f", "rawvideo", "-pix_fmt", "rgb24", "-s", f"{W}x{H}",
    "-r", str(FPS), "-i", "-", "-c:v", "libx264", "-preset", "medium", "-crf", "20", "-pix_fmt", "yuv420p",
    "-movflags", "+faststart", silent], stdin=subprocess.PIPE)
BLEND = 4  # frames of dissolve at each cut
fsize = W * H * 3
i = 0
while True:
    raw = dec.stdout.read(fsize)
    if len(raw) < fsize:
        break
    t = i / FPS
    frame = Image.frombytes("RGB", (W, H), raw)
    for s, e, photo in broll:
        if s <= t < e:
            k = (t - s) / max(e - s, 1e-3)
            z = 1.0 + 0.04 * k
            zw, zh = round(W * z), round(H * z)
            big = photo.resize((zw, zh), Image.BILINEAR)
            l, tp = (zw - W) // 2, (zh - H) // 2
            pic = big.crop((l, tp, l + W, tp + H))
            # dissolve only where the B-roll meets Ellie; back-to-back product shots cut straight to each other
            # (otherwise Ellie shows through between shots; owner rule 19 Dec 2026: B-roll stays on the product)
            fade_in = not any(abs(pe - s) < 0.02 for _, pe, _ in broll)
            fade_out = not any(abs(ps - e) < 0.02 for ps, _, _ in broll)
            a = min(1.0, (t - s) * FPS / BLEND if fade_in else 1.0, (e - t) * FPS / BLEND if fade_out else 1.0)
            frame = Image.blend(frame, pic, a)
            break
    frame.paste(overlay, (0, 0), overlay)
    if i == int(sb.get("cover_at", 1.0) * FPS) and sb.get("cover"):
        frame.save(os.path.join(base, sb["cover"]), quality=90)
    enc.stdin.write(frame.tobytes())
    i += 1
enc.stdin.close(); enc.wait(); dec.wait()
speech = os.path.join(base, "speech.wav")
voice_src = os.path.join(base, sb["speech"]) if sb.get("speech") else src
subprocess.run(["ffmpeg", "-loglevel", "error", "-y", "-i", voice_src, "-vn", "-ac", "1", "-ar", "48000", speech], check=True)
mr.add_audio(silent, out, speech, os.path.join(base, sb["music"]), 0.0, float(sb.get("music_volume", 0.2)))
os.remove(silent)
mr.shrink_to_limit(out)
print(f"wrote {out} ({mr.probe(out):.1f}s, {os.path.getsize(out)/1e6:.2f} MB)")
