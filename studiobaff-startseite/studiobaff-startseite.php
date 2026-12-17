<?php
/**
 * Plugin Name: studiobaff – Startseite (erstes Kapitel)
 * Description: Zeigt auf der Startseite nur das erste Kapitel des neuen Auftritts: Logo, „Wir machen Komplexes sichtbar.“, Einleitung, Bild und Fußzeile – ohne Menü. Alle anderen Seiten bleiben unverändert. Inhalt und Gestaltung lassen sich über die REST-API (Einstellungen sb_startseite_*) aktualisieren. Deaktivieren stellt die alte Startseite sofort wieder her.
 * Version: 1.2.2
 * Requires PHP: 7.4
 * Author: studiobaff
 * License: GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

const SB_STARTSEITE_VERSION = '1.2.2';

/** Eingebaute Gestaltung. Gilt, solange die Einstellung sb_startseite_css leer ist. */
function sb_startseite_default_css() {
	return <<<'CSS'
*{box-sizing:border-box;min-width:0}
body{margin:0;background:#fff;color:#111;font:16px/1.55 "Inter Tight",system-ui,-apple-system,sans-serif;-webkit-font-smoothing:antialiased;display:flex;flex-direction:column;min-height:100svh;overflow-x:clip}
a{color:inherit;text-decoration:none}
a:hover{text-decoration:underline;text-underline-offset:3px}
:focus-visible{outline:2px solid #111;outline-offset:3px}
.w{width:100%;max-width:1440px;margin:0 auto;padding:0 clamp(16px,4vw,48px)}
header .w{display:flex;align-items:center;height:72px}
.logo{font-family:"Helvetica Neue",Helvetica,"Inter Tight",Arial,sans-serif;font-weight:300;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;font-size:22px;letter-spacing:-.02em}
main{flex:1;display:flex;flex-direction:column}
h1{font-family:"Instrument Serif",Georgia,serif;font-weight:400;font-size:clamp(54px,min(8.5vw,13vh),160px);line-height:1.02;letter-spacing:-.01em;margin:0;padding:clamp(16px,4vh,48px) 0 clamp(16px,2.5vh,32px);max-width:12ch}
h1 em{font-style:italic}
.lead{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:24px;align-items:end;padding-bottom:clamp(24px,4vw,48px)}
.lead p{margin:0;font-size:clamp(18px,1.6vw,22px);line-height:1.4;max-width:34ch}
.lead p+p{justify-self:end;text-align:right;font-size:15px;color:#6b6b6b}
figure{flex:1;min-height:34vh;margin:0;position:relative;overflow:hidden;background:#222}
figure img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block}
.cr{position:absolute;right:8px;bottom:12px;writing-mode:vertical-rl;transform:rotate(180deg);font-size:11px;letter-spacing:.02em;color:#fff;opacity:.85;text-shadow:0 0 6px rgba(0,0,0,.6);white-space:nowrap}
footer{background:#111;color:#9a9a96;font-size:12px;letter-spacing:.01em}
footer .w{display:flex;flex-wrap:wrap;justify-content:space-between;gap:6px 24px;padding-block:12px 14px}
footer span{display:flex;flex-wrap:wrap;gap:4px 18px}
footer a:hover{color:#fff}
@media(max-width:900px){.lead{grid-template-columns:minmax(0,1fr)}.lead p+p{justify-self:start;text-align:left}figure{min-height:56vh;flex:none}}
@media(prefers-reduced-motion:no-preference){h1{animation:in 1.2s cubic-bezier(.2,.7,.2,1) both}@keyframes in{from{opacity:0;transform:translateY(24px)}}}
.logo{display:inline-flex;align-items:center;gap:12px}.logo .home{flex:none;display:block}
CSS;
}

/**
 * Eingebauter Inhalt (alles zwischen <body> und </body>). Gilt, solange sb_startseite_body leer ist.
 * Platzhalter: {{home}} Startseiten-URL, {{assets}} Plugin-Ordner assets/, {{v}} Version, {{email}} geschützte Mailadresse.
 */
function sb_startseite_default_body() {
	return <<<'HTML'
<header><div class="w"><a class="logo" href="{{home}}"><svg class="home" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>studiobaff</a></div></header>
<main>
 <div class="w">
  <h1>Wir machen Komplexes <em>sichtbar.</em></h1>
  <div class="lead">
   <p>Fotografie, 3D, Film, Spatial Capture und digitale Anwendungen – für Vorhaben, die erklärt werden wollen.</p>
   <p>Infrastruktur · Architektur · Kultur · Design · Web<br>Seit über 25 Jahren, Wien</p>
  </div>
 </div>
 <figure><img src="{{assets}}hero.jpg?v={{v}}" width="1800" height="1202" alt="Bahnhof Hennersdorf bei Nacht, Lichtspuren auf der Straße" fetchpriority="high"><span class="cr">Fotografie: studiobaff</span></figure>
</main>
<footer><div class="w">
 <span><span>studiobaff.com OG · Gentzgasse 6/17 · 1180 Wien</span><a href="mailto:{{email}}">{{email}}</a><a href="tel:+4369917600606">+43 699 1760 0606</a></span>
 <span><a href="{{home}}impressum/">Impressum</a><a href="{{home}}datenschutzerklaerung/">Datenschutz</a></span>
</div></footer>
HTML;
}

/**
 * Einstellungen, die Administratoren über /wp-json/wp/v2/settings ändern können.
 * Leerer Wert = eingebaute Fassung.
 */
add_action( 'init', function () {
	$fields = array(
		'sb_startseite_title' => 'Seitentitel (Browser-Tab, Vorschau in sozialen Medien)',
		'sb_startseite_desc'  => 'Kurzbeschreibung für Suchmaschinen',
		'sb_startseite_css'   => 'CSS der Startseite',
		'sb_startseite_body'  => 'HTML der Startseite (zwischen <body> und </body>)',
	);
	foreach ( $fields as $name => $label ) {
		register_setting(
			'sb_startseite',
			$name,
			array(
				'type'              => 'string',
				'description'       => $label,
				'default'           => '',
				'show_in_rest'      => true,
				'sanitize_callback' => function ( $value ) use ( $name ) {
					$value = (string) $value;
					if ( 'sb_startseite_css' === $name ) {
						return str_ireplace( '</style', '', wp_strip_all_tags( $value ) );
					}
					if ( 'sb_startseite_body' === $name ) {
						return current_user_can( 'unfiltered_html' ) ? $value : wp_kses_post( $value );
					}
					return sanitize_text_field( $value );
				},
			)
		);
	}
} );

/**
 * Manche Server geben den Header „Authorization“ nicht an PHP weiter. Dann funktionieren
 * Anwendungspasswörter nicht. Ersatzweise wird „X-Sb-Auth: benutzer:anwendungspasswort“ akzeptiert –
 * geprüft wird genau wie bei WordPress-Anwendungspasswörtern, nur für REST-Anfragen.
 */
add_filter( 'determine_current_user', function ( $user_id ) {
	if ( $user_id || empty( $_SERVER['HTTP_X_SB_AUTH'] ) || ! wp_is_application_passwords_available() ) {
		return $user_id;
	}
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';
	if ( false === strpos( $uri, '/wp-json/' ) && false === strpos( $uri, 'rest_route=' ) ) {
		return $user_id;
	}
	$raw = trim( wp_unslash( $_SERVER['HTTP_X_SB_AUTH'] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	if ( 0 === stripos( $raw, 'basic ' ) ) {
		$raw = (string) base64_decode( substr( $raw, 6 ), true );
	}
	$pos = strpos( $raw, ':' );
	if ( false === $pos ) {
		return $user_id;
	}
	$user = wp_authenticate_application_password( null, substr( $raw, 0, $pos ), substr( $raw, $pos + 1 ) );
	return ( $user instanceof WP_User ) ? $user->ID : $user_id;
}, 30 );

/**
 * Einrichtung des Child Themes ohne Serverzugang:
 * POST /wp-json/sb-startseite/v1/setup  { "args": ["schreiben", "alle"] }  – ohne args = Probelauf.
 * Führt wp-content/themes/studiobaff-child/tools/setup.php aus (sonst nur per WP-CLI möglich)
 * und gibt das Protokoll zurück. Nur für Administratoren.
 */
add_action( 'rest_api_init', function () {
	register_rest_route(
		'sb-startseite/v1',
		'/setup',
		array(
			'methods'             => 'POST',
			'permission_callback' => function () {
				return current_user_can( 'manage_options' );
			},
			'callback'            => function ( WP_REST_Request $req ) {
				$file = get_theme_root() . '/studiobaff-child/tools/setup.php';
				if ( ! is_readable( $file ) ) {
					return new WP_Error( 'sb_no_theme', 'Child Theme studiobaff-child ist nicht installiert.', array( 'status' => 404 ) );
				}
				if ( ! class_exists( 'WP_CLI', false ) ) {
					require_once __DIR__ . '/includes/wp-cli-shim.php';
				}
				SB_Setup_Log::$l = array();
				$args = array_values( array_intersect( (array) $req->get_param( 'args' ), array( 'schreiben', 'alle' ) ) );
				if ( function_exists( 'set_time_limit' ) ) {
					@set_time_limit( 600 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
				}
				$t = microtime( true );
				try {
					( function () use ( $file, $args ) {
						include $file;
					} )();
				} catch ( Throwable $e ) {
					SB_Setup_Log::$l[] = 'Fehler: ' . $e->getMessage();
				}
				return array(
					'args'     => $args,
					'sekunden' => round( microtime( true ) - $t, 1 ),
					'log'      => SB_Setup_Log::$l,
				);
			},
		)
	);
} );

class SB_Setup_Log {
	/** @var string[] */
	public static $l = array();
}

add_action( 'template_redirect', function () {
	if ( ! is_front_page() || is_admin() || is_feed() || wp_doing_ajax() ) {
		return;
	}
	// Angemeldete Redakteure können die alte Startseite mit ?alt ansehen.
	if ( isset( $_GET['alt'] ) && current_user_can( 'edit_pages' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$u     = plugin_dir_url( __FILE__ ) . 'assets/';
	$home  = home_url( '/' );
	$v     = SB_STARTSEITE_VERSION;
	$title = get_option( 'sb_startseite_title', '' );
	$title = '' !== $title ? $title : 'studiobaff – Wir machen Komplexes sichtbar.';
	$desc  = get_option( 'sb_startseite_desc', '' );
	$desc  = '' !== $desc ? $desc : 'Fotografie, 3D, Film, Spatial Capture und digitale Anwendungen – für Vorhaben, die erklärt werden wollen.';
	$css   = get_option( 'sb_startseite_css', '' );
	$css   = '' !== trim( $css ) ? $css : sb_startseite_default_css();
	$body  = get_option( 'sb_startseite_body', '' );
	$body  = '' !== trim( $body ) ? $body : sb_startseite_default_body();
	$body  = strtr(
		$body,
		array(
			'{{home}}'   => esc_url( $home ),
			'{{assets}}' => esc_url( $u ),
			'{{v}}'      => esc_attr( $v ),
			'{{email}}'  => antispambot( 'office@studiobaff.com' ),
		)
	);
	status_header( 200 );
	nocache_headers();
	header( 'Content-Type: text/html; charset=utf-8' );
	?>
<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="generator" content="studiobaff-startseite <?php echo esc_attr( $v ); ?>">
<title><?php echo esc_html( $title ); ?></title>
<meta name="description" content="<?php echo esc_attr( $desc . ' studiobaff, Wien.' ); ?>">
<meta property="og:title" content="<?php echo esc_attr( $title ); ?>">
<meta property="og:description" content="<?php echo esc_attr( $desc ); ?>">
<meta property="og:image" content="<?php echo esc_url( $u . 'hero.jpg' ); ?>">
<meta property="og:url" content="<?php echo esc_url( $home ); ?>">
<link rel="canonical" href="<?php echo esc_url( $home ); ?>">
<?php if ( function_exists( 'get_site_icon_url' ) && get_site_icon_url() ) : ?>
<link rel="icon" href="<?php echo esc_url( get_site_icon_url( 32 ) ); ?>" sizes="32x32">
<link rel="apple-touch-icon" href="<?php echo esc_url( get_site_icon_url( 180 ) ); ?>">
<?php endif; ?>
<link rel="preload" href="<?php echo esc_url( $u . 'InstrumentSerif-400.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
<style>
@font-face{font-family:'Instrument Serif';font-style:normal;font-weight:400;font-display:swap;src:url(<?php echo esc_url( $u . 'InstrumentSerif-400.woff2' ); ?>) format('woff2')}
@font-face{font-family:'Instrument Serif';font-style:italic;font-weight:400;font-display:swap;src:url(<?php echo esc_url( $u . 'InstrumentSerif-400i.woff2' ); ?>) format('woff2')}
@font-face{font-family:'Inter Tight';font-style:normal;font-weight:300 600;font-display:swap;src:url(<?php echo esc_url( $u . 'InterTight.woff2' ); ?>) format('woff2')}
<?php echo $css; // phpcs:ignore WordPress.Security.EscapeOutput -- von Administratoren gepflegtes CSS, beim Speichern bereinigt ?>

</style>
</head>
<body>
<?php echo $body; // phpcs:ignore WordPress.Security.EscapeOutput -- von Administratoren gepflegtes HTML ?>

</body>
</html>
	<?php
	exit;
}, 1 );
