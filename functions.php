<?php
if (!defined('ABSPATH')) {
    exit;
}

function sakamoto_test_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
}
add_action('after_setup_theme', 'sakamoto_test_theme_setup');

function sakamoto_test_register_post_types() {
    register_post_type('case', array(
        'labels' => array(
            'name' => 'Case',
            'singular_name' => 'Case',
        ),
        'public' => true,
        'has_archive' => 'cases',
        'rewrite' => array('slug' => 'cases'),
        'menu_position' => 5,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'sakamoto_test_register_post_types');

function sakamoto_test_enqueue_assets() {
    wp_enqueue_style('sakamoto-google-fonts', 'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;600;700&family=Roboto:wght@400;600;700&display=swap', array(), null);
    wp_enqueue_style('sakamoto-main-style', get_template_directory_uri() . '/assets/css/styles.css', array('sakamoto-google-fonts'), filemtime(get_template_directory() . '/assets/css/styles.css'));

    if (is_page('products')) {
        wp_enqueue_style('sakamoto-products-style', get_template_directory_uri() . '/assets/css/products.css', array('sakamoto-main-style'), filemtime(get_template_directory() . '/assets/css/products.css'));
    }
    if (is_page('works')) {
        wp_enqueue_style('sakamoto-works-style', get_template_directory_uri() . '/assets/css/works.css', array('sakamoto-main-style'), filemtime(get_template_directory() . '/assets/css/works.css'));
    }
    if (is_page('strengths')) {
        wp_enqueue_style('sakamoto-strengths-style', get_template_directory_uri() . '/assets/css/strengths.css', array('sakamoto-main-style'), filemtime(get_template_directory() . '/assets/css/strengths.css'));
    }
    if (is_page('about')) {
        wp_enqueue_style('sakamoto-about-style', get_template_directory_uri() . '/assets/css/about.css', array(), filemtime(get_template_directory() . '/assets/css/about.css'));
    }
    if (is_page('contact')) {
        wp_enqueue_style('sakamoto-contact-style', get_template_directory_uri() . '/assets/css/contact.css', array('sakamoto-main-style'), filemtime(get_template_directory() . '/assets/css/contact.css'));
    }
    if (is_page('recruitment')) {
        wp_enqueue_style('sakamoto-recruitment-style', get_template_directory_uri() . '/assets/css/recruitment.css', array('sakamoto-main-style'), filemtime(get_template_directory() . '/assets/css/recruitment.css'));
    }
    if (is_page('sentakun')) {
        wp_enqueue_style('sakamoto-sentakun-style', get_template_directory_uri() . '/assets/css/sentakun.css', array('sakamoto-main-style'), filemtime(get_template_directory() . '/assets/css/sentakun.css'));
    }
    if (is_page('news') || is_home() || is_archive() || is_singular('post') || is_post_type_archive('case')) {
        wp_enqueue_style('sakamoto-news-style', get_template_directory_uri() . '/assets/css/news.css', array('sakamoto-main-style'), filemtime(get_template_directory() . '/assets/css/news.css'));
    }
    if (is_post_type_archive('case')) {
        wp_enqueue_style('sakamoto-cases-style', get_template_directory_uri() . '/assets/css/cases.css', array('sakamoto-news-style'), filemtime(get_template_directory() . '/assets/css/cases.css'));
    }
    if (is_singular('post')) {
        wp_enqueue_style('sakamoto-news-single-style', get_template_directory_uri() . '/assets/css/news-single.css', array('sakamoto-main-style'), filemtime(get_template_directory() . '/assets/css/news-single.css'));
    }
    if (is_singular('case')) {
        wp_enqueue_style('sakamoto-case-single-style', get_template_directory_uri() . '/assets/css/case-single.css', array('sakamoto-main-style'), filemtime(get_template_directory() . '/assets/css/case-single.css'));
        wp_enqueue_style('sakamoto-news-single-style', get_template_directory_uri() . '/assets/css/news-single.css', array('sakamoto-main-style'), filemtime(get_template_directory() . '/assets/css/news-single.css'));
    }

    wp_enqueue_script('sakamoto-theme-script', get_template_directory_uri() . '/assets/js/theme.js', array(), filemtime(get_template_directory() . '/assets/js/theme.js'), true);
}
add_action('wp_enqueue_scripts', 'sakamoto_test_enqueue_assets');

function sakamoto_test_body_classes($classes) {
    if (is_page('news') || is_home()) {
        $classes[] = 'page-news';
    }
    if (is_post_type_archive('case')) {
        $classes[] = 'page-cases';
    }
    if (is_singular('post')) {
        $classes[] = 'page-news-single';
    }
    if (is_singular('case')) {
        $classes[] = 'page-case-single';
    }
    return $classes;
}
add_filter('body_class', 'sakamoto_test_body_classes');

function sakamoto_test_asset($path) {
    return esc_url(get_template_directory_uri() . '/assets/' . ltrim($path, '/'));
}

function sakamoto_test_page_url($slug = '') {
    if ($slug === '' || $slug === 'index') {
        return esc_url(home_url('/'));
    }
    return esc_url(home_url('/' . trim($slug, '/') . '/'));
}

function sakamoto_test_get_static_main($file) {
    $path = get_template_directory() . '/static-html/' . basename($file);
    if (!file_exists($path)) {
        return '';
    }

    $html = file_get_contents($path);
    if ($html === false) {
        return '';
    }

    if (!preg_match('/<main[\s\S]*?<\/main>/i', $html, $matches)) {
        return '';
    }

    return $matches[0];
}

function sakamoto_test_transform_static_html($html) {
    if (empty($html)) {
        return '';
    }

    $replacements = array(
        'href="index.html"' => 'href="' . sakamoto_test_page_url('') . '"',
        'href="about.html"' => 'href="' . sakamoto_test_page_url('about') . '"',
        'href="products.html"' => 'href="' . sakamoto_test_page_url('products') . '"',
        'href="strengths.html"' => 'href="' . sakamoto_test_page_url('strengths') . '"',
        'href="works.html"' => 'href="' . sakamoto_test_page_url('works') . '"',
        'href="recruitment.html"' => 'href="' . sakamoto_test_page_url('recruitment') . '"',
        'href="contact.html"' => 'href="' . sakamoto_test_page_url('contact') . '"',
        'href="sentakun.html"' => 'href="' . sakamoto_test_page_url('sentakun') . '"',
        'href="news.html"' => 'href="' . sakamoto_test_page_url('news') . '"',
        'href="cases.html"' => 'href="' . esc_url(get_post_type_archive_link('case')) . '"',
        'href="news-single.html"' => 'href="' . sakamoto_test_page_url('news') . '"',
        'href="case-single.html"' => 'href="' . esc_url(get_post_type_archive_link('case')) . '"',
        'src="img/' => 'src="' . sakamoto_test_asset('img/') ,
        'srcset="
                    img/' => 'srcset="
                    ' . sakamoto_test_asset('img/'),
        'srcset="img/' => 'srcset="' . sakamoto_test_asset('img/'),
    );

    return strtr($html, $replacements);
}
