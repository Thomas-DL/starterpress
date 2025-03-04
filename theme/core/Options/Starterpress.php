<?php

namespace Theme\Core\Options;

use Timber\Timber;
use Theme\Core\Options\Class\Options;
use Theme\Core\Options\Class\OptionsFields;

class Starterpress extends Options
{
  private const OPTION_NAME = 'starterpress_theme_options';
  private $fields;

  /**
   * Enregistre les hooks WordPress
   *
   * @return void
   */
  protected function register_hooks()
  {
    $this->fields = new OptionsFields(self::OPTION_NAME);
    add_action('admin_menu', [$this, 'starterpress_admin_panel']);
  }

  /**
   * Configure le panneau d'administration
   *
   * @return void
   */
  public function starterpress_admin_panel()
  {
    try {
      add_menu_page(
        'StarterPress',
        'StarterPress',
        'manage_options',
        'starterpress-general',
        [$this, 'render_option_page'],
        'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNTYiIGhlaWdodD0iNjkiIHZpZXdCb3g9IjAgMCA1NiA2OSIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTU2IDM1LjkwODlWNDUuMzQzOEM0My4xMzI0IDQ1LjM0MzggMzIuNjY2NyA1NS45MjY1IDMyLjY2NjcgNjguOTMwOFY2OUgyMy4zMzMzVjY4LjkzMDhDMjMuMzMzMyA1NS45MjY1IDEyLjg2NzYgNDUuMzQzOCAwIDQ1LjM0MzhWMzUuOTA4OUM5LjEzNDIyIDM1LjkwODkgMTcuNDAzNiAzOS43MTc1IDIzLjMzMzMgNDUuODQ2OVYwSDMyLjY2NjdWNDUuODQ2OUMzOC41OTY0IDM5LjcxNzUgNDYuODY1OCAzNS45MDg5IDU2IDM1LjkwODlaIiBmaWxsPSIjQTdBQUFEIi8+Cjwvc3ZnPgo=',
        75
      );
    foreach ($this->options as $option) {
        if (!isset($option['parent_slug'], $option['page_title'], $option['menu_title'])) {
            throw new \InvalidArgumentException('Missing required option parameters');
        }
        add_submenu_page(
            $option['parent_slug'],
            $option['page_title'],
            $option['menu_title'],
            $option['capability'] ?? 'manage_options',
            $option['menu_slug'],
            [$this, 'render_option_page']
        );
    }
    } catch (\Exception $e) {
        error_log('Starterpress admin panel error: ' . $e->getMessage());
        // Gérer l'erreur de manière appropriée
    }
  }

  private function get_template_path($menu_slug) {
    $template = 'templates/pages/options/' . $menu_slug . '.twig';
    $full_path = get_template_directory() . '/views/' . $template;

    return [
        'template' => $template,
        'exists' => file_exists($full_path)
    ];
  }

  public function render_option_page() {

    if (!current_user_can('manage_options')) {
        wp_die(__('You do not have sufficient permissions to access this page.'));
    }

    $screen = get_current_screen();
    $menu_slug = $screen->base;

    if (strpos($menu_slug, 'starterpress_page_') !== false) {
        $menu_slug = str_replace('starterpress_page_', '', $menu_slug);
    } elseif (strpos($menu_slug, 'toplevel_page_') !== false) {
        $menu_slug = str_replace('toplevel_page_', '', $menu_slug);
    }

    $template_info = $this->get_template_path($menu_slug);

    if ($template_info['exists']) {
        $context = Timber::context();
        $context['nonce'] = wp_nonce_field('starterpress_options_nonce', 'starterpress_nonce', true, false);
        $context['theme_options_fields'] = $this->fields->theme_options_fields();
        Timber::render($template_info['template'], $context);
    } else {
        wp_die(sprintf(
            __('Template not found: %s', 'starterpress'),
            esc_html($template_info['template'])
        ));
    }
  }

}