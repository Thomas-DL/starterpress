<?php

namespace Theme\Core\Options\Class;

class OptionsFields
{
    private $option_name;
    private $fields;

    public function __construct($option_name)
    {
        $this->option_name = $option_name;
        $this->fields = $this->load_fields();

        // Important : ajouter cette ligne pour s'assurer que l'initialisation
        // se fait au bon moment
        add_action('admin_init', [$this, 'theme_options_fields']);
    }

    private function load_fields()
    {
        $json = file_get_contents(get_template_directory() . '/theme/core/Options/json/options-fields.json');
        return json_decode($json, true);
    }

    public function theme_options_fields()
    {
        if (!$this->fields || json_last_error() !== JSON_ERROR_NONE) {
            return;
        }

        foreach ($this->fields as $page => $options) {
            if (!is_array($options)) {
                error_log("Options invalides pour la page : " . $page);
                continue;
            }

            // Enregistrer les options pour cette page
            register_setting(
                $page, // Le groupe d'options
                $page  // Le nom de l'option
            );

            // Ajouter une section
            add_settings_section(
                $page . '_section',
                '',
                '__return_false',
                $page
            );

            // Ajouter les champs
            foreach ($options as $field) {
                add_settings_field(
                    $field['id'],
                    $field['title'],
                    [$this, 'render_field'],
                    $page,
                    $page . '_section',
                    $field
                );

                // Important : enregistrer chaque option individuellement
                register_setting($page, $field['id']);
            }
        }
    }

    public function render_field($field)
    {
        $method = $field['type'];
        if (method_exists(Fields::class, $method)) {
            echo Fields::$method($field);
        }
    }

    public function sanitize_options($input)
    {
        if (!is_array($input)) {
            return [];
        }

        $sanitized_input = [];

        foreach ($input as $key => $value) {
            if (is_array($value)) {
                $sanitized_input[$key] = map_deep($value, 'sanitize_text_field');
            } else {
                $sanitized_input[$key] = sanitize_text_field($value);
            }
        }

        return $sanitized_input;
    }
}