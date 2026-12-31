<?php
defined( 'ABSPATH' ) || exit;

/**
 * Feste Oberflächentexte. Deutsch ist die Grundsprache.
 * Übersetzungen je Sprache in lang/<sprachkürzel>.json („strings“: Deutsch → Übersetzung, auch Bildunterschriften/Credits).
 * Mit Polylang erscheinen die UI-Texte zusätzlich unter Sprachen → Übersetzungen (Gruppe „studiobaff“);
 * eine dort eingetragene Übersetzung hat Vorrang.
 */
const SB_UI = [ 'Projekte', 'Projektverzeichnis', 'Alle', 'Jahr', 'Kunde', 'Leistung', 'Bereich', 'Bilder', '← Verzeichnis', 'Vorheriges',
	'Nächstes', 'Nächstes Projekt', 'Live ansehen ↗', 'Interaktiv ansehen', 'Alle Projekte →', 'Alle Kunden →', 'Kunden', 'Projekte filtern',
	'Vorheriges Projekt', 'Nächstes Projekt (Taste)', 'Adresse', 'Telefon', 'Kapitel', 'Bereiche', 'Projektnavigation' ];

add_action( 'init', function () {
	if ( function_exists( 'pll_register_string' ) ) {
		foreach ( SB_UI as $s ) {
			pll_register_string( 'sb-' . md5( $s ), $s, 'studiobaff' );
		}
	}
} );

/** Aktuelle Sprache (Polylang-Kürzel), ohne Polylang „de“. */
function sb_lang(): string {
	$l = function_exists( 'pll_current_language' ) ? pll_current_language( 'slug' ) : '';
	return is_string( $l ) && $l !== '' ? $l : 'de';
}

function sb_is_en(): bool {
	return sb_lang() === 'en';
}

/** Übersetzungsdatei einer Sprache (lang/xx.json), leer für Deutsch oder wenn sie fehlt. */
function sb_dict( ?string $lang = null ): array {
	static $cache = [];
	$lang = $lang ?? sb_lang();
	if ( ! isset( $cache[ $lang ] ) ) {
		$f              = SB_DIR . '/lang/' . sanitize_key( $lang ) . '.json';
		$cache[ $lang ] = $lang !== 'de' && is_readable( $f ) ? (array) json_decode( (string) file_get_contents( $f ), true ) : [];
	}
	return $cache[ $lang ];
}

/** Text aus der Übersetzungsdatei der aktuellen Sprache, sonst unverändert. */
function sb_tx( string $s ): string {
	if ( $s === '' || sb_lang() === 'de' ) {
		return $s;
	}
	$map = sb_dict()['strings'] ?? [];
	$key = trim( (string) preg_replace( '/\s+/u', ' ', $s ) );
	return (string) ( $map[ $s ] ?? $map[ $key ] ?? $s );
}

function sb_t( string $s ): string {
	$tr = function_exists( 'pll__' ) ? pll__( $s ) : $s;
	return $tr !== $s ? $tr : sb_tx( $s );
}

/** Alle Projektfelder eines Portfolio-Eintrags. */
function sb_project( int $id ): array {
	$m    = fn( $k ) => (string) get_post_meta( $id, $k, true );
	$jahr = $m( '_sb_jahr' );
	$sort = (int) $m( '_sb_sort' );
	if ( ! $sort ) {
		$sort = preg_match( '/(\d{4})/', $jahr, $x ) ? (int) $x[1] : (int) get_the_date( 'Y', $id );
		// „2018–23“: das Endjahr zählt für die Reihenfolge.
		if ( preg_match( '/\d{4}\s*[–-]\s*(\d{2,4})$/u', $jahr, $y ) ) {
			$sort = strlen( $y[1] ) === 2 ? (int) ( substr( (string) $sort, 0, 2 ) . $y[1] ) : (int) $y[1];
		}
	}
	$terms = get_the_terms( $id, 'project-type' );
	$gal   = array_values( array_filter( array_map( 'intval', explode( ',', $m( '_sb_galerie' ) ) ) ) );
	$thumb = (int) get_post_thumbnail_id( $id );
	if ( ! $gal && $thumb ) {
		$gal = [ $thumb ];
	}
	return [
		'id'       => $id,
		'titel'    => get_the_title( $id ),
		'url'      => get_permalink( $id ),
		'jahr'     => $jahr !== '' ? $jahr : get_the_date( 'Y', $id ),
		'sort'     => $sort,
		'kunde'    => $m( '_sb_kunde' ),
		'leistung' => $m( '_sb_leistung' ),
		'text'     => $m( '_sb_beschreibung' ),
		'claim'    => $m( '_sb_claim' ),
		'link'     => $m( '_sb_link' ),
		'embed'    => $m( '_sb_embed' ),
		'video'    => sb_video_src( $m( '_sb_video' ) ),
		'reel'     => $m( '_sb_reel' ),
		'reel_mob' => $m( '_sb_reel_mobil' ),
		'reel2'    => $m( '_sb_reel2' ),
		'reel2_m'  => $m( '_sb_reel2_mobil' ),
		'reel2_t'  => $m( '_sb_reel2_text' ),
		'featured' => (bool) $m( '_sb_featured' ),
		'terms'    => is_array( $terms ) ? $terms : [],
		'thumb'    => $thumb ?: ( $gal[0] ?? 0 ),
		'galerie'  => $gal,
	];
}

/** IDs aller veröffentlichten Projekte, neueste zuerst (Feld „Jahr“, sonst Veröffentlichungsdatum). */
function sb_project_ids(): array {
	static $ids = null;
	if ( $ids !== null ) {
		return $ids;
	}
	$all  = get_posts( [ 'post_type' => 'portfolio', 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids', 'orderby' => 'date', 'order' => 'DESC', 'suppress_filters' => false ] );
	$sort = [];
	foreach ( $all as $id ) {
		$sort[ $id ] = sb_project( $id )['sort'];
	}
	arsort( $sort, SORT_NUMERIC );
	return $ids = array_keys( $sort );
}

/** Vimeo-/YouTube-Adresse in eine Player-Adresse umwandeln. */
function sb_video_src( string $url ): string {
	if ( preg_match( '~vimeo\.com/(?:video/)?(\d+)(?:/(\w+))?~', $url, $m ) ) {
		return 'https://player.vimeo.com/video/' . $m[1] . ( ! empty( $m[2] ) ? '?h=' . $m[2] . '&' : '?' ) . 'dnt=1&title=0&byline=0&portrait=0';
	}
	if ( preg_match( '~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([\w-]{11})~', $url, $m ) ) {
		return 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?rel=0';
	}
	return '';
}

/** Credit eines Bildes (Feld „Credit“ in der Mediathek). */
function sb_credit( int $att ): string {
	return sb_tx( (string) get_post_meta( $att, '_sb_credit', true ) );
}

/** Bildunterschrift (WordPress-Feld „Beschriftung“). */
function sb_caption( int $att ): string {
	return sb_tx( (string) wp_get_attachment_caption( $att ) );
}

/** Bild mit Credit vertikal im Bild und kleiner Unterschrift darunter. */
function sb_figure( int $att, string $class = 'sb-fig sb-bleed', string $size = 'sb-wide', bool $lazy = true ): string {
	if ( ! $att ) {
		return '';
	}
	$img = wp_get_attachment_image( $att, $size, false, [ 'loading' => $lazy ? 'lazy' : 'eager', 'sizes' => '100vw' ] );
	$cr  = sb_credit( $att );
	$cap = sb_caption( $att );
	return sprintf(
		'<figure class="%s"><div class="sb-pi">%s%s</div>%s</figure>',
		esc_attr( $class ),
		$img,
		$cr !== '' ? '<span class="sb-cr">' . esc_html( $cr ) . '</span>' : '',
		$cap !== '' ? '<figcaption class="sb-cap">' . esc_html( $cap ) . '</figcaption>' : ''
	);
}

/** Bereiche (Salient „Project Categories“) eines Projekts als Text. */
function sb_terms_text( array $terms ): string {
	return implode( ', ', wp_list_pluck( $terms, 'name' ) );
}

/** Kurzfilm oben in der Projektansicht: stumm, Schleife. Start, Pause, Datensparmodus: studiobaff.js (.sb-reel). */
function sb_reel_video( array $p, string $poster = '', string $key = 'reel' ): string {
	$src   = $p[ $key ];
	$mobil = $p[ $key === 'reel' ? 'reel_mob' : 'reel2_m' ];
	if ( $src === '' ) {
		return '';
	}
	return sprintf(
		'<video muted loop playsinline preload="none"%s data-src="%s" data-src-mobil="%s" aria-label="%s"></video><button class="sb-pp" type="button" hidden aria-label="%s">❚❚</button>',
		$poster !== '' ? ' poster="' . esc_url( $poster ) . '"' : '',
		esc_url( $src ), esc_url( $mobil ?: $src ), esc_attr( $key === 'reel' || $p['reel2_t'] === '' ? $p['titel'] : $p['reel2_t'] ), esc_attr( sb_t( 'Video anhalten' ) )
	);
}
