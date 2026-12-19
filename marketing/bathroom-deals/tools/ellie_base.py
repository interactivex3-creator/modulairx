"""Usage: python3 ellie_base.py intro.mp4 outro.mp4 total_seconds out.mp4
Builds the full-length Ellie base video for avatar_reel.py when Ellie is only on screen at the start and in the
last seconds (owner rule, 19 Dec 2026): the intro clip plays from 0, the outro clip ends exactly at total_seconds,
and the gap in between holds the intro's last frame (it is always covered by B-roll in the storyboard).
Both clips are scaled to 720x1280 and the base is silent: pass the full ElevenLabs voice file as `speech`."""
import subprocess, sys
intro, outro, total, out = sys.argv[1], sys.argv[2], float(sys.argv[3]), sys.argv[4]
def dur(f):
    return float(subprocess.check_output(["ffprobe", "-v", "error", "-show_entries", "format=duration", "-of", "csv=p=0", f]).decode())
di, do = dur(intro), dur(outro)
gap = total - di - do
if gap < 0:
    sys.exit(f"intro ({di:.1f}s) + outro ({do:.1f}s) is longer than the reel ({total:.1f}s)")
v = "scale=720:1280:force_original_aspect_ratio=increase,crop=720:1280,fps=30,setsar=1"
fc = (f"[0:v]{v},tpad=stop_mode=clone:stop_duration={gap:.3f}[a];[1:v]{v}[b];[a][b]concat=n=2:v=1:a=0[v]")
subprocess.run(["ffmpeg", "-loglevel", "error", "-y", "-i", intro, "-i", outro, "-filter_complex", fc,
                "-map", "[v]", "-an", "-c:v", "libx264", "-crf", "18", "-pix_fmt", "yuv420p", out], check=True)
print(f"wrote {out}: intro 0–{di:.1f}s, held frame to {di+gap:.1f}s, outro to {total:.1f}s")
