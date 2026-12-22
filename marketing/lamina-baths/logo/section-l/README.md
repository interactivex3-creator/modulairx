# Lamina Baths — Section L identity kit

The mark is an L whose hairline stem and deep foot are the tagline: **thin edge, deep soak.**
Nothing is depicted. The meaning sits in the letter's proportions.

## Start here

| I need… | Use |
|---|---|
| The logo, normal use | `masters/horizontal-light.svg` |
| The logo on a dark background | `masters/horizontal-dark.svg` |
| A square or narrow space | `masters/stacked-light.svg` |
| The symbol alone | `masters/mark.svg` |
| Anything 32 px or smaller | `masters/mark-small.svg` |
| Website icons | everything in `export/`, plus `export/head-snippet.html` |
| Rules for using it | `GUIDELINES.md` |

## Folders

- **`masters/`** — 11 master SVGs: three cuts of the mark, horizontal and stacked lockups in
  light / dark / mono, wordmark-only in light and dark.
- **`export/`** — one-colour variants, `favicon.ico`, the PNG icon set, `site.webmanifest`,
  `head-snippet.html`, and 1600 px PNGs of the horizontal lockup.
- **`board.html`** — the presentation board. `presentation-spec.json` is what generated it.
- **`GUIDELINES.md`** — clear space, minimum sizes, colour, type, don'ts, and what is still outstanding.

## The three cuts

One drawing cannot serve a building sign and a browser tab. There are three:

| Cut | Stem | Use |
|---|---|---|
| `mark.svg` | 26 | Above 32 px |
| `mark-small.svg` | 38 | **32 px and below** — thickened to survive the favicon |
| `mark-reversed.svg` | 24 | Light on dark — thinned to cancel irradiation |

Using the primary cut at favicon size is the one mistake that undoes the design.

## What this replaces

The earlier badge (a white L in a charcoal tile) is in `../improved/`. It was repaired
rather than replaced — its foot was 0.34 px at favicon size, so it read as a capital I,
and the letter was a lighter rectangle sitting on the tile rather than a hole, so it
collapsed to a solid black square in one colour. Both are fixed there.

The Section L is a different idea, not a fix: no container, so it avoids the construction
that 44% of library lettermarks share. `../concepts-v2/LONGLIST.md` records the five
concepts that failed on the way to it, and why, so they are not proposed again.
