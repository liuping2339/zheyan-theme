</main>

<?php
$as_contact_show = ! empty( zheyan_opt( 'contact_enable', 1 ) );
if ( $as_contact_show && ! empty( zheyan_opt( 'contact_home_only', 1 ) ) ) {
    // Static front page or the blog index (when no static front page is set).
    $as_contact_show = is_front_page() || is_home();
}
if ( $as_contact_show ) :
?>
    <?php
    $as_c_img      = zheyan_image_url( zheyan_opt( 'contact_image', 'zheyan_poster.png' ) );
    $as_c_btn_url  = trim( (string) zheyan_opt( 'contact_btn_url', '' ) );
    $as_c_btn_url  = '' !== $as_c_btn_url ? $as_c_btn_url : home_url( '/works/' );
    $as_c_x        = trim( (string) zheyan_opt( 'contact_x_url', 'https://x.com/SY_SS521' ) );
    $as_c_x        = '' !== $as_c_x ? $as_c_x : 'https://x.com/SY_SS521';
    $as_c_mail     = trim( (string) zheyan_opt( 'contact_email', '530672846@qq.com' ) );
    $as_c_btm_url  = trim( (string) zheyan_opt( 'contact_bottom_url', '' ) );
    $as_c_btm_url  = '' !== $as_c_btm_url ? $as_c_btm_url : $as_c_x;
    ?>
    <section class="as-contact" aria-label="<?php echo esc_attr__( 'About & contact', 'zheyan' ); ?>">
        <div class="wrap as-contact-inner">
            <div class="as-contact-figure">
                <?php if ( $as_c_img ) : ?>
                    <img src="<?php echo esc_url( $as_c_img ); ?>" alt="<?php echo esc_attr( zheyan_opt( 'contact_title', 'ZheYan' ) ); ?>" loading="lazy">
                <?php endif; ?>
            </div>
            <div class="as-contact-body">
                <h2 class="as-contact-title"><?php echo esc_html( zheyan_opt( 'contact_title', 'ZheYan' ) ); ?></h2>
                <p class="as-contact-lines">
                    <span><?php echo esc_html( zheyan_opt( 'contact_line1', '我收集光，' ) ); ?></span>
                    <span><?php echo esc_html( zheyan_opt( 'contact_line2', '也收集那些没说出口的梦。' ) ); ?></span>
                </p>
                <div class="as-contact-rule"></div>
                <p class="as-contact-note"><?php echo esc_html( zheyan_opt( 'contact_note', '合作请在 X 私信我，或者发邮件。' ) ); ?></p>
                <div class="as-contact-actions">
                    <a class="as-contact-btn" href="<?php echo esc_url( $as_c_btn_url ); ?>"><?php echo esc_html( zheyan_opt( 'contact_btn_text', '全部作品' ) ); ?></a>
                    <a class="as-contact-ico" href="<?php echo esc_url( $as_c_x ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr__( 'X', 'zheyan' ); ?>">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"></path></svg>
                    </a>
                    <?php if ( '' !== $as_c_mail ) : ?>
                        <a class="as-contact-ico" href="mailto:<?php echo esc_attr( $as_c_mail ); ?>" aria-label="<?php echo esc_attr__( 'Email', 'zheyan' ); ?>">
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><rect x="1.5" y="3.5" width="13" height="9"></rect><path d="M1.5 3.5L8 9l6.5-5.5"></path></svg>
                        </a>
                    <?php endif; ?>
                </div>
                <?php if ( ! empty( zheyan_opt( 'coop_enable', 1 ) ) ) : ?>
                    <button type="button" class="as-contact-bottom" data-coop-open><?php echo esc_html( zheyan_opt( 'contact_bottom_text', '想看合作请进 +' ) ); ?></button>
                <?php else : ?>
                    <a class="as-contact-bottom" href="<?php echo esc_url( $as_c_btm_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( zheyan_opt( 'contact_bottom_text', '想看合作请进 +' ) ); ?></a>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<footer class="site-footer<?php echo $as_contact_show ? '' : ' no-contact'; ?>" id="contact">
    <div class="wrap footer-inner">
        <span>© <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php echo esc_html( zheyan_opt( 'footer_name' ) ); ?></span>
        <span>
            <a href="<?php echo esc_url( zheyan_opt( 'footer_x_url' ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( zheyan_opt( 'footer_x_label' ) ); ?></a>
            &nbsp;·&nbsp;
            <a href="mailto:<?php echo esc_attr( zheyan_opt( 'footer_email' ) ); ?>"><?php echo esc_html( zheyan_opt( 'footer_email' ) ); ?></a>
            &nbsp;·&nbsp;
            <a href="<?php echo esc_url( home_url( '/#top' ) ); ?>"><?php echo esc_html__( 'Top', 'zheyan' ); ?> ↑</a>
        </span>
    </div>
</footer>

<?php
$as_payload = zheyan_modal_payload();
if ( ! empty( $as_payload ) ) :
    $as_json = wp_json_encode( $as_payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT );
    ?>
    <div class="as-modal" id="as-modal" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr__( 'Work preview', 'zheyan' ); ?>" aria-hidden="true">
        <div class="as-modal-backdrop" data-close></div>
        <div class="as-modal-box">
            <button type="button" class="as-modal-close" data-close aria-label="<?php echo esc_attr__( 'Close', 'zheyan' ); ?>">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5l14 14M19 5L5 19" fill="none" stroke="currentColor" stroke-width="1.4"/></svg>
            </button>

            <div class="as-modal-stage">
                <button type="button" class="as-nav as-prev" data-prev aria-label="<?php echo esc_attr__( 'Previous', 'zheyan' ); ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 4l-8 8 8 8" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>
                </button>
                <img class="as-stage-img" src="" alt="">
                <button type="button" class="as-nav as-next" data-next aria-label="<?php echo esc_attr__( 'Next', 'zheyan' ); ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 4l8 8-8 8" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>
                </button>
            </div>

            <aside class="as-modal-side">
                <h2 class="as-modal-title"></h2>
                <div class="as-modal-meta"><span class="as-num"></span><span class="as-series"></span></div>

                <div class="as-thumbs" aria-label="<?php echo esc_attr__( 'Gallery', 'zheyan' ); ?>"></div>

                <div class="as-prompt-wrap">
                    <div class="as-prompt-head">
                        <span class="as-prompt-label">PROMPT</span>
                        <button type="button" class="as-copy-prompt" data-copy-prompt>
                            <?php echo esc_html__( 'Copy prompt', 'zheyan' ); ?>
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><rect x="5.5" y="5.5" width="9" height="9" rx="1"/><path d="M10.5 3.5h-8v8"/></svg>
                        </button>
                    </div>
                    <textarea class="as-prompt-text" readonly aria-label="<?php echo esc_attr__( 'Generated prompt', 'zheyan' ); ?>"></textarea>
                    <p class="as-no-prompt"><?php echo esc_html( zheyan_opt( 'no_prompt_text', '这组没有公开提示词，想知道怎么做的可以私信我。' ) ); ?></p>
                </div>

                <div class="as-modal-foot">
                    <a class="as-x-card" href="<?php echo esc_url( zheyan_opt( 'footer_x_url', 'https://x.com/SY_SS521' ) ); ?>" target="_blank" rel="noopener noreferrer">
                        <span class="as-x-ico">𝕏</span>
                        <span><strong>一键三连，助力 ZheYan</strong><small>去 X 看 · 点赞 · 转发 · 关注</small></span>
                    </a>
                    <a class="as-all-btn" href="<?php echo esc_url( home_url( '/works/' ) ); ?>"><?php echo esc_html( zheyan_opt( 'modal_all_text', '全部作品' ) ); ?></a>
                </div>
            </aside>
        </div>
    </div>
    <?php wp_add_inline_script( 'zheyan-main', 'window.zheyanModalData = ' . $as_json . ';', 'before' ); ?>
<?php endif; ?>

<?php if ( ! empty( zheyan_opt( 'coop_enable', 1 ) ) ) : ?>
    <?php
    $as_coop_types = array();
    foreach ( (array) zheyan_opt( 'coop_types', array() ) as $as_type ) {
        if ( is_array( $as_type ) && ! empty( $as_type['label'] ) ) {
            $as_coop_types[] = $as_type['label'];
        }
    }
    if ( empty( $as_coop_types ) ) {
        $as_coop_types[] = 'AI 插画艺术';
    }
    $as_coop_cfg = array(
        'types'    => $as_coop_types,
        'greeting' => zheyan_opt( 'coop_greeting', '你好 ZHEYAN, 我想聊聊一个合作想法。' ),
        'closing'  => zheyan_opt( 'coop_closing', '麻烦你看看这个想法可以怎样实现~' ),
    );
    $as_coop_json = wp_json_encode( $as_coop_cfg, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT );
    ?>
    <div class="as-coop-modal" id="as-coop-modal" role="dialog" aria-modal="true" aria-hidden="true" aria-label="<?php echo esc_attr__( 'Collaboration form', 'zheyan' ); ?>">
        <div class="as-coop-backdrop" data-coop-close></div>
        <div class="as-coop-box">
            <button type="button" class="as-coop-close" data-coop-close aria-label="<?php echo esc_attr__( 'Close', 'zheyan' ); ?>">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5l14 14M19 5L5 19" fill="none" stroke="currentColor" stroke-width="1.3"/></svg>
            </button>
            <div class="as-coop-inner">
                <p class="as-coop-kicker"><?php echo esc_html( zheyan_opt( 'coop_kicker', "LET'S CREATE TOGETHER" ) ); ?></p>
                <h2 class="as-coop-title"><?php echo esc_html( zheyan_opt( 'coop_title', '整理你的合作想法。' ) ); ?></h2>
                <p class="as-coop-desc"><?php echo esc_html( zheyan_opt( 'coop_desc', '填写后复制到 X 私信，方便开始沟通。内容只在当前页面整理，不会自动发送。' ) ); ?></p>

                <form class="as-coop-form" id="as-coop-form" novalidate>
                    <label class="as-coop-label" for="as-coop-type"><?php echo esc_html( zheyan_opt( 'coop_type_label', '想一起做什么' ) ); ?></label>
                    <div class="as-coop-select-wrap">
                        <select class="as-coop-select" id="as-coop-type" name="type"></select>
                    </div>

                    <label class="as-coop-label" for="as-coop-idea"><?php echo esc_html( zheyan_opt( 'coop_idea_label', '你的想法' ) ); ?> <span class="as-coop-req"><?php echo esc_html( zheyan_opt( 'coop_idea_required', '必填' ) ); ?></span></label>
                    <textarea class="as-coop-textarea" id="as-coop-idea" name="idea" placeholder="<?php echo esc_attr( zheyan_opt( 'coop_idea_placeholder', '想做什么、用在哪里、喜欢什么样的感觉……' ) ); ?>" required></textarea>

                    <div class="as-coop-row">
                        <div>
                            <label class="as-coop-label" for="as-coop-time"><?php echo esc_html( zheyan_opt( 'coop_time_label', '希望完成的时间' ) ); ?></label>
                            <input class="as-coop-input" type="text" id="as-coop-time" name="time" placeholder="<?php echo esc_attr( zheyan_opt( 'coop_time_placeholder', '例如: 12 月上旬' ) ); ?>">
                        </div>
                        <div>
                            <label class="as-coop-label" for="as-coop-budget"><?php echo esc_html( zheyan_opt( 'coop_budget_label', '预算范围' ) ); ?></label>
                            <input class="as-coop-input" type="text" id="as-coop-budget" name="budget" placeholder="<?php echo esc_attr( zheyan_opt( 'coop_budget_placeholder', '也可以先聊聊' ) ); ?>">
                        </div>
                    </div>

                    <button type="submit" class="as-coop-submit"><?php echo esc_html( zheyan_opt( 'coop_submit_text', '生成合作简述' ) ); ?><span aria-hidden="true"> ↗</span></button>
                </form>

                <div class="as-coop-result" id="as-coop-result" hidden>
                    <div class="as-coop-rule"></div>
                    <label class="as-coop-label" for="as-coop-summary"><?php echo esc_html( zheyan_opt( 'coop_result_title', '合作简述' ) ); ?></label>
                    <textarea class="as-coop-summary" id="as-coop-summary" readonly></textarea>
                    <div class="as-coop-actions">
                        <button type="button" class="as-coop-copy" data-coop-copy><?php echo esc_html( zheyan_opt( 'coop_copy_text', '复制简述' ) ); ?></button>
                        <a class="as-coop-x" href="<?php echo esc_url( zheyan_opt( 'coop_x_url', 'https://x.com/SY_SS521' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( zheyan_opt( 'coop_x_text', '前往 X 联系' ) ); ?><span aria-hidden="true"> ↗</span></a>
                    </div>
                    <p class="as-coop-tip"><?php echo esc_html( zheyan_opt( 'coop_tip', '简述已生成，复制后可通过 X 发给我。' ) ); ?></p>
                </div>
            </div>
        </div>
    </div>
    <?php wp_add_inline_script( 'zheyan-main', 'window.zheyanCoopData = ' . $as_coop_json . ';', 'before' ); ?>
<?php endif; ?>

<?php
/* ---------- First-visit cover ---------- */
if ( ! empty( zheyan_opt( 'intro_enable', 1 ) ) ) :
    $as_intro_images = array();
    foreach ( (array) zheyan_opt( 'intro_images', array() ) as $as_intro_item ) {
        $as_src = is_array( $as_intro_item ) && isset( $as_intro_item['image'] ) ? $as_intro_item['image'] : '';
        $as_url = zheyan_image_url( $as_src );
        if ( $as_url ) {
            $as_intro_images[] = $as_url;
        }
    }
    if ( ! empty( $as_intro_images ) ) :
        $as_intro_cfg = array(
            'images'    => $as_intro_images,
            'frequency' => (string) zheyan_opt( 'intro_frequency', 'session' ),
            'speed'     => absint( zheyan_opt( 'intro_switch_speed', 160 ) ),
        );
        $as_intro_json = wp_json_encode( $as_intro_cfg, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT );
        $as_intro_bg    = preg_replace( '/[^#0-9a-fA-F]/', '', (string) zheyan_opt( 'intro_bg', '#080808' ) );
        $as_intro_paper = preg_replace( '/[^#0-9a-fA-F]/', '', (string) zheyan_opt( 'intro_paper', '#2f4358' ) );
        $as_intro_bg    = $as_intro_bg ? '#' . ltrim( $as_intro_bg, '#' ) : '#080808';
        $as_intro_paper = $as_intro_paper ? '#' . ltrim( $as_intro_paper, '#' ) : '#2f4358';
        $as_intro_x     = trim( (string) zheyan_opt( 'intro_x_url', 'https://x.com/SY_SS521' ) );
        $as_intro_mail  = trim( (string) zheyan_opt( 'intro_email', '530672846@qq.com' ) );
        ?>
        <div class="as-intro" id="as-intro" hidden style="--intro-bg:<?php echo esc_attr( $as_intro_bg ); ?>;--intro-paper:<?php echo esc_attr( $as_intro_paper ); ?>">
            <div class="as-intro-stage">
                <div class="as-intro-top">
                    <div class="as-intro-lang-wrap">
                        <button type="button" class="as-intro-lang" data-intro-lang aria-haspopup="true" aria-expanded="false">
                            <span data-intro-lang-current><?php echo esc_html( zheyan_opt( 'intro_lang_label', '中' ) ); ?></span>
                            <span class="as-intro-lang-caret" aria-hidden="true"></span>
                        </button>
                        <div class="as-intro-lang-menu" data-intro-lang-menu hidden>
                            <button type="button" class="is-active" data-lang="zh" data-short="中">中文<span class="as-intro-lang-dot"></span></button>
                            <button type="button" data-lang="en" data-short="EN">English<span class="as-intro-lang-dot"></span></button>
                            <button type="button" data-lang="ja" data-short="日">日本語<span class="as-intro-lang-dot"></span></button>
                            <button type="button" data-lang="ko" data-short="한">한국어<span class="as-intro-lang-dot"></span></button>
                        </div>
                    </div>
                    <button type="button" class="as-intro-theme" data-intro-theme aria-label="<?php echo esc_attr__( 'Switch light/dark mode', 'zheyan' ); ?>" aria-pressed="false" title="<?php echo esc_attr__( 'Switch light/dark mode', 'zheyan' ); ?>">
                        <span class="as-intro-theme-knob" aria-hidden="true">
                            <svg class="as-intro-moon" viewBox="0 0 24 24"><path d="M20.5 14.2A8.6 8.6 0 0 1 9.8 3.5 8.6 8.6 0 1 0 20.5 14.2z"></path></svg>
                            <svg class="as-intro-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="4.1"></circle><path d="M12 1.8v2.4M12 19.8v2.4M1.8 12h2.4M19.8 12h2.4M4.8 4.8l1.7 1.7M17.5 17.5l1.7 1.7M19.2 4.8l-1.7 1.7M6.5 17.5l-1.7 1.7"></path></svg>
                        </span>
                    </button>
                </div>

                <div class="as-intro-frame" data-intro-frame>
                    <span class="as-intro-tape t1"></span>
                    <span class="as-intro-tape t2"></span>
                    <span class="as-intro-tape t3"></span>
                    <span class="as-intro-tape t4"></span>
                    <div class="as-intro-paper">
                        <div class="as-intro-photos">
                            <?php foreach ( $as_intro_images as $as_i => $as_img ) : ?>
                                <img src="<?php echo esc_url( $as_img ); ?>" alt="" class="<?php echo 0 === $as_i ? 'is-active' : ''; ?>" <?php echo 0 === $as_i ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
                            <?php endforeach; ?>
                        </div>
                        <?php if ( '' !== (string) zheyan_opt( 'intro_corner', 'ZheYan' ) ) : ?>
                            <span class="as-intro-corner"><?php echo esc_html( zheyan_opt( 'intro_corner', 'ZheYan' ) ); ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="as-intro-brand">
                    <?php if ( '' !== (string) zheyan_opt( 'intro_title', 'ZheYan' ) ) : ?>
                        <h1><?php echo esc_html( zheyan_opt( 'intro_title', 'ZheYan' ) ); ?></h1>
                    <?php endif; ?>
                    <?php if ( '' !== (string) zheyan_opt( 'intro_subtitle', '光影 · 滤镜 · 造梦者' ) ) : ?>
                        <p><?php echo esc_html( zheyan_opt( 'intro_subtitle', '光影 · 滤镜 · 造梦者' ) ); ?></p>
                    <?php endif; ?>
                </div>

                <div class="as-intro-tools">
                    <?php if ( '' !== $as_intro_x ) : ?>
                        <a class="as-intro-ico" href="<?php echo esc_url( $as_intro_x ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr__( 'X', 'zheyan' ); ?>">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"></path></svg>
                        </a>
                    <?php endif; ?>
                    <?php if ( '' !== $as_intro_mail ) : ?>
                        <a class="as-intro-ico mail" href="mailto:<?php echo esc_attr( $as_intro_mail ); ?>" aria-label="<?php echo esc_attr__( 'Email', 'zheyan' ); ?>">
                            <svg viewBox="0 0 16 16" aria-hidden="true"><rect x="1.5" y="3.5" width="13" height="9"></rect><path d="M1.5 3.5L8 9l6.5-5.5"></path></svg>
                        </a>
                    <?php endif; ?>
                </div>

                <button type="button" class="as-intro-enter" data-intro-enter><?php echo esc_html( zheyan_opt( 'intro_enter_text', '进入 ↓' ) ); ?></button>
            </div>
        </div>
        <?php wp_add_inline_script( 'zheyan-intro', 'window.zheyanIntroData = ' . $as_intro_json . ';', 'before' ); ?>
    <?php endif; ?>
<?php endif; ?>

<?php if ( is_active_sidebar( 'zheyan-footer' ) ) : ?>
    <div class="as-footer-widgets wrap">
        <?php dynamic_sidebar( 'zheyan-footer' ); ?>
    </div>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
