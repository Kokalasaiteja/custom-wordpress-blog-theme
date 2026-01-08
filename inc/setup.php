<?php
/**
 * Theme setup functions
 *
 * @package Custom_Blog_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Sets up theme defaults and registers support for WordPress features.
 */
function custom_blog_theme_setup() {

    // Make theme available for translation
    load_theme_textdomain( 'custom-blog-theme', get_template_directory() . '/languages' );

    // Add default posts and comments RSS feed links to head
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails
    add_theme_support( 'post-thumbnails' );

    // Register primary and footer menus
    register_nav_menus(
        array(
            'primary' => __( 'Primary Menu', 'custom-blog-theme' ),
            'footer'  => __( 'Footer Menu', 'custom-blog-theme' ),
        )
    );

    // Switch default core markup to output valid HTML5
    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
        )
    );

    // Support custom logo
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Excerpt support for pages
    add_post_type_support( 'page', 'excerpt' );

}
add_action( 'after_setup_theme', 'custom_blog_theme_setup' );
