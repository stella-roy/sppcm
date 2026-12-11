<?php get_header(); ?>

<h1>Résultats pour : <?php echo esc_html( get_search_query() ); ?></h1>

<?php if ( have_posts() ) : ?>
    <?php while ( have_posts() ) : the_post(); ?>
        <article>
            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <?php the_excerpt(); ?>
        </article>
    <?php endwhile; ?>
    <?php the_posts_pagination(); ?>
<?php else : ?>
    <p>Aucun résultat trouvé.</p>
<?php endif; ?>

<?php get_footer(); ?>