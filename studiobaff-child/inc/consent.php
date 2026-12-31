<?php
/**
 * Einwilligung für Google Analytics (GA4) und Videos auf Klick.
 * Ersetzt Borlabs Cookie. Vor der Zustimmung wird nichts von Google geladen.
 * Der Banner ist für alle Besucher gleich im HTML vorbereitet und daher mit dem Seitencache verträglich.
 */

defined( 'ABSPATH' ) || exit;

define( 'SB_GA_ID', 'G-R9WGKGSJZ6' );
define( 'SB_CONSENT_VERSION', 1 ); // erhöhen, wenn sich Zweck oder Dienste ändern: dann wird neu gefragt

/* Site Kit darf GA4 nicht selbst ausgeben, das übernimmt consent.js nach der Zustimmung. */
add_filter( 'googlesitekit_analytics-4_tag_blocked', '__return_true' );

function sb_consent_texts() {
	$t = [
		'de' => [ 'Wir möchten mit Google Analytics messen, wie unsere Website genutzt wird. Dabei werden Cookies gesetzt und Daten an Google übertragen, auch in die USA. Das passiert nur, wenn du zustimmst. Du kannst das jederzeit ändern.', 'Ablehnen', 'Akzeptieren', 'Cookie-Einstellungen', 'Datenschutz', 'Inhalt laden', 'Beim Laden werden Daten an %s übertragen.' ],
		'en' => [ 'We would like to use Google Analytics to measure how our website is used. This sets cookies and transfers data to Google, including to the USA. It only happens if you agree. You can change this at any time.', 'Decline', 'Accept', 'Cookie settings', 'Privacy', 'Load content', 'Loading transfers data to %s.' ],
		'es' => [ 'Nos gustaría usar Google Analytics para medir el uso de nuestra web. Se instalan cookies y se transfieren datos a Google, también a EE. UU. Solo ocurre si aceptas. Puedes cambiarlo en cualquier momento.', 'Rechazar', 'Aceptar', 'Configuración de cookies', 'Privacidad', 'Cargar contenido', 'Al cargar se transfieren datos a %s.' ],
		'fr' => [ 'Nous souhaitons utiliser Google Analytics pour mesurer l’utilisation de notre site. Des cookies sont déposés et des données sont transmises à Google, y compris aux États-Unis, uniquement si vous acceptez. Vous pouvez modifier ce choix à tout moment.', 'Refuser', 'Accepter', 'Paramètres des cookies', 'Confidentialité', 'Charger le contenu', 'Le chargement transmet des données à %s.' ],
		'it' => [ 'Vorremmo usare Google Analytics per misurare l’utilizzo del nostro sito. Vengono impostati cookie e trasferiti dati a Google, anche negli USA, solo se accetti. Puoi cambiare idea in qualsiasi momento.', 'Rifiuta', 'Accetta', 'Impostazioni cookie', 'Privacy', 'Carica contenuto', 'Il caricamento trasferisce dati a %s.' ],
		'pt' => [ 'Gostaríamos de usar o Google Analytics para medir a utilização do nosso site. São definidos cookies e transferidos dados para a Google, também para os EUA, apenas se aceitar. Pode alterar a escolha a qualquer momento.', 'Recusar', 'Aceitar', 'Definições de cookies', 'Privacidade', 'Carregar conteúdo', 'Ao carregar são transferidos dados para %s.' ],
		'nl' => [ 'We willen met Google Analytics meten hoe onze website wordt gebruikt. Daarbij worden cookies geplaatst en gegevens naar Google verzonden, ook naar de VS. Dat gebeurt alleen als je akkoord gaat. Je kunt dit altijd wijzigen.', 'Weigeren', 'Accepteren', 'Cookie-instellingen', 'Privacy', 'Inhoud laden', 'Bij het laden worden gegevens naar %s verzonden.' ],
		'no' => [ 'Vi ønsker å bruke Google Analytics til å måle hvordan nettstedet vårt brukes. Da settes informasjonskapsler, og data overføres til Google, også til USA. Det skjer bare hvis du godtar. Du kan endre valget når som helst.', 'Avslå', 'Godta', 'Innstillinger for informasjonskapsler', 'Personvern', 'Last inn innhold', 'Ved innlasting overføres data til %s.' ],
		'cs' => [ 'Rádi bychom pomocí Google Analytics měřili, jak se náš web používá. Ukládají se přitom cookies a data se předávají společnosti Google, i do USA. Děje se tak jen s vaším souhlasem. Volbu můžete kdykoli změnit.', 'Odmítnout', 'Přijmout', 'Nastavení cookies', 'Ochrana údajů', 'Načíst obsah', 'Při načtení se předávají data službě %s.' ],
		'sk' => [ 'Radi by sme pomocou Google Analytics merali, ako sa náš web používa. Ukladajú sa pritom cookies a údaje sa prenášajú spoločnosti Google, aj do USA. Deje sa tak len s vaším súhlasom. Voľbu môžete kedykoľvek zmeniť.', 'Odmietnuť', 'Prijať', 'Nastavenia cookies', 'Ochrana údajov', 'Načítať obsah', 'Pri načítaní sa prenášajú údaje službe %s.' ],
		'hu' => [ 'A Google Analytics segítségével szeretnénk mérni weboldalunk használatát. Ehhez sütiket helyezünk el, és adatokat továbbítunk a Google-nak, az USA-ba is. Ez csak az Ön hozzájárulásával történik, amelyet bármikor módosíthat.', 'Elutasítás', 'Elfogadás', 'Sütibeállítások', 'Adatvédelem', 'Tartalom betöltése', 'Betöltéskor adatokat továbbítunk ide: %s.' ],
		'ja' => [ '当サイトの利用状況を測定するため、Google アナリティクスを使用したいと考えています。同意された場合のみ Cookie が設定され、データが米国を含む Google に送信されます。設定はいつでも変更できます。', '拒否する', '同意する', 'Cookie 設定', 'プライバシー', 'コンテンツを読み込む', '読み込むと %s にデータが送信されます。' ],
	];
	$l = function_exists( 'pll_current_language' ) ? (string) pll_current_language( 'slug' ) : 'de';
	return array_combine( [ 'text', 'no', 'yes', 'settings', 'privacy', 'load', 'note' ], $t[ $l ] ?? $t['en'] );
}

add_action( 'wp_enqueue_scripts', function () {
	$t = sb_consent_texts();
	wp_enqueue_style( 'sb-consent', SB_URI . '/assets/css/consent.css', [], SB_VERSION );
	wp_enqueue_script( 'sb-consent', SB_URI . '/assets/js/consent.js', [], SB_VERSION, [ 'in_footer' => true, 'strategy' => 'defer' ] );
	wp_add_inline_script( 'sb-consent', 'window.sbConsent=' . wp_json_encode( [
		'ga'      => SB_GA_ID,
		'version' => SB_CONSENT_VERSION,
		'privacy' => home_url( '/about-2/datenschutzerklaerung/' ),
		't'       => $t,
	] ) . ';', 'before' );
}, 110 );

/* Platzhalter statt iframe. Erst der Klick lädt den Anbieter.
   $poster = Bild aus der eigenen Mediathek: sofort sichtbar, ohne Verbindung zum Anbieter. */
function sb_consent_embed( $src, $title, $poster = 0, $reel = '' ) {
	$t     = sb_consent_texts();
	$host  = (string) wp_parse_url( $src, PHP_URL_HOST );
	$name  = strpos( $host, 'vimeo' ) !== false ? 'Vimeo' : ( strpos( $host, 'youtube' ) !== false ? 'YouTube' : $host );
	$film  = in_array( $name, [ 'Vimeo', 'YouTube' ], true );
	$img   = $poster ? wp_get_attachment_image( $poster, 'sb-wide', false, [ 'class' => 'sb-poster skip-lazy', 'loading' => 'eager', 'fetchpriority' => 'high', 'data-no-lazy' => '1', 'sizes' => '100vw', 'alt' => '' ] ) : '';
	$reel  = $img !== '' ? $reel : ''; // stummer Kurzfilm über dem Titelbild, von sb_reel_video()
	$class = 'sb-load' . ( $img !== '' ? ' sb-has-poster' : '' ) . ( $reel !== '' ? ' sb-reel' : '' );
	$btn   = $film && $img !== ''
		? sprintf( '<button type="button" class="sb-play" aria-label="%s"><span aria-hidden="true">▶</span></button>', esc_attr( $title ) )
		: sprintf( '<button type="button">%s</button>', esc_html( $t['load'] ) );
	return sprintf(
		'<div class="%s" data-src="%s" data-title="%s">%s%s<p>%s</p><noscript><a href="%s">%s</a></noscript></div>',
		esc_attr( $class ), esc_url( $src ), esc_attr( $title ), $img . $reel, $btn, esc_html( sprintf( $t['note'], $name ) ), esc_url( $src ), esc_html( $title )
	);
}
