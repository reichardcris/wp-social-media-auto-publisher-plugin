<?php
/**
 * Plugin Name: Redsky Social Media Publisher Plugin – LinkedIn & Twitter
 * Plugin URI: https://redskydigital.com//auto-social-publisher
 * Description: Automatically publish your WordPress posts to LinkedIn and Twitter based on selected post types. Save time and keep your followers updated the moment content goes live.
 * Version: 1.0.0
 * Author: Redsky Digital
 * Author URI: https://redskydigital.com/
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: auto-social-publisher
 * Domain Path: /languages
 */

register_activation_hook(__FILE__, function() {
    if (!class_exists('ACF')) {
        deactivate_plugins(plugin_basename(__FILE__)); // Deactivate self
        wp_die(
            'This plugin requires <strong>Advanced Custom Fields (Free or Pro)</strong> to be installed and activated.',
            'Plugin dependency check',
            array('back_link' => true)
        );
    }
});

// Deactivate itself if ACF is not activate or installed
if (!class_exists('ACF')) {
    add_action('admin_notices', function () {
        echo '<div class="notice notice-error"><p><strong>Redsky Social Media Publisher Plugin:</strong> ACF Free is required. Install it via Composer or activate it.</p></div>';
        deactivate_plugins(plugin_basename(__FILE__));
    });
    return;
}

// loads the plugin
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';   
}

use RedskySocialPublisher\RedskySocialPublisher;


add_action('plugins_loaded', [RedskySocialPublisher::class, 'init']);

// add_action('plugins_loaded', function() {
//     error_log(print_r(get_post_types(['public' => true], 'names'), true));
// });