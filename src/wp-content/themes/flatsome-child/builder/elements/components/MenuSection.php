<?php
// Elements build
$link_img = home_url() . '/wp-content/themes/flatsome-child/img/admin/icon-builder/products.svg';

add_ux_builder_shortcode('MenuSection', array(
    'name'      => __('Thực đơn Slider (Menu Section)'),
    'category'  => __('BFF'),
    'priority'  => 7,
    'thumbnail' => $link_img,
    'overlay'   => true,
    'options'   => array(
        'show_tabs' => array(
            'type'    => 'checkbox',
            'heading' => __('Bật thanh tab lọc danh mục (AJAX)'),
            'default' => 'false',
        ),
        'tab_term_ids' => array(
            'type'       => 'select',
            'heading'    => __('Danh mục trên thanh tab (bỏ trống = tất cả)'),
            'param_name' => 'tab_term_ids',
            'full_width' => true,
            'default'    => '',
            'conditions' => 'show_tabs === "true"',
            'config'     => array(
                'multiple'    => true,
                'placeholder' => 'Chọn danh mục hiển thị trên tab...',
                'termSelect'  => array(
                    'post_type'  => 'mon-an',
                    'taxonomies' => 'danh-muc-mon-an',
                ),
            ),
        ),
        'term_orderby' => array(
            'type'       => 'select',
            'heading'    => __('Sắp xếp tab danh mục'),
            'default'    => 'term_id',
            'conditions' => 'show_tabs === "true"',
            'options'    => array(
                'term_id' => 'Theo thứ tự tạo',
                'name'    => 'Theo tên (A - Z)',
                'count'   => 'Nhiều món nhất trước',
            ),
        ),
        'term_id' => array(
            'type'       => 'select',
            'heading'    => __('Danh mục hiển thị ban đầu (bỏ trống = tất cả)'),
            'param_name' => 'term_id',
            'full_width' => true,
            'default'    => '',
            'config'     => array(
                'multiple'    => false,
                'placeholder' => 'Tất cả món ăn...',
                'termSelect'  => array(
                    'post_type'  => 'mon-an',
                    'taxonomies' => 'danh-muc-mon-an',
                ),
            ),
        ),
        'title' => array(
            'type'       => 'textfield',
            'full_width' => true,
            'heading'    => __('Tiêu đề section (bỏ trống = tên danh mục)'),
            'default'    => '',
        ),
        'description' => array(
            'type'       => 'textarea',
            'full_width' => true,
            'heading'    => __('Mô tả section (bỏ trống = mô tả danh mục)'),
            'default'    => '',
        ),
        'posts_per_page' => array(
            'type'    => 'slider',
            'heading' => __('Số món hiển thị (0 = tất cả)'),
            'default' => 10,
            'unit'    => 'món',
            'min'     => 0,
            'max'     => 50,
        ),
        'orderby' => array(
            'type'    => 'select',
            'heading' => __('Sắp xếp món ăn'),
            'default' => 'date',
            'options' => array(
                'date'       => 'Ngày đăng',
                'menu_order' => 'Thứ tự (Menu Order)',
                'title'      => 'Theo tên (A - Z)',
            ),
        ),
        'order' => array(
            'type'    => 'select',
            'heading' => __('Thứ tự'),
            'default' => 'DESC',
            'options' => array(
                'DESC' => 'Giảm dần (DESC)',
                'ASC'  => 'Tăng dần (ASC)',
            ),
        ),
        'show_button' => array(
            'type'    => 'checkbox',
            'heading' => __('Hiện nút "Xem tất cả"'),
            'default' => 'true',
        ),
        'btn_text' => array(
            'type'       => 'textfield',
            'full_width' => true,
            'heading'    => __('Chữ nút (bỏ trống = tự động "Xem tất cả ...")'),
            'default'    => '',
            'conditions' => 'show_button === "true"',
        ),
        'all_link' => array(
            'type'       => 'textfield',
            'full_width' => true,
            'heading'    => __('Link khi không chọn danh mục (bỏ trống = archive mon-an)'),
            'default'    => '',
            'conditions' => 'show_button === "true" && show_tabs !== "true"',
        ),
        'enable_link' => array(
            'type'    => 'select',
            'heading' => __('Link chi tiết món ăn'),
            'default' => 'no',
            'options' => array(
                'no'  => 'Không gắn link',
                'yes' => 'Mở trang chi tiết món ăn',
            ),
        ),
        'class' => array(
            'type'       => 'textfield',
            'full_width' => true,
            'heading'    => __('Class bổ sung (tùy biến theme/màu sắc)'),
            'default'    => '',
        ),
    ),
));
