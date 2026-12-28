<?php
/**
 * Polylang einrichten und Übersetzungen aus lang/*.json abgleichen.
 * Aufruf: POST /wp-json/sb/v1/polylang            → Probelauf (nur Bericht)
 *         POST /wp-json/sb/v1/polylang?schreiben=1 → ausführen
 *         …&sprache=en                            → nur diese Sprache
 * Erwartet aus dem Aufrufer: $schreiben (bool), $nur (string), $log (array).
 * Wiederholbar: Vorhandenes wird aktualisiert, nicht doppelt angelegt.
 * Deutsch ist Standard (ohne /de/), jede lang/xx.json ergibt eine Sprache unter /xx/.
 */
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'PLL' ) || ! function_exists( 'pll_insert_post' ) ) {
	$log[] = 'FEHLER: Polylang (≥ 3.7) ist nicht aktiv.';
	return;
}

$pll   = PLL();
$model = $pll->model;
$opts  = $pll->options;
$langs = [];
foreach ( glob( SB_DIR . '/lang/*.json' ) as $f ) {
	$slug = basename( $f, '.json' );
	if ( $nur !== '' && $slug !== $nur ) {
		continue;
	}
	$d = json_decode( (string) file_get_contents( $f ), true );
	if ( ! is_array( $d ) || empty( $d['locale'] ) ) {
		$log[] = "FEHLER: lang/$slug.json unlesbar.";
		continue;
	}
	$langs[ $slug ] = $d;
}

/* 1. Sprachen ------------------------------------------------------------ */
$want = [ 'de' => [ 'locale' => 'de_AT', 'name' => 'Deutsch', 'flag' => 'at', 'order' => 0 ] ] + $langs;
$log[] = 'Vorhanden: ' . implode( ', ', array_map( fn( $l ) => $l->slug . '/' . $l->locale . ( $l->is_default ? ' (Standard)' : '' ) . ' Start ' . $l->page_on_front, $model->languages->get_list() ) ) . ' · Übersetzungen Startseite: ' . wp_json_encode( pll_get_post_translations( (int) get_option( 'page_on_front' ) ) );

// Reparatur: Polylang legt beim Aktivieren selbst eine Standardsprache an (hier en_US statt Deutsch).
// Solange es noch keine Übersetzungen gibt, gehört aller vorhandene Inhalt zu Deutsch.
$default = $model->languages->get_default();
if ( $default && $default->slug !== 'de' ) {
	$log[] = "Reparatur: Standardsprache ist {$default->slug} → alle bisherigen Inhalte auf de, de wird Standard.";
	if ( $schreiben ) {
		if ( ! $model->languages->get( 'de' ) ) {
			$model->languages->add( [ 'name' => 'Deutsch', 'slug' => 'de', 'locale' => 'de_AT', 'rtl' => false, 'term_group' => 0, 'flag' => 'at' ] );
		}
		$model->languages->update_default( 'de' );
		$model->languages->clean_cache();
		$all = get_posts( [ 'post_type' => 'any', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids', 'lang' => '' ] );
		foreach ( $all as $id ) {
			if ( pll_get_post_language( $id ) === $default->slug && count( pll_get_post_translations( $id ) ) <= 1 ) {
				pll_set_post_language( $id, 'de' );
			}
		}
		foreach ( get_taxonomies() as $tx ) {
			if ( ! pll_is_translated_taxonomy( $tx ) ) {
				continue;
			}
			foreach ( get_terms( [ 'taxonomy' => $tx, 'hide_empty' => false, 'fields' => 'ids', 'lang' => '' ] ) as $tid ) {
				if ( pll_get_term_language( $tid ) === $default->slug && count( pll_get_term_translations( $tid ) ) <= 1 ) {
					pll_set_term_language( $tid, 'de' );
				}
			}
		}
	}
}
// Gebietsschema/Name einer vorhandenen Sprache an die Datei angleichen (z. B. en_US → en_GB).
foreach ( $want as $slug => $d ) {
	$l = $model->languages->get( $slug );
	if ( $l && ( $l->locale !== $d['locale'] || $l->name !== $d['name'] || (int) $l->term_group !== (int) $d['order'] ) ) {
		$log[] = "Sprache angleichen: $slug {$l->locale} → {$d['locale']}";
		if ( $schreiben ) {
			$r = $model->languages->update( [ 'lang_id' => $l->term_id, 'name' => $d['name'], 'slug' => $slug, 'locale' => $d['locale'], 'term_group' => (int) $d['order'], 'flag' => $d['flag'] ] );
			if ( is_wp_error( $r ) ) {
				$log[] = '  FEHLER: ' . $r->get_error_message();
			}
		}
	}
}
foreach ( $want as $slug => $d ) {
	if ( $model->languages->get( $slug ) ) {
		continue;
	}
	$log[] = "Sprache anlegen: $slug ({$d['locale']})";
	if ( $schreiben ) {
		$r = $model->languages->add( [ 'name' => $d['name'], 'slug' => $slug, 'locale' => $d['locale'], 'rtl' => false, 'term_group' => (int) $d['order'], 'flag' => $d['flag'] ] );
		if ( is_wp_error( $r ) ) {
			$log[] = '  FEHLER: ' . $r->get_error_message();
		}
	}
}
if ( ! $schreiben && ! $model->languages->get( 'de' ) ) {
	$log[] = 'Probelauf endet hier (Sprachen fehlen noch).';
	return;
}
if ( $schreiben ) {
	if ( $opts['default_lang'] !== 'de' ) {
		$model->languages->update_default( 'de' );
		$log[] = 'Standardsprache: de';
	}
	$opts['hide_default']  = true;  // Deutsch ohne /de/
	$opts['force_lang']    = 1;     // Sprache aus dem Verzeichnis /xx/
	$opts['rewrite']       = true;  // /en/ statt /language/en/
	$opts['redirect_lang'] = true;  // Startseite je Sprache = /en/ statt /en/home-en/
	$opts['browser']       = false; // keine automatische Umleitung nach Browsersprache
	$opts['media_support'] = false; // Bilder für alle Sprachen gemeinsam
	$opts['sync']          = [ 'taxonomies', 'post_meta', '_thumbnail_id', 'menu_order', '_wp_page_template' ];
	$opts->save();
	$model->languages->clean_cache();
	$model->set_language_in_mass();
	$log[] = 'Optionen gesetzt; Inhalte ohne Sprache → de.';
}

$de_lang = $model->languages->get( 'de' );

/* Hilfsfunktionen ---------------------------------------------------------- */
$rel = fn( $url ) => wp_make_link_relative( (string) $url );
$clients_of = function ( int $de_id ): string {
	$c = (string) get_post_field( 'post_content', $de_id, 'raw' );
	return preg_match( '#\[sb_clients[^\]]*\](.*?)\[/sb_clients\]#s', $c, $m ) ? trim( $m[1] ) : '';
};

/* 2. je Sprache ------------------------------------------------------------ */
$menus = (array) ( $opts['nav_menus'] ?? [] );
$theme = get_option( 'stylesheet' );
foreach ( $langs as $L => $d ) {
	$log[] = "== $L ==";
	if ( ! $model->languages->get( $L ) ) {
		$log[] = '  (Sprache fehlt noch – im Probelauf übersprungen)';
		continue;
	}

	/* 2a. Projektbereiche */
	$term_map = [];
	foreach ( get_terms( [ 'taxonomy' => 'project-type', 'hide_empty' => false, 'lang' => 'de' ] ) as $t ) {
		$name = $d['terms'][ $t->slug ] ?? '';
		if ( $name === '' ) {
			continue;
		}
		$tr = pll_get_term( $t->term_id, $L );
		if ( $tr ) {
			$term_map[ $t->term_id ] = $tr;
			if ( $schreiben && get_term( $tr )->name !== $name ) {
				wp_update_term( $tr, 'project-type', [ 'name' => $name ] );
			}
			continue;
		}
		$log[] = "  Bereich: {$t->name} → $name";
		if ( $schreiben ) {
			$slug = sanitize_title( $name );
			if ( term_exists( $slug, 'project-type' ) ) {
				$slug = $t->slug . '-' . $L;
			}
			$r = pll_insert_term( $name, 'project-type', $L, [ 'slug' => $slug ] );
			if ( is_wp_error( $r ) ) {
				$log[] = '    FEHLER: ' . $r->get_error_message();
				continue;
			}
			$term_map[ $t->term_id ] = (int) $r['term_id'];
			pll_save_term_translations( array_merge( pll_get_term_translations( $t->term_id ), [ 'de' => $t->term_id, $L => (int) $r['term_id'] ] ) );
		}
	}

	/* 2b. Seiten – zuerst anlegen, dann Inhalte (Links auf andere übersetzte Seiten) */
	$page_ids = [];
	foreach ( $d['pages'] as $de_id => $pg ) {
		$de_id = (int) $de_id;
		if ( ! get_post( $de_id ) ) {
			$log[] = "  FEHLER: Seite $de_id fehlt.";
			continue;
		}
		$tr = pll_get_post( $de_id, $L );
		if ( ! $tr ) {
			$log[] = "  Seite anlegen: {$pg['title']} (/$L/{$pg['slug']}/)";
			if ( $schreiben ) {
				$tr = pll_insert_post( [ 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $pg['title'], 'post_name' => $pg['slug'], 'post_content' => '', 'post_parent' => 0, 'menu_order' => (int) get_post_field( 'menu_order', $de_id ) ], $L );
				if ( is_wp_error( $tr ) || ! $tr ) {
					$log[] = '    FEHLER beim Anlegen.';
					continue;
				}
				$tpl = get_post_meta( $de_id, '_wp_page_template', true );
				if ( $tpl ) {
					update_post_meta( $tr, '_wp_page_template', $tpl );
				}
				pll_save_post_translations( array_merge( pll_get_post_translations( $de_id ), [ 'de' => $de_id, $L => $tr ] ) );
			}
		}
		if ( $tr ) {
			$page_ids[ $de_id ] = (int) $tr;
		}
	}
	foreach ( $d['pages'] as $de_id => $pg ) {
		$tr = $page_ids[ (int) $de_id ] ?? 0;
		if ( ! $tr ) {
			continue;
		}
		$content = preg_replace_callback( '/\{page:(\d+)\}/', fn( $m ) => $rel( get_permalink( $page_ids[ (int) $m[1] ] ?? (int) $m[1] ) ), $pg['content'] );
		$content = preg_replace_callback( '/\{clients:(\d+)\}/', fn( $m ) => $clients_of( (int) $m[1] ), $content );
		$p       = get_post( $tr );
		if ( $p->post_content !== $content || $p->post_title !== $pg['title'] ) {
			$log[] = "  Seite Inhalt: {$pg['title']}";
			if ( $schreiben ) {
				wp_update_post( [ 'ID' => $tr, 'post_title' => $pg['title'], 'post_content' => $content ] );
			}
		}
	}

	/* 2c. Projekte */
	$skip = [ '_edit_lock', '_edit_last', '_wp_old_slug', '_wp_old_date', '_encloseme', '_pingme' ];
	$ohne = [];
	foreach ( get_posts( [ 'post_type' => 'portfolio', 'post_status' => 'publish', 'numberposts' => -1, 'lang' => 'de' ] ) as $src ) {
		$e     = $d['projects'][ $src->post_name ] ?? null;
		$title = $e['t'] ?? $src->post_title;
		if ( ! $e ) {
			$ohne[] = $src->post_name;
		}
		$tr = pll_get_post( $src->ID, $L );
		if ( ! $tr ) {
			$log[] = "  Projekt anlegen: $title";
			if ( ! $schreiben ) {
				continue;
			}
			$slug = sanitize_title( $e['s'] ?? $title );
			if ( $slug === $src->post_name || get_page_by_path( $slug, OBJECT, 'portfolio' ) ) {
				$slug = $src->post_name . '-' . $L;
			}
			$tr = pll_insert_post( [
				'post_type'     => 'portfolio',
				'post_status'   => 'publish',
				'post_title'    => $title,
				'post_name'     => $slug,
				'post_content'  => $src->post_content,
				'post_excerpt'  => $src->post_excerpt,
				'post_date'     => $src->post_date,
				'post_date_gmt' => $src->post_date_gmt,
				'menu_order'    => $src->menu_order,
				'post_author'   => $src->post_author,
			], $L );
			if ( is_wp_error( $tr ) || ! $tr ) {
				$log[] = '    FEHLER beim Anlegen.';
				continue;
			}
			foreach ( get_post_meta( $src->ID ) as $k => $vals ) {
				if ( in_array( $k, $skip, true ) || str_starts_with( $k, '_pll' ) ) {
					continue;
				}
				delete_post_meta( $tr, $k );
				foreach ( $vals as $v ) {
					add_post_meta( $tr, $k, maybe_unserialize( $v ) );
				}
			}
			pll_save_post_translations( array_merge( pll_get_post_translations( $src->ID ), [ 'de' => $src->ID, $L => $tr ] ) );
		} elseif ( $schreiben && get_the_title( $tr ) !== $title ) {
			wp_update_post( [ 'ID' => $tr, 'post_title' => $title ] );
		}
		if ( ! $schreiben ) {
			continue;
		}
		// Übersetzte Felder; ohne Übersetzung bleibt der deutsche Text.
		$fields = [ 'l' => '_sb_leistung', 'x' => '_sb_beschreibung', 'c' => '_sb_claim', 'k' => '_sb_kunde' ];
		foreach ( $fields as $short => $key ) {
			$val = isset( $e[ $short ] ) ? $e[ $short ] : (string) get_post_meta( $src->ID, $key, true );
			update_post_meta( $tr, $key, $val );
		}
		$terms = wp_get_object_terms( $src->ID, 'project-type', [ 'fields' => 'ids' ] );
		$tt    = array_values( array_filter( array_map( fn( $id ) => $term_map[ $id ] ?? 0, (array) $terms ) ) );
		wp_set_object_terms( $tr, $tt, 'project-type' );
	}
	if ( $ohne ) {
		$log[] = '  Projekte ohne Übersetzung (deutscher Text übernommen): ' . implode( ', ', $ohne );
	}

	/* 2d. Menü mit Sprachumschalter */
	$mname = $d['menu']['name'] ?? "Hauptmenü – $L";
	$menu  = wp_get_nav_menu_object( $mname );
	if ( ! $menu ) {
		$log[] = "  Menü anlegen: $mname";
		if ( $schreiben ) {
			$mid = wp_create_nav_menu( $mname );
			foreach ( $d['menu']['items'] as $i => [ $label, $de_id ] ) {
				wp_update_nav_menu_item( $mid, 0, [ 'menu-item-title' => $label, 'menu-item-url' => get_permalink( $page_ids[ $de_id ] ?? $de_id ), 'menu-item-type' => 'custom', 'menu-item-status' => 'publish', 'menu-item-position' => $i + 1 ] );
			}
			$menu = wp_get_nav_menu_object( $mid );
		}
	}
	if ( $menu ) {
		$menus[ $theme ]['top_nav'][ $L ] = $menu->term_id;
	}
}

/* 3. Hauptmenü-Zuordnung und Sprachumschalter in allen Menüs --------------- */
$de_menu = get_nav_menu_locations()['top_nav'] ?? 0;
if ( ! empty( $menus[ $theme ]['top_nav'] ) && empty( $menus[ $theme ]['top_nav']['de'] ) && $de_menu ) {
	$menus[ $theme ]['top_nav']['de'] = $de_menu;
}
foreach ( array_unique( array_filter( (array) ( $menus[ $theme ]['top_nav'] ?? [] ) ) ) as $mid ) {
	$has = false;
	foreach ( (array) wp_get_nav_menu_items( $mid ) as $it ) {
		$has = $has || $it->url === '#pll_switcher';
	}
	if ( $has ) {
		continue;
	}
	$log[] = "Sprachumschalter in Menü $mid";
	if ( $schreiben ) {
		$item = wp_update_nav_menu_item( $mid, 0, [ 'menu-item-title' => 'Sprache', 'menu-item-url' => '#pll_switcher', 'menu-item-type' => 'custom', 'menu-item-status' => 'publish', 'menu-item-position' => 99 ] );
		update_post_meta( $item, '_pll_menu_item', [ 'layout' => 'dropdown', 'show_labels' => 'codes', 'show_flags' => 0, 'hide_current' => 0, 'hide_if_empty' => 0, 'hide_if_no_translation' => 0, 'force_home' => 0 ] );
	}
}
if ( $schreiben ) {
	$opts['nav_menus'] = $menus;
	$opts->save();
	$model->languages->clean_cache(); // Sprachdaten enthalten die Startseite je Sprache
	delete_transient( 'pll_languages_list' );
	flush_rewrite_rules();
	if ( function_exists( 'sb_deploy_flush' ) ) {
		sb_deploy_flush();
	}
	$log[] = 'Menüs zugeordnet, Permalinks und Cache erneuert.';
}
