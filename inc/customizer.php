<?php
/**
 * Demo Theme Customizer
 *
 * @package Demo_Theme
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function demo_theme_customize_register( $wp_customize ) {
    $wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
    $wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
    $wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

    if ( isset( $wp_customize->selective_refresh ) ) {
        $wp_customize->selective_refresh->add_partial( 'blogname', array(
            'selector'        => '.site-title a',
            'render_callback' => 'demo_theme_customize_partial_blogname',
        ) );
        $wp_customize->selective_refresh->add_partial( 'blogdescription', array(
            'selector'        => '.site-description',
            'render_callback' => 'demo_theme_customize_partial_blogdescription',
        ) );
    }

    // Add Demo Theme Options Panel
    $wp_customize->add_panel( 'demo_theme_options', array(
        'title'    => __( 'Demo Theme Options', 'demo-theme' ),
        'priority' => 130,
    ) );

    // Add Color Scheme Section
    $wp_customize->add_section( 'demo_theme_colors', array(
        'title'    => __( 'Color Scheme', 'demo-theme' ),
        'panel'    => 'demo_theme_options',
        'priority' => 10,
    ) );

    // Primary Color
    $wp_customize->add_setting( 'demo_theme_primary_color', array(
        'default'           => '#3498db',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'demo_theme_primary_color', array(
        'label'    => __( 'Primary Color', 'demo-theme' ),
        'section'  => 'demo_theme_colors',
        'settings' => 'demo_theme_primary_color',
    ) ) );

    // Secondary Color
    $wp_customize->add_setting( 'demo_theme_secondary_color', array(
        'default'           => '#2c3e50',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'demo_theme_secondary_color', array(
        'label'    => __( 'Secondary Color', 'demo-theme' ),
        'section'  => 'demo_theme_colors',
        'settings' => 'demo_theme_secondary_color',
    ) ) );

    // Add Layout Section
    $wp_customize->add_section( 'demo_theme_layout', array(
        'title'    => __( 'Layout Options', 'demo-theme' ),
        'panel'    => 'demo_theme_options',
        'priority' => 20,
    ) );

    // Container Width
    $wp_customize->add_setting( 'demo_theme_container_width', array(
        'default'           => '1200',
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'demo_theme_container_width', array(
        'label'       => __( 'Container Width (px)', 'demo-theme' ),
        'section'     => 'demo_theme_layout',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 800,
            'max'  => 1600,
            'step' => 50,
        ),
    ) );

    // Show/Hide Sidebar
    $wp_customize->add_setting( 'demo_theme_show_sidebar', array(
        'default'           => true,
        'sanitize_callback' => 'demo_theme_sanitize_checkbox',
    ) );

    $wp_customize->add_control( 'demo_theme_show_sidebar', array(
        'label'   => __( 'Show Sidebar', 'demo-theme' ),
        'section' => 'demo_theme_layout',
        'type'    => 'checkbox',
    ) );

    // Add Footer Section
    $wp_customize->add_section( 'demo_theme_footer', array(
        'title'    => __( 'Footer Options', 'demo-theme' ),
        'panel'    => 'demo_theme_options',
        'priority' => 30,
    ) );

    // Footer Text
    $wp_customize->add_setting( 'demo_theme_footer_text', array(
        'default'           => __( '&copy; 2024 Your Website. All rights reserved.', 'demo-theme' ),
        'sanitize_callback' => 'wp_kses_post',
    ) );

    $wp_customize->add_control( 'demo_theme_footer_text', array(
        'label'   => __( 'Footer Text', 'demo-theme' ),
        'section' => 'demo_theme_footer',
        'type'    => 'textarea',
    ) );
}
add_action( 'customize_register', 'demo_theme_customize_register' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function demo_theme_customize_partial_blogname() {
    bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function demo_theme_customize_partial_blogdescription() {
    bloginfo( 'description' );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function demo_theme_customize_preview_js() {
    wp_enqueue_script( 'demo-theme-customizer', get_template_directory_uri() . '/js/customizer.js', array( 'customize-preview' ), wp_get_theme()->get( 'Version' ), true );
}
add_action( 'customize_preview_init', 'demo_theme_customize_preview_js' );

/**
 * Sanitize checkbox
 */
function demo_theme_sanitize_checkbox( $checked ) {
    return ( ( isset( $checked ) && true == $checked ) ? true : false );
}

/**
 * Output custom CSS based on customizer settings
 */
function demo_theme_custom_css() {
    $primary_color = get_theme_mod( 'demo_theme_primary_color', '#3498db' );
    $secondary_color = get_theme_mod( 'demo_theme_secondary_color', '#2c3e50' );
    $container_width = get_theme_mod( 'demo_theme_container_width', '1200' );
    
    $css = "
        :root {
            --primary-color: {$primary_color};
            --secondary-color: {$secondary_color};
        }
        
        .container {
            max-width: {$container_width}px;
        }
        
        .site-title:hover,
        .main-navigation a:hover,
        .read-more:hover,
        .widget a:hover,
        .footer-widget a:hover {
            color: {$primary_color};
        }
        
        .read-more {
            background-color: {$primary_color};
        }
        
        .read-more:hover {
            background-color: {$secondary_color};
        }
        
        .widget-title {
            border-bottom-color: {$primary_color};
        }
        
        .footer-widget h3 {
            color: {$primary_color};
        }
    ";
    
    wp_add_inline_style( 'demo-theme-style', $css );
}
add_action( 'wp_enqueue_scripts', 'demo_theme_custom_css' );
