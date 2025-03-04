<?php

function starterpress_stylesheets() {
    $theme_version = wp_get_theme()->get( 'Version' );

    /**
     * Enqueues main stylesheet.
     *
     * @since 1.0
     *
     * @return void
     */
    wp_enqueue_style( 'starterpress-styles', get_template_directory_uri() . '/Theme/Resources/dist/css/style.min.css',
    array(),
    $theme_version );

    /**
     * Enqueues TailwindCSS stylesheet.
     *
     * @since 1.0
     *
     * @return void
     */
    wp_enqueue_style( 'starterpress-tailwind', get_template_directory_uri() . '/Theme/Resources/css/tailwind-output.css',
    array(),
    $theme_version );

    /**
     * Enqueues Fontawesome stylesheet.
     *
     * @since 1.0
     *
     * @return void
     */
    wp_enqueue_style( 'starterpress-fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/fontawesome.min.css',
    array(),
    '6.7.2' );

    /**
     * Enqueues Fontawesome stylesheet.
     *
     * @since 1.0
     *
     * @return void
     */
    wp_enqueue_style( 'starterpress-fontawesome-solid', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/solid.min.css',
    array(),
    '6.7.2' );

    /**
     * Enqueues Fontawesome stylesheet.
     *
     * @since 1.0
     *
     * @return void
     */
    wp_enqueue_style( 'starterpress-fontawesome-brand', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/brands.min.css',
    array(),
    '6.7.2' );

    /**
     * Enqueues AOS stylesheet.
     *
     * @since 1.0
     *
     * @return void
     */
    wp_enqueue_style( 'starterpress-aos', 'https://unpkg.com/aos@2.3.1/dist/aos.css',
    array(),
    '2.3.1' );
}
add_action( 'wp_enqueue_scripts', 'starterpress_stylesheets' );
add_action( 'login_head', 'starterpress_stylesheets' );