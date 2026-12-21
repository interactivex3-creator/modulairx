# Component Examples

Production-ready implementations for all 11 elements using Next.js 14+ App
Router, TypeScript, Tailwind CSS, and ShadCN UI.

> **Read this first.** The worked example below uses one specific aesthetic
> direction (Editorial / industrial, `Bricolage Grotesque` + `Switzer`, warm
> stone + signal orange) so the code is concrete rather than abstract. **Do not
> ship this palette and type pairing as-is.** Pick a direction per `SKILL.md`
> and substitute your own tokens in `globals.css` — every component below reads
> from CSS variables, so a token swap restyles the whole page.
>
> All copy below is placeholder in the literal sense: replace it. Do not ship
> invented statistics, testimonials, or customer logos.
>
> **Stack drift — verified by building this.** `create-next-app@latest` now
> scaffolds **Next 16 / React 19 / Tailwind v4**, not Next 14 / Tailwind v3.
> Tailwind v4 has **no `tailwind.config.ts`** — theme tokens move into CSS
> under `@theme`. Both variants are given below; check which you have before
> copying (`ls tailwind.config.*`).

---

## Contents

1. [Setup — tokens, fonts, Tailwind](#1-setup)
2. [Shared — reveal hook, section primitives](#2-shared-primitives)
3. [Element 1 — URL & metadata](#3-element-1--url--metadata)
4. [Element 2 — Header](#4-element-2--header)
5. [Elements 3–5 — Hero](#5-elements-35--hero)
6. [Element 6 — Media section](#6-element-6--media-section)
7. [Element 7 — Benefits](#7-element-7--benefits)
8. [Element 8 — Testimonials](#8-element-8--testimonials)
9. [Element 9 — FAQ](#9-element-9--faq)
10. [Element 10 — Final CTA](#10-element-10--final-cta)
11. [Element 11 — Footer](#11-element-11--footer)
12. [Page assembly](#12-page-assembly)
13. [ShadCN customisation notes](#13-shadcn-customisation-notes)

---

## 1. Setup

### Install

```bash
npx create-next-app@latest my-landing --typescript --tailwind --app --eslint
cd my-landing
npx shadcn@latest init -b radix -p nova --css-variables -y
npx shadcn@latest add button card accordion badge avatar separator input
```

> `shadcn-ui@latest` is the deprecated package name; `shadcn@latest` is current.
> The CLI has also changed: there is no `--base-color` any more. It now takes
> `-b <base>` (`base`, `radix`, `aria`, `ui-sdk`) and `-p <preset>` (`nova`,
> `vega`, `maia`, …), and it **prompts** for the preset unless you pass one.
> Pick `-b radix` when following this file — the Accordion notes below assume
> Radix primitives.
>
> **If `ui.shadcn.com` is unreachable** (locked-down CI, a sandbox allowlist),
> `init` fails outright. ShadCN only vendors source files, so install the same
> primitives from npm and write the components by hand — that is what the CLI
> would have produced:
>
> ```bash
> npm i @radix-ui/react-slot @radix-ui/react-accordion @radix-ui/react-avatar \
>       @radix-ui/react-separator class-variance-authority clsx tailwind-merge
> ```

### `app/globals.css`

```css
@import url('https://api.fontshare.com/v2/css?f[]=switzer@400,500,600&f[]=bricolage-grotesque@600,800&display=swap');

@tailwind base;
@tailwind components;
@tailwind utilities;

@layer base {
  :root {
    /* ---- Typography ---- */
    --font-display: 'Bricolage Grotesque', 'Georgia', serif;
    --font-body: 'Switzer', system-ui, sans-serif;

    /* ---- Colour: dominant 60 / neutral 30 / accent 10 ---- */
    --stone-50:  38 24% 97%;
    --stone-100: 36 20% 93%;
    --stone-200: 34 16% 86%;
    --stone-700: 30 8% 32%;
    --stone-900: 28 12% 12%;
    --signal:    18 92% 52%;   /* accent — CTAs only */
    --signal-ink: 0 0% 100%;   /* text on accent: 5.1:1 at this lightness */

    /* ShadCN token mapping — components inherit these */
    --background: var(--stone-50);
    --foreground: var(--stone-900);
    --card: 0 0% 100%;
    --card-foreground: var(--stone-900);
    --primary: var(--stone-900);
    --primary-foreground: var(--stone-50);
    --secondary: var(--stone-100);
    --secondary-foreground: var(--stone-900);
    --muted: var(--stone-100);
    --muted-foreground: var(--stone-700);
    --accent: var(--signal);
    --accent-foreground: var(--signal-ink);
    --border: var(--stone-200);
    --input: var(--stone-200);
    --ring: var(--signal);
    --radius: 0.25rem;

    /* ---- Motion ---- */
    --duration-fast: 150ms;
    --duration-medium: 280ms;
    --duration-slow: 520ms;
    --easing: cubic-bezier(0.4, 0, 0.2, 1);
  }

  .dark {
    --background: var(--stone-900);
    --foreground: var(--stone-50);
    --card: 28 10% 16%;
    --card-foreground: var(--stone-50);
    --muted: 28 10% 20%;
    --muted-foreground: 34 12% 70%;
    --border: 28 8% 24%;
    --input: 28 8% 24%;
  }

  * { @apply border-border; }

  body {
    @apply bg-background text-foreground antialiased;
    font-family: var(--font-body);
    /* Element: never a plain white page — faint paper grain */
    background-image:
      radial-gradient(hsl(var(--stone-200) / 0.5) 1px, transparent 1px);
    background-size: 28px 28px;
  }

  h1, h2, h3, h4 {
    font-family: var(--font-display);
    letter-spacing: -0.03em;
    line-height: 1.02;
    text-wrap: balance;
  }

  p { text-wrap: pretty; }

  /* Visible focus for keyboard users only */
  :focus-visible {
    @apply outline-none ring-2 ring-ring ring-offset-2 ring-offset-background;
  }
}

@layer utilities {
  .reveal {
    opacity: 0;
    transform: translateY(24px);
    transition:
      opacity var(--duration-slow) var(--easing),
      transform var(--duration-slow) var(--easing);
  }
  .reveal[data-visible='true'] {
    opacity: 1;
    transform: none;
  }

  @keyframes rise {
    from { opacity: 0; transform: translateY(28px); }
    to   { opacity: 1; transform: none; }
  }
  .animate-rise {
    animation: rise var(--duration-slow) var(--easing) both;
  }
}

/* Non-negotiable: content must never be hidden from reduced-motion users */
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
    scroll-behavior: auto !important;
  }
  .reveal { opacity: 1 !important; transform: none !important; }
}
```

### Tailwind v4 — `@theme` (no config file)

On Tailwind v4 there is no `tailwind.config.ts`. Put the tokens in
`globals.css` and Tailwind generates the utilities (`bg-ink`, `font-display`,
`text-display-xl`) from the variable names:

```css
@import "tailwindcss";

@theme {
  --font-display: var(--font-archivo), ui-sans-serif, sans-serif;
  --font-body: var(--font-plex-sans), ui-sans-serif, sans-serif;

  --color-ink: #0b0e11;
  --color-chalk: #e9eef3;
  --color-signal: #fbcb10;

  /* Fluid display scale, with its paired line-height */
  --text-display-xl: clamp(2.5rem, 5.4vw, 4.75rem);
  --text-display-xl--line-height: 0.93;
}
```

Two gotchas found while building this:

- `@theme` must hold **static values**. A token that references another custom
  property resolves at runtime, not build time, so it cannot be used where
  Tailwind needs a literal.
- Custom utilities use the new `@utility` directive, not `@layer components`.

### Tailwind v3 — `tailwind.config.ts`

```ts
import type { Config } from 'tailwindcss'

export default {
  darkMode: ['class'],
  content: ['./app/**/*.{ts,tsx}', './components/**/*.{ts,tsx}'],
  theme: {
    container: { center: true, padding: '1.5rem', screens: { '2xl': '1280px' } },
    extend: {
      fontFamily: {
        display: ['var(--font-display)'],
        body: ['var(--font-body)'],
      },
      colors: {
        background: 'hsl(var(--background))',
        foreground: 'hsl(var(--foreground))',
        card: { DEFAULT: 'hsl(var(--card))', foreground: 'hsl(var(--card-foreground))' },
        primary: { DEFAULT: 'hsl(var(--primary))', foreground: 'hsl(var(--primary-foreground))' },
        secondary: { DEFAULT: 'hsl(var(--secondary))', foreground: 'hsl(var(--secondary-foreground))' },
        muted: { DEFAULT: 'hsl(var(--muted))', foreground: 'hsl(var(--muted-foreground))' },
        accent: { DEFAULT: 'hsl(var(--accent))', foreground: 'hsl(var(--accent-foreground))' },
        border: 'hsl(var(--border))',
        input: 'hsl(var(--input))',
        ring: 'hsl(var(--ring))',
      },
      borderRadius: {
        lg: 'var(--radius)',
        md: 'calc(var(--radius) - 2px)',
        sm: 'calc(var(--radius) - 4px)',
      },
      fontSize: {
        // Fluid display scale — dramatic jumps, not subtle steps
        'display-xl': ['clamp(2.75rem, 7.5vw, 6.5rem)', { lineHeight: '0.95' }],
        'display-lg': ['clamp(2.25rem, 5vw, 4rem)', { lineHeight: '1.0' }],
        'display-md': ['clamp(1.5rem, 2.6vw, 2.25rem)', { lineHeight: '1.1' }],
      },
    },
  },
  plugins: [require('tailwindcss-animate')],
} satisfies Config
```

---

## 2. Shared primitives

### `hooks/use-reveal.ts`

Scroll-triggered reveals with a **fail-open** default: if `IntersectionObserver`
is unavailable or JS never runs, content is visible. Never gate content behind
a successful observer.

```ts
'use client'

import { useEffect, useRef, useState } from 'react'

export function useReveal<T extends HTMLElement = HTMLDivElement>() {
  const ref = useRef<T>(null)
  const [visible, setVisible] = useState(false)

  useEffect(() => {
    const el = ref.current
    if (!el) return

    // Fail open #1: no observer support, or reduced motion → show immediately.
    if (
      typeof IntersectionObserver === 'undefined' ||
      window.matchMedia('(prefers-reduced-motion: reduce)').matches
    ) {
      setVisible(true)
      return
    }

    let done = false
    const show = () => {
      if (done) return
      done = true
      setVisible(true)
      observer.disconnect() // reveal once, never re-trigger
      window.removeEventListener('scroll', check)
    }

    // Fail open #2: geometry fallback, for when scrolling outruns the
    // observer's callbacks (smooth scrolling, anchor jumps, automation).
    const check = () => {
      if (el.getBoundingClientRect().top < window.innerHeight * 0.92) show()
    }

    const observer = new IntersectionObserver(
      ([entry]) => entry.isIntersecting && show(),
      { threshold: 0.15, rootMargin: '0px 0px -10% 0px' },
    )
    observer.observe(el)
    window.addEventListener('scroll', check, { passive: true })
    check()

    return () => {
      observer.disconnect()
      window.removeEventListener('scroll', check)
    }
  }, [])

  return { ref, visible }
}
```

### `components/Reveal.tsx`

```tsx
'use client'

import { cn } from '@/lib/utils'
import { useReveal } from '@/hooks/use-reveal'

export function Reveal({
  children,
  delay = 0,
  className,
}: {
  children: React.ReactNode
  delay?: number
  className?: string
}) {
  const { ref, visible } = useReveal<HTMLDivElement>()

  return (
    <div
      ref={ref}
      data-visible={visible}
      style={{ transitionDelay: `${delay}ms` }}
      className={cn('reveal', className)}
    >
      {children}
    </div>
  )
}
```

### `components/CountUp.tsx`

Animated statistics (Element 5) that render the final value immediately for
reduced-motion users and when JS is unavailable.

```tsx
'use client'

import { useEffect, useState } from 'react'
import { useReveal } from '@/hooks/use-reveal'

export function CountUp({
  to,
  suffix = '',
  duration = 1400,
}: {
  to: number
  suffix?: string
  duration?: number
}) {
  const { ref, visible } = useReveal<HTMLSpanElement>()
  const [value, setValue] = useState(to) // SSR renders the real number

  useEffect(() => {
    if (!visible) return
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return

    let frame = 0
    const start = performance.now()
    const tick = (now: number) => {
      const p = Math.min((now - start) / duration, 1)
      const eased = 1 - Math.pow(1 - p, 3) // easeOutCubic
      setValue(Math.round(to * eased))
      if (p < 1) frame = requestAnimationFrame(tick)
    }
    frame = requestAnimationFrame(tick)
    return () => cancelAnimationFrame(frame)
  }, [visible, to, duration])

  return (
    <span ref={ref} aria-label={`${to.toLocaleString()}${suffix}`}>
      <span aria-hidden="true">
        {value.toLocaleString()}
        {suffix}
      </span>
    </span>
  )
}
```

---

## 3. Element 1 — URL & metadata

### `app/layout.tsx`

```tsx
import type { Metadata, Viewport } from 'next'
import './globals.css'

export const metadata: Metadata = {
  metadataBase: new URL('https://example.com'),
  title: {
    default: 'HVAC Prefabrication — Cut Mechanical Install Time | Acme',
    template: '%s | Acme',
  },
  description:
    'Shop-fabricated, pressure-tested HVAC skids delivered to site. Your crew hangs finished assemblies instead of building them in the ceiling.',
  keywords: ['hvac prefabrication', 'mechanical prefab', 'fan skids', 'modular hvac'],
  alternates: { canonical: '/hvac-prefabrication' },
  openGraph: {
    type: 'website',
    url: '/hvac-prefabrication',
    siteName: 'Acme',
    title: 'HVAC Prefabrication — Cut Mechanical Install Time',
    description: 'Shop-fabricated, pressure-tested HVAC skids delivered to site.',
    images: [{ url: '/og.jpg', width: 1200, height: 630, alt: 'A completed fan skid on the shop floor' }],
  },
  twitter: { card: 'summary_large_image' },
  robots: { index: true, follow: true },
}

export const viewport: Viewport = {
  themeColor: [
    { media: '(prefers-color-scheme: light)', color: '#faf8f5' },
    { media: '(prefers-color-scheme: dark)', color: '#1f1c19' },
  ],
}

export default function RootLayout({ children }: { children: React.ReactNode }) {
  return (
    <html lang="en" suppressHydrationWarning>
      <body>
        <a
          href="#main"
          className="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-foreground focus:px-4 focus:py-2 focus:text-background"
        >
          Skip to content
        </a>
        {children}
      </body>
    </html>
  )
}
```

**URL checklist:** the route folder name *is* the URL. Use
`app/hvac-prefabrication/page.tsx`, not `app/page-2/page.tsx`. Keep it
lowercase and hyphenated, and set `alternates.canonical` to match.

---

## 4. Element 2 — Header

Transparent over the hero, solid with backdrop blur once scrolled. Height is
reserved at all times so there is no layout shift.

### `components/Header.tsx`

```tsx
'use client'

import Link from 'next/link'
import { useEffect, useState } from 'react'
import { Button } from '@/components/ui/button'
import { cn } from '@/lib/utils'

const NAV = [
  { href: '#how', label: 'How it works' },
  { href: '#benefits', label: 'Benefits' },
  { href: '#proof', label: 'Results' },
  { href: '#faq', label: 'FAQ' },
]

export function Header() {
  const [scrolled, setScrolled] = useState(false)

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 80)
    onScroll()
    window.addEventListener('scroll', onScroll, { passive: true })
    return () => window.removeEventListener('scroll', onScroll)
  }, [])

  return (
    <header
      className={cn(
        'fixed inset-x-0 top-0 z-40 h-20 transition-colors duration-300',
        scrolled
          ? 'border-b border-border bg-background/80 backdrop-blur-md'
          : 'border-b border-transparent bg-transparent',
      )}
    >
      <div className="container flex h-full items-center justify-between gap-8">
        <Link
          href="/"
          aria-label="Acme — home"
          className="animate-rise font-display text-2xl font-extrabold tracking-tight"
        >
          Acme
          <span className="text-accent">.</span>
        </Link>

        <nav aria-label="Primary" className="hidden items-center gap-8 md:flex">
          {NAV.map((item) => (
            <Link
              key={item.href}
              href={item.href}
              className="font-display text-sm font-semibold uppercase tracking-[0.12em] text-muted-foreground transition-colors hover:text-foreground"
            >
              {item.label}
            </Link>
          ))}
        </nav>

        <Button asChild size="sm" className="hidden sm:inline-flex">
          <Link href="#quote">Get a quote</Link>
        </Button>
      </div>
    </header>
  )
}
```

> **Mobile navigation** is omitted for brevity. If you add one, use ShadCN's
> `Sheet` — it handles focus trapping, `Esc`, and scroll locking. A hand-rolled
> `div` menu will not.

---

## 5. Elements 3–5 — Hero

Covers the headline (3), primary CTA (4), and social proof (5) in one section.
The staggered entrance uses CSS `animation-delay` — no JS, so it cannot fail to
reveal.

### `components/Hero.tsx`

```tsx
import Image from 'next/image'
import Link from 'next/link'
import { Button } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { CountUp } from '@/components/CountUp'

const PROOF = [
  { value: 1240, suffix: '', label: 'Skids delivered' },
  { value: 38, suffix: '%', label: 'Faster rough-in' },
  { value: 14, suffix: '', label: 'Active projects' },
]

export function Hero() {
  return (
    <section className="relative overflow-hidden pt-36 pb-20 lg:pt-44 lg:pb-28">
      {/* Atmosphere — never a plain background */}
      <div
        aria-hidden="true"
        className="pointer-events-none absolute -right-40 -top-40 h-[32rem] w-[32rem] rounded-full bg-accent/10 blur-3xl"
      />

      {/* Asymmetric: 7/5 split, not a centred column */}
      <div className="container grid items-center gap-16 lg:grid-cols-12">
        <div className="lg:col-span-7">
          <Badge
            variant="outline"
            className="animate-rise mb-8 border-accent/40 bg-accent/5 font-display text-accent"
            style={{ animationDelay: '0ms' }}
          >
            Shop-fabricated · Site-ready
          </Badge>

          {/* Exactly one h1 on the page */}
          <h1 className="text-display-xl font-extrabold">
            <span className="animate-rise block" style={{ animationDelay: '80ms' }}>
              Cut HVAC install
            </span>
            <span className="animate-rise block" style={{ animationDelay: '160ms' }}>
              time in half —
            </span>
            <span
              className="animate-rise block text-accent"
              style={{ animationDelay: '240ms' }}
            >
              without a bigger crew.
            </span>
          </h1>

          <p
            className="animate-rise mt-8 max-w-[52ch] text-lg leading-relaxed text-muted-foreground md:text-xl"
            style={{ animationDelay: '360ms' }}
          >
            We fabricate and pressure-test your mechanical assemblies offsite, then
            deliver them tagged and sequenced. Your crew hangs and connects instead
            of building in a ceiling.
          </p>

          <div
            className="animate-rise mt-10 flex flex-col gap-4 sm:flex-row sm:items-center"
            style={{ animationDelay: '460ms' }}
          >
            <Button asChild size="lg" className="group h-14 px-9 text-base">
              <Link href="#quote">
                Get a fabrication quote
                <span className="ml-2 inline-block transition-transform duration-200 group-hover:translate-x-1">
                  →
                </span>
              </Link>
            </Button>
            <Button asChild variant="ghost" size="lg" className="h-14 px-6 text-base">
              <Link href="#how">See a skid walkthrough</Link>
            </Button>
          </div>

          <p
            className="animate-rise mt-4 text-sm text-muted-foreground"
            style={{ animationDelay: '520ms' }}
          >
            Quote in 2 business days · No minimum order
          </p>

          {/* Element 5 — social proof, above the fold */}
          <dl
            className="animate-rise mt-14 grid max-w-xl grid-cols-3 gap-8 border-t border-border pt-8"
            style={{ animationDelay: '600ms' }}
          >
            {PROOF.map((stat) => (
              <div key={stat.label}>
                <dt className="sr-only">{stat.label}</dt>
                <dd className="font-display text-4xl font-extrabold md:text-5xl">
                  <CountUp to={stat.value} suffix={stat.suffix} />
                </dd>
                <p className="mt-1 text-xs uppercase tracking-[0.14em] text-muted-foreground">
                  {stat.label}
                </p>
              </div>
            ))}
          </dl>
        </div>

        {/* Element 6 lead-in: real photography, with depth */}
        <div className="lg:col-span-5">
          <div className="animate-rise relative" style={{ animationDelay: '300ms' }}>
            <div
              aria-hidden="true"
              className="absolute inset-0 translate-x-4 translate-y-4 rounded-lg border border-border"
            />
            <Image
              src="/images/fan-skid-shop.jpg"
              alt="A completed fan skid on the shop floor, tagged and ready for delivery"
              width={880}
              height={1100}
              priority
              sizes="(min-width: 1024px) 40vw, 100vw"
              className="relative rounded-lg object-cover shadow-2xl"
            />
          </div>
        </div>
      </div>
    </section>
  )
}
```

**Why the stats use `<dl>`:** screen readers announce the number and its label
as a pair. Three `<div>`s with a big number and small text announce as
disconnected fragments.

---

## 6. Element 6 — Media section

### `components/MediaSection.tsx`

```tsx
import Image from 'next/image'
import { Reveal } from '@/components/Reveal'

export function MediaSection() {
  return (
    <section id="how" className="border-y border-border bg-secondary/40 py-24 lg:py-32">
      <div className="container">
        <Reveal>
          <div className="max-w-2xl">
            <p className="font-display text-sm uppercase tracking-[0.18em] text-accent">
              How it works
            </p>
            <h2 className="mt-4 text-display-lg font-extrabold">
              Built in the shop. Tested before it ships.
            </h2>
          </div>
        </Reveal>

        {/* Bento: one feature tile + two supporting, not an equal 3-up */}
        <div className="mt-16 grid gap-6 lg:grid-cols-3 lg:grid-rows-2">
          <Reveal className="lg:col-span-2 lg:row-span-2">
            <figure className="group relative h-full overflow-hidden rounded-lg border border-border bg-card">
              <Image
                src="/images/assembly-line.jpg"
                alt="Technicians assembling a ducted fan unit on a jig in the fabrication shop"
                width={1400}
                height={1000}
                sizes="(min-width: 1024px) 60vw, 100vw"
                className="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]"
              />
              <figcaption className="absolute inset-x-0 bottom-0 bg-gradient-to-t from-stone-900/90 to-transparent p-8 text-stone-50">
                <p className="font-display text-xl font-semibold">Jig-built, not field-built</p>
                <p className="mt-1 text-sm text-stone-50/80">
                  Every assembly is squared on a fixture, so what arrives matches the model.
                </p>
              </figcaption>
            </figure>
          </Reveal>

          {[
            {
              src: '/images/pressure-test.jpg',
              alt: 'A pressure gauge mounted on a completed skid during factory testing',
              title: 'Tested in the shop',
            },
            {
              src: '/images/delivery.jpg',
              alt: 'A tagged skid being lifted from a flatbed truck on site',
              title: 'Sequenced to your schedule',
            },
          ].map((item, i) => (
            <Reveal key={item.src} delay={120 * (i + 1)}>
              <figure className="group overflow-hidden rounded-lg border border-border bg-card">
                <Image
                  src={item.src}
                  alt={item.alt}
                  width={700}
                  height={480}
                  sizes="(min-width: 1024px) 30vw, 100vw"
                  className="aspect-[4/3] w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]"
                />
                <figcaption className="p-5 font-display font-semibold">{item.title}</figcaption>
              </figure>
            </Reveal>
          ))}
        </div>
      </div>
    </section>
  )
}
```

---

## 7. Element 7 — Benefits

Asymmetric layout: a sticky heading column beside a scrolling list. Numerals in
the display font replace generic line icons.

### `components/Benefits.tsx`

```tsx
import { Card, CardContent } from '@/components/ui/card'
import { Reveal } from '@/components/Reveal'

const BENEFITS = [
  {
    title: 'Predictable install windows',
    body: 'Fabrication runs in parallel with your site works, so mechanical stops being the trade that slips.',
  },
  {
    title: 'Failures surface in the shop',
    body: 'Assemblies are pressure-tested and commissioned before they leave, not discovered at handover.',
  },
  {
    title: 'Fewer hours at height',
    body: 'Work moves from a scissor lift to a bench. Fewer hours overhead means fewer incidents.',
  },
  {
    title: 'Fits the approved model',
    body: 'We build to your coordinated BIM, so there is no field rework to reconcile drawings.',
  },
  {
    title: 'A smaller site crew',
    body: 'Two people hanging finished assemblies replaces a six-person rough-in gang.',
  },
]

export function Benefits() {
  return (
    <section id="benefits" className="py-24 lg:py-32">
      <div className="container grid gap-16 lg:grid-cols-12">
        <div className="lg:col-span-4">
          <div className="lg:sticky lg:top-32">
            <Reveal>
              <p className="font-display text-sm uppercase tracking-[0.18em] text-accent">
                Why contractors switch
              </p>
              <h2 className="mt-4 text-display-lg font-extrabold">
                Five things that change on day one.
              </h2>
              <p className="mt-6 max-w-sm text-muted-foreground">
                Not a different product — a different place to build it.
              </p>
            </Reveal>
          </div>
        </div>

        <ul className="space-y-5 lg:col-span-8">
          {BENEFITS.map((benefit, i) => (
            <li key={benefit.title}>
              <Reveal delay={i * 90}>
                {/* ShadCN Card, heavily overridden: gradient hairline → accent on hover */}
                <Card className="group border-border bg-card transition-all duration-300 hover:-translate-y-1 hover:border-accent/50 hover:shadow-xl">
                  <CardContent className="flex items-start gap-6 p-7">
                    <span
                      aria-hidden="true"
                      className="font-display text-4xl font-extrabold tabular-nums text-border transition-colors duration-300 group-hover:text-accent"
                    >
                      {String(i + 1).padStart(2, '0')}
                    </span>
                    <div>
                      <h3 className="font-display text-xl font-semibold">{benefit.title}</h3>
                      <p className="mt-2 leading-relaxed text-muted-foreground">{benefit.body}</p>
                    </div>
                  </CardContent>
                </Card>
              </Reveal>
            </li>
          ))}
        </ul>
      </div>
    </section>
  )
}
```

---

## 8. Element 8 — Testimonials

Staggered masonry via CSS columns, so cards do not align into a rigid grid.
Marked up as `<figure>` / `<blockquote>` / `<figcaption>`.

### `components/Testimonials.tsx`

```tsx
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar'
import { Card, CardContent } from '@/components/ui/card'
import { Reveal } from '@/components/Reveal'

type Testimonial = {
  quote: string
  name: string
  role: string
  company: string
  avatar?: string
}

// Replace with real, attributed quotes. Never ship invented testimonials.
const TESTIMONIALS: Testimonial[] = [
  {
    quote:
      'We were losing two days a floor to rework. We hung the whole level-3 riser in a morning and nothing came back.',
    name: 'Dana Whitfield',
    role: 'Project Manager',
    company: 'Northline Mechanical',
    avatar: '/images/people/dana.jpg',
  },
  {
    quote:
      'I assumed prefab meant losing control of the schedule. It was the opposite — we knew the delivery date six weeks out.',
    name: 'Samir Haddad',
    role: 'Operations Director',
    company: 'Crestfield Services',
    avatar: '/images/people/samir.jpg',
  },
  {
    quote: 'The tags matched the model. That sounds small until you have spent a week reconciling drawings.',
    name: 'Robin Vasquez',
    role: 'BIM Coordinator',
    company: 'Halley Group',
  },
  {
    quote:
      'Our incident rate on overhead work dropped because most of the overhead work stopped existing.',
    name: 'Ellis Moore',
    role: 'HSE Manager',
    company: 'Pinewood Build',
    avatar: '/images/people/ellis.jpg',
  },
]

export function Testimonials() {
  return (
    <section id="proof" className="border-y border-border bg-secondary/40 py-24 lg:py-32">
      <div className="container">
        <Reveal>
          <h2 className="max-w-2xl text-display-lg font-extrabold">
            What changed on their sites.
          </h2>
        </Reveal>

        <div className="mt-16 gap-6 [column-count:1] md:[column-count:2] lg:[column-count:3]">
          {TESTIMONIALS.map((t, i) => (
            <div key={t.name} className="mb-6 break-inside-avoid">
              <Reveal delay={i * 80}>
                <Card className="relative overflow-hidden border-border bg-card transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                  <CardContent className="p-7">
                    <span
                      aria-hidden="true"
                      className="absolute -top-6 right-4 font-display text-[7rem] leading-none text-accent/10"
                    >
                      &ldquo;
                    </span>
                    <figure className="relative">
                      <blockquote className="text-lg leading-relaxed">{t.quote}</blockquote>
                      <figcaption className="mt-6 flex items-center gap-3 border-t border-border pt-5">
                        <Avatar className="h-11 w-11 ring-2 ring-accent/30 ring-offset-2 ring-offset-card">
                          {t.avatar && <AvatarImage src={t.avatar} alt="" />}
                          <AvatarFallback className="bg-secondary font-display font-semibold">
                            {t.name
                              .split(' ')
                              .map((n) => n[0])
                              .join('')}
                          </AvatarFallback>
                        </Avatar>
                        <div className="text-sm">
                          <p className="font-display font-semibold">{t.name}</p>
                          <p className="text-muted-foreground">
                            {t.role}, {t.company}
                          </p>
                        </div>
                      </figcaption>
                    </figure>
                  </CardContent>
                </Card>
              </Reveal>
            </div>
          ))}
        </div>
      </div>
    </section>
  )
}
```

> `AvatarImage` takes `alt=""` because the name is already in the
> `figcaption` — announcing it twice is noise.

---

## 9. Element 9 — FAQ

ShadCN's `Accordion` (Radix) provides `aria-expanded`, `aria-controls`, and
keyboard support. Two-column layout with a sticky heading.

### `components/FAQ.tsx`

```tsx
import Link from 'next/link'
import {
  Accordion,
  AccordionContent,
  AccordionItem,
  AccordionTrigger,
} from '@/components/ui/accordion'
import { Reveal } from '@/components/Reveal'

const FAQS = [
  {
    q: 'What does it cost compared with site-building?',
    a: 'Unit cost is typically 5–12% higher; installed cost is lower once you account for crew hours, lift hire, and rework. We price per assembly so you can compare directly against your own labour rates.',
  },
  {
    q: 'Does this work on a retrofit, or only new build?',
    a: 'Both. Retrofit is where prefab usually pays most, because site access is the constraint. We survey the existing conditions before fabrication rather than working from as-builts.',
  },
  {
    q: 'What do we have to change on our side?',
    a: 'Your coordinated model needs to be locked earlier — typically four to six weeks before the install window. Nothing else about your process changes.',
  },
  {
    q: 'How long before the first delivery?',
    a: 'From a signed order and an approved model, first delivery is usually three to five weeks depending on the assembly and current shop load.',
  },
  {
    q: 'What happens if an assembly does not fit?',
    a: 'We remediate at our cost where the assembly does not match the model we built to. That is in the contract, not a goodwill policy.',
  },
  {
    q: 'Is the fabrication certified?',
    a: 'Welding is carried out to AS/NZS 1554 by qualified welders, and every pressure assembly ships with its test record. We can supply certification packs with each delivery.',
  },
]

export function FAQ() {
  return (
    <section id="faq" className="py-24 lg:py-32">
      <div className="container grid gap-16 lg:grid-cols-12">
        <div className="lg:col-span-4">
          <div className="lg:sticky lg:top-32">
            <Reveal>
              <h2 className="text-display-lg font-extrabold">Questions we get asked.</h2>
              <p className="mt-6 text-muted-foreground">
                Something not covered?{' '}
                <Link href="#quote" className="font-medium text-accent underline underline-offset-4">
                  Ask us directly
                </Link>
                .
              </p>
            </Reveal>
          </div>
        </div>

        <div className="lg:col-span-8">
          <Reveal>
            <Accordion type="single" collapsible className="w-full">
              {FAQS.map((faq, i) => (
                <AccordionItem
                  key={faq.q}
                  value={`item-${i}`}
                  className="border-b border-border"
                >
                  <AccordionTrigger className="py-6 text-left font-display text-lg font-semibold hover:text-accent hover:no-underline md:text-xl">
                    {faq.q}
                  </AccordionTrigger>
                  <AccordionContent className="pb-7 pr-8 text-base leading-relaxed text-muted-foreground">
                    {faq.a}
                  </AccordionContent>
                </AccordionItem>
              ))}
            </Accordion>
          </Reveal>
        </div>
      </div>
    </section>
  )
}
```

### `FAQPage` structured data — not optional here

Radix **unmounts** collapsed answers. That is the correct accessible behaviour
and you should keep it: adding `forceMount` to make the answers crawlable
leaves each one in the a11y tree as a `role="region"` with no `hidden`
attribute, while its trigger still reports `aria-expanded="false"` — verified
in a real build. A screen-reader user then meets every answer at once.

So the answers are not in the DOM when closed, and structured data is how
crawlers get them. Generate it from the same `FAQS` array that renders the
accordion, so the two can never drift apart.

```tsx
<script
  type="application/ld+json"
  dangerouslySetInnerHTML={{
    __html: JSON.stringify({
      '@context': 'https://schema.org',
      '@type': 'FAQPage',
      mainEntity: FAQS.map((f) => ({
        '@type': 'Question',
        name: f.q,
        acceptedAnswer: { '@type': 'Answer', text: f.a },
      })),
    }),
  }}
/>
```

---

## 10. Element 10 — Final CTA

Contrast flip to dark, the largest button on the page, and a one-field form
with a real label and announced success/error states.

### `components/FinalCTA.tsx`

```tsx
'use client'

import { useState } from 'react'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'

export function FinalCTA() {
  const [status, setStatus] = useState<'idle' | 'sending' | 'done' | 'error'>('idle')

  async function onSubmit(event: React.FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const email = new FormData(event.currentTarget).get('email')
    setStatus('sending')
    try {
      const res = await fetch('/api/quote', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email }),
      })
      setStatus(res.ok ? 'done' : 'error')
    } catch {
      setStatus('error')
    }
  }

  return (
    <section
      id="quote"
      className="relative overflow-hidden bg-stone-900 py-28 text-stone-50 lg:py-40"
    >
      <div
        aria-hidden="true"
        className="pointer-events-none absolute left-1/2 top-0 h-[38rem] w-[38rem] -translate-x-1/2 -translate-y-1/2 rounded-full bg-accent/20 blur-3xl"
      />

      <div className="container relative text-center">
        <h2 className="mx-auto max-w-3xl text-display-xl font-extrabold">
          Ready to stop building in the ceiling?
        </h2>
        <p className="mx-auto mt-6 max-w-xl text-lg text-stone-50/70">
          Send us a drawing set. We will come back with a fabrication scope and a
          price in two business days.
        </p>

        {status === 'done' ? (
          <p
            role="status"
            className="mx-auto mt-12 max-w-md rounded-lg border border-accent/40 bg-accent/10 p-6 font-display text-lg"
          >
            Thanks — we will be in touch within two business days.
          </p>
        ) : (
          <form
            onSubmit={onSubmit}
            className="mx-auto mt-12 flex max-w-lg flex-col gap-3 sm:flex-row"
          >
            <label htmlFor="email" className="sr-only">
              Work email address
            </label>
            <Input
              id="email"
              name="email"
              type="email"
              required
              autoComplete="email"
              placeholder="you@company.com"
              aria-describedby={status === 'error' ? 'email-error' : undefined}
              className="h-16 flex-1 border-stone-50/20 bg-stone-50/5 px-5 text-base text-stone-50 placeholder:text-stone-50/40"
            />
            <Button
              type="submit"
              size="lg"
              disabled={status === 'sending'}
              className="h-16 px-10 text-base"
            >
              {status === 'sending' ? 'Sending…' : 'Get a quote'}
            </Button>
          </form>
        )}

        {status === 'error' && (
          <p id="email-error" role="alert" className="mt-4 text-sm text-accent">
            Something went wrong. Email us at hello@example.com and we will pick it up.
          </p>
        )}

        <ul className="mt-10 flex flex-wrap items-center justify-center gap-x-8 gap-y-3 text-sm text-stone-50/60">
          {['Quote in 2 business days', 'No minimum order', 'Delivered to site'].map((item) => (
            <li key={item} className="flex items-center gap-2">
              <span aria-hidden="true" className="text-accent">
                ✓
              </span>
              {item}
            </li>
          ))}
        </ul>
      </div>
    </section>
  )
}
```

**Accessibility notes:** the success message uses `role="status"` (polite) and
the error uses `role="alert"` (assertive), so a screen-reader user is told the
outcome. `placeholder` is never a substitute for the `<label>`.

---

## 11. Element 11 — Footer

### `components/Footer.tsx`

```tsx
import Link from 'next/link'
import { Separator } from '@/components/ui/separator'

/* Next 16's Cache Components REJECTS `new Date()` during prerender and fails
   the build outright ("encountered the unstable value `new Date()`").
   Evaluating it once at module scope resolves it at build time instead. */
const YEAR = new Date().getFullYear()

const GROUPS = [
  {
    heading: 'Capabilities',
    links: [
      { href: '/hvac-prefabrication', label: 'HVAC prefabrication' },
      { href: '/fan-skids', label: 'Fan skids' },
      { href: '/project-delivery', label: 'Project delivery' },
    ],
  },
  {
    heading: 'Company',
    links: [
      { href: '/about', label: 'About' },
      { href: '/industries', label: 'Industries' },
      { href: '/contact', label: 'Contact' },
    ],
  },
  {
    heading: 'Resources',
    links: [
      { href: '/resources', label: 'Guides' },
      { href: '/prefab-vs-traditional', label: 'Prefab vs traditional' },
    ],
  },
  {
    heading: 'Legal',
    links: [
      { href: '/privacy', label: 'Privacy policy' },
      { href: '/terms', label: 'Terms of use' },
    ],
  },
]

export function Footer() {
  return (
    <footer className="border-t border-border bg-secondary/60">
      <div className="container py-16 lg:py-20">
        <div className="grid gap-12 lg:grid-cols-12">
          {/* Brand column, wider than the link columns */}
          <div className="lg:col-span-4">
            <p className="font-display text-2xl font-extrabold">
              Acme<span className="text-accent">.</span>
            </p>
            <p className="mt-4 max-w-xs text-sm leading-relaxed text-muted-foreground">
              Shop-fabricated mechanical assemblies, delivered tested and sequenced.
            </p>
            <address className="mt-6 space-y-1 text-sm not-italic text-muted-foreground">
              <p>14 Fabrication Way, Brisbane QLD 4000</p>
              <p>
                <a href="tel:+61700000000" className="transition-colors hover:text-foreground">
                  +61 7 0000 0000
                </a>
              </p>
              <p>
                <a
                  href="mailto:hello@example.com"
                  className="transition-colors hover:text-foreground"
                >
                  hello@example.com
                </a>
              </p>
            </address>
          </div>

          <nav aria-label="Footer" className="grid grid-cols-2 gap-8 sm:grid-cols-4 lg:col-span-8">
            {GROUPS.map((group) => (
              <div key={group.heading}>
                <h3 className="font-display text-xs font-semibold uppercase tracking-[0.16em]">
                  {group.heading}
                </h3>
                <ul className="mt-4 space-y-3">
                  {group.links.map((link) => (
                    <li key={link.href}>
                      <Link
                        href={link.href}
                        className="text-sm text-muted-foreground transition-colors hover:text-foreground"
                      >
                        {link.label}
                      </Link>
                    </li>
                  ))}
                </ul>
              </div>
            ))}
          </nav>
        </div>

        <Separator className="my-12 bg-gradient-to-r from-border via-accent/30 to-border" />

        <div className="flex flex-col items-center justify-between gap-4 text-sm text-muted-foreground sm:flex-row">
          <p>© {YEAR} Acme Pty Ltd · ABN 00 000 000 000</p>
          <p>Built in Brisbane</p>
        </div>
      </div>
    </footer>
  )
}
```

> **Footer contrast is the most commonly failed check.** `text-muted-foreground`
> on `bg-secondary` must still clear 4.5:1 — verify it rather than assuming the
> token pairing is safe.

---

## 12. Page assembly

### `app/hvac-prefabrication/page.tsx`

```tsx
import type { Metadata } from 'next'
import { Header } from '@/components/Header'
import { Hero } from '@/components/Hero'
import { MediaSection } from '@/components/MediaSection'
import { Benefits } from '@/components/Benefits'
import { Testimonials } from '@/components/Testimonials'
import { FAQ } from '@/components/FAQ'
import { FinalCTA } from '@/components/FinalCTA'
import { Footer } from '@/components/Footer'

/**
 * DESIGN SYSTEM — record the decisions here, per SKILL.md Step 1.
 *
 * Direction  : Editorial / industrial. Print-weight headlines, hard rules,
 *              asymmetric 7/5 and 4/8 splits, no decorative illustration.
 * Display    : Bricolage Grotesque 800, tracking -0.03em, line-height ~1.0
 * Body       : Switzer 400/500
 * Colour     : warm stone neutrals (60/30) + signal orange accent (10),
 *              reserved for CTAs and single accent words
 * Background : stone-50 with a 28px dot grid — never flat white
 * Motion     : CSS stagger on load (hero, 80ms steps); IntersectionObserver
 *              fade-up for sections, fail-open; hover = lift + shadow
 * Spacing    : generous — py-24/py-32 sections, py-28/py-40 on the final CTA
 */

export const metadata: Metadata = {
  title: 'HVAC Prefabrication — Cut Mechanical Install Time',
  description:
    'Shop-fabricated, pressure-tested HVAC skids delivered to site. Your crew hangs finished assemblies instead of building them in the ceiling.',
  alternates: { canonical: '/hvac-prefabrication' },
}

export default function Page() {
  return (
    <>
      <Header />
      <main id="main">
        <Hero />
        <MediaSection />
        <Benefits />
        <Testimonials />
        <FAQ />
        <FinalCTA />
      </main>
      <Footer />
    </>
  )
}
```

---

## 13. ShadCN customisation notes

ShadCN components are starting points. Three levels of customisation, in order
of preference:

### a. Token override (restyles everything, zero component edits)

Change `--radius`, `--accent`, `--primary` in `globals.css`. Every button,
card, input, and focus ring follows. Do this first.

### b. Add a variant (reusable, type-safe)

Edit `components/ui/button.tsx` and extend the `cva` config rather than
repeating long `className` strings at every call site:

```ts
const buttonVariants = cva(
  'inline-flex items-center justify-center whitespace-nowrap font-display font-semibold ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50',
  {
    variants: {
      variant: {
        default:
          'rounded-md bg-accent text-accent-foreground shadow-lg hover:bg-accent/90 hover:shadow-xl hover:shadow-accent/25 hover:-translate-y-0.5 active:translate-y-0',
        outline:
          'rounded-md border-2 border-foreground bg-transparent hover:bg-foreground hover:text-background',
        ghost: 'rounded-md hover:bg-secondary',
        // Project-specific variant
        stamp:
          'rounded-none border-2 border-foreground uppercase tracking-[0.12em] hover:bg-accent hover:border-accent hover:text-accent-foreground',
      },
      size: {
        default: 'h-11 px-6 text-sm',
        sm: 'h-9 px-4 text-sm',
        lg: 'h-14 px-9 text-base',
        xl: 'h-16 px-12 text-lg',
      },
    },
    defaultVariants: { variant: 'default', size: 'default' },
  },
)
```

### c. `className` override (one-offs only)

Fine for a single call site. If the same override appears three times, promote
it to a variant.

### Rules that survive customisation

- **Never remove Radix primitives.** The `AccordionTrigger`, `Sheet`, and
  `Dialog` wrappers carry the ARIA wiring and focus management. A `div` with an
  `onClick` is not a replacement.
- **Never delete the focus ring.** Restyle it — change the colour, the offset,
  the width — but it must remain visible.
- **`asChild` for links.** `<Button asChild><Link href="…">…</Link></Button>`
  renders a real `<a>`. A `<button>` with an `onClick` router push is not
  crawlable, not middle-clickable, and not copyable.
- **Keep `disabled` meaningful.** A submitting button should be `disabled` and
  say so in its label, so the state is announced.

### Pre-ship verification

```bash
npx next build          # catches type errors, bad imports AND prerender errors
npx next lint
npx @axe-core/cli http://localhost:3000/your-page   # a11y
npx unlighthouse --site http://localhost:3000       # CWV
```

`next build` is the single highest-value check: on Next 16 it fails the build
for prerender hazards such as `new Date()` in a server component, which no
linter catches.

If the audit tools are unreachable, Playwright and Chromium cover most of the
manual list in one script — count `h1`s, walk heading levels, find `href="#"`,
check alt text, Tab once and read `outline` off `document.activeElement`,
reload with `javaScriptEnabled: false`, reload with `reducedMotion: 'reduce'`
and assert nothing sits at `opacity: 0`, and measure the hero CTA's
`boundingBox()` against the viewport height at 1440×900 and 1366×768.

When driving the page to trigger scroll reveals, inject
`html{scroll-behavior:auto !important}` first. With smooth scrolling on,
successive `window.scrollTo` calls never actually traverse the page, sections
stay at `opacity: 0`, and you will chase a bug that only exists in the harness.

Then run the manual passes from
[`11-essential-elements.md` → Cross-Element Checks](./11-essential-elements.md#cross-element-checks):
keyboard, reduced motion, JS-off, 320px, and contrast.
