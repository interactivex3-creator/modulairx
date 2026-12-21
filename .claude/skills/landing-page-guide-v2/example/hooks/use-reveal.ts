'use client'

import { useEffect, useRef, useState } from 'react'

/**
 * Scroll reveal that FAILS OPEN.
 *
 * Content stuck at opacity:0 is a severe failure, so there are three ways in:
 *   1. no IntersectionObserver / reduced motion -> visible immediately
 *   2. the observer fires                       -> visible
 *   3. a geometry fallback on load and on scroll -> visible
 *
 * (3) exists because programmatic or smooth scrolling can outrun the
 * observer's callbacks and leave sections permanently invisible.
 */
export function useReveal<T extends HTMLElement = HTMLDivElement>() {
  const ref = useRef<T>(null)
  const [visible, setVisible] = useState(false)

  useEffect(() => {
    const el = ref.current
    if (!el) return

    if (
      typeof IntersectionObserver === 'undefined' ||
      window.matchMedia('(prefers-reduced-motion: reduce)').matches
    ) {
      setVisible(true)
      return
    }

    let done = false
    const show = () => {
      if (done) return
      done = true
      setVisible(true)
      observer.disconnect()
      window.removeEventListener('scroll', check)
    }

    const check = () => {
      const rect = el.getBoundingClientRect()
      if (rect.top < window.innerHeight * 0.92) show()
    }

    const observer = new IntersectionObserver(
      ([entry]) => entry.isIntersecting && show(),
      { threshold: 0.12, rootMargin: '0px 0px -8% 0px' },
    )
    observer.observe(el)

    window.addEventListener('scroll', check, { passive: true })
    check()

    return () => {
      observer.disconnect()
      window.removeEventListener('scroll', check)
    }
  }, [])

  return { ref, visible }
}
