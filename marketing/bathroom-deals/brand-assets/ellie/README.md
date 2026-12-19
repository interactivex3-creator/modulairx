# Ellie: Bathroom Deals' on-camera presenter (owner, 18 Dec 2026)

Every Bathroom Deals reel / YouTube Short features **Ellie** talking to camera, with B-roll of the product the reel is about.

| | |
|---|---|
| Who | Ellie, AI presenter (not a real person). Friendly, knowledgeable, upmarket-casual. |
| Images | `ellie-portrait.png` (720×1280, use this for talking videos) and `ellie-landscape.png` (1280×720). Originals in Google Drive › Bathroom Deals Marketing: "Ellie Portrait shot.png" (`1qQgpVasDTAx_QKUwKonTfL5F0iTAWBUc`) and "Ellie landscape shot.png" (`19oVBkXp5VdEGW66eHh6KrEhfDJl5lwtW`). |
| Voice | **Chosen by the owner, 19 Dec 2026: "Elle - light & friendly Australian", ElevenLabs voice_id `lQqSwQSyea2v9sUyTSmI`, model `eleven_v4`, 1 take.** Sample: `voice-samples/CHOSEN-Elle-light-friendly.mp3`. (The other samples in that folder were not chosen.) |
| Name | Only the presenter is called Ellie. The email agent (bd-email-marketer) is Erin (renamed 19 Dec 2026). |

## How a reel with Ellie is made (bd-video-creator / Jordie owns this)
1. Script 15–25 s, hook in the first 2 seconds, spoken by Ellie. Real prices, warranty wording per BRAND.md, no location, no was/now.
2. Voice: ElevenLabs `creative_generate_speech`, Ellie's voice, `eleven_v4`, 1 take.
3. Talking video, **PoYo OmniHuman 2.0 first** (owner, 19 Dec 2026), Runway as backup. Runway is otherwise used for music only.
   - PoYo ($5 per 1,000 credits; OmniHuman 21 credits/s, about $2.10 for 20 s). The key is injected by the proxy for `api.poyo.ai`. Run the CLI with
     `POYO_API_KEY=proxy-injected NODE_USE_ENV_PROXY=1 NODE_EXTRA_CA_CERTS=/root/.ccr/ca-bundle.crt npx -y @poyoapi/cli@0.1.25 ...` and follow the `poyo-ai-models` skill. Check `poyo account` first.
     `omnihuman-2.0`: `image_urls` = [Ellie portrait URL], `audio_url` = her voice MP3 (public HTTPS, 4–300 s, ≤15 MB), optional `prompt` "Friendly presenter talking to camera, natural small gestures, warm smile". Submit, then `poyo task wait <TASK_ID>`, download the MP4. Her exact words are kept.
     Inputs must be public HTTPS URLs (host files with Runway `init_upload` → `complete_upload`, or use the ElevenLabs file URL).
   - Runway backup: `whoami` for credits, then `generate_talking_video` with `image` = Ellie portrait and `audio` = her voice file. Record the credits it actually charged in the hand-off (the real price isn't confirmed yet).
   - `magi-2` (PoYo, 14 credits/s) writes its own speech: last resort only, and transcribe the result to check every word and price against the script.
   - If neither works, mark the reel **"NEEDS ELLIE VIDEO"**, put the script in the hand-off doc so the owner can make it in HeyGen, and stop. Never hand over a reel without Ellie.
   - If the owner supplies an Ellie video (e.g. HeyGen), use it; crop away any watermark (`crop` in the storyboard) only if the owner's plan permits it.
   - If a download host is blocked by the network, report the host name; don't work around it.
4. Transcribe the talking video's audio for word timings (ElevenLabs `creative_transcribe_audio`).
5. Build with `marketing/bathroom-deals/tools/avatar_reel.py`: Ellie is the base; cut in full-frame **B-roll of the product the reel is about** (installed/lifestyle shots first, then cut-outs) exactly when she names each product/finish/feature; keep her on screen for the hook, the warranty/benefit line and the sign-off. Music under her voice (Runway music), logo card low, NO on-screen text, NO location.
6. Check frames (no watermark, no wrong product) and loudness; file under 2.9 MB.
7. When posting: turn on Meta's **"AI info"** label (Ellie is AI-generated) and YouTube's "Altered or synthetic content" = Yes.

## Reel layout (owner, 19 Dec 2026)
Ellie is on camera **only for the opening hook and the last 4 seconds**. Everything in between is installed/lifestyle images of the product, with her voice carrying on as a voiceover; don't cut back to her mid-reel. Prices: a single "from $X" price, never every finish. One voice track for the whole reel; talking video only for the intro and outro pieces (each at least 4 s for OmniHuman); assemble with `tools/ellie_base.py`, then `tools/avatar_reel.py` with `speech` set to the full voice file.
