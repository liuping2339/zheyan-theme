<?php
/**
 * Front page template: a faithful layout of the ZheYan home page.
 * All content is editable in Appearance → Theme Settings.
 */
get_header();
$series        = zheyan_series();
$home_posts    = zheyan_portfolio_query();
?>
<div id="top"></div>

<section class="hero">
	<div class="wrap hero-grid">
		<div class="hero-fig">
			<button type="button" class="stack" aria-label="<?php echo esc_attr( zheyan_opt( 'hero_line1' ) . zheyan_opt( 'hero_line2' ) ); ?>">
				<span class="stack-card" style="--k:2"></span>
				<span class="stack-card" style="--k:1"><img src="<?php echo esc_url( zheyan_image_url( zheyan_opt( 'hero_mid_img' ) ) ); ?>" alt="" loading="lazy"></span>
				<span class="stack-front"><img src="<?php echo esc_url( zheyan_image_url( zheyan_opt( 'hero_front_img' ) ) ); ?>" alt="<?php echo esc_attr( zheyan_opt( 'hero_line1' ) ); ?>" width="1824" height="2280" fetchpriority="high"></span>
			</button>
		</div>
		<div class="hero-copy">
			<span class="hero-kicker"><?php echo esc_html( zheyan_opt( 'hero_kicker' ) ); ?></span>
			<h1 class="hero-title"><?php echo esc_html( zheyan_opt( 'hero_line1' ) ); ?>
<?php echo esc_html( zheyan_opt( 'hero_line2' ) ); ?></h1>
			<div class="hero-actions">
				<a class="btn-primary" href="#works"><?php echo esc_html( zheyan_opt( 'hero_btn' ) ); ?></a>
				<div class="socials">
					<a class="soc" href="<?php echo esc_url( zheyan_opt( 'hero_x_url' ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr__( 'X', 'zheyan' ); ?>" title="<?php echo esc_attr__( 'X', 'zheyan' ); ?>">
						<span class="soc-ico"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"></path></svg></span>
					</a>
					<button type="button" class="soc" aria-label="<?php echo esc_attr( zheyan_opt( 'hero_email' ) ); ?>" title="<?php echo esc_attr( zheyan_opt( 'hero_email' ) ); ?>" data-copy="<?php echo esc_attr( zheyan_opt( 'hero_email' ) ); ?>">
						<span class="soc-ico"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><rect x="1.5" y="3.5" width="13" height="9"></rect><path d="M1.5 3.5L8 9l6.5-5.5"></path></svg></span>
					</button>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="shelf-section" id="series">
	<div class="wrap">
		<h2 class="block-title"><?php echo esc_html( zheyan_opt( 'shelf_title' ) ); ?></h2>
		<div class="shelf">
			<?php foreach ( $series as $item ) : ?>
				<a class="shelf-card<?php echo ! empty( $item['active'] ) ? ' is-active' : ''; ?><?php echo ! empty( $item['special'] ) ? ' is-special' : ''; ?>" href="<?php echo esc_url( zheyan_work_link( $item ) ); ?>" aria-label="<?php echo esc_attr( $item['title'] ); ?>">
					<img src="<?php echo esc_url( zheyan_image_url( $item['image'] ) ); ?>" alt="" loading="lazy">
					<span class="shelf-shade"></span>
					<span class="shelf-progress" aria-hidden="true"></span>
					<span class="shelf-spine"><?php echo esc_html( $item['title'] ); ?></span>
					<span class="shelf-open"><?php echo esc_html( $item['desc'] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
$as_mode        = zheyan_opt( 'home_display_mode', 'grid' );
$as_is_list     = 'list' === $as_mode;
$as_prefix      = $as_is_list ? 'home_list_' : 'home_grid_';
$as_show_prompt = ! empty( zheyan_opt( $as_prefix . 'show_prompt', 0 ) );
$as_prompt_len  = absint( zheyan_opt( $as_prefix . 'prompt_length', 80 ) );
$as_template    = zheyan_grid_template(
    zheyan_opt( $as_prefix . 'columns', 4 ),
    zheyan_opt( $as_prefix . 'width', '' )
);
?>
<section class="works-section" id="works"<?php echo zheyan_section_bg( zheyan_opt( 'home_section_bg', '' ), 0 ); ?>>
	<div class="wrap">
		<div class="block-head">
			<div>
				<h2 class="block-title"><?php echo esc_html( zheyan_opt( $as_prefix . 'title', zheyan_opt( 'works_title' ) ) ); ?></h2>
				<span class="block-subtitle"><?php echo esc_html( zheyan_opt( $as_prefix . 'subtitle', '全部文章' ) ); ?></span>
			</div>
			<a class="block-link" href="<?php echo esc_url( home_url( '/works/' ) ); ?>"><?php echo esc_html( zheyan_opt( 'works_link' ) ); ?></a>
		</div>

		<?php if ( $as_is_list ) : ?>
			<div class="as-post-list" id="home-photo-grid" style="--as-list-template:<?php echo esc_attr( $as_template ); ?>">
				<?php zheyan_render_post_list( $home_posts, $as_show_prompt, $as_prompt_len ); ?>
			</div>
		<?php else : ?>
			<div class="photo-grid as-dynamic-grid" id="home-photo-grid" style="--as-grid-template:<?php echo esc_attr( $as_template ); ?>">
				<?php zheyan_render_photo_grid( $home_posts, false, $as_show_prompt, $as_prompt_len ); ?>
			</div>
		<?php endif; ?>

		<div class="bottom-arc">
			<a href="<?php echo esc_url( home_url( '/works/' ) ); ?>"><?php echo esc_html( zheyan_opt( 'arc_text' ) ); ?></a>
		</div>
	</div>
</section>

<?php
$as_blocks = zheyan_opt( 'home_blocks', array() );
$as_block_i = 0;
foreach ( (array) $as_blocks as $as_block ) :
    if ( ! is_array( $as_block ) ) {
        continue;
    }
    $as_b_title = isset( $as_block['title'] ) ? trim( (string) $as_block['title'] ) : '';
    $as_b_cat   = isset( $as_block['category'] ) ? trim( (string) $as_block['category'] ) : '';
    if ( '' === $as_b_title && '' === $as_b_cat ) {
        continue;
    }
    $as_b_mode    = isset( $as_block['mode'] ) && 'list' === $as_block['mode'] ? 'list' : 'grid';
    $as_b_count   = isset( $as_block['count'] ) ? absint( $as_block['count'] ) : 6;
    $as_b_template = zheyan_grid_template( isset( $as_block['columns'] ) ? $as_block['columns'] : 3, '' );
    $as_b_args = array( 'posts_per_page' => $as_b_count > 0 ? $as_b_count : 6 );
    if ( '' !== $as_b_cat ) {
        $as_b_args['category_name'] = $as_b_cat;
    }
    $as_b_query = zheyan_portfolio_query( $as_b_args );
    ?>
    <section class="section as-extra-block"<?php echo zheyan_section_bg( isset( $as_block['bg'] ) ? $as_block['bg'] : '', $as_block_i + 1 ); ?>>
        <div class="wrap">
            <div class="block-head">
                <div>
                    <h2 class="block-title"><?php echo esc_html( $as_b_title ); ?></h2>
                    <?php if ( ! empty( $as_block['subtitle'] ) ) : ?>
                        <span class="block-subtitle"><?php echo esc_html( $as_block['subtitle'] ); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <?php if ( 'list' === $as_b_mode ) : ?>
                <div class="as-post-list" style="--as-list-template:<?php echo esc_attr( $as_b_template ); ?>">
                    <?php zheyan_render_post_list( $as_b_query, ! empty( $as_block['show_prompt'] ), 80 ); ?>
                </div>
            <?php else : ?>
                <div class="photo-grid as-dynamic-grid" style="--as-grid-template:<?php echo esc_attr( $as_b_template ); ?>">
                    <?php zheyan_render_photo_grid( $as_b_query, false, ! empty( $as_block['show_prompt'] ), 80 ); ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php $as_block_i++; ?>
<?php endforeach; ?>

<?php get_footer(); ?>
