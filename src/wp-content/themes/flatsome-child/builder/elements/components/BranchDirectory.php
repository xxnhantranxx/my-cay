<?php
// Elements build
$link_img = home_url() . '/wp-content/themes/flatsome-child/img/admin/icon-builder/map.svg';

add_ux_builder_shortcode('BranchDirectory', array(
    'name'      => __('Hệ thống chi nhánh (Grid)'),
    'category'  => __('BFF'),
    'priority'  => 7,
    'thumbnail' => $link_img,
    'overlay'   => true,
    'options'   => array(
        'title' => array(
            'type'       => 'textfield',
            'full_width' => true,
            'heading'    => __('Tiêu đề chính'),
            'default'    => 'Hệ thống chi nhánh',
        ),
        'subtitle' => array(
            'type'       => 'textfield',
            'full_width' => true,
            'heading'    => __('Phụ đề'),
            'default'    => 'SEOUL DELI TRÊN TOÀN QUỐC',
        ),
        'filter_label' => array(
            'type'       => 'textfield',
            'full_width' => true,
            'heading'    => __('Nhãn thanh tìm kiếm'),
            'default'    => 'Tìm chi nhánh gần bạn',
        ),
        'placeholder' => array(
            'type'       => 'textfield',
            'full_width' => true,
            'heading'    => __('Chữ mặc định bộ lọc'),
            'default'    => 'Chọn tỉnh/thành phố',
        ),
        'posts_per_page' => array(
            'type'    => 'slider',
            'heading' => __('Số chi nhánh tối đa (0 = tất cả)'),
            'default' => 0,
            'unit'    => 'cn',
            'min'     => 0,
            'max'     => 200,
        ),
        'orderby' => array(
            'type'    => 'select',
            'heading' => __('Sắp xếp chi nhánh'),
            'default' => 'date',
            'options' => array(
                'date'       => 'Theo ngày đăng',
                'menu_order' => 'Thứ tự (Menu Order)',
                'title'      => 'Theo tên (A - Z)',
            ),
        ),
        'order' => array(
            'type'    => 'select',
            'heading' => __('Thứ tự'),
            'default' => 'ASC',
            'options' => array(
                'ASC'  => 'Tăng dần (ASC)',
                'DESC' => 'Giảm dần (DESC)',
            ),
        ),
        'term_orderby' => array(
            'type'    => 'select',
            'heading' => __('Sắp xếp tỉnh/thành phố'),
            'default' => 'name',
            'options' => array(
                'name'    => 'Theo tên (A - Z)',
                'count'   => 'Nhiều chi nhánh nhất trước',
                'term_id' => 'Theo thứ tự tạo',
            ),
        ),
        'class' => array(
            'type'       => 'textfield',
            'full_width' => true,
            'heading'    => __('Class bổ sung'),
            'default'    => '',
        ),
    ),
));
