<?php
get_header();

$the_query = new WP_Query([
  'posts_per_page' => -1,
  'post_type'      => 'comite-executif',
]);
?>
<!-- généré avec claude -->
<main>
  <section class="comite">
    <?php if ($the_query->have_posts()) :
      $first = $the_query->posts[0]->ID;
      $first_name = trim(get_field('prenom_comite', $first) . ' ' . get_field('nom_comite', $first));
    ?>
      <h1>Comité exécutif</h1>

      <div class="comite-contenu">

        <!-- Liste des postes avec flèches -->
        <nav class="comite-postes" aria-label="Postes du comité exécutif" data-vcarousel>
          <button type="button" class="comite-fleche comite-fleche--haut" aria-label="Poste précédent"></button>

          <ul class="comite-liste">
            <?php $i = 0; while ($the_query->have_posts()) : $the_query->the_post(); ?>
              <?php
              $image  = get_field('image_comite');
              $prenom = get_field('prenom_comite');
              $nom    = get_field('nom_comite');
              ?>
              <li class="img-liste" <?php echo $i === 0 ? ' class="actif"' : ''; ?>
                  data-image="<?php echo esc_url($image); ?>"
                  data-prenom="<?php echo esc_attr($prenom); ?>"
                  data-nom="<?php echo esc_attr($nom); ?>"
                  data-role="<?php echo esc_attr(get_field('role_comite')); ?>"
                  data-poste="<?php echo esc_attr(get_field('poste_comite')); ?>"
                  data-description="<?php echo esc_attr(get_field('description_comite')); ?>">
                <a href="#"<?php echo $i === 0 ? ' aria-current="true"' : ''; ?>>
                  <img class="img-liste" src="<?php echo esc_url($image); ?>"
                       alt="Photo de <?php echo esc_attr(trim($prenom . ' ' . $nom)); ?>">
                  <p class="comite-role"><?php echo esc_html(get_field('role_comite')); ?></p>
                </a>
              </li>
              <?php $i++; ?>
            <?php endwhile; ?>
          </ul>

          <button type="button" class="comite-fleche comite-fleche--bas" aria-label="Poste suivant"></button>
        </nav>

        <!-- Photo (first person, then filled by the script) -->
        <div class="comite-photo">
          <img src="<?php echo esc_url(get_field('image_comite', $first)); ?>"
               alt="Photo de <?php echo esc_attr($first_name); ?>">
        </div>

        <!-- Informations -->
        <article class="comite-infos">
          <div class="comite-labels">
            <h2 class="comite-nom"><?php echo esc_html($first_name); ?></h2>
            <p class="comite-role"><?php echo esc_html(get_field('role_comite', $first)); ?></p>
            <p class="comite-poste"><?php echo esc_html(get_field('poste_comite', $first)); ?></p>
          </div>

          <div class="comite-texte">
            <?php echo wpautop(esc_html(get_field('description_comite', $first))); ?>
          </div>
        </article>

      </div>
    <?php endif; ?>
    <?php wp_reset_postdata(); ?>
  </section>
</main>

<?php get_footer(); ?>