<?php
defined( 'ABSPATH' ) || exit;

/**
 * Feste Oberflächentexte. Deutsch ist die Grundsprache.
 * Mit Polylang erscheinen sie unter Sprachen → Übersetzungen (Gruppe „studiobaff“) und können dort geändert werden.
 * Ohne eigene Übersetzung wird bei englischer Sprache die Vorgabe aus SB_EN verwendet.
 */
const SB_EN = [
	'Projekte'                 => 'projects',
	'Projektverzeichnis'       => 'Project index',
	'Alle'                     => 'All',
	'Jahr'                     => 'Year',
	'Kunde'                    => 'Client',
	'Leistung'                 => 'Service',
	'Bereich'                  => 'Field',
	'Bilder'                   => 'Images',
	'← Verzeichnis'            => '← Index',
	'Vorheriges'               => 'Previous',
	'Nächstes'                 => 'Next',
	'Nächstes Projekt'         => 'Next project',
	'Live ansehen ↗'           => 'View live ↗',
	'Interaktiv ansehen'       => 'Interactive view',
	'Alle Projekte →'          => 'All projects →',
	'Alle Kunden →'            => 'All clients →',
	'Kunden'                   => 'clients',
	'Projekte filtern'         => 'Filter projects',
	'Vorheriges Projekt'       => 'Previous project',
	'Nächstes Projekt (Taste)' => 'Next project',
	'Adresse'                  => 'Address',
	'Telefon'                  => 'Phone',
	'Kapitel'                  => 'Chapters',
];

add_action( 'init', function () {
	if ( function_exists( 'pll_register_string' ) ) {
		foreach ( array_keys( SB_EN ) as $s ) {
			pll_register_string( 'sb-' . md5( $s ), $s, 'studiobaff' );
		}
	}
} );

function sb_is_en(): bool {
	$l = function_exists( 'pll_current_language' ) ? pll_current_language( 'locale' ) : get_locale();
	return is_string( $l ) && str_starts_with( $l, 'en' );
}

function sb_t( string $s ): string {
	$tr = function_exists( 'pll__' ) ? pll__( $s ) : $s;
	if ( $tr === $s && sb_is_en() && isset( SB_EN[ $s ] ) ) {
		$tr = SB_EN[ $s ];
	}
	return $tr;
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
	return (string) get_post_meta( $att, '_sb_credit', true );
}

/** Bildunterschrift (WordPress-Feld „Beschriftung“). */
function sb_caption( int $att ): string {
	return (string) wp_get_attachment_caption( $att );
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
