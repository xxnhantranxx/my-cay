<?php

if (!defined('ABSPATH')) {
    exit;
}

class FCB_Settings {
    const OPTION_NAME = 'fcb_settings';

    /**
     * Map icon setting keys to bundled asset filenames inside assets/images/.
     *
     * @return array
     */
    public static function get_default_icon_files() {
        return array(
            'messenger_icon'        => 'message.png',
            'messenger_mobile_icon' => 'mesi.png',
            'zalo_icon'             => 'chatzalo.png',
            'zalo_mobile_icon'      => 'zalomb.png',
            'hotline_icon'          => 'call.png',
            'map_icon'              => 'map.png',
            'map_mobile_icon'       => 'mapll.svg',
        );
    }

    /**
     * Resolve default icon URL dynamically from plugin directory.
     *
     * @param string $key Icon setting key.
     * @return string
     */
    public static function get_default_icon_url($key) {
        $files = self::get_default_icon_files();
        if (!isset($files[$key])) {
            return '';
        }
        return FCB_PLUGIN_URL . 'assets/images/' . $files[$key];
    }

    /**
     * Return default settings. Empty icon strings fall back to plugin-bundled assets at runtime.
     *
     * @return array
     */
    public static function get_defaults() {
        return array(
            'enable_desktop'        => 1,
            'enable_mobile'         => 1,
            'position'              => 'right',
            'side_offset'           => 10,
            'bottom_offset'         => 80,
            'button_color'          => '#f58220',
            'mobile_hotline_color'  => '#ee3338',
            'enable_prompt'         => 1,
            'prompt_text'           => 'Xin chào, Seoul Deli luôn sẵn sàng hỗ trợ!',
            'prompt_delay'          => 2000,
            'slide_interval'        => 1000,

            'messenger_enabled'      => 1,
            'messenger_url'          => 'https://www.facebook.com/messages/t/hethongmycayseouldeli',
            'messenger_label'        => 'Messenger',
            'messenger_mobile_label' => 'Nhắn Tin',
            'messenger_icon'         => '',
            'messenger_mobile_icon'  => '',

            'zalo_enabled'           => 1,
            'zalo_url'               => 'https://zalo.me/0812613666',
            'zalo_label'             => 'Chat Zalo',
            'zalo_mobile_label'      => 'Chat Zalo',
            'zalo_icon'              => '',
            'zalo_mobile_icon'       => '',

            'hotline_enabled'        => 1,
            'hotline_phone'          => '0812613666',
            'hotline_display'        => '0812.613.666',
            'hotline_label'          => 'Liên hệ',
            'hotline_mobile_label'   => 'Gọi Tư Vấn',
            'hotline_icon'           => '',

            'map_enabled'            => 1,
            'map_url'                => 'https://maps.app.goo.gl/cgqqPmFgbc9i2ozx7',
            'map_label'              => 'Chỉ đường',
            'map_mobile_label'       => 'Địa chỉ',
            'map_icon'               => '',
            'map_mobile_icon'        => '',
        );
    }

    /**
     * Get raw stored settings merged with defaults (keeps empty icon values when using defaults).
     *
     * @return array
     */
    public static function get_raw() {
        $saved = get_option(self::OPTION_NAME, array());
        if (!is_array($saved)) {
            $saved = array();
        }
        return wp_parse_args($saved, self::get_defaults());
    }

    /**
     * Get resolved settings for frontend rendering (empty icons resolve to bundled plugin URLs).
     *
     * @return array
     */
    public static function get_all() {
        $settings = self::get_raw();
        foreach (self::get_default_icon_files() as $key => $file) {
            if (empty($settings[$key])) {
                $settings[$key] = self::get_default_icon_url($key);
            }
        }
        return $settings;
    }

    /**
     * Sanitize settings submitted from admin form.
     *
     * @param array $input Raw form values.
     * @return array
     */
    public static function sanitize($input) {
        $defaults = self::get_defaults();
        if (!is_array($input)) {
            return $defaults;
        }

        $clean = array();

        $checkboxes = array(
            'enable_desktop',
            'enable_mobile',
            'enable_prompt',
            'messenger_enabled',
            'zalo_enabled',
            'hotline_enabled',
            'map_enabled',
        );
        foreach ($checkboxes as $key) {
            $clean[$key] = !empty($input[$key]) ? 1 : 0;
        }

        $clean['position'] = (isset($input['position']) && $input['position'] === 'left') ? 'left' : 'right';
        $clean['side_offset'] = isset($input['side_offset']) ? max(0, absint($input['side_offset'])) : $defaults['side_offset'];
        $clean['bottom_offset'] = isset($input['bottom_offset']) ? max(0, absint($input['bottom_offset'])) : $defaults['bottom_offset'];

        $button_color = isset($input['button_color']) ? sanitize_hex_color($input['button_color']) : '';
        $clean['button_color'] = $button_color ? $button_color : $defaults['button_color'];

        $mobile_color = isset($input['mobile_hotline_color']) ? sanitize_hex_color($input['mobile_hotline_color']) : '';
        $clean['mobile_hotline_color'] = $mobile_color ? $mobile_color : $defaults['mobile_hotline_color'];

        $clean['prompt_text'] = isset($input['prompt_text']) ? sanitize_text_field($input['prompt_text']) : $defaults['prompt_text'];
        $clean['prompt_delay'] = isset($input['prompt_delay']) ? max(0, absint($input['prompt_delay'])) : $defaults['prompt_delay'];
        $clean['slide_interval'] = isset($input['slide_interval']) ? max(300, absint($input['slide_interval'])) : $defaults['slide_interval'];

        $text_fields = array(
            'messenger_label',
            'messenger_mobile_label',
            'zalo_label',
            'zalo_mobile_label',
            'hotline_phone',
            'hotline_display',
            'hotline_label',
            'hotline_mobile_label',
            'map_label',
            'map_mobile_label',
        );
        foreach ($text_fields as $key) {
            $clean[$key] = isset($input[$key]) ? sanitize_text_field($input[$key]) : $defaults[$key];
        }

        $link_fields = array(
            'messenger_url',
            'zalo_url',
            'map_url',
        );
        foreach ($link_fields as $key) {
            $val = isset($input[$key]) ? trim((string) $input[$key]) : '';
            $clean[$key] = $val !== '' ? esc_url_raw($val) : $defaults[$key];
        }

        // Empty icon string means "resolve dynamically from bundled plugin assets/images/".
        foreach (array_keys(self::get_default_icon_files()) as $key) {
            $val = isset($input[$key]) ? trim((string) $input[$key]) : '';
            $default_url = self::get_default_icon_url($key);
            $clean[$key] = ($val !== '' && $val !== $default_url) ? esc_url_raw($val) : '';
        }

        return $clean;
    }
}