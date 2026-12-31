<?php

if (!defined('ABSPATH')) {
    exit;
}

class FCB_Admin {
    const MENU_SLUG = 'fcb-floating-contact';

    /**
     * Register admin hooks.
     */
    public function __construct() {
        add_action('admin_menu', array($this, 'register_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
    }

    /**
     * Add top-level menu in WordPress Admin.
     */
    public function register_menu() {
        add_menu_page(
            'Cài đặt Liên hệ nổi',
            'Liên hệ nổi',
            'manage_options',
            self::MENU_SLUG,
            array($this, 'render_page'),
            'dashicons-phone',
            58
        );
    }

    /**
     * Register plugin option with sanitizer.
     */
    public function register_settings() {
        register_setting(
            'fcb_settings_group',
            FCB_Settings::OPTION_NAME,
            array(
                'type'              => 'array',
                'sanitize_callback' => array('FCB_Settings', 'sanitize'),
                'default'           => FCB_Settings::get_defaults(),
            )
        );
    }

    /**
     * Enqueue WP color picker & media uploader only on our settings page.
     *
     * @param string $hook Current admin page hook.
     */
    public function enqueue_admin_assets($hook) {
        if ($hook !== 'toplevel_page_' . self::MENU_SLUG) {
            return;
        }

        wp_enqueue_style('wp-color-picker');
        wp_enqueue_media();
        wp_enqueue_script('wp-color-picker');
    }

    /**
     * Render admin settings page.
     */
    public function render_page() {
        if (!current_user_can('manage_options')) {
            return;
        }

        $s = FCB_Settings::get_raw();
        $defaults = FCB_Settings::get_defaults();
        ?>
        <div class="wrap fcb-admin-wrap">
            <h1>Cài đặt Nút Liên Hệ Nổi (Desktop &amp; Mobile)</h1>

            <?php settings_errors(); ?>

            <form method="post" action="options.php">
                <?php settings_fields('fcb_settings_group'); ?>

                <div class="fcb-card">
                    <h2>1. Hiển thị &amp; Giao diện chung</h2>
                    <table class="form-table" role="presentation">
                        <tr>
                            <th scope="row">Hiển thị trên Desktop</th>
                            <td>
                                <label>
                                    <input type="checkbox" name="fcb_settings[enable_desktop]" value="1" <?php checked(!empty($s['enable_desktop'])); ?>>
                                    Bật nút liên hệ nổi trên Desktop (&ge; 550px)
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Hiển thị trên Mobile</th>
                            <td>
                                <label>
                                    <input type="checkbox" name="fcb_settings[enable_mobile]" value="1" <?php checked(!empty($s['enable_mobile'])); ?>>
                                    Bật thanh liên hệ cố định dưới đáy màn hình Mobile (&lt; 550px)
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="fcb_position">Vị trí widget Desktop</label></th>
                            <td>
                                <select id="fcb_position" name="fcb_settings[position]">
                                    <option value="right" <?php selected($s['position'], 'right'); ?>>Góc dưới bên phải</option>
                                    <option value="left" <?php selected($s['position'], 'left'); ?>>Góc dưới bên trái</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Khoảng cách lề Desktop (px)</th>
                            <td>
                                <label>Cách cạnh bên: <input type="number" min="0" class="small-text" name="fcb_settings[side_offset]" value="<?php echo esc_attr($s['side_offset']); ?>"> px</label>
                                &nbsp;&nbsp;
                                <label>Cách đáy: <input type="number" min="0" class="small-text" name="fcb_settings[bottom_offset]" value="<?php echo esc_attr($s['bottom_offset']); ?>"> px</label>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="fcb_button_color">Màu nút chính Desktop</label></th>
                            <td>
                                <input id="fcb_button_color" type="text" class="fcb-color-field" name="fcb_settings[button_color]" value="<?php echo esc_attr($s['button_color']); ?>" data-default-color="<?php echo esc_attr($defaults['button_color']); ?>">
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="fcb_mobile_hotline_color">Màu số Hotline Mobile</label></th>
                            <td>
                                <input id="fcb_mobile_hotline_color" type="text" class="fcb-color-field" name="fcb_settings[mobile_hotline_color]" value="<?php echo esc_attr($s['mobile_hotline_color']); ?>" data-default-color="<?php echo esc_attr($defaults['mobile_hotline_color']); ?>">
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="fcb_slide_interval">Tốc độ đổi icon nút chính (ms)</label></th>
                            <td>
                                <input id="fcb_slide_interval" type="number" min="300" step="100" class="small-text" name="fcb_settings[slide_interval]" value="<?php echo esc_attr($s['slide_interval']); ?>"> ms
                            </td>
                        </tr>
                    </table>
                </div>

                <div class="fcb-card">
                    <h2>2. Hộp lời chào (Prompt)</h2>
                    <table class="form-table" role="presentation">
                        <tr>
                            <th scope="row">Bật hộp lời chào</th>
                            <td>
                                <label>
                                    <input type="checkbox" name="fcb_settings[enable_prompt]" value="1" <?php checked(!empty($s['enable_prompt'])); ?>>
                                    Tự động hiện lời chào bên cạnh nút nổi
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="fcb_prompt_text">Nội dung lời chào</label></th>
                            <td>
                                <input id="fcb_prompt_text" type="text" class="regular-text" name="fcb_settings[prompt_text]" value="<?php echo esc_attr($s['prompt_text']); ?>">
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="fcb_prompt_delay">Độ trễ hiển thị (ms)</label></th>
                            <td>
                                <input id="fcb_prompt_delay" type="number" min="0" step="100" class="small-text" name="fcb_settings[prompt_delay]" value="<?php echo esc_attr($s['prompt_delay']); ?>"> ms
                            </td>
                        </tr>
                    </table>
                </div>

                <div class="fcb-card">
                    <h2>3. Các kênh liên hệ</h2>

                    <h3>Messenger</h3>
                    <table class="form-table" role="presentation">
                        <tr>
                            <th scope="row">Kích hoạt</th>
                            <td><label><input type="checkbox" name="fcb_settings[messenger_enabled]" value="1" <?php checked(!empty($s['messenger_enabled'])); ?>> Hiển thị Messenger</label></td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="fcb_messenger_url">Link Messenger</label></th>
                            <td><input id="fcb_messenger_url" type="url" class="large-text" name="fcb_settings[messenger_url]" value="<?php echo esc_attr($s['messenger_url']); ?>"></td>
                        </tr>
                        <tr>
                            <th scope="row">Nhãn hiển thị</th>
                            <td>
                                <label>Desktop: <input type="text" class="regular-text" name="fcb_settings[messenger_label]" value="<?php echo esc_attr($s['messenger_label']); ?>"></label><br><br>
                                <label>Mobile: <input type="text" class="regular-text" name="fcb_settings[messenger_mobile_label]" value="<?php echo esc_attr($s['messenger_mobile_label']); ?>"></label>
                            </td>
                        </tr>
                        <?php $this->render_media_row('Icon Desktop Messenger', 'messenger_icon', $s['messenger_icon']); ?>
                        <?php $this->render_media_row('Icon Mobile Messenger', 'messenger_mobile_icon', $s['messenger_mobile_icon']); ?>
                    </table>

                    <hr>
                    <h3>Zalo</h3>
                    <table class="form-table" role="presentation">
                        <tr>
                            <th scope="row">Kích hoạt</th>
                            <td><label><input type="checkbox" name="fcb_settings[zalo_enabled]" value="1" <?php checked(!empty($s['zalo_enabled'])); ?>> Hiển thị Zalo</label></td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="fcb_zalo_url">Link Zalo</label></th>
                            <td><input id="fcb_zalo_url" type="url" class="large-text" name="fcb_settings[zalo_url]" value="<?php echo esc_attr($s['zalo_url']); ?>"></td>
                        </tr>
                        <tr>
                            <th scope="row">Nhãn hiển thị</th>
                            <td>
                                <label>Desktop: <input type="text" class="regular-text" name="fcb_settings[zalo_label]" value="<?php echo esc_attr($s['zalo_label']); ?>"></label><br><br>
                                <label>Mobile: <input type="text" class="regular-text" name="fcb_settings[zalo_mobile_label]" value="<?php echo esc_attr($s['zalo_mobile_label']); ?>"></label>
                            </td>
                        </tr>
                        <?php $this->render_media_row('Icon Desktop Zalo', 'zalo_icon', $s['zalo_icon']); ?>
                        <?php $this->render_media_row('Icon Mobile Zalo', 'zalo_mobile_icon', $s['zalo_mobile_icon']); ?>
                    </table>

                    <hr>
                    <h3>Hotline</h3>
                    <table class="form-table" role="presentation">
                        <tr>
                            <th scope="row">Kích hoạt</th>
                            <td><label><input type="checkbox" name="fcb_settings[hotline_enabled]" value="1" <?php checked(!empty($s['hotline_enabled'])); ?>> Hiển thị Hotline</label></td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="fcb_hotline_phone">Số điện thoại gọi (tel:)</label></th>
                            <td><input id="fcb_hotline_phone" type="text" class="regular-text" name="fcb_settings[hotline_phone]" value="<?php echo esc_attr($s['hotline_phone']); ?>"></td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="fcb_hotline_display">Số hiển thị trên Mobile</label></th>
                            <td><input id="fcb_hotline_display" type="text" class="regular-text" name="fcb_settings[hotline_display]" value="<?php echo esc_attr($s['hotline_display']); ?>"></td>
                        </tr>
                        <tr>
                            <th scope="row">Nhãn hiển thị</th>
                            <td>
                                <label>Desktop: <input type="text" class="regular-text" name="fcb_settings[hotline_label]" value="<?php echo esc_attr($s['hotline_label']); ?>"></label><br><br>
                                <label>Mobile: <input type="text" class="regular-text" name="fcb_settings[hotline_mobile_label]" value="<?php echo esc_attr($s['hotline_mobile_label']); ?>"></label>
                            </td>
                        </tr>
                        <?php $this->render_media_row('Icon Desktop Hotline', 'hotline_icon', $s['hotline_icon']); ?>
                    </table>

                    <hr>
                    <h3>Bản đồ / Chỉ đường</h3>
                    <table class="form-table" role="presentation">
                        <tr>
                            <th scope="row">Kích hoạt</th>
                            <td><label><input type="checkbox" name="fcb_settings[map_enabled]" value="1" <?php checked(!empty($s['map_enabled'])); ?>> Hiển thị Chỉ đường</label></td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="fcb_map_url">Link Google Maps</label></th>
                            <td><input id="fcb_map_url" type="url" class="large-text" name="fcb_settings[map_url]" value="<?php echo esc_attr($s['map_url']); ?>"></td>
                        </tr>
                        <tr>
                            <th scope="row">Nhãn hiển thị</th>
                            <td>
                                <label>Desktop: <input type="text" class="regular-text" name="fcb_settings[map_label]" value="<?php echo esc_attr($s['map_label']); ?>"></label><br><br>
                                <label>Mobile: <input type="text" class="regular-text" name="fcb_settings[map_mobile_label]" value="<?php echo esc_attr($s['map_mobile_label']); ?>"></label>
                            </td>
                        </tr>
                        <?php $this->render_media_row('Icon Desktop Bản đồ', 'map_icon', $s['map_icon']); ?>
                        <?php $this->render_media_row('Icon Mobile Bản đồ', 'map_mobile_icon', $s['map_mobile_icon']); ?>
                    </table>
                </div>

                <?php submit_button('Lưu cài đặt'); ?>
            </form>
        </div>

        <style>
            .fcb-admin-wrap .fcb-card {
                background: #fff;
                border: 1px solid #ccd0d4;
                border-radius: 4px;
                padding: 16px 24px;
                margin-top: 16px;
            }
            .fcb-admin-wrap .fcb-card h2 {
                margin-top: 4px;
                border-bottom: 1px solid #eee;
                padding-bottom: 10px;
            }
            .fcb-media-field {
                display: flex;
                align-items: center;
                gap: 10px;
                flex-wrap: wrap;
            }
            .fcb-media-preview {
                width: 36px;
                height: 36px;
                object-fit: contain;
                background: #f6f7f7;
                border: 1px solid #ddd;
                border-radius: 4px;
                padding: 2px;
            }
        </style>

        <script>
        jQuery(function ($) {
            $('.fcb-color-field').wpColorPicker();

            $(document).on('click', '.fcb-upload-btn', function (e) {
                e.preventDefault();
                var $wrap = $(this).closest('.fcb-media-field');
                var $input = $wrap.find('.fcb-media-input');
                var $preview = $wrap.find('.fcb-media-preview');

                var frame = wp.media({
                    title: 'Chọn ảnh icon',
                    button: { text: 'Sử dụng ảnh này' },
                    multiple: false
                });

                frame.on('select', function () {
                    var attachment = frame.state().get('selection').first().toJSON();
                    if (attachment && attachment.url) {
                        $input.val(attachment.url);
                        $preview.attr('src', attachment.url);
                    }
                });

                frame.open();
            });

            $(document).on('click', '.fcb-reset-icon-btn', function (e) {
                e.preventDefault();
                var $wrap = $(this).closest('.fcb-media-field');
                var defaultUrl = $(this).data('default');
                $wrap.find('.fcb-media-input').val('');
                $wrap.find('.fcb-media-preview').attr('src', defaultUrl);
            });
        });
        </script>
        <?php
    }

    /**
     * Render reusable media uploader row.
     *
     * @param string $label       Row label.
     * @param string $field_key   Option key.
     * @param string $current_val Stored custom URL or empty string for plugin default.
     */
    private function render_media_row($label, $field_key, $current_val) {
        $default_url = FCB_Settings::get_default_icon_url($field_key);
        $preview_url = trim((string) $current_val) !== '' ? $current_val : $default_url;
        ?>
        <tr>
            <th scope="row"><?php echo esc_html($label); ?></th>
            <td>
                <div class="fcb-media-field">
                    <img class="fcb-media-preview" src="<?php echo esc_url($preview_url); ?>" alt="">
                    <input type="url" class="regular-text fcb-media-input" name="fcb_settings[<?php echo esc_attr($field_key); ?>]" value="<?php echo esc_attr($current_val); ?>" placeholder="Mặc định trong plugin (<?php echo esc_attr(basename($default_url)); ?>)">
                    <button type="button" class="button fcb-upload-btn">Chọn ảnh</button>
                    <button type="button" class="button fcb-reset-icon-btn" data-default="<?php echo esc_attr($default_url); ?>">Mặc định</button>
                </div>
            </td>
        </tr>
        <?php
    }
}
