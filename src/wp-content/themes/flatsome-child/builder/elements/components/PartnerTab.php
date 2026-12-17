<?php
$link_img = home_url().'/wp-content/themes/flatsome-child/img/admin/icon-builder/ux_gallery.svg';
add_ux_builder_shortcode( 'PartnerTab', array(
    'name'      => __('Đối tác (Tab)'),
    'category'  => __('BFF'),
    'priority'  => 17,
    'thumbnail' =>  $link_img,
    'overlay'   => true,
    'options' => array(
        'settings_options' => array(
            'type'    => 'group',
            'heading' => __( 'Hướng dẫn', 'flatsome' ),
            'description' => 'Sửa trong quản trị Tuỳ Chọn > <a target="blank" style="color:#9aa506" href="'.home_url().'/wp-admin/admin.php?page=doi-tac">Đối tác</a>',
            'options' => array(
                'class' => array(
                    'type' => 'textfield',
                    'heading' => 'Class',
                    'full_width' => true,
                ),
            ),
        ),
    ),
) );