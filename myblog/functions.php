<?php
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'after_setup_theme', function() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'comment-list', 'comment-form', 'search-form', 'gallery', 'caption' ] );
    add_theme_support( 'automatic-feed-links' );
    register_nav_menus( [
        'primary' => __( 'Primary Menu', 'myblog' ),
    ] );
} );

add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_style( 'myblog-style', get_stylesheet_uri(), [], wp_get_theme()->get( 'Version' ) );
} );

// Sidebar (optional)
add_action( 'widgets_init', function() {
    register_sidebar( [
        'name'          => __( 'Main Sidebar', 'myblog' ),
        'id'            => 'sidebar-1',
        'before_widget' => '<section class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ] );
} );



function mytheme_enqueue_comments_reply() {
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_comments_reply');



function mytheme_register_menus() {
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'mytheme' )
    ) );
}
add_action( 'after_setup_theme', 'mytheme_register_menus' );