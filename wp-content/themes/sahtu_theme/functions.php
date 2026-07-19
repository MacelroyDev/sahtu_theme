<?php
/**
 * Theme setup, asset loading, nav menus.
 *
 * This is the WordPress equivalent of an app's entry point / config file.
 * Everything here runs on every page load, so keep it lean.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Don't allow this file to be loaded directly.
}

/**
 * Basic theme support + nav menu registration.
 * Runs on the `after_setup_theme` hook, which is WordPress's "app is booting" event.
 */
function sahtu_theme_setup() {
	// Lets WP manage the <title> tag for us instead of hardcoding it in header.php.
	add_theme_support( 'title-tag' );

	// Lets the client set a logo via Appearance > Customize > Site Identity.
	add_theme_support( 'custom-logo' );

	// Adds <img> srcset/sizes support and default WP image markup in post content.
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	// Lets the standard block editor (Gutenberg) load its own base styles so
	// content typed into pages doesn't look broken in the editor preview.
	add_theme_support( 'wp-block-styles' );

	// Registers a menu location. "primary" is just a slug we choose --
	// it's referenced again in header.php and when you set the menu in wp-admin
	// under Appearance > Menus > Manage Locations.
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'sahtu-site' ),
			'footer'  => __( 'Footer Menu', 'sahtu-site' ),
		)
	);
}
add_action( 'after_setup_theme', 'sahtu_theme_setup' );

/**
 * Enqueue CSS/JS. This is the WP-correct way to load assets -- never hardcode
 * <link>/<script> tags directly in header.php, since that bypasses cache-busting,
 * dependency ordering, and lets plugins filter/dequeue things cleanly.
 */
function sahtu_theme_assets() {
	$theme_version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'sahtu-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array(),
		$theme_version
	);

	wp_enqueue_script(
		'sahtu-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		$theme_version,
		true // Load in the footer, not head.
	);
}
add_action( 'wp_enqueue_scripts', 'sahtu_theme_assets' );

/**
 * Register a simple widget area for the footer (e.g. contact info block).
 * Optional -- delete this if you end up hardcoding the footer instead.
 */
function sahtu_theme_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'Footer', 'sahtu-site' ),
			'id'            => 'footer-1',
			'before_widget' => '<div class="footer-widget">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="footer-widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'sahtu_theme_widgets' );

/**
 * Contact form handling.
 *
 * The recipient defaults to the site's admin email so a real client address
 * can be wired in later with a one-line filter, without touching this file:
 *   add_filter( 'sahtu_contact_recipient_email', fn() => 'client@example.com' );
 */
function sahtu_contact_recipient_email() {
	return apply_filters( 'sahtu_contact_recipient_email', get_option( 'admin_email' ) );
}

/**
 * Handles the POST from the contact form on page-contact.php.
 * Registered for both logged-in and public (nopriv) visitors since this is
 * a public marketing site with no accounts.
 */
function sahtu_handle_contact_form() {
	$redirect_base = home_url( '/contact/' );

	if ( ! isset( $_POST['sahtu_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sahtu_contact_nonce'] ) ), 'sahtu_contact_submit' ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'error', $redirect_base ) );
		exit;
	}

	// Honeypot: real visitors never fill this hidden field in. Pretend success so bots don't learn it was rejected.
	if ( ! empty( $_POST['sahtu_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'success', $redirect_base ) );
		exit;
	}

	$name    = isset( $_POST['sahtu_name'] ) ? sanitize_text_field( wp_unslash( $_POST['sahtu_name'] ) ) : '';
	$email   = isset( $_POST['sahtu_email'] ) ? sanitize_email( wp_unslash( $_POST['sahtu_email'] ) ) : '';
	$phone   = isset( $_POST['sahtu_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['sahtu_phone'] ) ) : '';
	$message = isset( $_POST['sahtu_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['sahtu_message'] ) ) : '';

	$errors = array();
	if ( '' === $name ) {
		$errors[] = 'name';
	}
	if ( '' === $email || ! is_email( $email ) ) {
		$errors[] = 'email';
	}
	if ( '' === $message ) {
		$errors[] = 'message';
	}

	if ( ! empty( $errors ) ) {
		sahtu_contact_store_transient_and_redirect( $redirect_base, compact( 'name', 'email', 'phone', 'message' ), $errors );
	}

	$subject = sprintf( '[%s] New contact form submission', get_bloginfo( 'name' ) );
	$body    = "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\n\nMessage:\n{$message}";
	$headers = array( "Reply-To: {$name} <{$email}>" );

	$sent = wp_mail( sahtu_contact_recipient_email(), $subject, $body, $headers );

	if ( ! $sent ) {
		sahtu_contact_store_transient_and_redirect( $redirect_base, compact( 'name', 'email', 'phone', 'message' ), array( 'mail' ) );
	}

	wp_safe_redirect( add_query_arg( 'contact', 'success', $redirect_base ) );
	exit;
}
add_action( 'admin_post_sahtu_contact', 'sahtu_handle_contact_form' );
add_action( 'admin_post_nopriv_sahtu_contact', 'sahtu_handle_contact_form' );

/**
 * Stashes submitted values + failed fields behind a one-time token so the
 * form can redisplay them after a redirect, without a raw POST resubmit.
 */
function sahtu_contact_store_transient_and_redirect( $redirect_base, $values, $errors ) {
	$ref = wp_generate_password( 12, false );
	set_transient(
		'sahtu_contact_' . $ref,
		array(
			'values' => $values,
			'errors' => $errors,
		),
		60
	);
	wp_safe_redirect(
		add_query_arg(
			array(
				'contact' => 'error',
				'ref'     => $ref,
			),
			$redirect_base
		)
	);
	exit;
}
