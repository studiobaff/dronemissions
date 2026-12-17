<?php
/**
 * Template Name: studiobaff – Teaser (schwarz)
 * Template Post Type: page
 *
 * Nur Logo, große Headline und Footer. Headline = Seitentitel-Feld „Headline“ (Inhalt der Seite),
 * kursiv mit <em>. Leer: „Wir machen Komplexes <em>sichtbar.</em>“
 */
defined( 'ABSPATH' ) || exit;

// Salient-Styles auf dieser Seite nicht laden – nur Schriften und Teaser-CSS.
add_action( 'wp_enqueue_scripts', function () {
	foreach ( wp_styles()->queue as $h ) {
		if ( 'sb-fonts' !== $h && ! str_contains( $h, 'borlabs' ) ) { // Cookie-Banner behält sein CSS
			wp_dequeue_style( $h );
		}
	}
	wp_dequeue_script( 'sb' );
}, 999 );

$headline = trim( wp_strip_all_tags( get_post_field( 'post_content', get_the_ID() ), false ) ) !== ''
	? wp_kses( get_post_field( 'post_content', get_the_ID() ), [ 'em' => [], 'br' => [] ] )
	: 'Wir machen Komplexes <em>sichtbar.</em>';
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
<style>
html,body{height:100%}
body.sb-teaser{margin:0;background:#111;color:#fff;font:15px/1.5 "Inter Tight",system-ui,sans-serif;display:grid;grid-template-rows:auto 1fr auto;min-height:100svh;overflow-x:clip}
.sb-teaser *{box-sizing:border-box}
.sb-teaser :focus-visible{outline:2px solid #fff;outline-offset:3px}
.sb-teaser a{color:inherit;text-decoration:none}.sb-teaser a:hover{color:#fff;text-decoration:underline;text-underline-offset:3px}
.sb-teaser .w{width:100%;max-width:1440px;margin:0 auto;padding:0 clamp(16px,4vw,48px)}
.sb-teaser header .w{display:flex;align-items:center;height:72px}
.sb-teaser .logo{font-family:"Helvetica Neue",Helvetica,Arial,sans-serif;font-weight:300;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;font-size:22px;letter-spacing:-.02em}
.sb-teaser main{display:flex;align-items:center}
.sb-teaser h1{font-family:"Instrument Serif",Georgia,serif;font-weight:400;font-size:clamp(60px,13vw,220px);line-height:.98;letter-spacing:-.015em;margin:0;max-width:11ch;color:inherit}
.sb-teaser h1 em{font-style:italic}
.sb-teaser footer .w{display:flex;flex-wrap:wrap;justify-content:space-between;gap:12px 32px;padding-block:24px 28px;border-top:1px solid #2a2a2a;color:#9a9a96;font-size:14px}
.sb-teaser footer span{display:flex;flex-wrap:wrap;gap:8px 24px}
@media(max-width:600px){.sb-teaser h1{font-size:18vw}}
@media(prefers-reduced-motion:no-preference){.sb-teaser h1{animation:sbin 1.2s cubic-bezier(.2,.7,.2,1) both}@keyframes sbin{from{opacity:0;transform:translateY(24px)}}}
</style>
</head>
<body <?php body_class( 'sb-teaser' ); ?>>
<?php wp_body_open(); ?>
<header><div class="w"><a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">studiobaff</a></div></header>
<main><div class="w"><h1><?php echo $headline; // phpcs:ignore WordPress.Security.EscapeOutput -- wp_kses ?></h1></div></main>
<footer><div class="w">
	<span><span>studiobaff.com OG · Gentzgasse 6/17 · 1180 Wien</span><a href="mailto:office@studiobaff.com">office@studiobaff.com</a><a href="tel:+4319521930">+43 1 952 1930</a></span>
	<span><a href="<?php echo esc_url( home_url( '/impressum/' ) ); ?>">Impressum</a><a href="<?php echo esc_url( home_url( '/datenschutzerklaerung/' ) ); ?>">Datenschutz</a></span>
</div></footer>
<?php wp_footer(); ?>
</body>
</html>
