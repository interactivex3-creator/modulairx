# The 11 Essential Elements — In Depth

Companion reference to `SKILL.md`. Load this when implementing a specific
element and you need the reasoning, the copy patterns, and the failure modes —
not just the checklist.

Each element is covered as:

- **Why it converts** — the mechanism, not the folklore
- **Functional spec** — what must exist for the element to count as present
- **Copy patterns** — fill-in-the-blank structures that work
- **Design excellence** — how to make it distinctive
- **Failure modes** — what kills this element in practice
- **Done when** — the acceptance test

---

## 1. URL with Keywords

### Why it converts
The URL is read twice: once by the crawler, once by a human deciding whether to
click a search result or trust a pasted link. It is the only element that works
before the page loads.

### Functional spec
- Lowercase, hyphen-separated, no underscores, no trailing slash inconsistency
- Primary keyword present, ideally in the first path segment
- Short enough to survive truncation in a SERP (~60 characters total)
- Stable — never ship a URL you plan to rename; redirects leak authority

```
Good:  /hvac-prefabrication
Good:  /prefab-vs-traditional
Bad:   /page-2
Bad:   /solutions/offerings/products/hvac_prefab_v2_final
```

### Copy patterns
- `/{primary-keyword}` — for a category or pillar page
- `/{keyword}-vs-{alternative}` — for comparison pages
- `/{keyword}-for-{audience}` — for segment landing pages
- `/{city}-{keyword}` — for local intent

### Design excellence
N/A — but do set `metadataBase` and a canonical URL so the URL you chose is the
one that gets indexed.

### Failure modes
- Campaign parameters baked into the canonical URL
- A hero headline that targets a keyword the URL does not contain
- Separate `/page` and `/page/` both resolving with 200

### Done when
The URL contains the primary keyword, is under ~60 characters, and a canonical
tag points to exactly one version of it.

---

## 2. Company Logo (Header)

### Why it converts
Trust is established in the first fixation. A visitor who cannot name whose page
they are on will not enter an email address. The logo also anchors the
"am I still on the same site?" question through scroll and navigation.

### Functional spec
- Top-left placement (the Z-pattern origin for left-to-right readers)
- Links to `/` from every page except the homepage itself
- Accessible name: `alt` text that is the company name, not "logo"
- Visible against the header background in every scroll state
- Minimum 24px height on mobile, 32px+ on desktop

### Copy patterns
Not copy, but the wordmark lockup matters: if the company name is unfamiliar,
pair it with a three-to-five-word descriptor in the header or immediately below
the hero headline.

### Design excellence
- **Scroll states**: transparent header over the hero → solid with
  `backdrop-blur` and a hairline border once scrolled past ~80px
- **Logo mark variation**: full wordmark at rest, mark-only when the header
  compresses on mobile
- **Entrance**: a short fade or mark-draw on load, finishing before the hero
  headline begins — the logo should never be the slowest thing on screen
- **Navigation typography**: set nav links in the display font at a small size
  with deliberate tracking; this is a cheap, high-impact signal of craft
- **Sticky behaviour**: sticky is the default expectation; hide-on-scroll-down /
  show-on-scroll-up is acceptable if the CTA rides along with it

### Failure modes
- A raster logo at 1x that goes soft on retina — ship SVG
- A transparent header over a light hero image, making the logo invisible
- A header that re-renders on every scroll event (use `IntersectionObserver` or
  a throttled listener, not raw `onScroll` state)
- Layout shift as the header switches from transparent to solid — reserve height

### Done when
The logo is visible and legible at every scroll position and viewport, links
home, has the company name as its accessible name, and causes no CLS.

---

## 3. SEO-Optimized Title and Subtitle (Hero)

### Why it converts
This is the only element guaranteed to be read. The headline answers
"what is this?" and the subtitle answers "why should I care?" — in that order.
Visitors who cannot answer both within a few seconds leave.

### Functional spec
- Exactly one `<h1>` on the page, and it is the hero headline
- Primary keyword appears naturally in the `<h1>`
- Subtitle is a `<p>`, not an `<h2>` — do not burn heading hierarchy on it
- Headline reads clearly at 320px wide without awkward orphans
- Page `<title>` and `<h1>` are related but need not be identical

### Copy patterns

Headline, strongest first:

1. **Outcome** — `{Desirable outcome} without {expected cost}`
   *"Cut HVAC install time in half without a bigger crew"*
2. **Capability** — `The {category} that {differentiator}`
   *"The prefab system built for retrofit sites"*
3. **Audience + outcome** — `{Outcome} for {specific audience}`
   *"Faster mechanical rough-in for commercial contractors"*
4. **Contrarian** — `{Common practice} is {costing you X}`

Subtitle, 15–30 words, doing one of:

- Naming the mechanism: *"We fabricate skids offsite and deliver them
  pre-tested, so your crew hangs and connects instead of building."*
- Naming the audience and scope: *"Used by mechanical contractors on
  hospital, data centre, and multi-residential projects across Queensland."*
- Pre-empting the first objection: *"No change to your drawings. No new
  trades. Delivered to site on your schedule."*

Rules: no adjectives doing the work of nouns, no "revolutionary", no
"seamlessly", no "solutions" where a concrete noun exists.

### Design excellence
- **Scale**: 4rem–6rem+ on desktop. `clamp()` for fluid sizing, e.g.
  `clamp(2.75rem, 7vw, 6rem)`
- **Line height**: 0.95–1.1 at display sizes. Default 1.5 looks like a document
- **Tracking**: display faces usually need `-0.02em` to `-0.04em`
- **Treatment**: pick ONE — gradient text, outlined text, a mixed-weight or
  mixed-font line, or a single accent-coloured word. Two treatments is noise
- **Staggered reveal**: animate per word or per line, 60–100ms apart. Animate
  `opacity` and `transform` only
- **Rhythm**: hard line breaks at meaning boundaries on desktop
  (`<br className="hidden md:block" />`), none on mobile
- **Subtitle**: ~50% of headline size, lighter weight or a contrasting font,
  `max-w-[55ch]` so it never runs the full hero width

### Failure modes
- Two `<h1>`s because the logo is also marked up as one
- A headline that only makes sense if you already know the product
- Per-letter animation — it reads as a gimmick and wrecks text selection
- Animating the `<h1>` from `opacity: 0` with no `prefers-reduced-motion`
  fallback, so reduced-motion users may see nothing
- A headline so large it pushes the CTA below the fold on a laptop

### Done when
A stranger reads the headline and subtitle aloud and can say what the product is
and who it is for. The CTA is still visible on a 1366×768 viewport.

---

## 4. Primary CTA (Hero)

### Why it converts
Every other element exists to deliver a visitor to this button. Conversion is
lost far more often to a CTA that is unclear or hard to find than to one that is
insufficiently persuasive.

### Functional spec
- Above the fold on desktop and mobile
- Highest contrast element on the page against its surroundings
- Minimum 44×44px touch target; in practice 48–56px tall
- A real `<a>` or `<button>` — keyboard focusable, with a visible focus ring
- One primary CTA. A secondary CTA is allowed, at clearly lower visual weight
- Both CTAs resolve to something real — no `href="#"`

### Copy patterns
Verb + outcome, first person where it reads naturally:

- `Get {outcome}` — *"Get a fabrication quote"*
- `Start {low-commitment action}` — *"Start a free trial"*
- `See {proof}` — *"See a skid walkthrough"*
- `Book {specific thing}` — *"Book a site assessment"*

Avoid: "Submit", "Learn more" as the primary, "Click here", "Get started" when
you can name the thing being started.

Add a **friction reducer** directly beneath, 12–14px, muted:
*"No card required · 2 minutes · Reply within one business day"*

### Design excellence
- **Shape**: commit to a radius language — full pill, 4px, or square — and apply
  it to every interactive element on the page
- **Size**: `px-10 py-6 text-lg` or larger. Hero CTAs are routinely too small
- **Micro-interactions**: on hover, combine two of — scale to 1.03, shadow
  expansion in the accent colour, a background shift, an arrow translating
  4–6px right. Transition 150–250ms on `cubic-bezier(0.4, 0, 0.2, 1)`
- **Entrance**: last in the stagger, ~400–500ms after the headline begins
- **Dual CTA hierarchy**: primary is filled; secondary is ghost or underlined
  text, never a second filled button in a different colour
- **Visual cue**: a trailing arrow or a play icon is enough; a pulsing glow is
  usually not

### Failure modes
- Accent colour that fails 4.5:1 against its own label text
- `hover:scale-105` with no `transition`, producing a jump
- A CTA that only appears after a scroll-triggered animation — if JS fails or
  the observer never fires, the conversion path is gone
- Two equally weighted buttons, so neither is primary
- Removing the focus outline for aesthetics

### Done when
Squint at the hero: the CTA is the first thing that resolves. Tab to it with the
keyboard: the focus state is obvious. Its contrast ratio passes AA.

---

## 5. Social Proof (Hero)

### Why it converts
It transfers the risk assessment from the visitor to the crowd. In the hero it
works pre-emptively, answering "has anyone else trusted these people?" before
the visitor has formed an objection.

### Functional spec
- Present within the hero or immediately below it, above the fold where possible
- Specific and verifiable — a real number, a real name, a real logo
- Three strong proof types, in descending order of power:
  1. Named customers (logos, with permission)
  2. Quantified outcomes (*"38% faster rough-in across 14 projects"*)
  3. Volume or rating (*"2,400 skids delivered"*, *"4.9/5 from 310 reviews"*)

### Copy patterns
- `{Number} {unit} {verb}` — *"1,200 skids delivered"*
- `{Rating} from {count} {source}` — *"4.9 from 310 verified reviews"*
- `Trusted by {segment}` — *"Trusted by mechanical contractors in 6 states"*
- `As featured in {publications}`

### Design excellence
- **Numbers huge**: statistics set in the display font at 2.5–4rem, with the
  label small and muted beneath
- **Count-up on load**: animate from 0 over 1–1.5s with `requestAnimationFrame`
  or a spring; respect reduced motion by rendering the final value immediately
- **Avatars**: 3–5 overlapping circles (`-ml-3`, `ring-2 ring-background`), real
  faces only, with the count beside them
- **Stars**: restyle in the brand accent, not default yellow; use a filled SVG,
  not an emoji
- **Logo rows**: equalise optical weight — logos have wildly different bounding
  boxes. Set a consistent height, grayscale at ~60% opacity, full colour on
  hover, generous gaps
- **Cards**: gradient borders or frosted glass over the hero background, never a
  plain bordered box

### Failure modes
- Fabricated numbers — this is the one element where invention is a legal and
  ethical problem, not just a design one. If you do not have the numbers, use
  the proof you do have
- Placeholder logos from a template
- Count-up animation that triggers on every scroll back into view
- Six logos stretched to fill a 1440px row, each tiny and unreadable
- "Trusted by thousands" with no specific anywhere on the page

### Done when
Every number and name on the page is real and sourced. Statistics are legible at
a glance. Nothing animates for reduced-motion users.

---

## 6. Images or Videos (Media Section)

### Why it converts
It collapses explanation into recognition. A visitor who sees the product
understands it faster than one who reads about it, and understanding precedes
trust.

### Functional spec
- Shows the actual product, work, or outcome — never a stock metaphor
- `next/image` with explicit `width`/`height` or `fill` + a sized parent
- `priority` on the hero image only; everything else lazy
- Descriptive `alt` text that says what is shown, not "product screenshot"
- Modern formats (AVIF/WebP) with correct `sizes` so mobile does not download a
  2400px asset
- Video: `muted` + `playsInline` if autoplaying, a real pause control, and
  captions for any speech

### Copy patterns
Caption the media. An uncaptioned screenshot makes the visitor work:
- `{What you are seeing} — {why it matters}`
- *"A completed fan skid, pressure-tested and tagged before it leaves the shop."*

### Design excellence
- **Depth**: device mockups (laptop/phone frames), long soft shadows, a subtle
  reflection, or a 3–6° `rotate`/`perspective` tilt
- **Layering**: a secondary screenshot overlapping the primary at an offset,
  with its own shadow, reads as considered rather than dropped-in
- **Reveal**: fade-up with a slight scale (0.98 → 1) as it enters the viewport,
  via `IntersectionObserver`
- **Parallax**: translate the media 20–40px against scroll — enough to feel
  alive, not enough to induce motion sickness
- **Ambient glow**: a blurred radial gradient in the accent colour behind the
  media, at low opacity
- **Grids**: bento-box or asymmetric. A 3-up equal grid of screenshots is the
  default everyone else ships
- **Video**: custom play button matching the CTA's shape language; poster frame
  chosen deliberately, not frame zero

### Failure modes
- Stock photography of people at laptops — this is the single clearest "generic
  template" signal
- Screenshots containing Lorem Ipsum, placeholder names, or `$0.00`
- A 4MB PNG hero image
- Layout shift because the image has no intrinsic dimensions
- Autoplaying video with sound
- A tilt or parallax so strong the content becomes hard to read

### Done when
Every image is real, sized, lazy where appropriate, and captioned or
self-explanatory. Lighthouse reports no CLS from media and LCP under 2.5s.

---

## 7. Core Benefits / Features

### Why it converts
It converts a vague positive impression into specific reasons. This is where a
visitor who is already interested finds the one detail that matters to them.

### Functional spec
- 3–6 items. Fewer reads thin; more dilutes
- **Benefits, not features** — or features with the benefit attached
- Each has: an icon or visual, a title, and 1–2 sentences
- Titles are parallel in grammar and similar in length
- Semantic markup: a `<section>` with an `<h2>`, items as `<h3>` + `<p>`

### Copy patterns

Feature → benefit translation:

| Feature | Benefit |
|---|---|
| "Offsite fabrication" | "Your crew hangs finished assemblies instead of building them in a ceiling" |
| "Pressure-tested before delivery" | "Failures surface in the shop, not on your critical path" |
| "BIM-coordinated" | "Fits the model you already approved — no field rework" |

Title patterns:
- `{Verb} {object}` — *"Cut rough-in time"*
- `{Outcome}, {qualifier}` — *"Tested before it ships"*
- The noun phrase of the outcome — *"Predictable install windows"*

Body: one sentence on the mechanism, one on the consequence. Stop there.

### Design excellence
- **Icons**: the fastest way to look generic is a row of 24px outline icons at
  default weight. Instead — duotone or gradient fills, a solid shape behind the
  icon in a rotating accent, custom illustrations, numerals set in the display
  font, or no icons at all with the title carrying the weight
- **Layout**: break the symmetric 3-column grid. Options — a 2-column
  asymmetric split with a sticky heading beside a scrolling list; bento boxes of
  mixed spans; alternating left/right rows with media; a stepped/offset grid
- **Cards**: pick one treatment — gradient border (a padded gradient wrapper
  around an opaque inner), frosted glass over a patterned background, or a flat
  surface with a hairline border that brightens on hover
- **Stagger**: each card reveals 80–120ms after the previous as the section
  enters the viewport
- **Hover**: `-translate-y-1` with shadow growth, or a border-colour shift.
  Transition both
- **Background**: shift the section background from the one above — a different
  tint, a dot grid at 3% opacity, or a large soft gradient blob

### Failure modes
- Six items where three are strong and three are filler
- Titles that are features the visitor must translate themselves
- Default `lucide-react` icons at default size and stroke, evenly spaced
- Equal-height cards with wildly unequal content, leaving awkward voids
- Animating on scroll with no fallback, so the section is blank without JS

### Done when
Each item names a benefit a specific person would care about, the layout is not
a plain equal 3-column grid, and the section reads correctly with JS disabled.

---

## 8. Customer Testimonials

### Why it converts
Hero social proof says "others trusted them." Testimonials say "others like me
got what they wanted." Specificity is the whole game: a quote naming a number, a
timeframe, or a prior objection outperforms three generic raves.

### Functional spec
- 4–6 testimonials
- Each has: quote, full name, role, company. A photo where available
- Real and attributed. Anonymised ("Project Manager, national contractor") is
  acceptable if the reason is given; invented is not
- Marked up as `<figure>` + `<blockquote>` + `<figcaption>`
- If a carousel: keyboard accessible, pausable, and all content in the DOM

### Copy patterns
The strongest testimonials follow an arc. When editing (lightly, with
permission) or when prompting a customer for one, aim for:

1. **The prior state** — *"We were losing two days a floor to rework."*
2. **The hesitation** — *"I assumed prefab meant losing control of the schedule."*
3. **The outcome, quantified** — *"We hung the whole riser in a morning."*

Lead with the most specific sentence. Cut throat-clearing. Keep 25–60 words.

### Design excellence
- **Photos**: circular with a gradient ring, or squared with the page's radius
  language. Consistent crop and warmth across all of them
- **Quote marks**: oversized, set in the display font, at low opacity behind the
  text — or omitted entirely. Never the default `"` glyph at body size
- **Layout**: masonry or staggered columns, so cards do not line up in a rigid
  grid; or one oversized feature testimonial beside three smaller ones
- **Cards**: subtle gradient or frosted surface, elevated shadow, hover lift
- **Stars**: brand accent, consistent with Element 5
- **Typography**: the quote at 1.125–1.25rem with comfortable line height; the
  attribution small, with the name in medium weight and the role muted
- **Logos**: the customer's company logo in the card footer, small and
  grayscale, adds a second trust layer at no cost

### Failure modes
- Invented testimonials with stock-photo faces — the fastest way to destroy
  trust if noticed, and it usually is
- Five quotes that all say "great service, highly recommend"
- A carousel that auto-advances every 3 seconds with no pause
- Attribution reduced to "Sarah M." with no role or company
- Mismatched photo crops, so faces sit at different scales

### Done when
Every quote is real and attributed, at least two contain a specific number or
timeframe, the layout is not a flat equal grid, and any carousel is keyboard
operable and pausable.

---

## 9. FAQ Section

### Why it converts
It is objection handling at the moment of decision. Every unanswered doubt is a
silent exit; the FAQ is where you name those doubts yourself. It also captures
long-tail search traffic and feeds rich results.

### Functional spec
- 5–10 questions
- Written in the visitor's words, including the uncomfortable ones (price,
  lock-in, minimum commitment, what happens if it goes wrong)
- Accessible accordion: real buttons, `aria-expanded`, keyboard operable.
  ShadCN's `Accordion` provides this — do not hand-roll it
- **Let collapsed answers unmount.** Radix removes them from the DOM, which is
  the accessible behaviour: the a11y tree then agrees with
  `aria-expanded="false"`. Do **not** reach for `forceMount` to make answers
  crawlable — verified in a real build, that leaves every answer exposed as a
  `role="region"` with no `hidden` attribute while the trigger still reports
  collapsed, so a screen-reader user meets all of them at once
- Crawlability comes from `FAQPage` JSON-LD instead, generated from the same
  source array as the rendered questions so the two cannot drift apart

### Copy patterns

Source questions from reality, not imagination: sales call recordings, support
tickets, review objections, and "People also ask".

Cover these slots:

1. **Price / what it costs** — never duck this; a range beats silence
2. **Fit** — *"Does this work for {edge case the visitor is in}?"*
3. **Effort to adopt** — *"What do we have to change?"*
4. **Timeline** — *"How long before we see it?"*
5. **Risk reversal** — *"What if it doesn't work for us?"*
6. **Comparison** — *"How is this different from {obvious alternative}?"*
7. **Logistics** — delivery, support, compliance, certification

Answer format: direct answer in the first sentence, caveat second, link third.
Never open with "Great question!" and never bury the answer in paragraph three.

### Design excellence
- **Animation**: smooth height transition with easing, 200–300ms. Radix/ShadCN
  exposes `--radix-accordion-content-height` for this
- **Icons**: a chevron that rotates 180°, or a plus that rotates 45° into a
  minus. Transition the `transform`, not the glyph
- **Hover**: a background tint or a colour shift on the question row, so the
  whole row reads as clickable
- **Typography**: questions in the display font at medium weight, noticeably
  larger than the answer body
- **Layout**: on desktop, a two-column split with a sticky section heading and
  a short "still have questions?" CTA on the left, accordion on the right
- **Spacing**: generous padding inside items (20–28px vertical); cramped
  accordions feel like documentation
- **Background**: a deliberate shift from the testimonials section above

### Failure modes
- Questions written to showcase features rather than resolve doubt
- A custom accordion with `div` triggers and no `aria-expanded`
- Relying on the accordion alone for SEO, with no structured data
- Animating `height: auto` directly, causing a janky snap
- Twelve questions, none of which mentions price

### Done when
At least one question addresses price and one addresses risk, the accordion is
fully keyboard operable, collapsed answers are absent from the a11y tree, the
`FAQPage` JSON-LD parses and matches the visible questions, and the expand
animation is smooth.

---

## 10. Final CTA

### Why it converts
It catches the visitor who needed the whole page to decide. By this point every
objection the page can handle has been handled, so intent is at its highest and
friction should be at its lowest.

### Functional spec
- Full-width section near the page end, before the footer
- Restates the core value proposition in one line — do not assume the visitor
  remembers the hero
- The CTA is the same destination as the hero CTA, and at least as prominent
- If it is a form: the minimum viable field count. Email alone converts best;
  every added field costs
- Form has real labels (visible or `sr-only`), inline validation, a clear error
  state, and an accessible success state

### Copy patterns

Heading — a decision prompt, not a summary:
- `Ready to {outcome}?`
- `{Outcome} starts with {small first step}`
- `Stop {pain}. Start {outcome}.`

Supporting line — one sentence restating the mechanism or removing the last
objection.

Micro-benefits under the button — three short items with checkmarks:
*"Quote in 2 business days · No minimum order · Delivered to site"*

Urgency — only if true. A real deadline, a real capacity limit, a real price
change. A fake countdown timer is worse than no urgency, because a returning
visitor sees it reset.

### Design excellence
- **Make it a hero moment**: this section should be the second-most visually
  arresting thing on the page. Full-bleed gradient, deep brand colour, a
  pattern, or a photographic background with an overlay
- **Bigger button**: larger than the hero CTA — this is the last ask
- **Inline form**: email input and button as a single joined unit with a shared
  border radius, the input flexible and the button fixed
- **Background motion**: a slow parallax, a drifting gradient mesh, or floating
  shapes at low opacity
- **Contrast flip**: if the page is light, go dark here (or the reverse). The
  shift itself signals "this is the moment"
- **Surrounding breathing room**: heavy vertical padding (`py-24` to `py-40`)

### Failure modes
- A second CTA that is quieter than the first
- A 7-field form asking for company size and job title before any value has
  been exchanged
- A countdown timer that resets on reload
- Placeholder text used instead of labels
- Submitting with no success state, so the visitor cannot tell it worked
- An identical repeat of the hero block, which reads as a copy-paste

### Done when
The section is visually distinct from everything above it, the CTA is the
largest on the page, any form has the fewest possible fields with real labels,
and success and error states are both implemented and announced.

---

## 11. Contact Information / Legal Pages (Footer)

### Why it converts
The footer is where a serious buyer checks whether you are a real company. A
physical address, an ABN or company number, a phone number, and real legal pages
convert skeptics. Their absence reads as risk.

### Functional spec
- `<footer>` element with a nav landmark for link groups
- Real contact details: email, phone, and a physical or postal address
- Legal links: Privacy Policy, Terms, and anything your jurisdiction requires
- Copyright line with the current year, rendered server-side or from a static
  value — not from client-side `new Date()` alone if you care about consistency
- Every link resolves. A 404 in the footer is a trust failure
- Newsletter input, if present, has a real label and a stated purpose

### Copy patterns
- Group headings are nouns: `Product`, `Company`, `Resources`, `Legal`
- Newsletter: say what arrives and how often — *"Monthly. Project notes and new
  capabilities. No sales mail."*
- Include a one-line company descriptor under the logo; the footer is often the
  first thing a returning visitor scans

### Design excellence
- **Layout**: 4–5 columns on desktop collapsing to 2 then 1; the brand column
  wider than the link columns
- **Background**: distinctly darker or a different tint from the body
- **Divider**: a gradient hairline or a low-opacity rule, not a hard 1px grey
- **Social icons**: a hover treatment consistent with the rest of the page —
  colour shift plus a 2–4px lift, or a background circle appearing
- **Newsletter**: styled as a single inline unit matching the final CTA
- **Typography**: 14–16px, with link hover states that are actually visible;
  muted foreground, brightening to full on hover
- **Bottom bar**: copyright left, legal links right, separated by generous space

### Failure modes
- Legal links pointing to `#`
- No physical address or company identifier anywhere on the site
- Link hover states indistinguishable from rest states
- Social icons for accounts that do not exist or have not posted in years
- 14 columns of SEO links, which reads as a content farm
- Footer text at 11px in low-contrast grey, failing AA

### Done when
Every footer link resolves to a real page, contact details and a company
identifier are present, text passes 4.5:1 contrast, and the layout collapses
cleanly to one column on mobile.

---

## Cross-Element Checks

Run these after all 11 are in place:

- **One H1** — `document.querySelectorAll('h1').length === 1`
- **Heading order** — no jump from `h2` to `h4`
- **CTA consistency** — hero and final CTA point to the same destination with
  compatible copy
- **No placeholders** — grep for `Lorem`, `TODO`, `example.com`, `#"`,
  `placeholder`
- **Claims are real** — every number, logo, rating, and testimonial is sourced
- **Keyboard pass** — Tab through the whole page: every interactive element is
  reachable, focus is always visible, no traps
- **Reduced motion** — with `prefers-reduced-motion: reduce`, all content is
  visible and no entrance animation hides anything
- **JS-off pass** — scroll-revealed sections are still readable
- **Contrast pass** — all text, especially muted footer and caption text,
  passes 4.5:1 (3:1 for text at 24px+/19px bold+). If you script this, convert
  colours through a canvas: Tailwind v4 emits `oklab(... / alpha)`, which a
  naive `match(/[\d.]+/g)` parse reads as near-black and reports as a false
  failure. Composite every alpha layer onto its real backdrop, and skip
  `aria-hidden` decoration
- **Mobile pass** — 320px, 375px, and 768px: no horizontal scroll, CTA above the
  fold. Touch targets: WCAG 2.5.8 (AA) asks for 24×24px, not 44×44px, and
  exempts links inline in a sentence; 44px is the AAA / platform-guideline
  target worth hitting for real buttons and CTAs
- **Core Web Vitals** — LCP < 2.5s, CLS < 0.1, INP < 200ms
