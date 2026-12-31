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

define( 'SB_VERSION', '1.5.0' );
define( 'SB_DIR', get_stylesheet_directory() );
define( 'SB_URI', get_stylesheet_directory_uri() );

require SB_DIR . '/inc/helpers.php';
require SB_DIR . '/inc/fields.php';
require SB_DIR . '/inc/shortcodes.php';
require SB_DIR . '/inc/polylang.php';
require SB_DIR . '/inc/consent.php';

/* Styles und Scripts: Salient bleibt geladen, unser CSS kommt danach. */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'salient-parent', get_template_directory_uri() . '/style.css', [], null );
	wp_enqueue_style( 'sb-fonts', SB_URI . '/assets/css/fonts.css', [], SB_VERSION );
	wp_enqueue_style( 'sb', SB_URI . '/assets/css/studiobaff.css', [ 'sb-fonts' ], SB_VERSION );
	/* Handy-Menü (Salient Off-Canvas) schwarz-weiß */
	wp_add_inline_style( 'sb', 'html body #slide-out-widget-area,html body #slide-out-widget-area-bg,html body #slide-out-widget-area-bg.fullscreen,html body #slide-out-widget-area .inner{background-color:#111!important}html body #slide-out-widget-area :is(.menu,.off-canvas-menu-container) li a{color:#fff!important;font-size:clamp(32px,9vw,44px)!important;line-height:1.15!important;letter-spacing:-.02em!important;opacity:1!important}html body #slide-out-widget-area :is(.menu,.off-canvas-menu-container) li a:hover{color:#9a9a9a!important}html body #slide-out-widget-area .bottom-meta-wrap a,html body #slide-out-widget-area p{color:#bbb!important}html body #slide-out-widget-area .slide_out_area_close,html body #slide-out-widget-area .slide_out_area_close span{color:#fff!important;background:none!important}html body #slide-out-widget-area .inner{padding-top:24px!important}' );
	/* Überschriften in Franklin Gothic (ATF) (Adobe Fonts, Webprojekt). Leere Kit-ID = zurück zu Instrument Serif. */
	$kit = preg_replace( '/[^a-z0-9]/', '', (string) get_theme_mod( 'sb_adobe_kit', 'eqg1ieu' ) );
	if ( $kit !== '' ) {
		wp_enqueue_style( 'sb-adobe', 'https://use.typekit.net/' . $kit . '.css', [], null );
		wp_add_inline_style( 'sb', ':root{--sb-serif:"franklin-gothic-condensed","Inter Tight",system-ui,sans-serif}.sb h1,.sb h2,.sb h3,.sb .sb-serif{letter-spacing:-.02em}html body :is(.sb,.sb-slide,.sb-hero,.sb-pg,.sb-ctpage,.sb-teaser) :is(h1,h2,h3,.sb-state p,.sb-cl p) :is(em,i){font-weight:600!important}html body #header-outer :is(#top nav,.sf-menu,.secondary-header-text) a,html body #slide-out-widget-area :is(.menu,.off-canvas-menu-container,.inner) a,html body #header-outer #mobile-menu a{font-family:var(--sb-serif)!important;font-weight:400!important;letter-spacing:0!important}html body .sb :is(h1,h2,h3,.sb-serif,.sb-state p,.sb-cl p){letter-spacing:-.03em!important;word-spacing:-.04em}html body .sb :is(.sb-state p,.sb-cl p){word-spacing:0}html body .sb h1{letter-spacing:-.035em!important;word-spacing:-.07em;line-height:.98}' );
	}
	$acc = sanitize_hex_color( get_theme_mod( 'sb_accent', '#111111' ) ) ?: '#111111';
	$rgb = sscanf( strlen( $acc ) === 4 ? preg_replace( '/#(.)(.)(.)/', '#$1$1$2$2$3$3', $acc ) : $acc, '#%02x%02x%02x' );
	$ink = ( 0.299 * $rgb[0] + 0.587 * $rgb[1] + 0.114 * $rgb[2] ) > 160 ? '#111' : '#fff'; // Text auf der Akzentfarbe
	$sat = max( $rgb ) - min( $rgb );
	$hl  = $sat < 40 ? 'var(--sb-mute)' : $acc; // Schwarz/Grau/Sand: Hover in Grau, Buntfarbe: Hover in der Farbe
	wp_add_inline_style( 'sb', ":root{--sb-acc:$acc;--sb-acc-ink:$ink;--sb-hl:$hl}" );
	wp_enqueue_script( 'sb', SB_URI . '/assets/js/studiobaff.js', [], SB_VERSION, [ 'in_footer' => true, 'strategy' => 'defer' ] );
	wp_add_inline_script( 'sb', 'window.sbI18n=' . wp_json_encode( [ 'chapters' => sb_t( 'Kapitel' ) ] ) . ';', 'before' );
}, 100 );

/* Einblenden vorbereiten, bevor etwas gezeichnet wird (sonst blitzt Inhalt kurz auf). Ohne „Bewegung reduzieren“.
   Sicherung: Läuft studiobaff.js nicht binnen 3 s (Fehler, verzögertes JS), wird alles wieder sichtbar.
   Ganz am Ende des <head>: Salient setzt dort vorher die Klassenliste von <html> fest auf „js“ und würde sb-anim löschen. */
add_action( 'wp_head', function () {
	echo "<script>(function(d){if(window.matchMedia&&!matchMedia('(prefers-reduced-motion: reduce)').matches){d.classList.add('sb-anim');setTimeout(function(){if(!d.classList.contains('sb-ready'))d.classList.remove('sb-anim')},3000)}})(document.documentElement)</script>\n";
}, PHP_INT_MAX );

/* Schriften früh laden (selbst gehostet, keine Google-Verbindung). */
add_action( 'wp_head', function () {
	echo '<link rel="preconnect" href="https://use.typekit.net" crossorigin>' . "\n";
	$pre = get_theme_mod( 'sb_adobe_kit', 'eqg1ieu' ) ? [ 'InterTight.woff2' ] : [ 'InstrumentSerif-400.woff2', 'InterTight.woff2' ];
	foreach ( $pre as $f ) {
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

/* Akzentfarbe im Customizer: Design → Customizer → Farben → „studiobaff Akzentfarbe“ */
add_action( 'customize_register', function ( $c ) {
	$c->add_setting( 'sb_accent', [ 'default' => '#111111', 'sanitize_callback' => 'sanitize_hex_color' ] );
	$c->add_control( new WP_Customize_Color_Control( $c, 'sb_accent', [
		'label'       => 'studiobaff Akzentfarbe',
		'description' => 'Kontakt-Kapitel, Text-Kacheln, Links beim Überfahren. Standard #111111 Schwarz. Alternativen: #ff4f1a Signalorange, #1f3d30 Tannengrün, #e7e1d6 Sand.',
		'section'     => 'colors',
	] ) );
} );
