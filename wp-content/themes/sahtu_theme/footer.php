<?php
/**
 * Site-wide footer.
 */
?>
	<footer class="site-footer">
		<div class="site-footer__inner">
			<div class="footer-nav">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'fallback_cb'    => false,
					)
				);
				?>
			</div>

			<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
				<div class="footer-widgets">
					<?php dynamic_sidebar( 'footer-1' ); ?>
				</div>
			<?php endif; ?>

			<p class="footer-copy">
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.
			</p>
		</div>
	</footer>

	<?php wp_footer(); // Required. Plugins/WP core hook into this for scripts, cart popups, analytics, etc. ?>
</body>
</html>
