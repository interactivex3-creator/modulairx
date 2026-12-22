# Lamina Baths badge — improvement report

The monogram badge chosen on 21 Dec was kept. The concept did not change: a rounded-square badge
holding a bold L whose foot runs out past the upright. What changed is the craft.

## What was wrong

Measured from `original/lamina-badge-icon-dark.svg` (512 px canvas).

| Problem | Measurement | Consequence |
|---|---|---|
| Foot too thin | 10.75/512 = 2.10% → **0.34 px at 16 px** | Disappears in the favicon; the mark reads as a capital **I** |
| Junction is a step | Foot hangs **2.05 px** below the upright and overlaps it by 8.70 px | Ragged baseline; two shapes that nearly meet instead of one letter |
| Weight contrast too extreme | Stem:foot = **6.8 : 1** | The foot detaches and reads as a stray underline, not part of the L |
| Idea depends on colour | Foot sandstone `#C9B8A3`, stem stone `#F4F1EC` | In one colour the L collapses to a solid block — see below |
| Not a real knockout | Badge `<rect>` with a lighter `<rect>` on top | One-colour test renders a **solid black square**: no letter at all |
| Low contrast on light | Sandstone on stone `#F4F1EC` | The foot is near-invisible on the light badge |
| File bloat | 8,124 bytes for ~400 bytes of drawing | C2PA metadata shipped inside production assets |

The scale ladder in `renders/orig-preview.png` shows the failure directly: at 16, 20 and 24 px the mark
is a bar in a tile. The foot only resolves around 96 px.

## What changed

1. **The L is one path with a true knockout** (`fill-rule="evenodd"`), so the letter is a hole. It
   survives single-ink print, embroidery, etching and the one-colour test.
2. **Stem and foot share exact coordinates** — stem bottom = foot top = y 350, both start at x 138.
   No overlap, no step, no notch.
3. **Weight ratio 1.8 : 1** (72 / 40) instead of 6.8 : 1. The foot still reads as the thinner element —
   the thin edge is still the idea — but it is now part of the letter.
4. **Foot still overshoots** to x 374 against a stem ending at x 210, so "runs out past the upright"
   survives.
5. **Optical centring**: top margin 110, bottom 122, so the mark sits slightly above geometric centre.
   Left and right margins are equal at 138.
6. **A small-size cut** (`icon-knockout-small.svg`, foot 56 instead of 40 → 1.75 px at 16 px) for
   favicon and anything at or below 32 px.
7. **Metadata stripped.** 318 bytes instead of 8,124 — a 96% reduction.

## Decision: sandstone dropped from the mark (22 Dec)

The two-colour split is gone from the logo. It caused three of the five faults above directly: the
letter broke in one colour, the contrast failed on the light badge, and the colour change is what made
the foot read as a separate underline instead of part of the L.

`icon-knockout.svg` is the master and is single-colour. There is no duotone variant.

Sandstone keeps the role the brand sheet already gives it — packaging, highlights, second colour —
just not inside the mark.

## Open item: the BATHS label contrast

Not part of this fix, and inherited from the original artwork, but worth recording.

| Lockup | BATHS colour | On | Contrast |
|---|---|---|---|
| `horizontal-light` | Eucalypt `#8A9A86` | Stone `#F4F1EC` | **2.65 : 1** |
| `horizontal-dark` | Sandstone `#C9B8A3` | Charcoal `#2B2B2A` | 7.34 : 1 |

WCAG exempts logotypes from contrast minimums, so this is not a compliance failure. It is a legibility
risk: at spec-sheet sizes and in print, BATHS on the light lockup will wash out. Charcoal would give
12.58 : 1. Left as drawn pending a decision, since it changes a brand colour choice.

## Files

- `improved/icon-knockout.svg` — **master**. Primary badge, one path, one colour.
- `improved/icon-knockout-small.svg` — small-size cut, ≤32 px.
- `improved/horizontal-{light,dark,mono}.svg` — lockups. The LAMINA and BATHS outlines are the
  originals, reused unchanged; only the badge was replaced.
- `export/` — black, white, mono, square, favicon and app-icon SVGs, PNG icon set, `favicon.ico`,
  `site.webmanifest`, `head-snippet.html`.
- `renders/compare2.png` — original vs improved vs small cut across the size ladder, one-colour and
  reversed.
- `renders/before-after.png` — the summary sheet.

## Not done

- **The wordmark was not touched.** LAMINA/BATHS are the original Inter outlines. The audit flags two
  diagonals 2° off 60° in the wordmark; that is Inter's own drawing and correcting it would distort the
  typeface. Left alone deliberately.
- **No trademark clearance.** The brand sheet's IP Australia check was an exact-word search, not a
  clearance. A changed mark does not change that.
- The alternative directions in `concepts/` (dual-weight L, rim section) were drawn before the real
  artwork arrived. They are not part of this improvement and are kept only as reference.
