<?php
/**
 * Ersatz für die WP-CLI-Ausgabe, wenn tools/setup.php über die REST-Schnittstelle läuft.
 * Wird nur geladen, wenn WP-CLI nicht aktiv ist.
 */
defined( 'ABSPATH' ) || exit;

class WP_CLI {
	public static function log( $m ) {
		SB_Setup_Log::$l[] = (string) $m;
	}
	public static function warning( $m ) {
		SB_Setup_Log::$l[] = 'Warnung: ' . $m;
	}
	public static function success( $m ) {
		SB_Setup_Log::$l[] = 'OK: ' . $m;
	}
	public static function error( $m ) {
		throw new RuntimeException( (string) $m );
	}
}
