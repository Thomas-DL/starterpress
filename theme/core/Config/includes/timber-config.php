<?php
/**
 * Timber configuration
 *
 * @package WordPress
 * @subpackage Starter_Press
 * @since 1.0
 */

use Theme\Core\Modules\Breadcrumbs\Class\Breadcrumbs;

/**
 * Alias for Timber::render.
 *
 * @param array $paths Paths to templates.
 */
add_filter('timber/locations', function ($paths) {
    $paths['archives'] = [get_template_directory() . '/views/templates/archives',];
    $paths['pages'] = [get_template_directory() . '/views/templates/pages',];
    $paths['components'] = [get_template_directory() . '/views/components',];
    $paths['layouts'] = [get_template_directory() . '/views/layouts',];
    $paths['sections'] = [get_template_directory() . '/views/sections',];
    $paths['posts'] = [get_template_directory() . '/views/templates/posts',];
    $paths['taxonomies'] = [get_template_directory() . '/views/templates/taxonomies',];
    $paths['modules'] = [get_template_directory() . '/theme/core/Modules',];

    return $paths;
});

add_filter('timber/context', 'add_to_context');

/**
 * Global Timber context.
 *
 * @param array $context Global context variables.
 */
function add_to_context($context)
{
    // Menus
    $context['header_menu'] = Timber::get_menu('header_menu');
    $context['footer_menu_col1'] = Timber::get_menu('footer_menu_col1');
    $context['footer_menu_col2'] = Timber::get_menu('footer_menu_col2');
    $context['footer_menu_col3'] = Timber::get_menu('footer_menu_col3');
    $context['footer_menu_col4'] = Timber::get_menu('footer_menu_col4');

    // Breadcumbs
    $breadcrumbs = new Breadcrumbs();
    $context['breadcrumbs'] = $breadcrumbs->get_items();

    // General theme options
    $context['brand_logo'] = get_option('starterpress_brand_logo');
    $context['free_audit_cta_link'] = get_option('starterpress_free_audit_cta_link');
    $context['book_call_cta_link'] = get_option('starterpress_book_call_cta_link');
    $context['boost_marketing_cta_link'] = get_option('starterpress_boost_marketing_cta_link');
    $context['boost_seo_cta_link'] = get_option('starterpress_boost_seo_cta_link');
    $context['newsletter_cta_link'] = get_option('starterpress_newsletter_cta_link');
    // Blog theme options
    $context['blog_is_active'] = get_option('starterpress_blog_active');
    $context['blog_layout'] = get_option('starterpress_blog_layout');
    $context['blog_sidebar'] = get_option('starterpress_blog_sidebar');
    $context['blog_default_thumbnail'] = get_option('starterpress_blog_default_thumbnail');

    // Members theme options
    $context['members_is_active'] = get_option('starterpress_members_active');

    // Newsletter theme options
    $context['newsletter_is_active'] = get_option('starterpress_newsletter_active');

    // Contact theme options
    $context['contact_title'] = get_option('starterpress_contact_form_title');
    $context['contact_description'] = get_option('starterpress_contact_form_description');
    $context['contact_company_address'] = get_option('starterpress_contact_form_company_address');
    $context['contact_company_phone'] = get_option('starterpress_contact_form_company_phone');
    $context['contact_company_email'] = get_option('starterpress_contact_form_company_email');

    // Social links theme options
    $context['social_links'] = [
        [   'name' => 'linkedin',
            'icon' => 'fa-brands fa-linkedin',
            'url' => get_option('starterpress_linkedin_url')
        ],
        [   'name' => 'facebook',
            'icon' => 'fa-brands fa-facebook-f',
            'url' => get_option('starterpress_facebook_url')
        ],
        [   'name' => 'instagram',
            'icon' => 'fa-brands fa-instagram',
            'url' => get_option('starterpress_instagram_url')
        ],
        [   'name' => 'youtube',
            'icon' => 'fa-brands fa-youtube',
            'url' => get_option('starterpress_youtube_url')
        ],
        [   'name' => 'x-twitter',
            'icon' => 'fa-brands fa-x-twitter',
            'url' => get_option('starterpress_x_url')
        ],
    ];



    return $context;
}