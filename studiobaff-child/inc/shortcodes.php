<?php
defined( 'ABSPATH' ) || exit;

/*
 * Bausteine für Seiten. Funktionieren im klassischen Editor, in Gutenberg (Shortcode-Block)
 * und in WPBakery (eigene Elemente unter „studiobaff“).
 *
 * [sb_hero bild="123" lead="…" info="…"]Wir machen Komplexes <em>sichtbar.</em>[/sb_hero]
 *   Showreel statt Bild: video="ID oder URL (MP4, 1080p)" video_mobil="ID oder URL (720p)" poster="Bild-ID oder URL"
 *   (stumme Schleife; bei „Bewegung reduzieren“/Datensparmodus/blockiertem Autoplay Standbild mit Startknopf; „bild“ bleibt Rückfall ohne Poster)
 *   Liegt im Theme assets/img/reel-poster.jpg, hat diese Datei Vorrang vor „poster“ (Standbild, das man sieht, wenn das Video nicht von selbst startet).
 * [sb_galerie ids="12,34,56" titel="Bilder" rechts="Alle Projekte →" link="/projekte/" ton="schwarz"]
 *   Wischleiste (seitlich blättern, Pfeile + Pfeiltasten), Bildunterschrift/Credit aus der Mediathek, Bilder laden erst beim Blättern.
 * [sb_statement]Wir schaffen Bilder für <span>Neues, Spezielles …</span> – und machen es verständlich.[/sb_statement]
 * [sb_services titel="Was wir tun"]Titel | Text | Bild-ID (eine Zeile pro Leistung)[/sb_services]
 * [sb_featured titel="Ausgewählte Arbeiten" anzahl="4" link="/projekte/"]
 * [sb_index titel="Projektverzeichnis"]
 * [sb_clients titel="Für" link="/kunden/"]ÖBB Infra, ostertag ARCHITECTS, …[/sb_clients]   (Auswahl, mit Link „Alle Kunden →“)
 * [sb_clients titel="Kunden" alle="1"]…alle Namen…[/sb_clients]   (vollständige Liste, alphabetisch, kleiner)
 * [sb_profile titel="Profil" zahl="25+" label="Jahre Projekterfahrung"]Absätze …[/sb_profile]
 * [sb_contact titel="Sie wollen Ihr Projekt <em>sichtbar</em> machen?" button="Kontakt aufnehmen →" link="/contact/" ton="akzent" adresse="ja"]Text[/sb_contact]
 *
 * Kapitel (Startseite als Folge bildschirmfüllender Slides, rechts Kapitelpunkte):
 * [sb_slide name="Haltung" ton="schwarz"] … beliebige Bausteine … [/sb_slide]   ton: weiss | schwarz | grau | akzent
 * [sb_teaser titel="Was wir tun" link="/leistungen/" rechts="Alle Leistungen →"]Eine Leistung pro Zeile[/sb_teaser]
 *
 * Unterseiten:
 * [sb_pagetitle intro="Einleitungssatz"]Leistungen[/sb_pagetitle]
 */

const SB_INLINE = [ 'em' => [], 'span' => [], 'br' => [], 'strong' => [] ];

/** Inhalt aus Editor/WPBakery säubern: Absatz-Tags weg, Zeilen behalten. */
function sb_lines( ?string $c ): array {
	$c = preg_replace( '#<br\s*/?>|</p>\s*<p>#i', "\n", (string) $c );
	$c = wp_strip_all_tags( $c );
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', html_entity_decode( $c ) ) ) ) );
}

function sb_inline( ?string $c ): string {
	return wp_kses( trim( shortcode_unautop( (string) preg_replace( '#^</p>|<p>$#', '', trim( (string) $c ) ) ) ), SB_INLINE );
}

function sb_head( string $titel, string $rechts = '', string $link = '' ): string {
	if ( $titel === '' ) {
		return '';
	}
	$r = $link ? '<a href="' . esc_url( $link ) . '">' . esc_html( $rechts ) . '</a>' : ( $rechts !== '' ? '<span>' . esc_html( $rechts ) . '</span>' : '' );
	return '<div class="sb-sh"><h2>' . wp_kses( $titel, SB_INLINE ) . '</h2>' . $r . '</div>';
}

add_shortcode( 'sb_hero', function ( $a, $c = '' ) {
	$a   = shortcode_atts( [ 'bild' => '', 'lead' => '', 'info' => '', 'video' => '', 'video_mobil' => '', 'poster' => '', 'credit' => 'Film: studiobaff' ], $a );
	$fig = $a['video'] ? sb_hero_video( $a ) : ( $a['bild'] ? sb_figure( (int) $a['bild'], 'sb-fig sb-bleed sb-heroimg', 'sb-wide', false ) : '' );
	return sprintf(
		'<div class="sb sb-hero"><div class="sb-w"><h1>%s</h1><div class="sb-lead"><p>%s</p><p class="sb-info">%s</p></div></div>%s</div>',
		sb_inline( $c ), esc_html( $a['lead'] ), wp_kses( $a['info'], SB_INLINE ), $fig
	);
} );

/** Medien-ID oder URL → URL. */
function sb_media_url( string $v, bool $bild = false ): string {
	if ( ctype_digit( $v ) ) {
		$u = $bild ? wp_get_attachment_image_url( (int) $v, 'sb-wide' ) : wp_get_attachment_url( (int) $v );
		return $u ? (string) $u : '';
	}
	return esc_url_raw( $v );
}

/** Showreel im Hero: stumm, Schleife, Quelle setzt studiobaff.js (Desktop/Handy, reduzierte Bewegung). */
function sb_hero_video( array $a ): string {
	$src    = sb_media_url( $a['video'] );
	$mobil  = $a['video_mobil'] ? sb_media_url( $a['video_mobil'] ) : $src;
	$poster = $a['poster'] ? sb_media_url( $a['poster'], true ) : ( $a['bild'] ? (string) wp_get_attachment_image_url( (int) $a['bild'], 'sb-wide' ) : '' );
	if ( is_readable( SB_DIR . '/assets/img/reel-poster.jpg' ) ) {
		$poster = SB_URI . '/assets/img/reel-poster.jpg?v=' . SB_VERSION;
	}
	return sprintf(
		'<figure class="sb-fig sb-bleed sb-heroimg sb-reel"><div class="sb-pi"><video muted loop playsinline preload="none" poster="%s" data-src="%s" data-src-mobil="%s" aria-label="%s"></video><button class="sb-pp" type="button" hidden aria-label="%s">❚❚</button>%s</div></figure>',
		esc_url( $poster ), esc_url( $src ), esc_url( $mobil ),
		esc_attr( sb_t( 'Showreel: Ausschnitte aus aktuellen Projekten' ) ), esc_attr( sb_t( 'Video anhalten' ) ),
		$a['credit'] !== '' ? '<span class="sb-cr">' . esc_html( sb_t( $a['credit'] ) ) . '</span>' : ''
	);
}

add_shortcode( 'sb_galerie', function ( $a ) {
	$a   = shortcode_atts( [ 'ids' => '', 'titel' => '', 'rechts' => '', 'link' => '', 'ton' => 'weiss' ], $a );
	$ids = array_filter( array_map( 'absint', explode( ',', (string) $a['ids'] ) ) );
	if ( ! $ids ) {
		return '';
	}
	$items = '';
	foreach ( $ids as $i => $id ) {
		$img = wp_get_attachment_image( $id, 'sb-wide', false, [ 'loading' => $i < 2 ? 'eager' : 'lazy', 'sizes' => '(max-width: 900px) 84vw, 720px' ] );
		if ( ! $img ) {
			continue;
		}
		$cr     = sb_credit( $id );
		$cap    = sb_caption( $id );
		$items .= sprintf(
			'<figure class="sb-gi"><div class="sb-pi">%s%s</div>%s</figure>',
			$img,
			$cr !== '' ? '<span class="sb-cr">' . esc_html( $cr ) . '</span>' : '',
			$cap !== '' ? '<figcaption class="sb-cap">' . esc_html( $cap ) . '</figcaption>' : ''
		);
	}
	if ( $items === '' ) {
		return '';
	}
	return sprintf(
		'<div class="sb sb-gal %s"><div class="sb-w">%s<div class="sb-strip" tabindex="0" role="region" aria-label="%s">%s</div><div class="sb-gnav"><button type="button" data-d="-1" aria-label="%s">←</button><button type="button" data-d="1" aria-label="%s">→</button></div></div></div>',
		esc_attr( SB_TON[ $a['ton'] ] ?? '' ),
		sb_head( $a['titel'], $a['rechts'], $a['link'] ),
		esc_attr( $a['titel'] !== '' ? wp_strip_all_tags( $a['titel'] ) : sb_t( 'Bildergalerie' ) ),
		$items,
		esc_attr( sb_t( 'Zurück' ) ),
		esc_attr( sb_t( 'Weiter' ) )
	);
} );

add_shortcode( 'sb_statement', function ( $a, $c = '' ) {
	return '<div class="sb sb-dark sb-state"><div class="sb-w"><p>' . sb_inline( $c ) . '</p></div></div>';
} );

add_shortcode( 'sb_head', function ( $a ) {
	$a = shortcode_atts( [ 'titel' => '', 'rechts' => '', 'link' => '' ], $a );
	return '<div class="sb sb-w">' . sb_head( $a['titel'], $a['rechts'], $a['link'] ) . '</div>';
} );

add_shortcode( 'sb_services', function ( $a, $c = '' ) {
	$a     = shortcode_atts( [ 'titel' => 'Was wir tun' ], $a );
	$items = '';
	$n     = 0;
	foreach ( sb_lines( $c ) as $line ) {
		$p = array_map( 'trim', explode( '|', $line ) );
		if ( $p[0] === '' ) {
			continue;
		}
		$n++;
		$img    = ! empty( $p[2] ) ? wp_get_attachment_image( (int) $p[2], 'sb-thumb', false, [ 'loading' => 'lazy', 'alt' => '' ] ) : '';
		$items .= '<li><h3>' . esc_html( $p[0] ) . '</h3><p>' . esc_html( $p[1] ?? '' ) . '</p><div class="sb-th">' . $img . '</div></li>';
	}
	return '<section class="sb sb-sec sb-w" id="leistungen">' . sb_head( $a['titel'], $n ? $n . ' ' . sb_t( 'Bereiche' ) : '' ) . '<ul class="sb-svc">' . $items . '</ul></section>';
} );

add_shortcode( 'sb_featured', function ( $a ) {
	$a   = shortcode_atts( [ 'titel' => 'Ausgewählte Arbeiten', 'anzahl' => 4, 'link' => '' ], $a );
	$q   = get_posts( [
		'post_type'        => 'portfolio',
		'post_status'      => 'publish',
		'numberposts'      => (int) $a['anzahl'],
		'meta_key'         => '_sb_featured',
		'meta_value'       => '1',
		'orderby'          => [ 'menu_order' => 'ASC', 'date' => 'DESC' ],
		'fields'           => 'ids',
		'suppress_filters' => false,
	] );
	// Text-Kacheln (ohne Bild) nie in die breite erste Position setzen.
	if ( count( $q ) > 1 ) {
		$first = sb_project( $q[0] );
		if ( ! $first['thumb'] || $first['claim'] !== '' ) {
			[ $q[0], $q[1] ] = [ $q[1], $q[0] ];
		}
	}
	$out = '';
	foreach ( $q as $i => $id ) {
		$p   = sb_project( $id );
		$cls = 'sb-c' . ( $i % 4 + 1 );
		if ( $p['thumb'] && $p['claim'] === '' ) {
			$im = '<div class="sb-im">' . wp_get_attachment_image( $p['thumb'], 'large', false, [ 'loading' => 'lazy', 'sizes' => '(min-width:900px) 60vw, 100vw' ] ) . '</div>';
		} else {
			$im   = '<div class="sb-im sb-type"><span>' . esc_html( $p['leistung'] ) . '</span><b>' . esc_html( $p['claim'] ?: $p['titel'] ) . '</b></div>';
			$cls .= ' sb-hastype';
		}
		$out .= sprintf(
			'<a class="sb-card %s" href="%s">%s<h3>%s</h3><div class="sb-meta"><span>%s</span><span>%s</span></div></a>',
			esc_attr( $cls ), esc_url( $p['url'] ), $im, esc_html( $p['kunde'] && $p['claim'] ? $p['kunde'] : $p['titel'] ), esc_html( $p['leistung'] ), esc_html( $p['jahr'] )
		);
	}
	return '<section class="sb sb-sec" id="arbeiten"><div class="sb-w">' . sb_head( $a['titel'], $a['link'] ? sb_t( 'Alle Projekte →' ) : '', $a['link'] ) . '</div><div class="sb-feat">' . $out . '</div></section>';
} );

add_shortcode( 'sb_index', function ( $a ) {
	$a     = shortcode_atts( [ 'titel' => 'Projektverzeichnis' ], $a );
	$ids   = sb_project_ids();
	$rows  = '';
	$used  = [];
	foreach ( $ids as $id ) {
		$p    = sb_project( $id );
		$cats = [];
		foreach ( $p['terms'] as $t ) {
			$cats[]             = $t->slug;
			$used[ $t->slug ] = $t->name;
		}
		$prev  = $p['thumb'] ? wp_get_attachment_image_url( $p['thumb'], 'sb-thumb' ) : '';
		$rows .= sprintf(
			'<div class="sb-row" data-cats="%s"><a href="%s"%s><span class="sb-y">%s</span><span class="sb-t">%s</span><span class="sb-k">%s</span><span class="sb-l">%s</span><span class="sb-pl" aria-hidden="true">→</span></a></div>',
			esc_attr( implode( ' ', $cats ) ), esc_url( $p['url'] ), $prev ? ' data-img="' . esc_url( $prev ) . '"' : '',
			esc_html( $p['jahr'] ), esc_html( $p['titel'] ), esc_html( $p['kunde'] ), esc_html( $p['leistung'] )
		);
	}
	asort( $used );
	$flt = '<button type="button" data-f="" aria-pressed="true">' . esc_html( sb_t( 'Alle' ) ) . '</button>';
	foreach ( $used as $slug => $name ) {
		$flt .= '<button type="button" data-f="' . esc_attr( $slug ) . '" aria-pressed="false">' . esc_html( $name ) . '</button>';
	}
	$cnt = count( $ids );
	return '<section class="sb sb-sec sb-w sb-index" id="verzeichnis">'
		. sb_head( $a['titel'], $cnt . ' ' . sb_t( 'Projekte' ) )
		. '<div class="sb-filters" role="group" aria-label="' . esc_attr( sb_t( 'Projekte filtern' ) ) . '">' . $flt . '</div>'
		. '<div class="sb-idx">' . $rows . '</div><div class="sb-pv" aria-hidden="true"><img alt=""></div></section>';
} );

add_shortcode( 'sb_clients', function ( $a, $c = '' ) {
	$a     = shortcode_atts( [ 'titel' => 'Für', 'rechts' => 'Auswahl', 'link' => '', 'alle' => '' ], $a );
	$names = array_values( array_filter( array_map( 'trim', preg_split( '/[,\n]/', implode( "\n", sb_lines( $c ) ) ) ) ) );
	$all   = $a['alle'] !== '';
	if ( $all ) { // vollständige Liste: alphabetisch, Anzahl rechts
		usort( $names, fn( $x, $y ) => strcmp( remove_accents( mb_strtolower( $x ) ), remove_accents( mb_strtolower( $y ) ) ) );
		$a['rechts'] = count( $names ) . ' ' . sb_t( 'Kunden' );
	}
	$right = $a['link'] !== '' ? sb_t( 'Alle Kunden →' ) : $a['rechts'];
	return '<section class="sb sb-sec sb-w sb-cl' . ( $all ? ' sb-cl-all' : '' ) . '">' . sb_head( $a['titel'], $right, $a['link'] ) . '<p>' . implode( '<i>/</i>', array_map( 'esc_html', $names ) ) . '</p></section>';
} );

add_shortcode( 'sb_profile', function ( $a, $c = '' ) {
	$a = shortcode_atts( [ 'titel' => 'Profil', 'zahl' => '25+', 'label' => 'Jahre Projekterfahrung' ], $a );
	$t = wpautop( wp_kses_post( shortcode_unautop( (string) $c ) ) );
	return '<section class="sb sb-sec sb-w" id="profil">' . sb_head( $a['titel'] ) . '<div class="sb-pro"><div><div class="sb-big">' . esc_html( $a['zahl'] ) . '</div><p class="sb-small">' . esc_html( $a['label'] ) . '</p></div><div>' . $t . '</div></div></section>';
} );

add_shortcode( 'sb_contact', function ( $a, $c = '' ) {
	$a = shortcode_atts( [
		'titel'   => 'Sie wollen Ihr Projekt <em>sichtbar</em> machen?',
		'button'  => 'Kontakt aufnehmen →',
		'link'    => '/contact/',
		'ton'     => 'schwarz',
		'adresse' => '',
		'anschrift' => 'studiobaff.com OG<br>Gentzgasse 6/17<br>1180 Wien',
		'telefon' => '+43 699 1760 0606',
		'email'   => 'office@studiobaff.com',
	], $a );
	$blau = in_array( $a['ton'], [ 'akzent', 'blau' ], true );
	$seite = $a['adresse'] !== '';
	$btn  = $a['button'] !== '' && $a['link'] !== '' ? sprintf( '<a class="sb-btn%s" href="%s">%s</a>', $blau ? ' sb-inv' : '', esc_url( $a['link'] ), esc_html( $a['button'] ) ) : '';
	$adr  = '';
	if ( $seite ) {
		$tel  = preg_replace( '/[^\d+]/', '', $a['telefon'] );
		$adr  = '<div class="sb-adr">'
			. '<div><span>' . esc_html( sb_t( 'Adresse' ) ) . '</span><p>' . wp_kses( $a['anschrift'], SB_INLINE ) . '</p></div>'
			. '<div><span>' . esc_html( sb_t( 'Telefon' ) ) . '</span><p><a href="tel:' . esc_attr( $tel ) . '">' . esc_html( $a['telefon'] ) . '</a></p></div>'
			. '<div><span>E-Mail</span><p><a href="mailto:' . esc_attr( antispambot( $a['email'] ) ) . '">' . esc_html( antispambot( $a['email'] ) ) . '</a></p></div></div>';
	}
	return sprintf(
		'<div class="sb %1$s sb-ct%2$s" id="kontakt"><div class="sb-w"><%5$s>%3$s</%5$s><p>%4$s</p>%6$s%7$s</div></div>',
		$blau ? 'sb-acc' : 'sb-dark', $seite ? ' sb-ctpage' : '',
		wp_kses( $a['titel'], SB_INLINE ), esc_html( wp_strip_all_tags( (string) $c ) ), $seite ? 'h1' : 'h2', $btn, $adr
	);
} );

/* Kapitel: bildschirmfüllende Slides mit eigenem Hintergrund */
const SB_TON = [ 'weiss' => '', 'schwarz' => 'sb-dark', 'grau' => 'sb-soft', 'akzent' => 'sb-acc', 'blau' => 'sb-acc' ];

add_shortcode( 'sb_slide', function ( $a, $c = '' ) {
	$a    = shortcode_atts( [ 'name' => '', 'ton' => 'weiss' ], $a );
	$c    = preg_replace( '#^\s*</p>|<p>\s*$|<p>\s*</p>#', '', trim( (string) $c ) );
	$inner = do_shortcode( shortcode_unautop( $c ) );
	$typ  = str_contains( $inner, 'sb-hero' ) ? ' sb-slide-hero' : '';
	return sprintf(
		'<section class="sb sb-slide %s%s"%s>%s</section>',
		esc_attr( SB_TON[ $a['ton'] ] ?? '' ), $typ, $a['name'] !== '' ? ' data-ch="' . esc_attr( $a['name'] ) . '"' : '', $inner
	);
} );

add_shortcode( 'sb_teaser', function ( $a, $c = '' ) {
	$a     = shortcode_atts( [ 'titel' => 'Was wir tun', 'link' => '/leistungen/', 'rechts' => 'Alle Leistungen →' ], $a );
	$items = '';
	foreach ( sb_lines( $c ) as $line ) {
		$t      = trim( explode( '|', $line )[0] );
		$items .= $t !== '' ? '<li><a href="' . esc_url( $a['link'] ) . '">' . esc_html( $t ) . '</a></li>' : '';
	}
	return '<div class="sb sb-w">' . sb_head( $a['titel'], $a['rechts'], $a['link'] ) . '<ul class="sb-tsvc">' . $items . '</ul></div>';
} );

add_shortcode( 'sb_pagetitle', function ( $a, $c = '' ) {
	$a = shortcode_atts( [ 'intro' => '' ], $a );
	return '<div class="sb sb-w sb-pg"><h1>' . sb_inline( $c ) . '</h1>' . ( $a['intro'] !== '' ? '<p class="sb-intro">' . esc_html( $a['intro'] ) . '</p>' : '' ) . '</div>';
} );

/* WPBakery: dieselben Bausteine als Elemente im Page Builder */
add_action( 'vc_before_init', function () {
	if ( ! function_exists( 'vc_map' ) ) {
		return;
	}
	$cat = 'studiobaff';
	$f   = fn( $type, $name, $heading, $extra = [] ) => array_merge( [ 'type' => $type, 'param_name' => $name, 'heading' => $heading ], $extra );
	$els = [
		'sb_hero'      => [ 'Startbild mit Headline', [ $f( 'textarea_html', 'content', 'Headline (kursiv = <em>)' ), $f( 'textfield', 'lead', 'Einleitung' ), $f( 'textfield', 'info', 'Info rechts (Zeilenumbruch = <br>)' ), $f( 'attach_image', 'bild', 'Bild (Beschriftung + Credit aus Mediathek)' ), $f( 'textfield', 'video', 'Showreel statt Bild: Video-ID oder URL (MP4 1080p)' ), $f( 'textfield', 'video_mobil', 'Showreel Handy: Video-ID oder URL (MP4 720p)' ), $f( 'attach_image', 'poster', 'Standbild zum Video' ) ] ],
		'sb_galerie'   => [ 'Galerie (Wischleiste)', [ $f( 'attach_images', 'ids', 'Bilder (Reihenfolge = Anzeige)' ), $f( 'textfield', 'titel', 'Titel' ), $f( 'textfield', 'rechts', 'Text rechts' ), $f( 'textfield', 'link', 'Link rechts' ), $f( 'dropdown', 'ton', 'Hintergrund', [ 'value' => [ 'Weiß' => 'weiss', 'Schwarz' => 'schwarz', 'Grau' => 'grau' ] ] ) ] ],
		'sb_statement' => [ 'Statement (schwarz)', [ $f( 'textarea_html', 'content', 'Text (grau = <span>)' ) ] ],
		'sb_head'      => [ 'Abschnittstitel', [ $f( 'textfield', 'titel', 'Titel' ), $f( 'textfield', 'rechts', 'Text rechts' ), $f( 'textfield', 'link', 'Link rechts' ) ] ],
		'sb_services'  => [ 'Leistungen', [ $f( 'textfield', 'titel', 'Titel', [ 'value' => 'Was wir tun' ] ), $f( 'textarea', 'content', 'Eine Zeile pro Leistung: Titel | Text | Bild-ID' ) ] ],
		'sb_featured'  => [ 'Ausgewählte Arbeiten', [ $f( 'textfield', 'titel', 'Titel', [ 'value' => 'Ausgewählte Arbeiten' ] ), $f( 'textfield', 'anzahl', 'Anzahl', [ 'value' => '4' ] ), $f( 'textfield', 'link', 'Link „Alle Projekte“' ) ] ],
		'sb_index'     => [ 'Projektverzeichnis', [ $f( 'textfield', 'titel', 'Titel', [ 'value' => 'Projektverzeichnis' ] ) ] ],
		'sb_clients'   => [ 'Kundenliste', [ $f( 'textfield', 'titel', 'Titel', [ 'value' => 'Für' ] ), $f( 'textfield', 'link', 'Link „Alle Kunden“ (z. B. /kunden/)' ), $f( 'textfield', 'alle', 'Vollständige Liste (1 = alphabetisch, kleinere Schrift)' ), $f( 'textarea', 'content', 'Namen, mit Komma getrennt' ) ] ],
		'sb_profile'   => [ 'Profil', [ $f( 'textfield', 'titel', 'Titel', [ 'value' => 'Profil' ] ), $f( 'textfield', 'zahl', 'Große Zahl', [ 'value' => '25+' ] ), $f( 'textfield', 'label', 'Text unter der Zahl' ), $f( 'textarea_html', 'content', 'Text' ) ] ],
		'sb_contact'   => [ 'Kontaktabschluss', [ $f( 'textfield', 'titel', 'Titel' ), $f( 'textarea', 'content', 'Text' ), $f( 'textfield', 'button', 'Button' ), $f( 'textfield', 'link', 'Link' ) ] ],
	];
	foreach ( $els as $base => [ $name, $params ] ) {
		vc_map( [ 'name' => $name, 'base' => $base, 'category' => $cat, 'params' => $params, 'show_settings_on_create' => true ] );
	}
	// Kapitel als Container, in den die anderen Bausteine gezogen werden
	vc_map( [
		'name'                    => 'Kapitel (Slide)',
		'base'                    => 'sb_slide',
		'category'                => $cat,
		'is_container'            => true,
		'content_element'         => true,
		'as_parent'               => [ 'except' => 'sb_slide' ],
		'js_view'                 => 'VcColumnView',
		'show_settings_on_create' => true,
		'params'                  => [ $f( 'textfield', 'name', 'Name (erscheint bei den Kapitelpunkten)' ), $f( 'dropdown', 'ton', 'Hintergrund', [ 'value' => [ 'Weiß' => 'weiss', 'Schwarz' => 'schwarz', 'Grau' => 'grau', 'Akzentfarbe' => 'akzent' ] ] ) ],
	] );
	if ( class_exists( 'WPBakeryShortCodesContainer' ) && ! class_exists( 'WPBakeryShortCode_Sb_Slide' ) ) {
		// Von WPBakery für Container verlangt (bedingte Klassendeklaration).
		class WPBakeryShortCode_Sb_Slide extends WPBakeryShortCodesContainer {} // phpcs:ignore
	}
} );
