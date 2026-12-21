import Link from 'next/link'
import { Separator } from '@/components/ui/separator'

/* Element 11. Contact details and company identifiers are marked TBC rather
   than invented — a wrong ABN or address is a trust failure, not a typo. */
/* Next 16 Cache Components rejects `new Date()` during prerender. Evaluating
   it once at module scope resolves it at build time instead of render time. */
const YEAR = new Date().getFullYear()

const GROUPS = [
  {
    heading: 'Capability',
    links: [
      { href: '/hvac-prefabrication', label: 'HVAC prefabrication' },
      { href: '/fan-skids', label: 'Fan skids' },
      { href: '/iq-liner', label: 'IQ Liner' },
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
      { href: '/what-is-hvac-prefabrication', label: 'What is HVAC prefabrication?' },
      { href: '/prefab-vs-traditional', label: 'Prefab vs traditional' },
      { href: '/resources', label: 'Guides' },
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
    <footer className="bg-ink-raised">
      <div className="mx-auto max-w-[1280px] px-6 py-16 lg:py-20">
        <div className="grid gap-12 lg:grid-cols-12">
          <div className="lg:col-span-4">
            <p className="flex items-baseline gap-px font-display text-2xl font-extrabold tracking-[-0.05em]">
              <span className="text-chalk">MODULAIR</span>
              <span className="text-signal">X</span>
            </p>
            <p className="mt-4 max-w-xs text-sm leading-relaxed text-steel">
              Commercial HVAC prefabrication for Queensland and Northern NSW. Powered by Kavanagh
              Industries.
            </p>
            <address className="mt-6 space-y-1 text-sm not-italic text-steel-dim">
              <p>Address — to be confirmed</p>
              <p>Phone — to be confirmed</p>
              <p>Email — to be confirmed</p>
            </address>
          </div>

          <nav aria-label="Footer" className="grid grid-cols-2 gap-8 sm:grid-cols-4 lg:col-span-8">
            {GROUPS.map((group) => (
              <div key={group.heading}>
                <h3 className="rule-label text-chalk">{group.heading}</h3>
                <ul className="mt-5 space-y-3">
                  {group.links.map((link) => (
                    <li key={link.href}>
                      <Link
                        href={link.href}
                        className="text-sm text-steel transition-colors hover:text-signal"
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

        <Separator className="my-12" />

        <div className="flex flex-col items-center justify-between gap-4 text-sm text-steel-dim sm:flex-row">
          <p>© {YEAR} Modulair X · ABN to be confirmed</p>
          <p className="rule-label">Built in Queensland</p>
        </div>
      </div>
    </footer>
  )
}
