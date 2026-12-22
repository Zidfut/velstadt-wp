<?php
/**
 * Shared layout for archive and search results.
 *
 * @package Velstadt
 */

$has_results = have_posts();
$blog_page   = (int) get_option( 'page_for_posts' );
?>
<main id="primary" class="site-main">
	<section class="section blog__page">
		<header class="section__header">
			<div class="container section__header-container section__lines">
				<div class="section__header-left">
					<h1 class="h2 section__title"><?php echo wp_kses_post( $args['title'] ); ?></h1>
					<?php if ( ! empty( $args['description'] ) ) : ?>
						<div class="archive-description"><?php echo wp_kses_post( $args['description'] ); ?></div>
					<?php endif; ?>
				</div>
			</div>
		</header>

		<div class="blog__grid">
			<div class="blog__grid-container container section__lines<?php echo $has_results ? '' : ' blog__grid-container--empty'; ?>">
				<?php if ( $has_results ) : ?>
					<?php while ( have_posts() ) : ?>
						<?php the_post(); ?>
						<?php get_template_part( 'template-parts/blog/card' ); ?>
					<?php endwhile; ?>
				<?php else : ?>
					<?php get_template_part( 'template-parts/blog/empty', null, array(
						'search'    => is_search() ? get_search_query( false ) : '',
						'reset_url' => $blog_page ? get_permalink( $blog_page ) : home_url( '/blog/' ),
					) ); ?>
				<?php endif; ?>
			</div>
			<div class="container section__lines">
				<?php the_posts_pagination(); ?>
			</div>
		</div>
	</section>
</main>
