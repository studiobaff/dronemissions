<?php
defined( 'ABSPATH' ) || exit;

/** Projektfelder: Schlüssel => [Bezeichnung, Typ, Hinweis] */
function sb_fields(): array {
	return [
		'_sb_kunde'        => [ 'Kunde', 'text', 'z. B. ÖBB Infra / Ostertagarchitects' ],
		'_sb_jahr'         => [ 'Jahr', 'text', 'z. B. 2023 oder 2018–23 – bestimmt die Reihenfolge im Verzeichnis' ],
		'_sb_leistung'     => [ 'Leistung', 'text', 'kurz, z. B. Visualisierung, Drohne, Baudoku' ],
		'_sb_beschreibung' => [ 'Kurzbeschreibung', 'textarea', '1–3 Sätze, erscheint oben in der Projektansicht' ],
		'_sb_link'         => [ 'Link (live ansehen)', 'url', 'App, Panoramatour, Vimeo, SuperSplat …' ],
		'_sb_video'        => [ 'Film (Vimeo/YouTube)', 'url', 'Adresse des Videos, z. B. https://vimeo.com/836466744 – wird als Player über den Bildern gezeigt' ],
		'_sb_reel'         => [ 'Kurzfilm ohne Ton (MP4)', 'url', 'optional: läuft oben stumm in Schleife statt des Titelbilds. Mit Film (Feld darüber) startet der Knopf in der Mitte weiterhin den ganzen Film' ],
		'_sb_reel_mobil'   => [ 'Kurzfilm fürs Handy (MP4)', 'url', 'optional: kleinere Datei, sonst wird die große genommen' ],
		'_sb_reel2'        => [ 'Zweiter Kurzfilm (MP4)', 'url', 'optional: stumm, als erstes in der Galerie' ],
		'_sb_reel2_mobil'  => [ 'Zweiter Kurzfilm fürs Handy (MP4)', 'url', 'optional: kleinere Datei' ],
		'_sb_reel2_text'   => [ 'Unterschrift zum zweiten Kurzfilm', 'text', 'optional' ],
		'_sb_embed'        => [ 'Einbetten (iframe-Adresse)', 'url', 'optional: wird als interaktive Ansicht in der Projektseite gezeigt, z. B. https://superspl.at/s?id=…' ],
		'_sb_claim'        => [ 'Text-Kachel', 'text', 'für Projekte ohne Bild: großer Satz auf der Startseiten-Kachel' ],
		'_sb_featured'     => [ 'Auf der Startseite zeigen', 'checkbox', 'unter „Ausgewählte Arbeiten“ (Reihenfolge: Feld „Reihenfolge“ rechts bei Seiten-Attribute, sonst neueste zuerst)' ],
		'_sb_galerie'      => [ 'Bilder', 'gallery', 'Reihenfolge per Ziehen. Bildunterschrift = „Beschriftung“, Credit = „Credit“ in der Mediathek' ],
	];
}

/* REST-API: Portfolio, Kategorien und Felder freigeben (zum Anlegen neuer Projekte per App-Passwort). */
add_filter( 'register_post_type_args', function ( $args, $type ) {
	if ( $type === 'portfolio' ) {
		$args['show_in_rest'] = true;
		$args['rest_base']    = 'portfolio';
		$args['supports']     = array_unique( array_merge( (array) ( $args['supports'] ?? [] ), [ 'title', 'editor', 'thumbnail', 'custom-fields', 'page-attributes' ] ) );
	}
	return $args;
}, 20, 2 );

add_filter( 'register_taxonomy_args', function ( $args, $tax ) {
	if ( in_array( $tax, [ 'project-type', 'project-attributes' ], true ) ) {
		$args['show_in_rest'] = true;
	}
	return $args;
}, 20, 2 );

add_action( 'init', function () {
	$auth = fn() => current_user_can( 'edit_posts' );
	foreach ( sb_fields() as $key => $f ) {
		register_post_meta( 'portfolio', $key, [
			'type'          => $f[1] === 'checkbox' ? 'boolean' : 'string',
			'single'        => true,
			'show_in_rest'  => true,
			'auth_callback' => $auth,
		] );
	}
	register_post_meta( 'portfolio', '_sb_sort', [ 'type' => 'integer', 'single' => true, 'show_in_rest' => true, 'auth_callback' => $auth ] );
	register_post_meta( 'attachment', '_sb_credit', [ 'type' => 'string', 'single' => true, 'show_in_rest' => true, 'auth_callback' => $auth ] );
}, 20 );

/* Feld-Box im Projekt-Editor */
add_action( 'add_meta_boxes', function () {
	add_meta_box( 'sb_project', 'studiobaff – Projektangaben', 'sb_meta_box', 'portfolio', 'normal', 'high' );
} );

function sb_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'sb_save', 'sb_nonce' );
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( sb_fields() as $key => [ $label, $type, $hint ] ) {
		$v  = get_post_meta( $post->ID, $key, true );
		$id = esc_attr( ltrim( $key, '_' ) );
		echo '<tr><th><label for="' . $id . '">' . esc_html( $label ) . '</label></th><td>';
		switch ( $type ) {
			case 'textarea':
				printf( '<textarea id="%s" name="%s" rows="3" class="large-text">%s</textarea>', $id, esc_attr( $key ), esc_textarea( $v ) );
				break;
			case 'checkbox':
				printf( '<label><input type="checkbox" id="%s" name="%s" value="1" %s> %s</label>', $id, esc_attr( $key ), checked( (bool) $v, true, false ), esc_html( $hint ) );
				$hint = '';
				break;
			case 'gallery':
				$ids = array_filter( array_map( 'intval', explode( ',', (string) $v ) ) );
				echo '<div class="sb-gal" data-target="' . $id . '"><ul class="sb-gal-list">';
				foreach ( $ids as $a ) {
					echo '<li data-id="' . (int) $a . '">' . wp_get_attachment_image( $a, 'thumbnail' ) . '</li>';
				}
				echo '</ul>';
				printf( '<input type="hidden" id="%s" name="%s" value="%s">', $id, esc_attr( $key ), esc_attr( implode( ',', $ids ) ) );
				echo '<button type="button" class="button sb-gal-pick">Bilder auswählen …</button></div>';
				break;
			default:
				printf( '<input type="%s" id="%s" name="%s" value="%s" class="regular-text">', $type === 'url' ? 'url' : 'text', $id, esc_attr( $key ), esc_attr( $v ) );
		}
		if ( $hint ) {
			echo '<p class="description">' . esc_html( $hint ) . '</p>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

add_action( 'save_post_portfolio', function ( int $id ) {
	if ( ! isset( $_POST['sb_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['sb_nonce'] ), 'sb_save' ) || ! current_user_can( 'edit_post', $id ) || wp_is_post_revision( $id ) ) {
		return;
	}
	foreach ( sb_fields() as $key => [ , $type ] ) {
		$raw = wp_unslash( $_POST[ $key ] ?? '' );
		$val = match ( $type ) {
			'checkbox' => $raw ? '1' : '',
			'textarea' => sanitize_textarea_field( $raw ),
			'url'      => esc_url_raw( $raw ),
			'gallery'  => implode( ',', array_filter( array_map( 'intval', explode( ',', $raw ) ) ) ),
			default    => sanitize_text_field( $raw ),
		};
		$val === '' ? delete_post_meta( $id, $key ) : update_post_meta( $id, $key, $val );
	}
} );

/* Galerie-Auswahl im Editor (WordPress-Mediathek, sortierbar) */
add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( ! in_array( $hook, [ 'post.php', 'post-new.php' ], true ) || get_post_type() !== 'portfolio' ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'jquery-ui-sortable' );
	wp_add_inline_style( 'wp-admin', '.sb-gal-list{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 10px}.sb-gal-list li{margin:0;cursor:move}.sb-gal-list img{width:96px;height:96px;object-fit:cover;display:block}' );
	wp_add_inline_script( 'jquery-ui-sortable', <<<'JS'
jQuery(function($){
	$('.sb-gal').each(function(){
		var box=$(this), list=box.find('.sb-gal-list'), input=$('#'+box.data('target'));
		var sync=function(){input.val(list.children().map(function(){return $(this).data('id')}).get().join(','))};
		list.sortable({update:sync});
		box.on('click','.sb-gal-pick',function(e){
			e.preventDefault();
			var ids=input.val()?input.val().split(','):[];
			var frame=wp.media({title:'Projektbilder',multiple:'add',library:{type:'image'},button:{text:'Übernehmen'}});
			frame.on('open',function(){var sel=frame.state().get('selection');ids.forEach(function(id){var a=wp.media.attachment(id);a.fetch();sel.add(a)})});
			frame.on('select',function(){
				list.empty();
				frame.state().get('selection').each(function(a){
					var s=a.get('sizes'),u=(s&&s.thumbnail?s.thumbnail.url:a.get('url'));
					list.append($('<li>').attr('data-id',a.id).data('id',a.id).append($('<img>').attr('src',u)));
				});
				sync();
			});
			frame.open();
		});
	});
});
JS );
} );

/* Spalten in der Projektliste */
add_filter( 'manage_portfolio_posts_columns', function ( $c ) {
	$n = [];
	foreach ( $c as $k => $v ) {
		$n[ $k ] = $v;
		if ( $k === 'title' ) {
			$n['sb_jahr']  = 'Jahr';
			$n['sb_kunde'] = 'Kunde';
			$n['sb_home']  = 'Startseite';
		}
	}
	return $n;
} );
add_action( 'manage_portfolio_posts_custom_column', function ( $col, $id ) {
	match ( $col ) {
		'sb_jahr'  => print( esc_html( get_post_meta( $id, '_sb_jahr', true ) ) ),
		'sb_kunde' => print( esc_html( get_post_meta( $id, '_sb_kunde', true ) ) ),
		'sb_home'  => print( get_post_meta( $id, '_sb_featured', true ) ? '★' : '' ),
		default    => null,
	};
}, 10, 2 );

/* Mediathek: Feld „Credit“ (erscheint vertikal im Bild) */
add_filter( 'attachment_fields_to_edit', function ( $fields, $post ) {
	$fields['sb_credit'] = [
		'label' => 'Credit',
		'input' => 'text',
		'value' => get_post_meta( $post->ID, '_sb_credit', true ),
		'helps' => 'z. B. „Fotografie: studiobaff“ oder „Hersteller: Hussl“ – erscheint klein und vertikal im Bild. Bildunterschrift = Feld „Beschriftung“.',
	];
	return $fields;
}, 10, 2 );
add_filter( 'attachment_fields_to_save', function ( $post, $att ) {
	if ( isset( $att['sb_credit'] ) ) {
		$v = sanitize_text_field( $att['sb_credit'] );
		$v === '' ? delete_post_meta( $post['ID'], '_sb_credit' ) : update_post_meta( $post['ID'], '_sb_credit', $v );
	}
	return $post;
}, 10, 2 );
