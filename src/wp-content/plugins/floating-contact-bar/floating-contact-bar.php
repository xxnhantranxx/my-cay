<?php
/**
 * Plugin Name: Floating Contact Bar
 * Description: Nút liên hệ nổi đa kênh (Messenger, Zalo, Hotline, Bản đồ) cho Desktop và thanh liên hệ cố định cho Mobile, độc lập hoàn toàn với theme và tùy chỉnh trong trang quản trị.
 * Version: 1.0.0
 * Author: Seoul Deli
 * Text Domain: floating-contact-bar
 */

if (!defined('ABSPATH')) {
    exit;
}

define('FCB_VERSION', '1.0.0');
define('FCB_PLUGIN_FILE', __FILE__);
define('FCB_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('FCB_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once FCB_PLUGIN_DIR . 'includes/class-fcb-settings.php';
require_once FCB_PLUGIN_DIR . 'includes/class-fcb-frontend.php';
require_once FCB_PLUGIN_DIR . 'includes/class-fcb-admin.php';

/**
 * Initialize default settings on plugin activation.
 */
function fcb_activate_plugin() {
    if (false === get_option(FCB_Settings::OPTION_NAME, false)) {
        add_option(FCB_Settings::OPTION_NAME, FCB_Settings::get_defaults());
    }
}
register_activation_hook(__FILE__, 'fcb_activate_plugin');

/**
 * Add quick settings link in Plugins list.
 *
 * @param array $links Existing action links.
 * @return array
 */
function fcb_plugin_action_links($links) {
    $settings_url = admin_url('admin.php?page=' . FCB_Admin::MENU_SLUG);
    array_unshift($links, '<a href="' . esc_url($settings_url) . '">Cài đặt</a>');
    return $links;
}
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'fcb_plugin_action_links');

/**
 * Bootstrap plugin modules.
 */
function fcb_init_plugin() {
    new FCB_Frontend();
    if (is_admin()) {
        new FCB_Admin();
    }
}
add_action('plugins_loaded', 'fcb_init_plugin');