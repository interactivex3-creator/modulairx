import * as React from 'react'
import { cn } from '@/lib/utils'

export function Badge({ className, ...props }: React.HTMLAttributes<HTMLSpanElement>) {
  return (
    <span
      className={cn(
        'rule-label inline-flex items-center gap-2 border border-signal/35 bg-signal/10 px-3 py-1.5 text-signal',
        className,
      )}
      {...props}
    />
  )
}
