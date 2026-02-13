<?php

/**
 * 1. Theme Setup
 */
add_action('after_setup_theme', 'jbs_theme_setup');
function jbs_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);
    add_theme_support('custom-logo', [
        'height'      => 50,
        'width'       => 160,
        'flex-height' => true,
        'flex-width'  => true,
    ]);

    register_nav_menus([
        'primary'    => __('Primary Menu', 'jbs-custom-theme'),
        'home'       => __('Home Menu', 'jbs-custom-theme'),
        'about-us'   => __('About Us Menu', 'jbs-custom-theme'),
        'properties' => __('Properties Menu', 'jbs-custom-theme'),
        'services'   => __('Services Menu', 'jbs-custom-theme'),
        'contact'    => __('Contact Menu', 'jbs-custom-theme'),
    ]);
}

/**
 * 2. Enqueue Assets
 */
add_action('wp_enqueue_scripts', 'jbs_enqueue_assets');
function jbs_enqueue_assets() {
    // Use filemtime for versioning—it only updates when the file actually changes!
    $theme_ver = filemtime(get_template_directory() . '/assets/css/main.css');

    wp_enqueue_style('slick-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css', [], '1.8.1');
    wp_enqueue_style('jbs-main-style', get_template_directory_uri() . '/assets/css/main.css', [], $theme_ver);

    // Scripts
    wp_enqueue_script('slick-js', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', ['jquery'], '1.8.1', true);
    wp_enqueue_script('jbs-main-js', get_template_directory_uri() . '/assets/js/main.js', ['jquery', 'slick-js'], $theme_ver, true);
}

/**
 * 3. ACF Options Page
 */
if (function_exists('acf_add_options_page')) {
    acf_add_options_page([
        'page_title' => 'Theme Settings',
        'menu_slug'  => 'theme-settings',
        'capability' => 'edit_posts',
        'icon_url'   => 'dashicons-admin-generic', 
        'redirect'   => false,
    ]);
}

/**
 * 4. Register Custom Post Types (Consolidated)
 */
add_action('init', 'jbs_register_custom_post_types');
function jbs_register_custom_post_types() {
    $cpts = [
        'properties'   => ['label' => 'Properties', 'icon' => 'dashicons-admin-home', 'slug' => 'properties'],
        'testimonials' => ['label' => 'Testimonials', 'icon' => 'dashicons-format-quote', 'slug' => 'testimonials'],
        'faq'          => ['label' => 'FAQs', 'icon' => 'dashicons-editor-help', 'slug' => 'faq'],
    ];

    foreach ($cpts as $key => $data) {
        register_post_type($key, [
            'label'        => $data['label'],
            'public'       => true,
            'has_archive'  => true,
            'menu_icon'    => $data['icon'],
            'supports'     => ['title', 'editor', 'thumbnail', 'revisions'],
            'rewrite'      => ['slug' => $data['slug']],
            'show_in_rest' => true,
        ]);
    }
}

/**
 * 5. Dynamic Styles (Optimized)
 */
add_action('wp_head', 'jbs_dynamic_styles', 100); 
function jbs_dynamic_styles() {
    $settings = get_field('global_settings', 'option');
    if (!$settings) return;

    $bg    = $settings['body_background_color'] ?? '';
    $color = $settings['body_text_color'] ?? '';

    if ($bg || $color) : ?>
        <style>
            :root {
                --body-bg: <?php echo esc_attr($bg); ?>;
                --body-color: <?php echo esc_attr($color); ?>;
            }
            <?php if ($bg) echo 'body { background-color: var(--body-bg); }'; ?>
            <?php if ($color) echo 'body { color: var(--body-color); } a { color: var(--body-color); }'; ?>
        </style>
    <?php endif;
}