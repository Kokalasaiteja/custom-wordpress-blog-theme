<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function custom_blog_theme_enqueue_scripts() {

    wp_enqueue_style(
        'custom-blog-theme-style',
        get_stylesheet_uri(),
        array(),
        '1.0'
    );

    wp_enqueue_style(
        'custom-blog-theme-fonts',
        'https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap',
        array(),
        null
    );

    wp_enqueue_script(
        'custom-blog-theme-main-js',
        get_template_directory_uri() . '/assets/js/main.js',
        array('jquery'),
        '1.0',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'custom_blog_theme_enqueue_scripts' );
