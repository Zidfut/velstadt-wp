<?php
/**
 * Template Name: Active Incident
 * Template Post Type: page
 *
 * @package Velstadt
 */

$page_id = get_queried_object_id();
$field   = static function ( $name ) use ( $page_id ) {
	return function_exists( 'get_field' ) ? get_field( $name, $page_id ) : null;
};
$layout_args = array(
	'logo_mark_id'       => (int) $field( 'incident_logo_mark' ),
	'logo_wordmark_id'   => (int) $field( 'incident_logo_wordmark' ),
	'compliance_icon_id' => (int) $field( 'incident_compliance_icon' ),
);
get_header( null, $layout_args );
$form    = $field( 'incident_form_shortcode' );
$email   = sanitize_email( (string) $field( 'incident_email' ) );
$phone   = (string) $field( 'incident_phone' );
$image_styles = array();
foreach ( array( 'star', 'chevron', 'notice' ) as $icon ) {
	$url = wp_get_attachment_image_url( (int) $field( 'incident_' . $icon . '_icon' ), 'full' );
	if ( $url ) {
		$image_styles[] = '--demo-' . $icon . ':url("' . esc_url( $url ) . '")';
	}
}
?>
<main id="primary" class="request-demo active-incident" style="<?php echo esc_attr( implode( ';', $image_styles ) ); ?>">
	<div class="container request-demo__container">
		<div class="request-demo__intro active-incident__intro">
			<div class="active-incident__copy">
			<p class="active-incident__eyebrow"><?php esc_html_e( 'Emergency Incident Response', 'velstadt' ); ?></p>
			<h1><?php esc_html_e( 'Under Attack? Get Incident Response Assistance.', 'velstadt' ); ?></h1>
			<p><?php esc_html_e( 'Experiencing ransomware, a data breach, unauthorized access, or a suspected cyberattack?', 'velstadt' ); ?></p>
			<p><?php esc_html_e( 'Velstadt’s Incident Response specialists can assist with investigating security incidents, containing threats, and supporting business recovery.', 'velstadt' ); ?></p>
			<div class="active-incident__contacts">
				<h2><?php esc_html_e( 'Need Urgent Assistance?', 'velstadt' ); ?></h2>
				<?php if ( $email ) : ?><a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo wp_get_attachment_image( (int) $field( 'incident_email_icon' ), 'full', false, array( 'alt' => '' ) ); ?><?php echo esc_html( $email ); ?></a><?php endif; ?>
				<?php if ( $phone ) : ?><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^+0-9]/', '', $phone ) ); ?>"><?php echo wp_get_attachment_image( (int) $field( 'incident_phone_icon' ), 'full', false, array( 'alt' => '' ) ); ?><?php echo esc_html( $phone ); ?></a><?php endif; ?>
				<p><?php esc_html_e( 'Important: If your corporate email or network may be compromised, contact us using an unaffected device or a trusted alternative communication channel.', 'velstadt' ); ?></p>
			</div>
			</div>
			<?php get_template_part( 'template-parts/demo/proof', null, array(
				'ratings' => array(
					array( 'name' => 'Clutch', 'value' => '5.0/5', 'logo' => $field( 'incident_clutch_logo' ) ),
					array( 'name' => 'G2', 'value' => '5.0/5', 'logo' => $field( 'incident_g2_logo' ) ),
				),
				'badges'  => $field( 'incident_award_badges' ),
			) ); ?>
		</div>
		<div class="request-demo__panel-wrap">
		<section class="request-demo__panel active-incident__panel" aria-labelledby="active-incident-form-title">
			<h2 id="active-incident-form-title"><?php esc_html_e( 'Request Incident Response', 'velstadt' ); ?></h2>
			<p><?php esc_html_e( 'Provide your contact information so our team can assess your request and coordinate the next step.', 'velstadt' ); ?></p>
			<?php
			if ( $form && shortcode_exists( 'contact-form-7' ) ) {
				$form_html = new WP_HTML_Tag_Processor( do_shortcode( $form ) );
				if ( $form_html->next_tag( array( 'tag_name' => 'FORM', 'class_name' => 'wpcf7-form' ) ) ) {
					$form_html->add_class( 'custom__form' );
					$form_html->add_class( 'request-demo__form' );
					$form_html->add_class( 'active-incident__form' );
				}
				echo $form_html->get_updated_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</section>
		</div>
	</div>
</main>
<?php get_footer( null, $layout_args ); ?>
