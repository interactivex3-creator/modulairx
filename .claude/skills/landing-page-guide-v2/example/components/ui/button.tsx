import * as React from 'react'
import { Slot } from '@radix-ui/react-slot'
import { cva, type VariantProps } from 'class-variance-authority'
import { cn } from '@/lib/utils'

/* ShadCN Button, heavily customised: square-edged industrial shape language,
   signal-yellow primary, lift + shadow on hover. */
const buttonVariants = cva(
  'inline-flex items-center justify-center gap-2 whitespace-nowrap font-display font-bold tracking-tight transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] disabled:pointer-events-none disabled:opacity-50',
  {
    variants: {
      variant: {
        primary:
          'bg-signal text-signal-ink hover:-translate-y-0.5 hover:shadow-[0_12px_32px_-8px_rgba(251,203,16,0.55)] active:translate-y-0',
        outline:
          'border border-ink-line bg-transparent text-chalk hover:border-signal hover:text-signal',
        ghost: 'bg-transparent text-steel hover:text-chalk',
      },
      size: {
        sm: 'h-11 px-5 text-sm',
        md: 'h-12 px-7 text-base',
        lg: 'h-14 px-9 text-base',
        xl: 'h-16 px-10 text-lg',
      },
    },
    defaultVariants: { variant: 'primary', size: 'md' },
  },
)

export interface ButtonProps
  extends React.ButtonHTMLAttributes<HTMLButtonElement>,
    VariantProps<typeof buttonVariants> {
  asChild?: boolean
}

export const Button = React.forwardRef<HTMLButtonElement, ButtonProps>(
  ({ className, variant, size, asChild = false, ...props }, ref) => {
    const Comp = asChild ? Slot : 'button'
    return <Comp ref={ref} className={cn(buttonVariants({ variant, size }), className)} {...props} />
  },
)
Button.displayName = 'Button'
export { buttonVariants }
