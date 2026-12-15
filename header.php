<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Underscores
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link
		rel="stylesheet"
		href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=search" />

	<?php wp_head(); ?>
	
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
	<div id="page" class="site">
		<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'underscores'); ?></a>

	<?php
/* Code PHP de dynamisation */

// Prendre une infolettre (-1 = toutes)
$args = array(
    'posts_per_page' => 1,
    'post_type'      => 'element_accueil',
);

// Faire une demande backend
$the_query = new WP_Query($args);

//var_dump($the_query);

/* Un loop */
if ($the_query->have_posts()) :
    while ($the_query->have_posts()) : $the_query->the_post();

        /* Obtenir les champs ACF de la base de données */
        $data = get_fields();

        /* Champs de l'infolettre  */
        // Le titre est la date
        $image_header  = $data['image_header'];

    endwhile;
    wp_reset_postdata();
endif;
?>
		<header id="masthead" class="site-header" data-header style="--bg-image: url('<?php echo esc_url($image_header) ?>')">
			<div class="site-branding">
				<?php
				the_custom_logo();
				?>
			</div><!-- .site-branding -->

			<div class="header-droite">
				<label for="search" class="search-bar">
					<span class="material-symbols-outlined" id="search-mobile">search</span>
				</label>
				<label for="burger" class="bouton">
					<div class="ligne ligne1"></div>
					<div class="ligne ligne2"></div>
					<div class="ligne ligne3"></div>
				</label>
			</div>
			<input type="checkbox" id="burger" class="cc-burger" />
			<input type="checkbox" id="search" class="cc-search" />
			<?php get_search_form(); ?>

			<nav id="site-navigation" class="navigation">
				
				<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false"><?php esc_html_e('Primary Menu', 'underscores'); ?></button>
				<?php
				wp_nav_menu(
					array(

						'theme_location' => 'menu-1',
						'menu_id'        => 'primary-menu',
					)
				);
				?>
			</nav><!-- #site-navigation -->
		</header><!-- #masthead -->