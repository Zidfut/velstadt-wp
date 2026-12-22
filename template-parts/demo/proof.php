<?php
/**
 * Ratings and awards used on the compact contact pages.
 *
 * @package Velstadt
 */

$ratings = (array) ( $args['ratings'] ?? array() );
$badges  = (array) ( $args['badges'] ?? array() );
?>
<div class="request-demo__proof">
	<?php if ( $ratings ) : ?><ul class="request-demo__ratings">
		<?php foreach ( $ratings as $rating ) : ?>
			<li><div class="request-demo__rating-logo"><?php echo wp_get_attachment_image( (int) ( $rating['logo'] ?? 0 ), 'full', false, array( 'alt' => '' ) ); ?></div><div><span><?php echo esc_html( $rating['name'] ?? '' ); ?></span><span class="request-demo__rating-value"><?php echo esc_html( $rating['value'] ?? '' ); ?></span></div></li>
		<?php endforeach; ?>
	</ul><?php endif; ?>
	<?php if ( $badges ) : ?><ul class="request-demo__badges">
		<?php foreach ( $badges as $badge ) : ?><li><?php echo wp_get_attachment_image( (int) ( $badge['image'] ?? 0 ), 'full' ); ?></li><?php endforeach; ?>
	</ul><?php endif; ?>
</div>
