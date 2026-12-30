<?php
/**
 * Optional audio recording for a blog post.
 *
 * @package Velstadt
 */

$audio_id = function_exists( 'get_field' ) ? (int) get_field( 'post_audio_file', $args['post_id'] ) : 0;
if ( ! $audio_id || ! wp_attachment_is( 'audio', $audio_id ) ) {
	return;
}

$audio_url = wp_get_attachment_url( $audio_id );
if ( ! $audio_url ) {
	return;
}

$metadata = wp_get_attachment_metadata( $audio_id );
$duration = ! empty( $metadata['length_formatted'] ) ? $metadata['length_formatted'] : '';
$audio_label = __( 'Listen to this article', 'velstadt' );
wp_enqueue_script( 'velstadt-article-audio' );
?>
<div class="record article-audio" data-article-audio>
	<div class="container section__header-record section__lines">
		<div class="article-audio__inner">
			<button class="article-audio__button" type="button" aria-pressed="false" data-audio-toggle hidden>
				<span class="article-audio__icon" aria-hidden="true"></span>
				<span class="article-audio__text">
					<span class="article-audio__label"><?php echo esc_html( $audio_label ); ?></span>
					<span class="article-audio__duration" data-audio-duration<?php if ( '' === $duration ) : ?> hidden<?php endif; ?>><?php echo esc_html( $duration ); ?></span>
				</span>
			</button>
			<audio controls preload="<?php echo '' === $duration ? 'metadata' : 'none'; ?>" src="<?php echo esc_url( $audio_url ); ?>" aria-label="<?php echo esc_attr( $audio_label ); ?>">
				<a href="<?php echo esc_url( $audio_url ); ?>"><?php esc_html_e( 'Open the audio version', 'velstadt' ); ?></a>
			</audio>
			<span class="article-audio__error" data-audio-error role="status" hidden><?php esc_html_e( 'The audio could not be played.', 'velstadt' ); ?></span>
		</div>
	</div>
</div>
