<?php
$link_img_ux_gallery = home_url().'/wp-content/themes/flatsome-child/img/admin/icon-builder/text_box.svg';
add_ux_builder_shortcode( 'BannerWebsite', array(
    'type' => 'container',
    'name'      => __('Banner Website'),
    'category'  => __('BFF'),
    'priority'  => 17,
    'thumbnail' =>  $link_img_ux_gallery,
    'overlay'   => true,
    'options' => array(
        'type' => array(
            'type' => 'radio-buttons',
            'heading' => __('Loại banner'),
            'default' => 'image',
            'options' => array(
                'image'  => array( 'title' => 'Ảnh'),
                'video'  => array( 'title' => 'Video'),
            ),
        ),
        'img' => array(
            'type' => 'image',
            'heading' => __('Image'),
            'conditions' => 'type == "image"',
            'default' => ''
        ),
        'video'=> array(
            'type' => 'textfield',
            'heading' => __('Video'),
            'conditions' => 'type == "video"',
            'default' => ''
        ),
        'class' => array(
            'type' => 'textfield',
            'heading' => 'Class',
            'full_width' => true,
        ),
    ),
) );