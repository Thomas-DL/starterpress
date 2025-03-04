<?php
/**
 * Menus configuration
 *
 * @package WordPress
 * @subpackage Starter_Press
 * @since 1.0
 */

add_action('after_setup_theme', function () {
    register_nav_menus([
        'header_menu' => 'Menu de l\'en-tête',
        'footer_menu_col1' => 'Menu du pied de page colonne 1',
        'footer_menu_col2' => 'Menu du pied de page colonne 2',
        'footer_menu_col3' => 'Menu du pied de page colonne 3',
        'footer_menu_col4' => 'Menu du pied de page colonne 4',
    ]);
});

add_filter('wp_nav_menu_item_custom_fields', function ($item_id, $item, $depth, $args) {
    $description = get_post_meta($item_id, '_description', true);
    $icon = get_post_meta($item_id, '_icon', true);
    ?>
    <p class="description description-wide">
        <label for="edit-menu-item-custom-<?php echo $item_id; ?>">
            <?php _e('Description', 'textdomain'); ?>
            <input type="text" id="edit-menu-item-custom-<?php echo $item_id; ?>"
                   class="widefat code edit-menu-item-custom"
                   name="menu-item-custom[<?php echo $item_id; ?>]"
                   value="<?php echo esc_attr($description); ?>">
        </label>
    </p>
    <p class="description description-wide">
        <label for="edit-menu-item-icon-<?php echo $item_id; ?>">
            <?php _e('Icon', 'textdomain'); ?>
            <input type="text" id="edit-menu-item-icon-<?php echo $item_id; ?>"
                   class="widefat code edit-menu-item-icon"
                   name="menu-item-icon[<?php echo $item_id; ?>]"
                   value="<?php echo esc_attr($icon); ?>">
        </label>
    <?php
}, 10, 4);

add_action('wp_update_nav_menu_item', function ($menu_id, $menu_item_db_id, $args) {
    // Vérification et sauvegarde du champ "Description"
    if (isset($_POST['menu-item-custom'][$menu_item_db_id])) {
        update_post_meta($menu_item_db_id, '_description', sanitize_text_field($_POST['menu-item-custom'][$menu_item_db_id]));
    } else {
        delete_post_meta($menu_item_db_id, '_description');
    }

    // Vérification et sauvegarde du champ "Icon"
    if (isset($_POST['menu-item-icon'][$menu_item_db_id])) {
        update_post_meta($menu_item_db_id, '_icon', sanitize_text_field($_POST['menu-item-icon'][$menu_item_db_id]));
    } else {
        delete_post_meta($menu_item_db_id, '_icon');
    }
}, 10, 3);
