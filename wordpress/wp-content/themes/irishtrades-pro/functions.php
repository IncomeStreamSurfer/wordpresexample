<?php
if (!defined('ABSPATH')) {
    exit;
}

function irishtrades_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support(
        'html5',
        array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script')
    );

    register_nav_menus(
        array(
            'primary' => __('Primary Menu', 'irishtrades-pro'),
            'footer'  => __('Footer Menu', 'irishtrades-pro'),
        )
    );
}
add_action('after_setup_theme', 'irishtrades_theme_setup');

function irishtrades_enqueue_assets() {
    $theme_dir = get_template_directory();

    wp_enqueue_style(
        'irishtrades-fonts',
        'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Source+Serif+4:wght@600;700&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'irishtrades-style',
        get_stylesheet_uri(),
        array('irishtrades-fonts'),
        file_exists($theme_dir . '/style.css') ? filemtime($theme_dir . '/style.css') : null
    );

    wp_enqueue_style(
        'irishtrades-main-style',
        get_template_directory_uri() . '/assets/css/main.css',
        array('irishtrades-style'),
        file_exists($theme_dir . '/assets/css/main.css') ? filemtime($theme_dir . '/assets/css/main.css') : null
    );
}
add_action('wp_enqueue_scripts', 'irishtrades_enqueue_assets');

function irishtrades_menu_fallback() {
    echo '<ul class="primary-menu">';
    echo '<li><a href="' . esc_url(home_url('/')) . '">Home</a></li>';
    echo '<li><a href="' . esc_url(irishtrades_get_page_link('services')) . '">Services</a></li>';
    echo '<li><a href="' . esc_url(irishtrades_get_page_link('locations')) . '">Locations</a></li>';
    echo '<li><a href="' . esc_url(irishtrades_get_page_link('resource-centre')) . '">Resources</a></li>';
    echo '<li><a href="' . esc_url(irishtrades_get_page_link('request-a-quote')) . '">Get a Quote</a></li>';
    echo '</ul>';
}

function irishtrades_get_page_link($slug, $fallback = '#') {
    $page = get_page_by_path($slug);

    if ($page instanceof WP_Post) {
        return get_permalink($page);
    }

    return $fallback;
}

function irishtrades_trim_words($text, $limit = 25) {
    $plain_text = wp_strip_all_tags((string) $text);

    return wp_trim_words($plain_text, $limit, '...');
}

function irishtrades_render_breadcrumbs() {
    if (is_front_page()) {
        return;
    }

    echo '<nav class="breadcrumbs" aria-label="Breadcrumbs">';
    echo '<a href="' . esc_url(home_url('/')) . '">Home</a>';

    if (is_page()) {
        $parents = get_post_ancestors(get_the_ID());
        $parents = array_reverse($parents);

        foreach ($parents as $parent_id) {
            echo '<span>/</span><a href="' . esc_url(get_permalink($parent_id)) . '">' . esc_html(get_the_title($parent_id)) . '</a>';
        }
    }

    if (is_singular()) {
        echo '<span>/</span><span>' . esc_html(get_the_title()) . '</span>';
    } elseif (is_archive()) {
        echo '<span>/</span><span>' . esc_html(post_type_archive_title('', false)) . '</span>';
    }

    echo '</nav>';
}

function irishtrades_add_body_classes($classes) {
    if (is_front_page()) {
        $classes[] = 'is-front-page';
    }

    return $classes;
}
add_filter('body_class', 'irishtrades_add_body_classes');
