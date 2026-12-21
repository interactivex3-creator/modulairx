'use client'

import { useEffect, useState } from 'react'
import { useReveal } from '@/hooks/use-reveal'

export function CountUp({ to, duration = 1200 }: { to: number; duration?: number }) {
  const { ref, visible } = useReveal<HTMLSpanElement>()
  const [value, setValue] = useState(to) // SSR renders the true value

  useEffect(() => {
    if (!visible) return
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return

    let frame = 0
    const start = performance.now()
    const tick = (now: number) => {
      const p = Math.min((now - start) / duration, 1)
      setValue(Math.round(to * (1 - Math.pow(1 - p, 3))))
      if (p < 1) frame = requestAnimationFrame(tick)
    }
    frame = requestAnimationFrame(tick)
    return () => cancelAnimationFrame(frame)
  }, [visible, to, duration])

  return (
    <span ref={ref}>
      <span aria-hidden="true">{value}</span>
      <span className="sr-only">{to}</span>
    </span>
  )
}
