<?php
/**
 * Generic archive — author, date and any custom archive.
 */
get_header();
?>
<section class="page-head">
    <div class="wrap">
        <div class="eyebrow">Archive · 归档</div>
        <h1 class="serif"><?php the_archive_title(); ?></h1>
        <?php the_archive_description( '<p style="color:var(--muted);margin:0">', '</p>' ); ?>
    </div>
</section>

<section class="section" style="padding-top:24px">
    <div class="wrap">
        <?php if ( have_posts() ) : ?>
            <div class="photo-grid"><?php zheyan_render_photo_grid( $GLOBALS['wp_query'] ); ?></div>
            <div class="as-pagination"><?php the_posts_pagination( array( 'mid_size' => 2, 'prev_text' => __( 'Previous', 'zheyan' ), 'next_text' => __( 'Next', 'zheyan' ) ) ); ?></div>
        <?php else : ?>
            <p style="color:var(--muted)"><?php echo esc_html__( 'No works found.', 'zheyan' ); ?></p>
        <?php endif; ?>
    </div>
</section>
<?php get_footer(); ?>
