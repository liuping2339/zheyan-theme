<?php
/**
 * Template Name: Works
 * Description: Full portfolio grid with tag filters.
 */
get_header();
$works   = zheyan_works();
$filters = zheyan_filters();
$work_query = zheyan_portfolio_query( array( 'posts_per_page' => 200 ) );
$active  = isset( $_GET['tag'] ) ? sanitize_text_field( wp_unslash( $_GET['tag'] ) ) : '';
if ( empty( $active ) && ! empty( get_query_var( 'tag' ) ) ) {
    $active = get_query_var( 'tag' );
}
?>
<section class="page-head">
    <div class="wrap">
        <div class="eyebrow"><?php echo esc_html( zheyan_opt( 'works_eyebrow' ) ); ?></div>
        <h1 class="serif"><?php echo esc_html( zheyan_opt( 'works_heading' ) ); ?></h1>
        <p style="color:var(--muted);margin:0"><?php echo esc_html( zheyan_opt( 'works_desc' ) ); ?></p>
    </div>
</section>

<section class="section" style="padding-top:40px">
    <div class="wrap">
        <div class="filters" id="work-filters">
            <button type="button" class="filter<?php echo empty( $active ) ? ' active' : ''; ?>" data-filter="all"><?php echo esc_html( zheyan_opt( 'filter_all' ) ); ?></button>
            <?php foreach ( $filters as $filter ) : ?>
                <button type="button" class="filter<?php echo $active === $filter['tag'] ? ' active' : ''; ?>" data-filter="<?php echo esc_attr( $filter['tag'] ); ?>"><?php echo esc_html( $filter['title'] ); ?></button>
            <?php endforeach; ?>
        </div>

        <div class="photo-grid work-photo-grid" id="work-grid">
            <?php zheyan_render_photo_grid( $work_query, true ); ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
