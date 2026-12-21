import type { Metadata, Viewport } from 'next'
import { Archivo, IBM_Plex_Sans, IBM_Plex_Mono } from 'next/font/google'
import './globals.css'

/* Distinctive display + engineering-heritage body/mono.
   Deliberately NOT Inter / Roboto / system-ui. */
const archivo = Archivo({
  subsets: ['latin'],
  weight: ['700', '800'],
  variable: '--font-archivo',
  display: 'swap',
})
const plexSans = IBM_Plex_Sans({
  subsets: ['latin'],
  weight: ['400', '500'],
  variable: '--font-plex-sans',
  display: 'swap',
})
const plexMono = IBM_Plex_Mono({
  subsets: ['latin'],
  weight: ['400', '500'],
  variable: '--font-plex-mono',
  display: 'swap',
})

export const metadata: Metadata = {
  metadataBase: new URL('https://modulairx.com.au'),
  title: {
    default: 'Commercial HVAC Prefabrication Queensland | Modulair X',
    template: '%s | Modulair X',
  },
  description:
    'Prefabricated HVAC riser modules, horizontal duct modules, fan skids and IQ Liner systems built and tested offsite to improve installation efficiency and site coordination on commercial Queensland projects.',
  keywords: [
    'hvac prefabrication',
    'commercial hvac queensland',
    'prefabricated fan skids',
    'riser modules',
    'iq liner',
    'offsite hvac construction',
  ],
  openGraph: {
    type: 'website',
    locale: 'en_AU',
    siteName: 'Modulair X',
    title: 'Commercial HVAC Prefabrication Queensland | Modulair X',
    description:
      'Riser modules, horizontal duct modules, fan skids and IQ Liner systems — built and tested before they reach site.',
  },
  robots: { index: true, follow: true },
}

export const viewport: Viewport = { themeColor: '#0b0e11' }

export default function RootLayout({ children }: { children: React.ReactNode }) {
  return (
    <html lang="en-AU" className={`${archivo.variable} ${plexSans.variable} ${plexMono.variable}`}>
      <body>
        <a
          href="#main"
          className="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:bg-signal focus:px-4 focus:py-2 focus:font-display focus:font-bold focus:text-signal-ink"
        >
          Skip to content
        </a>
        {children}
      </body>
    </html>
  )
}
