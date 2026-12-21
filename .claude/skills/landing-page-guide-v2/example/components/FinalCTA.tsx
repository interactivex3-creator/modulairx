'use client'

import { useState } from 'react'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'

/* Element 10 — the page's loudest moment. Contrast flips from graphite
   ground to a signal-edged band, and the CTA is larger than the hero's. */
export function FinalCTA() {
  const [status, setStatus] = useState<'idle' | 'sending' | 'done' | 'error'>('idle')

  async function onSubmit(event: React.FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const email = new FormData(event.currentTarget).get('email')
    setStatus('sending')
    try {
      const res = await fetch('/api/review-request', {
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
    <section id="review" className="relative overflow-hidden border-y border-signal/25 py-28 lg:py-40">
      <div
        aria-hidden="true"
        className="pointer-events-none absolute left-1/2 top-0 size-[46rem] -translate-x-1/2 -translate-y-1/2 rounded-full bg-signal/[0.10] blur-[150px]"
      />
      <div
        aria-hidden="true"
        className="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-signal/60 to-transparent"
      />

      <div className="relative mx-auto max-w-[1280px] px-6 text-center">
        <p className="rule-label text-signal">Prefabrication review</p>
        <h2 className="mx-auto mt-6 max-w-4xl text-[length:var(--text-display-xl)] font-extrabold leading-[0.95]">
          Send the drawings.
          <br />
          We&rsquo;ll show you what comes off site.
        </h2>
        <p className="mx-auto mt-7 max-w-xl text-lg leading-relaxed text-steel">
          A Modulair X review identifies the riser, horizontal, skid and IQ Liner scope on your
          project — and what that changes about your install sequence.
        </p>

        {status === 'done' ? (
          <p
            role="status"
            className="mx-auto mt-12 max-w-md border border-signal/40 bg-signal/10 p-6 font-display text-lg font-bold"
          >
            Received. A member of the delivery team will be in touch.
          </p>
        ) : (
          <form onSubmit={onSubmit} className="mx-auto mt-12 flex max-w-xl flex-col gap-3 sm:flex-row">
            <label htmlFor="review-email" className="sr-only">
              Work email address
            </label>
            <Input
              id="review-email"
              name="email"
              type="email"
              required
              autoComplete="email"
              placeholder="you@company.com.au"
              aria-describedby={status === 'error' ? 'review-error' : undefined}
              className="h-16 flex-1"
            />
            <Button type="submit" size="xl" disabled={status === 'sending'}>
              {status === 'sending' ? 'Sending…' : 'Request a review'}
            </Button>
          </form>
        )}

        {status === 'error' && (
          <p id="review-error" role="alert" className="mt-4 text-sm text-signal">
            Something went wrong. Call the office and we&rsquo;ll pick it up directly.
          </p>
        )}

        <ul className="mt-10 flex flex-wrap items-center justify-center gap-x-8 gap-y-3 rule-label text-steel-dim">
          {['No obligation', 'Drawings stay confidential', 'Queensland & Northern NSW'].map((item) => (
            <li key={item} className="flex items-center gap-2">
              <span aria-hidden="true" className="text-signal">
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
