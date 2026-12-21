import Image from 'next/image'
import Link from 'next/link'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import { CountUp } from '@/components/CountUp'

/* Element 5 — every figure here is derived from Modulair X's own published
   capability, not invented: 4 module types, 6 sectors, 2 delivery states. */
const PROOF = [
  { value: 4, label: 'Module types' },
  { value: 6, label: 'Sectors served' },
  { value: 2, label: 'States delivered' },
]

export function Hero() {
  return (
    <section className="relative overflow-hidden pt-28 pb-20 lg:pt-32 lg:pb-28">
      {/* Atmosphere — drafting cyan haze, never a flat ground */}
      <div
        aria-hidden="true"
        className="pointer-events-none absolute -left-60 -top-40 size-[44rem] rounded-full bg-draft/10 blur-[140px]"
      />
      <div
        aria-hidden="true"
        className="pointer-events-none absolute -right-40 top-60 size-[32rem] rounded-full bg-signal/[0.07] blur-[120px]"
      />

      {/* Asymmetric 7/5 — not a centred column */}
      <div className="relative mx-auto grid max-w-[1280px] items-center gap-14 px-6 lg:grid-cols-12 lg:gap-16">
        <div className="lg:col-span-7">
          <Badge className="animate-rise mb-7" style={{ animationDelay: '0ms' }}>
            <span className="size-1.5 bg-signal" />
            Queensland &amp; Northern NSW
          </Badge>

          {/* The page's only h1 */}
          <h1 className="text-[length:var(--text-display-xl)] font-extrabold leading-[0.93]">
            <span className="animate-rise block" style={{ animationDelay: '90ms' }}>
              Commercial HVAC,
            </span>
            <span className="animate-rise block text-signal" style={{ animationDelay: '180ms' }}>
              built and tested
            </span>
            <span className="animate-rise block" style={{ animationDelay: '270ms' }}>
              before it reaches site.
            </span>
          </h1>

          <p
            className="animate-rise mt-7 max-w-[54ch] text-lg leading-relaxed text-steel md:text-xl"
            style={{ animationDelay: '380ms' }}
          >
            Riser modules, horizontal duct modules, fan skids and IQ Liner systems — prefabricated
            offsite, then delivered sequenced to your programme to improve installation efficiency
            and site coordination.
          </p>

          <div
            className="animate-rise mt-10 flex flex-col gap-3 sm:flex-row sm:items-center"
            style={{ animationDelay: '480ms' }}
          >
            <Button asChild size="lg" className="group">
              <Link href="#review">
                Request a prefabrication review
                <span aria-hidden="true" className="transition-transform duration-200 group-hover:translate-x-1">
                  →
                </span>
              </Link>
            </Button>
            <Button asChild variant="ghost" size="lg">
              <Link href="#capability">See what we prefabricate</Link>
            </Button>
          </div>

          <p className="animate-rise mt-5 rule-label text-steel-dim" style={{ animationDelay: '540ms' }}>
            Send your drawings — we identify the prefabrication scope
          </p>

          {/* Element 5 — social proof, above the fold */}
          <dl
            className="animate-rise mt-14 grid max-w-lg grid-cols-3 gap-6 border-t border-ink-line pt-8"
            style={{ animationDelay: '620ms' }}
          >
            {PROOF.map((stat) => (
              <div key={stat.label}>
                <dt className="sr-only">{stat.label}</dt>
                <dd className="font-display text-5xl font-extrabold leading-none text-chalk">
                  <CountUp to={stat.value} />
                </dd>
                <p className="rule-label mt-2 text-steel-dim">{stat.label}</p>
              </div>
            ))}
          </dl>

          <p className="animate-rise mt-8 text-sm text-steel-dim" style={{ animationDelay: '680ms' }}>
            Powered by{' '}
            <span className="font-medium text-steel">Kavanagh Industries</span>
          </p>
        </div>

        {/* Element 6 lead-in — real project photography, with depth */}
        <div className="lg:col-span-5">
          <figure className="animate-rise relative" style={{ animationDelay: '320ms' }}>
            <div aria-hidden="true" className="absolute inset-0 translate-x-3 translate-y-3 border border-signal/25" />
            <Image
              src="/images/riser-module-delivery.jpeg"
              alt="A completed Modulair X riser module strapped to an oversize flatbed, duct branches capped and tagged, ready for site delivery"
              width={1600}
              height={1200}
              priority
              sizes="(min-width: 1024px) 40vw, 100vw"
              className="relative w-full object-cover shadow-[0_30px_80px_-20px_rgba(0,0,0,0.8)]"
            />
            <figcaption className="rule-label mt-4 text-steel-dim">
              Riser module — assembled, capped and tagged for delivery
            </figcaption>
          </figure>
        </div>
      </div>
    </section>
  )
}
