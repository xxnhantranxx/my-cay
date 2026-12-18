<?php
//Elements build
$link_img = home_url() . '/wp-content/themes/flatsome-child/img/admin/icon-builder/image_box.svg';
add_ux_builder_shortcode('BranchFeatured', array(
    'name'      => __('Địa điểm nổi bật'),
    'category'  => __('BFF'),
    'priority'  => 5,
    'thumbnail' => $link_img,
    'overlay'   => true,
    'options'   => array(
        'img' => array(
            'type'    => 'image',
            'heading' => __('Hình ảnh'),
            'default' => ''
        ),
        'is_featured' => array(
            'type'    => 'checkbox',
            'heading' => __('Hiển thị nhãn nổi bật'),
            'default' => 'true',
        ),
        'title' => array(
            'type'       => 'textfield',
            'full_width' => true,
            'heading'    => __('Địa chỉ / Tiêu đề'),
            'default'    => ''
        ),
        'hotline' => array(
            'type'       => 'textfield',
            'full_width' => true,
            'heading'    => __('Hotline'),
            'default'    => ''
        ),
        'hours' => array(
            'type'       => 'textfield',
            'full_width' => true,
            'heading'    => __('Giờ mở cửa'),
            'default'    => ''
        ),
        'link_text' => array(
            'type'       => 'textfield',
            'full_width' => true,
            'heading'    => __('Chữ nút xem thêm'),
            'default'    => 'Xem chi tiết'
        ),
        'link' => array(
            'type'       => 'textfield',
            'full_width' => true,
            'heading'    => __('Link'),
            'default'    => ''
        ),
        'class' => array(
            'type'       => 'textfield',
            'full_width' => true,
            'heading'    => __('Class'),
            'default'    => ''
        ),
    ),
));
