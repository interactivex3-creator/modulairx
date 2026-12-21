import { Avatar, AvatarFallback } from '@/components/ui/avatar'
import { Card, CardContent } from '@/components/ui/card'
import { Reveal } from '@/components/Reveal'

/* Element 8 — STRUCTURE ONLY.
   Modulair X supplied no attributed customer quotes, and the guide is explicit
   that invented testimonials are a trust and compliance failure. Each card is
   therefore flagged PLACEHOLDER on the face of it and must be replaced with a
   real, attributed quote before this page is published. */
const SECTORS = [
  { sector: 'Data centres', note: 'Riser-led delivery, tight commissioning windows' },
  { sector: 'Hospitals', note: 'Live-site constraints, infection-control staging' },
  { sector: 'Towers', note: 'Repeatable floor plates, crane-time sensitivity' },
  { sector: 'Education', note: 'Fixed holiday shutdown programmes' },
  { sector: 'Retail', note: 'Short fit-out windows, trading-hours access' },
  { sector: 'Industrial', note: 'Large-section duct, heavy plant interfaces' },
]

export function Testimonials() {
  return (
    <section id="sectors" className="border-y border-ink-line py-24 lg:py-32">
      <div className="mx-auto max-w-[1280px] px-6">
        <Reveal>
          <div className="flex flex-wrap items-end justify-between gap-6">
            <div className="max-w-2xl">
              <p className="rule-label text-signal">Where it is used</p>
              <h2 className="mt-5 text-[length:var(--text-display-lg)] font-extrabold">
                Six sectors, one delivery method.
              </h2>
            </div>
            <p className="rule-label max-w-[30ch] border-l-2 border-signal/40 pl-4 text-steel-dim">
              Quotes below are placeholders — replace with attributed client statements before
              publishing
            </p>
          </div>
        </Reveal>

        {/* Staggered masonry via CSS columns — cards do not line up in a rigid grid */}
        <div className="mt-14 gap-5 [column-count:1] md:[column-count:2] lg:[column-count:3]">
          {SECTORS.map((item, i) => (
            <div key={item.sector} className="mb-5 break-inside-avoid">
              <Reveal delay={i * 70}>
                <Card className="group relative overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:border-signal/40">
                  <CardContent>
                    <span
                      aria-hidden="true"
                      className="absolute -top-8 right-3 font-display text-[7rem] leading-none text-signal/[0.07]"
                    >
                      &ldquo;
                    </span>
                    <figure className="relative">
                      <span className="rule-label mb-5 inline-block border border-steel-dim/40 px-2 py-1 text-steel-dim">
                        Placeholder
                      </span>
                      <blockquote className="text-lg leading-relaxed text-chalk/85">
                        Client statement about delivery on a {item.sector.toLowerCase()} project goes
                        here — ideally naming the constraint it removed.
                      </blockquote>
                      <figcaption className="mt-6 flex items-center gap-3 border-t border-ink-line pt-5">
                        <Avatar>
                          <AvatarFallback>--</AvatarFallback>
                        </Avatar>
                        <div className="text-sm">
                          <p className="font-display font-bold text-chalk">Name, Role</p>
                          <p className="text-steel-dim">{item.sector} — {item.note}</p>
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
