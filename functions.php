<?php
/**
 * ZheYan theme functions.
 */

function zheyan_setup() {
    load_theme_textdomain( 'zheyan', get_template_directory() . '/languages' );

    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'custom-header', array(
        'width'       => 1600,
        'height'      => 400,
        'flex-width'  => true,
        'flex-height' => true,
        'header-text' => false,
    ) );
    add_theme_support( 'custom-background', array(
        'default-color' => 'ffffff',
    ) );
    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    add_editor_style( 'assets/css/editor.css' );

    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'zheyan' ),
    ) );
}
add_action( 'after_setup_theme', 'zheyan_setup' );

/**
 * Register a optional widget area. The theme is single-column by design, so
 * widgets are surfaced through a shortcode/ hook rather than a fixed sidebar.
 */
function zheyan_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Footer Widgets', 'zheyan' ),
        'id'            => 'zheyan-footer',
        'description'   => __( 'Optional widgets rendered before the site footer.', 'zheyan' ),
        'before_widget' => '<div class="as-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="as-widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'zheyan_widgets_init' );

/**
 * Register a block style and a block pattern as a bridge to block editing.
 */
function zheyan_register_block_style() {
    register_block_style( 'core/paragraph', array(
        'name'  => 'zheyan-lead',
        'label' => __( 'Lead paragraph', 'zheyan' ),
    ) );
}
add_action( 'init', 'zheyan_register_block_style' );

function zheyan_register_block_patterns() {
    register_block_pattern(
        'zheyan/works-intro',
        array(
            'title'       => __( 'Works introduction', 'zheyan' ),
            'description' => __( 'A simple heading and lead paragraph for a portfolio.', 'zheyan' ),
            'content'     => "<!-- wp:heading --><h2>" . __( 'Selected Works', 'zheyan' ) . "</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>" . __( 'A collection of recent work.', 'zheyan' ) . "</p><!-- /wp:paragraph -->",
            'categories'  => array( 'text' ),
        )
    );
}
add_action( 'init', 'zheyan_register_block_patterns' );

function zheyan_assets() {
    wp_enqueue_style( 'zheyan-style', get_template_directory_uri() . '/assets/css/app.css', array(), '3.9.1' );
    wp_enqueue_script( 'zheyan-main', get_template_directory_uri() . '/assets/js/main.js', array(), '3.9.1', true );
    wp_enqueue_script( 'zheyan-intro', get_template_directory_uri() . '/assets/js/intro.js', array( 'zheyan-main' ), '3.9.1', true );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'zheyan_assets' );

/**
 * Compact typography for the ZheYan theme options screen.
 * Loaded late so it overrides the bundled CSF styles.
 */
function zheyan_options_admin_assets( $hook_suffix ) {
    if ( false === strpos( $hook_suffix, 'zheyan-theme' ) ) {
        return;
    }
    wp_enqueue_style( 'zheyan-admin-options', get_template_directory_uri() . '/assets/css/admin.css', array(), '3.9.1' );
}
add_action( 'admin_enqueue_scripts', 'zheyan_options_admin_assets', 100 );

/**
 * Disable WordPress emoji detection: its inline loader can keep a pending
 * request (s.w.org / blob URL) and delay the page load indicator.
 */
function zheyan_disable_emojis() {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );
    remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
    remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
    remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
}
add_action( 'init', 'zheyan_disable_emojis' );

/**
 * Codestar Framework (CSF) — bundled option framework.
 * Loaded before our options file so CSF::createOptions() is available.
 */
if ( ! class_exists( 'CSF' ) ) {
    require_once get_template_directory() . '/csf/codestar-framework.php';
}

require_once get_template_directory() . '/inc/options.php';
require_once get_template_directory() . '/inc/data.php';
require_once get_template_directory() . '/inc/post-meta.php';

/**
 * Create the Works page automatically when the theme is activated.
 */
function zheyan_create_pages() {
    if ( ! get_page_by_path( 'works' ) ) {
        wp_insert_post( array(
            'post_title'    => __( 'All works', 'zheyan' ),
            'post_name'     => 'works',
            'post_status'   => 'publish',
            'post_type'     => 'page',
            'page_template' => 'page-works.php',
        ) );
    }
}
add_action( 'after_switch_theme', 'zheyan_create_pages' );

/**
 * SEO: document title and meta keywords / description.
 */
function zheyan_document_title_parts( $parts ) {
    if ( is_front_page() ) {
        return array( 'title' => zheyan_opt( 'site_title' ) );
    }
    $separator = trim( (string) zheyan_opt( 'seo_separator', '｜' ) );
    $brand     = trim( (string) zheyan_opt( 'brand_name', '' ) );
    if ( '' !== $brand && '' !== $separator && isset( $parts['title'] ) ) {
        $parts['title'] = $parts['title'] . ' ' . $separator . ' ' . $brand;
    }
    return $parts;
}
add_filter( 'wp_document_title_parts', 'zheyan_document_title_parts' );

function zheyan_seo_meta() {
    $keywords    = trim( (string) zheyan_opt( 'seo_keywords', '' ) );
    $description = trim( (string) zheyan_opt( 'seo_description', '' ) );
    if ( '' !== $keywords ) {
        echo '<meta name="keywords" content="' . esc_attr( $keywords ) . '">' . "\n";
    }
    if ( '' !== $description ) {
        echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
    }
}
add_action( 'wp_head', 'zheyan_seo_meta', 2 );
