<?php
/**
 * Script configuration
 *
 * @package WordPress
 * @subpackage Starter_Press
 * @since 1.0
 */

function starterpress_script() {
    $theme_version = wp_get_theme()->get( 'Version' );

    /**
     * Enqueues main script.
     *
     * @since 1.0
     *
     * @return void
     */
    wp_enqueue_script( 'starterpress-alpinejs', get_template_directory_uri() . '/theme/resources/dist/js/script.js',
    array(),
    $theme_version,
    true );

    /**
     * Enqueues AOS script.
     *
     * @since 1.0
     *
     * @return void
     */
    wp_enqueue_script( 'starterpress-aos', 'https://unpkg.com/aos@2.3.1/dist/aos.js',
    array(),
    '2.3.1',
    true );

    /**
     * Enqueues AOS init script.
     *
     * @since 1.0
     *
     * @return void
     */
    wp_enqueue_script( 'starterpress-aos-init', get_template_directory_uri() . '/theme/resources/js/aos.js',
    array(),
    $theme_version,
    true );
}
add_action( 'wp_enqueue_scripts', 'starterpress_script' );

function starterpress_admin_scripts() {
    wp_enqueue_media();
    wp_enqueue_script('option-media', get_template_directory_uri() . '/theme/resources/js/option-media.js', ['jquery'], null, true);
}
add_action('admin_enqueue_scripts', 'starterpress_admin_scripts');