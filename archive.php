<?php
/**
 * Archive results.
 *
 * @package Velstadt
 */

get_header();
get_template_part( 'template-parts/blog/results', null, array(
	'title'       => get_the_archive_title(),
	'description' => get_the_archive_description(),
) );
get_footer();
