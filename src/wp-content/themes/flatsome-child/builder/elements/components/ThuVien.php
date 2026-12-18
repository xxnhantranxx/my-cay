<?php
//Elements build
$link_img = home_url() . '/wp-content/themes/flatsome-child/img/admin/icon-builder/ux_gallery.svg';
add_ux_builder_shortcode('ThuVien', array(
    'name'      => __('Thư viện ảnh'),
    'category'  => __('BFF'),
    'priority'  => 17,
    'thumbnail' => $link_img,
    'overlay'   => true,
    'options'   => array(
        'settings_options' => array(
            'type'        => 'group',
            'heading'     => __('Hướng dẫn', 'flatsome'),
            'description' => 'Sửa danh sách ảnh trong quản trị Tuỳ Chọn (ACF Repeater: <code>thu_vien</code>).',
            'options'     => array(
                'class' => array(
                    'type'       => 'textfield',
                    'heading'    => 'Class',
                    'full_width' => true,
                ),
            ),
        ),
    ),
));
