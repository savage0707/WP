<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package Demo_Theme
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function demo_theme_body_classes( $classes ) {
    // Adds a class of hfeed to non-singular pages.
    if ( ! is_singular() ) {
        $classes[] = 'hfeed';
    }

    // Adds a class of no-sidebar when there is no sidebar present.
    if ( ! is_active_sidebar( 'sidebar-1' ) ) {
        $classes[] = 'no-sidebar';
    }

    return $classes;
}
add_filter( 'body_class', 'demo_theme_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function demo_theme_pingback_header() {
    if ( is_singular() && pings_open() ) {
        printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
    }
}
add_action( 'wp_head', 'demo_theme_pingback_header' );

/**
 * Custom search form
 */
function demo_theme_search_form( $form ) {
    $form = '<form role="search" method="get" id="searchform" class="searchform" action="' . home_url( '/' ) . '" >
    <div>
        <label class="screen-reader-text" for="s">' . __( 'Search for:', 'demo-theme' ) . '</label>
        <input type="text" value="' . get_search_query() . '" name="s" id="s" placeholder="' . __( 'Search...', 'demo-theme' ) . '" />
        <input type="submit" id="searchsubmit" value="'. esc_attr__( 'Search', 'demo-theme' ) .'" />
    </div>
    </form>';

    return $form;
}
add_filter( 'get_search_form', 'demo_theme_search_form' );

/**
 * Add custom CSS for admin
 */
function demo_theme_admin_styles() {
    echo '<style>
        .wp-admin #wpbody-content .metabox-holder { padding-top: 20px; }
    </style>';
}
add_action( 'admin_head', 'demo_theme_admin_styles' );

/**
 * Remove unnecessary WordPress features
 */
function demo_theme_cleanup() {
    // Remove WordPress version from head
    remove_action( 'wp_head', 'wp_generator' );
    
    // Remove RSD link
    remove_action( 'wp_head', 'rsd_link' );
    
    // Remove wlwmanifest link
    remove_action( 'wp_head', 'wlwmanifest_link' );
    
    // Remove shortlink
    remove_action( 'wp_head', 'wp_shortlink_wp_head' );
}
add_action( 'init', 'demo_theme_cleanup' );

/**
 * Add security headers
 */
function demo_theme_security_headers() {
    if ( ! is_admin() ) {
        header( 'X-Content-Type-Options: nosniff' );
        header( 'X-Frame-Options: SAMEORIGIN' );
        header( 'X-XSS-Protection: 1; mode=block' );
    }
}
add_action( 'send_headers', 'demo_theme_security_headers' );

/**
 * Customize the login page
 */
function demo_theme_login_styles() {
    wp_enqueue_style( 'demo-theme-login', get_template_directory_uri() . '/css/login.css' );
}
add_action( 'login_enqueue_scripts', 'demo_theme_login_styles' );

/**
 * Change login logo URL
 */
function demo_theme_login_logo_url() {
    return home_url();
}
add_filter( 'login_headerurl', 'demo_theme_login_logo_url' );

/**
 * Change login logo title
 */
function demo_theme_login_logo_title() {
    return get_bloginfo( 'name' );
}
add_filter( 'login_headertitle', 'demo_theme_login_logo_title' );
