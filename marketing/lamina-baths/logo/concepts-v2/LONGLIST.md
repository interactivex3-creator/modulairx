# Lamina Baths — second concept round

The approved mark is a **containment lettermark** (letter in a tile). Library research: containment is
44% of all lettermarks, so a different *concept* means a different mark type, not a restyled badge.

## Longlist

| # | Concept | Mark type | Verdict |
|---|---|---|---|
| 1 | Dual-weight L — hairline stem, deep foot; the letter's own proportions say thin edge / deep soak | letterform | **build (B)** |
| 2 | Plan rim — bath seen from above as a rounded oblong outline; the stroke *is* the slim rim, bottom edge weighted | abstract | **build (A)** |
| 3 | Strata — plates stacked thin to deep; "lamina" means thin layer | abstract | **build (C)** |
| 4 | Waterline L — solid L with a hairline slot cut near the top | letterform | close to 1, weaker |
| 5 | Overflow wordmark — LAMINA with the A's crossbar extended as a waterline | wordmark | needs 6 letters redrawn; park |
| 6 | Negative L — charcoal square, L carved out, foot running off the edge | lettermark | too close to the badge |
| 7 | LB ligature — L and B sharing a hairline spine | monogram | B for Baths is the weak word; drop |
| 8 | Fill gauge — tall rounded rect, bottom two-thirds solid | abstract | reads as a battery; drop |
| 9 | Rim section — thin overhanging plate above a tapered mass | abstract | drawn in round 1; read as an anvil |
| 10 | Vessel — thin rim floating above a rounded-bottom mass | pictorial | drawn in round 1; **read as a cooking pot** — literalism trap |
| 11 | Double rim — concentric rounded rects, inner offset down | abstract | merged into 2 |
| 12 | The 6 mm — a single thin plate in perspective | abstract | too slight to identify a brand |

## Collision check
`--subject layers` returns buffer (three stacked rhombi), openlayers, leveldb, redis — all **isometric**.
A flat orthographic stack is adjacent but distinct. Watch C for this.

## What happened when they were built and looked at

Five of six died on contact. Recorded so they don't get re-proposed.

| Built | Render | Verdict |
|---|---|---|
| Plan rim (rounded oblong outline, weighted base) | `renders/v2/a-plan-rim.png` | Anonymous — reads as a TV or a button |
| Flanged section (thin flanges over a deep U) | `renders/v2/a-flanged-section.png` | Reads as a **graduation cap** |
| Overhang (longer flange, shallower body) | `renders/v2/a-overhang.png` | Reads as a **saucepan** |
| Strata (three plates, thin to deep) | `renders/v2/c-strata.png` | Reads as a **hamburger menu** — the library collision warning was right |
| Waterline L (slot through the stem) | `renders/v2/c-waterline-l.png` | Slot severed the letter |
| Waterline L v2 (bridged slot) | `renders/v2/c-waterline-l-v2.png` | Notch reads as **damage**, not a waterline |
| **Dual-weight L → "Section L"** | `renders/v2/section-l-test.png` | **Survived.** Holds at 32 px, one-colour and reversed |

**The pattern:** every attempt to draw the *product*, however abstracted, landed on other cookware —
pot, pan, cap. That is the literalism trap this brief flagged at the start. The surviving concept
doesn't depict a bath at all; it puts the tagline into the letter's proportions.

## The Section L

A bare L with a hairline stem and a deep foot, the bottom-right corner softened. The letter's own
weights are the tagline: thin edge, deep soak. No container, so it sidesteps the containment cliché
that 44% of library lettermarks sit in.

**Honest trade-offs against the badge:**

| | Badge | Section L |
|---|---|---|
| 16 px favicon | Strong — filled tile anchors it | **Weaker** — thin stem fades; needs its own small-size cut |
| App icon on varied backgrounds | Strong — brings its own tile | **Weaker** — bare mark needs a tile supplied |
| Distinction | The most common lettermark construction there is | Genuinely uncommon |
| Signage, print, spec sheets | Heavy charcoal slab | Lighter, more premium |
| Lockup | Container separates mark from word | Mark sits before LAMINA — a faint **"L LAMINA" stutter**, mitigated by sizing the mark well above cap height |

Files: `section-l.svg`, `section-l-horizontal-{light,dark}.svg`.
Not production-ready: no small-size cut, no stacked lockup, no icon set. Those come if it's chosen.
