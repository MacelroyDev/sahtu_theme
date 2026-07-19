<?php
/**
 * The header markup shared by every page. WordPress stitches header.php +
 * (page.php / front-page.php / etc.) + footer.php together into one HTML
 * document -- there's no "layout wrapper" concept like a React _app, this
 * is it.
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); // Required. Plugins/WP core hook into this to inject <meta>, CSS, tracking scripts, etc. Never remove. ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); // Required companion to wp_head() for things that must go right after <body>. ?>

