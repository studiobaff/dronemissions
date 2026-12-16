<?php
/**
 * studiobaff – Salient Child Theme
 *
 * Aufbau:
 *  inc/helpers.php     Übersetzung (DE/EN), Projektdaten, Bildausgabe
 *  inc/fields.php      Projektfelder (Kunde, Jahr, Leistung …), Bild-Credit, REST-Freigabe
 *  inc/shortcodes.php  Bausteine für Seiten ([sb_hero], [sb_index] …) + WPBakery-Elemente
 *  templates/          Projektansicht (single-portfolio)
 */

defined( 'ABSPATH' ) || exit;

define( 'SB_VERSION', '1.0.0' );
define( 'SB_DIR', get_stylesheet_directory() );
define( 'SB_URI', get_stylesheet_directory_uri() );

require SB_DIR . '/inc/helpers.php';
require SB_DIR . '/inc/fields.php';
require SB_DIR . '/inc/shortcodes.php';

/* Styles und Scripts: Salient bleibt geladen, unser CSS kommt danach. */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'salient-parent', get_template_directory_uri() . '/style.css', [], null );
	wp_enqueue_style( 'sb-fonts', SB_URI . '/assets/css/fonts.css', [], SB_VERSION );
	wp_enqueue_style( 'sb', SB_URI . '/assets/css/studiobaff.css', [ 'sb-fonts' ], SB_VERSION );
	wp_enqueue_script( 'sb', SB_URI . '/assets/js/studiobaff.js', [], SB_VERSION, [ 'in_footer' => true, 'strategy' => 'defer' ] );
}, 100 );

/* Schriften früh laden (selbst gehostet, keine Google-Verbindung). */
add_action( 'wp_head', function () {
	foreach ( [ 'InstrumentSerif-400.woff2', 'InterTight.woff2' ] as $f ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( SB_URI . '/assets/fonts/' . $f ) );
	}
}, 1 );

/* Eigene Projektansicht verwenden – auch wenn das Salient-Portfolio-Plugin ein eigenes Template mitbringt. */
add_filter( 'template_include', function ( $template ) {
	if ( is_singular( 'portfolio' ) ) {
		return SB_DIR . '/templates/single-portfolio.php';
	}
	return $template;
}, 99 );

/* Seitenvorlage „studiobaff – volle Breite“ für Startseite, Leistungen, Profil, Projekte. */
add_filter( 'theme_page_templates', function ( $t ) {
	$t['templates/page-studiobaff.php'] = 'studiobaff – volle Breite';
	return $t;
} );

/* Body-Klasse für die studiobaff-Vorlagen, damit Salient-Abstände gezielt neutralisiert werden. */
add_filter( 'body_class', function ( $c ) {
	if ( is_singular( 'portfolio' ) || is_page_template( 'templates/page-studiobaff.php' ) ) {
		$c[] = 'sb-page';
	}
	return $c;
} );

/* Bildgrößen für Verzeichnis-Vorschau und randabfallende Bilder. */
add_action( 'after_setup_theme', function () {
	add_image_size( 'sb-thumb', 600, 400, true );
	add_image_size( 'sb-wide', 2400, 0, false );
	load_child_theme_textdomain( 'studiobaff', SB_DIR . '/languages' );
} );
