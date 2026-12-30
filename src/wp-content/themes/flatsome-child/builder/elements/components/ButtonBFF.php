<?php
//Elements build
// name slug image: accordion, block, blog_posts, button, categories, countdown, divider, forms, grid, icon_box, image_box, lightbox, map, message_box, page_title, pages, payment-icons, play, product, row, search, share, section, slider, tabs, text, text_box, title, ux_banner, ux_gallery, ux_html, ux_image
$link_img = home_url().'/wp-content/themes/flatsome-child/img/admin/icon-builder/button.svg';
add_ux_builder_shortcode( 'ButtonBFF', array(
    'name'      => __('Button BFF'),
    'category'  => __('BFF'),
    'priority'  => 4,
    'thumbnail' =>  $link_img,
    'overlay'   => true,
    'options' => array(
        'title' => array(
            'type' => 'textfield',
            'full_width' => true,
            'heading' => __('Title'),
            'default' => ''
        ),
        'link' => array(
            'type' => 'textarea',
            'full_width' => true,
            'heading' => __('Link'),
            'default' => ''
        ),
        'show_prefix_icon' => array(
            'type' => 'checkbox',
            'heading' => __('Bật icon tiền tố'),
            'default' => 'false',
        ),
        'prefix_icon' => array(
            'type' => 'textfield',
            'full_width' => true,
            'heading' => __('Icon tiền tố (Font Awesome)'),
            'placeholder' => 'VD: fa-solid fa-phone',
            'default' => '',
            'conditions' => 'show_prefix_icon === "true"',
        ),
        'show_suffix_icon' => array(
            'type' => 'checkbox',
            'heading' => __('Bật icon hậu tố'),
            'default' => 'false',
        ),
        'suffix_icon' => array(
            'type' => 'textfield',
            'full_width' => true,
            'heading' => __('Icon hậu tố (Font Awesome)'),
            'placeholder' => 'VD: fa-light fa-arrow-right-long',
            'default' => '',
            'conditions' => 'show_suffix_icon === "true"',
        ),
        'class' => array(
            'type' => 'textfield',
            'full_width' => true,
            'heading' => __('Class'),
            'default' => ''
        ),
    ),
) );