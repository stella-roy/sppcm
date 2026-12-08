<!-- QUERIES -->
<!-- LIENS EXTERNES -->


<?php
$query_externes = new WP_Query([
  'posts_per_page' => -1,
  'post_type'      => 'lien-externe',
]);

$query_reseaux = new WP_Query([
  'posts_per_page' => -1,
  'post_type'      => 'lien-reseau',
]);
?>

<footer>
  <div class="section-haut">
    <div class="footer-images">
  <?php if ($query_externes->have_posts()) : ?>
    <div class="carousel-wrapper" data-carousel>
      <button type="button" class="carousel-btn carousel-btn--prev" aria-label="Précédent">‹</button>

      <div class="carousel" tabindex="0">
        <div class="group">
          <?php while ($query_externes->have_posts()) : $query_externes->the_post(); ?>
            <?php
            $data  = get_fields();
            $titre = get_the_title();
            $image = $data['lien_externe_image'] ?? '';
            $lien  = $data['lien_externe_lien'] ?? '';
            ?>
            <a href="<?php echo esc_url($lien); ?>" target="_blank" rel="noopener noreferrer">
              <img class="card" src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($titre); ?>" />
              <p><?php echo esc_html($titre); ?></p>
            </a>
          <?php endwhile; ?>
        </div>
      </div>

      <button type="button" class="carousel-btn carousel-btn--next" aria-label="Suivant">›</button>
    </div>
    <?php wp_reset_postdata(); ?>
  <?php endif; ?>
</div>

    <div class="logo">
      <?php the_custom_logo(); ?>
    </div>

    <div class="reseauSociaux">
      <?php if ($query_reseaux->have_posts()) : ?>
        <?php while ($query_reseaux->have_posts()) : $query_reseaux->the_post(); ?>
          <?php
          $data  = get_fields();
          $image = $data['lien_reseau_image'] ?? '';
          $lien  = $data['lien_reseau_lien'] ?? '';
          ?>
          <a href="<?php echo esc_url($lien); ?>" target="_blank" rel="noopener noreferrer">
            <img src="<?php echo esc_url($image); ?>" alt="" />
          </a>
        <?php endwhile; ?>
        <?php wp_reset_postdata(); ?>
      <?php endif; ?>
    </div>
  </div>

  <div class="copyright">
    <div>
      <?php echo nl2br(esc_html(get_theme_mod('sppcm_presentation_syndicat_footer'))); ?>
    </div>

    <ul class="portfolio">
      <li><a href="https://www.behance.net/stellaroy2" target="_blank" rel="noopener noreferrer">Stella Roy</a></li>
      <li><a href="https://linktr.ee/thomasguenette" target="_blank" rel="noopener noreferrer">Thomas Guenette</a></li>
      <li><a href="https://www.behance.net/wichardjean-ba2" target="_blank" rel="noopener noreferrer">Wichardson Jean-Baptiste</a></li>
      <li><a href="https://www.artstation.com/tilidia" target="_blank" rel="noopener noreferrer">Yasmine Guezi</a></li>
      <li><a href="https://www.behance.net/xavierrmy1" target="_blank" rel="noopener noreferrer">Xavier Rémy</a></li>
    </ul>
  </div>
</footer>