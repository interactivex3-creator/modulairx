# Ellie: Bathroom Deals' on-camera presenter (owner, 18 Dec 2026)

Every Bathroom Deals reel / YouTube Short features **Ellie** talking to camera, with B-roll of the product the reel is about.

| | |
|---|---|
| Who | Ellie, AI presenter (not a real person). Friendly, knowledgeable, upmarket-casual. |
| Images | `ellie-portrait.png` (720×1280, use this for talking videos) and `ellie-landscape.png` (1280×720). Originals in Google Drive › Bathroom Deals Marketing: "Ellie Portrait shot.png" (`1qQgpVasDTAx_QKUwKonTfL5F0iTAWBUc`) and "Ellie landscape shot.png" (`19oVBkXp5VdEGW66eHh6KrEhfDJl5lwtW`). |
| Voice | **To be chosen by the owner** from the samples in `voice-samples/` (ElevenLabs, model `eleven_v4`): 1. Rachel `U9VgC8Xinl7nnNsyDd3J` · 2. Elle `uWAhmTxbFR3p3HsniNS9` · 3. Liz `O0CDqrWxjeZupgw0otAz`. **Until the owner picks, use 1. Rachel.** Update this table when chosen. |
| Name | Only the presenter is called Ellie. The email agent (bd-email-marketer) is Erin (renamed 19 Dec 2026). |

## How a reel with Ellie is made (bd-video-creator / Jordie owns this)
1. Script 15–25 s, hook in the first 2 seconds, spoken by Ellie. Real prices, warranty wording per BRAND.md, no location, no was/now.
2. Voice: ElevenLabs `creative_generate_speech`, Ellie's voice, `eleven_v4`, 1 take.
3. Talking video: Runway `generate_talking_video` with `image` = Ellie portrait (upload `ellie-portrait.png` with init_upload/complete_upload) and `audio` = the voice file (upload it the same way). About 1 Runway credit per 3 s. Check credits with `whoami` first.
   - If Runway can't make it (no credits, not on plan, failed), mark the reel **"NEEDS ELLIE VIDEO"**, put the script in the hand-off doc so the owner can make it in HeyGen, and stop. Never hand over a reel without Ellie.
   - If the owner supplies an Ellie video (e.g. HeyGen), use it; crop away any watermark (`crop` in the storyboard) only if the owner's plan permits it.
4. Transcribe the talking video's audio for word timings (ElevenLabs `creative_transcribe_audio`).
5. Build with `marketing/bathroom-deals/tools/avatar_reel.py`: Ellie is the base; cut in full-frame **B-roll of the product the reel is about** (installed/lifestyle shots first, then cut-outs) exactly when she names each product/finish/feature; keep her on screen for the hook, the warranty/benefit line and the sign-off. Music under her voice (Runway music), logo card low, NO on-screen text, NO location.
6. Check frames (no watermark, no wrong product) and loudness; file under 2.9 MB.
7. When posting: turn on Meta's **"AI info"** label (Ellie is AI-generated) and YouTube's "Altered or synthetic content" = Yes.
