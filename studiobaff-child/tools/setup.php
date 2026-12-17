<?php
/**
 * Einmalige Einrichtung für studiobaff.com – mit WP-CLI ausführen:
 *
 *   wp eval-file wp-content/themes/studiobaff-child/tools/setup.php            # Probelauf, ändert nichts
 *   wp eval-file wp-content/themes/studiobaff-child/tools/setup.php schreiben  # Änderungen speichern
 *
 * Was passiert (nur mit „schreiben“):
 *  1. Projekt-Kategorien ergänzen (Infrastruktur, Fotografie & Drohne, 360° & Spatial, 3D & Animation, Web & Apps, Grafik & Design)
 *  2. Bestehende Projekte (per Slug) mit Kunde, Jahr, Leistung, Kurztext, Galerie und Startseiten-Auswahl füllen
 *  3. Bildunterschrift (Beschriftung) und Credit an den Bildern setzen – nur wenn dort noch nichts steht
 *  4. Neue Projekte Art-O-Mat Plus und Gaussian Splat Ebenfurth als ENTWURF anlegen
 *  4b. Projekte aus tools/projekte-neu.json als ENTWURF anlegen – nur Einträge mit "bestaetigt": true
 *      (mit „alle“ zusätzlich auch unbestätigte); Vorschaubild aus Vimeo, bestehende Felder bleiben
 *  4c. Kundennamen aller Projekte vereinheitlichen (ÖBB-Infrastruktur, ostertag ARCHITECTS, Geoconsult …) –
 *      alte Schreibweisen im Feld „Kunde“ werden überschrieben, im Seiteninhalt nur gemeldet
 *  5. Seite „Home – Neu 2026“ (ID 3356, sonst neu) als ENTWURF mit den Bausteinen befüllen
 *  5b. Seite „Kunden“ (/kunden/) mit der vollständigen Kundenliste als ENTWURF; Startseite verlinkt „Alle Kunden →“
 * Nichts wird gelöscht, nichts veröffentlicht. Vorher Backup machen.
 */

defined( 'ABSPATH' ) || exit;

$write = in_array( 'schreiben', $args ?? [], true );
$alle  = in_array( 'alle', $args ?? [], true );
$log   = fn( $m ) => WP_CLI::log( ( $write ? '' : '[Probe] ' ) . $m );

/* 1. Kategorien */
$cats = [
	'infrastruktur' => 'Infrastruktur',
	'photo'         => 'Fotografie & Drohne',
	'spatial'       => '360° & Spatial',
	'3d'            => '3D & Animation',
	'web'           => 'Web & Apps',
	'design'        => 'Grafik & Design',
	'event'         => 'Event & Livestream',
];
foreach ( $cats as $slug => $name ) {
	$t = get_term_by( 'slug', $slug, 'project-type' );
	if ( ! $t ) {
		$log( "Kategorie anlegen: $name" );
		$write && wp_insert_term( $name, 'project-type', [ 'slug' => $slug ] );
	} elseif ( $t->name !== $name ) {
		$log( "Kategorie umbenennen: {$t->name} → $name" );
		$write && wp_update_term( $t->term_id, 'project-type', [ 'name' => $name ] );
	}
}

/* 2./3. Projekte. Bilder: [Dateiname, Bildunterschrift, Credit] */
$OI = 'ÖBB-Infrastruktur / ostertag ARCHITECTS';
$FO = 'Fotografie: studiobaff';
$VI = '3D-Visualisierung: studiobaff';
$projects = [
	'weltapotheke-360' => [ 'jahr' => '2025', 'kunde' => 'Weltapotheke Wien', 'leistung' => '360°-Panorama', 'cats' => [ 'spatial', 'photo' ], 'text' => 'Virtueller Rundgang durch den Verkaufsraum.', 'featured' => 1,
		'bilder' => [ [ '15-01-2025_18-10-05', 'Verkaufsraum als 360°-Panorama', '360°: studiobaff' ] ] ],
	'bahnhof-kirchberg' => [ 'jahr' => '2020', 'kunde' => $OI, 'leistung' => '3D-Visualisierung', 'cats' => [ 'infrastruktur', '3d' ], 'text' => 'Barrierefreier Umbau mit neuem Personentunnel und Liften.',
		'bilder' => [ [ 'Bhf_Kirchberg_rev4_Take_5_1_CMP', 'Neues Stationsgebäude', $VI ] ] ],
	'bahnhof-ebreichsdorf-eroeffnet' => [ 'video' => 'https://vimeo.com/836466744', 'weitere' => [ 'https://vimeo.com/836466072', 'https://vimeo.com/825418913', 'https://vimeo.com/484194571' ], 'jahr' => '2018–23', 'kunde' => $OI, 'leistung' => 'Visualisierung, Drohne, Baudoku', 'cats' => [ 'infrastruktur', '3d', 'photo' ], 'featured' => 1,
		'text' => 'Neue Trasse der Pottendorfer Linie: von den Planungsbildern 2018 bis zur fotografischen Dokumentation der Eröffnung 2023, am Boden und aus der Luft.',
		'bilder' => [ [ 'DJI_0813', 'Bahnhof, Busbahnhof und Park-and-Ride aus der Luft', 'Drohne: studiobaff' ], [ '06_BHF_Ebreichsdorf_202309_0452-Bearbeitet', 'Bahnhofsgebäude mit Bahnsteigdach', $FO ], [ '06_BHF_Ebreichsdorf_202309_0361', 'Vorplatz und Zugang', $FO ], [ '06_BHF_Ebreichsdorf_202309_0490', 'Radboxen am Zugang', $FO ], [ 'Ebreichsdorf_v3_rev4_04_', 'Planungsvisualisierung 2018', $VI ] ] ],
	'bahnhof-ebreichsdorf-eroeffnet-2' => [ 'jahr' => '2023', 'kunde' => $OI, 'leistung' => '3D-Visualisierung', 'cats' => [ 'infrastruktur', '3d' ], 'text' => 'Modernisierung zur barrierefreien Mobilitätsdrehscheibe in Vorarlberg.',
		'bilder' => [ [ 'BHF_Hard_Fussach_v2019rev5a', 'Neuer Bahnsteig mit Holzdach', $VI ] ] ],
	'apoauhof' => [ 'jahr' => '2020–22', 'kunde' => 'Apotheke im Auhofcenter', 'leistung' => 'Website, Webshop, Betreuung', 'cats' => [ 'web' ], 'text' => 'Onlineshop, Mailing, Kundenlisten, Social Media – laufend betreut.',
		'bilder' => [ [ 'Auhof_Website_Mockup_banner', 'Webshop auf Desktop und Smartphone', 'Webdesign & Umsetzung: studiobaff' ] ] ],
	'weltapotheke' => [ 'jahr' => '2018–22', 'kunde' => 'Weltapotheke Wien', 'leistung' => 'Website, Webshop, Betreuung', 'cats' => [ 'web' ],
		'bilder' => [ [ 'Weltapotheke_Website_Mockup_banner', 'Webshop auf Desktop und Smartphone', 'Webdesign & Umsetzung: studiobaff' ] ] ],
	'bahnhof-wampersdorf' => [ 'video' => 'https://vimeo.com/712797290', 'jahr' => '2021', 'kunde' => 'ostertag ARCHITECTS', 'leistung' => '3D-Modelling, Rendering', 'cats' => [ 'infrastruktur', '3d' ],
		'bilder' => [ [ 'Bhf_Wampersdorf_rev2_Take1', 'Bahnsteigdach und Vorplatz', $VI ], [ 'Bhf_Wampersdorf_rev2_Take2', '', $VI ] ] ],
	'oswaldschleife' => [ 'jahr' => '2021', 'kunde' => $OI, 'leistung' => '3D, Fotografie', 'cats' => [ 'infrastruktur', '3d', 'photo' ], 'text' => 'Verlängerung der Brücke für ein zusätzliches Gleis, neue Verkleidung, teilweise Gründach.',
		'bilder' => [ [ 'Wittmayergasse_Rev5_Camera_8256x5504_21-01-09-09-1727', 'Verlängerte Brücke mit zusätzlichem Gleis', $VI ], [ 'Wittmayergasse_Rev5_Camera_8256x5504_21-01-09-09-1720', '', $VI ] ] ],
	'oebb-wientalquerung' => [ 'jahr' => '2018', 'kunde' => $OI, 'leistung' => '3D, Fotografie', 'cats' => [ 'infrastruktur', '3d', 'photo' ], 'featured' => 1,
		'text' => 'Rund 300 Meter lange neue Brücke der S80 über das Wiental – Visualisierung in reale Fotografie montiert.',
		'bilder' => [ [ 'Verbindungsbahn-Bruecke-013c_CMP', 'Neue Brücke, in die Fotografie des Bestands montiert', 'Fotomontage: studiobaff' ], [ 'Verbindungsbahn-Bruecke-038_2_CMP', '', 'Fotomontage: studiobaff' ] ] ],
	'bahnhof-hennersdorf-finished' => [ 'video' => 'https://vimeo.com/327951876', 'jahr' => '2015–18', 'kunde' => $OI, 'leistung' => '3D, Fotografie, Film', 'cats' => [ 'infrastruktur', '3d', 'photo' ],
		'text' => 'Ausbau der Pottendorfer Linie: Renderings in der Planung, Film und Fotografie nach Fertigstellung.',
		'bilder' => [ [ 'BHF_Hennersdorf_BrickAW_005', 'Bahnhof Hennersdorf bei Nacht', $FO ], [ 'BHF_Hennersdorf_BrickAW_001', '', $FO ], [ 'BHF_Hennersdorf_BrickAW_003', '', $FO ], [ 'BHF_Hennerdorf_rev2.0.00_00_04_02', 'Standbild aus dem Projektfilm', 'Film: studiobaff' ], [ 'Hennersdorf_rev5.2_Dcol_Cam_1_Comp', 'Planungsvisualisierung', $VI ] ] ],
	'bahnhof-achau' => [ 'jahr' => '2015', 'kunde' => $OI, 'leistung' => '3D-Visualisierung', 'cats' => [ 'infrastruktur', '3d' ],
		'bilder' => [ [ 'Achau_Vorplatz_rev5_MPC0003', 'Vorplatz mit Unterführung', $VI ], [ 'Achau_Vorplatz_rev5_MPC0001', '', $VI ] ] ],
	'bahnhof-muenchendorf' => [ 'jahr' => '2015', 'kunde' => $OI, 'leistung' => '3D-Visualisierung', 'cats' => [ 'infrastruktur', '3d' ],
		'bilder' => [ [ 'Bahnhof-Münchendorf_v2_Rev1_Cam2.1_001', '', $VI ] ] ],
	'schauspielhaus-plakatserie' => [ 'jahr' => '2014', 'kunde' => 'Günther Eder Grafisches Büro / Jung von Matt', 'leistung' => '3D, Fotografie, Plakat', 'cats' => [ 'design', '3d' ],
		'bilder' => [ [ 'Reel_009', 'Motiv der Plakatserie', '3D: studiobaff · Agentur: Jung von Matt' ], [ 'Reel_008', '', '3D: studiobaff · Agentur: Jung von Matt' ], [ 'Reel_010', '', '3D: studiobaff · Agentur: Jung von Matt' ] ] ],
	'hussl-st6n' => [ 'jahr' => '2013', 'kunde' => 'Hussl', 'leistung' => 'Produktvisualisierung', 'cats' => [ 'design', '3d' ], 'text' => 'Stuhlfamilie in allen Farb- und Lehnenvarianten.',
		'bilder' => [ [ 'ST6N_Familie_HIRES_BR_1_0000_1', 'ST6N und ST6N junior', 'Produktvisualisierung: studiobaff · Hersteller: Hussl' ], [ 'ST6N_Familie_HIRES_BR_Magenta_1_0005_1', '', 'Produktvisualisierung: studiobaff · Hersteller: Hussl' ], [ 'ST6N_Familie_HIRES_snow0032', '', 'Produktvisualisierung: studiobaff · Hersteller: Hussl' ] ] ],
	'2699' => [ 'jahr' => '2003', 'kunde' => 'ATV+ / Dirnberger Felice', 'leistung' => '3D-Logo, Visual Media', 'cats' => [ 'design', '3d' ], 'text' => 'Logo in 3D für den Start des ersten privaten österreichweiten Senders.',
		'bilder' => [ [ 'wpid824-Atvplus-009', '', 'studiobaff' ], [ 'atvplusprint04fin_work', '', 'studiobaff' ] ] ],
	// Bahnhof Hall: Kunde laut Florian (ostertag), Jahr und Leistung noch offen.
	'oebb-bahnhof-hall' => [ 'jahr' => '', 'kunde' => $OI, 'leistung' => '', 'cats' => [ 'infrastruktur' ], 'bilder' => [] ],
	// Ältere Doppel-Einträge: Felder setzen, aber nicht auf die Startseite.
	'bahnhof-ebreichsdorf' => [ 'jahr' => '2018', 'kunde' => $OI, 'leistung' => '3D-Visualisierung', 'cats' => [ 'infrastruktur', '3d' ],
		'bilder' => [ [ 'Ebreichsdorf_v3_rev4_04_', 'Übersicht', $VI ], [ 'Ebreichsdorf_v3_rev4_03_Vorplatz', 'Vorplatz', $VI ], [ 'Ebreichsdorf_v3_rev4_03_Bahnsteig', 'Bahnsteig', $VI ] ] ],
	'bahnhof-hennersdorf' => [ 'jahr' => '2015', 'kunde' => $OI, 'leistung' => '3D-Visualisierung', 'cats' => [ 'infrastruktur', '3d' ],
		'bilder' => [ [ 'Hennersdorf_rev5.2_Dcol_Cam_1_Comp', '', $VI ], [ 'Hennersdorf_rev5.2_Dcol_Cam_2_Comp', '', $VI ] ] ],
	'bahnhof-hennersdorf-movie' => [ 'jahr' => '2018', 'kunde' => $OI, 'leistung' => 'Film', 'cats' => [ 'infrastruktur', 'photo' ],
		'bilder' => [ [ 'BHF_Hennerdorf_rev2.0.00_00_04_02', 'Standbild aus dem Projektfilm', 'Film: studiobaff' ] ] ],
];

/** Original-Bild per Dateiname finden (ohne Größen-Suffix wie -600x403). */
$find = function ( string $part ) {
	global $wpdb;
	$like = '%' . $wpdb->esc_like( $part ) . '%';
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key='_wp_attached_file' AND meta_value LIKE %s ORDER BY post_id", $like ) );
	foreach ( $rows as $r ) {
		if ( ! preg_match( '/-\d+x\d+\.\w+$/', $r->meta_value ) ) {
			return (int) $r->post_id;
		}
	}
	return 0;
};

$miss = [];
foreach ( $projects as $slug => $d ) {
	$post = get_page_by_path( (string) $slug, OBJECT, 'portfolio' );
	if ( ! $post && is_numeric( $slug ) ) {
		$post = get_post( (int) $slug );
	}
	if ( ! $post || $post->post_type !== 'portfolio' ) {
		WP_CLI::warning( "Projekt nicht gefunden: $slug" );
		continue;
	}
	$gal = [];
	foreach ( $d['bilder'] as [ $file, $cap, $cr ] ) {
		$att = $find( $file );
		if ( ! $att ) {
			$miss[] = "$slug: $file";
			continue;
		}
		$gal[] = $att;
		if ( $write && $cap !== '' && wp_get_attachment_caption( $att ) === '' ) {
			wp_update_post( [ 'ID' => $att, 'post_excerpt' => $cap ] );
		}
		if ( $write && $cr !== '' && get_post_meta( $att, '_sb_credit', true ) === '' ) {
			update_post_meta( $att, '_sb_credit', $cr );
		}
	}
	$log( sprintf( '%-34s %-8s %-32s %d Bilder%s', $post->post_title, $d['jahr'], $d['kunde'], count( $gal ), ! empty( $d['featured'] ) ? '  ★ Startseite' : '' ) );
	if ( ! $write ) {
		continue;
	}
	$meta = [ '_sb_jahr' => $d['jahr'], '_sb_kunde' => $d['kunde'], '_sb_leistung' => $d['leistung'], '_sb_beschreibung' => $d['text'] ?? '', '_sb_galerie' => implode( ',', $gal ), '_sb_featured' => ! empty( $d['featured'] ) ? '1' : '', '_sb_video' => $d['video'] ?? '', '_sb_videos_weitere' => implode( "\n", $d['weitere'] ?? [] ) ];
	foreach ( $meta as $k => $v ) {
		if ( $v === '' ) {
			continue;
		}
		if ( get_post_meta( $post->ID, $k, true ) === '' ) {
			update_post_meta( $post->ID, $k, $v );
		}
	}
	wp_set_object_terms( $post->ID, $d['cats'], 'project-type', true );
}
foreach ( $miss as $m ) {
	WP_CLI::warning( "Bild nicht gefunden – bitte in der Galerie von Hand wählen: $m" );
}

/* 4. Neue Projekte als Entwurf */
$new = [
	[ 'Art-O-Mat Plus', 'art-o-mat-plus', [ '_sb_jahr' => '2026', '_sb_kunde' => 'Museum der Moderne Salzburg', '_sb_leistung' => 'KI-Web-App', '_sb_claim' => 'Ein Museum, ein Archiv und dein Blick.', '_sb_featured' => '1', '_sb_link' => 'https://art-o-mat-plus.museumdermoderne.at/', '_sb_beschreibung' => 'Besucherinnen und Besucher stellen mit KI aus dem Archiv des Museums ihren eigenen Kunstkosmos zusammen.' ], [ 'web' ] ],
	[ 'Brücke Ebenfurth – Gaussian Splat', 'ebenfurth-gaussian-splat', [ '_sb_jahr' => '2026', '_sb_kunde' => 'ÖBB', '_sb_leistung' => 'Gaussian Splat, Drohne', '_sb_link' => 'https://superspl.at/scene/c4c7bc62', '_sb_beschreibung' => 'Begehbares 3D-Modell aus Luftaufnahmen, direkt im Browser.' ], [ 'spatial', 'infrastruktur' ] ],
];
foreach ( $new as [ $title, $slug, $meta, $c ] ) {
	if ( get_page_by_path( $slug, OBJECT, 'portfolio' ) ) {
		$log( "Neues Projekt existiert schon: $title" );
		continue;
	}
	$log( "Neues Projekt als Entwurf: $title" );
	if ( $write ) {
		$id = wp_insert_post( [ 'post_type' => 'portfolio', 'post_status' => 'draft', 'post_title' => $title, 'post_name' => $slug ] );
		foreach ( $meta as $k => $v ) {
			update_post_meta( $id, $k, $v );
		}
		wp_set_object_terms( $id, $c, 'project-type', true );
	}
}

/* 4b. Projekte aus projekte-neu.json (geprüfte Sammlung) */
$json = json_decode( (string) file_get_contents( __DIR__ . '/projekte-neu.json' ), true ) ?: [];
if ( $write ) {
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
}
foreach ( $json as $j ) {
	if ( empty( $j['bestaetigt'] ) && ! $alle ) {
		$log( "Übersprungen (noch nicht bestätigt): {$j['titel']}" );
		continue;
	}
	$meta = [ '_sb_jahr' => $j['jahr'], '_sb_kunde' => $j['kunde'], '_sb_leistung' => $j['leistung'], '_sb_beschreibung' => $j['beschreibung'],
		'_sb_video' => $j['video'], '_sb_embed' => $j['embed'], '_sb_link' => $j['link'], '_sb_featured' => ! empty( $j['featured'] ) ? '1' : '',
		'_sb_videos_weitere' => implode( "\n", $j['videos_weitere'] ?? [] ) ];
	$post = get_page_by_path( $j['slug'], OBJECT, 'portfolio' );
	$log( ( $post ? 'Felder ergänzen: ' : 'Neues Projekt als Entwurf: ' ) . sprintf( '%-44s %-8s %s', $j['titel'], $j['jahr'], $j['kunde'] ) );
	if ( ! $write ) {
		continue;
	}
	$id = $post ? $post->ID : wp_insert_post( [ 'post_type' => 'portfolio', 'post_status' => 'draft', 'post_title' => $j['titel'], 'post_name' => $j['slug'] ] );
	if ( is_wp_error( $id ) || ! $id ) {
		WP_CLI::warning( "Anlegen fehlgeschlagen: {$j['slug']}" );
		continue;
	}
	foreach ( $meta as $k => $v ) {
		if ( $v !== '' && get_post_meta( $id, $k, true ) === '' ) {
			update_post_meta( $id, $k, $v );
		}
	}
	wp_set_object_terms( $id, $j['kategorien'], 'project-type', true );
	// Vorschaubild: zuerst ein ausgewähltes Filmbild aus tools/vorschaubilder/<slug>.jpg,
	// sonst Vimeo-Vorschau (Feld „thumbnail“, sonst oEmbed). Nur wenn noch keins gesetzt ist.
	$local = __DIR__ . '/vorschaubilder/' . $j['slug'] . '.jpg';
	if ( is_readable( $local ) && ! has_post_thumbnail( $id ) ) {
		$tmp = wp_tempnam( $j['slug'] . '.jpg' );
		copy( $local, $tmp );
		$att = media_handle_sideload( [ 'name' => $j['slug'] . '.jpg', 'tmp_name' => $tmp ], $id, $j['titel'] );
		if ( ! is_wp_error( $att ) ) {
			set_post_thumbnail( $id, $att );
			update_post_meta( $att, '_sb_credit', 'Film: studiobaff' );
		}
	}
	if ( ( $j['video'] !== '' || ! empty( $j['thumbnail'] ) ) && ! has_post_thumbnail( $id ) ) {
		$thumb = $j['thumbnail'] ?? '';
		if ( $thumb === '' ) {
			$o     = json_decode( (string) wp_remote_retrieve_body( wp_remote_get( 'https://vimeo.com/api/oembed.json?width=1920&url=' . rawurlencode( $j['video'] ) ) ), true );
			$thumb = $o['thumbnail_url'] ?? '';
		}
		if ( $thumb !== '' ) {
			$att = media_sideload_image( $thumb . ( str_contains( $thumb, '?' ) ? '&' : '?' ) . 'f=.jpg', $id, $j['titel'], 'id' );
			if ( ! is_wp_error( $att ) ) {
				set_post_thumbnail( $id, $att );
				update_post_meta( $att, '_sb_credit', 'Film: studiobaff' );
			}
		}
	}
}

/* 4c. Kundennamen vereinheitlichen (kurze Anzeigenamen, alte Schreibweisen werden überschrieben) */
$rename = [
	'/ÖBB[ -]?Infra(struktur)?(\s+AG)?\b/u'          => 'ÖBB-Infrastruktur',
	'/Ostertag\s*architects?(\s+ZT\s+GmbH)?/iu'      => 'ostertag ARCHITECTS',
	'/Geoconsult(\s+Wien)?\s+ZT(\s+Ges\.?\s*m\.?\s*b\.?\s*H\.?|\s+GesmbH|\s+GmbH)?/iu' => 'Geoconsult',
	'/\bIBV\b/u'                                      => 'IVB Innsbrucker Verkehrsbetriebe',
	'/\bAPG\b(?! Austrian)/u'                         => 'APG Austrian Power Grid',
	'/G(ü|ue)nth?er Eder(?! Grafisches)/u'            => 'Günther Eder Grafisches Büro',
];
$ids = get_posts( [ 'post_type' => 'portfolio', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' ] );
foreach ( $ids as $id ) {
	$old = (string) get_post_meta( $id, '_sb_kunde', true );
	$neu = $old === '' ? '' : preg_replace( array_keys( $rename ), array_values( $rename ), $old );
	if ( $neu !== $old ) {
		$log( sprintf( 'Kunde umbenennen (%s): %s → %s', get_the_title( $id ), $old, $neu ) );
		$write && update_post_meta( $id, '_sb_kunde', $neu );
	}
	// Alte Namen im Seiteninhalt (z. B. „Client:“ der alten Salient-Seiten) nur melden, nicht ändern.
	$content = (string) get_post_field( 'post_content', $id );
	if ( preg_match( '/Ostertag\s*architects|ÖBB Infra\b|\bIBV\b/iu', $content ) ) {
		WP_CLI::warning( 'Alter Kundenname im Seiteninhalt – bitte von Hand prüfen: ' . get_the_title( $id ) . " (ID $id)" );
	}
}

/* 5. Startseite (Kapitel als Slides) und Unterseiten – alles als Entwurf */
$hero = $find( 'BHF_Hennersdorf_BrickAW_005' );
$img  = fn( $f ) => $find( $f );
$services = <<<TXT
Infrastruktur & öffentlicher Raum | Bahnhöfe, Trassen, Brücken, Straßen, Leitungen. Wir betreuen UVP-Verfahren visuell und gestalten Planausstellungen und Bürgerbeteiligung. | {$img('Wittmayergasse_Rev5_Camera_8256x5504_21-01-09-09-1727')}
Fotografie, Video & Drohne | Architektur, Baustellen, Produkte, Luftaufnahmen, Events und Livestreams. | {$img('DJI_0813')}
Spatial Capture & 360° | Panoramen auch aus der Luft, Photogrammetrie, Gaussian Splats, Vorher-nachher-Vergleiche. | {$img('15-01-2025_18-10-05')}
3D-Visualisierung & Animation | Renderings und Filme für Projekte, bevor sie gebaut sind. | {$img('BHF_Hard_Fussach_v2019rev5a')}
Web-Apps, Websites & Shops | Museumsanwendungen, KI-Apps, Onlineshops – gebaut und betreut. | {$img('Weltapotheke_Website_Mockup_banner')}
Grafik & Typografie | Plakate, Logos, Erscheinungsbilder. Unser Ursprung. | {$img('Reel_009')}
Kommunikation & Konzept | Inhalte ordnen, Geschichten finden, Komplexes verständlich machen. | {$img('Ebreichsdorf_v3_rev4_04_')}
TXT;
$titles   = implode( "\n", array_map( fn( $l ) => trim( explode( '|', $l )[0] ), explode( "\n", $services ) ) );
$intro    = 'Wir helfen dabei, komplexe Vorhaben zu erklären, zu dokumentieren, zu visualisieren und digital zugänglich zu machen.';
$cta      = 'Sie wollen Ihr Projekt <em>sichtbar</em> machen?';

$pages = [
	'home' => [ 'Home – Neu 2026', 3356, <<<HTML
[sb_slide name="Start"][sb_hero bild="{$hero}" lead="Fotografie, 3D, Film, räumliche Erfassung und digitale Anwendungen – für Vorhaben, die erklärt werden wollen." info="Infrastruktur · Architektur · Kultur · Handel<br>Seit über 25 Jahren, Wien"]Wir machen Komplexes <em>sichtbar.</em>[/sb_hero][/sb_slide]

[sb_slide name="Haltung" ton="schwarz"][sb_statement]Wir finden Bilder für das, was <span>neu, speziell oder schwer zu fassen ist</span> – und machen es verständlich.[/sb_statement][/sb_slide]

[sb_slide name="Leistungen"][sb_teaser titel="Was wir tun" link="/leistungen/" rechts="Alle Leistungen →"]
{$titles}
[/sb_teaser][/sb_slide]

[sb_slide name="Arbeiten" ton="grau"][sb_featured titel="Ausgewählte Arbeiten" anzahl="4" link="/projekte/"][/sb_slide]

[sb_slide name="Kontakt" ton="akzent"][sb_contact titel="{$cta}" button="Kontakt aufnehmen →" link="/contact/" ton="akzent"]{$intro}[/sb_contact][/sb_slide]
HTML ],
	'leistungen' => [ 'Leistungen – Neu 2026', 0, <<<HTML
[sb_pagetitle intro="Sieben Bereiche, ein Ziel: Vorhaben verständlich machen – vom ersten Rendering bis zur Luftaufnahme der Eröffnung."]Leistungen[/sb_pagetitle]

[sb_services titel=""]
{$services}
[/sb_services]
HTML ],
	'projekte' => [ 'Projekte – Neu 2026', 0, <<<HTML
[sb_pagetitle]Projekte[/sb_pagetitle]

[sb_index titel="Projektverzeichnis"]

[sb_clients titel="Für" link="/kunden/"]ÖBB-Infrastruktur, ASFINAG, APG Austrian Power Grid, Netz Niederösterreich, IVB Innsbrucker Verkehrsbetriebe, Geoconsult, ostertag ARCHITECTS, STRABAG, Museum der Moderne Salzburg, Weltapotheke Wien, Apotheke im Auhofcenter, Hussl, Jung von Matt, Günther Eder Grafisches Büro, ATV+[/sb_clients]
HTML ],
	'profil' => [ 'Profil – Neu 2026', 0, <<<HTML
[sb_pagetitle]Profil[/sb_pagetitle]

[sb_profile titel="" zahl="25+" label="Jahre Projekterfahrung"]
studiobaff ist ein kleines Studio in Wien. Wir kommen aus Grafik, Typografie und Architekturvisualisierung – heute begleiten wir vor allem Infrastrukturvorhaben, vom ersten Rendering bis zur Luftaufnahme der Eröffnung.

Dazu kommen Fotografie, 360°-Räume und digitale Anwendungen, zuletzt eine KI-App für ein Museum. Ein Team, ein Ansprechpartner, vom Konzept bis zur Umsetzung.
[/sb_profile]
HTML ],
	'kontakt' => [ 'Kontakt – Neu 2026', 0, <<<HTML
[sb_contact titel="{$cta}" button="" ton="akzent" adresse="ja"]{$intro}[/sb_contact]
HTML ],
];

foreach ( $pages as $key => [ $title, $fixed, $content ] ) {
	$page = [ 'post_type' => 'page', 'post_status' => 'draft', 'post_title' => $title, 'post_content' => $content ];
	$old  = $fixed ? get_post( $fixed ) : null;
	if ( ! $old || $old->post_type !== 'page' ) {
		$found = get_posts( [ 'post_type' => 'page', 'post_status' => 'any', 'meta_key' => '_sb_setup', 'meta_value' => $key, 'numberposts' => 1 ] );
		$old   = $found[0] ?? null;
	}
	if ( $old ) {
		if ( $old->post_status === 'publish' && ! $fixed ) {
			$log( "$title ist schon veröffentlicht – bleibt unverändert" );
			continue;
		}
		$page['ID']          = $old->ID;
		$page['post_status'] = $old->post_status;
		$log( "$title (ID {$old->ID}) befüllen – Status bleibt: {$old->post_status}" );
	} else {
		$log( "$title neu als Entwurf anlegen" );
	}
	if ( ! $write ) {
		continue;
	}
	$id = wp_insert_post( wp_slash( $page ), true );
	if ( is_wp_error( $id ) ) {
		WP_CLI::warning( $id->get_error_message() );
		continue;
	}
	update_post_meta( $id, '_sb_setup', $key );
	update_post_meta( $id, '_wp_page_template', 'templates/page-studiobaff.php' );
	update_post_meta( $id, '_wpb_vc_js_status', 'false' ); // im klassischen Editor öffnen
	$log( '  Vorschau: ' . get_preview_post_link( $id ) );
}

/* 5b. Seite „Kunden“ mit allen Kunden als Entwurf (Quelle: Liste der alten Startseite + neue Kunden) */
$kunden = <<<TXT
[sb_clients titel="Kunden" alle="1"]AIT, APG Austrian Power Grid, Apotheke im Auhofcenter, Arch. Albert Wimmer, Arch. ETH/SIA Jost Kutter, Arch. Frank & Partner, Arch. Regine Freimüller, Armani Cosmetics, Artemide, ARWAG, ASFINAG, austrianfashion.net, Außenwirtschaft Österreich, AWO, aws Design, Baduscho, Bauart Architecture, Baumschlager Eberle, Bayer Austria, Bio Wipptal, Blachère Illumination, Blaich & Delugan Architekten, BMW Wien, Bon Ton, Büro X, Christian Harant Design, Cinecraft, Continental Reifen, COR Interlübke, Creativwirtschaft Austria, Delta Projektconsult, Detzlhofer, DMC01, Dorfilm, Duschek & Duschek, EBG, EOOS, EOS, Erich Jakob, Erste Bank, ETL Bestattungen, Eva Blut Accessories, FCP, Flughafen Wien, Frener & Reifer, GC Vision, Geoconsult, gregerpauschitz, Günther Eder Grafisches Büro, Holodeck Architects, Hussl, IAKW-AG, ILF Engineers, Ina Peichl, Ingeborg Kumpfmüller, ITSN, IVB Innsbrucker Verkehrsbetriebe, Jabornegg & Pálffy Architekten, Jung von Matt/Donau, Lilli Hollein Design, List Tour Consult, Lucy.D, L’Oréal Paris/Italy, Migra, Mobilis Collection, Mocca Communication Services, Moser Architekten, Museum der Moderne Salzburg, Mutual Loop, Netz Niederösterreich, Neues Leben, Neusiedler Papierwerke, Nippon Express, Ö3, ÖBB-Infrastruktur, ÖBV, ORF ON, ORF TV, ÖSGI Soka Gakkai International Österreich, ostertag ARCHITECTS, PARC, Platou, Plattform für Tourismus und Architektur, Polka Produktdesign, Prisma Holding, Prodomo, Prof. Boris Podrecca, Prof. Paolo Piva, Raiffeisen evolution, Rebecca International, Riepl Kaufmann Bammer Architecture, Roman Bönsch, Roshbina Real Estate, Sabina Hörtner, Scandia Austria Holding, Schäfer Design, Schauspielhaus Wien, Schiedel, Schnittbogen, Schreiner & Kastler, Shopping City Süd, Smart Living, Söhne & Partner Architekten, Sonia Gangl, Stefan Mussil, STRABAG, Tempore, Theater Foxfire, Themata Kommunikation, Tritthart Architekten, Trodat, TU Wien, TVT, Unique, Universität für angewandte Kunst Wien, Urban Zesch, Urbanspeed, Villeroy & Boch, Weltapotheke Wien, Wiener Klappe, Wiener Konzerthaus, Wiener Tafel, Wirtschaftskammer Wien Creative Space[/sb_clients]

[sb_contact titel="Sie wollen Ihr Projekt <em>sichtbar</em> machen?" button="Kontakt aufnehmen →" link="/contact/"]Wir helfen dabei, komplexe Vorhaben zu erklären, zu dokumentieren, zu visualisieren und digital zugänglich zu machen.[/sb_contact]
TXT;
$kp = get_page_by_path( 'kunden', OBJECT, 'page' );
$log( $kp ? 'Seite „Kunden“ existiert (ID ' . $kp->ID . ') – Inhalt wird ersetzt, Status bleibt' : 'Seite „Kunden“ als Entwurf anlegen (/kunden/)' );
if ( $write ) {
	$kid = wp_insert_post( wp_slash( [ 'ID' => $kp->ID ?? 0, 'post_type' => 'page', 'post_status' => $kp->post_status ?? 'draft', 'post_title' => 'Kunden', 'post_name' => 'kunden', 'post_content' => $kunden ] ), true );
	if ( ! is_wp_error( $kid ) ) {
		update_post_meta( $kid, '_wp_page_template', 'templates/page-studiobaff.php' );
		update_post_meta( $kid, '_wpb_vc_js_status', 'false' );
	}
}

WP_CLI::success( $write ? 'Fertig.' : 'Probelauf beendet – mit „schreiben“ ausführen, um zu speichern.' );
