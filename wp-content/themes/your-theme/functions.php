<?php
/**
 * Golmee Store Theme Functions
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme setup
 */
function golmee_theme_setup() {
    // Add theme support
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('custom-logo');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));

    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'golmee'),
        'footer' => __('Footer Menu', 'golmee'),
    ));
}
add_action('after_setup_theme', 'golmee_theme_setup');

/**
 * Enqueue scripts and styles
 */
function golmee_enqueue_assets() {
    // Enqueue React build files (update paths based on your build output)
    wp_enqueue_style('golmee-main-css', get_template_directory_uri() . '/assets/index.css', array(), '1.0.0');
    wp_enqueue_script('golmee-main-js', get_template_directory_uri() . '/assets/index.js', array(), '1.0.0', true);

    // Localize script for WordPress data
    wp_localize_script('golmee-main-js', 'golmeeData', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'restUrl' => rest_url('wp/v2/'),
        'nonce' => wp_create_nonce('wp_rest'),
        'siteUrl' => home_url(),
    ));
}
add_action('wp_enqueue_scripts', 'golmee_enqueue_assets');

/**
 * Add CORS headers for REST API
 */
function golmee_add_cors_headers() {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
}
add_action('rest_api_init', 'golmee_add_cors_headers');

/**
 * Register widget areas
 */
function golmee_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar', 'golmee'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here.', 'golmee'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));
}
add_action('widgets_init', 'golmee_widgets_init');

/**
 * Custom post types for products
 */
function golmee_register_post_types() {
    register_post_type('product', array(
        'labels' => array(
            'name' => 'Products',
            'singular_name' => 'Product',
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'golmee_register_post_types');

/**
 * Add custom fields to REST API
 */
function golmee_add_custom_fields_to_rest() {
    register_rest_field('product', 'price', array(
        'get_callback' => function($post) {
            return get_post_meta($post['id'], 'price', true);
        },
        'update_callback' => function($value, $post) {
            return update_post_meta($post->ID, 'price', $value);
        },
        'schema' => array(
            'description' => 'Product price',
            'type' => 'string',
        ),
    ));
}
add_action('rest_api_init', 'golmee_add_custom_fields_to_rest');