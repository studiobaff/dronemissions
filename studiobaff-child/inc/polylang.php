<?php
/**
 * Mehrsprachigkeit mit Polylang (kostenlose Version).
 * Deutsch = Standardsprache ohne Präfix, weitere Sprachen unter /xx/.
 * Texte je Sprache in lang/xx.json; Einrichtung/Abgleich: tools/polylang.php (REST sb/v1/polylang, nur Admin).
 */
defined( 'ABSPATH' ) || exit;

/* Projekte und Projektbereiche übersetzbar machen. */
add_filter( 'pll_get_post_types', function ( $types, $is_settings ) {
	$types['portfolio'] = 'portfolio';
	return $types;
}, 10, 2 );
add_filter( 'pll_get_taxonomies', function ( $tax, $is_settings ) {
	$tax['project-type'] = 'project-type';
	return $tax;
}, 10, 2 );

/* Beim Synchronisieren nur sprachneutrale Felder zwischen den Übersetzungen abgleichen (nie Texte). */
const SB_SYNC_META = [ '_sb_jahr', '_sb_sort', '_sb_galerie', '_sb_video', '_sb_embed', '_sb_link', '_sb_featured', '_thumbnail_id' ];
add_filter( 'pll_copy_post_metas', function ( $keys ) {
	return array_values( array_intersect( (array) $keys, SB_SYNC_META ) );
}, 20 );

/** Adresse einer deutschen Seite in der aktuellen (oder angegebenen) Sprache. */
function sb_page_url( int $de_id, ?string $lang = null ): string {
	$id = function_exists( 'pll_get_post' ) ? ( pll_get_post( $de_id, $lang ?? sb_lang() ) ?: $de_id ) : $de_id;
	return (string) get_permalink( $id );
}

/* Fußzeile (Salient-Option) in der jeweiligen Sprache. */
add_filter( 'option_salient_redux', function ( $o ) {
	if ( is_admin() || ! is_array( $o ) || sb_lang() === 'de' ) {
		return $o;
	}
	$f = sb_dict()['footer'] ?? '';
	if ( $f !== '' ) {
		$o['footer-copyright-text'] = strtr( $f, [
			'{imprint}' => esc_url( sb_page_url( 3182 ) ),
			'{privacy}' => esc_url( (string) get_permalink( 3043 ) ),
			'{contact}' => esc_url( sb_page_url( 3400 ) ),
		] );
	}
	return $o;
} );

/* Einrichtung per REST (wie tools/setup.php): POST /wp-json/sb/v1/polylang?schreiben=1 */
add_action( 'rest_api_init', function () {
	register_rest_route( 'sb/v1', '/polylang', [
		'methods'             => 'POST',
		'permission_callback' => fn() => current_user_can( 'manage_options' ),
		'callback'            => function ( WP_REST_Request $r ) {
			$schreiben = (bool) $r->get_param( 'schreiben' );
			$nur       = (string) $r->get_param( 'sprache' );
			$log       = [];
			register_shutdown_function( function () use ( &$log ) {
				$e = error_get_last();
				if ( $e && in_array( $e['type'], [ E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR ], true ) ) {
					echo wp_json_encode( [ 'fatal' => $e['message'] . ' @' . basename( $e['file'] ) . ':' . $e['line'], 'log' => $log ] );
				}
			} );
			try {
				require SB_DIR . '/tools/polylang.php';
			} catch ( Throwable $t ) {
				$log[] = 'FEHLER: ' . $t->getMessage() . ' @' . basename( $t->getFile() ) . ':' . $t->getLine();
			}
			return [ 'schreiben' => $schreiben, 'log' => $log ];
		},
	] );
} );

/* /de/ (Standardsprache hat kein Präfix) → Startseite, statt WordPress raten zu lassen. */
add_action( 'template_redirect', function () {
	$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
	if ( $path === 'de' ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}, 0 );
