<?php
/**
 * Plugin Name: WP Social Media Auto Publisher Plugin – LinkedIn & Twitter
 * Plugin URI: https://github.com/reichardcris
 * Description: Automatically publish your WordPress posts to LinkedIn and Twitter based on selected post types. Save time and keep your followers updated the moment content goes live.
 * Version: 1.0.0
 * Author: Reichard Cris Adem
 * Author URI: https://github.com/reichardcris/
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
        echo '<div class="notice notice-error"><p><strong>WP Social Media Publisher Plugin:</strong> ACF Free is required. Install it via Composer or activate it.</p></div>';
        deactivate_plugins(plugin_basename(__FILE__));
    });
    return;
}

// loads the plugin
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';   
}

use WpSocialMediaAutoPublisher\WpSocialMediaAutoPublisher;


add_action('plugins_loaded', [WpSocialMediaAutoPublisher::class, 'init']);

// add_action('plugins_loaded', function() {
//     error_log(print_r(get_post_types(['public' => true], 'names'), true));
// });