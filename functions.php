<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require get_template_directory() . '/inc/setup.php';
require get_template_directory() . '/inc/enqueue.php';
require get_template_directory() . '/inc/customizer.php';

function custom_blog_theme_widgets_init() {
    register_sidebar(
        array(
            'name'          => __( 'Sidebar', 'custom-blog-theme' ),
            'id'            => 'sidebar-1',
            'description'   => __( 'Add widgets here.', 'custom-blog-theme' ),
            'before_widget' => '<section class="widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        )
    );
}
add_action( 'widgets_init', 'custom_blog_theme_widgets_init' );
