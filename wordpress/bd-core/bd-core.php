<?php
/**
 * Plugin Name: BD Core
 * Description: Bathroom Deals site fixes kept outside the theme, so theme and plugin updates can't undo them. Replaces the old phone number (0405 804 900) with 07 4271 4620 everywhere on the public site, and removes the "Need it freighted?" line from pickup-only products (collection only, never delivered).
 * Version: 1.0.0
 * Author: Bathroom Deals
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const BD_CORE_PHONE_DISPLAY = '07 4271 4620';
const BD_CORE_PHONE_TEL     = '+61742714620';

/**
 * Clean the finished HTML of a public page before it is sent.
 * Runs on the front end only: never in wp-admin, AJAX, REST, cron or feeds.
 */
add_action(
	'template_redirect',
	function () {
		if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || is_feed() ) {
			return;
		}
		if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
			return;
		}
		ob_start( 'bd_core_clean_html' );
	},
	0
);

/**
 * @param string $html The page HTML.
 * @return string
 */
function bd_core_clean_html( $html ) {
	if ( ! is_string( $html ) || '' === $html ) {
		return $html;
	}
	$clean = bd_core_clean_text( $html );
	return is_string( $clean ) ? $clean : $html;
}

/**
 * Text fixes, also used for WooCommerce emails below.
 *
 * @param string $text Text or HTML.
 * @return string
 */
function bd_core_clean_text( $text ) {
	// 1. Pickup-only items are never delivered: drop the freight-quote offer.
	//    Matches "Need it freighted? ... quote it separately." even when the
	//    number inside it is wrapped in a link or bold tags.
	$out = preg_replace( '~Need it freighted\?.{0,400}?separately\.?~isu', '', $text );
	if ( null === $out ) {
		$out = $text;
	}
	// Remove a paragraph or line left empty by that.
	$out2 = preg_replace( '~<(p|div|span|small|li)([^>]*)>\s*(?:&nbsp;|\x{00a0})?\s*</\1>~iu', '', $out );
	if ( null !== $out2 ) {
		$out = $out2;
	}

	// 2. Old phone number anywhere else becomes the current one.
	$out3 = preg_replace(
		array(
			'~tel:\+?(?:61|0)405[\s.\-]?804[\s.\-]?900~i',
			'~\b0405(?:\s|\x{00a0}|&nbsp;|[.\-])?804(?:\s|\x{00a0}|&nbsp;|[.\-])?900\b~u',
			'~\+61[\s\x{00a0}]?405[\s\x{00a0}]?804[\s\x{00a0}]?900~u',
		),
		array(
			'tel:' . BD_CORE_PHONE_TEL,
			BD_CORE_PHONE_DISPLAY,
			BD_CORE_PHONE_DISPLAY,
		),
		$out
	);
	return null === $out3 ? $out : $out3;
}

/** Same fixes inside WooCommerce emails (order confirmations, pickup notices). */
add_filter(
	'woocommerce_mail_content',
	function ( $message ) {
		return is_string( $message ) ? bd_core_clean_text( $message ) : $message;
	},
	99
);
