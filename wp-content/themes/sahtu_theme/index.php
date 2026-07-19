<?php


get_header();

get_template_part( 'template-parts/hero' );
?>

<main class="site-main">
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?>>
				<?php if ( ! is_singular() ) : ?>
					<h2><?php the_title(); ?></h2>
				<?php endif; ?>
				<div class="content">
					<?php the_content(); ?>
				</div>
			</article>
			<?php
		endwhile;
	else :
		?>
		<p><?php esc_html_e( 'Nothing found.', 'sahtu-site' ); ?></p>
		<?php
	endif;
	?>
</main>

<?php
get_footer();
