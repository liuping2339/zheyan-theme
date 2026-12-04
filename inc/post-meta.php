<?php
/**
 * Per-post work data shown in the lightbox: gallery, prompt and X link.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function zheyan_add_post_metabox() {
    add_meta_box(
        'zheyan_post_info',
        '作品信息 · 图库 / 提示词 / X 链接',
        'zheyan_render_post_metabox',
        'post',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'zheyan_add_post_metabox' );

function zheyan_render_post_metabox( $post ) {
    wp_nonce_field( 'zheyan_save_post_meta', 'zheyan_post_nonce' );

    $gallery = (string) zheyan_get_meta( $post->ID, 'zheyan_gallery' );
    $prompt  = (string) zheyan_get_meta( $post->ID, 'zheyan_prompt' );
    $x_url   = (string) zheyan_get_meta( $post->ID, 'zheyan_x_url' );
    $series  = (string) zheyan_get_meta( $post->ID, 'zheyan_series' );

    $ids = array();
    foreach ( explode( ',', $gallery ) as $id ) {
        $id = absint( trim( $id ) );
        if ( $id ) {
            $ids[] = $id;
        }
    }
    ?>
    <div class="as-meta">
        <p class="as-meta-tip">文章的「特色图像」会自动作为弹窗里的第一张大图，这里添加其余图片。首页与作品页网格自动使用特色图像。</p>

        <div class="as-meta-row">
            <label>作品图库</label>
            <div class="as-gallery-list" id="as-gallery-list">
                <?php
                foreach ( $ids as $id ) {
                    echo '<span class="as-gallery-item" data-id="' . esc_attr( $id ) . '">';
                    echo wp_get_attachment_image( $id, 'thumbnail' );
                    echo '<button type="button" class="as-gallery-remove" data-id="' . esc_attr( $id ) . '" aria-label="移除">×</button>';
                    echo '</span>';
                }
                ?>
            </div>
            <input type="hidden" id="zheyan_gallery_input" name="zheyan_gallery" value="<?php echo esc_attr( implode( ',', $ids ) ); ?>">
            <button type="button" class="button" id="as-gallery-pick">选择图片…</button>
        </div>

        <div class="as-meta-row">
            <label for="zheyan_series">系列名称</label>
            <input type="text" id="zheyan_series" name="zheyan_series" class="regular-text" value="<?php echo esc_attr( $series ); ?>" placeholder="如：胶片复古（留空则取文章分类名）">
        </div>

        <div class="as-meta-row">
            <label for="zheyan_prompt">生成提示词</label>
            <textarea id="zheyan_prompt" name="zheyan_prompt" rows="6" class="large-text" placeholder="留空则弹窗显示「无提示词」说明"><?php echo esc_textarea( $prompt ); ?></textarea>
        </div>

        <div class="as-meta-row">
            <label for="zheyan_x_url">X 原文地址</label>
            <input type="url" id="zheyan_x_url" name="zheyan_x_url" class="regular-text" value="<?php echo esc_attr( $x_url ); ?>" placeholder="https://x.com/...">
        </div>
    </div>
    <?php
}

function zheyan_save_post_meta( $post_id ) {
    if ( ! isset( $_POST['zheyan_post_nonce'] ) ) {
        return;
    }
    if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['zheyan_post_nonce'] ) ), 'zheyan_save_post_meta' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $gallery = isset( $_POST['zheyan_gallery'] ) ? sanitize_text_field( wp_unslash( $_POST['zheyan_gallery'] ) ) : '';
    $ids     = array();
    foreach ( explode( ',', $gallery ) as $id ) {
        $id = absint( trim( $id ) );
        if ( $id ) {
            $ids[] = $id;
        }
    }
    update_post_meta( $post_id, 'zheyan_gallery', implode( ',', array_unique( $ids ) ) );

    $prompt = isset( $_POST['zheyan_prompt'] ) ? wp_unslash( $_POST['zheyan_prompt'] ) : '';
    update_post_meta( $post_id, 'zheyan_prompt', sanitize_textarea_field( $prompt ) );

    $x_url = isset( $_POST['zheyan_x_url'] ) ? esc_url_raw( wp_unslash( $_POST['zheyan_x_url'] ) ) : '';
    update_post_meta( $post_id, 'zheyan_x_url', $x_url );

    $series = isset( $_POST['zheyan_series'] ) ? sanitize_text_field( wp_unslash( $_POST['zheyan_series'] ) ) : '';
    update_post_meta( $post_id, 'zheyan_series', $series );
}
add_action( 'save_post_post', 'zheyan_save_post_meta' );

function zheyan_post_meta_assets( $hook ) {
    if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
        return;
    }
    $screen = get_current_screen();
    if ( ! $screen || 'post' !== $screen->post_type ) {
        return;
    }
    wp_enqueue_media();
    wp_enqueue_style( 'zheyan-admin-meta', get_template_directory_uri() . '/assets/css/admin.css', array(), '3.9.1' );
    wp_enqueue_script( 'zheyan-post-meta', get_template_directory_uri() . '/assets/js/post-metabox.js', array( 'jquery' ), '3.9.1', true );
}
add_action( 'admin_enqueue_scripts', 'zheyan_post_meta_assets' );
