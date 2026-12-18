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
// Requête pour récupérer les articles importés par Feedzy
$args_feedzy = array(
    'post_type'      => 'post',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'meta_query'     => array(
        array(
            'key'     => 'feedzy',
            'value'   => '1',
            'compare' => '=',
        ),
    ),
);

$feedzy_query = new WP_Query($args_feedzy);
?>

<h1 id="titre">Actualités</h1>
<div class = "archives-actualites">
<div class="articles">
                <!-- Articles -->
                <?php if ($feedzy_query->have_posts()) : ?>
                    <?php while ($feedzy_query->have_posts()) : $feedzy_query->the_post(); ?>
                        <?php
                        // Récupérer le lien d'origine Feedzy (avec le permalien en secours)
                        $feedzy_url = get_post_meta(get_the_ID(), 'feedzy_item_url', true);
                        $lien_article = !empty($feedzy_url) ? $feedzy_url : get_permalink();
                        ?>
                        <div class="article">
                            <h2><?php the_title(); ?></h2>
                            <div class="date">
                                <?php echo get_the_date('d F Y'); ?>
                            </div>
                            <div class="container">
                                <button onclick="window.open('<?php echo esc_url($lien_article); ?>', '_blank', 'noopener,noreferrer')">
                                    Lire plus...
                                </button>
                            </div>
                        </div>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                <?php endif; ?>
</div>
</div>


<?php
get_footer();
