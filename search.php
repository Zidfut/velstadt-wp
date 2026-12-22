<?php
/**
 * Search results.
 *
 * @package Velstadt
 */

get_header();
get_template_part( 'template-parts/blog/results', null, array(
	/* translators: %s: search query. */
	'title' => sprintf( __( 'Search results for: %s', 'velstadt' ), esc_html( get_search_query( false ) ) ),
) );
get_footer();
