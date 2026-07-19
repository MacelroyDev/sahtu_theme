<?php

get_header();

get_template_part( 'template-parts/hero' );
?>

<main class="site-main front-page">

	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<section class="content-block">
			<?php the_content(); ?>
		</section>
		<?php
	endwhile;
	?>

</main>

<?php
get_footer();
