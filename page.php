<?php
/**
 * Generic page template.
 */
get_header();
?>
<section class="page-head">
    <div class="wrap">
        <div class="eyebrow">Page</div>
        <h1 class="serif"><?php the_title(); ?></h1>
    </div>
</section>
<section class="section" style="padding-top:20px">
    <?php while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class( 'wrap page-content entry-content' ); ?>>
            <?php
            the_content();
            wp_link_pages( array(
                'before'      => '<nav class="as-page-links" aria-label="' . esc_attr__( 'Pages', 'zheyan' ) . '">',
                'after'       => '</nav>',
                'link_before' => '<span>',
                'link_after'  => '</span>',
            ) );
            ?>
        </article>
    <?php endwhile; ?>
</section>
<?php get_footer(); ?>
