import Link from 'next/link'
import {
  Accordion,
  AccordionContent,
  AccordionItem,
  AccordionTrigger,
} from '@/components/ui/accordion'
import { Reveal } from '@/components/Reveal'

/* Element 9 — objection handling. Answers stay within what Modulair X
   publishes; commercial specifics are marked for the team to confirm. */
const FAQS = [
  {
    q: 'What does prefabrication cost compared with site installation?',
    a: 'Assembly cost and installed cost are different numbers. The comparison that matters is installed cost including site labour, access, lagging and rework. We price per module so you can set it against your own rates. [Confirm commercial wording with the Modulair X team.]',
  },
  {
    q: 'Does this work on a live or constrained site?',
    a: 'That is usually where it pays most. Constrained access, occupied buildings and short shutdown windows all favour moving assembly off site, because the work that remains is lift-and-fix rather than build-in-place.',
  },
  {
    q: 'What do we have to change on our side?',
    a: 'Coordination has to be settled earlier. We build to the coordinated model, so that model needs to be locked ahead of fabrication rather than resolved progressively on site.',
  },
  {
    q: 'How early do you need to be involved?',
    a: 'The earlier the drawings arrive, the more scope can be modularised. A prefabrication review during design or early construction identifies what suits riser modules, horizontal modules, fan skids or IQ Liner.',
  },
  {
    q: 'What is IQ Liner, and when would we specify it?',
    a: 'IQ Liner is factory-integrated insulated ductwork. The insulation is part of the delivered product, which removes external lagging as a separate site activity and the coordination that goes with it.',
  },
  {
    q: 'Where do you deliver?',
    a: 'Commercial projects across Queensland and Northern New South Wales. Delivery is sequenced to your install programme rather than dropped as a single consignment.',
  },
  {
    q: 'Who actually builds the modules?',
    a: 'Modulair X is the prefabrication arm powered by Kavanagh Industries, so fabrication, testing and delivery sit with one mechanical contractor rather than being split across suppliers.',
  },
]

export function FAQ() {
  return (
    <section id="faq" className="py-24 lg:py-32">
      {/* Collapsed answers are unmounted for a11y, so expose the Q&A to
          crawlers here. Generated from the same source array, so the two
          can never drift apart. */}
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
      <div className="mx-auto grid max-w-[1280px] gap-14 px-6 lg:grid-cols-12 lg:gap-16">
        <div className="lg:col-span-4">
          <div className="lg:sticky lg:top-32">
            <Reveal>
              <p className="rule-label text-signal">Questions</p>
              <h2 className="mt-5 text-[length:var(--text-display-lg)] font-extrabold">
                What contractors ask first.
              </h2>
              <p className="mt-6 text-steel">
                Not covered here?{' '}
                <Link
                  href="#review"
                  className="font-medium text-signal underline decoration-signal/40 underline-offset-4 transition-colors hover:decoration-signal"
                >
                  Send us the drawings
                </Link>
                .
              </p>
            </Reveal>
          </div>
        </div>

        <div className="lg:col-span-8">
          <Reveal>
            <Accordion type="single" collapsible className="w-full border-t border-ink-line">
              {FAQS.map((faq, i) => (
                <AccordionItem key={faq.q} value={`item-${i}`}>
                  <AccordionTrigger>{faq.q}</AccordionTrigger>
                  <AccordionContent>{faq.a}</AccordionContent>
                </AccordionItem>
              ))}
            </Accordion>
          </Reveal>
        </div>
      </div>
    </section>
  )
}
