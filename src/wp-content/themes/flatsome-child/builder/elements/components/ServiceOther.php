<?php
// name slug image: accordion, block, blog_posts, button, categories, countdown, divider, forms, grid, icon_box, image_box, lightbox, map, message_box, page_title, pages, payment-icons, play, product, row, search, share, section, slider, tabs, text, text_box, title, ux_banner, ux_gallery, ux_html, ux_image
$link_img = home_url().'/wp-content/themes/flatsome-child/img/admin/icon-builder/blog_posts.svg';
add_ux_builder_shortcode('ServiceOther', array(
    'name'      => __('Menu Nổ bật'),
    'category'  => __('BFF'),
    'priority'  => 7,
    'thumbnail' =>  $link_img,
    'overlay' => true,
    'options'   => array(
        'settings_options' => array(
            'type'    => 'group',
            'heading' => __( 'Cấu hình dữ liệu & Slider', 'flatsome' ),
            'description' => 'Sửa trong quản trị Tuỳ Chọn > <a target="blank" style="color:#9aa506" href="'.home_url().'/wp-admin/admin.php?page=slider-mon-an">Menu Món Nổi Bật</a>',
            'options' => array(
                'source' => array(
                    'type'    => 'select',
                    'heading' => __( 'Nguồn dữ liệu ACF', 'flatsome' ),
                    'default' => 'list_service_other',
                    'options' => array(
                        'list_service_other' => 'Menu nổi bật (list_service_other)',
                        'list_menu_store'    => 'Menu cửa hàng (list_menu_store)',
                    ),
                ),
                'rows' => array(
                    'type'    => 'radio-buttons',
                    'heading' => __( 'Số hàng Slider', 'flatsome' ),
                    'default' => 'one',
                    'options' => array(
                        'one' => array( 'title' => '1 hàng' ),
                        'two' => array( 'title' => '2 hàng' ),
                    ),
                ),
                'class' => array(
                    'type' => 'textfield',
                    'heading' => 'Class',
                    'full_width' => true,
                ),
            ),
        ),
    )
));

// Normalize legacy numeric rows values ("1"/"2") so UX Builder radio-buttons keep strict string match.
add_filter('ux_builder_preprocess_array_options', function ($options, $tag) {
    if ($tag === 'ServiceOther' && isset($options['rows'])) {
        if ((string) $options['rows'] === '1') {
            $options['rows'] = 'one';
        } elseif ((string) $options['rows'] === '2') {
            $options['rows'] = 'two';
        }
    }
    return $options;
}, 10, 2);