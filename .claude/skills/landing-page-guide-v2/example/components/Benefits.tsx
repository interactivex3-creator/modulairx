import { Card, CardContent } from '@/components/ui/card'
import { Reveal } from '@/components/Reveal'

/* Element 7 — benefits, not features. Claims kept to the qualitative
   language Modulair X already publishes; no invented percentages. */
const BENEFITS = [
  {
    title: 'Programme risk moves offsite',
    body: 'Fabrication runs in parallel with site works, so mechanical stops being the trade that absorbs every upstream delay.',
  },
  {
    title: 'Coordination happens in the model',
    body: 'Modules are built to the coordinated drawing set, so clashes are resolved before anything is cut.',
  },
  {
    title: 'Fewer trades in the ceiling',
    body: 'Lagging, support and assembly collapse into one delivered module instead of four sequenced site activities.',
  },
  {
    title: 'Testing happens in the shop',
    body: 'Assemblies are completed and checked in controlled conditions rather than at height on a live site.',
  },
  {
    title: 'Delivery matches your sequence',
    body: 'Modules arrive in install order, so site storage and double-handling stay off the critical path.',
  },
]

export function Benefits() {
  return (
    <section id="why" className="py-24 lg:py-32">
      <div className="mx-auto grid max-w-[1280px] gap-14 px-6 lg:grid-cols-12 lg:gap-16">
        {/* Asymmetric 4/8 with a sticky heading — not a 3-column grid */}
        <div className="lg:col-span-4">
          <div className="lg:sticky lg:top-32">
            <Reveal>
              <p className="rule-label text-signal">Why prefabrication</p>
              <h2 className="mt-5 text-[length:var(--text-display-lg)] font-extrabold">
                What changes on your programme.
              </h2>
              <p className="mt-6 max-w-sm leading-relaxed text-steel">
                Not a different scope — a different place to build it, and a different point in the
                programme to carry the risk.
              </p>
            </Reveal>
          </div>
        </div>

        <ul className="space-y-4 lg:col-span-8">
          {BENEFITS.map((benefit, i) => (
            <li key={benefit.title}>
              <Reveal delay={i * 85}>
                <Card className="group transition-all duration-300 hover:-translate-y-1 hover:border-signal/45 hover:shadow-[0_18px_44px_-24px_rgba(0,0,0,0.9)]">
                  <CardContent className="flex items-start gap-6">
                    {/* Numerals in the display font instead of stock line icons */}
                    <span
                      aria-hidden="true"
                      className="font-display text-4xl font-extrabold tabular-nums leading-none text-ink-line transition-colors duration-300 group-hover:text-signal"
                    >
                      {String(i + 1).padStart(2, '0')}
                    </span>
                    <div>
                      <h3 className="font-display text-xl font-bold tracking-tight">{benefit.title}</h3>
                      <p className="mt-2 max-w-[62ch] leading-relaxed text-steel">{benefit.body}</p>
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
