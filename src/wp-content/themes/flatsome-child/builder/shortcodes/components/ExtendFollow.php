<?php

// Thêm tuỳ chọn Zalo vào UX Builder cho element follow
add_filter('ux_builder_shortcode_data_follow', function($data) {
    if (isset($data['options']['social_icons']['options'])) {
        $new_options = array();
        foreach ($data['options']['social_icons']['options'] as $key => $val) {
            $new_options[$key] = $val;
            if ($key == 'facebook') {
                $new_options['zalo'] = array(
                    'type' => 'textfield',
                    'heading' => 'Zalo',
                    'default' => ''
                );
            }
        }
        $data['options']['social_icons']['options'] = $new_options;
    }
    return $data;
});

// Flatsome dùng hàm shortcode_atts() để lọc bỏ các biến lạ không có mặc định.
// Ta phải hook vào đây để giữ lại biến `zalo` do UX Builder sinh ra.
add_filter('shortcode_atts_follow', function($out, $pairs, $atts) {
    if (isset($atts['zalo'])) {
        $out['zalo'] = $atts['zalo'];
    }
    return $out;
}, 10, 3);

// Xử lý hiển thị Zalo ra ngoài frontend
add_filter('flatsome_follow_links', function($follow_links, $args) {
    $atts = $args['atts'];
    $zalo = isset($atts['zalo']) ? $atts['zalo'] : '';
    
    if ($args['use_global_link']) {
        $zalo = get_theme_mod('follow_zalo', '');
    }

    $style = $args['style']; // "icon-class"

    $follow_links['zalo'] = array(
        'enabled'  => !empty($zalo),
        'atts'     => array(
            'href'       => esc_url($zalo),
            'target'     => '_blank',
            'rel'        => 'noopener nofollow',
            'data-label' => 'Zalo',
            'class'      => $style . ' zalo',
            'title'      => esc_attr__('Follow on Zalo', 'flatsome'),
            'aria-label' => esc_attr__('Follow on Zalo', 'flatsome'),
        ),
        'icon'     => '<div class="icon-zalo"></div>',
        'priority' => 15,
    );

    return $follow_links;
}, 10, 2);

// Thêm customizer option
add_action( 'customize_register', function( $wp_customize ) {
    if ( $wp_customize->get_section( 'flatsome_follow' ) ) {
        $wp_customize->add_setting( 'follow_zalo', array(
            'default'           => '',
            'type'              => 'theme_mod',
            'sanitize_callback' => 'esc_url_raw',
        ) );

        $wp_customize->add_control( 'follow_zalo', array(
            'label'    => 'Zalo',
            'section'  => 'flatsome_follow',
            'settings' => 'follow_zalo',
            'type'     => 'text',
            'priority' => 15,
        ) );
    }
}, 99 );