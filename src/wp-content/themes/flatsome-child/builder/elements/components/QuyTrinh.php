<?php
//Elements build
// accordion, block, blog_posts, button, categories, countdown, divider, forms, grid, icon_box, image_box, lightbox, map, message_box, page_title, pages, payment-icons, play, product, row, search, share, section, slider, tabs, text, text_box, title, ux_banner, ux_gallery, ux_html, ux_image
$link_img = home_url().'/wp-content/themes/flatsome-child/img/admin/icon-builder/ux_gallery.svg';
add_ux_builder_shortcode( 'QuyTrinh', array(
    'name'      => __('Quy trình'),
    'category'  => __('BFF'),
    'priority'  => 29,
    'thumbnail' =>  $link_img,
    'overlay'   => true,
    'options' => array(
        'settings_options' => array(
            'type'    => 'group',
	        'heading' => __( 'Hướng dẫn', 'flatsome' ),
            'description' => 'Sửa trong quản trị Tuỳ Chọn > <a target="blank" style="color:#9aa506" href="'.home_url().'/wp-admin/admin.php?page=quy-trinh">Quy trình</a>',
            'options' => array(
                'layout' => array(
                    'type'    => 'select',
                    'heading' => __('Kiểu hiển thị'),
                    'default' => 'home',
                    'options' => array(
                        'home'   => 'Trang chủ (Năm + mô tả ngắn)',
                        'detail' => 'Chi tiết (Năm + tiêu đề + mô tả dài)',
                    ),
                ),
                'class' => array(
                    'type' => 'textfield',
                    'heading' => 'Class',
                    'full_width' => true,
                ),
            ),
        ),
    ),
) );