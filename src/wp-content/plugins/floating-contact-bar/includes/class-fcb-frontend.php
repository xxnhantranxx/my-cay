<?php

if (!defined('ABSPATH')) {
    exit;
}

class FCB_Frontend {
    /**
     * Register frontend hooks.
     */
    public function __construct() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'), 100);
        add_action('wp_footer', array($this, 'render_widget'), 50);
    }

    /**
     * Enqueue standalone CSS and JS.
     */
    public function enqueue_assets() {
        $settings = FCB_Settings::get_all();
        if (empty($settings['enable_desktop']) && empty($settings['enable_mobile'])) {
            return;
        }

        $css_file = FCB_PLUGIN_DIR . 'assets/css/floating-contact.css';
        $js_file = FCB_PLUGIN_DIR . 'assets/js/floating-contact.js';

        wp_enqueue_style(
            'fcb-floating-contact',
            FCB_PLUGIN_URL . 'assets/css/floating-contact.css',
            array(),
            file_exists($css_file) ? (string) filemtime($css_file) : FCB_VERSION
        );

        wp_enqueue_script(
            'fcb-floating-contact',
            FCB_PLUGIN_URL . 'assets/js/floating-contact.js',
            array('jquery'),
            file_exists($js_file) ? (string) filemtime($js_file) : FCB_VERSION,
            true
        );

        wp_localize_script('fcb-floating-contact', 'fcbContactConfig', array(
            'enablePrompt'  => !empty($settings['enable_prompt']),
            'promptDelay'   => (int) $settings['prompt_delay'],
            'slideInterval' => (int) $settings['slide_interval'],
        ));
    }

    /**
     * Render desktop floating contact button & mobile bottom bar.
     */
    public function render_widget() {
        $s = FCB_Settings::get_all();

        $desktop_items = $this->build_desktop_items($s);
        $mobile_items = $this->build_mobile_items($s);

        if (!empty($s['enable_desktop']) && !empty($desktop_items)) {
            $this->render_desktop($s, $desktop_items);
        }

        if (!empty($s['enable_mobile']) && !empty($mobile_items)) {
            $this->render_mobile($s, $mobile_items);
        }
    }

    /**
     * Build enabled desktop contact items.
     *
     * @param array $s Settings array.
     * @return array
     */
    private function build_desktop_items($s) {
        $items = array();

        if (!empty($s['messenger_enabled']) && trim($s['messenger_url']) !== '') {
            $items[] = array(
                'id'     => 'msg-item-messenger',
                'class'  => 'messanger msg-item-whatsapp',
                'href'   => $s['messenger_url'],
                'title'  => $s['messenger_label'],
                'label'  => $s['messenger_label'],
                'icon'   => $s['messenger_icon'],
                'alt'    => $s['messenger_label'],
                'target' => '_blank',
            );
        }

        if (!empty($s['zalo_enabled']) && trim($s['zalo_url']) !== '') {
            $items[] = array(
                'id'     => 'msg-item-zalo',
                'class'  => 'messanger msg-item-envelope',
                'href'   => $s['zalo_url'],
                'title'  => 'Zalo',
                'label'  => $s['zalo_label'],
                'icon'   => $s['zalo_icon'],
                'alt'    => 'Zalo',
                'target' => '_blank',
            );
        }

        if (!empty($s['hotline_enabled']) && trim($s['hotline_phone']) !== '') {
            $tel = preg_replace('/[^0-9+]/', '', $s['hotline_phone']);
            $items[] = array(
                'id'     => 'msg-item-hotline',
                'class'  => 'messanger msg-item-envelope',
                'href'   => 'tel:' . $tel,
                'title'  => 'Hotline',
                'label'  => $s['hotline_label'],
                'icon'   => $s['hotline_icon'],
                'alt'    => 'Hotline',
                'target' => '',
            );
        }

        if (!empty($s['map_enabled']) && trim($s['map_url']) !== '') {
            $items[] = array(
                'id'     => 'msg-item-map',
                'class'  => 'messanger msg-item-envelope',
                'href'   => $s['map_url'],
                'title'  => $s['map_label'],
                'label'  => $s['map_label'],
                'icon'   => $s['map_icon'],
                'alt'    => 'Map',
                'target' => '_blank',
            );
        }

        return $items;
    }

    /**
     * Build enabled mobile bar items.
     *
     * @param array $s Settings array.
     * @return array
     */
    private function build_mobile_items($s) {
        $items = array();

        if (!empty($s['hotline_enabled']) && trim($s['hotline_phone']) !== '') {
            $tel = preg_replace('/[^0-9+]/', '', $s['hotline_phone']);
            $items[] = array(
                'type'       => 'hotline',
                'li_class'   => 'item',
                'href'       => 'tel:' . $tel,
                'phone_text' => $s['hotline_display'],
                'label'      => $s['hotline_mobile_label'],
                'target'     => '',
            );
        }

        if (!empty($s['messenger_enabled']) && trim($s['messenger_url']) !== '') {
            $items[] = array(
                'type'       => 'icon',
                'li_class'   => 'item',
                'href'       => $s['messenger_url'],
                'icon_class' => 'iconmobile-fbmsg',
                'icon_url'   => $s['messenger_mobile_icon'],
                'label'      => $s['messenger_mobile_label'],
                'target'     => '_blank',
            );
        }

        if (!empty($s['zalo_enabled']) && trim($s['zalo_url']) !== '') {
            $items[] = array(
                'type'       => 'icon',
                'li_class'   => 'item',
                'href'       => $s['zalo_url'],
                'icon_class' => 'iconmobile-fzalo',
                'icon_url'   => $s['zalo_mobile_icon'],
                'label'      => $s['zalo_mobile_label'],
                'target'     => '_blank',
            );
        }

        if (!empty($s['map_enabled']) && trim($s['map_url']) !== '') {
            $items[] = array(
                'type'       => 'icon',
                'li_class'   => 'item showAdress',
                'href'       => $s['map_url'],
                'icon_class' => 'iconmobile-fmap',
                'icon_url'   => $s['map_mobile_icon'],
                'label'      => $s['map_mobile_label'],
                'target'     => '_blank',
            );
        }

        return $items;
    }

    /**
     * Render desktop floating widget markup.
     *
     * @param array $s     Settings array.
     * @param array $items Desktop contact items.
     */
    private function render_desktop($s, $items) {
        $position_class = $s['position'] === 'left' ? 'left' : 'right';
        $button_color = $s['button_color'];
        $widget_style = sprintf(
            '--fcb-side-offset: %dpx; --fcb-bottom-offset: %dpx;',
            (int) $s['side_offset'],
            (int) $s['bottom_offset']
        );
        ?>
        <div class="fcb-desktop-only">
            <div id="arcontactus"
                class="arcontactus-widget arcontactus-message layout-default arcu-fadeindown <?php echo esc_attr($position_class); ?> lg active arcuAnimated open"
                style="<?php echo esc_attr($widget_style); ?>">
                <div class="messangers-block arcuAnimated lg">
                    <div class="messangers-list-container">
                        <ul class="messangers-list arcu-downtoup rounded-items">
                            <?php foreach ($items as $item) : ?>
                                <li>
                                    <a class="<?php echo esc_attr($item['class']); ?>"
                                        id="<?php echo esc_attr($item['id']); ?>"
                                        rel="nofollow noopener"
                                        href="<?php echo esc_url($item['href']); ?>"
                                        title="<?php echo esc_attr($item['title']); ?>"
                                        <?php echo $item['target'] ? 'target="' . esc_attr($item['target']) . '"' : ''; ?>>
                                        <span class="_4jeo">
                                            <img src="<?php echo esc_url($item['icon']); ?>" alt="<?php echo esc_attr($item['alt']); ?>">
                                        </span>
                                        <div class="arcu-item-label">
                                            <div class="arcu-item-title"><?php echo esc_html($item['label']); ?></div>
                                        </div>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <div class="arcontactus-message-button" style="background-color: <?php echo esc_attr($button_color); ?>">
                    <div class="icons show-messageners-block">
                        <div class="icons-line" style="transform: translate(-2px, 0px);">
                            <span style="color: <?php echo esc_attr($button_color); ?>"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path fill="currentColor"
                                        d="M224 32C15.9 32-77.5 278 84.6 400.6V480l75.7-42c142.2 39.8 285.4-59.9 285.4-198.7C445.8 124.8 346.5 32 224 32zm23.4 278.1L190 250.5 79.6 311.6l121.1-128.5 57.4 59.6 110.4-61.1-121.1 128.5z">
                                    </path>
                                </svg></span>
                            <span style="color: <?php echo esc_attr($button_color); ?>"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path fill="currentColor"
                                        d="M446.7 98.6l-67.6 318.8c-5.1 22.5-18.4 28.1-37.3 17.5l-103-75.9-49.7 47.8c-5.5 5.5-10.1 10.1-20.7 10.1l7.4-104.9 190.9-172.5c8.3-7.4-1.8-11.5-12.9-4.1L117.8 284 16.2 252.2c-22.1-6.9-22.5-22.1 4.6-32.7L418.2 66.4c18.4-6.9 34.5 4.1 28.5 32.2z">
                                    </path>
                                </svg></span>
                            <span style="color: <?php echo esc_attr($button_color); ?>"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path fill="currentColor"
                                        d="M424.7 299.8c2.9-14 4.7-28.9 4.7-43.8 0-113.5-91.9-205.3-205.3-205.3-14.9 0-29.7 1.7-43.8 4.7C161.3 40.7 137.7 32 112 32 50.2 32 0 82.2 0 144c0 25.7 8.7 49.3 23.3 68.2-2.9 14-4.7 28.9-4.7 43.8 0 113.5 91.9 205.3 205.3 205.3 14.9 0 29.7-1.7 43.8-4.7 19 14.6 42.6 23.3 68.2 23.3 61.8 0 112-50.2 112-112 .1-25.6-8.6-49.2-23.2-68.1zm-194.6 91.5c-65.6 0-120.5-29.2-120.5-65 0-16 9-30.6 29.5-30.6 31.2 0 34.1 44.9 88.1 44.9 25.7 0 42.3-11.4 42.3-26.3 0-18.7-16-21.6-42-28-62.5-15.4-117.8-22-117.8-87.2 0-59.2 58.6-81.1 109.1-81.1 55.1 0 110.8 21.9 110.8 55.4 0 16.9-11.4 31.8-30.3 31.8-28.3 0-29.2-33.5-75-33.5-25.7 0-42 7-42 22.5 0 19.8 20.8 21.8 69.1 33 41.4 9.3 90.7 26.8 90.7 77.6 0 59.1-57.1 86.5-112 86.5z">
                                    </path>
                                </svg></span>
                            <span style="color: <?php echo esc_attr($button_color); ?>"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                    <path fill="currentColor"
                                        d="M464 64H48C21.5 64 0 85.5 0 112v288c0 26.5 21.5 48 48 48h416c26.5 0 48-21.5 48-48V112c0-26.5-21.5-48-48-48zM48 96h416c8.8 0 16 7.2 16 16v41.4c-21.9 18.5-53.2 44-150.6 121.3-16.9 13.4-50.2 45.7-73.4 45.3-23.2.4-56.6-31.9-73.4-45.3C85.2 197.4 53.9 171.9 32 153.4V112c0-8.8 7.2-16 16-16zm416 320H48c-8.8 0-16-7.2-16-16V195c22.8 18.7 58.8 47.6 130.7 104.7 20.5 16.4 56.7 52.5 93.3 52.3 36.4.3 72.3-35.5 93.3-52.3 71.9-57.1 107.9-86 130.7-104.7v205c0 8.8-7.2 16-16 16z">
                                    </path>
                                </svg></span>
                            <span style="color: <?php echo esc_attr($button_color); ?>"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                    <path fill="currentColor"
                                        d="M493.4 24.6l-104-24c-11.3-2.6-22.9 3.3-27.5 13.9l-48 112c-4.2 9.8-1.4 21.3 6.9 28l60.6 49.6c-36 76.7-98.9 140.5-177.2 177.2l-49.6-60.6c-6.8-8.3-18.2-11.1-28-6.9l-112 48C3.9 366.5-2 378.1.6 389.4l24 104C27.1 504.2 36.7 512 48 512c256.1 0 464-207.5 464-464 0-11.2-7.7-20.9-18.6-23.4z">
                                    </path>
                                </svg></span>
                        </div>
                    </div>
                    <div class="arcontactus-close">
                        <svg width="12" height="13" viewBox="0 0 14 14" version="1.1" xmlns="http://www.w3.org/2000/svg"
                            xmlns:xlink="http://www.w3.org/1999/xlink">
                            <g transform="translate(-4087 108)">
                                <g>
                                    <path transform="translate(4087 -108)" fill="currentColor"
                                        d="M 14 1.41L 12.59 0L 7 5.59L 1.41 0L 0 1.41L 5.59 7L 0 12.59L 1.41 14L 7 8.41L 12.59 14L 14 12.59L 8.41 7L 14 1.41Z">
                                    </path>
                                </g>
                            </g>
                        </svg>
                    </div>
                </div>
                <?php if (!empty($s['enable_prompt']) && trim($s['prompt_text']) !== '') : ?>
                    <div class="arcontactus-prompt">
                        <div class="arcontactus-prompt-close">
                            <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path fill="currentColor" d="M14 1.41L12.59 0L7 5.59L1.41 0L0 1.41L5.59 7L0 12.59L1.41 14L7 8.41L12.59 14L14 12.59L8.41 7L14 1.41Z"/>
                            </svg>
                        </div>
                        <div class="arcontactus-prompt-inner"><?php echo esc_html($s['prompt_text']); ?></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }

    /**
     * Render mobile bottom contact bar markup.
     *
     * @param array $s     Settings array.
     * @param array $items Mobile bar items.
     */
    private function render_mobile($s, $items) {
        $bar_style = sprintf('--fcb-mobile-hotline-color: %s;', $s['mobile_hotline_color']);
        ?>
        <div class="ent-full helpbarfull fcb-mobile-only" style="<?php echo esc_attr($bar_style); ?>">
            <ul class="ent-container helpbar">
                <?php foreach ($items as $item) : ?>
                    <li class="<?php echo esc_attr($item['li_class']); ?>">
                        <a <?php echo $item['target'] ? 'target="' . esc_attr($item['target']) . '"' : ''; ?>
                            rel="noreferrer"
                            href="<?php echo esc_url($item['href']); ?>"
                            class="link-item">
                            <?php if ($item['type'] === 'hotline') : ?>
                                <strong><?php echo esc_html($item['phone_text']); ?></strong>
                                <?php echo esc_html($item['label']); ?>
                            <?php else : ?>
                                <i class="<?php echo esc_attr($item['icon_class']); ?>"
                                    style="background-image: url('<?php echo esc_url($item['icon_url']); ?>');"></i>
                                <?php echo esc_html($item['label']); ?>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php
    }
}
