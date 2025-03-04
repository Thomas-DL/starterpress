<?php
/**
 * StarterPress functions and definitions.
 *
 *
 * @package WordPress
 * @subpackage StarterPress
 * @since StarterPress 1.0
 */


require_once __DIR__ . '/vendor/autoload.php';

use Theme\Core\Options\Starterpress;
use Theme\Core\Controllers\Controllers;

//** Initialize Timber. **//
Timber\Timber::init();

//** Load Theme Configuration. **//
require_once __DIR__ . '/Theme/Core/Config/ThemeConfiguration.php';

//** Load Theme Options. **//

new Starterpress();

//** Load Theme Controllers. **//

new Controllers();

//** Load Theme Modules. **//
require_once __DIR__ . '/Theme/Core/Modules/modules.php';


function enqueue_comment_reply_script() {
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'enqueue_comment_reply_script');
