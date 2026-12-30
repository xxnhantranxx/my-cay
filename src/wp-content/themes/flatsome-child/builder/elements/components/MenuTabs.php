<?php
// Elements build
$link_img = home_url() . '/wp-content/themes/flatsome-child/img/admin/icon-builder/tabs.svg';

add_ux_builder_shortcode('MenuTabs', array(
    'name'      => __('Thực đơn Tabs'),
    'category'  => __('BFF'),
    'priority'  => 6,
    'thumbnail' => $link_img,
    'overlay'   => true,
    'options'   => array(
        'show_all_tab' => array(
            'type'    => 'checkbox',
            'heading' => __('Hiện tab "Tất cả"'),
            'default' => 'true',
        ),
        'all_tab_label' => array(
            'type'       => 'textfield',
            'full_width' => true,
            'heading'    => __('Tiêu đề tab "Tất cả"'),
            'default'    => 'Tất cả',
            'conditions' => 'show_all_tab == "true"',
        ),
        'term_ids' => array(
            'type'       => 'select',
            'heading'    => __('Danh mục hiển thị (bỏ trống = tất cả)'),
            'param_name' => 'term_ids',
            'full_width' => true,
            'default'    => '',
            'config'     => array(
                'multiple'    => true,
                'placeholder' => 'Chọn danh mục món ăn...',
                'termSelect'  => array(
                    'post_type'  => 'mon-an',
                    'taxonomies' => 'danh-muc-mon-an',
                ),
            ),
        ),
        'posts_per_tab' => array(
            'type'    => 'slider',
            'heading' => __('Số món mỗi tab (0 = tất cả)'),
            'default' => 6,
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
            'heading' => __('Thứ tự món ăn'),
            'default' => 'DESC',
            'options' => array(
                'DESC' => 'Giảm dần (DESC)',
                'ASC'  => 'Tăng dần (ASC)',
            ),
        ),
        'term_orderby' => array(
            'type'    => 'select',
            'heading' => __('Sắp xếp tab danh mục'),
            'default' => 'term_id',
            'options' => array(
                'term_id' => 'Theo thứ tự tạo',
                'name'    => 'Theo tên (A - Z)',
                'count'   => 'Nhiều món nhất trước',
            ),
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
            'heading'    => __('Class bổ sung'),
            'default'    => '',
        ),
    ),
));
