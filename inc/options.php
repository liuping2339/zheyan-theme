<?php
/**
 * Theme options powered by Codestar Framework (CSF).
 *
 * The framework is bundled in /csf and stores everything under the
 * "zheyan_options" option, which the accessors below read.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* ------------------------------------------------------------------------- *
 *  Defaults
 * ------------------------------------------------------------------------- */

function zheyan_default_options() {
    return array(
        /* brand / header */
        'brand_name'      => 'ZheYan',
        'lang_label'      => '文',
        'contact_email'   => '530672846@qq.com',

        /* hero */
        'hero_kicker'     => 'Realistic Portraits',
        'hero_line1'      => '捕捉光、情感，',
        'hero_line2'      => '与未完成的梦。',
        'hero_btn'        => '看作品',
        'hero_front_img'  => 'hero_collage',
        'hero_mid_img'    => 'hero_headphones',
        'hero_x_url'      => 'https://x.com/SY_SS521',
        'hero_email'      => '530672846@qq.com',

        /* section labels */
        'shelf_title'     => '系列书架',
        'works_title'     => '全部作品',
        'works_link'      => '查看全部作品 →',
        'arc_text'        => '查看全部作品 →',

        /* series shelf */
        'series'          => array(
            array( 'image' => 'lying',      'title' => '胶片复古', 'en' => 'Film & Retro',    'desc' => '撕拉片、拍立得、旧相纸，冷青绿的旧时光。', 'tag' => 'film',     'link' => '', 'active' => 1, 'special' => 0 ),
            array( 'image' => 'rain',       'title' => '雨天',     'en' => 'Rainy Days',      'desc' => '雨落下的声音，和潮湿的空气。',             'tag' => 'rain',     'link' => '', 'active' => 0, 'special' => 0 ),
            array( 'image' => 'cat',        'title' => '居家深夜', 'en' => 'Late Night In',   'desc' => '灯亮着，世界安静下来。',                 'tag' => 'indoor',   'link' => '', 'active' => 0, 'special' => 0 ),
            array( 'image' => 'tatami',     'title' => '和风',     'en' => 'Japanese Mood',   'desc' => '榻榻米、纸窗与柔软的光。',               'tag' => 'wafu',     'link' => '', 'active' => 0, 'special' => 0 ),
            array( 'image' => 'hanfu',      'title' => '国风',     'en' => 'Chinese Style',   'desc' => '衣袂与旧梦，东方的留白。',               'tag' => 'guofeng',  'link' => '', 'active' => 0, 'special' => 0 ),
            array( 'image' => 'sea',        'title' => '海边',     'en' => 'Seaside',         'desc' => '风、盐粒，和蓝色的远处。',               'tag' => 'seaside',  'link' => '', 'active' => 0, 'special' => 0 ),
            array( 'image' => 'cafe',       'title' => '日常街拍', 'en' => 'Everyday Street', 'desc' => '街角、咖啡、和寻常日子里的光。',         'tag' => 'daily',    'link' => '', 'active' => 0, 'special' => 0 ),
            array( 'image' => 'blackdress', 'title' => '时装大片', 'en' => 'Editorial',       'desc' => '黑裙、轮廓与克制的情绪。',               'tag' => 'fashion',  'link' => '', 'active' => 0, 'special' => 0 ),
            array( 'image' => 'p_150880',   'title' => '提示词',   'en' => 'Prompts',         'desc' => '可复用的提示词与创作思路。',             'tag' => 'prompt',   'link' => '', 'active' => 0, 'special' => 1 ),
        ),

        /* logo / favicon */
        'logo_dark'       => '',
        'logo_light'      => '',
        'favicon'         => '',

        /* SEO */
        'seo_separator'   => '｜',
        'site_title'      => 'ZheYan｜光、情感与未完成的梦',
        'seo_keywords'    => '摄影,人像写真,胶片复古,提示词',
        'seo_description' => '捕捉光、情感与未完成的梦。分享人像写真、胶片复古与生成提示词。',

        /* works page / lightbox */
        'works_eyebrow'   => 'Archive',
        'works_heading'   => '全部作品',
        'works_desc'      => 'Every realistic portrait set I have posted on X.',
        'filter_all'      => '全部',
        'no_prompt_text'  => '这组没有公开提示词，想知道怎么做的可以私信我。',
        'modal_all_text'  => '全部作品',

        /* home grid / list */
        'home_posts_count'        => 12,
        'home_display_mode'       => 'grid',
        'home_grid_title'         => '全部作品',
        'home_grid_subtitle'      => '全部文章',
        'home_grid_columns'       => 4,
        'home_grid_width'         => '',
        'home_grid_show_prompt'   => 0,
        'home_grid_prompt_length' => 80,
        'home_list_title'         => '全部作品',
        'home_list_subtitle'      => '全部文章',
        'home_list_columns'       => 2,
        'home_list_width'         => '',
        'home_list_show_prompt'   => 1,
        'home_list_prompt_length' => 120,
        'home_section_bg'         => '',
        'home_blocks'             => array(),

        /* contact block above footer */
        'contact_enable'     => 1,
        'contact_home_only'  => 1,
        'contact_image'      => 'zheyan_poster.png',
        'contact_title'      => 'ZheYan',
        'contact_line1'      => '我收集光，',
        'contact_line2'      => '也收集那些没说出口的梦。',
        'contact_note'       => '合作请在 X 私信我，或者发邮件。',
        'contact_btn_text'   => '全部作品',
        'contact_btn_url'    => '',
        'contact_x_url'      => 'https://x.com/SY_SS521',
        'contact_email'      => '530672846@qq.com',
        'contact_bottom_text'=> '想看合作请进 +',
        'contact_bottom_url' => '',

        /* cooperation modal */
        'coop_enable'           => 1,
        'coop_kicker'           => "LET'S CREATE TOGETHER",
        'coop_title'            => '整理你的合作想法。',
        'coop_desc'             => '填写后复制到 X 私信，方便开始沟通。内容只在当前页面整理，不会自动发送。',
        'coop_types'            => array(
            array( 'label' => 'AI 插画艺术' ),
            array( 'label' => '人像写真' ),
            array( 'label' => '系列创作' ),
            array( 'label' => '其他合作' ),
        ),
        'coop_type_label'       => '想一起做什么',
        'coop_idea_label'       => '你的想法',
        'coop_idea_required'    => '必填',
        'coop_idea_placeholder' => '想做什么、用在哪里、喜欢什么样的感觉……',
        'coop_time_label'       => '希望完成的时间',
        'coop_time_placeholder' => '例如: 12 月上旬',
        'coop_budget_label'     => '预算范围',
        'coop_budget_placeholder'=> '也可以先聊聊',
        'coop_submit_text'      => '生成合作简述',
        'coop_result_title'     => '合作简述',
        'coop_greeting'         => '你好 ZHEYAN, 我想聊聊一个合作想法。',
        'coop_closing'          => '麻烦你看看这个想法可以怎样实现~',
        'coop_copy_text'        => '复制简述',
        'coop_x_text'           => '前往 X 联系',
        'coop_x_url'            => 'https://x.com/SY_SS521',
        'coop_tip'              => '简述已生成，复制后可通过 X 发给我。',

        /* first-visit intro */
        'intro_enable'       => 1,
        'intro_frequency'    => 'session',
        'intro_title'        => 'ZheYan',
        'intro_subtitle'     => '光影 · 滤镜 · 造梦者',
        'intro_corner'       => 'ZheYan',
        'intro_lang_label'   => '中',
        'intro_enter_text'   => '进入 ↓',
        'intro_switch_speed' => 160,
        'intro_bg'           => '#080808',
        'intro_paper'        => '#2f4358',
        'intro_x_url'        => 'https://x.com/SY_SS521',
        'intro_email'        => '530672846@qq.com',
        'intro_images'       => array(
            array( 'image' => 'hero_collage' ),
            array( 'image' => 'hero_headphones' ),
            array( 'image' => 'rain' ),
            array( 'image' => 'cat' ),
        ),

        /* footer */
        'footer_name'     => 'ZheYan',
        'footer_x_url'    => 'https://x.com/SY_SS521',
        'footer_x_label'  => '@SY_SS521',
        'footer_email'    => '530672846@qq.com',

        /* colors: dark */
        'dark_bg'         => '#0d0d0f',
        'dark_bg_alt'     => '#141417',
        'dark_ink'        => '#f2f0eb',
        'dark_muted'      => '#8b8983',
        'dark_line'       => 'rgba(242,240,235,.14)',
        'dark_accent'     => '#c9755a',
        'dark_paper'      => '#ece9e2',
        'dark_paper_ink'  => '#14120f',

        /* colors: light */
        'light_bg'        => '#f4f2ed',
        'light_bg_alt'    => '#ebe8e1',
        'light_ink'       => '#17150f',
        'light_muted'     => '#6f6b62',
        'light_line'      => 'rgba(23,21,15,.16)',
        'light_accent'    => '#a2573f',
        'light_paper'     => '#1b1815',
        'light_paper_ink' => '#f4f2ed',
    );
}

/* ------------------------------------------------------------------------- *
 *  Accessors
 * ------------------------------------------------------------------------- */

function zheyan_options() {
    static $cached = null;
    if ( null === $cached ) {
        $saved = get_option( 'zheyan_options', array() );
        $saved = wp_parse_args( is_array( $saved ) ? $saved : array(), zheyan_default_options() );

        $cached = $saved;
    }
    return $cached;
}

function zheyan_opt( $key, $fallback = '' ) {
    $opts = zheyan_options();
    if ( isset( $opts[ $key ] ) && '' !== $opts[ $key ] ) {
        return $opts[ $key ];
    }
    return $fallback;
}

/**
 * Category options for the series shelf: category slug => category name.
 * Slugs are used as the filter keys, so the saved values keep working even
 * if a category is later renamed. Default slugs are kept so pre-existing
 * settings still display correctly before the matching categories exist.
 */
function zheyan_category_options() {
    $options = array();
    $cats    = ( is_admin() && function_exists( 'get_categories' ) ) ? get_categories( array(
        'hide_empty' => false,
        'orderby'    => 'name',
        'order'      => 'ASC',
    ) ) : array();

    if ( ! is_wp_error( $cats ) ) {
        foreach ( (array) $cats as $cat ) {
            $options[ $cat->slug ] = $cat->name . '（' . $cat->slug . '）';
        }
    }

    $defaults = zheyan_default_options();
    foreach ( $defaults['series'] as $item ) {
        if ( ! isset( $options[ $item['tag'] ] ) ) {
            $options[ $item['tag'] ] = $item['title'] . '（' . $item['tag'] . '，未创建分类）';
        }
    }

    return $options;
}

/* ------------------------------------------------------------------------- *
 *  CSF — theme options page
 * ------------------------------------------------------------------------- */

if ( class_exists( 'CSF' ) ) {

    $as_defaults = zheyan_default_options();

    CSF::createOptions( 'zheyan_options', array(
        'framework_title'  => 'ZheYan 主题设置 <small>由折颜制作 · 首页文案、书架、作品与配色</small>',
        'menu_title'       => '主题设置',
        'menu_slug'        => 'zheyan-theme',
        'menu_type'        => 'menu',
        'menu_icon'        => 'dashicons-art',
        'menu_position'    => 60,
        'menu_capability'  => 'manage_options',
        'show_bar_menu'    => false,
        'show_sub_menu'    => false,
        'show_search'      => true,
        'show_reset_all'   => true,
        'show_reset_section' => true,
        'show_footer'      => false,
        'footer_text'      => '',
        'footer_credit'    => '',
        'theme'            => 'light',
        'ajax_save'        => true,
        'save_defaults'    => true,
    ) );

    /* --------------------------------------------------------------------- *
     * 1. 基础设置（二级菜单：Logo设置 / SEO设置 / 常规设置）
     * --------------------------------------------------------------------- */
    CSF::createSection( 'zheyan_options', array(
        'id'    => 'basic',
        'title' => '基础设置',
        'icon'  => 'fas fa-cog',
    ) );

    CSF::createSection( 'zheyan_options', array(
        'parent'   => 'basic',
        'title'    => 'Logo设置',
        'priority' => 1,
        'fields'   => array(
            array(
                'type'    => 'notice',
                'style'   => 'info',
                'content' => '留空则继续使用默认文字标识。夜间 Logo 用于深色模式，日间 Logo 用于浅色模式，可分别上传不同版本。',
            ),
            array( 'id' => 'logo_dark',  'type' => 'upload', 'title' => '夜间模式 Logo', 'default' => $as_defaults['logo_dark'], 'help' => '从媒体库上传，建议使用浅色文字的透明 PNG' ),
            array( 'id' => 'logo_light', 'type' => 'upload', 'title' => '日间模式 Logo', 'default' => $as_defaults['logo_light'], 'help' => '从媒体库上传，建议使用深色文字的透明 PNG' ),
            array( 'id' => 'favicon',    'type' => 'upload', 'title' => 'Favicon 图标',   'default' => $as_defaults['favicon'], 'help' => '浏览器标签页图标，建议使用正方形 PNG / ICO' ),
        ),
    ) );

    CSF::createSection( 'zheyan_options', array(
        'parent'   => 'basic',
        'title'    => 'SEO设置',
        'priority' => 2,
        'fields'   => array(
            array( 'id' => 'seo_separator',   'type' => 'text',     'title' => '标题分隔符',   'default' => $as_defaults['seo_separator'], 'help' => '如 ｜、-、·，用于内页标题与站点名之间' ),
            array( 'id' => 'site_title',      'type' => 'text',     'title' => '网站标题',     'default' => $as_defaults['site_title'] ),
            array( 'id' => 'seo_keywords',    'type' => 'textarea', 'title' => '网站关键词',   'default' => $as_defaults['seo_keywords'], 'help' => '多个关键词用英文逗号分隔' ),
            array( 'id' => 'seo_description', 'type' => 'textarea', 'title' => '网站描述',     'default' => $as_defaults['seo_description'] ),
        ),
    ) );

    CSF::createSection( 'zheyan_options', array(
        'parent'   => 'basic',
        'title'    => '常规设置',
        'priority' => 3,
        'fields'   => array(
            array(
                'type'    => 'heading',
                'title'   => '品牌与页脚',
                'subtitle'=> '顶部品牌、语言按钮、联系邮箱与页脚信息。',
            ),
            array( 'id' => 'brand_name',     'type' => 'text', 'title' => '顶部品牌名',     'default' => $as_defaults['brand_name'] ),
            array( 'id' => 'lang_label',     'type' => 'text', 'title' => '语言按钮文字',   'default' => $as_defaults['lang_label'], 'help' => '例如：文 / A / あ' ),
            array( 'id' => 'contact_email',  'type' => 'text', 'title' => '顶部联系邮箱',   'default' => $as_defaults['contact_email'] ),
            array( 'id' => 'footer_name',    'type' => 'text', 'title' => '页脚版权名称',   'default' => $as_defaults['footer_name'] ),
            array( 'id' => 'footer_x_url',   'type' => 'text', 'title' => '页脚 X 链接',     'default' => $as_defaults['footer_x_url'] ),
            array( 'id' => 'footer_x_label', 'type' => 'text', 'title' => '页脚 X 显示文字', 'default' => $as_defaults['footer_x_label'] ),
            array( 'id' => 'footer_email',   'type' => 'text', 'title' => '页脚邮箱',       'default' => $as_defaults['footer_email'] ),

            array(
                'type'    => 'heading',
                'title'   => '栏目标题',
                'subtitle'=> '首页各区块的标题与链接文字。',
            ),
            array( 'id' => 'shelf_title', 'type' => 'text', 'title' => '系列书架标题',     'default' => $as_defaults['shelf_title'] ),
            array( 'id' => 'works_title', 'type' => 'text', 'title' => '全部作品标题',     'default' => $as_defaults['works_title'] ),
            array( 'id' => 'works_link',  'type' => 'text', 'title' => '查看全部链接文字', 'default' => $as_defaults['works_link'] ),
            array( 'id' => 'arc_text',    'type' => 'text', 'title' => '底部弧形文字',     'default' => $as_defaults['arc_text'] ),
        ),
    ) );

    CSF::createSection( 'zheyan_options', array(
        'parent'   => 'basic',
        'title'    => '联系板块',
        'priority' => 4,
        'fields'   => array(
            array(
                'type'    => 'notice',
                'style'   => 'info',
                'content' => '页脚上方的「关于 / 联系」板块：左侧竖版人像，右侧标题、文案与合作方式。所有文字、图片与链接都可在此修改。',
            ),
            array( 'id' => 'contact_enable',      'type' => 'switcher', 'title' => '显示联系板块',       'default' => $as_defaults['contact_enable'], 'label' => '在页脚上方显示' ),
            array( 'id' => 'contact_home_only',   'type' => 'switcher', 'title' => '只在首页显示',       'default' => $as_defaults['contact_home_only'], 'label' => '打开仅首页显示，关闭则所有页面显示' ),
            array( 'id' => 'contact_image',       'type' => 'upload',   'title' => '左侧图片',           'default' => $as_defaults['contact_image'], 'help' => '内置图片名或完整 URL，建议竖版人像' ),
            array( 'id' => 'contact_title',       'type' => 'text',     'title' => '大标题',             'default' => $as_defaults['contact_title'] ),
            array( 'id' => 'contact_line1',       'type' => 'text',     'title' => '文案第一行',         'default' => $as_defaults['contact_line1'] ),
            array( 'id' => 'contact_line2',       'type' => 'text',     'title' => '文案第二行',         'default' => $as_defaults['contact_line2'] ),
            array( 'id' => 'contact_note',        'type' => 'text',     'title' => '合作说明',           'default' => $as_defaults['contact_note'], 'help' => '分隔线下方的小字' ),
            array( 'id' => 'contact_btn_text',    'type' => 'text',     'title' => '按钮文字',           'default' => $as_defaults['contact_btn_text'] ),
            array( 'id' => 'contact_btn_url',     'type' => 'text',     'title' => '按钮链接',           'default' => $as_defaults['contact_btn_url'], 'help' => '留空则跳转作品页' ),
            array( 'id' => 'contact_x_url',       'type' => 'text',     'title' => 'X 链接',             'default' => $as_defaults['contact_x_url'] ),
            array( 'id' => 'contact_email',       'type' => 'text',     'title' => '邮箱',               'default' => $as_defaults['contact_email'], 'help' => '用于 mailto 邮件按钮' ),
            array( 'id' => 'contact_bottom_text', 'type' => 'text',     'title' => '底部小字链接文字',   'default' => $as_defaults['contact_bottom_text'] ),
            array( 'id' => 'contact_bottom_url',  'type' => 'text',     'title' => '底部小字链接地址',   'default' => $as_defaults['contact_bottom_url'], 'help' => '留空则链接到 X' ),
        ),
    ) );

    CSF::createSection( 'zheyan_options', array(
        'parent'   => 'basic',
        'title'    => '合作弹窗',
        'priority' => 5,
        'fields'   => array(
            array(
                'type'    => 'notice',
                'style'   => 'info',
                'content' => '点击联系板块底部的「想看合作请进」会打开居中表单。填写后点击「生成合作简述」，会在弹窗内生成可复制的文字，不会自动发送。所有文案都可在此修改。',
            ),
            array( 'id' => 'coop_enable', 'type' => 'switcher', 'title' => '启用合作弹窗', 'default' => $as_defaults['coop_enable'], 'label' => '点击底部小字时弹出' ),

            array(
                'type'    => 'heading',
                'title'   => '弹窗文案',
                'subtitle'=> '居中弹窗内的标题、说明与按钮文字。',
            ),
            array( 'id' => 'coop_kicker', 'type' => 'text',     'title' => '顶部小标题',       'default' => $as_defaults['coop_kicker'] ),
            array( 'id' => 'coop_title',  'type' => 'text',     'title' => '主标题',           'default' => $as_defaults['coop_title'] ),
            array( 'id' => 'coop_desc',   'type' => 'textarea', 'title' => '说明文字',         'default' => $as_defaults['coop_desc'] ),

            array(
                'id'          => 'coop_types',
                'type'        => 'repeater',
                'title'       => '「想一起做什么」选项',
                'button_title'=> '添加选项',
                'default'     => $as_defaults['coop_types'],
                'fields'      => array(
                    array( 'id' => 'label', 'type' => 'text', 'title' => '选项名称' ),
                ),
            ),

            array(
                'type'    => 'heading',
                'title'   => '表单字段',
                'subtitle'=> '标签、占位提示与生成按钮。',
            ),
            array( 'id' => 'coop_type_label',       'type' => 'text', 'title' => '方向字段标签',   'default' => $as_defaults['coop_type_label'] ),
            array( 'id' => 'coop_idea_label',       'type' => 'text', 'title' => '想法字段标签',   'default' => $as_defaults['coop_idea_label'] ),
            array( 'id' => 'coop_idea_required',    'type' => 'text', 'title' => '必填标记文字',   'default' => $as_defaults['coop_idea_required'] ),
            array( 'id' => 'coop_idea_placeholder', 'type' => 'text', 'title' => '想法框占位文字', 'default' => $as_defaults['coop_idea_placeholder'] ),
            array( 'id' => 'coop_time_label',       'type' => 'text', 'title' => '时间字段标签',   'default' => $as_defaults['coop_time_label'] ),
            array( 'id' => 'coop_time_placeholder', 'type' => 'text', 'title' => '时间框占位文字', 'default' => $as_defaults['coop_time_placeholder'] ),
            array( 'id' => 'coop_budget_label',     'type' => 'text', 'title' => '预算字段标签',   'default' => $as_defaults['coop_budget_label'] ),
            array( 'id' => 'coop_budget_placeholder','type' => 'text', 'title' => '预算框占位文字', 'default' => $as_defaults['coop_budget_placeholder'] ),
            array( 'id' => 'coop_submit_text',      'type' => 'text', 'title' => '生成按钮文字',   'default' => $as_defaults['coop_submit_text'] ),

            array(
                'type'    => 'heading',
                'title'   => '生成结果',
                'subtitle'=> '简述的开头、结尾与操作按钮。',
            ),
            array( 'id' => 'coop_result_title',  'type' => 'text',     'title' => '结果区标题',     'default' => $as_defaults['coop_result_title'] ),
            array( 'id' => 'coop_greeting',      'type' => 'text',     'title' => '简述开头',       'default' => $as_defaults['coop_greeting'] ),
            array( 'id' => 'coop_closing',       'type' => 'text',     'title' => '简述结尾',       'default' => $as_defaults['coop_closing'] ),
            array( 'id' => 'coop_copy_text',     'type' => 'text',     'title' => '复制按钮文字',   'default' => $as_defaults['coop_copy_text'] ),
            array( 'id' => 'coop_x_text',        'type' => 'text',     'title' => '前往 X 按钮文字', 'default' => $as_defaults['coop_x_text'] ),
            array( 'id' => 'coop_x_url',         'type' => 'text',     'title' => '前往 X 链接',     'default' => $as_defaults['coop_x_url'] ),
            array( 'id' => 'coop_tip',           'type' => 'text',     'title' => '结果区提示文字', 'default' => $as_defaults['coop_tip'] ),
        ),
    ) );

    /* --------------------------------------------------------------------- *
     * 2. 首屏
     * --------------------------------------------------------------------- */
    CSF::createSection( 'zheyan_options', array(
        'title'  => '首屏',
        'icon'   => 'fas fa-image',
        'fields' => array(
            array(
                'type'    => 'heading',
                'title'   => '首屏文案',
                'subtitle'=> '大标题分两行填写，鼠标悬停图片会展开。',
            ),
            array( 'id' => 'hero_kicker', 'type' => 'text', 'title' => '小标签',         'default' => $as_defaults['hero_kicker'], 'help' => '斜体强调文字，如 Realistic Portraits' ),
            array( 'id' => 'hero_line1',  'type' => 'text', 'title' => '大标题第一行',   'default' => $as_defaults['hero_line1'] ),
            array( 'id' => 'hero_line2',  'type' => 'text', 'title' => '大标题第二行',   'default' => $as_defaults['hero_line2'] ),
            array( 'id' => 'hero_btn',    'type' => 'text', 'title' => '按钮文字',       'default' => $as_defaults['hero_btn'] ),
            array( 'id' => 'hero_x_url',  'type' => 'text', 'title' => 'X 链接',          'default' => $as_defaults['hero_x_url'] ),
            array( 'id' => 'hero_email',  'type' => 'text', 'title' => '邮箱（点击复制）', 'default' => $as_defaults['hero_email'] ),

            array(
                'type'    => 'heading',
                'title'   => '首屏堆叠图片',
                'subtitle'=> '三张卡片叠加，悬停时依次展开。可填主题内置图片名（如 hero_collage）或从媒体库选择。',
            ),
            array( 'id' => 'hero_front_img', 'type' => 'upload', 'title' => '最前面主图', 'default' => $as_defaults['hero_front_img'], 'help' => '内置图片名或完整 URL' ),
            array( 'id' => 'hero_mid_img',   'type' => 'upload', 'title' => '中间那张图', 'default' => $as_defaults['hero_mid_img'], 'help' => '内置图片名或完整 URL' ),
        ),
    ) );

    /* --------------------------------------------------------------------- *
     * 3. 系列书架
     * --------------------------------------------------------------------- */
    CSF::createSection( 'zheyan_options', array(
        'title'  => '系列书架',
        'icon'   => 'fas fa-layer-group',
        'fields' => array(
            array(
                'type'    => 'notice',
                'style'   => 'info',
                'content' => '拖动排序、增删卡片。勾选「默认展开」的那张会在首页首先展开（只能有一张）。',
            ),
            array(
                'id'          => 'series',
                'type'        => 'repeater',
                'title'       => '系列卡片',
                'button_title'=> '添加系列卡片',
                'default'     => $as_defaults['series'],
                'fields'      => array(
                    array( 'id' => 'image',   'type' => 'upload',   'title' => '图片',         'help' => '内置图片名或完整 URL' ),
                    array( 'id' => 'title',   'type' => 'text',     'title' => '中文名',       'help' => '同时作为作品页的筛选标签名称' ),
                    array( 'id' => 'en',      'type' => 'text',     'title' => '英文名' ),
                    array( 'id' => 'desc',    'type' => 'text',     'title' => '描述',         'help' => '展开时显示的文字' ),
                    array( 'id' => 'tag',     'type' => 'select',   'title' => '分类目录',     'options' => zheyan_category_options(), 'placeholder' => '— 选择分类 —', 'help' => '从已创建的分类目录中选择；作品页筛选与书架跳转都使用所选分类的别名（slug）。新建分类后刷新本页即可看到。' ),
                    array( 'id' => 'link',    'type' => 'text',     'title' => '点击跳转链接', 'help' => '完整 URL（含 / 开头）直接跳转；留空则自动跳到 /works/#tag=所选分类别名' ),
                    array( 'id' => 'active',  'type' => 'switcher', 'title' => '默认展开',     'label' => '默认展开这一张' ),
                    array( 'id' => 'special', 'type' => 'switcher', 'title' => '特殊标记',     'label' => '显示橙色圆点' ),
                ),
            ),
        ),
    ) );

    /* --------------------------------------------------------------------- *
     * 4. 作品
     * --------------------------------------------------------------------- */
    CSF::createSection( 'zheyan_options', array(
        'title'  => '作品',
        'icon'   => 'fas fa-images',
        'fields' => array(
            array(
                'type'    => 'heading',
                'title'   => '作品页',
                'subtitle'=> '独立作品页的标题与描述。',
            ),
            array( 'id' => 'works_eyebrow', 'type' => 'text', 'title' => '页面小标签',         'default' => $as_defaults['works_eyebrow'] ),
            array( 'id' => 'works_heading', 'type' => 'text', 'title' => '页面标题',           'default' => $as_defaults['works_heading'] ),
            array( 'id' => 'works_desc',    'type' => 'text', 'title' => '页面描述',           'default' => $as_defaults['works_desc'] ),
            array( 'id' => 'filter_all',    'type' => 'text', 'title' => '「全部」筛选按钮文字', 'default' => $as_defaults['filter_all'] ),

            array(
                'type'    => 'heading',
                'title'   => '作品弹窗',
                'subtitle'=> '点击网格图片后弹出的居中窗口文案。图库、提示词与 X 链接在每篇文章的编辑页填写。',
            ),
            array( 'id' => 'no_prompt_text', 'type' => 'textarea', 'title' => '无提示词时的说明', 'default' => $as_defaults['no_prompt_text'] ),
            array( 'id' => 'modal_all_text',  'type' => 'text',     'title' => '「全部作品」按钮文字', 'default' => $as_defaults['modal_all_text'] ),
        ),
    ) );

    /* --------------------------------------------------------------------- *
     * 5. 网格
     * --------------------------------------------------------------------- */
    CSF::createSection( 'zheyan_options', array(
        'title'  => '网格',
        'icon'   => 'fas fa-th',
        'fields' => array(
            array(
                'type'    => 'notice',
                'style'   => 'info',
                'content' => '首页作品区自动读取已发布文章的特色图像。原来的「首页作品网格」「作品列表」手动配置已移除，无需再维护。',
            ),
            array(
                'id'      => 'home_posts_count',
                'type'    => 'number',
                'title'   => '首页显示文章数',
                'default' => $as_defaults['home_posts_count'],
                'min'     => 1,
                'max'     => 200,
                'step'    => 1,
            ),
            array(
                'id'      => 'home_display_mode',
                'type'    => 'select',
                'title'   => '首页文字展示方式',
                'options' => array( 'grid' => '网格展示', 'list' => '列表展示' ),
                'default' => $as_defaults['home_display_mode'],
            ),

            array(
                'type'    => 'heading',
                'title'   => '网格展示设置',
                'subtitle'=> '首页以图片网格形式展示文章。',
            ),
            array( 'id' => 'home_grid_title',   'type' => 'text',    'title' => '标题',           'default' => $as_defaults['home_grid_title'] ),
            array( 'id' => 'home_grid_subtitle','type' => 'text',    'title' => '小标题',         'default' => $as_defaults['home_grid_subtitle'] ),
            array( 'id' => 'home_grid_columns', 'type' => 'number',  'title' => '一行展示多少个', 'default' => $as_defaults['home_grid_columns'], 'min' => 1, 'max' => 12, 'step' => 1 ),
            array( 'id' => 'home_grid_width',   'type' => 'text',    'title' => '每个网格宽度',   'default' => $as_defaults['home_grid_width'], 'help' => '可填 240px / 20% / 15rem；留空则按「一行展示多少个」平均分配' ),
            array( 'id' => 'home_grid_show_prompt',   'type' => 'switcher', 'title' => '展示提示词', 'default' => $as_defaults['home_grid_show_prompt'], 'label' => '在特色图下方展示部分提示词' ),
            array( 'id' => 'home_grid_prompt_length', 'type' => 'number',  'title' => '提示词显示字数', 'default' => $as_defaults['home_grid_prompt_length'], 'min' => 10, 'max' => 500, 'step' => 10 ),

            array(
                'type'    => 'heading',
                'title'   => '列表展示设置',
                'subtitle'=> '首页以横向列表形式展示文章，设置项与网格展示相同。',
            ),
            array( 'id' => 'home_list_title',   'type' => 'text',    'title' => '标题',           'default' => $as_defaults['home_list_title'] ),
            array( 'id' => 'home_list_subtitle','type' => 'text',    'title' => '小标题',         'default' => $as_defaults['home_list_subtitle'] ),
            array( 'id' => 'home_list_columns', 'type' => 'number',  'title' => '一行展示多少个', 'default' => $as_defaults['home_list_columns'], 'min' => 1, 'max' => 6, 'step' => 1 ),
            array( 'id' => 'home_list_width',   'type' => 'text',    'title' => '每个列表项宽度', 'default' => $as_defaults['home_list_width'], 'help' => '可填 320px / 50%；留空则平均分配' ),
            array( 'id' => 'home_list_show_prompt',   'type' => 'switcher', 'title' => '展示提示词', 'default' => $as_defaults['home_list_show_prompt'], 'label' => '在特色图下方展示部分提示词' ),
            array( 'id' => 'home_list_prompt_length', 'type' => 'number',  'title' => '提示词显示字数', 'default' => $as_defaults['home_list_prompt_length'], 'min' => 10, 'max' => 500, 'step' => 10 ),

            array(
                'type'    => 'heading',
                'title'   => '板块背景色',
                'subtitle'=> '让相邻板块用不同底色区分。留空则自动交替使用「页面背景」和「分区背景」两种颜色。',
            ),
            array( 'id' => 'home_section_bg', 'type' => 'color', 'title' => '主作品区背景色', 'default' => $as_defaults['home_section_bg'], 'help' => '留空自动交替' ),

            array(
                'type'    => 'heading',
                'title'   => '附加板块',
                'subtitle'=> '在首页作品区下方追加自定义板块，按分类目录展示文章。每个板块可单独设置背景色。',
            ),
            array(
                'id'          => 'home_blocks',
                'type'        => 'repeater',
                'title'       => '板块列表',
                'button_title'=> '添加板块',
                'default'     => $as_defaults['home_blocks'],
                'fields'      => array(
                    array( 'id' => 'title',    'type' => 'text',     'title' => '板块标题' ),
                    array( 'id' => 'subtitle','type' => 'text',     'title' => '板块小标题' ),
                    array( 'id' => 'bg',       'type' => 'color',    'title' => '板块背景色', 'help' => '留空则与相邻板块自动交替' ),
                    array( 'id' => 'category','type' => 'select',   'title' => '分类目录', 'options' => zheyan_category_options(), 'placeholder' => '— 全部分类 —', 'help' => '留空则显示所有分类的文章' ),
                    array( 'id' => 'mode',     'type' => 'select',   'title' => '展示方式', 'options' => array( 'grid' => '网格展示', 'list' => '列表展示' ) ),
                    array( 'id' => 'count',    'type' => 'number',   'title' => '文章数量', 'default' => 6, 'min' => 1, 'max' => 100, 'step' => 1 ),
                    array( 'id' => 'columns',  'type' => 'number',   'title' => '一行展示多少个', 'default' => 3, 'min' => 1, 'max' => 12, 'step' => 1 ),
                    array( 'id' => 'show_prompt', 'type' => 'switcher', 'title' => '展示提示词', 'label' => '在图片下方展示部分提示词' ),
                ),
            ),
        ),
    ) );

    /* --------------------------------------------------------------------- *
     * 5. 首次访问封面
     * --------------------------------------------------------------------- */
    CSF::createSection( 'zheyan_options', array(
        'title'  => '首次访问封面',
        'icon'   => 'fas fa-image',
        'fields' => array(
            array(
                'type'    => 'heading',
                'title'   => '封面开关',
                'subtitle'=> '访客第一次打开网站时显示，点击封面即可进入站点。',
            ),
            array( 'id' => 'intro_enable', 'type' => 'switcher', 'title' => '启用封面', 'default' => $as_defaults['intro_enable'], 'label' => '首次访问显示封面' ),
            array(
                'id'      => 'intro_frequency',
                'type'    => 'select',
                'title'   => '显示频率',
                'default' => $as_defaults['intro_frequency'],
                'options' => array(
                    'session' => '每个浏览器会话显示一次',
                    'once'    => '每个浏览器只显示一次',
                    'always'  => '每次打开首页都显示',
                ),
                'help'    => '进入站点后会记住状态，按所选频率决定是否再次出现。',
            ),
            array(
                'type'    => 'heading',
                'title'   => '封面图片',
                'subtitle'=> '鼠标悬浮在图片上会快速循环切换；可放多张，拖动可排序。',
            ),
            array(
                'id'          => 'intro_images',
                'type'        => 'repeater',
                'title'       => '图片列表',
                'button_title'=> '添加图片',
                'default'     => $as_defaults['intro_images'],
                'fields'      => array(
                    array( 'id' => 'image', 'type' => 'upload', 'title' => '图片', 'help' => '内置图片名或完整 URL，建议竖版人像' ),
                ),
            ),
            array( 'id' => 'intro_switch_speed', 'type' => 'number', 'title' => '悬浮切换速度', 'default' => $as_defaults['intro_switch_speed'], 'min' => 60, 'max' => 2000, 'step' => 20, 'help' => '单位毫秒，数值越小切换越快，建议 120–300' ),

            array(
                'type'    => 'heading',
                'title'   => '封面文字',
                'subtitle'=> '留空则不显示对应文字。',
            ),
            array( 'id' => 'intro_title',      'type' => 'text', 'title' => '大标题',       'default' => $as_defaults['intro_title'] ),
            array( 'id' => 'intro_subtitle',   'type' => 'text', 'title' => '小副标题',     'default' => $as_defaults['intro_subtitle'] ),
            array( 'id' => 'intro_corner',     'type' => 'text', 'title' => '图片右下角字', 'default' => $as_defaults['intro_corner'] ),
            array( 'id' => 'intro_lang_label', 'type' => 'text', 'title' => '语言标识',     'default' => $as_defaults['intro_lang_label'] ),
            array( 'id' => 'intro_enter_text', 'type' => 'text', 'title' => '进入提示文字', 'default' => $as_defaults['intro_enter_text'] ),

            array(
                'type'    => 'heading',
                'title'   => '封面配色与链接',
                'subtitle'=> '背景与相框底色可自由调整。',
            ),
            array( 'id' => 'intro_bg',    'type' => 'color', 'title' => '封面背景',   'default' => $as_defaults['intro_bg'] ),
            array( 'id' => 'intro_paper', 'type' => 'color', 'title' => '相框底色',   'default' => $as_defaults['intro_paper'] ),
            array( 'id' => 'intro_x_url', 'type' => 'text',  'title' => 'X 链接',     'default' => $as_defaults['intro_x_url'] ),
            array( 'id' => 'intro_email', 'type' => 'text',  'title' => '邮箱地址',   'default' => $as_defaults['intro_email'] ),
        ),
    ) );

    /* --------------------------------------------------------------------- *
     * 6. 配色
     * --------------------------------------------------------------------- */
    CSF::createSection( 'zheyan_options', array(
        'title'  => '配色',
        'icon'   => 'fas fa-palette',
        'fields' => array(
            array(
                'type'    => 'heading',
                'title'   => '深色模式',
                'subtitle'=> '站点默认配色。描边可填 rgba(...) 值。',
            ),
            array( 'id' => 'dark_bg',        'type' => 'color', 'title' => '页面背景',         'default' => $as_defaults['dark_bg'] ),
            array( 'id' => 'dark_bg_alt',    'type' => 'color', 'title' => '分区背景',         'default' => $as_defaults['dark_bg_alt'] ),
            array( 'id' => 'dark_ink',       'type' => 'color', 'title' => '主文字 / 按钮底色', 'default' => $as_defaults['dark_ink'] ),
            array( 'id' => 'dark_muted',     'type' => 'color', 'title' => '次要文字',         'default' => $as_defaults['dark_muted'] ),
            array( 'id' => 'dark_line',      'type' => 'text',  'title' => '描边',             'default' => $as_defaults['dark_line'], 'help' => '可填 rgba(242,240,235,.14)' ),
            array( 'id' => 'dark_accent',    'type' => 'color', 'title' => '强调色',           'default' => $as_defaults['dark_accent'] ),
            array( 'id' => 'dark_paper',     'type' => 'color', 'title' => '浅色块',           'default' => $as_defaults['dark_paper'] ),
            array( 'id' => 'dark_paper_ink', 'type' => 'color', 'title' => '浅色块文字',       'default' => $as_defaults['dark_paper_ink'] ),

            array(
                'type'    => 'heading',
                'title'   => '浅色模式',
                'subtitle'=> '切换日间模式后的配色。',
            ),
            array( 'id' => 'light_bg',        'type' => 'color', 'title' => '页面背景',         'default' => $as_defaults['light_bg'] ),
            array( 'id' => 'light_bg_alt',    'type' => 'color', 'title' => '分区背景',         'default' => $as_defaults['light_bg_alt'] ),
            array( 'id' => 'light_ink',       'type' => 'color', 'title' => '主文字 / 按钮底色', 'default' => $as_defaults['light_ink'] ),
            array( 'id' => 'light_muted',     'type' => 'color', 'title' => '次要文字',         'default' => $as_defaults['light_muted'] ),
            array( 'id' => 'light_line',      'type' => 'text',  'title' => '描边',             'default' => $as_defaults['light_line'], 'help' => '可填 rgba(23,21,15,.16)' ),
            array( 'id' => 'light_accent',    'type' => 'color', 'title' => '强调色',           'default' => $as_defaults['light_accent'] ),
            array( 'id' => 'light_paper',     'type' => 'color', 'title' => '深色块',           'default' => $as_defaults['light_paper'] ),
            array( 'id' => 'light_paper_ink', 'type' => 'color', 'title' => '深色块文字',       'default' => $as_defaults['light_paper_ink'] ),
        ),
    ) );

}

/* ------------------------------------------------------------------------- *
 *  Front-end dynamic CSS
 * ------------------------------------------------------------------------- */

function zheyan_output_options_css() {
    $dark = array(
        '--bg'         => zheyan_opt( 'dark_bg' ),
        '--bg-alt'     => zheyan_opt( 'dark_bg_alt' ),
        '--ink'        => zheyan_opt( 'dark_ink' ),
        '--muted'      => zheyan_opt( 'dark_muted' ),
        '--line'       => zheyan_opt( 'dark_line' ),
        '--accent'     => zheyan_opt( 'dark_accent' ),
        '--paper'      => zheyan_opt( 'dark_paper' ),
        '--paper-ink'  => zheyan_opt( 'dark_paper_ink' ),
    );
    $light = array(
        '--bg'         => zheyan_opt( 'light_bg' ),
        '--bg-alt'     => zheyan_opt( 'light_bg_alt' ),
        '--ink'        => zheyan_opt( 'light_ink' ),
        '--muted'      => zheyan_opt( 'light_muted' ),
        '--line'       => zheyan_opt( 'light_line' ),
        '--accent'     => zheyan_opt( 'light_accent' ),
        '--paper'      => zheyan_opt( 'light_paper' ),
        '--paper-ink'  => zheyan_opt( 'light_paper_ink' ),
    );
    $build = function ( $vars ) {
        $out = '';
        foreach ( $vars as $key => $value ) {
            $value = preg_replace( '/[^#0-9a-zA-Z(),.%\s-]/', '', $value );
            $out .= $key . ':' . $value . ';';
        }
        return $out;
    };
    $css  = ':root{' . $build( $dark ) . "}\n";
    $css .= 'html[data-theme="light"]{' . $build( $light ) . "}\n";

    wp_register_style( 'zheyan-options-css', false, array(), '3.9.1' );
    wp_enqueue_style( 'zheyan-options-css' );
    wp_add_inline_style( 'zheyan-options-css', $css );
}
add_action( 'wp_enqueue_scripts', 'zheyan_output_options_css', 20 );
