<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function custom_blog_theme_customize_register( $wp_customize ) {

    $wp_customize->add_section( 'custom_blog_theme_header_section', array(
        'title'    => __( 'Header Settings', 'custom-blog-theme' ),
        'priority' => 30,
    ) );

    $wp_customize->add_setting( 'header_background_color', array(
        'default'   => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );

    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'header_background_color_control',
            array(
                'label'    => __( 'Header Background Color', 'custom-blog-theme' ),
                'section'  => 'custom_blog_theme_header_section',
                'settings' => 'header_background_color',
            )
        )
    );

    $wp_customize->add_setting( 'footer_text', array(
        'default'           => '© ' . date('Y') . ' Custom Blog Theme. All rights reserved.',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'footer_text_control', array(
        'label'    => __( 'Footer Text', 'custom-blog-theme' ),
        'section'  => 'custom_blog_theme_header_section',
        'settings' => 'footer_text',
        'type'     => 'text',
    ) );

}
add_action( 'customize_register', 'custom_blog_theme_customize_register' );

function custom_blog_theme_customize_css() {
    ?>
    <style type="text/css">
        header.site-header {
            background-color: <?php echo get_theme_mod( 'header_background_color', '#ffffff' ); ?>;
        }
    </style>
    <?php
}
add_action( 'wp_head', 'custom_blog_theme_customize_css' );
