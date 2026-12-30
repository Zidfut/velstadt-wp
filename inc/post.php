<?php
/**
 * Single post helpers and SCF block registration.
 *
 * @package Velstadt
 */

/** Return related posts, preferring the current post category. */
function velstadt_post_related_posts( $post_id, $count = 3 ) {
	$category = velstadt_blog_primary_category( $post_id );
	$args     = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => absint( $count ),
		'post__not_in'        => array( absint( $post_id ) ),
		'ignore_sticky_posts' => true,
	);

	if ( $category ) {
		$args['category__in'] = array( (int) $category->term_id );
	}

	$query = new WP_Query( $args );
	if ( $query->post_count < $count && isset( $args['category__in'] ) ) {
		unset( $args['category__in'] );
		$query = new WP_Query( $args );
	}

	return $query;
}

/** Add a dedicated inserter category for editorial blocks. */
function velstadt_post_block_categories( $categories ) {
	array_unshift( $categories, array( 'slug' => 'velstadt-post', 'title' => __( 'Velstadt Post', 'velstadt' ) ) );
	return $categories;
}
add_filter( 'block_categories_all', 'velstadt_post_block_categories' );

/** Let editors mark a paragraph as the eyebrow of the following heading. */
function velstadt_register_heading_eyebrow_style() {
	register_block_style( 'core/paragraph', array( 'name' => 'heading-eyebrow', 'label' => __( 'Heading eyebrow', 'velstadt' ) ) );
}
add_action( 'init', 'velstadt_register_heading_eyebrow_style' );

/** Offer a card made of editable Gutenberg headings and paragraphs. */
function velstadt_heading_card_variation( $variations, $block_type ) {
	if ( 'core/group' !== $block_type->name ) {
		return $variations;
	}

	$variations[] = array(
		'name'        => 'velstadt-heading-card',
		'title'       => __( 'Heading Card', 'velstadt' ),
		'description' => __( 'Group headings and descriptions in a bordered card.', 'velstadt' ),
		'category'    => 'velstadt-post',
		'attributes'  => array( 'className' => 'heading-card' ),
		'scope'       => array( 'inserter' ),
		'isActive'    => array( 'className' ),
		'innerBlocks' => array(
			array( 'core/heading', array( 'level' => 4 ) ),
			array( 'core/paragraph' ),
			array( 'core/heading', array( 'level' => 5 ) ),
			array( 'core/paragraph' ),
		),
	);

	return $variations;
}
add_filter( 'get_block_type_variations', 'velstadt_heading_card_variation', 10, 2 );

/** Register the custom SCF blocks used by posts. */
function velstadt_register_post_blocks() {
	if ( ! function_exists( 'acf_register_block_type' ) ) {
		return;
	}

	$blocks = array(
		'key-takeaways' => array( 'title' => __( 'Key Takeaways', 'velstadt' ), 'icon' => 'lightbulb' ),
		'key-findings'  => array( 'title' => __( 'Key Findings', 'velstadt' ), 'icon' => 'list-view', 'post_types' => array( 'velstadt_report' ) ),
		'details'       => array( 'title' => __( 'Details', 'velstadt' ), 'icon' => 'media-text' ),
		'points'        => array( 'title' => __( 'Points', 'velstadt' ), 'icon' => 'grid-view' ),
		'action-rows'   => array( 'title' => __( 'Action Rows', 'velstadt' ), 'icon' => 'editor-ol' ),
		'quote'         => array( 'title' => __( 'Quote', 'velstadt' ), 'icon' => 'format-quote' ),
		'note'          => array( 'title' => __( 'Note', 'velstadt' ), 'icon' => 'info-outline' ),
		'metrics'       => array( 'title' => __( 'Metrics', 'velstadt' ), 'icon' => 'chart-bar' ),
		'faq'           => array( 'title' => __( 'FAQ', 'velstadt' ), 'icon' => 'editor-help' ),
		'sources'       => array( 'title' => __( 'Sources', 'velstadt' ), 'icon' => 'book-alt' ),
		'related'       => array( 'title' => __( 'Related Reading', 'velstadt' ), 'icon' => 'external' ),
		'download'      => array( 'title' => __( 'Download', 'velstadt' ), 'icon' => 'download' ),
		'share'         => array( 'title' => __( 'Share / CTA', 'velstadt' ), 'icon' => 'share' ),
		'author'        => array( 'title' => __( 'Article Author', 'velstadt' ), 'icon' => 'admin-users' ),
		'table'         => array( 'title' => __( 'Table', 'velstadt' ), 'icon' => 'editor-table' ),
		'media'         => array( 'title' => __( 'Image / Gallery', 'velstadt' ), 'icon' => 'format-gallery' ),
		'code'          => array( 'title' => __( 'Code', 'velstadt' ), 'icon' => 'editor-code' ),
	);

	foreach ( $blocks as $slug => $settings ) {
		$title = $settings['title'];
		$post_types = $settings['post_types'] ?? array( 'post' );
		if ( in_array( $slug, array( 'faq', 'share' ), true ) ) {
			$post_types[] = 'velstadt_ransomware';
		}
		if ( in_array( $slug, array( 'key-takeaways', 'details', 'points', 'quote', 'metrics', 'download', 'share', 'table', 'media' ), true ) ) {
			$post_types[] = 'velstadt_report';
		}
		acf_register_block_type(
			array(
				'name'            => 'velstadt-' . $slug,
				'title'           => $title,
				'description'     => sprintf( __( '%s editorial block.', 'velstadt' ), $title ),
				'category'        => 'velstadt-post',
				'icon'            => $settings['icon'],
				'mode'            => 'preview',
				'post_types'      => $post_types,
				'render_template' => get_theme_file_path( '/template-parts/post/blocks/' . $slug . '.php' ),
				'supports'        => array( 'align' => false, 'anchor' => true, 'jsx' => true ),
			)
		);
	}
}
add_action( 'acf/init', 'velstadt_register_post_blocks' );

/** Return a safe HTML id for an SCF block. */
function velstadt_post_block_id( $block, $prefix ) {
	if ( ! empty( $block['anchor'] ) ) {
		return sanitize_title( $block['anchor'] );
	}

	return sanitize_html_class( $prefix . '-' . ( isset( $block['id'] ) ? $block['id'] : wp_unique_id() ) );
}

/** Display a small editor-only hint when a new block has no content yet. */
function velstadt_post_block_empty( $is_preview, $message ) {
	if ( $is_preview ) {
		printf( '<div class="post__block"><p>%s</p></div>', esc_html( $message ) );
	}
}
