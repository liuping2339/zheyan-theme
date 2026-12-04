<?php
/**
 * 404 — page not found.
 */
get_header();
?>
<section class="page-head as-404">
    <div class="wrap">
        <div class="eyebrow">404 · Page not found</div>
        <h1 class="serif">这张照片<br>不在这里。</h1>
        <p style="color:var(--muted);margin:0 0 28px">页面可能已被移动或删除，去别处看看吧。</p>
        <div class="hero-actions">
            <a class="btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Back to home', 'zheyan' ); ?></a>
            <a class="btn-ghost" href="<?php echo esc_url( home_url( '/works/' ) ); ?>"><?php echo esc_html__( 'All works', 'zheyan' ); ?></a>
        </div>
        <?php get_search_form(); ?>
    </div>
</section>
<?php get_footer(); ?>
