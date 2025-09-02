<?php
/**
 * Demo Theme functions and definitions
 *
 * @package Demo_Theme
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function demo_theme_setup() {
    // Add default posts and comments RSS feed links to head.
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title.
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support( 'post-thumbnails' );

    // Set default thumbnail size
    set_post_thumbnail_size( 800, 400, true );

    // Add custom image sizes
    add_image_size( 'demo-theme-featured', 1200, 600, true );
    add_image_size( 'demo-theme-medium', 600, 300, true );

    // This theme uses wp_nav_menu() in one location.
    register_nav_menus( array(
        'menu-1' => esc_html__( 'Primary', 'demo-theme' ),
        'footer-menu' => esc_html__( 'Footer Menu', 'demo-theme' ),
    ) );

    // Switch default core markup for search form, comment form, and comments
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Add theme support for selective refresh for widgets.
    add_theme_support( 'customize-selective-refresh-widgets' );

    // Add support for core custom logo.
    add_theme_support( 'custom-logo', array(
        'height'      => 250,
        'width'       => 250,
        'flex-width'  => true,
        'flex-height' => true,
    ) );

    // Add support for responsive embedded content.
    add_theme_support( 'responsive-embeds' );

    // Add support for editor styles.
    add_theme_support( 'editor-styles' );

    // Add support for wide and full alignment.
    add_theme_support( 'align-wide' );

    // Add support for custom line height.
    add_theme_support( 'custom-line-height' );

    // Add support for experimental link color.
    add_theme_support( 'experimental-link-color' );

    // Add support for custom units.
    add_theme_support( 'custom-units' );
}
add_action( 'after_setup_theme', 'demo_theme_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 */
function demo_theme_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'demo_theme_content_width', 1200 );
}
add_action( 'after_setup_theme', 'demo_theme_content_width', 0 );

/**
 * Register widget areas.
 */
function demo_theme_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'Sidebar', 'demo-theme' ),
        'id'            => 'sidebar-1',
        'description'   => esc_html__( 'Add widgets here.', 'demo-theme' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Widget 1', 'demo-theme' ),
        'id'            => 'footer-1',
        'description'   => esc_html__( 'Add widgets here.', 'demo-theme' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Widget 2', 'demo-theme' ),
        'id'            => 'footer-2',
        'description'   => esc_html__( 'Add widgets here.', 'demo-theme' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Widget 3', 'demo-theme' ),
        'id'            => 'footer-3',
        'description'   => esc_html__( 'Add widgets here.', 'demo-theme' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'demo_theme_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function demo_theme_scripts() {
    wp_enqueue_style( 'demo-theme-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );

    wp_enqueue_script( 'demo-theme-navigation', get_template_directory_uri() . '/js/navigation.js', array(), wp_get_theme()->get( 'Version' ), true );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'demo_theme_scripts' );

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Default menu fallback
 */
function demo_theme_default_menu() {
    echo '<ul id="primary-menu" class="nav-menu">';
    echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . __( 'Home', 'demo-theme' ) . '</a></li>';
    echo '<li><a href="' . esc_url( admin_url( 'nav-menus.php' ) ) . '">' . __( 'Add Menu', 'demo-theme' ) . '</a></li>';
    echo '</ul>';
}

/**
 * Custom excerpt length
 */
function demo_theme_excerpt_length( $length ) {
    return 20;
}
add_filter( 'excerpt_length', 'demo_theme_excerpt_length', 999 );

/**
 * Custom excerpt more
 */
function demo_theme_excerpt_more( $more ) {
    return '...';
}
add_filter( 'excerpt_more', 'demo_theme_excerpt_more' );

/**
 * Add custom body classes
 */
function demo_theme_body_classes( $classes ) {
    // Add class for pages without sidebar
    if ( ! is_active_sidebar( 'sidebar-1' ) ) {
        $classes[] = 'no-sidebar';
    }

    return $classes;
}
add_filter( 'body_class', 'demo_theme_body_classes' );

/**
 * Add theme support for custom colors
 */
function demo_theme_custom_colors() {
    add_theme_support( 'editor-color-palette', array(
        array(
            'name'  => __( 'Primary Blue', 'demo-theme' ),
            'slug'  => 'primary-blue',
            'color' => '#3498db',
        ),
        array(
            'name'  => __( 'Dark Blue', 'demo-theme' ),
            'slug'  => 'dark-blue',
            'color' => '#2c3e50',
        ),
        array(
            'name'  => __( 'Light Gray', 'demo-theme' ),
            'slug'  => 'light-gray',
            'color' => '#f8f9fa',
        ),
        array(
            'name'  => __( 'Dark Gray', 'demo-theme' ),
            'slug'  => 'dark-gray',
            'color' => '#555',
        ),
    ) );
}
add_action( 'after_setup_theme', 'demo_theme_custom_colors' );
