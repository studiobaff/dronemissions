<?php
/**
 * Plugin Name: studiobaff Deploy
 * Description: Lässt Theme- und Plugin-Updates von studiobaff per REST einspielen (nur Administratoren, nur freigegebene Pakete). Leert danach den WP-Optimize-Cache.
 * Version: 1.0.0
 * Author: studiobaff
 * Requires PHP: 7.4
 *
 * POST /wp-json/sb-deploy/v1/install?type=theme&slug=studiobaff-child[&activate=1]
 *      Body: das ZIP (Content-Type: application/zip)
 * GET  /wp-json/sb-deploy/v1/status   – aktive Theme-/Plugin-Versionen
 * POST /wp-json/sb-deploy/v1/flush    – Cache leeren
 */

defined( 'ABSPATH' ) || exit;

/** Nur diese Pakete dürfen eingespielt werden. */
const SB_DEPLOY_ALLOWED = array(
	'theme'  => array( 'studiobaff-child' ),
	'plugin' => array( 'studiobaff-startseite', 'studiobaff-deploy' ),
);

/* Server reicht „Authorization“ nicht an PHP weiter → X-Sb-Auth: benutzer:anwendungspasswort (nur REST). */
add_filter( 'determine_current_user', function ( $user_id ) {
	if ( $user_id || empty( $_SERVER['HTTP_X_SB_AUTH'] ) || ! wp_is_application_passwords_available() ) {
		return $user_id;
	}
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';
	if ( false === strpos( $uri, '/wp-json/' ) && false === strpos( $uri, 'rest_route=' ) ) {
		return $user_id;
	}
	$raw = trim( wp_unslash( $_SERVER['HTTP_X_SB_AUTH'] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$pos = strpos( $raw, ':' );
	if ( false === $pos ) {
		return $user_id;
	}
	$user = wp_authenticate_application_password( null, substr( $raw, 0, $pos ), substr( $raw, $pos + 1 ) );
	return ( $user instanceof WP_User ) ? $user->ID : $user_id;
}, 31 );

function sb_deploy_flush() {
	$done = array();
	if ( function_exists( 'WP_Optimize' ) && is_callable( array( WP_Optimize(), 'get_page_cache' ) ) ) {
		WP_Optimize()->get_page_cache()->purge();
		$done[] = 'wp-optimize';
	}
	if ( function_exists( 'wpo_cache_flush' ) ) {
		wpo_cache_flush();
		$done[] = 'wpo_cache_flush';
	}
	wp_cache_flush();
	$done[] = 'object-cache';
	return $done;
}

function sb_deploy_status() {
	$t = wp_get_theme();
	if ( ! function_exists( 'get_plugins' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}
	$plugins = array();
	foreach ( get_plugins() as $file => $data ) {
		$slug = dirname( $file );
		if ( in_array( $slug, SB_DEPLOY_ALLOWED['plugin'], true ) ) {
			$plugins[ $slug ] = array( 'version' => $data['Version'], 'active' => is_plugin_active( $file ) );
		}
	}
	return array( 'theme' => array( 'slug' => $t->get_stylesheet(), 'version' => $t->get( 'Version' ) ), 'plugins' => $plugins );
}

add_action( 'rest_api_init', function () {
	$admin = function () {
		return current_user_can( 'install_themes' ) && current_user_can( 'install_plugins' );
	};
	register_rest_route( 'sb-deploy/v1', '/status', array( 'methods' => 'GET', 'permission_callback' => $admin, 'callback' => 'sb_deploy_status' ) );
	register_rest_route( 'sb-deploy/v1', '/flush', array( 'methods' => 'POST', 'permission_callback' => $admin, 'callback' => function () {
		return array( 'flushed' => sb_deploy_flush() );
	} ) );
	register_rest_route( 'sb-deploy/v1', '/install', array(
		'methods'             => 'POST',
		'permission_callback' => $admin,
		'callback'            => 'sb_deploy_install',
	) );
} );

function sb_deploy_install( WP_REST_Request $req ) {
	$type = (string) $req->get_param( 'type' );
	$slug = (string) $req->get_param( 'slug' );
	if ( ! isset( SB_DEPLOY_ALLOWED[ $type ] ) || ! in_array( $slug, SB_DEPLOY_ALLOWED[ $type ], true ) ) {
		return new WP_Error( 'sb_deploy_denied', 'Paket nicht freigegeben.', array( 'status' => 403 ) );
	}
	$body = $req->get_body();
	if ( strlen( $body ) < 100 || 'PK' !== substr( $body, 0, 2 ) ) {
		return new WP_Error( 'sb_deploy_zip', 'Kein ZIP im Body.', array( 'status' => 400 ) );
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/misc.php';
	require_once ABSPATH . 'wp-admin/includes/theme.php';
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
	require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';

	$tmp = wp_tempnam( $slug . '.zip' );
	file_put_contents( $tmp, $body ); // phpcs:ignore WordPress.WP.AlternativeFunctions

	/* Oberster Ordner im ZIP muss genau der Slug sein. */
	$zip = new ZipArchive();
	if ( true !== $zip->open( $tmp ) ) {
		@unlink( $tmp );
		return new WP_Error( 'sb_deploy_zip', 'ZIP nicht lesbar.', array( 'status' => 400 ) );
	}
	for ( $i = 0; $i < $zip->numFiles; $i++ ) {
		$name = $zip->getNameIndex( $i );
		if ( 0 !== strpos( $name, $slug . '/' ) || false !== strpos( $name, '..' ) ) {
			$zip->close();
			@unlink( $tmp );
			return new WP_Error( 'sb_deploy_zip', 'ZIP enthält fremde Pfade: ' . $name, array( 'status' => 400 ) );
		}
	}
	$zip->close();

	if ( ! WP_Filesystem() ) {
		@unlink( $tmp );
		return new WP_Error( 'sb_deploy_fs', 'Kein direkter Dateizugriff.', array( 'status' => 500 ) );
	}

	$skin     = new WP_Ajax_Upgrader_Skin();
	$upgrader = 'theme' === $type ? new Theme_Upgrader( $skin ) : new Plugin_Upgrader( $skin );
	$result   = $upgrader->install( $tmp, array( 'overwrite_package' => true ) );
	@unlink( $tmp );

	if ( is_wp_error( $result ) || ! $result ) {
		$err = is_wp_error( $result ) ? $result : $skin->get_errors();
		return new WP_Error( 'sb_deploy_failed', is_wp_error( $err ) ? $err->get_error_message() : 'Installation fehlgeschlagen.', array( 'status' => 500, 'log' => $skin->get_upgrade_messages() ) );
	}

	$activated = false;
	if ( $req->get_param( 'activate' ) ) {
		if ( 'theme' === $type ) {
			switch_theme( $slug );
		} else {
			$file = $slug . '/' . $slug . '.php';
			$res  = activate_plugin( $file );
			if ( is_wp_error( $res ) ) {
				return $res;
			}
		}
		$activated = true;
	}

	if ( function_exists( 'opcache_reset' ) ) {
		@opcache_reset();
	}
	return array(
		'ok'        => true,
		'activated' => $activated,
		'flushed'   => sb_deploy_flush(),
		'status'    => sb_deploy_status(),
		'log'       => $skin->get_upgrade_messages(),
	);
}
