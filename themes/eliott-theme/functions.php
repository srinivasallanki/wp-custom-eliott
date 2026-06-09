<?php
function my_theme_enqueue_styles() {
    // Enqueue the compiled Tailwind stylesheet
    wp_enqueue_style(
        'tailwind-styles', 
        get_template_directory_uri() . '/dist/output.css', 
        array(), 
        '1.0.0'
    );
}
add_action('wp_enqueue_scripts', 'my_theme_enqueue_styles');


function my_custom_theme_setup() {
    // Enable featured images for posts and pages
    add_theme_support( 'post-thumbnails' ); 
    // Enable Page Title Tag for posts and pages
    add_theme_support( 'title-tag' ); 
    // Registering Menus
    register_nav_menu('frontPageMenu','Front Page Menu');
    register_nav_menu('otherPagesMenu','Other Pages Menu');
}
add_action( 'after_setup_theme', 'my_custom_theme_setup' );