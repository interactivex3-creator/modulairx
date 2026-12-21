'use client'

import * as React from 'react'
import * as AccordionPrimitive from '@radix-ui/react-accordion'
import { cn } from '@/lib/utils'

/* Radix carries aria-expanded / aria-controls / keyboard support.
   Never replace the trigger with a div. */
export const Accordion = AccordionPrimitive.Root

export const AccordionItem = React.forwardRef<
  React.ElementRef<typeof AccordionPrimitive.Item>,
  React.ComponentPropsWithoutRef<typeof AccordionPrimitive.Item>
>(({ className, ...props }, ref) => (
  <AccordionPrimitive.Item ref={ref} className={cn('border-b border-ink-line', className)} {...props} />
))
AccordionItem.displayName = 'AccordionItem'

export const AccordionTrigger = React.forwardRef<
  React.ElementRef<typeof AccordionPrimitive.Trigger>,
  React.ComponentPropsWithoutRef<typeof AccordionPrimitive.Trigger>
>(({ className, children, ...props }, ref) => (
  <AccordionPrimitive.Header className="flex">
    <AccordionPrimitive.Trigger
      ref={ref}
      className={cn(
        'group flex flex-1 items-start justify-between gap-6 py-6 text-left',
        'font-display text-lg font-bold tracking-tight text-chalk md:text-xl',
        'transition-colors duration-200 hover:text-signal',
        className,
      )}
      {...props}
    >
      {children}
      {/* Custom plus → minus, rotating. Not a stock chevron. */}
      <span
        aria-hidden="true"
        className="relative mt-1 size-5 shrink-0 text-signal transition-transform duration-300 ease-[cubic-bezier(0.4,0,0.2,1)] group-data-[state=open]:rotate-135"
      >
        <span className="absolute left-0 top-1/2 h-px w-5 -translate-y-1/2 bg-current" />
        <span className="absolute left-1/2 top-0 h-5 w-px -translate-x-1/2 bg-current" />
      </span>
    </AccordionPrimitive.Trigger>
  </AccordionPrimitive.Header>
))
AccordionTrigger.displayName = 'AccordionTrigger'

export const AccordionContent = React.forwardRef<
  React.ElementRef<typeof AccordionPrimitive.Content>,
  React.ComponentPropsWithoutRef<typeof AccordionPrimitive.Content>
>(({ className, children, ...props }, ref) => (
  /* Radix UNMOUNTS collapsed content, which is the accessible behaviour:
     it keeps the a11y tree consistent with aria-expanded="false".
     Do NOT add forceMount to make answers crawlable — that leaves every
     answer exposed as a role="region" while the trigger reports collapsed.
     Crawlability is handled by FAQPage JSON-LD in FAQ.tsx instead. */
  <AccordionPrimitive.Content
    ref={ref}
    className="overflow-hidden data-[state=closed]:animate-[acc-up_260ms_var(--ease-brand)] data-[state=open]:animate-[acc-down_260ms_var(--ease-brand)]"
    {...props}
  >
    <div className={cn('max-w-[60ch] pb-7 pr-10 leading-relaxed text-steel', className)}>{children}</div>
  </AccordionPrimitive.Content>
))
AccordionContent.displayName = 'AccordionContent'
