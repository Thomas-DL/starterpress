<?php
/**
 * Templates configuration
 *
 * @package WordPress
 * @subpackage Starter_Press
 * @since 1.0
 */

add_filter('theme_page_templates', function ($post_templates, $theme) {
    // Ajouter les templates personnalisés
    $post_templates['theme/templates/pages/contact.php'] = 'Contact';
    $post_templates['theme/templates/pages/gui.php'] = 'GUI';
    return $post_templates;
}, 10, 2);

add_filter('template_include', function ($template) {
    // Vérifie si un template personnalisé est utilisé
    $custom_template = get_page_template_slug();
    if ($custom_template && file_exists(get_template_directory() . '/' . $custom_template)) {
        return get_template_directory() . '/' . $custom_template;
    }
    return $template;
});
