<?php
/**
 * Tag archive — keyword / series archive grid.
 */
get_header();
$as_term = get_queried_object();
?>
<section class="page-head">
    <div class="wrap">
        <div class="eyebrow">Keyword · 关键词</div>
        <h1 class="serif"><?php echo esc_html( single_tag_title( '', false ) ); ?></h1>
        <?php if ( $as_term && ! empty( $as_term->description ) ) : ?>
            <p style="color:var(--muted);margin:0"><?php echo wp_kses_post( $as_term->description ); ?></p>
        <?php endif; ?>
    </div>
</section>

<section class="section" style="padding-top:24px">
    <div class="wrap">
        <?php if ( have_posts() ) : ?>
            <div class="photo-grid"><?php zheyan_render_photo_grid( $GLOBALS['wp_query'] ); ?></div>
            <div class="as-pagination"><?php the_posts_pagination( array( 'mid_size' => 2, 'prev_text' => __( 'Previous', 'zheyan' ), 'next_text' => __( 'Next', 'zheyan' ) ) ); ?></div>
        <?php else : ?>
            <p style="color:var(--muted)"><?php echo esc_html__( 'No works for this keyword.', 'zheyan' ); ?></p>
        <?php endif; ?>
    </div>
</section>
<?php get_footer(); ?>
