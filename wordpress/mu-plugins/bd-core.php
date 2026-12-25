<?php
/**
 * Plugin Name:  BathroomDeals Core
 * Description:  Design system assets, WooCommerce/Elementor bridge, schema and performance tuning for BathroomDeals.au. Theme-independent so a theme update can never wipe it.
 * Version:      1.0.2
 * Author:       BathroomDeals.au
 * License:      GPL-2.0-or-later
 *
 * INSTALL: upload to /wp-content/mu-plugins/bd-core.php
 *          (create the mu-plugins folder if it does not exist — no activation needed)
 *          and upload global.css to /wp-content/mu-plugins/bd-assets/global.css
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class BD_Core {

	const VER   = '1.0.2';
	const PHONE = '07 4271 4620';
	const EMAIL = 'info@bathroomdeals.au';

	/**
	 * Saved Elementor template IDs — already filled in from the deploy on
	 * 8 Aug 2026. Set any of them to 0 to disable that injection.
	 * If you re-run `py build/deploy.py clean && py build/deploy.py full`
	 * the IDs change; read the new ones from build/.deployed.json.
	 */
	const TPL_TRUST_BAR       = 128;
	const TPL_PDP_REASSURANCE = 129;
	const TPL_CATEGORY_FAQ    = 130;
	const TPL_NEWSLETTER      = 131;

	/**
	 * Interactive 3D viewers, keyed by product ID.
	 *
	 *   product ID => [ file under /3d/, initial finish, initial outlet ]
	 *
	 * Finishes the viewer accepts: stainless, black, gunmetal, brass, bronze.
	 * Pass '' for a model that has no finish option (the wedge wire is
	 * stainless only) and the parameter is left off the URL entirely.
	 * Outlets it accepts: 100 (DN100, 89 mm) or 80 (DN80, 76 mm). Pass '' for
	 * a model with no outlet (tapware) and the parameter is left off the URL.
	 *
	 * The viewer file is uploaded to public_html/3d/ by hand — the Media
	 * Library rejects .html — so it is NOT managed by build/deploy.py. Add a
	 * row here as each new finish goes live; delete a row to remove a viewer.
	 */
	const VIEWER_3D = [
		648 => [ 'neston-square-max-3d.html', 'stainless', '100' ],
		// Square Max in the other four finishes. All variable on Outlet Size,
		// DN100 and DN80 only (the model draws no DN40), so the 4th column
		// stops the viewer offering a size the customer cannot buy.
		987 => [ 'neston-square-max-3d.html', 'black',    '100', '100,80' ], // NSSQM120T34BL
		991 => [ 'neston-square-max-3d.html', 'brass',    '100', '100,80' ], // NSSQM120T34BB
		995 => [ 'neston-square-max-3d.html', 'gunmetal', '100', '100,80' ], // NSSQM120T34GM
		999 => [ 'neston-square-max-3d.html', 'bronze',   '100', '100,80' ], // NSSQM120T34BR
		// Simple product, SKU SQ200WW32DN100 — DN100 only, so the viewer opens
		// on the outlet that is actually for sale rather than the file default.
		// DN100 only: the viewer is told so via the 4th column and shows a plain
		// "DN100 (89 mm)" label instead of a DN100/DN80 toggle.
		647 => [ 'neston-square-wedge-wire-3d.html', '', '100', '100' ],

		// Square Tile Insert range. All variable on Outlet Size only, so the
		// finish is fixed per product (it is in the product name) and the
		// outlet follows the dropdown. DN80 is the landing state: none of
		// these set default_attributes, so WooCommerce opens on "Choose an
		// option" and DN80 is the only variation in stock anywhere.
		// Deliberately excludes the Linear Tile Insert drains (629, 655) —
		// different geometry, this model would misrepresent them.
		651 => [ 'neston-square-tile-insert-3d.html', 'stainless', '80', '100,80,40' ],
		637 => [ 'neston-square-tile-insert-3d.html', 'gunmetal',  '80', '100,80,40' ],
		641 => [ 'neston-square-tile-insert-3d.html', 'black',     '80', '100,80,40' ],
		633 => [ 'neston-square-tile-insert-3d.html', 'brass',     '80', '100,80,40' ],
		// Bronze has no DN40 variation, so the viewer must not offer one.
		632 => [ 'neston-square-tile-insert-3d.html', 'bronze',    '80', '100,80' ],

		// Lucito Gooseneck Sink Mixer — every product with an LUGNSM SKU. All
		// simple, one finish per product, and a tapware model has no outlet,
		// so that column is ''. Finishes this file accepts: brass, stainless,
		// chrome, gunmetal, black.
		// Deliberately excludes the Gooseneck *Pull Out* Sink Mixers
		// (LUGNPOSM) — a different body with a pull-out spray head.
		721 => [ 'lucito-gooseneck-sink-mixer-3d.html', 'stainless', '' ], // LUGNSM-BS
		708 => [ 'lucito-gooseneck-sink-mixer-3d.html', 'chrome',    '' ], // LUGNSM-CH
		712 => [ 'lucito-gooseneck-sink-mixer-3d.html', 'gunmetal',  '' ], // LUGNSM-GM
		710 => [ 'lucito-gooseneck-sink-mixer-3d.html', 'brass',     '' ], // LUGNSM-BB
		738 => [ 'lucito-gooseneck-sink-mixer-3d.html', 'black',     '' ], // LUGNSM-BL
		1058 => [ 'lucito-gooseneck-sink-mixer-3d.html', 'bronze',    '' ], // LUGNSM-BR

		// Arraso Pull Out Gooseneck Sink Mixer, all six finishes. Simple products,
		// one finish each, and a mixer has no outlet option so that column is ''.
		// The viewer's pull-out spray head is the feature to show off here.
		693  => [ 'arraso-pull-out-sink-mixer-3d.html', 'gunmetal',  '' ], // ARGPOSM-GM
		695  => [ 'arraso-pull-out-sink-mixer-3d.html', 'black',     '' ], // ARGPOSM-BL
		696  => [ 'arraso-pull-out-sink-mixer-3d.html', 'brass',     '' ], // ARGPOSM-BB
		698  => [ 'arraso-pull-out-sink-mixer-3d.html', 'chrome',    '' ], // ARGPOSM-CH
		700  => [ 'arraso-pull-out-sink-mixer-3d.html', 'stainless', '' ], // ARGPOSM-BS
		1053 => [ 'arraso-pull-out-sink-mixer-3d.html', 'bronze',    '' ], // ARGPOSM-BR

		// Lucito Pull Out Gooseneck Sink Mixer, five finishes (no black in the
		// range). Same arrangement as the Arraso rows above.
		688  => [ 'lucito-pull-out-sink-mixer-3d.html', 'brass',     '' ], // LUGNPOSM-BB
		646  => [ 'lucito-pull-out-sink-mixer-3d.html', 'gunmetal',  '' ], // LUGNPOSM-GM
		645  => [ 'lucito-pull-out-sink-mixer-3d.html', 'chrome',    '' ], // LUGNPOSM-CH
		666  => [ 'lucito-pull-out-sink-mixer-3d.html', 'stainless', '' ], // LUGNPOSM-BS
		1061 => [ 'lucito-pull-out-sink-mixer-3d.html', 'bronze',    '' ], // LUGNPOSM-BR

		// Lucito Curved Spout Basin Mixer, all six finishes. Not the Tower Curved
		// (667/669), which is a different, taller model.
		704  => [ 'lucito-curved-basin-mixer-3d.html', 'brass',     '' ], // LUCBM-BB
		705  => [ 'lucito-curved-basin-mixer-3d.html', 'gunmetal',  '' ], // LUCBM-GM
		707  => [ 'lucito-curved-basin-mixer-3d.html', 'stainless', '' ], // LUCBM-BS
		728  => [ 'lucito-curved-basin-mixer-3d.html', 'chrome',    '' ], // LUCBM-CH
		719  => [ 'lucito-curved-basin-mixer-3d.html', 'black',     '' ], // LUCBM-BL
		1064 => [ 'lucito-curved-basin-mixer-3d.html', 'bronze',    '' ], // LUCBM-BR

		// Lucito Tower Curved Spout Basin Mixer: the taller model, made in brass,
		// bronze, stainless, gun metal, black and chrome.
		667  => [ 'lucito-tower-basin-mixer-3d.html', 'brass',     '' ], // LUTCBM-BB
		669  => [ 'lucito-tower-basin-mixer-3d.html', 'stainless', '' ], // LUTBM-BS
		1070 => [ 'lucito-tower-basin-mixer-3d.html', 'bronze',    '' ], // LUTCBM-BR
		1075 => [ 'lucito-tower-basin-mixer-3d.html', 'gunmetal',  '' ], // LUTBM-GM
		1076 => [ 'lucito-tower-basin-mixer-3d.html', 'black',     '' ], // LUTBM-BL
		1080 => [ 'lucito-tower-basin-mixer-3d.html', 'chrome',    '' ], // LUTBM-CH

		// Lucito Shower On Rail (1088, 1091, 1092, 1093, 1094, 1096): deliberately NOT
		// mapped. A first viewer was built and removed because the model was not
		// accurate, and a row here for a missing file leaves a broken frame on the page.
		// Add the rows back only together with a viewer that has been approved.

		// Forio 864 single bowl with drainer. Two simple products, one colour
		// each, so the finish is fixed and there is nothing to switch; a sink
		// has no outlet option, so that column is ''. The viewer also accepts
		// the other colour from its own swatches, which is why both products
		// point at the same file.
		// Deliberately excludes the other Forios: the 1160 is a double bowl with
		// drainer and the 350/730/838 are different sizes.
		974 => [ 'forio-864-sink-3d.html', 'black', '' ], // FORSB864BL
		976 => [ 'forio-864-sink-3d.html', 'white', '' ], // FORSB864WH

		// Forio 813 double bowl, matt black and matt white, one simple product
		// each. Built from the factory drawing (DKS3218) with stainless steel
		// basket wastes. The 1160 double bowl with drainer is a different shape.
		927 => [ 'forio-813-double-bowl-sink-3d.html', 'black', '' ], // FORDBS813BL
		948 => [ 'forio-813-double-bowl-sink-3d.html', 'white', '' ], // FORDBS813WH
		1346 => [ 'forio-530-single-bowl-sink-3d.html', 'white', '' ], // FORSBL530WH
		1350 => [ 'forio-530-single-bowl-sink-3d.html', 'black', '' ], // FORSBL530BL

		// Tarnos 450 mirror cabinet, built from the supplier drawing. Single
		// colourway, so no finish; the viewer has its own Open door / Inside buttons.
		1366 => [ 'tarnos-450-shaving-cabinet-3d.html', '', '' ], // TAR450MSCOAK
	];

	public static function init() {
		add_action( 'wp_enqueue_scripts', [ __CLASS__, 'assets' ], 20 );
		add_action( 'wp_head', [ __CLASS__, 'preconnect' ], 1 );
		add_action( 'wp_head', [ __CLASS__, 'schema' ], 20 );
		// Google Merchant Centre reads the product structured data. WooCommerce
		// omits brand and mpn, which fails the "GTIN, or brand + MPN" rule and
		// throws a missing-required-attribute error on every item.
		add_filter( 'woocommerce_structured_data_product', [ __CLASS__, 'product_schema' ], 20, 2 );
		add_action( 'wp_footer', [ __CLASS__, 'render_footer' ], 5 );
		add_action( 'wp_footer', [ __CLASS__, 'reveal_script' ], 30 );

		// The Shop page carries its own Elementor <h1>; WooCommerce's page title
		// would be a second one on the same page.
		add_filter( 'woocommerce_show_page_title', [ __CLASS__, 'hide_shop_title' ] );

		// Elementor -> WooCommerce bridge
		// Warehouse-collection items must read as collection-only everywhere a
		// customer can meet them, not first at checkout. Priority 25 sits after
		// the price and short description but before the add-to-cart button.
		add_action( 'woocommerce_single_product_summary', [ __CLASS__, 'pickup_notice' ], 25 );
		add_action( 'woocommerce_after_shop_loop_item_title', [ __CLASS__, 'pickup_badge' ], 15 );
		add_filter( 'woocommerce_get_item_data', [ __CLASS__, 'pickup_cart_meta' ], 10, 2 );
		add_action( 'woocommerce_after_single_product_summary', [ __CLASS__, 'pdp_reassurance' ], 8 );
		// Prepended to the description rather than stored in it: saving an
		// <iframe> through the REST API strips the tag and leaves the inline
		// script behind as visible body text. See viewer_3d().
		// Priority 11 puts this AFTER wpautop (10): at 9 the markup went
		// through wpautop, which closed the <div> early with a stray </p>
		// and wrapped the <script> in a paragraph.
		add_filter( 'the_content', [ __CLASS__, 'viewer_3d' ], 11 );
		add_action( 'woocommerce_after_shop_loop', [ __CLASS__, 'drain_faq' ], 28 );
		add_action( 'woocommerce_after_shop_loop', [ __CLASS__, 'category_faq' ], 30 );
		add_action( 'woocommerce_before_main_content', [ __CLASS__, 'category_intro' ], 25 );
		add_action( 'blocksy:content:top', [ __CLASS__, 'blog_title' ], 5 );
		add_action( 'woocommerce_before_main_content', [ __CLASS__, 'shop_header' ], 26 );

		// Filter by finish on shop and category pages. Uses WooCommerce's own
		// layered-nav query (?filter_finish=chrome,black) on the global
		// "Finish" attribute, so no widget or sidebar is needed.
		add_action( 'woocommerce_before_shop_loop', [ __CLASS__, 'finish_filter' ], 12 );
		add_filter( 'wp_robots', [ __CLASS__, 'finish_filter_robots' ] );
		add_action( 'wp_head', [ __CLASS__, 'finish_filter_noindex' ], 2 );
		add_action( 'woocommerce_update_product', [ __CLASS__, 'finish_filter_bust' ] );
		add_action( 'woocommerce_new_product', [ __CLASS__, 'finish_filter_bust' ] );

		// Pickup-only products
		add_filter( 'woocommerce_package_rates', [ __CLASS__, 'pickup_only_rates' ], 20, 2 );

		// Transactional email design
		add_filter( 'woocommerce_email_styles', [ __CLASS__, 'email_styles' ], 20, 2 );
		add_action( 'woocommerce_email_before_order_table',
			[ __CLASS__, 'email_next_steps' ], 15, 4 );
		add_action( 'woocommerce_email_after_order_table',
			[ __CLASS__, 'email_after_table' ], 15, 4 );

		// Performance
		add_action( 'wp_enqueue_scripts', [ __CLASS__, 'trim_bloat' ], 99 );
		add_filter( 'wp_lazy_loading_enabled', [ __CLASS__, 'no_lazy_first_image' ], 10, 2 );

		// Load WPForms assets only where a form actually appears. WPForms Lite
		// enqueues sitewide by default, which is ~40KB on every page that has
		// no form on it at all.
		add_filter( 'wpforms_global_assets', [ __CLASS__, 'wpforms_where_needed' ] );

		// SEO plumbing — All in One SEO is the active SEO plugin on this site.
		add_filter( 'aioseo_breadcrumbs_trail', [ __CLASS__, 'breadcrumb_tidy' ] );
		// AIOSEO exposes no REST route for taxonomy terms, so category titles and
		// descriptions are set here rather than typed into 15 edit screens.
		add_filter( 'aioseo_title', [ __CLASS__, 'category_seo_title' ] );
		add_filter( 'aioseo_description', [ __CLASS__, 'category_seo_description' ] );
		add_action( 'template_redirect', [ __CLASS__, 'legacy_redirects' ], 1 );
	}

	/* ------------------------------------------------------------------ assets */

	public static function assets() {
		wp_enqueue_style(
			'bd-fonts',
			'https://fonts.googleapis.com/css2'
				. '?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700'
				. '&family=Inter:wght@400;500;600'
				. '&display=swap',
			[],
			null
		);

		$url = self::ensure_css();
		wp_enqueue_style( 'bd-global', $url, [ 'bd-fonts' ], self::CSS_HASH );
	}

	/**
	 * The design system stylesheet, carried inside this file.
	 *
	 * It is written out to uploads/bd/global.css on load (only when the hash
	 * changes) and enqueued from there, so it stays a cacheable static asset
	 * rather than 58KB inlined into every page response.
	 */
	const CSS_HASH = 'ce163a2d37d4';

	public static function css_body() {
		return <<<'BDCSS'
/* ==========================================================================
   BathroomDeals.au — Global Design System
   Blocksy Free + Elementor Free + WooCommerce
   Load via the mu-plugin (bd-core), NOT via Appearance > Customize > Additional CSS
   (Customizer CSS is inlined on every request and is not cacheable).
   ========================================================================== */

/* --------------------------------------------------------------------------
   1. TOKENS
   -------------------------------------------------------------------------- */
:root {
  /* Brand — "porcelain and brass". Warm neutrals + a single metallic accent
     that echoes the brushed-brass tapware trend without shouting. */
  --bd-ink:        #12232B;  /* primary text, headers, footer, primary button */
  --bd-ink-2:      #1D3540;  /* hover state for ink surfaces */
  --bd-slate:      #4A626E;  /* body copy on light backgrounds */
  --bd-mute:       #6E828C;  /* captions, meta, fine print */
  --bd-line:       #E4E0D9;  /* hairlines, card borders */
  --bd-porcelain:  #F7F5F2;  /* section tint 1 */
  --bd-sand:       #EFEBE4;  /* section tint 2 */
  --bd-white:      #FFFFFF;

  --bd-brass:      #B08D57;  /* accent — CTAs on dark, eyebrows, focus ring */
  --bd-brass-dk:   #96774A;
  --bd-brass-lt:   #F3EBDD;

  --bd-sale:       #B33A2B;  /* sale badges, urgency — terracotta, not fire-engine */
  --bd-success:    #2E6B4F;  /* in stock, confirmations */

  /* Type — Fraunces (high-contrast variable serif) for display, Inter for
     everything functional. The serif/sans split is what pushes the page from
     "clean template" to editorial; Fraunces carries the brand voice and Inter
     stays invisible where it needs to be (forms, prices, specs, nav). */
  --bd-font-head: "Fraunces", "Times New Roman", Georgia, serif;
  --bd-font-body: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
  /* opsz drives the optical size axis; WONK 0 keeps the quirky swashes off,
     SOFT 20 softens the terminals just enough to avoid feeling austere. */
  --bd-wonk: "opsz" 144, "SOFT" 20, "WONK" 0;

  /* Fluid type scale — deliberately wide dynamic range. A big jump between
     display and body is the single strongest "designed, not templated" signal;
     a timid 40→64px hero is what makes a page read as stock. */
  --bd-fs-display: clamp(3rem, 1.9rem + 5.4vw, 6.25rem);      /* 48 → 100 */
  --bd-fs-h1:      clamp(2.5rem, 1.8rem + 3.2vw, 4.25rem);    /* 40 → 68 */
  --bd-fs-h2:      clamp(2rem, 1.5rem + 2.3vw, 3.25rem);      /* 32 → 52 */
  --bd-fs-h3:      clamp(1.25rem, 1.1rem + 0.7vw, 1.5rem);    /* 20 → 24 */
  --bd-fs-h4:      1.125rem;
  --bd-fs-lede:    clamp(1.0625rem, 1rem + 0.3vw, 1.1875rem); /* 17 → 19 */
  --bd-fs-body:    1rem;
  --bd-fs-sm:      0.875rem;
  --bd-fs-xs:      0.75rem;

  --bd-lh-tight: 1.15;
  --bd-lh-head:  1.25;
  --bd-lh-body:  1.7;

  /* Spacing — 8pt base */
  --bd-1: 4px;   --bd-2: 8px;   --bd-3: 12px;  --bd-4: 16px;
  --bd-5: 24px;  --bd-6: 32px;  --bd-7: 48px;  --bd-8: 64px;
  --bd-9: 80px;  --bd-10: 96px; --bd-11: 120px;

  /* Layout */
  --bd-container: 1200px;
  --bd-narrow: 780px;

  /* Radii — near-square. Soft 10-16px corners are the visual signature of
     template-built sites; editorial and luxury retail sit at 0-4px. */
  --bd-r-sm: 2px;
  --bd-r-md: 3px;
  --bd-r-lg: 4px;

  /* Elevation — two levels only. More than that reads cheap. */
  --bd-sh-1: 0 1px 2px rgba(18, 35, 43, .05), 0 1px 3px rgba(18, 35, 43, .04);
  --bd-sh-2: 0 10px 30px rgba(18, 35, 43, .09), 0 2px 6px rgba(18, 35, 43, .05);

  --bd-ease: cubic-bezier(.4, 0, .2, 1);
  --bd-t: .22s var(--bd-ease);

  /* One scrim for every photographic hero — home, shop, About, Contact.
     Defined once so the pages can't drift apart, which they had: shop was
     running ~.75 and the page heroes ~.80 against the homepage's .72. */
  --bd-hero-scrim: linear-gradient(
    100deg,
    rgba(18, 35, 43, .72) 0%,
    rgba(18, 35, 43, .62) 34%,
    rgba(18, 35, 43, .34) 62%,
    rgba(18, 35, 43, .18) 100%);
  /* On a narrow screen the copy sits over the middle of the image rather than
     the darkened left edge, so the gradient rotates and deepens. Carries the
     same 20% reduction as the desktop scrim — that cut was previously applied
     to the desktop token only, which is why mobile looked much darker — plus a
     further 10% off on top of it. */
  --bd-hero-scrim-mobile: linear-gradient(
    180deg,
    rgba(18, 35, 43, .52) 0%,
    rgba(18, 35, 43, .60) 55%,
    rgba(18, 35, 43, .67) 100%);
}

/* --------------------------------------------------------------------------
   2. BASE
   -------------------------------------------------------------------------- */
body {
  font-family: var(--bd-font-body);
  font-size: var(--bd-fs-body);
  line-height: var(--bd-lh-body);
  color: var(--bd-slate);
  -webkit-font-smoothing: antialiased;
  text-rendering: optimizeLegibility;
}

h1, h2, h3, h4, h5, h6,
.bd-h1, .bd-h2, .bd-h3 {
  font-family: var(--bd-font-head);
  color: var(--bd-ink);
  font-weight: 600;
  /* Serifs need far less negative tracking than a geometric sans — over-tighten
     Fraunces and the letterforms collide at display sizes. */
  letter-spacing: -0.015em;
  line-height: 1.08;
  font-variation-settings: var(--bd-wonk);
  text-wrap: balance;
}
h3, h4, h5, h6, .bd-h3 { line-height: 1.2; letter-spacing: -0.01em; }

/* Display sizes get the tightest optical treatment */
.bd-h1 .elementor-heading-title,
.bd-hero-full .bd-h1 .elementor-heading-title {
  letter-spacing: -0.025em;
  line-height: 1.02;
}

/* Accessible focus ring — brass, never removed. */
a:focus-visible,
button:focus-visible,
input:focus-visible,
select:focus-visible,
textarea:focus-visible,
.elementor-button:focus-visible {
  outline: 3px solid var(--bd-brass);
  outline-offset: 2px;
  border-radius: 2px;
}

.bd-visually-hidden {
  position: absolute !important;
  width: 1px; height: 1px;
  padding: 0; margin: -1px;
  overflow: hidden; clip: rect(0 0 0 0);
  white-space: nowrap; border: 0;
}

/* Respect reduced-motion. All our motion is decorative. */
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after {
    animation-duration: .01ms !important;
    transition-duration: .01ms !important;
    scroll-behavior: auto !important;
  }
}

/* --------------------------------------------------------------------------
   3. TYPOGRAPHY BLOCKS
   -------------------------------------------------------------------------- */
.bd-eyebrow .elementor-heading-title,
.bd-eyebrow {
  font-family: var(--bd-font-body);
  font-size: var(--bd-fs-xs);
  font-weight: 600;
  letter-spacing: .14em;
  text-transform: uppercase;
  color: var(--bd-brass);
  margin-bottom: var(--bd-3);
}

.bd-h1 .elementor-heading-title { font-size: var(--bd-fs-h1); }
.bd-hero .bd-h1 .elementor-heading-title { font-size: var(--bd-fs-display); }
.bd-h2 .elementor-heading-title { font-size: var(--bd-fs-h2); }
.bd-h2-sm .elementor-heading-title { font-size: var(--bd-fs-h3); letter-spacing: -0.01em; }

.bd-h1 .elementor-heading-title,
.bd-h2 .elementor-heading-title { margin-bottom: var(--bd-4); }

.bd-lede { font-size: var(--bd-fs-lede); color: var(--bd-slate); max-width: 62ch; }
.bd-lede-lg { font-size: clamp(1.125rem, 1rem + .5vw, 1.3125rem); }
.bd-center .bd-lede, .bd-sechead .bd-lede { margin-inline: auto; }

.bd-prose { max-width: 68ch; }
.bd-prose p { margin-bottom: var(--bd-4); }
.bd-prose strong { color: var(--bd-ink); font-weight: 600; }

.bd-fineprint { font-size: var(--bd-fs-sm); color: var(--bd-mute); }

.bd-center { text-align: center; }
.bd-narrow { max-width: var(--bd-narrow); margin-inline: auto; }
.bd-sechead { max-width: 720px; margin-inline: auto; margin-bottom: var(--bd-7); }

.bd-invert .elementor-heading-title,
.bd-invert, .bd-invert p { color: var(--bd-white); }
.bd-band .bd-lede { color: rgba(255, 255, 255, .82); margin-inline: auto; }

/* In-body links */
.bd-prose a, .bd-lede a, .bd-faq a, .bd-fineprint a {
  color: var(--bd-ink);
  text-decoration: underline;
  text-decoration-thickness: 1px;
  text-underline-offset: 3px;
  transition: color var(--bd-t);
}
.bd-prose a:hover, .bd-lede a:hover, .bd-faq a:hover { color: var(--bd-brass-dk); }

/* --------------------------------------------------------------------------
   4. BUTTONS
   -------------------------------------------------------------------------- */
.bd-btn .elementor-button,
.bd-a {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: var(--bd-2);
  font-family: var(--bd-font-body);
  font-size: var(--bd-fs-body);
  font-weight: 600;
  letter-spacing: .005em;
  line-height: 1;
  padding: 17px 32px;
  min-height: 52px;
  border-radius: var(--bd-r-sm);
  border: 1px solid transparent;
  text-decoration: none;
  transition: background-color var(--bd-t), color var(--bd-t),
              border-color var(--bd-t), transform var(--bd-t), box-shadow var(--bd-t);
  will-change: transform;
}

/* Primary — ink */
.bd-btn-primary .elementor-button,
.bd-a-primary {
  background: var(--bd-ink);
  color: var(--bd-white);
}
.bd-btn-primary .elementor-button:hover,
.bd-a-primary:hover {
  background: var(--bd-ink-2);
  color: var(--bd-white);
  transform: translateY(-2px);
  box-shadow: var(--bd-sh-2);
}

/* Brass — used only on dark bands, one per screen */
.bd-btn-brass .elementor-button {
  background: var(--bd-brass);
  color: var(--bd-ink);
}
.bd-btn-brass .elementor-button:hover {
  background: #C7A470;
  transform: translateY(-2px);
  box-shadow: var(--bd-sh-2);
}

/* Outline — secondary actions */
.bd-btn-outline .elementor-button,
.bd-a-ghost {
  background: transparent;
  color: var(--bd-ink);
  border-color: var(--bd-ink);
}
.bd-btn-outline .elementor-button:hover,
.bd-a-ghost:hover {
  background: var(--bd-ink);
  color: var(--bd-white);
  transform: translateY(-2px);
}

/* Ghost on dark */
.bd-btn-ghost-invert .elementor-button {
  background: transparent;
  color: var(--bd-white);
  border-color: rgba(255, 255, 255, .38);
}
.bd-btn-ghost-invert .elementor-button:hover {
  background: rgba(255, 255, 255, .1);
  border-color: var(--bd-white);
  color: var(--bd-white);
}

/* Text/link button */
.bd-btn-text .elementor-button {
  background: transparent;
  color: var(--bd-ink);
  padding: 8px 0;
  min-height: 0;
  border-radius: 0;
  border-bottom: 1px solid var(--bd-brass);
}
.bd-btn-text .elementor-button:hover { color: var(--bd-brass-dk); }

.bd-btnrow {
  display: flex;
  flex-wrap: wrap;
  gap: var(--bd-3);
  margin: var(--bd-5) 0 var(--bd-6);
}

/* Two Button widgets sitting side by side (hero CTAs) */
.bd-btn-inline { display: inline-block !important; width: auto !important; }
.bd-btn-inline:first-of-type { margin-right: var(--bd-3); }
.bd-hero-full .bd-btn-inline { margin-top: var(--bd-5); margin-bottom: var(--bd-5); }

/* Nudge the arrow on hover — the one animation flourish we allow on buttons */
.bd-btn .elementor-button:hover .elementor-button-icon { transform: translateX(3px); }
.bd-btn .elementor-button-icon { transition: transform var(--bd-t); }

/* --------------------------------------------------------------------------
   5. SECTIONS & LAYOUT
   -------------------------------------------------------------------------- */
.bd-section > .elementor-container { max-width: var(--bd-container); }

/* --- Full-bleed hero -----------------------------------------------------
   The section is stretched to the viewport edge in Elementor, so the image
   spans the full width. We re-centre the inner container here so the copy
   still lines up with every section below it. */
.bd-hero-full {
  position: relative;
  overflow: hidden;
}
/* Scrim: dark on the left where the copy sits, clearing to the right so the
   product photography still reads. Without this the white text fails contrast
   over a light bathroom image. */
.bd-hero-full::before {
  content: "";
  position: absolute;
  inset: 0;
  background: var(--bd-hero-scrim);
  pointer-events: none;
}
.bd-hero-full > .elementor-container {
  position: relative;
  z-index: 1;
  max-width: var(--bd-container);
  margin-inline: auto;
  padding-inline: 24px;
}
.bd-hero-full .bd-hero-copy { max-width: 660px; }
.bd-hero-full .bd-h1 .elementor-heading-title { font-size: var(--bd-fs-display); }
.bd-hero-full .bd-lede { color: rgba(255, 255, 255, .88); }

.bd-hero-copy { align-self: center; }
.bd-hero-media img { border-radius: var(--bd-r-lg); }

/* Tick list reversed out on the hero image */
.bd-ticks-invert .elementor-icon-list-text { color: rgba(255, 255, 255, .92); }
.bd-ticks-invert .elementor-icon-list-icon { color: var(--bd-brass); }

/* Anchor variants used inside the hero's HTML widget */
.bd-a-brass {
  background: var(--bd-brass);
  color: var(--bd-ink);
}
.bd-a-brass:hover {
  background: #C7A470;
  color: var(--bd-ink);
  transform: translateY(-2px);
  box-shadow: var(--bd-sh-2);
}
.bd-a-ghost-invert {
  background: transparent;
  color: var(--bd-white);
  border-color: rgba(255, 255, 255, .45);
}
.bd-a-ghost-invert:hover {
  background: rgba(255, 255, 255, .12);
  border-color: var(--bd-white);
  color: var(--bd-white);
}

.bd-img img {
  border-radius: var(--bd-r-md);
  display: block;
  width: 100%;
  height: auto;
}
.bd-img-round img { border-radius: var(--bd-r-lg); }

.bd-rule .elementor-divider-separator { border-top-color: var(--bd-line); }

/* --------------------------------------------------------------------------
   6. TRUST / VALUE CARDS
   -------------------------------------------------------------------------- */
.bd-trust-card .elementor-icon-box-wrapper { text-align: left; }
.bd-trust-card .elementor-icon-box-icon { margin-bottom: var(--bd-4); }
.bd-trust-card .elementor-icon {
  font-size: 26px;
  color: var(--bd-brass);
  width: 52px; height: 52px;
  display: inline-flex; align-items: center; justify-content: center;
  background: var(--bd-brass-lt);
  border-radius: var(--bd-r-sm);
}
.bd-trust-card .elementor-icon-box-title {
  font-size: var(--bd-fs-h4);
  font-weight: 700;
  color: var(--bd-ink);
  margin-bottom: var(--bd-2);
}
.bd-trust-card .elementor-icon-box-description {
  font-size: var(--bd-fs-sm);
  color: var(--bd-slate);
  line-height: 1.65;
}
.bd-trust-sm .elementor-icon { width: 40px; height: 40px; font-size: 19px; }

.bd-value-card {
  background: var(--bd-white);
  border: 1px solid var(--bd-line);
  border-radius: var(--bd-r-md);
  padding: var(--bd-6);
  height: 100%;
  transition: box-shadow var(--bd-t), transform var(--bd-t);
}
.bd-value-card:hover { box-shadow: var(--bd-sh-2); transform: translateY(-3px); }

.bd-contact-card {
  background: var(--bd-white);
  border: 1px solid var(--bd-line);
  border-radius: var(--bd-r-md);
  padding: var(--bd-6);
  height: 100%;
}

/* --------------------------------------------------------------------------
   7. CATEGORY CARDS
   -------------------------------------------------------------------------- */
/* Four per row, two rows. Wider gutters than Elementor's default so the tiles
   read as separate objects rather than a strip. */
.bd-catgrid .elementor-column { padding-inline: 14px; }
.bd-catgrid > .elementor-container { margin-inline: -14px; }

.bd-cat-card { height: 100%; }
.bd-cat-card .elementor-image-box-wrapper {
  background: var(--bd-white);
  border: 1px solid var(--bd-line);
  border-radius: var(--bd-r-md);
  overflow: hidden;
  height: 100%;
  display: flex;
  flex-direction: column;
  transition: box-shadow var(--bd-t), transform var(--bd-t), border-color var(--bd-t);
}
.bd-cat-card .elementor-image-box-wrapper:hover {
  box-shadow: var(--bd-sh-2);
  transform: translateY(-4px);
  border-color: transparent;
}
.bd-cat-card .elementor-image-box-img { width: 100% !important; margin: 0 !important; }
.bd-cat-card .elementor-image-box-img img {
  width: 100%;
  aspect-ratio: 1 / 1;          /* square tiles */
  object-fit: cover;
  object-position: center;
  border-radius: 0;
  display: block;
  transition: transform .5s var(--bd-ease);
}
.bd-cat-card .elementor-image-box-wrapper:hover .elementor-image-box-img img {
  transform: scale(1.04);
}
.bd-cat-card .elementor-image-box-content {
  padding: var(--bd-5) var(--bd-5) var(--bd-6);
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 6px;
  text-align: left;
}
.bd-cat-card .elementor-image-box-title {
  font-size: 1.125rem;
  line-height: 1.35;
  font-weight: 700;
  color: var(--bd-ink);
  margin: 0;
  /* Narrow columns were breaking titles mid-word ("Bathroo / m Vanities") */
  overflow-wrap: normal;
  word-break: normal;
  hyphens: none;
  text-wrap: balance;
}
.bd-cat-card .elementor-image-box-title a { color: inherit; text-decoration: none; }
.bd-cat-card .elementor-image-box-description {
  font-size: var(--bd-fs-sm);
  line-height: 1.6;
  color: var(--bd-mute);
  margin: 0;
  overflow-wrap: normal;
  word-break: normal;
  hyphens: none;
}

/* --------------------------------------------------------------------------
   8. TICK LISTS
   -------------------------------------------------------------------------- */
.bd-ticks .elementor-icon-list-item { margin-bottom: var(--bd-3); align-items: flex-start; }
.bd-ticks .elementor-icon-list-icon {
  color: var(--bd-success);
  font-size: 13px;
  margin-top: 5px;
}
.bd-ticks .elementor-icon-list-text {
  color: var(--bd-slate);
  font-size: var(--bd-fs-body);
  padding-left: var(--bd-3);
}
.bd-ticks-inline .elementor-icon-list-items {
  display: flex;
  flex-wrap: wrap;
  gap: var(--bd-2) var(--bd-6);
}
.bd-ticks-inline .elementor-icon-list-item { margin-bottom: 0; }
.bd-ticks-inline .elementor-icon-list-text { font-size: var(--bd-fs-sm); }

/* --------------------------------------------------------------------------
   9. BRAND WALL
   -------------------------------------------------------------------------- */
/* Each brand is its own Elementor Button widget so it can be edited, reordered
   or removed in the editor. The column is laid out as a grid here. */
.bd-brandwall-grid > .elementor-widget-wrap,
.bd-brandwall-grid > .elementor-column-wrap > .elementor-widget-wrap {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  gap: var(--bd-3);
  align-content: start;
}
.bd-brandwall-grid .elementor-widget { width: 100%; margin: 0 !important; }

.bd-brandtile .elementor-button {
  width: 100%;
  min-height: 88px;
  padding: var(--bd-4);
  background: var(--bd-white);
  border: 1px solid var(--bd-line);
  border-radius: var(--bd-r-sm);
  font-family: var(--bd-font-head);
  font-size: 1.0625rem;
  font-weight: 600;
  letter-spacing: .04em;
  color: var(--bd-ink);
}
.bd-brandtile .elementor-button:hover {
  background: var(--bd-white);
  color: var(--bd-ink);
  border-color: var(--bd-brass);
  box-shadow: var(--bd-sh-1);
  transform: translateY(-2px);
}

/* --------------------------------------------------------------------------
   10. TESTIMONIALS
   -------------------------------------------------------------------------- */
/* Safety net: equal thirds regardless of how Elementor resolves column widths */
.bd-testgrid > .elementor-container > .elementor-column { width: 33.3333%; }
.bd-testgrid .elementor-column { padding-inline: 14px; }
.bd-testgrid > .elementor-container { margin-inline: -14px; align-items: stretch; }

/* The CARD is the column, so the star rating and the quote share one surface */
.bd-quote-col > .elementor-widget-wrap,
.bd-quote-col > .elementor-column-wrap > .elementor-widget-wrap {
  background: var(--bd-white);
  border: 1px solid var(--bd-line);
  border-radius: var(--bd-r-md);
  padding: var(--bd-6);
  height: 100%;
  align-content: start;
  transition: box-shadow var(--bd-t), transform var(--bd-t);
}
.bd-quote-col:hover > .elementor-widget-wrap,
.bd-quote-col:hover > .elementor-column-wrap > .elementor-widget-wrap {
  box-shadow: var(--bd-sh-2);
  transform: translateY(-3px);
}

.bd-stars { margin-bottom: var(--bd-4) !important; }
.bd-stars .elementor-star-rating {
  font-size: 15px;
  letter-spacing: 3px;
  color: var(--bd-brass);
}
.bd-stars .elementor-star-rating__wrapper { justify-content: flex-start; }
.bd-stars .elementor-star-rating i:before { color: var(--bd-brass); }

.bd-quote .elementor-testimonial-wrapper {
  background: transparent;
  border: 0;
  padding: 0;
}
/* Elementor renders a grey placeholder avatar when the image control is empty.
   A stock face on a real customer review is worse than no face at all. */
.bd-quote .elementor-testimonial-image,
.bd-quote .elementor-testimonial-wrapper .elementor-testimonial-image img { display: none !important; }

.bd-quote .elementor-testimonial-content {
  font-size: 1.0625rem;
  line-height: 1.7;
  color: var(--bd-ink);
  margin-bottom: var(--bd-5);
  /* long words were breaking mid-word in narrow columns */
  overflow-wrap: normal;
  word-break: normal;
  hyphens: none;
}
/* Brass quote mark in place of the avatar */
.bd-quote .elementor-testimonial-content::before {
  content: "“";
  display: block;
  font-family: var(--bd-font-head);
  font-size: 3rem;
  line-height: .7;
  color: var(--bd-brass);
  margin-bottom: var(--bd-3);
}
.bd-quote .elementor-testimonial-meta,
.bd-quote .elementor-testimonial-meta-inner { padding: 0; }
.bd-quote .elementor-testimonial-details { margin: 0; text-align: left; }
.bd-quote .elementor-testimonial-name {
  font-family: var(--bd-font-head);
  font-weight: 700;
  color: var(--bd-ink);
  font-size: var(--bd-fs-body);
  display: block;
}
.bd-quote .elementor-testimonial-job {
  font-size: var(--bd-fs-sm);
  color: var(--bd-mute);
  display: block;
}

/* --------------------------------------------------------------------------
   11. ACCORDION / FAQ
   -------------------------------------------------------------------------- */
.bd-faq .elementor-accordion-item {
  border: 0;
  border-bottom: 1px solid var(--bd-line);
  background: transparent;
}
.bd-faq .elementor-accordion-item:first-child { border-top: 1px solid var(--bd-line); }
.bd-faq .elementor-tab-title {
  padding: var(--bd-5) 0;
  font-family: var(--bd-font-head);
  font-size: 1.0625rem;
  font-weight: 600;
  color: var(--bd-ink);
  background: transparent;
  border: 0;
  transition: color var(--bd-t);
}
.bd-faq .elementor-tab-title:hover { color: var(--bd-brass-dk); }
.bd-faq .elementor-tab-title.elementor-active { color: var(--bd-ink); }
.bd-faq .elementor-accordion-icon { color: var(--bd-brass); font-size: 14px; }
.bd-faq .elementor-tab-content {
  padding: 0 0 var(--bd-5);
  border: 0;
  background: transparent;
  color: var(--bd-slate);
  font-size: var(--bd-fs-body);
  line-height: var(--bd-lh-body);
}
.bd-faq .elementor-tab-content p:last-child { margin-bottom: 0; }

/* --------------------------------------------------------------------------
   12. DARK CTA BAND
   -------------------------------------------------------------------------- */
/* Photo-backed CTA band — the scrim has to be heavy here because the copy is
   centred over the middle of the image, not a darkened edge like the hero. */
.bd-band-photo { position: relative; overflow: hidden; }
.bd-band-photo::before {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, rgba(18, 35, 43, .88) 0%, rgba(18, 35, 43, .93) 100%);
  pointer-events: none;
  z-index: 0;
}
.bd-band-photo > .elementor-container {
  position: relative;
  z-index: 1;
  max-width: var(--bd-container);
  margin-inline: auto;
  padding-inline: 24px;
}

/* Brand tiles: wider crop than the square category tiles so the product reads
   at a smaller size, and centred text since the label is just a brand name. */
.bd-brand-card .elementor-image-box-img img { aspect-ratio: 4 / 3; }
.bd-brand-card .elementor-image-box-content { text-align: center; gap: 2px; }
.bd-brand-card .elementor-image-box-title {
  font-size: 1.0625rem;
  letter-spacing: .04em;
}
.bd-brand-card .elementor-image-box-description {
  font-size: var(--bd-fs-xs);
  letter-spacing: .06em;
  text-transform: uppercase;
  color: var(--bd-brass-dk);
}

/* Supporting image tucked into a text column (FAQ, contact) */
.bd-img-inset { margin-top: var(--bd-6) !important; }
.bd-img-inset img {
  aspect-ratio: 4 / 3;
  object-fit: cover;
  width: 100%;
}

/* The ink ground is also set as an Elementor section background, but Elementor
   paints those from a per-post stylesheet that only regenerates when Elementor
   saves the page — a REST deploy leaves it empty, which rendered white text on
   white. Declaring it here means the band is legible regardless. */
/* Category and blog archive H1 — see BD_Core::category_intro(). */
.bd-cat-title {
  font-family: var(--bd-font-head);
  font-variation-settings: var(--bd-wonk);
  font-size: var(--bd-fs-h1, clamp(2rem, 1.2rem + 2.6vw, 3.25rem));
  line-height: 1.08;
  letter-spacing: -.015em;
  color: var(--bd-ink);
  margin: 0 0 var(--bd-4);
}
.bd-blog-title { margin-bottom: var(--bd-6); }

/* --------------------------------------------------------------------------
   PICKUP-ONLY LABELLING
   Warehouse-collection items have to read as collection-only before the add to
   cart, not first at checkout. Brass rather than red: this is a condition of
   sale, not an error.
   -------------------------------------------------------------------------- */
.bd-pickup-note {
  display: flex;
  gap: var(--bd-3);
  align-items: flex-start;
  margin: var(--bd-5) 0;
  padding: var(--bd-4);
  background: rgba(176, 141, 87, .08);
  border: 1px solid rgba(176, 141, 87, .38);
  border-left: 3px solid var(--bd-brass);
  border-radius: var(--bd-r-sm);
}
.bd-pickup-note__icon { color: var(--bd-brass); font-size: 1.1rem; line-height: 1.4; }
.bd-pickup-note__body {
  font-size: var(--bd-fs-sm);
  line-height: 1.55;
  color: var(--bd-slate);
}
.bd-pickup-note__body strong {
  display: block;
  margin-bottom: 4px;
  font-family: var(--bd-font-body);
  font-weight: 600;
  color: var(--bd-ink);
}
.bd-pickup-note a { color: var(--bd-ink); text-decoration: underline; }

.bd-pickup-badge {
  display: inline-block;
  margin: 0 0 var(--bd-2);
  padding: 3px 8px;
  background: var(--bd-ink);
  color: var(--bd-white, #fff);
  font-family: var(--bd-font-body);
  font-size: 10px;
  font-weight: 600;
  letter-spacing: .08em;
  text-transform: uppercase;
  border-radius: var(--bd-r-sm);
}

/* Cart / checkout line meta */
.woocommerce .cart_item .variation dt,
.woocommerce-checkout-review-order .variation dt { font-weight: 600; }

.bd-band { position: relative; overflow: hidden; background-color: var(--bd-ink); }
.bd-band .elementor-heading-title,
.bd-band .bd-invert { color: var(--bd-white, #fff); }
.bd-band::after {
  /* subtle brass wash, top-right — adds depth without an image request */
  content: "";
  position: absolute;
  inset: 0;
  background: radial-gradient(60% 90% at 85% 0%, rgba(176, 141, 87, .22), transparent 70%);
  pointer-events: none;
}
.bd-band > .elementor-container { position: relative; z-index: 1; }
.bd-band .elementor-widget-button { display: inline-block; margin: var(--bd-2) var(--bd-2) 0; }

/* --------------------------------------------------------------------------
   13. CONTACT LIST / FORMS
   -------------------------------------------------------------------------- */
/* Contact details as an Elementor Icon List widget (editable rows) */
.bd-contactlist { margin-top: var(--bd-5); }
.bd-contactlist .elementor-icon-list-item {
  padding: var(--bd-3) 0;
  border-bottom: 1px solid var(--bd-line);
  font-size: 1.0625rem;
  align-items: center;
}
.bd-contactlist .elementor-icon-list-icon {
  flex: 0 0 36px;
  height: 36px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  background: var(--bd-brass-lt);
  color: var(--bd-brass-dk);
  border-radius: var(--bd-r-sm);
  font-size: 14px;
  margin-right: var(--bd-3);
}
.bd-contactlist .elementor-icon-list-text {
  color: var(--bd-ink);
  font-weight: 600;
  padding-left: 0;
}
.bd-contactlist a:hover .elementor-icon-list-text { color: var(--bd-brass-dk); }

/* Form styling — built for WPForms Lite (active on the site), with generic
   input selectors retained so it degrades gracefully if the form plugin changes.
   Set WPForms > Settings > General > Include Form Styling = "Base styling only"
   so these rules win without an !important arms race. */
.bd-form input[type="text"], .bd-form input[type="email"], .bd-form input[type="tel"],
.bd-form input[type="url"], .bd-form input[type="number"],
.bd-form select, .bd-form textarea,
.bd-form .wpforms-container input[type="text"],
.bd-form .wpforms-container input[type="email"],
.bd-form .wpforms-container input[type="tel"],
.bd-form .wpforms-container select,
.bd-form .wpforms-container textarea,
.bd-form .wpforms-field-medium,
.bd-form .wpforms-field-large {
  width: 100% !important;
  max-width: 100% !important;
  font-family: var(--bd-font-body);
  font-size: var(--bd-fs-body);
  color: var(--bd-ink);
  background: var(--bd-white);
  border: 1px solid var(--bd-line);
  border-radius: var(--bd-r-sm);
  padding: 14px 16px;
  min-height: 52px;
  box-shadow: none;
  transition: border-color var(--bd-t), box-shadow var(--bd-t);
}
.bd-form textarea,
.bd-form .wpforms-container textarea { min-height: 140px; }

.bd-form input:focus, .bd-form select:focus, .bd-form textarea:focus,
.bd-form .wpforms-container input:focus,
.bd-form .wpforms-container select:focus,
.bd-form .wpforms-container textarea:focus {
  border-color: var(--bd-ink);
  box-shadow: 0 0 0 3px rgba(176, 141, 87, .22);
  outline: none;
}

.bd-form label,
.bd-form .wpforms-field-label {
  font-family: var(--bd-font-body) !important;
  font-size: var(--bd-fs-sm) !important;
  font-weight: 600 !important;
  color: var(--bd-ink) !important;
  margin-bottom: var(--bd-2);
  display: block;
}
.bd-form .wpforms-required-label { color: var(--bd-sale); }
.bd-form .wpforms-field-sublabel,
.bd-form .wpforms-field-description {
  font-size: var(--bd-fs-sm);
  color: var(--bd-mute);
  margin-top: var(--bd-2);
}
.bd-form .wpforms-field { padding: 0 0 var(--bd-5) 0; }

/* Validation — never rely on colour alone; WPForms also sets aria-invalid */
.bd-form .wpforms-error {
  border-color: var(--bd-sale) !important;
}
.bd-form label.wpforms-error {
  color: var(--bd-sale) !important;
  font-weight: 500 !important;
  font-size: var(--bd-fs-sm) !important;
  margin-top: var(--bd-2);
}
.bd-form .wpforms-confirmation-container-full {
  background: var(--bd-brass-lt);
  border: 1px solid var(--bd-brass);
  border-radius: var(--bd-r-md);
  padding: var(--bd-5);
  color: var(--bd-ink);
}

.bd-form button[type="submit"],
.bd-form input[type="submit"],
.bd-form .wpforms-submit {
  background: var(--bd-ink) !important;
  color: var(--bd-white) !important;
  font-family: var(--bd-font-body) !important;
  font-weight: 600 !important;
  font-size: var(--bd-fs-body) !important;
  border: 0 !important;
  border-radius: var(--bd-r-sm) !important;
  padding: 17px 32px !important;
  min-height: 52px;
  cursor: pointer;
  transition: background var(--bd-t), transform var(--bd-t);
}
.bd-form button[type="submit"]:hover,
.bd-form .wpforms-submit:hover {
  background: var(--bd-ink-2) !important;
  transform: translateY(-2px);
}

.bd-form-card {
  background: var(--bd-white);
  border: 1px solid var(--bd-line);
  border-radius: var(--bd-r-lg);
  padding: var(--bd-7);
  box-shadow: var(--bd-sh-1);
}

/* Inline newsletter layout — one field + button on a single row */
/* The newsletter form carries a required Name field whose First and Last
   sub-inputs sit in their own nested row, so the field container cannot be a
   simple two-child flex line — that left the Name field as a tall white box
   beside a short email input. Grid gives first / last / email equal tracks. */
/* This form sits in a half-width column, so three inputs on one line is always
   cramped — first/last share a row, email takes its own, button below. Every
   track is minmax(0,1fr): plain 1fr floors at the inputs' min-content width
   and overflows the column. */
.bd-form-inline form {
  display: grid;
  gap: var(--bd-3);
  justify-items: stretch;
}
.bd-form-inline .wpforms-field-container {
  display: grid;
  grid-template-columns: minmax(0, 1fr);
  gap: var(--bd-3);
  align-items: start;
}
.bd-form-inline .wpforms-field {
  padding: 0 !important;
  margin: 0 !important;
  min-width: 0;
}

/* First / last side by side inside the Name field's own row.
   Grid kept placing these on two rows despite two columns and two children —
   flex with nowrap cannot produce a second line, so it holds regardless of
   whatever WPForms placement rule was interfering. */
.bd-form-inline .wpforms-container .wpforms-field-name .wpforms-field-row {
  display: flex !important;
  flex-direction: row !important;
  flex-wrap: nowrap !important;
  gap: var(--bd-2);
  max-width: none;
  padding: 0 !important;
}
.bd-form-inline .wpforms-container .wpforms-field-name .wpforms-field-row-block {
  flex: 1 1 0 !important;
  width: auto !important;
  min-width: 0 !important;
  max-width: none !important;
  padding: 0 !important;
  margin: 0 !important;
  float: none !important;
}

/* These inputs have no placeholders, so the labels cannot simply be hidden —
   that leaves three blank boxes. The redundant "Name" legend goes; the
   sublabels and the Email label move above their inputs as quiet captions. */
/* WPForms ships selectors like
   `.wpforms-container:not(.wpforms-container-full) .wpforms-field-sublabel`
   — three classes, which outranks a two-class selector. Everything below is
   either scoped through .wpforms-container to win on specificity, or marked
   !important where WPForms itself uses a stronger selector still. */
.bd-form-inline .wpforms-container .wpforms-field-name legend.wpforms-field-label,
.bd-form-inline .wpforms-container .wpforms-field-name > .wpforms-field-label {
  position: absolute !important;
  width: 1px !important; height: 1px !important;
  padding: 0 !important; margin: 0 !important; border: 0 !important;
  overflow: hidden !important; clip: rect(0 0 0 0); white-space: nowrap;
}
.bd-form-inline .wpforms-container .wpforms-field-row-block,
.bd-form-inline .wpforms-container .wpforms-field-email {
  display: flex;
  flex-direction: column;
}
.bd-form-inline .wpforms-container .wpforms-field-row-block .wpforms-field-sublabel,
.bd-form-inline .wpforms-container .wpforms-field-email > .wpforms-field-label { order: -1; }
.bd-form-inline .wpforms-container .wpforms-field-sublabel,
.bd-form-inline .wpforms-container .wpforms-field-email > .wpforms-field-label {
  font-family: var(--bd-font-body) !important;
  font-size: 11px !important;
  font-style: normal !important;
  font-weight: 600 !important;
  letter-spacing: .08em;
  text-transform: uppercase;
  color: var(--bd-slate, #4A626E) !important;
  min-width: 0 !important;
  margin: 0 0 6px !important;
  padding: 0 !important;
}
.bd-form-inline .wpforms-required-label { display: none !important; }

/* Nothing inside this form should paint its own panel — the white box behind
   the name field came from a fieldset background, not from the inputs. */
.bd-form-inline .wpforms-container .wpforms-field,
.bd-form-inline .wpforms-container .wpforms-field-row,
.bd-form-inline .wpforms-container .wpforms-field-row-block {
  background: transparent !important;
  border: 0 !important;
  box-shadow: none !important;
}
.bd-form-inline .wpforms-container .wpforms-field input[type="text"],
.bd-form-inline .wpforms-container .wpforms-field input[type="email"] {
  width: 100% !important;
  max-width: none !important;
  min-width: 0 !important;
}
.bd-form-inline .wpforms-submit-container {
  padding-top: 0 !important;
  margin: 0 !important;
  justify-self: start;
}

@media (max-width: 767px) {
  /* Stacked first/last reads better than two 130px boxes on a phone */
  .bd-form-inline .wpforms-field-name .wpforms-field-row { grid-template-columns: minmax(0, 1fr); }
  .bd-form-inline .wpforms-submit-container { justify-self: stretch; }
  .bd-form-inline .wpforms-submit-container .wpforms-submit { width: 100%; }
}

/* --------------------------------------------------------------------------
   14. TABLES
   -------------------------------------------------------------------------- */
.bd-tablewrap { overflow-x: auto; -webkit-overflow-scrolling: touch; margin-bottom: var(--bd-4); }
.bd-table { width: 100%; border-collapse: collapse; min-width: 560px; font-size: var(--bd-fs-body); }
.bd-table th, .bd-table td {
  text-align: left;
  padding: var(--bd-4);
  border-bottom: 1px solid var(--bd-line);
}
.bd-table thead th {
  font-family: var(--bd-font-head);
  font-size: var(--bd-fs-sm);
  font-weight: 700;
  color: var(--bd-ink);
  text-transform: uppercase;
  letter-spacing: .06em;
  background: var(--bd-porcelain);
  border-bottom: 2px solid var(--bd-ink);
}
.bd-table tbody tr:nth-child(even) { background: rgba(247, 245, 242, .55); }
.bd-table td:first-child { font-weight: 600; color: var(--bd-ink); }

/* --------------------------------------------------------------------------
   15. WOOCOMMERCE
   Elementor Free ships no Woo widgets, so shop / category / cart / checkout /
   product pages use native Woo templates. Everything below styles those.
   -------------------------------------------------------------------------- */
.woocommerce ul.products {
  display: grid !important;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: var(--bd-5);
  margin: 0;
}
.woocommerce ul.products::before,
.woocommerce ul.products::after { display: none !important; }
.woocommerce ul.products li.product {
  width: 100% !important;
  margin: 0 !important;
  float: none !important;
  background: var(--bd-white);
  border: 1px solid var(--bd-line);
  border-radius: var(--bd-r-md);
  overflow: hidden;
  display: flex;
  flex-direction: column;
  text-align: left;
  transition: box-shadow var(--bd-t), transform var(--bd-t);
}
.woocommerce ul.products li.product:hover {
  box-shadow: var(--bd-sh-2);
  transform: translateY(-4px);
}
.woocommerce ul.products li.product a img {
  margin: 0;
  width: 100%;
  aspect-ratio: 1 / 1;
  object-fit: cover;
  border-radius: 0;
}
.woocommerce ul.products li.product .woocommerce-loop-product__title {
  font-family: var(--bd-font-head);
  font-size: var(--bd-fs-body) !important;
  font-weight: 600;
  color: var(--bd-ink);
  line-height: 1.4;
  padding: var(--bd-4) var(--bd-4) var(--bd-2) !important;
}
.woocommerce ul.products li.product .price {
  font-family: var(--bd-font-body);
  font-variant-numeric: tabular-nums;
  font-size: 1.125rem;
  font-weight: 600;
  color: var(--bd-ink);
  padding: 0 var(--bd-4) var(--bd-4);
  margin-top: auto;
}
.woocommerce ul.products li.product .price del {
  color: var(--bd-mute);
  font-weight: 400;
  font-size: var(--bd-fs-sm);
  margin-right: var(--bd-2);
}
.woocommerce ul.products li.product .price ins {
  color: var(--bd-sale);
  text-decoration: none;
}
.woocommerce ul.products li.product .button {
  margin: 0 var(--bd-4) var(--bd-4);
  background: var(--bd-ink);
  color: var(--bd-white);
  font-family: var(--bd-font-body);
  font-weight: 600;
  font-size: var(--bd-fs-sm);
  border-radius: var(--bd-r-sm);
  padding: 13px 20px;
  min-height: 46px;
  text-align: center;
  transition: background var(--bd-t);
}
.woocommerce ul.products li.product .button:hover { background: var(--bd-brass); color: var(--bd-ink); }

/* Sale badge */
.woocommerce span.onsale {
  background: var(--bd-sale);
  color: var(--bd-white);
  font-family: var(--bd-font-body);
  font-size: var(--bd-fs-xs);
  font-weight: 700;
  letter-spacing: .06em;
  text-transform: uppercase;
  border-radius: var(--bd-r-sm);
  min-height: 0;
  min-width: 0;
  line-height: 1;
  padding: 7px 11px;
  top: var(--bd-3);
  left: var(--bd-3);
  right: auto;
  margin: 0;
}

/* Single product */
.woocommerce div.product .product_title {
  font-size: var(--bd-fs-h2);
  margin-bottom: var(--bd-3);
}
/* Single product price — same reasoning as the grid. 28px is closer to a size
   Fraunces handles, but a price is a number to read, not a headline to admire,
   and matching the grid keeps them consistent. */
.woocommerce div.product p.price,
.woocommerce div.product span.price {
  font-family: var(--bd-font-body);
  font-variation-settings: normal;
  font-variant-numeric: tabular-nums;
  font-feature-settings: "tnum" 1;
  font-size: 1.75rem;
  font-weight: 600;
  letter-spacing: -0.015em;
  color: var(--bd-ink);
}
.woocommerce div.product p.price ins { color: var(--bd-sale); text-decoration: none; }
.woocommerce div.product form.cart .button,
.woocommerce div.product .single_add_to_cart_button {
  background: var(--bd-ink);
  color: var(--bd-white);
  font-weight: 600;
  font-size: 1.0625rem;
  border-radius: var(--bd-r-sm);
  padding: 17px 36px;
  min-height: 56px;
  transition: background var(--bd-t), transform var(--bd-t);
}
.woocommerce div.product form.cart .button:hover { background: var(--bd-ink-2); transform: translateY(-2px); }
.woocommerce div.product .stock.in-stock { color: var(--bd-success); font-weight: 600; }
.woocommerce div.product .stock.out-of-stock { color: var(--bd-sale); font-weight: 600; }

.woocommerce div.product .woocommerce-tabs ul.tabs { padding: 0; border-bottom: 1px solid var(--bd-line); }
.woocommerce div.product .woocommerce-tabs ul.tabs::before { display: none; }
.woocommerce div.product .woocommerce-tabs ul.tabs li {
  background: transparent;
  border: 0;
  border-radius: 0;
  margin: 0 var(--bd-6) 0 0;
  padding: 0;
}
.woocommerce div.product .woocommerce-tabs ul.tabs li::before,
.woocommerce div.product .woocommerce-tabs ul.tabs li::after { display: none; }
.woocommerce div.product .woocommerce-tabs ul.tabs li a {
  font-family: var(--bd-font-head);
  font-weight: 600;
  color: var(--bd-mute);
  padding: var(--bd-4) 0;
  border-bottom: 2px solid transparent;
}
.woocommerce div.product .woocommerce-tabs ul.tabs li.active a {
  color: var(--bd-ink);
  border-bottom-color: var(--bd-brass);
}

/* Breadcrumbs */
.woocommerce .woocommerce-breadcrumb {
  font-size: var(--bd-fs-sm);
  color: var(--bd-mute);
  margin-bottom: var(--bd-5);
}
.woocommerce .woocommerce-breadcrumb a { color: var(--bd-slate); }

/* Cart / checkout buttons inherit the primary style */
.woocommerce .checkout-button,
.woocommerce #place_order,
.woocommerce button.button.alt {
  background: var(--bd-ink) !important;
  color: var(--bd-white) !important;
  border-radius: var(--bd-r-sm) !important;
  font-weight: 600 !important;
  min-height: 54px;
}
.woocommerce .checkout-button:hover,
.woocommerce #place_order:hover { background: var(--bd-ink-2) !important; }

/* Category archive intro copy — injected by the mu-plugin */
.bd-cat-intro { max-width: 68ch; margin-bottom: var(--bd-6); }
.bd-cat-intro h1 { margin-bottom: var(--bd-3); }

/* --------------------------------------------------------------------------
   16. HEADER / FOOTER (Blocksy Free)
   -------------------------------------------------------------------------- */
.bd-topbar {
  font-size: var(--bd-fs-sm);
  letter-spacing: .01em;
}
.bd-topbar a { color: inherit; text-decoration: none; }

/* Sticky header shadow only once scrolled — Blocksy adds .ct-sticky-active */
[data-sticky] .ct-header [data-row="middle"] { transition: box-shadow var(--bd-t); }

/* --- Site footer ---------------------------------------------------------
   Blocksy's own footer is hidden (not unhooked) so nothing breaks if the
   Elementor template is ever removed — you'd get the theme footer back. */
.ct-footer { display: none !important; }

.bd-sitefooter {
  display: block;
  background: var(--bd-ink);
  color: rgba(255, 255, 255, .72);
  position: relative;
}
.bd-sitefooter .bd-ft > .elementor-container {
  max-width: var(--bd-container);
  margin-inline: auto;
  padding-inline: 24px;
}
.bd-sitefooter p,
.bd-sitefooter li { color: rgba(255, 255, 255, .72); }
.bd-sitefooter a { color: rgba(255, 255, 255, .78); text-decoration: none; }
.bd-sitefooter a:hover { color: var(--bd-white); }

/* Band 1 — the statement. Oversized contact detail is the whole idea here:
   a phone number at 14px in a footer is a phone number nobody rings. */
.bd-ft-statement-band { border-top: 1px solid rgba(255, 255, 255, .1); }
.bd-ft-statement .elementor-heading-title {
  font-size: clamp(2.25rem, 1.6rem + 2.8vw, 3.75rem);
  color: var(--bd-white);
  line-height: 1.04;
  letter-spacing: -0.02em;
}
.bd-ft-contact { margin-bottom: var(--bd-6); }
.bd-ft-contact .elementor-icon-list-item {
  border-bottom: 1px solid rgba(255, 255, 255, .12);
  padding: var(--bd-4) 0;
  align-items: center;
}
.bd-ft-contact .elementor-icon-list-icon { color: var(--bd-brass); font-size: 15px; margin-right: var(--bd-3); }
.bd-ft-contact .elementor-icon-list-text {
  /* Phone number: the display serif's old-style numerals sit at uneven heights
     and read poorly on the dark footer, so use the body sans with lining,
     evenly spaced figures. */
  font-family: var(--bd-font-body);
  font-variant-numeric: lining-nums tabular-nums;
  font-feature-settings: "lnum" 1, "tnum" 1;
  font-size: clamp(1.375rem, 1.1rem + 1vw, 1.875rem);
  font-weight: 600;
  color: var(--bd-white);
  letter-spacing: 0.02em;
  transition: color var(--bd-t);
}
.bd-ft-contact a:hover .elementor-icon-list-text { color: var(--bd-brass); }

/* Band 2 — link grid */
.bd-ft-links-band { border-top: 1px solid rgba(255, 255, 255, .1); padding-top: var(--bd-8) !important; }
.bd-ft-logo { margin-bottom: var(--bd-5) !important; }
.bd-ft-logo img {
  width: 220px;
  max-width: 70%;
  height: auto;
  border-radius: 0;
  display: block;
}
@media (max-width: 767px) {
  .bd-ft-logo img { width: 180px; }
}

/* retained for any legacy typographic wordmark */
.bd-ft-brand .elementor-heading-title {
  font-family: var(--bd-font-head);
  font-variation-settings: var(--bd-wonk);
  font-size: 1.375rem;
  color: var(--bd-white);
  margin-bottom: var(--bd-3);
}
.bd-ft-blurb p { font-size: var(--bd-fs-sm); line-height: 1.7; max-width: 34ch; }
.bd-ft-meta { margin-top: var(--bd-5); }
.bd-ft-meta .elementor-icon-list-item { margin-bottom: var(--bd-2); font-size: var(--bd-fs-sm); }
.bd-ft-meta .elementor-icon-list-icon { color: var(--bd-brass); font-size: 12px; }

.bd-ft-head .elementor-heading-title {
  font-family: var(--bd-font-body);
  font-size: var(--bd-fs-xs);
  font-weight: 600;
  letter-spacing: .16em;
  text-transform: uppercase;
  color: rgba(255, 255, 255, .45);
  margin-bottom: var(--bd-5);
}
.bd-ft-links .elementor-icon-list-item { margin-bottom: 0; }
.bd-ft-links .elementor-icon-list-item a {
  padding: 7px 0;
  display: flex;
  align-items: center;
}
.bd-ft-links .elementor-icon-list-icon {
  color: var(--bd-brass);
  font-size: 10px;
  opacity: 0;
  margin-right: 0;
  width: 0;
  transition: opacity var(--bd-t), width var(--bd-t), margin var(--bd-t);
}
/* The chevron slides in on hover rather than sitting there permanently —
   keeps the list clean at rest and gives the row a reason to respond. */
.bd-ft-links .elementor-icon-list-item:hover .elementor-icon-list-icon {
  opacity: 1;
  width: 10px;
  margin-right: 8px;
}
.bd-ft-links .elementor-icon-list-text {
  font-size: .9375rem;
  transition: color var(--bd-t);
}

.bd-ft-social { margin-top: var(--bd-5); }
.bd-ft-social .elementor-social-icon {
  background: transparent;
  border: 1px solid rgba(255, 255, 255, .2);
  border-radius: var(--bd-r-sm);
  width: 42px; height: 42px;
  font-size: 15px;
  color: rgba(255, 255, 255, .8);
  transition: all var(--bd-t);
}
.bd-ft-social .elementor-social-icon:hover {
  background: var(--bd-brass);
  border-color: var(--bd-brass);
  color: var(--bd-ink);
  transform: translateY(-2px);
}

/* Band 3 — legal */
.bd-ft-base { border-top: 1px solid rgba(255, 255, 255, .1); padding-top: var(--bd-6) !important; }
.bd-ft-legal p { font-size: var(--bd-fs-sm); color: rgba(255, 255, 255, .5); margin: 0; }
.bd-ft-pay ul.bd-paywall { justify-content: flex-end; }
.bd-ft-pay { margin: 0; }

@media (max-width: 767px) {
  .bd-ft-statement-band, .bd-ft-links-band { padding-top: var(--bd-7) !important; }
  .bd-ft-contact .elementor-icon-list-text { font-size: 1.25rem; }
  .bd-ft-pay ul.bd-paywall { justify-content: flex-start; margin-top: var(--bd-4); }
  .bd-ft-head .elementor-heading-title { margin-top: var(--bd-6); margin-bottom: var(--bd-3); }
}

.bd-paywall {
  display: flex; flex-wrap: wrap; gap: var(--bd-2);
  list-style: none; margin: 0; padding: 0;
}
.bd-paywall li {
  background: rgba(255, 255, 255, .1);
  border-radius: 4px;
  padding: 6px 10px;
  font-size: var(--bd-fs-xs);
  letter-spacing: .04em;
  color: rgba(255, 255, 255, .8);
}

/* --------------------------------------------------------------------------
   17. RESPONSIVE
   Breakpoints match Elementor's defaults so editor preview == front end.
   -------------------------------------------------------------------------- */
@media (max-width: 1024px) {
  .woocommerce ul.products { grid-template-columns: repeat(3, minmax(0, 1fr)); }
  .bd-sechead { margin-bottom: var(--bd-6); }

  /* Tablet: 2 per row rather than 4 cramped ones */
  .bd-catgrid > .elementor-container > .elementor-column { width: 50%; }
  .bd-catgrid .elementor-column { padding-inline: 10px; margin-bottom: 20px; }
  .bd-catgrid > .elementor-container { margin-inline: -10px; }

  /* Three testimonials never fit legibly on a tablet — stack them */
  .bd-testgrid > .elementor-container > .elementor-column { width: 100%; }
  .bd-testgrid .elementor-column { margin-bottom: 20px; }
}

@media (max-width: 767px) {
  :root { --bd-container: 100%; }

  .woocommerce ul.products { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: var(--bd-3); }
  .woocommerce ul.products li.product .woocommerce-loop-product__title { font-size: var(--bd-fs-sm) !important; }
  .woocommerce ul.products li.product .button { font-size: var(--bd-fs-xs); padding: 12px 14px; }

  /* Full-bleed hero: strengthen the scrim, since on a narrow screen the copy
     sits over the middle of the image rather than the darkened left edge. */
  .bd-hero-full::before { background: var(--bd-hero-scrim-mobile); }
  .bd-hero-full > .elementor-container { padding-inline: 20px; }
  .bd-hero-full .bd-hero-copy { max-width: 100%; }

  /* Legacy split hero (still used if the hero is reverted to two columns) */
  .bd-hero:not(.bd-hero-full) > .elementor-container { flex-direction: column-reverse; }
  .bd-hero-media { margin-bottom: var(--bd-6); }

  /* Full-width tap targets — a 48px minimum everywhere */
  .bd-btnrow { flex-direction: column; }
  .bd-btnrow .bd-a { width: 100%; }
  .bd-btn .elementor-button { width: 100%; }
  .bd-band .elementor-widget-button { display: block; margin: var(--bd-2) 0 0; }

  .bd-form-card { padding: var(--bd-5); }
  .bd-value-card { padding: var(--bd-5); }
  .bd-brandwall { grid-template-columns: repeat(2, 1fr); }

  .bd-ticks-inline .elementor-icon-list-items { flex-direction: column; gap: var(--bd-2); }

  /* Category grid: 2-up on mobile rather than 1-up — more of the range visible
     above the fold, which measurably shortens the path to a category. */
  .bd-catgrid > .elementor-container > .elementor-column { width: 50%; }
  .bd-catgrid .elementor-column { padding-inline: 6px; }
  .bd-catgrid > .elementor-container { margin-inline: -6px; }
  .bd-cat-card .elementor-image-box-content { padding: var(--bd-4); gap: 2px; }
  .bd-cat-card .elementor-image-box-title { font-size: 1rem; }
  .bd-cat-card .elementor-image-box-description { display: none; }
}

@media (max-width: 480px) {
  .bd-brandwall { grid-template-columns: 1fr 1fr; }
  .bd-table { min-width: 480px; }
}

/* ==========================================================================
   19. EDITORIAL LAYER
   The difference between "clean template" and "designed". Kept as one block so
   the whole treatment can be reverted by deleting it.
   ========================================================================== */

/* --- 19.1 Section heads: asymmetric, not centred ------------------------- */
/* Centred headings read as safe. An editorial page anchors left and leaves the
   right side open — the whitespace becomes deliberate rather than leftover. */
.bd-sechead,
.bd-sechead.bd-center {
  text-align: left;
  max-width: 30ch;
  margin-inline: 0;
  margin-bottom: var(--bd-9);
}
.bd-sechead .bd-lede,
.bd-center .bd-sechead .bd-lede { margin-inline: 0; max-width: 46ch; }
.bd-sechead .bd-h2 .elementor-heading-title { font-size: var(--bd-fs-h2); }

/* Testimonial head: heading left, lifestyle shot right. .bd-sechead caps at
   30ch so the heading keeps its narrow editorial measure inside the column
   while the photograph fills the space that was previously empty. */
.bd-tests > .elementor-container { align-items: center; }
.bd-tests .bd-sechead { margin-bottom: 0; }
.bd-tests-img .elementor-widget-image img {
  width: 100%;
  aspect-ratio: 4 / 3;
  object-fit: cover;
  display: block;
}

@media (max-width: 767px) {
  .bd-tests-img { margin-top: var(--bd-6); }
  .bd-tests-img .elementor-widget-image img { aspect-ratio: 16 / 10; }
}

/* Hairline rule above the eyebrow — a small, cheap editorial signal */
.bd-eyebrow { position: relative; padding-top: var(--bd-4); }
.bd-eyebrow::before {
  content: "";
  position: absolute;
  top: 0; left: 0;
  width: 48px; height: 1px;
  background: var(--bd-brass);
}
.bd-center:not(.bd-sechead) .bd-eyebrow::before,
.bd-band .bd-eyebrow::before { left: 50%; transform: translateX(-50%); }

/* --- 19.2 Borderless cards ---------------------------------------------- */
/* Boxed cards on tinted panels are the clearest page-builder tell. Remove the
   borders and let the photography and spacing do the work. */
.bd-cat-card .elementor-image-box-wrapper,
.bd-brand-card .elementor-image-box-wrapper {
  background: transparent;
  border: 0;
  border-radius: 0;
  overflow: visible;
}
.bd-cat-card .elementor-image-box-wrapper:hover,
.bd-brand-card .elementor-image-box-wrapper:hover {
  box-shadow: none;
  transform: none;
}
.bd-cat-card .elementor-image-box-img {
  overflow: hidden;
  border-radius: var(--bd-r-lg);
  background: var(--bd-sand);
}
/* Portrait crop — taller images read as editorial, square reads as catalogue */
.bd-cat-card .elementor-image-box-img img { aspect-ratio: 4 / 5; }
.bd-brand-card .elementor-image-box-img img { aspect-ratio: 3 / 4; }
.bd-cat-card .elementor-image-box-wrapper:hover .elementor-image-box-img img {
  transform: scale(1.06);
}
.bd-cat-card .elementor-image-box-content {
  padding: var(--bd-5) 0 0;
  text-align: left;
}
.bd-brand-card .elementor-image-box-content { text-align: left; }
.bd-cat-card .elementor-image-box-title { font-size: 1.25rem; font-weight: 600; }

/* Underline that draws in on hover — replaces the card border as the affordance */
.bd-cat-card .elementor-image-box-title { display: inline-block; }
.bd-cat-card .elementor-image-box-title a { position: relative; }
.bd-cat-card .elementor-image-box-title a::after {
  content: "";
  position: absolute;
  left: 0; bottom: -4px;
  width: 100%; height: 1px;
  background: var(--bd-brass);
  transform: scaleX(0);
  transform-origin: left;
  transition: transform .4s var(--bd-ease);
}
.bd-cat-card .elementor-image-box-wrapper:hover .elementor-image-box-title a::after {
  transform: scaleX(1);
}

/* Value / trust / testimonial cards: hairline top rule instead of a full box */
.bd-value-card,
.bd-contact-card {
  background: transparent;
  border: 0;
  border-top: 1px solid var(--bd-line);
  border-radius: 0;
  padding: var(--bd-6) 0 0;
}
.bd-value-card:hover { box-shadow: none; transform: none; }
.bd-quote-col > .elementor-widget-wrap,
.bd-quote-col > .elementor-column-wrap > .elementor-widget-wrap {
  background: transparent;
  border: 0;
  border-top: 1px solid var(--bd-line);
  border-radius: 0;
  padding: var(--bd-6) 0 0;
}
.bd-quote-col:hover > .elementor-widget-wrap,
.bd-quote-col:hover > .elementor-column-wrap > .elementor-widget-wrap {
  box-shadow: none;
  transform: none;
}
.bd-quote .elementor-testimonial-content {
  font-family: var(--bd-font-head);
  font-size: clamp(1.125rem, 1rem + .5vw, 1.375rem);
  line-height: 1.45;
  font-variation-settings: var(--bd-wonk);
}
.bd-quote .elementor-testimonial-content::before { display: none; }

/* Trust bar: drop the tinted chips, use the icon at size on open ground */
.bd-trust-card .elementor-icon {
  background: transparent;
  width: auto; height: auto;
  font-size: 28px;
  color: var(--bd-brass);
}

/* --- 19.3 Images -------------------------------------------------------- */
.bd-img img, .bd-img-round img { border-radius: var(--bd-r-lg); }
.bd-why .bd-img img { aspect-ratio: 4 / 5; object-fit: cover; }

/* --- 19.4 Scroll reveal -------------------------------------------------- */
/* Staggered rise-and-fade. Driven by IntersectionObserver in bd-core.php,
   which adds .bd-in when the section enters the viewport. */
.bd-reveal > .elementor-container > .elementor-column {
  opacity: 0;
  transform: translateY(24px);
  transition: opacity .7s var(--bd-ease), transform .7s var(--bd-ease);
}
.bd-reveal.bd-in > .elementor-container > .elementor-column { opacity: 1; transform: none; }
.bd-reveal.bd-in > .elementor-container > .elementor-column:nth-child(2) { transition-delay: .08s; }
.bd-reveal.bd-in > .elementor-container > .elementor-column:nth-child(3) { transition-delay: .16s; }
.bd-reveal.bd-in > .elementor-container > .elementor-column:nth-child(4) { transition-delay: .24s; }

@media (prefers-reduced-motion: reduce) {
  .bd-reveal > .elementor-container > .elementor-column {
    opacity: 1 !important;
    transform: none !important;
  }
}

/* --- 19.7 WooCommerce archive: editorial storefront ----------------------
   Overrides §15's bordered-card treatment to match the rest of the site.
   Cards lose their boxes, images go portrait, and Add to cart reveals on
   hover on desktop while staying permanently visible on touch — where a
   hover-only control would simply be unreachable. */

/* --- Full-bleed banner ---------------------------------------------------
   Elementor's "stretch section" needs the theme to declare a stretch target,
   which Blocksy doesn't do inside the WooCommerce content wrapper. This is the
   reliable escape: 100vw, pulled back by half the difference on each side. */
/* Full-bleed escape from WooCommerce's content wrapper.
   `margin-left: calc(50% - 50vw)` assumes the element's containing block is
   centred in the viewport — inside the Woo wrapper it isn't, so the section
   stayed pinned to the 1200px container. The 50% + translateX(-50%) pair
   makes no such assumption: it centres on the element's own midpoint. */
.woocommerce .bd-shopbannersec,
.bd-shopbannersec,
.bd-fullbleed {
  width: 100vw !important;
  max-width: 100vw !important;
  margin-left: 50% !important;
  margin-right: 0 !important;
  transform: translateX(-50%);
}
/* The hero image is a background on the SECTION, set here rather than through
   an Image widget or Elementor's background control.
   - An Image widget needed absolute positioning to sit behind the copy, and
     Elementor's own widget CSS kept winning the offsets.
   - Elementor's background control writes to the per-post CSS file, which only
     regenerates when Elementor saves the page — impossible for the WooCommerce
     shop archive, which can't be opened in the editor.
   Setting it here is deterministic: one file, under our control, always applied. */
.bd-shopbannersec {
  position: relative;
  overflow: hidden;
  min-height: clamp(360px, 46vw, 620px);
  display: flex;
  align-items: center;
  background-image: url("/wp-content/uploads/2026/08/bathroom-deals-header.png");
  background-size: cover;
  background-position: center center;
  background-repeat: no-repeat;
  background-color: var(--bd-ink);
}
.bd-shopbannersec > .elementor-container { position: relative; z-index: 2; }
/* Scrim. Two layers on purpose: a directional gradient that keeps the right
   side of the photograph visible, over a flat ink wash that raises the
   contrast floor everywhere. A gradient alone left the tail of each line of
   copy sitting on near-white tile — legible in a mockup, not on a real screen.
   In the text zone this puts white on roughly #1B2C34, comfortably past 7:1. */
.bd-shopbannersec::after {
  content: "";
  position: absolute;
  inset: 0;
  z-index: 1;
  background: var(--bd-hero-scrim);
  pointer-events: none;
}
/* Text shadow does the contrast work the scrim no longer has to. It darkens
   only the pixels immediately behind the glyphs, so the photograph stays
   visible while the type keeps its contrast ratio. */
.bd-shopbannersec .elementor-heading-title,
.bd-shopbannersec .bd-lede p,
.bd-shopbannersec .elementor-icon-list-text,
.bd-hero-full .elementor-heading-title,
.bd-hero-full .bd-lede p,
.bd-hero-full .elementor-icon-list-text {
  text-shadow: 0 1px 12px rgba(10, 20, 26, .55), 0 1px 3px rgba(10, 20, 26, .4);
}
.bd-shopbannersec .bd-shop-hero { max-width: 680px; }

@media (max-width: 767px) {
  .bd-shopbannersec { min-height: 340px; }
  .bd-shopbannersec .bd-shop-hero { max-width: 100%; }
  .bd-shopbannersec::after { background: var(--bd-hero-scrim-mobile); }
}

/* --- In-post product figures --------------------------------------------
   Article images are live product shots linked back to the product. The duo
   variant sits two finishes side by side where the copy invites a comparison,
   which is the whole point of a finishes guide. */
.bd-post-figure { margin: var(--bd-6) 0; }
.bd-post-figure img {
  width: 100%;
  height: auto;
  display: block;
  background: var(--bd-porcelain);
  border-radius: var(--bd-r-md);
}
.bd-post-figure figcaption {
  margin-top: var(--bd-3);
  font-family: var(--bd-font-body);
  font-size: var(--bd-fs-sm);
  line-height: 1.5;
  color: var(--bd-slate);
  text-align: left;
}
.bd-post-duo {
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
  gap: var(--bd-4);
}
.bd-post-duo figcaption { grid-column: 1 / -1; }

@media (max-width: 600px) {
  .bd-post-duo { grid-template-columns: minmax(0, 1fr); }
}

/* --- Blog reading width on desktop --------------------------------------
   Blocksy renders single posts in .ct-container-full: no max-width and no
   horizontal padding, so at 1280px the body copy started at left:0 and ran
   1152px per line. That is flush to the viewport edge and roughly twice the
   comfortable measure. Constrain to ~72ch and centre it. */
@media (min-width: 768px) {
  .single-post .ct-container-full,
  .single .ct-container-full {
    padding-left: var(--bd-5) !important;
    padding-right: var(--bd-5) !important;
    box-sizing: border-box;
  }
  .single-post .entry-content,
  .single .entry-content {
    max-width: 72ch;
    margin-inline: auto;
  }
  /* Images may break the measure — they read better a little wider than text */
  .single-post .entry-content > figure,
  .single-post .entry-content > .wp-block-image,
  .single .entry-content > figure,
  .single .entry-content > .wp-block-image {
    max-width: min(88ch, 100%);
    margin-inline: auto;
  }
}

/* --- Blog reading width on mobile ---------------------------------------
   Blocksy leaves .entry-content at zero horizontal padding on small screens,
   so body copy sat flush against the left edge with a 45px gap on the right —
   asymmetric and genuinely hard to read. Symmetrical 20px gutters, matching
   the section padding used everywhere else on the site. */
@media (max-width: 767px) {
  /* Blocksy is using .ct-container-full here (no gutters at all), and the
     imported posts still carry Squarespace <figure class="sqs-block-image-figure">
     wrappers around their paragraphs — so pad at both levels. */
  .single-post .ct-container-full,
  .single .ct-container-full,
  .entry-content,
  .single-post .entry-content,
  article .entry-content,
  .post-type-archive .entry-content {
    padding-left: 20px !important;
    padding-right: 20px !important;
    width: auto !important;
    max-width: 100% !important;
    box-sizing: border-box;
  }
  /* don't double-pad when both wrappers match */
  .single-post .ct-container-full .entry-content {
    padding-left: 0 !important;
    padding-right: 0 !important;
  }
  .entry-content .sqs-block-image-figure,
  .entry-content figure { margin-left: 0; margin-right: 0; }
  .entry-content > * { max-width: 100%; }
  /* Full-bleed images inside a post read better than 20px-inset ones */
  .entry-content > figure,
  .entry-content > .wp-block-image {
    margin-left: -20px;
    margin-right: -20px;
    max-width: calc(100% + 40px);
  }
  .entry-content > figure img,
  .entry-content > .wp-block-image img { border-radius: 0; width: 100%; }

  /* Post titles and meta need the same gutter */
  .single-post .entry-header,
  .single-post .entry-title,
  .single-post .entry-meta { padding-inline: 20px; }
}

/* --- Blog post meta ------------------------------------------------------
   Hide the author byline. A single-author trade store gains nothing from
   "by admin" on every buying guide, and it invites the question of who wrote
   it rather than answering it. Date and reading time stay — those help.
   Cleaner still: Customize > Blog Posts / Single Post > Post Meta, and remove
   the Author element there so it never renders. */
/* Blocksy emits BOTH .meta-author (outer) and .ct-meta-element-author (inner);
   hiding only the inner one left an empty inline-block and its separator. */
.meta-author,
.ct-meta-element-author,
.entry-meta .meta-author,
.entry-meta .ct-meta-author,
.ct-meta-elements .ct-meta-element-author,
.ct-post-meta .ct-meta-element-author { display: none !important; }
/* separators that would otherwise dangle where the author used to be */
.meta-author + .ct-meta-divider,
.ct-meta-element-author + .ct-meta-divider,
.entry-meta .meta-author + span[class*="divider"] { display: none !important; }

/* --- Photographic page heroes (About, Contact) ---------------------------
   Same reasoning as the shop banner: the image is set here, not through
   Elementor's background control, so it renders on deploy without anyone
   opening the page in the editor. */
.bd-pagehero-photo {
  position: relative;
  overflow: hidden;
  min-height: clamp(320px, 38vw, 500px);
  display: flex;
  align-items: center;
  background-size: cover;
  background-position: center center;
  background-repeat: no-repeat;
  background-color: var(--bd-ink);
  width: 100vw !important;
  max-width: 100vw !important;
  margin-left: 50% !important;
  margin-right: 0 !important;
  transform: translateX(-50%);
}
.bd-pagehero-photo::after {
  content: "";
  position: absolute;
  inset: 0;
  z-index: 1;
  background: var(--bd-hero-scrim);
  pointer-events: none;
}
.bd-pagehero-photo > .elementor-container {
  position: relative;
  z-index: 2;
  max-width: var(--bd-container);
  margin-inline: auto;
  padding-inline: 24px;
}
.bd-ph-copy { max-width: 660px; }
.bd-pagehero-photo .elementor-heading-title,
.bd-pagehero-photo .bd-lede p {
  text-shadow: 0 1px 12px rgba(10, 20, 26, .5), 0 1px 3px rgba(10, 20, 26, .38);
}
.bd-ph-about { background-image: url("/wp-content/uploads/2026/08/tarnos-900-wall-hung-oak-vanity-with-solid-surface-top-bathroom-with-lucito-tower-basin-mixer-brushed-brass.png"); }
.bd-ph-contact { background-image: url("/wp-content/uploads/2026/08/lucito-wall-mixer-brushed-brass-in-shower.png"); }

/* Full-width image band between content blocks */
.bd-wideband-sec {
  width: 100vw !important;
  max-width: 100vw !important;
  margin-left: 50% !important;
  margin-right: 0 !important;
  transform: translateX(-50%);
  line-height: 0;
}
.bd-wideband { margin: 0 !important; }
.bd-wideband img {
  width: 100%;
  height: clamp(220px, 30vw, 420px);
  object-fit: cover;
  object-position: center;
  border-radius: 0;
  display: block;
}
@media (max-width: 767px) {
  .bd-pagehero-photo { min-height: 300px; }
  .bd-ph-copy { max-width: 100%; }
  .bd-pagehero-photo::after { background: var(--bd-hero-scrim-mobile); }
  .bd-wideband img { height: 200px; }
}

/* Blocksy prints its own page title on the shop archive; the Elementor header
   already supplies the <h1>, so hide the theme's — on the SHOP archive only.
   Category archives still need the theme title as their H1. */
body.post-type-archive-product .ct-page-title,
body.post-type-archive-product .page-header,
body.post-type-archive-product .hero-section { display: none !important; }

/* Shop / category header */
.woocommerce .bd-cat-intro,
.woocommerce-products-header {
  max-width: 62ch;
  margin-bottom: var(--bd-8);
}
.woocommerce-products-header__title,
.woocommerce .page-title {
  font-size: var(--bd-fs-h1) !important;
  letter-spacing: -0.025em;
  line-height: 1.05;
  margin-bottom: var(--bd-4);
}

/* Result count + sorting: a hairline utility bar, not form furniture */
.woocommerce .woocommerce-result-count,
.woocommerce .woocommerce-ordering select {
  font-family: var(--bd-font-body);
  font-size: var(--bd-fs-xs);
  letter-spacing: .1em;
  text-transform: uppercase;
  color: var(--bd-mute);
}
.woocommerce .woocommerce-ordering select {
  border: 0;
  border-bottom: 1px solid var(--bd-line);
  border-radius: 0;
  background: transparent;
  padding: 8px 24px 8px 0;
  min-height: 0;
  color: var(--bd-ink);
  cursor: pointer;
}
.woocommerce .woocommerce-result-count,
.woocommerce .woocommerce-ordering {
  margin-bottom: var(--bd-6);
  padding-bottom: var(--bd-4);
}

/* Grid */
.woocommerce ul.products { gap: var(--bd-7) var(--bd-5); }
.woocommerce ul.products li.product {
  background: transparent;
  border: 0;
  border-radius: 0;
  overflow: visible;
  position: relative;
}
.woocommerce ul.products li.product:hover {
  box-shadow: none;
  transform: none;
}
/* Square crop. Product photography here is mostly packshots on white — a 4:5
   portrait frame added dead space above and below the object rather than
   showing more of it, which portrait crops only earn on lifestyle imagery. */
/* Blocksy wraps each archive image in <a class="ct-media-container"> and drives
   the crop from a --ratio custom property on that wrapper (4/3 by default).
   Restyling the <img> alone never worked, because the wrapper was setting the
   box the image had to fit. Override the wrapper, then the image. */
.woocommerce ul.products li.product .ct-media-container,
.woocommerce ul.products li.product a.ct-media-container {
  --ratio: 1/1;
  aspect-ratio: 1 / 1 !important;
  height: auto !important;
  display: block;
  overflow: hidden;
  border-radius: var(--bd-r-lg);
  background: var(--bd-porcelain);
}
.woocommerce ul.products li.product .ct-media-container img,
.woocommerce ul.products li.product a img,
.woocommerce ul.products li.product img {
  aspect-ratio: 1 / 1 !important;
  width: 100% !important;
  height: 100% !important;
  border-radius: var(--bd-r-lg);
  background: var(--bd-porcelain);
  object-fit: cover;
  transition: transform .6s var(--bd-ease);
}
/* image needs its own clipping wrapper now the card has no overflow:hidden */
.woocommerce ul.products li.product > a:first-of-type {
  display: block;
  overflow: hidden;
  border-radius: var(--bd-r-lg);
}
.woocommerce ul.products li.product:hover a img { transform: scale(1.05); }

.woocommerce ul.products li.product .woocommerce-loop-product__title {
  font-family: var(--bd-font-body) !important;
  font-size: 1rem !important;
  font-weight: 500;
  line-height: 1.45;
  color: var(--bd-ink);
  padding: var(--bd-4) 0 var(--bd-1) !important;
  overflow-wrap: normal;
  word-break: normal;
}
/* Prices are set in Inter, not Fraunces.
   Fraunces carries opsz 144 — its display optical size, drawn with thin strokes
   and tight apertures for headline use. At 18px that makes figures genuinely
   hard to read, which is the worst place on a shop page to lose legibility.
   Inter's numerals are unambiguous small, and tabular-nums gives every digit
   the same width so prices align down the grid instead of sitting ragged. */
.woocommerce ul.products li.product .price {
  font-family: var(--bd-font-body);
  font-variation-settings: normal;
  font-variant-numeric: tabular-nums;
  font-feature-settings: "tnum" 1;
  font-size: 1.125rem;
  font-weight: 600;
  padding: 0;
  letter-spacing: -0.005em;
}
.woocommerce ul.products li.product .price del {
  font-size: .875rem;
  opacity: .55;
  font-variant-numeric: tabular-nums;
}

/* Add to cart: revealed on hover, reserved space so nothing jumps */
.woocommerce ul.products li.product .button {
  margin: var(--bd-3) 0 0;
  background: transparent;
  color: var(--bd-ink);
  border: 1px solid var(--bd-ink);
  border-radius: var(--bd-r-sm);
  font-size: .8125rem;
  letter-spacing: .06em;
  text-transform: uppercase;
  padding: 12px 18px;
  min-height: 44px;
  opacity: 0;
  transform: translateY(4px);
  transition: opacity var(--bd-t), transform var(--bd-t),
              background var(--bd-t), color var(--bd-t);
}
.woocommerce ul.products li.product:hover .button,
.woocommerce ul.products li.product .button:focus-visible {
  opacity: 1;
  transform: none;
}
.woocommerce ul.products li.product .button:hover {
  background: var(--bd-ink);
  color: var(--bd-white);
}

/* Sale badge — small, quiet, top-left over the image */
.woocommerce span.onsale {
  background: var(--bd-white);
  color: var(--bd-sale);
  border: 1px solid var(--bd-line);
  font-size: 10px;
  letter-spacing: .12em;
  padding: 6px 10px;
  border-radius: var(--bd-r-sm);
  top: var(--bd-3);
  left: var(--bd-3);
  z-index: 2;
}

/* Pagination */
.woocommerce nav.woocommerce-pagination ul { border: 0; margin-top: var(--bd-8); gap: 4px; display: flex; }
.woocommerce nav.woocommerce-pagination ul li { border: 0; }
.woocommerce nav.woocommerce-pagination ul li a,
.woocommerce nav.woocommerce-pagination ul li span {
  min-width: 44px; min-height: 44px;
  display: inline-flex; align-items: center; justify-content: center;
  border: 1px solid transparent;
  border-radius: var(--bd-r-sm);
  font-size: .9375rem;
  color: var(--bd-slate);
}
.woocommerce nav.woocommerce-pagination ul li span.current {
  background: var(--bd-ink);
  color: var(--bd-white);
}
.woocommerce nav.woocommerce-pagination ul li a:hover { border-color: var(--bd-ink); color: var(--bd-ink); }

/* Touch: no hover, so the button must always be visible */
@media (hover: none), (max-width: 767px) {
  .woocommerce ul.products li.product .button { opacity: 1; transform: none; }
}
@media (max-width: 767px) {
  .woocommerce ul.products { gap: var(--bd-6) var(--bd-3); }
  .woocommerce ul.products li.product .woocommerce-loop-product__title { font-size: .875rem !important; }
  .woocommerce ul.products li.product .price { font-size: 1rem; }
}

/* --- 19.8 Reversed tick lists -------------------------------------------
   §8 sets .bd-ticks text to --bd-slate and, being later in the file, was
   beating the .bd-ticks-invert rule declared back in §5 — so the ticks on the
   photographic heroes rendered mid-grey on a dark image. Restated here, after
   both, where it wins on order rather than on an !important. */
.bd-ticks-invert .elementor-icon-list-text,
.bd-hero-full .bd-ticks .elementor-icon-list-text,
.bd-shopbannersec .bd-ticks .elementor-icon-list-text {
  color: rgba(255, 255, 255, .94);
}
.bd-ticks-invert .elementor-icon-list-icon,
.bd-hero-full .bd-ticks .elementor-icon-list-icon,
.bd-shopbannersec .bd-ticks .elementor-icon-list-icon {
  color: var(--bd-brass);
}

/* --- 19.5 Buttons: squarer, wider tracking ------------------------------ */
.bd-btn .elementor-button, .bd-a {
  border-radius: var(--bd-r-sm);
  letter-spacing: .02em;
  font-size: .9375rem;
}
.bd-btn-text .elementor-button { letter-spacing: .06em; text-transform: uppercase; font-size: .8125rem; }

/* --- 19.6 Mobile ---------------------------------------------------------*/
@media (max-width: 767px) {
  .bd-sechead, .bd-sechead.bd-center { max-width: 100%; margin-bottom: var(--bd-7); }
  .bd-cat-card .elementor-image-box-img img { aspect-ratio: 1 / 1; }
  .bd-cat-card .elementor-image-box-content { padding-top: var(--bd-3); }
  .bd-cat-card .elementor-image-box-title { font-size: 1rem; }
}

/* --------------------------------------------------------------------------
   20. PRINT — invoices/quotes get printed more than you'd think
   -------------------------------------------------------------------------- */
@media print {
  .ct-header, .ct-footer, .bd-band, .bd-newsletter, .bd-form { display: none !important; }
  body { color: #000; font-size: 11pt; }
}

/* --- Interactive 3D product viewer --------------------------------------
   Injected above the product description by BD_Core::viewer_3d(). The height
   is fixed rather than an aspect-ratio because the viewer's own controls are
   pinned to the bottom of its viewport: too short and the swatch row crowds
   the model. 560 desktop / 460 mobile keeps the grate comfortably in frame. */
.bd-viewer-3d { margin: 0 0 var(--bd-6); }
.bd-viewer-3d iframe {
  display: block;
  width: 100%;
  height: 560px;
  border: 0;
  border-radius: var(--bd-r-md);
  background: var(--bd-porcelain);
}
.bd-viewer-3d__hint {
  margin: var(--bd-2) 0 0;
  font-size: var(--bd-fs-sm);
  color: var(--bd-mute);
}
@media (max-width: 600px) {
  .bd-viewer-3d iframe { height: 460px; }
}

BDCSS;
	}

	/** Write the stylesheet to uploads/bd/ when the bundled hash changes. */
	public static function ensure_css() {
		$up   = wp_upload_dir();
		$dir  = trailingslashit( $up['basedir'] ) . 'bd';
		$file = $dir . '/global.css';

		if ( get_option( 'bd_css_hash' ) === self::CSS_HASH && file_exists( $file ) ) {
			return trailingslashit( $up['baseurl'] ) . 'bd/global.css';
		}
		if ( ! file_exists( $dir ) ) {
			wp_mkdir_p( $dir );
		}
		if ( file_put_contents( $file, self::css_body() ) !== false ) {
			update_option( 'bd_css_hash', self::CSS_HASH );
		}
		return trailingslashit( $up['baseurl'] ) . 'bd/global.css';
	}

	public static function preconnect() {
		echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
		echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	}

	/**
	 * Staggered scroll reveal. Adds .bd-reveal to every top-level section, then
	 * .bd-in as it enters the viewport; the animation itself lives in
	 * global.css §19.4 so it can be tuned without touching PHP.
	 *
	 * Deliberately tiny and inline — a scroll-animation plugin would cost
	 * 40-80KB for the same four lines of behaviour.
	 */
	public static function reveal_script() {
		?>
<script>
(function () {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
  var els = document.querySelectorAll('.elementor-top-section.bd-section');
  if (!els.length || !('IntersectionObserver' in window)) { return; }

  // Never hide the first screenful — animating the LCP element in is a
  // measurable LCP regression and looks broken on a fast connection.
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (e.isIntersecting) { e.target.classList.add('bd-in'); io.unobserve(e.target); }
    });
  }, { rootMargin: '0px 0px -12% 0px', threshold: 0.05 });

  els.forEach(function (el, i) {
    if (i < 2 || el.getBoundingClientRect().top < window.innerHeight) {
      el.classList.add('bd-reveal', 'bd-in');
      return;
    }
    el.classList.add('bd-reveal');
    io.observe(el);
  });
})();
</script>
		<?php
	}

	/* --------------------------------------------------- Elementor <-> Woo bridge */

	private static function tpl( $id ) {
		if ( ! $id || ! did_action( 'elementor/loaded' ) ) {
			return;
		}
		echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( (int) $id );
	}

	/**
	 * Resolve a saved Elementor template by slug rather than a hardcoded ID, so
	 * redeploying the templates can never leave a stale reference behind.
	 */
	private static function tpl_by_slug( $slug ) {
		$cached = wp_cache_get( 'bd_tpl_' . $slug, 'bd' );
		if ( false !== $cached ) {
			return (int) $cached;
		}
		$ids = get_posts( [
			'post_type'        => 'elementor_library',
			'name'             => $slug,
			'post_status'      => 'publish',
			'posts_per_page'   => 1,
			'fields'           => 'ids',
			'suppress_filters' => false,
		] );
		$id = $ids ? (int) $ids[0] : 0;
		wp_cache_set( 'bd_tpl_' . $slug, $id, 'bd', HOUR_IN_SECONDS );
		return $id;
	}

	/**
	 * Site footer, rendered from the "BD Footer" Elementor template on every
	 * page. Blocksy's own footer is hidden in global.css rather than unhooked,
	 * so nothing breaks if this template is ever deleted.
	 */
	public static function render_footer() {
		$id = self::tpl_by_slug( 'bd-block-footer' );
		if ( ! $id ) {
			return;
		}
		echo '<footer class="bd-sitefooter" role="contentinfo">';
		self::tpl( $id );
		echo '</footer>';
	}

	public static function hide_shop_title( $show ) {
		return ( function_exists( 'is_shop' ) && is_shop() ) ? false : $show;
	}

	/**
	 * Render the Shop page's Elementor layout above the product loop.
	 *
	 * WooCommerce prints the shop page's raw post_content via
	 * woocommerce_product_archive_description(), which bypasses Elementor
	 * entirely — builder content lives in post meta, so it never appears.
	 * Rendering it explicitly here is the only way to get a designed shop
	 * header without Elementor Pro's theme builder.
	 *
	 * Page 1 only: repeating a hero above page 2, 3, 4… of a paginated archive
	 * pushes the products below the fold for no benefit.
	 */
	public static function shop_header() {
		static $done = false;

		if ( $done || ! function_exists( 'is_shop' ) || ! is_shop() || is_paged() ) {
			return;
		}
		$done = true;

		// Woo would otherwise also dump the raw post_content lower down.
		remove_action( 'woocommerce_archive_description',
			'woocommerce_product_archive_description', 10 );

		$id = wc_get_page_id( 'shop' );
		if ( $id > 0 ) {
			self::tpl( $id );
		}

		// Belt and braces: the theme also runs the shop page through
		// the_content, which Elementor fills with the same builder output —
		// giving three <h1>s on the page. Blank it once we've rendered.
		add_filter( 'the_content', [ __CLASS__, 'suppress_shop_content' ], 999 );
	}

	public static function suppress_shop_content( $content ) {
		if ( function_exists( 'is_shop' ) && is_shop() && ! is_paged() ) {
			return '';
		}
		return $content;
	}

	/** Trust row directly under the add-to-cart block. */
	/**
	 * Reassurance row under the product summary.
	 *
	 * Collection-only products get a different block: the standard one promises
	 * Australia-wide delivery, which is the opposite of the truth on an item
	 * that cannot be shipped. Resolved by slug so a redeploy cannot leave a
	 * stale ID behind; falls back to the standard block if it is missing.
	 */
	public static function pdp_reassurance() {
		global $product;
		if ( self::is_pickup_only( $product ) ) {
			$id = self::tpl_by_slug( 'bd-block-pdp-pickup' );
			if ( $id ) {
				self::tpl( $id );
				return;
			}
		}
		self::tpl( self::TPL_PDP_REASSURANCE );
	}

	/**
	 * Questions people ask before buying a floor waste or linear drain. Shown
	 * on the Floor Wastes & Drains category only. Answers stick to what the
	 * range and the Australian wet-area rules support; nothing here promises
	 * a flow rate, grade or certification the products do not state.
	 */
	const DRAIN_FAQ = [
		[
			'What is the difference between a tile insert drain and a wedge wire drain?',
			'A tile insert drain has a recessed grate that you fill with the same tile as the floor, so only a thin frame shows. A wedge wire drain uses a slotted stainless steel grate that sits flush as a clean visible line. Choose tile insert for a seamless look and wedge wire for a plain, practical finish.',
		],
		[
			'Do I need a linear drain or a square floor waste?',
			'A linear drain sits along one edge of the shower and lets the whole floor fall in one direction, which suits walk-in showers and large-format tiles. A square floor waste sits in the middle and the floor falls to it from four sides, so it suits small shower bases, laundries and utility areas.',
		],
		[
			'What length of linear drain should I choose?',
			'Our linear drains run from 800mm to 2000mm. Match the length to the width of the shower, wall to wall or wall to glass screen, and confirm it with your tiler before you order. The exact length and grate size are listed on each product page.',
		],
		[
			'Where does the drain go and how much fall does the floor need?',
			'A linear drain usually goes against the back wall or at the shower entry, with the floor falling in a single direction towards the slot. The fall, the waterproofing and the drain position are set by your licensed waterproofer and tiler to AS 3740, so give them the drain drawing before they start.',
		],
		[
			'What outlet size do I need?',
			'Check the outlet size on the product page and match it to your waste pipe. Your plumber will confirm the pipe size on site. If you are not sure, send us the details and we will check before you buy.',
		],
		[
			'Do I need a plumber to install a floor waste?',
			'Yes. Connecting a floor waste to the drainage system is licensed plumbing work, and the shower floor must be waterproofed before it is tiled. Keep your compliance certificate once the job is finished.',
		],
		[
			'Which finishes are available?',
			'Stainless steel, black, gun metal, brushed brass and brushed bronze, so the drain can match your tapware and accessories. Finishes vary by drain, so check the options on each product page.',
		],
		[
			'How do I clean a floor drain?',
			'Lift out the grate, clear hair and debris from the trap, rinse with warm water and wipe the grate with a soft cloth. Avoid abrasive pads and harsh chemicals, which can mark brushed and coated finishes.',
		],
		[
			'Do you deliver floor wastes and drains Australia-wide?',
			'Yes. Freight is calculated at checkout from your postcode and you receive tracking once your order is dispatched. See our delivery information for lead times by state.',
		],
	];

	/** Drainage Q&A below the product grid, with FAQPage markup. First page of the category only. */
	public static function drain_faq() {
		if ( ! function_exists( 'is_product_category' ) || ! is_product_category( 'floor-wastes' ) || (int) get_query_var( 'paged' ) > 1 ) {
			return;
		}

		static $css = false;
		if ( ! $css ) {
			$css = true;
			echo '<style id="bd-drain-faq-css">'
				. '.bd-drainqa{margin:48px 0 32px}'
				. '.bd-drainqa h2{margin:0 0 16px}'
				. '.bd-drainqa details{border-top:1px solid rgba(0,0,0,.14)}'
				. '.bd-drainqa details:last-of-type{border-bottom:1px solid rgba(0,0,0,.14)}'
				. '.bd-drainqa summary{cursor:pointer;list-style:none;display:flex;justify-content:space-between;gap:16px;padding:18px 0;font-weight:600}'
				. '.bd-drainqa summary::-webkit-details-marker{display:none}'
				. '.bd-drainqa summary::after{content:"+";font-size:22px;line-height:1;flex:none}'
				. '.bd-drainqa details[open] summary::after{content:"\2212"}'
				. '.bd-drainqa details p{margin:0 0 18px;max-width:72ch}'
				. '</style>';
		}

		echo '<section class="bd-drainqa" aria-labelledby="bd-drainqa-h"><h2 id="bd-drainqa-h">Floor waste and drain questions</h2>';
		$entities = [];
		foreach ( self::DRAIN_FAQ as $qa ) {
			printf(
				'<details><summary>%s</summary><p>%s</p></details>',
				esc_html( $qa[0] ),
				esc_html( $qa[1] )
			);
			$entities[] = [
				'@type'          => 'Question',
				'name'           => $qa[0],
				'acceptedAnswer' => [ '@type' => 'Answer', 'text' => $qa[1] ],
			];
		}
		echo '</section>';
		echo '<script type="application/ld+json">' . wp_json_encode( [
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => $entities,
		], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
	}

	/** FAQ block below the product grid on category archives — thin-content fix + FAQ schema surface. */
	public static function category_faq() {
		if ( is_product_category() || is_shop() ) {
			self::tpl( self::TPL_CATEGORY_FAQ );
		}
	}

	/**
	 * Moves the category description above the product grid, where shoppers and
	 * search engines both want it. WooCommerce renders it below the grid by
	 * default, which is close to useless.
	 *
	 * Deliberately emits NO heading: Blocksy already outputs the category name
	 * as the page <h1>. Adding another here produced two H1s per category page.
	 */
	/**
	 * Search title and meta description per product category.
	 *
	 * Titles lead with the search term rather than the brand; descriptions name
	 * the differentiator (cartridge warranty, finish range) and state the
	 * fulfilment fact, because "pickup only" in a SERP pre-qualifies the click.
	 * Titles are <= 60 characters and descriptions <= 160 so neither truncates.
	 *
	 * Keyed by term slug. A slug missing from this map falls through to
	 * AIOSEO's own output untouched.
	 */
	const CAT_SEO = [
		'sink-mixers' => [
			'Kitchen Sink Mixers Australia | Pull-Out & Gooseneck',
			'Pull-out, gooseneck and upswept kitchen sink mixers in chrome, matte black, gun metal and brushed brass. 20-year cartridge warranty, delivered Australia-wide.',
		],
		'basin-mixers' => [
			'Basin Mixers Australia | Buy Online | Bathroom Deals',
			'Ceramic-disc basin mixers in chrome, matte black, brushed brass and gun metal. Cartridge warranties to 20 years, WELS rated, delivered Australia-wide.',
		],
		'floor-wastes' => [
			'Linear Drains & Floor Wastes | Tile Insert | Australia',
			'Tile-insert and wedge-wire linear shower drains from 800mm to 2000mm, plus square floor wastes. Stainless steel and matching finishes, delivered Australia-wide.',
		],
		'wall-mixers' => [
			'Wall Mixers & Bath Spouts Australia | Buy Online',
			'Wall mixers and spout sets that clear the bench entirely. Chrome, matte black, brushed brass and gun metal, with ceramic-disc cartridges and long warranties.',
		],
		'bathroom-vanities' => [
			'Bathroom Vanities Brisbane | Pickup Only | Wall Hung',
			'Wall-hung and floor-standing vanities with solid surface tops, soft-close drawers and oak or satin white finishes. Warehouse collection from Brisbane only.',
		],
		'kitchen-sinks' => [
			'Quartz & Butler Kitchen Sinks Brisbane | Pickup Only',
			'Quartz composite single and double bowl kitchen sinks and butler sinks in matt white and black. 15-year manufacturer warranty. Warehouse collection, Brisbane.',
		],
		'vanity-basins' => [
			'Vanity Basins Brisbane | Inset, Drop In & Semi Recessed',
			'Drop-in, inset and semi-recessed vanity basins in gloss and matte white. Oval, square and rectangle profiles. Warehouse collection from Brisbane only.',
		],
		'twin-shower-on-rails' => [
			'Twin Shower on Rail Systems | Buy Online Australia',
			'Twin shower rails with overhead and hand piece, 250mm ABS heads and 3 functions. Finish warranties to 10 years. Delivered Australia-wide with tracking.',
		],
		'bath-fillers' => [
			'Freestanding & Wall Bath Fillers | Buy Online Australia',
			'Floor-mounted freestanding and wall bath fillers in chrome, matte black, gun metal and brushed brass. 20-year cartridge warranty, delivered Australia-wide.',
		],
		'bathroom-accessories' => [
			'Bathroom Accessories Australia | Matching Finishes',
			'Toilet roll holders, towel rails and hooks that match your tapware finish. Chrome, matte black and brushed brass. Delivered Australia-wide with tracking.',
		],
		'shower-on-rails' => [
			'Shower on Rail Systems | Buy Online Australia',
			'Adjustable shower rails with 3-function hand pieces. Fits your existing outlet with no re-plumbing. Chrome and matte black, 12-month flexible hose warranty.',
		],
		// Parent hub. Its own product count is low because the stock sits in the
		// children, so the copy sells the range rather than a single line.
		'showers' => [
			'Shower Systems Australia | Rail, Twin & Bracket Showers',
			'Shower rails, twin rail systems and fixed bracket hand showers in chrome and matte black. WELS rated, stainless steel rails, delivered Australia-wide.',
		],
		'shower-on-bracket' => [
			'Shower on Bracket | Fixed Hand Showers Australia',
			'Hand showers on a fixed wall bracket - neat in a compact shower or over a bath. DZR brass, 3 spray functions, WELS 3 star. Delivered Australia-wide.',
		],
		'mirror-cabinets' => [
			'Mirror & Shaving Cabinets Australia | Bathroom Storage',
			'Bathroom mirror cabinets with concealed storage that keeps the vanity top clear. Satin white finishes in practical widths. Delivered Australia-wide.',
		],
		'freestanding-baths' => [
			'Freestanding Baths Brisbane | Pickup Only | Acrylic',
			'Acrylic freestanding baths in gloss white. Compare sizes, overflow positions and bath filler compatibility. Warehouse collection from Brisbane only.',
		],
		'water-filtration' => [
			'Water Filtration & Alkaline Ionisers | Australia',
			'Alkaline water ionisers and filtration for the kitchen. Better-tasting water without bottles. Delivered Australia-wide with tracking on every order.',
		],
		'laundry-cabinet' => [
			'Laundry Cabinets Brisbane | Pickup Only | Tub & Top',
			'Laundry cabinets with laminated tops and integrated tubs, in oak and white. Practical storage for the utility room. Warehouse collection from Brisbane only.',
		],
	];

	/** Which entry, if any, applies to the page being rendered. */
	private static function cat_seo() {
		if ( ! function_exists( 'is_product_category' ) || ! is_product_category() ) {
			return null;
		}
		$term = get_queried_object();
		if ( ! $term || empty( $term->slug ) ) {
			return null;
		}
		return isset( self::CAT_SEO[ $term->slug ] ) ? self::CAT_SEO[ $term->slug ] : null;
	}

	public static function category_seo_title( $title ) {
		$seo = self::cat_seo();
		return $seo ? $seo[0] : $title;
	}

	public static function category_seo_description( $desc ) {
		$seo = self::cat_seo();
		return $seo ? $seo[1] : $desc;
	}

	public static function category_intro() {
		if ( ! is_product_category() ) {
			return;
		}
		$term = get_queried_object();
		if ( ! $term ) {
			return;
		}

		// This block used to emit no heading, on the assumption that Blocksy
		// printed the term name as the page H1. Blocksy's archive title is off,
		// so category pages were shipping with no H1 at all — the single worst
		// on-page SEO fault a category archive can have. We own it now.
		printf(
			'<h1 class="bd-cat-title">%s</h1>',
			esc_html( $term->name )
		);

		if ( empty( $term->description ) ) {
			return;
		}
		// Stop Woo rendering the same description again lower down the page.
		remove_action( 'woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10 );

		printf(
			'<div class="bd-cat-intro">%s</div>',
			wp_kses_post( wpautop( $term->description ) )
		);
	}

	/**
	 * Finish colours for the filter chips, keyed by pa_finish term slug.
	 */
	const FINISH_SWATCH = [
		'chrome'            => 'linear-gradient(135deg,#f4f6f8,#aab0b6 55%,#e6e9ec)',
		'black'             => '#1c1c1c',
		'matte-black'       => '#1c1c1c',
		'brushed-stainless' => 'linear-gradient(135deg,#d9dcdf,#9ea3a8)',
		'stainless-steel'   => 'linear-gradient(135deg,#d9dcdf,#9ea3a8)',
		'brushed-brass'     => '#c9b36b',
		'brushed-bronze'    => '#8a5f43',
		'gun-metal'         => '#50555a',
		'white'             => '#ffffff',
		'matte-white'       => '#f1f1ef',
		'oak'               => '#c9a577',
	];

	/**
	 * Forget the cached finish counts whenever a product is saved.
	 */
	public static function finish_filter_bust() {
		update_option( 'bd_finish_filter_ver', time(), false );
	}

	/**
	 * Filtered pages are thin duplicates of the category, so keep them out of
	 * the index but let crawlers follow through to the products.
	 */
	public static function finish_filter_robots( $robots ) {
		if ( isset( $_GET['filter_finish'] ) && function_exists( 'is_woocommerce' ) && is_woocommerce() ) { // phpcs:ignore WordPress.Security.NonceVerification
			$robots['noindex'] = true;
			$robots['follow']  = true;
			unset( $robots['index'] );
		}
		return $robots;
	}

	/**
	 * AIOSEO prints its own robots tag and ignores wp_robots, so say it directly.
	 */
	public static function finish_filter_noindex() {
		if ( isset( $_GET['filter_finish'] ) && function_exists( 'is_woocommerce' ) && is_woocommerce() ) { // phpcs:ignore WordPress.Security.NonceVerification
			echo '<meta name="robots" content="noindex, follow" />' . "
";
		}
	}

	/**
	 * "Filter by finish" chips above the product grid.
	 */
	public static function finish_filter() {
		if ( ! function_exists( 'is_shop' ) || ! ( is_shop() || is_product_category() ) || ! taxonomy_exists( 'pa_finish' ) ) {
			return;
		}

		$cat = is_product_category() ? get_queried_object() : null;
		$ver = (int) get_option( 'bd_finish_filter_ver', 0 );
		$key = 'bd_ff_' . ( $cat ? (int) $cat->term_id : 0 ) . '_' . $ver;

		// slug => [ name, count ] for every finish present in this archive,
		// counted ignoring whichever finish is currently picked.
		$finishes = get_transient( $key );
		if ( false === $finishes ) {
			$args = [
				'post_type'        => 'product',
				'post_status'      => 'publish',
				'fields'           => 'ids',
				'posts_per_page'   => -1,
				'no_found_rows'    => true,
				'suppress_filters' => true,
				'tax_query'        => [
					'relation' => 'AND',
					[
						'taxonomy' => 'product_visibility',
						'field'    => 'name',
						'terms'    => [ 'exclude-from-catalog' ],
						'operator' => 'NOT IN',
					],
				],
			];
			if ( $cat ) {
				$args['tax_query'][] = [
					'taxonomy'         => 'product_cat',
					'field'            => 'term_id',
					'terms'            => (int) $cat->term_id,
					'include_children' => true,
				];
			}
			$ids      = get_posts( $args );
			$finishes = [];
			if ( $ids ) {
				$rows = wp_get_object_terms( $ids, 'pa_finish', [ 'fields' => 'all_with_object_id' ] );
				if ( ! is_wp_error( $rows ) ) {
					$seen = [];
					foreach ( $rows as $t ) {
						if ( isset( $seen[ $t->slug ][ $t->object_id ] ) ) {
							continue;
						}
						$seen[ $t->slug ][ $t->object_id ] = true;
						if ( ! isset( $finishes[ $t->slug ] ) ) {
							$finishes[ $t->slug ] = [ $t->name, 0 ];
						}
						$finishes[ $t->slug ][1]++;
					}
				}
			}
			uasort( $finishes, function ( $a, $b ) {
				return strcasecmp( $a[0], $b[0] );
			} );
			set_transient( $key, $finishes, 15 * MINUTE_IN_SECONDS );
		}

		if ( count( $finishes ) < 2 ) {
			return;
		}

		$picked = [];
		if ( ! empty( $_GET['filter_finish'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			foreach ( explode( ',', wp_unslash( $_GET['filter_finish'] ) ) as $s ) { // phpcs:ignore
				$s = sanitize_title( $s );
				if ( $s && isset( $finishes[ $s ] ) ) {
					$picked[] = $s;
				}
			}
		}

		// Base URL: the current archive with the finish params and page number dropped.
		$uri  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore
		$base = remove_query_arg( [ 'filter_finish', 'query_type_finish', 'paged' ], $uri );
		$base = preg_replace( '#/page/\d+/?#', '/', $base );

		$url_for = function ( array $slugs ) use ( $base ) {
			if ( ! $slugs ) {
				return esc_url( $base );
			}
			return esc_url( add_query_arg( [
				'filter_finish'     => implode( ',', $slugs ),
				'query_type_finish' => 'or',
			], $base ) );
		};

		static $css = false;
		if ( ! $css ) {
			$css = true;
			echo '<style id="bd-finish-filter-css">'
				. '.bd-finish-filter{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin:0 0 22px;font-size:14px}'
				. '.bd-ff-label{font-weight:600;margin-right:4px}'
				. '.bd-ff-chip{display:inline-flex;align-items:center;gap:8px;padding:7px 14px;border:1px solid rgba(0,0,0,.18);border-radius:999px;background:transparent;color:inherit;text-decoration:none;line-height:1.2;transition:border-color .15s,background .15s}'
				. '.bd-ff-chip:hover{border-color:currentColor}'
				. '.bd-ff-chip.is-active{background:#1a1a1a;border-color:#1a1a1a;color:#fff}'
				. '.bd-ff-dot{width:14px;height:14px;border-radius:50%;border:1px solid rgba(0,0,0,.25);flex:none}'
				. '.bd-ff-chip.is-active .bd-ff-dot{border-color:rgba(255,255,255,.7)}'
				. '.bd-ff-chip small{opacity:.65;font-size:12px}'
				. '@media(max-width:640px){.bd-finish-filter{flex-wrap:nowrap;overflow-x:auto;padding-bottom:6px;-webkit-overflow-scrolling:touch}.bd-ff-chip{white-space:nowrap}}'
				. '</style>';
		}

		echo '<nav class="bd-finish-filter" aria-label="Filter by finish"><span class="bd-ff-label">Finish</span>';
		printf(
			'<a class="bd-ff-chip%s" href="%s" rel="nofollow"%s>All</a>',
			$picked ? '' : ' is-active',
			$url_for( [] ), // phpcs:ignore
			$picked ? '' : ' aria-current="true"'
		);
		foreach ( $finishes as $slug => $f ) {
			$on   = in_array( $slug, $picked, true );
			$next = $on ? array_values( array_diff( $picked, [ $slug ] ) ) : array_merge( $picked, [ $slug ] );
			$bg   = isset( self::FINISH_SWATCH[ $slug ] ) ? self::FINISH_SWATCH[ $slug ] : '#d6d6d6';
			printf(
				'<a class="bd-ff-chip%s" href="%s" rel="nofollow" aria-pressed="%s"><span class="bd-ff-dot" style="background:%s"></span>%s <small>(%d)</small></a>',
				$on ? ' is-active' : '',
				$url_for( $next ), // phpcs:ignore
				$on ? 'true' : 'false',
				esc_attr( $bg ),
				esc_html( $f[0] ),
				(int) $f[1]
			);
		}
		echo '</nav>';
	}

	/**
	 * H1 for the blog archive, which Blocksy also ships without one.
	 */
	public static function blog_title() {
		if ( ! is_home() || is_front_page() ) {
			return;
		}
		$id = (int) get_option( 'page_for_posts' );
		$name = $id ? get_the_title( $id ) : __( 'Blog', 'bd' );
		printf(
			'<h1 class="bd-cat-title bd-blog-title">%s</h1>',
			esc_html( $name )
		);
	}

	/* ------------------------------------------------------------------ schema */

	/**
	 * Brands we stock. A product tag matching one of these is the brand; the
	 * tags also carry finishes and materials, so an allow-list is safer than
	 * treating the first tag as a manufacturer.
	 */
	const BRANDS = [
		'lucito', 'murcia', 'catral', 'arraso', 'forio', 'nimis', 'tarnos',
		'neston', 'viesti', 'coen', 'balun', 'akala', 'shaker', 'vattaro',
		'muccia', 'brighton', 'kalina', 'kodi', 'akuna',
	];

	/**
	 * Add brand and mpn to the WooCommerce product structured data.
	 *
	 * Google needs a GTIN, or brand plus MPN where no barcode exists. These
	 * ranges are direct-import and carry no GTIN, so the SKU serves as the MPN.
	 * A product with no SKU gets brand only — better than a fabricated MPN,
	 * which would be worse than omitting it.
	 */
	public static function product_schema( $markup, $product ) {
		if ( ! $product instanceof WC_Product ) {
			return $markup;
		}

		// WooCommerce's own product_brand taxonomy is the source of truth — it
		// is what Merchant Centre reads, and it distinguishes the manufacturer
		// from the range, which the product name does not. Lucito, for example,
		// is a Vellano range: the title says Lucito, the brand is Vellano.
		//
		// The tag fallback is kept only for products that somehow have no brand
		// term; all 90 currently do.
		$brand = '';
		$terms = get_the_terms( $product->get_id(), 'product_brand' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$first = reset( $terms );
			if ( $first && ! empty( $first->name ) ) {
				$brand = $first->name;
			}
		}

		if ( ! $brand ) {
			$tags = get_the_terms( $product->get_id(), 'product_tag' );
			if ( $tags && ! is_wp_error( $tags ) ) {
				foreach ( $tags as $t ) {
					if ( in_array( strtolower( $t->name ), self::BRANDS, true ) ) {
						$brand = $t->name;
						break;
					}
				}
			}
		}

		if ( $brand ) {
			$markup['brand'] = [
				'@type' => 'Brand',
				'name'  => $brand,
			];
		}

		$sku = $product->get_sku();
		if ( $sku ) {
			$markup['mpn'] = $sku;
		}

		// WooCommerce passes the description through esc_html after our short
		// descriptions already contain entities, producing "&amp;mdash;" in the
		// feed. Decode once so the text reads properly.
		if ( ! empty( $markup['description'] ) ) {
			$markup['description'] = html_entity_decode(
				$markup['description'], ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		}

		return $markup;
	}

	public static function schema() {
		$graph = [];

		$org = [
			'@type'       => 'Store',
			'@id'         => home_url( '/#organisation' ),
			'name'        => 'BathroomDeals.au',
			'url'         => home_url( '/' ),
			'description' => 'Australian bathroom and kitchen fixtures sourced direct from manufacturers — tapware, vanities, basins, baths, sinks and drainage, delivered nationwide.',
			'telephone'   => '+61' . ltrim( str_replace( ' ', '', self::PHONE ), '0' ),
			'email'       => self::EMAIL,
			'priceRange'  => '$$',
			// Dispatch suburb, never the registered office — that is a private
			// residence, and this block is machine-readable structured data that
			// search engines index. No street address is published anywhere; the
			// warehouse address is given only to customers who choose pickup.
			'address'     => [
				'@type'           => 'PostalAddress',
				'addressLocality' => 'Acacia Ridge',
				'addressRegion'   => 'QLD',
				'postalCode'      => '4110',
				'addressCountry'  => 'AU',
			],
			'areaServed'  => [ '@type' => 'Country', 'name' => 'Australia' ],
			'sameAs'      => [
				'https://www.facebook.com/bathroomdealsau',
				'https://www.instagram.com/bathroomdealsau',
				'https://www.youtube.com/@BathroomDealsAU',
			],
			'openingHoursSpecification' => [
				[
					'@type'     => 'OpeningHoursSpecification',
					'dayOfWeek' => [ 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ],
					'opens'     => '08:30',
					'closes'    => '17:00',
				],
			],
		];
		$graph[] = $org;

		$graph[] = [
			'@type'           => 'WebSite',
			'@id'             => home_url( '/#website' ),
			'url'             => home_url( '/' ),
			'name'            => 'BathroomDeals.au',
			'publisher'       => [ '@id' => home_url( '/#organisation' ) ],
			'potentialAction' => [
				'@type'       => 'SearchAction',
				'target'      => [
					'@type'       => 'EntryPoint',
					'urlTemplate' => home_url( '/?s={search_term_string}&post_type=product' ),
				],
				'query-input' => 'required name=search_term_string',
			],
		];

		echo "\n" . '<script type="application/ld+json">'
			. wp_json_encode(
				[ '@context' => 'https://schema.org', '@graph' => $graph ],
				JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
			)
			. '</script>' . "\n";
	}

	/* ------------------------------------------------------------- performance */

	/**
	 * WooCommerce loads its cart fragments script and block styles on every page.
	 * On a catalogue site that is 60-90KB of JS/CSS shipped to pages that will
	 * never use it. Removing it is usually the single biggest CWV win available.
	 */
	public static function trim_bloat() {
		// Block library CSS is unused on Elementor-built pages, but the cart and
		// checkout are WooCommerce BLOCKS, and posts use core image/figure
		// blocks. Stripping it there breaks their layout.
		$needs_blocks = is_singular( 'post' )
			|| ( function_exists( 'is_cart' )
				&& ( is_cart() || is_checkout() || is_account_page() ) );

		if ( ! $needs_blocks ) {
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'wp-block-library-theme' );
			wp_dequeue_style( 'classic-theme-styles' );
			wp_dequeue_style( 'global-styles' );
		}

		if ( function_exists( 'is_woocommerce' ) ) {
			$needs_woo = is_woocommerce() || is_cart() || is_checkout() || is_account_page();

			// wc-cart-fragments was previously dequeued on everything except Woo
			// pages and the front page. The header cart element renders on EVERY
			// page, and these pages are full-page cached for a week — so the cart
			// total sat frozen at $0.00 on About, Contact, FAQs, Delivery and
			// every blog post. A customer who added an item and then read a
			// buying guide saw an empty cart and assumed it had been lost.
			// The script stays wherever the cart element is displayed.
			if ( ! $needs_woo ) {
				wp_dequeue_style( 'wc-blocks-style' );
			}
		}

		// Emoji polyfill — irrelevant on every modern browser.
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
	}

	/**
	 * Never lazy-load the LCP image — doing so is a direct LCP regression.
	 *
	 * Four rather than two: the header logo can occupy the first two slots
	 * (logo + retina/mobile variant), which pushed the actual hero banner into
	 * lazy territory on the shop and category pages.
	 */
	/**
	 * Products in the "pickup-only" shipping class cannot be freighted.
	 *
	 * If the cart contains one, strip every delivery method and leave only
	 * local pickup. WooCommerce has no native way to restrict a product to
	 * collection, and the alternative — letting someone pay freight on an item
	 * that can't be freighted — becomes a refund and an apology.
	 *
	 * Deliberately all-or-nothing: a cart mixing pickup-only and deliverable
	 * items also becomes pickup-only, with a notice explaining why. Splitting
	 * one order across two fulfilment methods is worse for everyone.
	 */
	/**
	 * Is this product warehouse-collection only?
	 *
	 * Variations inherit the parent's shipping class when their own is unset,
	 * which get_shipping_class() already resolves.
	 */
	public static function is_pickup_only( $product ) {
		return $product instanceof WC_Product
			&& 'pickup-only' === $product->get_shipping_class();
	}

	/**
	 * Notice on the product page, above the add-to-cart button.
	 *
	 * Customers were adding these to the cart assuming delivery and only
	 * finding out at checkout, when the shipping methods disappeared.
	 */
	public static function pickup_notice() {
		global $product;
		if ( ! self::is_pickup_only( $product ) ) {
			return;
		}
		printf(
			'<div class="bd-pickup-note"><span class="bd-pickup-note__icon" aria-hidden="true">'
			. '&#9873;</span><span class="bd-pickup-note__body"><strong>%s</strong>%s</span></div>',
			esc_html__( 'Warehouse collection only — this item cannot be delivered', 'bd' ),
			esc_html__( 'Collect from our Acacia Ridge warehouse in Brisbane. We will email you the address and collection hours once your order is ready.', 'bd' )
				. ' ' . esc_html__( 'Questions? Call', 'bd' ) . ' <a href="tel:'
				. esc_attr( '+61' . ltrim( str_replace( ' ', '', self::PHONE ), '0' ) ) . '">'
				. esc_html( self::PHONE ) . '</a>.'
		);
	}

	/**
	 * Prepend the interactive 3D viewer to a product's description.
	 *
	 * Runs from PHP because the description itself cannot hold the markup:
	 * WooCommerce passes `description` through wp_filter_post_kses on save
	 * unless the authenticating user has unfiltered_html, which strips the
	 * <iframe> and <script> and dumps the JavaScript into the page as text.
	 *
	 * The variation script only matters on variable products. It rewrites the
	 * iframe src when the shopper picks a variation, so the model matches the
	 * outlet size (and, once the other finishes are listed, the finish) they
	 * are actually buying.
	 */
	public static function viewer_3d( $content ) {
		if ( ! function_exists( 'is_product' ) || ! is_product() ) {
			return $content;
		}
		// the_content also fires for related products and widgets; only the
		// main product's own description should get the viewer.
		if ( ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}

		$id = get_the_ID();
		if ( ! isset( self::VIEWER_3D[ $id ] ) ) {
			return $content;
		}

		$row     = self::VIEWER_3D[ $id ];
		$file    = $row[0];
		$finish  = $row[1];
		$outlet  = $row[2];
		// Optional 4th column: the outlets this product actually sells. Without
		// it the viewer shows every outlet it can model, which would offer a
		// size the customer cannot buy.
		$outlets = isset( $row[3] ) ? $row[3] : '';

		// Cache-bust on the viewer file's own mtime. These files are uploaded
		// by hand under the same name and the server sends no Cache-Control on
		// them, so without this a browser keeps whichever copy it first saw —
		// which is why a fixed viewer kept "not working" after an upload.
		$disk = rtrim( ABSPATH, '/\\' ) . '/3d/' . $file;
		$ver  = file_exists( $disk ) ? (string) filemtime( $disk ) : self::VER;

		$base = '/3d/' . $file;
		$src  = $base . '?embed=1&v=' . rawurlencode( $ver );
		// Tapware has no outlet; leave the parameter off rather than send it empty.
		if ( '' !== $outlet ) {
			$src .= '&outlet=' . rawurlencode( $outlet );
		}
		if ( '' !== $finish ) {
			$src .= '&finish=' . rawurlencode( $finish );
		}
		if ( '' !== $outlets ) {
			$src .= '&outlets=' . rawurlencode( $outlets );
		}

		$viewer = sprintf(
			'<div class="bd-viewer-3d">'
			. '<iframe id="bd-viewer-3d-frame" src="%s" loading="lazy" '
			. 'allowfullscreen title="%s"></iframe>'
			. '<p class="bd-viewer-3d__hint">%s</p>'
			. '</div>',
			esc_url( $src ),
			esc_attr( sprintf(
				/* translators: %s: product name */
				__( 'Interactive 3D model of the %s', 'bd' ),
				get_the_title( $id )
			) ),
			// Only the multi-finish viewers show swatches. Telling a customer to
			// tap one on a stainless-only model sends them looking for a
			// control that is not there.
			'' !== $finish
				? esc_html__( 'Drag to rotate. Pinch or scroll to zoom. Tap a swatch to change the finish.', 'bd' )
				: esc_html__( 'Drag to rotate. Pinch or scroll to zoom.', 'bd' )
		);

		$product = wc_get_product( $id );
		if ( $product && $product->is_type( 'variable' ) ) {
			$viewer .= sprintf(
				'<script>jQuery(function($){'
				. 'var base=%s,ver=%s,outs=%s,'
				. 'fin={"brushed-stainless":"stainless","matt-black":"black",'
				. '"gun-metal":"gunmetal","brushed-brass":"brass","brushed-bronze":"bronze"},'
				. 'out={"dn100":"100","dn80":"80","dn40":"40"},'
				. 'f=document.getElementById("bd-viewer-3d-frame");'
				. 'if(!f)return;'
				. '$("form.variations_form").on("found_variation",function(e,v){'
				. 'var a=%s,b=%s;'
				. '$.each(v.attributes||{},function(n,val){'
				. 'val=String(val).toLowerCase();'
				. 'if(fin[val])a=fin[val];'
				. '$.each(out,function(k,o){if(val.indexOf(k)===0)b=o;});'
				. '});'
				// outs has to be carried through: rebuilding the URL without it
				// re-enables every outlet the model can draw, including sizes
				// this product does not sell.
				. 'f.src=base+"?embed=1&v="+encodeURIComponent(ver)+"&outlet="+b'
				. '+(a?"&finish="+a:"")'
				. '+(outs?"&outlets="+encodeURIComponent(outs):"");'
				. '});});</script>',
				wp_json_encode( $base ),
				wp_json_encode( $ver ),
				wp_json_encode( $outlets ),
				wp_json_encode( $finish ),
				wp_json_encode( $outlet )
			);
		}

		return $viewer . $content;
	}

	/** Badge on shop and category cards, so it is visible before the click. */
	public static function pickup_badge() {
		global $product;
		if ( ! self::is_pickup_only( $product ) ) {
			return;
		}
		echo '<span class="bd-pickup-badge">'
			. esc_html__( 'Pickup only', 'bd' ) . '</span>';
	}

	/** Line under the item in the cart, mini-cart and checkout review. */
	public static function pickup_cart_meta( $item_data, $cart_item ) {
		$product = isset( $cart_item['data'] ) ? $cart_item['data'] : null;
		if ( self::is_pickup_only( $product ) ) {
			$item_data[] = [
				'key'     => __( 'Collection', 'bd' ),
				'value'   => __( 'Pickup only — Acacia Ridge warehouse', 'bd' ),
				'display' => '',
			];
		}
		return $item_data;
	}

	public static function pickup_only_rates( $rates, $package ) {
		$found = false;
		foreach ( $package['contents'] as $item ) {
			$product = isset( $item['data'] ) ? $item['data'] : null;
			if ( $product && 'pickup-only' === $product->get_shipping_class() ) {
				$found = true;
				break;
			}
		}
		if ( ! $found ) {
			return $rates;
		}

		$pickup = [];
		foreach ( $rates as $key => $rate ) {
			if ( 'local_pickup' === $rate->get_method_id() ) {
				$pickup[ $key ] = $rate;
			}
		}

		$msg = 'One or more items in your cart are <strong>warehouse collection '
			. 'only</strong> and cannot be delivered, so only pickup is shown. '
			. 'Questions? Call ' . self::PHONE . '.';
		if ( $pickup && function_exists( 'wc_add_notice' )
			&& function_exists( 'wc_has_notice' ) && ! is_admin()
			&& ! wc_has_notice( $msg, 'notice' ) ) {
			wc_add_notice( $msg, 'notice' );
		}

		return $pickup ? $pickup : $rates;
	}

	/* ------------------------------------------------- transactional emails */

	/**
	 * Restyle the WooCommerce emails to match the site.
	 *
	 * Done through the woocommerce_email_styles filter rather than by
	 * overriding email templates: template overrides live in the theme and are
	 * lost on a theme change, and would need several separate files uploaded.
	 * This is one filter in a file that already exists.
	 *
	 * Email clients can't load webfonts reliably, so headings use a Georgia
	 * stack — a serif that echoes Fraunces rather than pretending to be it.
	 */
	public static function email_styles( $css, $email = null ) {
		return $css . '
			body, #body_content, #body_content td {
				font-family: -apple-system, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
				font-size: 15px; line-height: 1.65; color: #12232B;
			}
			#template_header h1, #template_body h1 {
				font-family: Georgia, "Times New Roman", serif !important;
				font-weight: 600 !important; font-size: 30px !important;
				line-height: 1.15 !important; letter-spacing: -0.01em;
				color: #ffffff !important; text-align: left !important;
			}
			#body_content h2 {
				font-family: Georgia, "Times New Roman", serif !important;
				font-size: 20px !important; font-weight: 600 !important;
				color: #12232B !important; letter-spacing: -0.01em;
				margin: 32px 0 12px !important; text-align: left !important;
			}
			#body_content h3 {
				font-family: -apple-system, "Segoe UI", Arial, sans-serif !important;
				font-size: 12px !important; font-weight: 700 !important;
				letter-spacing: .12em; text-transform: uppercase;
				color: #6E828C !important; margin: 24px 0 8px !important;
			}
			/* Order table: hairlines and air, not boxes */
			#body_content table.td, #body_content table.td td, #body_content table.td th {
				border: 0 !important;
				border-bottom: 1px solid #E4E0D9 !important;
				padding: 14px 8px !important;
			}
			#body_content table.td th {
				font-size: 11px !important; letter-spacing: .1em;
				text-transform: uppercase; color: #6E828C !important;
				font-weight: 700 !important; border-bottom: 2px solid #12232B !important;
			}
			#body_content table.td tfoot td, #body_content table.td tfoot th {
				border-bottom: 0 !important; padding: 8px !important;
				font-size: 14px !important;
			}
			#body_content table.td tfoot tr:last-child td,
			#body_content table.td tfoot tr:last-child th {
				border-top: 2px solid #12232B !important;
				font-size: 17px !important; font-weight: 700 !important;
				padding-top: 14px !important;
			}
			#template_footer #credit {
				font-size: 12px !important; line-height: 1.7 !important;
				color: #4A626E !important; padding: 24px 48px !important;
			}
			.bd-panel {
				background: #F7F5F2; border-left: 3px solid #B08D57;
				padding: 18px 20px; margin: 0 0 24px;
			}
			.bd-panel p { margin: 0 0 8px; font-size: 14px; }
			.bd-panel p:last-child { margin: 0; }
			.bd-steps td {
				font-size: 14px; padding: 0 12px 10px 0; vertical-align: top;
			}
			.bd-num {
				font-family: Georgia, serif; font-size: 20px; color: #B08D57;
				font-weight: 600; padding-right: 10px;
			}
			a { color: #12232B; }
		';
	}

	/** "What happens next" — set expectations before the order table. */
	public static function email_next_steps( $order, $sent_to_admin = false,
		$plain_text = false, $email = null ) {
		if ( $sent_to_admin || $plain_text ) {
			return;
		}
		$id = $email ? $email->id : '';
		if ( ! in_array( $id, [ 'customer_processing_order', 'customer_on_hold_order' ], true ) ) {
			return;
		}

		$pickup = false;
		foreach ( $order->get_items() as $item ) {
			$p = $item->get_product();
			if ( $p && 'pickup-only' === $p->get_shipping_class() ) {
				$pickup = true;
				break;
			}
		}

		$rows = $pickup
			? [
				'We check your order and confirm stock.',
				'We call or email you to arrange a collection time.',
				'Collect from our Acacia Ridge warehouse, QLD.',
			]
			: [
				'We check your order and confirm stock.',
				'Dispatch from Acacia Ridge within 1–2 business days.',
				'Tracking is emailed the moment it ships.',
			];

		echo '<h3>What happens next</h3><table class="bd-steps" cellpadding="0" '
			. 'cellspacing="0" border="0" width="100%"><tbody>';
		foreach ( $rows as $i => $line ) {
			printf( '<tr><td class="bd-num">%02d</td><td>%s</td></tr>',
				$i + 1, esc_html( $line ) );
		}
		echo '</tbody></table>';

		if ( $pickup ) {
			echo '<div class="bd-panel"><p><strong>Collection only.</strong> One or more '
				. 'items in this order are collected from our Acacia Ridge warehouse and '
				. 'cannot be freighted. We will be in touch to arrange a time — or call '
				. esc_html( self::PHONE ) . '.</p></div>';
		}
	}

	/** Warranty, returns and contact — after the order table. */
	public static function email_after_table( $order, $sent_to_admin = false,
		$plain_text = false, $email = null ) {
		if ( $sent_to_admin || $plain_text ) {
			return;
		}
		echo '<h2>Before you install</h2>'
			. '<div class="bd-panel">'
			. '<p><strong>Use a licensed plumber.</strong> Australian law requires it, and '
			. 'manufacturer warranties are void without compliant installation. Keep your '
			. 'compliance certificate — you may need it for a claim.</p>'
			. '<p><strong>Check everything before you book the trade.</strong> Freight '
			. 'timeframes are estimates. Inspect goods on arrival and tell us within 48 '
			. 'hours if anything is damaged, with photos of the item and its packaging.</p>'
			. '</div>'
			. '<h3>Warranty &amp; returns</h3>'
			. '<p>Warranty terms are listed on each product page and vary by range. '
			. 'Change-of-mind returns are accepted within 30 days on unused, unopened '
			. 'items. Full detail: <a href="' . esc_url( home_url( '/returns-policy/' ) )
			. '">returns policy</a> · <a href="' . esc_url( home_url( '/delivery-information/' ) )
			. '">delivery information</a></p>'
			. '<h3>Questions</h3>'
			. '<p>Call <a href="tel:' . esc_attr( '+61' . ltrim( str_replace( ' ', '', self::PHONE ), '0' ) ) . '">' . esc_html( self::PHONE ) . '</a> '
			. 'Mon–Fri 8:30am–5:00pm AEST, or reply to this email.</p>';
	}

	public static function no_lazy_first_image( $enabled, $tag_name ) {
		static $count = 0;
		if ( 'img' === $tag_name && ++$count <= 4 ) {
			return false;
		}
		return $enabled;
	}

	/* --------------------------------------------------------------- SEO / URLs */

	/**
	 * AIOSEO breadcrumb trail items are arrays with a 'label' key.
	 * Rename the WooCommerce "Products" crumb to "Shop" so the breadcrumb
	 * matches the navigation label the visitor actually clicked.
	 */
	public static function breadcrumb_tidy( $crumbs ) {
		if ( ! is_array( $crumbs ) ) {
			return $crumbs;
		}
		foreach ( $crumbs as $i => $crumb ) {
			if ( isset( $crumb['label'] ) && 'Products' === $crumb['label'] ) {
				$crumbs[ $i ]['label'] = 'Shop';
			}
		}
		return $crumbs;
	}

	/** WPForms assets only on pages that render a form. */
	public static function wpforms_where_needed( $load ) {
		if ( is_page( [ 'contact', 'faqs' ] ) || is_front_page() ) {
			return true;
		}
		return $load;
	}

	/**
	 * 301s from the old Squarespace URL scheme. Squarespace used
	 *   /shop/p/{slug}  for products
	 *   /shop/{slug}    for categories
	 * WordPress will 404 these, and each 404 is a lost ranking and a lost sale.
	 *
	 * This is a safety net that resolves by slug at runtime. The explicit
	 * redirect map in redirects/squarespace-to-wordpress.csv should still be
	 * loaded into Redirection or your server config as the primary mechanism.
	 */
	public static function legacy_redirects() {
		if ( ! isset( $_SERVER['REQUEST_URI'] ) ) {
			return;
		}
		$uri  = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
		$path = trim( (string) $uri, '/' );

		// Renamed pages. WordPress's own _wp_old_slug redirect does not fire
		// reliably for pages behind full-page caching, and refund_returns is a
		// WooCommerce default slug that customer invoices should never show.
		$renamed = [
			'refund_returns' => '/returns-policy/',
			'about-us'       => '/about/',
		];
		if ( isset( $renamed[ $path ] ) ) {
			wp_safe_redirect( home_url( $renamed[ $path ] ), 301 );
			exit;
		}

		if ( 0 !== strpos( $path, 'shop/' ) ) {
			return;
		}
		$rest = substr( $path, 5 );

		// /shop/p/{slug} -> product
		if ( 0 === strpos( $rest, 'p/' ) ) {
			$slug = sanitize_title( substr( $rest, 2 ) );
			$post = get_page_by_path( $slug, OBJECT, 'product' );
			if ( $post ) {
				wp_safe_redirect( get_permalink( $post ), 301 );
				exit;
			}
			wp_safe_redirect( home_url( '/shop/' ), 301 );
			exit;
		}

		// /shop/{slug} -> product category
		if ( $rest && false === strpos( $rest, '/' ) ) {
			$term = get_term_by( 'slug', sanitize_title( $rest ), 'product_cat' );
			if ( $term && ! is_wp_error( $term ) ) {
				wp_safe_redirect( get_term_link( $term ), 301 );
				exit;
			}
		}
	}
}

BD_Core::init();
