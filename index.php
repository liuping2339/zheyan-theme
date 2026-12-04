<?php
/**
 * Fallback template.
 */
get_header();
?>
<section class="page-head">
    <div class="wrap">
        <div class="eyebrow">Realistic Portraits</div>
        <h1 class="serif">Light, feeling,<br>unfinished dreams.</h1>
    </div>
</section>
<section class="section" style="padding-top:20px">
    <div class="wrap page-content">
        <?php if ( have_posts() ) : ?>
            <?php while ( have_posts() ) : the_post(); ?>
                <article>
                    <h2 class="section-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <div class="entry-content"><?php the_excerpt(); ?></div>
                </article>
            <?php endwhile; ?>
        <?php else : ?>
            <p><?php echo esc_html__( 'Nothing here yet.', 'zheyan' ); ?></p>
        <?php endif; ?>
    </div>
</section>
<?php get_footer(); ?>
