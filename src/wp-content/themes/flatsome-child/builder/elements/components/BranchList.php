<?php
//Elements build
$link_img = home_url() . '/wp-content/themes/flatsome-child/img/admin/icon-builder/map.svg';
add_ux_builder_shortcode('BranchList', array(
    'name'      => __('Danh sách chi nhánh'),
    'category'  => __('BFF'),
    'priority'  => 6,
    'thumbnail' => $link_img,
    'overlay'   => true,
    'options'   => array(
        'title' => array(
            'type'       => 'textfield',
            'full_width' => true,
            'heading'    => __('Tiêu đề'),
            'default'    => 'Tìm chi nhánh gần bạn',
        ),
        'placeholder' => array(
            'type'       => 'textfield',
            'full_width' => true,
            'heading'    => __('Chữ mặc định bộ lọc'),
            'default'    => 'Chọn tỉnh/thành phố',
        ),
        'btn_text' => array(
            'type'       => 'textfield',
            'full_width' => true,
            'heading'    => __('Chữ nút xem tất cả'),
            'default'    => 'Xem tất cả chi nhánh trên bản đồ',
        ),
        'link' => array(
            'type'       => 'textfield',
            'full_width' => true,
            'heading'    => __('Link nút xem tất cả (bỏ trống lấy mặc định archive)'),
            'default'    => '',
        ),
        'orderby' => array(
            'type'    => 'select',
            'heading' => __('Sắp xếp tỉnh/thành phố'),
            'default' => 'count',
            'options' => array(
                'count'   => 'Nhiều chi nhánh nhất trước',
                'name'    => 'Theo tên (A - Z)',
                'term_id' => 'Theo thứ tự tạo',
            ),
        ),
        'class' => array(
            'type'       => 'textfield',
            'full_width' => true,
            'heading'    => __('Class'),
            'default'    => '',
        ),
    ),
));
