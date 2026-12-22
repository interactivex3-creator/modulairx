# Lamina Baths — Logo Guidelines

## 1. The logo

**Idea.** An L whose hairline stem and deep foot *are* the tagline: thin edge, deep soak. The softened
bottom-right corner reads as a basin without drawing a bath. Nothing is depicted; the meaning sits in
the letter's proportions.

**Versions.** Horizontal (primary) · stacked · mark-only · wordmark-only.

**Three cuts of the mark — use the right one:**

| Cut | File | Use |
|---|---|---|
| Primary | `masters/mark.svg` | Above 32 px. Stem 26, foot 68 (2.6 : 1) |
| Small-size | `masters/mark-small.svg` | **32 px and below.** Stem thickened to 38 so it survives the favicon |
| Reversed | `masters/mark-reversed.svg` | Light mark on dark. Thinned ~4% to cancel irradiation |

Using the primary cut at favicon size is the one mistake that undoes the design.

## 2. Clear space

Keep clear space of **1 × stem width** (the width of the L's upright) on all sides. It scales with the
logo, so never convert it to a fixed millimetre value.

## 3. Minimum size

| Version | Screen | Print |
|---|---|---|
| Horizontal lockup | **220 px wide** | **32 mm wide** |
| Stacked lockup | **160 px wide** | **24 mm wide** |
| Mark alone | 16 px (use the small-size cut) | 5 mm |

These are set by the word **BATHS**, not by the mark. BATHS is the smallest element
in both lockups, and it decides the floor: at 220 px the horizontal lockup renders it at
7 px cap height, which is the lower limit for legibility. The mark itself survives far
smaller — which is exactly why there is a mark-only version.

**Below these sizes, drop the lockup and use the mark alone.** Shrinking a lockup until
BATHS turns to mush is worse than not showing the words at all.

## 4. Colour

| Name | HEX | RGB | CMYK |
|---|---|---|---|
| Charcoal | #2B2B2A | 43, 43, 42 | 0, 0, 2, 83 |
| Stone | #F4F1EC | 244, 241, 236 | 0, 1, 3, 4 |
| Sandstone | #C9B8A3 | 201, 184, 163 | 0, 8, 19, 21 |
| Eucalypt | #8A9A86 | 138, 154, 134 | 10, 0, 13, 40 |

CMYK is converted arithmetically — **have your printer confirm it against a proof**, and pick a Pantone
from a physical swatch book, not from a screen.

**The logo is one colour, always.** Charcoal on light, stone on dark. Sandstone and eucalypt are brand
colours for packaging, highlights and accents — they never appear inside the mark. The earlier badge
put sandstone in the logo's foot and it broke in one colour; that is why this rule exists.

**Approved pairs:** charcoal on stone · charcoal on white · stone on charcoal · black on white ·
white on black. On a photograph, place the stone version on a calm dark area, or set the mark on a
charcoal tile.

## 5. Typography

- **Logo and headings:** Inter SemiBold, capitals, extra tracking
- **Small labels (BATHS):** Inter Medium, capitals, wide tracking
- **Body:** Inter Regular
- **Web fallback:** `Inter, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif`
- **Licence:** Inter is SIL Open Font License 1.1 — free for logo use, print, web and embedding.

The wordmark in the master files is **outlined**, not live text. Never retype it: typing LAMINA in
Inter will not match the tracking.

## 6. Don'ts

Don't stretch or squash · don't recolour outside charcoal/stone · don't rotate · don't add shadows,
outlines, gradients or effects · don't rearrange or resize the parts of a lockup · don't put the mark
on a busy background without a tile · don't retype the wordmark · don't use the primary cut below
32 px · don't put sandstone or eucalypt inside the mark.

## 7. Files

- `masters/` — the 11 master SVGs
- `export/` — one-colour variants, favicon.ico, PNG icon set, `site.webmanifest`, `head-snippet.html`
- `board.html` + `../renders/v2/board/` — the presentation board

## 8. Still outstanding — your call, not design work

1. **Trademark.** The brand sheet's IP Australia check was an exact-word search, not a clearance.
   A professional search is still needed before you file.
2. **Print masters.** SVG only. If a printer asks for PDF, AI or EPS, those need a vector tool.
3. **Pantone.** Not specified; see the note under Colour.
4. **The business card in the presentation board** shows a placeholder name and email. It is mockup
   furniture, not real contact detail.
