import * as React from 'react'
import { cn } from '@/lib/utils'

export const Input = React.forwardRef<HTMLInputElement, React.InputHTMLAttributes<HTMLInputElement>>(
  ({ className, type = 'text', ...props }, ref) => (
    <input
      ref={ref}
      type={type}
      className={cn(
        'w-full border border-ink-line bg-ink/60 px-5 text-base text-chalk',
        'placeholder:text-steel-dim focus:border-signal focus:outline-none',
        'transition-colors duration-200',
        className,
      )}
      {...props}
    />
  ),
)
Input.displayName = 'Input'
