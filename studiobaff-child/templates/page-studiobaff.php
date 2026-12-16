<?php
/**
 * Template Name: studiobaff – volle Breite
 * Template Post Type: page
 *
 * Gibt den Seiteninhalt ohne Salient-Container aus. Bausteine: [sb_hero], [sb_index] … (siehe inc/shortcodes.php)
 */
defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	echo '<main class="sb sb-pagewrap">';
	the_content();
	echo '</main>';
endwhile;
get_footer();
