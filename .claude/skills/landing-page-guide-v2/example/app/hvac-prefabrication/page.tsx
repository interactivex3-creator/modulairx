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
 * DESIGN SYSTEM — decisions recorded per the guide's Step 1.
 *
 * Context    : Modulair X, commercial HVAC prefabrication, QLD + Northern NSW.
 *              Audience is mechanical contractors and builders. The buying
 *              question is programme risk, not product features.
 * Direction  : Technical / drafting-table industrial. The sector defaults to
 *              light pages with corporate-blue stock photography; this goes
 *              dark, structural and measured instead.
 * Display    : Archivo 700/800, tracking -0.035em, line-height 0.93
 * Body       : IBM Plex Sans 400/500 (engineering heritage)
 * Mono       : IBM Plex Mono — eyebrows, stat labels, spec annotations.
 *              This is the signature that carries the drafting language.
 * Colour     : graphite ground #0b0e11 (60) / cool steel (30) /
 *              signal yellow #fbcb10 (10, CTAs and accents only).
 *              Drafting cyan appears as atmosphere only, never as text.
 * Background : 56px drafting grid over graphite + blurred colour haze.
 *              Never a flat ground.
 * Motion     : CSS stagger on load (hero, ~90ms steps); IntersectionObserver
 *              fade-up for sections, fail-open; hover = lift + border shift.
 * Spatial    : asymmetric 7/5 hero, 4/8 sticky-column benefits and FAQ,
 *              bento capability grid, CSS-column masonry for sector cards.
 *
 * CONTENT HONESTY — see the notes in Testimonials.tsx and Footer.tsx.
 * No statistic, quote, address or ABN here is invented; anything Modulair X
 * has not published is marked as a placeholder on the face of the page.
 */

export const metadata: Metadata = {
  title: 'Commercial HVAC Prefabrication Queensland',
  description:
    'Riser modules, horizontal duct modules, fan skids and IQ Liner systems built and tested offsite — improving installation efficiency and site coordination on commercial Queensland projects.',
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
