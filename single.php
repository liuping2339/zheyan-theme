<?php
/**
 * Single post / work template.
 */
get_header();
while ( have_posts() ) : the_post();
    $as_post    = get_post();
    $as_images  = zheyan_post_images( $as_post->ID );
    $as_prompt  = zheyan_post_prompt( $as_post->ID );
    $as_x       = (string) zheyan_get_meta( $as_post->ID, 'zheyan_x_url' );
    $as_series  = zheyan_post_series( $as_post );
    $as_cover   = zheyan_post_photo_url( $as_post );
?>
<section class="page-head">
    <div class="wrap">
        <div class="eyebrow"><?php echo esc_html( $as_series ? $as_series : 'Work' ); ?></div>
        <h1 class="serif"><?php the_title(); ?></h1>
        <p style="color:var(--muted);margin:0"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></p>
    </div>
</section>

<section class="section" style="padding-top:20px">
    <article id="post-<?php the_ID(); ?>" <?php post_class( 'wrap as-single' ); ?>>
        <?php if ( $as_cover ) : ?>
            <figure class="as-single-cover">
                <a href="<?php echo esc_url( $as_cover ); ?>" data-modal-id="<?php echo esc_attr( $as_post->ID ); ?>" data-modal-index="0">
                    <img src="<?php echo esc_url( $as_cover ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
                </a>
            </figure>
        <?php endif; ?>

        <?php if ( count( $as_images ) > 1 ) : ?>
            <div class="as-single-thumbs" aria-label="<?php echo esc_attr__( 'Gallery', 'zheyan' ); ?>">
                <?php foreach ( $as_images as $as_i => $as_img ) : ?>
                    <button type="button" data-modal-id="<?php echo esc_attr( $as_post->ID ); ?>" data-modal-index="<?php echo esc_attr( $as_i ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'View image %d', 'zheyan' ), $as_i + 1 ) ); ?>">
                        <img src="<?php echo esc_url( $as_img['thumb'] ); ?>" alt="">
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="entry-content">
            <?php
            the_content();
            wp_link_pages( array(
                'before'      => '<nav class="as-page-links" aria-label="' . esc_attr__( 'Pages', 'zheyan' ) . '">',
                'after'       => '</nav>',
                'link_before' => '<span>',
                'link_after'  => '</span>',
            ) );
            ?>
        </div>

        <?php if ( '' !== $as_prompt ) : ?>
            <div class="as-single-prompt">
                <div class="as-prompt-head">
                    <span class="as-prompt-label"><?php echo esc_html__( 'PROMPT', 'zheyan' ); ?></span>
                    <button type="button" class="as-copy-inline" data-copy-prompt><?php echo esc_html__( 'Copy prompt', 'zheyan' ); ?> <span aria-hidden="true">⧉</span></button>
                </div>
                <textarea readonly aria-label="<?php echo esc_attr__( 'Generated prompt', 'zheyan' ); ?>"><?php echo esc_textarea( $as_prompt ); ?></textarea>
            </div>
        <?php endif; ?>

        <?php if ( '' !== $as_x ) : ?>
            <div class="as-single-social">
                <a href="<?php echo esc_url( $as_x ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'Original post', 'zheyan' ); ?></a>
            </div>
        <?php endif; ?>

        <div class="as-single-foot">
            <?php if ( '' !== $as_x ) : ?>
                <a class="as-x-card" href="<?php echo esc_url( $as_x ); ?>" target="_blank" rel="noopener noreferrer">
                    <span class="as-x-ico">𝕏</span>
                    <span><strong>一键三连，助力 ZheYan</strong><small>去 X 看 · 点赞 · 转发 · 关注</small></span>
                </a>
            <?php endif; ?>
            <a class="btn-ghost" href="<?php echo esc_url( home_url( '/works/' ) ); ?>"><?php echo esc_html( zheyan_opt( 'modal_all_text', __( 'All works', 'zheyan' ) ) ); ?></a>
        </div>

        <?php
        the_post_navigation( array(
            'prev_text' => '&larr; %title',
            'next_text' => '%title &rarr;',
        ) );
        ?>

        <?php
        if ( comments_open() || get_comments_number() ) {
            comments_template();
        }
        ?>
    </article>
</section>
<?php
endwhile;
get_footer();
