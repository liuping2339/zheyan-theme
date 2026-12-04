<?php
/**
 * Search results — keyword search grid.
 */
get_header();
?>
<section class="page-head">
    <div class="wrap">
        <div class="eyebrow"><?php echo esc_html__( 'Search · Keyword', 'zheyan' ); ?></div>
        <h1 class="serif">“<?php echo esc_html( get_search_query() ); ?>”</h1>
        <?php get_search_form(); ?>
    </div>
</section>

<section class="section" style="padding-top:24px">
    <div class="wrap">
        <?php if ( have_posts() ) : ?>
            <p style="color:var(--muted);margin-top:0"><?php echo esc_html( sprintf( __( '%d results found', 'zheyan' ), $GLOBALS['wp_query']->found_posts ) ); ?></p>
            <div class="photo-grid"><?php zheyan_render_photo_grid( $GLOBALS['wp_query'] ); ?></div>
            <div class="as-pagination"><?php the_posts_pagination( array( 'mid_size' => 2, 'prev_text' => __( 'Previous', 'zheyan' ), 'next_text' => __( 'Next', 'zheyan' ) ) ); ?></div>
        <?php else : ?>
            <p style="color:var(--muted)"><?php echo esc_html__( 'No works found. Try another keyword.', 'zheyan' ); ?></p>
        <?php endif; ?>
    </div>
</section>
<?php get_footer(); ?>
