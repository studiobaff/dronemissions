<?php
/**
 * Plugin Name: studiobaff – Startseite (erstes Kapitel)
 * Description: Zeigt auf der Startseite nur das erste Kapitel des neuen Auftritts: Logo, „Wir schaffen Bilder für Neues, Spezielles und schwer Fassbares – und machen es verständlich.“, Einleitung, Showreel (stumme Schleife, Standbild bei reduzierter Bewegung) und Fußzeile – ohne Menü. Alle anderen Seiten bleiben unverändert. Deaktivieren stellt die alte Startseite sofort wieder her.
 * Version: 1.2.0
 * Requires PHP: 7.4
 * Author: studiobaff
 * License: GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

add_action( 'template_redirect', function () {
	if ( ! is_front_page() || is_admin() || is_feed() || wp_doing_ajax() ) {
		return;
	}
	// Angemeldete Redakteure können die alte Startseite mit ?alt ansehen.
	if ( isset( $_GET['alt'] ) && current_user_can( 'edit_pages' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$u    = plugin_dir_url( __FILE__ ) . 'assets/';
	$home = home_url( '/' );
	$v    = '1.2.0';
	status_header( 200 );
	nocache_headers();
	header( 'Content-Type: text/html; charset=utf-8' );
	?>
<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>studiobaff – Wir schaffen Bilder für Neues, Spezielles und schwer Fassbares – und machen es verständlich.</title>
<meta name="description" content="Fotografie, 3D, Film, räumliche Erfassung und digitale Anwendungen – für Vorhaben, die erklärt werden wollen. studiobaff, Wien.">
<meta property="og:title" content="studiobaff – Wir schaffen Bilder für Neues, Spezielles und schwer Fassbares – und machen es verständlich.">
<meta property="og:description" content="Fotografie, 3D, Film, räumliche Erfassung und digitale Anwendungen – für Vorhaben, die erklärt werden wollen.">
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
@font-face{font-family:'Inter Tight';font-style:normal;font-weight:400 600;font-display:swap;src:url(<?php echo esc_url( $u . 'InterTight.woff2' ); ?>) format('woff2')}
*{box-sizing:border-box;min-width:0}
body{margin:0;background:#fff;color:#111;font:16px/1.55 "Inter Tight",system-ui,-apple-system,sans-serif;-webkit-font-smoothing:antialiased;display:flex;flex-direction:column;min-height:100svh;overflow-x:clip}
a{color:inherit;text-decoration:none}
a:hover{text-decoration:underline;text-underline-offset:3px}
:focus-visible{outline:2px solid #111;outline-offset:3px}
.w{width:100%;max-width:1440px;margin:0 auto;padding:0 clamp(16px,4vw,48px)}
header .w{display:flex;align-items:center;height:72px}
.logo{font-family:"Helvetica Neue",Helvetica,Arial,sans-serif;font-weight:400;font-size:22px;letter-spacing:-.02em}
main{flex:1;display:flex;flex-direction:column}
h1{font-family:"Instrument Serif",Georgia,serif;font-weight:400;font-size:clamp(40px,min(5.8vw,8.6vh),112px);line-height:1.04;letter-spacing:-.01em;margin:0;padding:clamp(16px,4vh,48px) 0 clamp(16px,2.5vh,32px);max-width:19ch}
h1 em{font-style:italic}
.lead{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:24px;align-items:end;padding-bottom:clamp(24px,4vw,48px)}
.lead p{margin:0;font-size:clamp(18px,1.6vw,22px);line-height:1.4;max-width:34ch}
.lead p+p{justify-self:end;text-align:right;font-size:15px;color:#6b6b6b}
figure{flex:1;min-height:34vh;margin:0;position:relative;overflow:hidden;background:#222}
figure img,figure video{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block}
.pp{position:absolute;left:clamp(16px,4vw,48px);bottom:14px;width:44px;height:44px;border:0;border-radius:50%;background:rgba(0,0,0,.45);color:#fff;font:14px/1 "Inter Tight",sans-serif;cursor:pointer}
.pp:hover{background:rgba(0,0,0,.7)}.pp[hidden]{display:none}
.cr{position:absolute;right:8px;bottom:12px;writing-mode:vertical-rl;transform:rotate(180deg);font-size:11px;letter-spacing:.02em;color:#fff;opacity:.85;text-shadow:0 0 6px rgba(0,0,0,.6);white-space:nowrap}
footer{background:#111;color:#9a9a96;font-size:14px}
footer .w{display:flex;flex-wrap:wrap;justify-content:space-between;gap:12px 32px;padding-block:24px 28px}
footer span{display:flex;flex-wrap:wrap;gap:8px 24px}
footer a:hover{color:#fff}
@media(max-width:900px){.lead{grid-template-columns:minmax(0,1fr)}.lead p+p{justify-self:start;text-align:left}figure{min-height:56vh;flex:none}}
@media(prefers-reduced-motion:no-preference){h1{animation:in 1.2s cubic-bezier(.2,.7,.2,1) both}@keyframes in{from{opacity:0;transform:translateY(24px)}}}
</style>
</head>
<body>
<header><div class="w"><a class="logo" href="<?php echo esc_url( $home ); ?>">studiobaff</a></div></header>
<main>
 <div class="w">
  <h1>Wir schaffen Bilder für <em>Neues, Spezielles und schwer Fassbares</em> – und machen es verständlich.</h1>
  <div class="lead">
   <p>Fotografie, 3D, Film, räumliche Erfassung und digitale Anwendungen – für Vorhaben, die erklärt werden wollen.</p>
   <p>Infrastruktur · Architektur · Kultur · Handel<br>Seit über 25 Jahren, Wien</p>
  </div>
 </div>
 <figure>
  <video id="reel" muted loop playsinline preload="none" poster="<?php echo esc_url( $u . 'reel-poster.jpg?v=' . $v ); ?>" aria-label="Showreel: Ausschnitte aus Projekten 2021–2026" data-src="<?php echo esc_url( $u . 'reel-1080.mp4?v=' . $v ); ?>" data-src-mobil="<?php echo esc_url( $u . 'reel-720.mp4?v=' . $v ); ?>"></video>
  <noscript><img src="<?php echo esc_url( $u . 'reel-poster.jpg?v=' . $v ); ?>" width="1920" height="1080" alt=""></noscript>
  <button class="pp" type="button" hidden aria-label="Video anhalten">❚❚</button>
  <span class="cr">Film: studiobaff</span>
 </figure>
</main>
<footer><div class="w">
 <span><span>studiobaff.com OG · Gentzgasse 6/17 · 1180 Wien</span><a href="mailto:<?php echo esc_attr( antispambot( 'office@studiobaff.com' ) ); ?>"><?php echo esc_html( antispambot( 'office@studiobaff.com' ) ); ?></a><a href="tel:+4319521930">+43 1 952 1930</a></span>
 <span><a href="<?php echo esc_url( home_url( '/impressum/' ) ); ?>">Impressum</a><a href="<?php echo esc_url( home_url( '/datenschutzerklaerung/' ) ); ?>">Datenschutz</a></span>
</div></footer>
<script>
{
 const v = document.getElementById('reel'), b = document.querySelector('.pp');
 const still = matchMedia('(prefers-reduced-motion: reduce)').matches || (navigator.connection && navigator.connection.saveData);
 if (v && !still) {
  v.src = matchMedia('(max-width: 900px)').matches ? v.dataset.srcMobil : v.dataset.src;
  v.play().then(() => { b.hidden = false; }).catch(() => {});
  b.addEventListener('click', () => {
   if (v.paused) { v.play(); b.textContent = '❚❚'; b.ariaLabel = 'Video anhalten'; }
   else { v.pause(); b.textContent = '▶'; b.ariaLabel = 'Video abspielen'; }
  });
 }
}
</script>
</body>
</html>
	<?php
	exit;
}, 1 );
