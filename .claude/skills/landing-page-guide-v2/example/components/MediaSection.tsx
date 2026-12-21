import { Reveal } from '@/components/Reveal'
import { cn } from '@/lib/utils'

/* Element 6. Modulair X supplied one production photograph, used in the hero.
   Rather than fill this section with stock imagery (which the guide forbids),
   each tile is an explicit photography slot naming the shot required. */
const LINES = [
  {
    index: '01',
    name: 'Riser modules',
    body: 'Vertical duct runs assembled as a single structural module, craned and fixed floor to floor.',
    shot: 'Riser module landing on a floor plate, crane chains attached',
    span: 'lg:col-span-2 lg:row-span-2',
    ratio: 'aspect-[4/3] lg:aspect-auto lg:h-full',
  },
  {
    index: '02',
    name: 'Horizontal duct modules',
    body: 'Ceiling-space runs built to the coordinated model and delivered in install sequence.',
    shot: 'Horizontal module being lifted into a ceiling space',
    span: '',
    ratio: 'aspect-[16/10]',
  },
  {
    index: '03',
    name: 'Fan skids',
    body: 'Fan and associated ductwork on one structural frame — a complete mechanical assembly.',
    shot: 'Completed fan skid on the shop floor, three-quarter view',
    span: '',
    ratio: 'aspect-[16/10]',
  },
]

function Slot({ shot, className }: { shot: string; className?: string }) {
  return (
    <div
      className={cn(
        'relative flex items-center justify-center overflow-hidden border border-dashed border-ink-line bg-ink',
        className,
      )}
    >
      <div
        aria-hidden="true"
        className="absolute inset-0 opacity-50"
        style={{
          backgroundImage:
            'linear-gradient(to right, rgb(147 161 176 / 0.08) 1px, transparent 1px), linear-gradient(to bottom, rgb(147 161 176 / 0.08) 1px, transparent 1px)',
          backgroundSize: '24px 24px',
        }}
      />
      <p className="rule-label relative max-w-[28ch] px-6 text-center text-steel-dim">
        <span className="mb-2 block text-signal/70">Photography slot</span>
        {shot}
      </p>
    </div>
  )
}

export function MediaSection() {
  return (
    <section id="capability" className="border-y border-ink-line py-24 lg:py-32">
      <div className="mx-auto max-w-[1280px] px-6">
        <Reveal>
          <div className="max-w-2xl">
            <p className="rule-label text-signal">What we prefabricate</p>
            <h2 className="mt-5 text-[length:var(--text-display-lg)] font-extrabold">
              Four assemblies that take work off your site.
            </h2>
          </div>
        </Reveal>

        {/* Bento — one feature tile plus two supporting, not an equal 3-up */}
        <div className="mt-14 grid gap-5 lg:grid-cols-3 lg:grid-rows-2">
          {LINES.map((line, i) => (
            <Reveal key={line.name} delay={i * 110} className={line.span}>
              <article className="group flex h-full flex-col border border-ink-line bg-ink-raised transition-colors duration-300 hover:border-signal/40">
                <Slot shot={line.shot} className={cn('w-full', line.ratio)} />
                <div className="flex items-start gap-5 p-7">
                  <span className="font-mono text-sm text-signal/60">{line.index}</span>
                  <div>
                    <h3 className="font-display text-xl font-bold tracking-tight">{line.name}</h3>
                    <p className="mt-2 leading-relaxed text-steel">{line.body}</p>
                  </div>
                </div>
              </article>
            </Reveal>
          ))}

          {/* IQ Liner — the differentiator, given its own full-width band */}
          <Reveal delay={330} className="lg:col-span-3">
            <article className="group flex flex-col items-start justify-between gap-6 border border-signal/30 bg-signal/[0.06] p-8 md:flex-row md:items-center">
              <div className="flex items-start gap-5">
                <span className="font-mono text-sm text-signal/60">04</span>
                <div>
                  <h3 className="font-display text-xl font-bold tracking-tight">
                    IQ Liner pre-insulated duct systems
                  </h3>
                  <p className="mt-2 max-w-[62ch] leading-relaxed text-steel">
                    Factory-integrated insulated ductwork — removes external lagging coordination
                    from the site programme entirely.
                  </p>
                </div>
              </div>
              <span className="rule-label shrink-0 border border-signal/40 px-4 py-2 text-signal">
                Modulair X system
              </span>
            </article>
          </Reveal>
        </div>
      </div>
    </section>
  )
}
