'use client'

import Link from 'next/link'
import { useEffect, useState } from 'react'
import { Button } from '@/components/ui/button'
import { cn } from '@/lib/utils'

const NAV = [
  { href: '#capability', label: 'Capability' },
  { href: '#why', label: 'Why prefab' },
  { href: '#sectors', label: 'Sectors' },
  { href: '#faq', label: 'FAQ' },
]

export function Header() {
  const [scrolled, setScrolled] = useState(false)

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 72)
    onScroll()
    window.addEventListener('scroll', onScroll, { passive: true })
    return () => window.removeEventListener('scroll', onScroll)
  }, [])

  return (
    <header
      className={cn(
        'fixed inset-x-0 top-0 z-50 h-20 border-b transition-colors duration-300',
        scrolled ? 'border-ink-line bg-ink/85 backdrop-blur-md' : 'border-transparent bg-transparent',
      )}
    >
      <div className="mx-auto flex h-full max-w-[1280px] items-center justify-between gap-8 px-6">
        <Link href="/" aria-label="Modulair X — home" className="animate-rise group flex h-11 items-center gap-px">
          <span className="font-display text-2xl font-extrabold tracking-[-0.05em] text-chalk">MODULAIR</span>
          <span className="font-display text-2xl font-extrabold tracking-[-0.05em] text-signal transition-transform duration-300 group-hover:translate-x-0.5">
            X
          </span>
        </Link>

        <nav aria-label="Primary" className="hidden items-center gap-9 lg:flex">
          {NAV.map((item) => (
            <Link
              key={item.href}
              href={item.href}
              className="rule-label text-steel transition-colors hover:text-chalk"
            >
              {item.label}
            </Link>
          ))}
        </nav>

        <Button asChild size="sm" className="hidden sm:inline-flex">
          <Link href="#review">Request a review</Link>
        </Button>
      </div>
    </header>
  )
}
