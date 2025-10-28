<?php
/**
 * DeveloperPortfolio functions and definitions
 *
 * @package DeveloperPortfolio
 */

if ( ! function_exists( 'developerportfolio_setup' ) ) :
function developerportfolio_setup() {
    // Make theme available for translation
    load_theme_textdomain( 'developerportfolio', get_template_directory() . '/languages' );

    // Let WordPress manage the document title
    add_theme_support( 'title-tag' );

    // Post thumbnails
    add_theme_support( 'post-thumbnails' );
    set_post_thumbnail_size( 1200, 675, true );

    // Custom logo
    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 180,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // HTML5 support
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );

    // Register menus
    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'developerportfolio' ),
        'footer'  => esc_html__( 'Footer Menu', 'developerportfolio' ),
    ) );
}
endif;
add_action( 'after_setup_theme', 'developerportfolio_setup' );

/**
 * Enqueue scripts and styles
 */
function developerportfolio_enqueue_scripts() {
    wp_enqueue_style( 'developerportfolio-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
    wp_enqueue_script( 'developerportfolio-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true );
    // Localize script for Ajax or data
    wp_localize_script( 'developerportfolio-main', 'developerportfolioData', array(
        'ajax_url' => admin_url( 'admin-ajax.php' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'developerportfolio_enqueue_scripts' );

/**
 * Register widget areas
 */
function developerportfolio_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'Sidebar', 'developerportfolio' ),
        'id'            => 'sidebar-1',
        'description'   => esc_html__( 'Add widgets here.', 'developerportfolio' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'developerportfolio_widgets_init' );

/**
 * Add editor styles
 */
function developerportfolio_add_editor_styles() {
    add_editor_style( 'assets/css/editor-style.css' );
}
add_action( 'admin_init', 'developerportfolio_add_editor_styles' );

/**
 * Require additional files (example)
 */
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/extras.php';
