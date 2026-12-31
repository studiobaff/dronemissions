<?php
/**
 * Projektansicht: Überblick, Bilder randabfallend mit Unterschrift und Credit, Vor/Zurück.
 * Ältere Projekte ohne studiobaff-Felder zeigen weiterhin ihren bisherigen Inhalt.
 */
defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$p   = sb_project( get_the_ID() );
	$ids = sb_project_ids();
	$i   = array_search( $p['id'], $ids, true );
	$n   = count( $ids );
	$prv = $i !== false && $n > 1 ? $ids[ ( $i - 1 + $n ) % $n ] : 0;
	$nxt = $i !== false && $n > 1 ? $ids[ ( $i + 1 ) % $n ] : 0;

	$index = home_url( '/#verzeichnis' );
	$page  = get_page_by_path( 'projekte' );
	if ( $page ) {
		$pid   = function_exists( 'pll_get_post' ) ? ( pll_get_post( $page->ID ) ?: $page->ID ) : $page->ID;
		$index = get_permalink( $pid ) . '#verzeichnis';
	}

	$has_fields = $p['kunde'] !== '' || $p['text'] !== '' || get_post_meta( $p['id'], '_sb_galerie', true ) !== '' || $p['reel'] !== '';
	$stats      = [
		'Jahr'     => $p['jahr'],
		'Kunde'    => $p['kunde'],
		'Leistung' => $p['leistung'],
		'Bereich'  => sb_terms_text( $p['terms'] ),
	];
	$stats = array_filter( $stats, fn( $v ) => $v !== '' );

	// Oben steht sofort das Titelbild: als Startbild des Films bzw. der interaktiven Ansicht, sonst als Bild.
	// In der Galerie darunter kommt es dann nicht noch einmal vor.
	$hero    = $has_fields || $p['video'] || $p['embed'] ? (int) $p['thumb'] : 0;
	$galerie = array_values( array_diff( $p['galerie'], [ $hero ] ) );
	?>
	<main class="sb sb-project">
		<nav class="sb-pbar" aria-label="<?php echo esc_attr( sb_t( 'Projektnavigation' ) ); ?>"><div class="sb-w">
			<a href="<?php echo esc_url( $index ); ?>" data-go="index"><?php echo esc_html( sb_t( '← Verzeichnis' ) ); ?></a>
			<?php if ( $i !== false ) : ?><span class="sb-n"><?php echo (int) $i + 1; ?> / <?php echo (int) $n; ?></span><?php endif; ?>
			<?php if ( $prv ) : ?><a href="<?php echo esc_url( get_permalink( $prv ) ); ?>" data-go="prev" rel="prev" aria-label="<?php echo esc_attr( sb_t( 'Vorheriges Projekt' ) ); ?>">←<span class="sb-t2">&nbsp;<?php echo esc_html( sb_t( 'Vorheriges' ) ); ?></span></a><?php endif; ?>
			<?php if ( $nxt ) : ?><a href="<?php echo esc_url( get_permalink( $nxt ) ); ?>" data-go="next" rel="next" aria-label="<?php echo esc_attr( sb_t( 'Nächstes Projekt' ) ); ?>"><span class="sb-t2"><?php echo esc_html( sb_t( 'Nächstes' ) ); ?>&nbsp;</span>→</a><?php endif; ?>
		</div></nav>

		<?php if ( $p['video'] ) : ?>
			<div class="sb-video sb-phero sb-bleed"><?php echo sb_consent_embed( $p['video'], 'Film: ' . $p['titel'], $hero, sb_reel_video( $p ) ); // Klick lädt den Anbieter ?></div>
		<?php elseif ( $p['embed'] ) : ?>
			<div class="sb-embed sb-phero sb-bleed"><?php echo sb_consent_embed( $p['embed'], sb_t( 'Interaktiv ansehen' ) . ': ' . $p['titel'], $hero ); // Klick lädt den Anbieter ?></div>
		<?php elseif ( $p['reel'] !== '' ) : ?>
			<figure class="sb-fig sb-phero sb-bleed sb-reel"><div class="sb-pi"><?php echo sb_reel_video( $p, $hero ? (string) wp_get_attachment_image_url( $hero, 'sb-wide' ) : '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div></figure>
		<?php elseif ( $hero ) : ?>
			<?php echo sb_figure( $hero, 'sb-fig sb-phero sb-bleed', 'sb-wide', false ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php endif; ?>

		<div class="sb-w sb-ph">
			<h1><?php the_title(); ?></h1>
			<?php if ( $stats ) : ?>
				<dl class="sb-stats" style="--sb-n:<?php echo count( $stats ); ?>">
					<?php foreach ( $stats as $k => $v ) : ?>
						<div><dt><?php echo esc_html( sb_t( $k ) ); ?></dt><dd><?php echo esc_html( $v ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>
			<?php if ( $p['text'] !== '' || $p['link'] !== '' ) : ?>
				<div class="sb-pdesc">
					<p><?php echo esc_html( $p['text'] ); ?></p>
					<?php if ( $p['link'] ) : ?><a class="sb-btn" href="<?php echo esc_url( $p['link'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( sb_t( 'Live ansehen ↗' ) ); ?></a><?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( $p['video'] && $p['embed'] ) : ?>
			<div class="sb-embed sb-bleed"><?php echo sb_consent_embed( $p['embed'], sb_t( 'Interaktiv ansehen' ) . ': ' . $p['titel'], $galerie[0] ?? 0 ); // Klick lädt den Anbieter ?></div>
		<?php endif; ?>

		<?php if ( $has_fields ) : ?>
			<div class="sb-gallery">
				<?php
				if ( $p['reel2'] !== '' ) {
					printf(
						'<figure class="sb-fig sb-bleed sb-reel" data-spaet><div class="sb-pi">%s</div>%s</figure>',
						sb_reel_video( $p, '', 'reel2' ), // phpcs:ignore WordPress.Security.EscapeOutput
						$p['reel2_t'] !== '' ? '<figcaption class="sb-cap">' . esc_html( $p['reel2_t'] ) . '</figcaption>' : ''
					);
				}
				foreach ( $galerie as $att ) {
					echo sb_figure( $att, 'sb-fig sb-bleed', 'sb-wide' ); // phpcs:ignore WordPress.Security.EscapeOutput
				}
				if ( ! $hero && ! $galerie && ! $p['embed'] && ! $p['video'] && $p['reel'] === '' && $p['reel2'] === '' ) {
					echo '<div class="sb-ptype sb-bleed">' . esc_html( $p['claim'] ?: $p['titel'] ) . '</div>';
				}
				?>
			</div>
		<?php else : ?>
			<div class="sb-w sb-content"><?php the_content(); ?></div>
		<?php endif; ?>

		<?php if ( $nxt ) : ?>
			<div class="sb-w"><a class="sb-pnext" href="<?php echo esc_url( get_permalink( $nxt ) ); ?>"><span><?php echo esc_html( sb_t( 'Nächstes Projekt' ) ); ?></span><b><?php echo esc_html( get_the_title( $nxt ) ); ?></b></a></div>
		<?php endif; ?>
	</main>
	<?php
endwhile;

get_footer();
