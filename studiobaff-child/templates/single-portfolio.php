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

	$has_fields = $p['kunde'] !== '' || $p['text'] !== '' || get_post_meta( $p['id'], '_sb_galerie', true ) !== '';
	$stats      = [
		'Jahr'     => $p['jahr'],
		'Kunde'    => $p['kunde'],
		'Leistung' => $p['leistung'],
		'Bereich'  => sb_terms_text( $p['terms'] ),
		'Bilder'   => $p['galerie'] ? (string) count( $p['galerie'] ) : '',
	];
	$stats = array_filter( $stats, fn( $v ) => $v !== '' );
	?>
	<main class="sb sb-project">
		<nav class="sb-pbar" aria-label="Projektnavigation"><div class="sb-w">
			<a href="<?php echo esc_url( $index ); ?>" data-go="index"><?php echo esc_html( sb_t( '← Verzeichnis' ) ); ?></a>
			<?php if ( $i !== false ) : ?><span class="sb-n"><?php echo (int) $i + 1; ?> / <?php echo (int) $n; ?></span><?php endif; ?>
			<?php if ( $prv ) : ?><a href="<?php echo esc_url( get_permalink( $prv ) ); ?>" data-go="prev" rel="prev" aria-label="<?php echo esc_attr( sb_t( 'Vorheriges Projekt' ) ); ?>">←<span class="sb-t2">&nbsp;<?php echo esc_html( sb_t( 'Vorheriges' ) ); ?></span></a><?php endif; ?>
			<?php if ( $nxt ) : ?><a href="<?php echo esc_url( get_permalink( $nxt ) ); ?>" data-go="next" rel="next" aria-label="<?php echo esc_attr( sb_t( 'Nächstes Projekt' ) ); ?>"><span class="sb-t2"><?php echo esc_html( sb_t( 'Nächstes' ) ); ?>&nbsp;</span>→</a><?php endif; ?>
		</div></nav>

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

		<?php if ( $p['video'] ) : ?>
			<div class="sb-video sb-bleed"><iframe src="<?php echo esc_url( $p['video'] ); ?>" title="<?php echo esc_attr( 'Film: ' . $p['titel'] ); ?>" loading="lazy" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe></div>
		<?php endif; ?>

		<?php if ( $p['embed'] ) : ?>
			<div class="sb-embed sb-bleed"><iframe src="<?php echo esc_url( $p['embed'] ); ?>" title="<?php echo esc_attr( sb_t( 'Interaktiv ansehen' ) . ': ' . $p['titel'] ); ?>" loading="lazy" allow="fullscreen; xr-spatial-tracking" allowfullscreen></iframe></div>
		<?php endif; ?>

		<?php if ( $has_fields ) : ?>
			<div class="sb-gallery">
				<?php
				foreach ( $p['galerie'] as $k => $att ) {
					echo sb_figure( $att, 'sb-fig sb-bleed', 'sb-wide', $k > 0 ); // phpcs:ignore WordPress.Security.EscapeOutput
				}
				if ( ! $p['galerie'] && ! $p['embed'] && ! $p['video'] ) {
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
