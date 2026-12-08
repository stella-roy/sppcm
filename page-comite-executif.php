<?php

/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Underscores
 */
?>

<?php
$query_externes = new WP_Query([
  'posts_per_page' => -1,
  'post_type'      => 'element_contact',
]);

?>
<?php
get_header();
?>

<div class="contact-titre"><?php the_title(); ?></div>
<div class="contact"><?php the_content(); ?></div>

<?php
get_footer();