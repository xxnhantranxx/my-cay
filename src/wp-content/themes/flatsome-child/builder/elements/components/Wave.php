<?php
$link_img_ux_gallery = home_url().'/wp-content/themes/flatsome-child/img/admin/icon-builder/play.svg';
add_ux_builder_shortcode( 'Wave', array(
    'name'      => __('Wave'),
    'category'  => __('Stories Spark'),
    'priority'  => 1,
    'thumbnail' =>  $link_img_ux_gallery,
    'overlay'   => true,
    'options' => array(
        'color' => array(
            'type'     => 'colorpicker',
            'heading'  => __( 'Màu', 'flatsome' ),
            'default'  => '#FBFBFB',
            'alpha'    => true,
            'format'   => 'rgb',
            'position' => 'bottom right',
            'helpers'  => require( __DIR__ . '/../helpers/colors.php' ),
        ),
        'margin_top' => array(
            'type'      => 'slider',
            'heading'   => __( 'Margin Top', 'flatsome' ),
            'default'   => -52,
            'unit'      => 'px',
            'min'       => -300,
            'max'       => 300,
            'step'      => 1,
            'on_change' => array(
                'style' => 'margin-top: {{ value }}px',
            ),
        ),
        'img' => array(
            'type' => 'image',
            'heading' => __('Image'),
            'default' => ''
        ),
        'class' => array(
            'type' => 'textfield',
            'heading' => 'Class',
            'full_width' => true,
        ),
    ),
) );