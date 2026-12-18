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
get_header();
?>

<?php

// args
$args = array(
  'posts_per_page'    => -1,
  'post_type'     => 'comite-executif',
);


// query
$the_query = new WP_Query($args);

?>
<main>
  <section class="comite wrapper">
    <?php if ($the_query->have_posts()): ?>
      <section class="comite-postes">
        <button type="button"
          class="comite-fleche comite-fleche--haut"
          aria-label="Poste précédent">‹</button>
        <ul class="comite-liste">
          <?php while ($the_query->have_posts()) : $the_query->the_post(); ?>
            <!-- <div class="carte-carrousel-comite"> -->
              <li >
              <img class="img-liste" src="<?php the_field('image_comite'); ?>" />
              </li>
              <h2><?php the_field('role_comite'); ?></h2>
            <!-- </div> -->
          <?php endwhile; ?>
        </ul>
        <button type="button"
          class="comite-fleche comite-fleche--bas"
          aria-label="Poste suivant"></button>
      </section>
    <?php endif; ?>

    <?php if ($the_query->have_posts()): ?>
      <div class="comite-contenu">
        <?php while ($the_query->have_posts()) : $the_query->the_post(); ?>

          <div class="comite-photo">
            <img src="<?php the_field('image_comite'); ?>" />
          </div>
          <article class="comite-infos">
            <div class="comite-labels">
              <h1><?php the_field('prenom_comite'); ?><?php the_field('nom_comite'); ?></h1>
              <h2 class="comite-role"><?php the_field('role_comite'); ?></h2>
              <h2 class="comite-poste"><?php the_field('poste_comite'); ?></h2>
            </div>
            <div class="comite-texte">
              <p><?php the_field('description_comite'); ?></p>
            </div>
          </article>

        <?php endwhile; ?>
      </div>
  </section>
</main>
<?php endif; ?>

<?php wp_reset_query();   // Restore global post data stomped by the_post(). 
?>

<?php
get_footer();
