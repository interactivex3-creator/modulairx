# Example: Modulair X landing page

A working page built with the `landing-page-guide-v2` skill, kept as a
reference implementation and as the regression case for the guide.

**Stack as actually scaffolded (Dec 2026):** Next 16.5.3, React 19.3.1,
Tailwind v4.3.3, TypeScript. There is no `tailwind.config.ts` — the design
system lives in `app/globals.css` under `@theme`.

ShadCN components in `components/ui/` were vendored by hand (same Radix
primitives, same CVA pattern) because `ui.shadcn.com` was unreachable from the
build environment. They are ordinary project files; edit them freely.

## Run it

```bash
npm install
npm run build && npm start
```

Then open http://localhost:3000/hvac-prefabrication

## What is real and what is not

Real, taken from Modulair X's own published copy:
- product lines (riser modules, horizontal duct modules, fan skids, IQ Liner)
- sectors, delivery area, "powered by Kavanagh Industries"
- the hero photograph (`public/images/riser-module-delivery.jpeg`)
- the hero stats — counts of the above, not invented performance figures

**Must be replaced before this is published:**
- every testimonial (flagged `Placeholder` on the card itself)
- the three photography slots in the capability section
- the footer address, phone, email and ABN (marked "to be confirmed")
- commercial wording in the first FAQ answer

## Verified

`next build` clean and fully static. One `<h1>`; no heading-level jumps; no
dead `href="#"`; all images have alt text; skip link is the first tab stop;
2px focus ring; accordion opens on Enter with `aria-expanded` wired; nothing
hidden under `prefers-reduced-motion`; no horizontal scroll at 320px or 375px;
hero CTA above the fold at 1440x900 and 1366x768; zero WCAG AA contrast
failures (alpha composited, decorative elements excluded); `FAQPage` JSON-LD
parses and matches the rendered questions.
