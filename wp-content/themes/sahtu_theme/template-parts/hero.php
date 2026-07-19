<?php
/**
 * Sitewide hero banner: background image + heading + primary nav.
 * Usage: get_template_part( 'template-parts/hero', null, array( 'show_cta' => false ) );
 */

$show_cta = isset( $show_cta ) ? (bool) $show_cta : true;
$is_front = is_front_page();

$hero_bg = get_the_post_thumbnail_url( get_queried_object_id(), 'full' );
$hero_style = $hero_bg
	? sprintf(
		' style="background-image: linear-gradient(rgba(31, 63, 39, 0.82), rgba(31, 63, 39, 0.82)), url(%s);"',
		esc_url( $hero_bg )
	)
	: '';

if ( $is_front ) {
	$hero_heading = get_bloginfo( 'name' );
} elseif ( is_search() ) {
	$hero_heading = sprintf( __( 'Search results for: %s', 'sahtu-site' ), get_search_query() );
} elseif ( is_404() ) {
	$hero_heading = __( 'Page Not Found', 'sahtu-site' );
} elseif ( is_singular() ) {
	$hero_heading = get_the_title();
} else {
	$hero_heading = get_the_archive_title();
}

$hero_class = $is_front ? 'hero' : 'hero hero--interior';
?>

<section class="<?php echo esc_attr( $hero_class ); ?>"<?php echo $hero_style; ?>>
	<div class="hero__inner">
		<h1 class="hero__brand"><?php echo esc_html( $hero_heading ); ?></h1>

		<?php if ( $is_front ) : ?>
			<div class="hero__message">
				<p class="hero__tagline"><?php bloginfo( 'description' ); ?></p>
				<p class="hero__subtext">
					<?php esc_html_e( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Placeholder copy until real hero messaging is ready.', 'sahtu-site' ); ?>
				</p>
			</div>
		<?php endif; ?>

		<?php if ( $show_cta ) : ?>
			<a class="hero__cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
				<?php esc_html_e( 'Contact Us', 'sahtu-site' ); ?>
			</a>
		<?php endif; ?>

		<div class="hero__nav-row">
			<button class="menu-toggle" aria-expanded="false" aria-controls="primary-menu">
				<span class="sr-only"><?php esc_html_e( 'Menu', 'sahtu-site' ); ?></span>
				<span class="menu-toggle__bar"></span>
				<span class="menu-toggle__bar"></span>
				<span class="menu-toggle__bar"></span>
			</button>

			<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'sahtu-site' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_id'        => 'primary-menu',
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
		</div>

		<?php if ( $is_front ) : ?>
			<!--
				TODO: Subheading, CTA label/link, and background image are all
				placeholders. Replace with real hero copy once the client signs
				off, set a Featured Image on the homepage Page for a real photo
				background, and swap colours once the logo is finalized.
			-->
		<?php endif; ?>
	</div>
</section>
