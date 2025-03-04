<?php

namespace Theme\Core\Options\Class;

class Fields
{
    private static function get_field_value($field)
    {
        return get_option($field['id'], $field['default'] ?? '');
    }

    public static function text($field)
    {
        $value = self::get_field_value($field);
        return sprintf(
            '<input type="text" id="%1$s" name="%1$s" value="%2$s" class="%3$s" placeholder="%4$s" %5$s>
            <p class="description">%6$s</p>',
            esc_attr($field['id']),
            esc_attr($value),
            esc_attr($field['class'] ?? ''),
            esc_attr($field['placeholder'] ?? ''),
            ($field['required'] ?? false) ? 'required' : '',
            esc_html($field['description'] ?? '')
        );
    }

    public static function textarea($field)
    {
        $value = self::get_field_value($field);
        return sprintf(
            '<textarea id="%1$s" name="%1$s" cols="10" rows="8" class="%2$s" placeholder="%3$s" %4$s>%5$s</textarea>
            <p class="description">%6$s</p>',
            esc_attr($field['id']),
            esc_attr($field['class'] ?? ''),
            esc_attr($field['placeholder'] ?? ''),
            ($field['required'] ?? false) ? 'required' : '',
            esc_html($value),
            esc_html($field['description'] ?? '')
        );
    }

    public static function checkbox($field)
    {
        $value = self::get_field_value($field);
        return sprintf(
            '<input type="checkbox" id="%1$s" name="%1$s" value="1" %2$s>
            <p class="description">%3$s</p>',
            esc_attr($field['id']),
            checked($value, '1', false),
            esc_html($field['description'] ?? '')
        );
    }

    public static function radio($field)
    {
        if (!isset($field['choices']) || !is_array($field['choices'])) {
            return '';
        }

        $value = self::get_field_value($field);
        $output = [];

        foreach ($field['choices'] as $choice_value => $choice_label) {
            $output[] = sprintf(
                '<label><input type="radio" name="%1$s" value="%2$s" %3$s> %4$s</label>',
                esc_attr($field['id']),
                esc_attr($choice_value),
                checked($value, $choice_value, false),
                esc_html($choice_label)
            );
        }

        return implode('<br>', $output);
    }

    public static function media($field)
    {
        $value = self::get_field_value($field);

        // Debugging: Check the value
        error_log('Field value: ' . print_r($value, true));

        // Check if the value is a valid attachment ID
        if ($value && wp_attachment_is_image($value)) {
            $image = wp_get_attachment_image($value, 'thumbnail', false, ['style' => 'max-width: 100%; height: auto;']);
        } else {
            $image = '';
        }

        $button_label = $value ? __('Modifier l\'image', 'starterpress') : __('Choisir une image', 'starterpress');

        return sprintf(
            '<div class="media-field">
                <div class="media-preview">%1$s</div>
                <input type="hidden" id="%2$s" name="%2$s" value="%3$s">
                <button type="button" class="button media-upload-button">%4$s</button>
                <button type="button" class="button media-remove-button" style="%5$s">%6$s</button>
                <p class="description">%7$s</p>
            </div>',
            $image,
            esc_attr($field['id']),
            esc_attr($value),
            esc_html($button_label),
            $value ? '' : 'display: none;',
            __('Supprimer l\'image', 'starterpress'),
            esc_html($field['description'] ?? ''),
        );
    }
}