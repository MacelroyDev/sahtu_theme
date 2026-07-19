<?php


get_header();

get_template_part( 'template-parts/hero', null, array( 'show_cta' => false ) );

$contact_status = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : '';
$repop          = array();
$field_errors   = array();

if ( $contact_status && ! empty( $_GET['ref'] ) ) {
	$ref  = sanitize_key( wp_unslash( $_GET['ref'] ) );
	$data = get_transient( 'sahtu_contact_' . $ref );
	if ( $data ) {
		$repop        = isset( $data['values'] ) ? $data['values'] : array();
		$field_errors = isset( $data['errors'] ) ? $data['errors'] : array();
		delete_transient( 'sahtu_contact_' . $ref );
	}
}
?>

<main class="site-main">
	<article class="page-content contact-page">
		<div class="content">
			<?php the_content(); ?>
		</div>

		<?php if ( 'success' === $contact_status ) : ?>
			<p class="form-message form-message--success" role="status">
				<?php esc_html_e( 'Thanks for reaching out — we\'ll get back to you soon.', 'sahtu-site' ); ?>
			</p>
		<?php elseif ( 'error' === $contact_status ) : ?>
			<p class="form-message form-message--error" role="alert">
				<?php esc_html_e( 'Something went wrong. Please check the highlighted fields and try again.', 'sahtu-site' ); ?>
			</p>
		<?php endif; ?>

		<div class="contact-details">
			<h2><?php esc_html_e( 'Get in Touch', 'sahtu-site' ); ?></h2>
			<ul>
				<li>
					<strong><?php esc_html_e( 'Email:', 'sahtu-site' ); ?></strong>
					<a href="mailto:info@example.com">info@example.com</a>
					<!-- TODO: replace with the real client email once confirmed -->
				</li>
				<li>
					<strong><?php esc_html_e( 'Phone:', 'sahtu-site' ); ?></strong>
					<a href="tel:+18675551234">(867) 555-1234</a>
				</li>
				<li>
					<strong><?php esc_html_e( 'Address:', 'sahtu-site' ); ?></strong>
					Norman Wells, NT
				</li>
			</ul>
		</div>

		<form class="contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="sahtu_contact">
			<?php wp_nonce_field( 'sahtu_contact_submit', 'sahtu_contact_nonce' ); ?>

			<p class="sahtu-hp-field" aria-hidden="true">
				<label for="sahtu_website"><?php esc_html_e( 'Website', 'sahtu-site' ); ?></label>
				<input type="text" id="sahtu_website" name="sahtu_website" tabindex="-1" autocomplete="off">
			</p>

			<div class="form-field">
				<label for="sahtu_name"><?php esc_html_e( 'Name', 'sahtu-site' ); ?> <span class="required">*</span></label>
				<input type="text" id="sahtu_name" name="sahtu_name" required value="<?php echo esc_attr( isset( $repop['name'] ) ? $repop['name'] : '' ); ?>">
				<?php if ( in_array( 'name', $field_errors, true ) ) : ?>
					<span class="field-error"><?php esc_html_e( 'Please enter your name.', 'sahtu-site' ); ?></span>
				<?php endif; ?>
			</div>

			<div class="form-field">
				<label for="sahtu_email"><?php esc_html_e( 'Email', 'sahtu-site' ); ?> <span class="required">*</span></label>
				<input type="email" id="sahtu_email" name="sahtu_email" required value="<?php echo esc_attr( isset( $repop['email'] ) ? $repop['email'] : '' ); ?>">
				<?php if ( in_array( 'email', $field_errors, true ) ) : ?>
					<span class="field-error"><?php esc_html_e( 'Please enter a valid email address.', 'sahtu-site' ); ?></span>
				<?php endif; ?>
			</div>

			<div class="form-field">
				<label for="sahtu_phone"><?php esc_html_e( 'Phone (optional)', 'sahtu-site' ); ?></label>
				<input type="tel" id="sahtu_phone" name="sahtu_phone" value="<?php echo esc_attr( isset( $repop['phone'] ) ? $repop['phone'] : '' ); ?>">
			</div>

			<div class="form-field">
				<label for="sahtu_message"><?php esc_html_e( 'Message', 'sahtu-site' ); ?> <span class="required">*</span></label>
				<textarea id="sahtu_message" name="sahtu_message" rows="6" required><?php echo esc_textarea( isset( $repop['message'] ) ? $repop['message'] : '' ); ?></textarea>
				<?php if ( in_array( 'message', $field_errors, true ) ) : ?>
					<span class="field-error"><?php esc_html_e( 'Please enter a message.', 'sahtu-site' ); ?></span>
				<?php endif; ?>
			</div>

			<button type="submit" class="btn-submit"><?php esc_html_e( 'Send Message', 'sahtu-site' ); ?></button>
		</form>
	</article>
</main>

<?php
get_footer();
