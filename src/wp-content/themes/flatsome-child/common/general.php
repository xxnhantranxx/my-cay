<?php
function my_acf_google_map_api( $api ){
    $api['key'] = 'AIzaSyAZ7905zkgVD40XM_IJwaJo_oCqWadKguU';
    return $api;
}
add_filter('acf/fields/google_map/api', 'my_acf_google_map_api');

//Cho phepos viết shortcode vào cf7
add_filter( 'wpcf7_form_elements', 'mycustom_wpcf7_form_elements' );

function mycustom_wpcf7_form_elements( $form ) {
$form = do_shortcode( $form );

return $form;
}

function filter_search_by_title($where, $wp_query) {
    global $wpdb;
    if ($search_term = $wp_query->get('s')) {
        $where .= " AND {$wpdb->posts}.post_title LIKE '%" . esc_sql($search_term) . "%'";
    }
    return $where;
}
add_filter('posts_where', 'filter_search_by_title', 10, 2);

// Loại bỏ tiền tố "Bảo vệ" khỏi tiêu đề post có mật khẩu
function remove_protected_title_format($format, $post) {
    // Return format chỉ có %s để không thêm tiền tố
    return '%s';
}
add_filter('protected_title_format', 'remove_protected_title_format', 10, 2);

// Thêm form password vào post có mật khẩu
function my_custom_password_form() {
    global $post;
    $label = 'pwbox-' . ( empty( $post->ID ) ? rand() : $post->ID );
    $output = '
    <div class="boldgrid-section">
        <div class="container">
            <form action="' . esc_url( site_url( 'wp-login.php?action=postpass', 'login_post' ) ) . '" class="form-inline post-password-form" method="post">
                <p>' . __( 'Nội dung này được bảo vệ bằng mật khẩu. Để xem nội dung này, vui lòng nhập mật khẩu của bạn bên dưới:' ) . '</p>
                <div class="password-form-group">
                    <input name="post_password" placeholder="Nhập mật khẩu" id="' . $label . '" type="password" size="20" class="form-control" />
                    <button type="submit" name="Submit" class="button-primary">' . esc_attr_x( 'Xem nội dung', 'post password form' ) . '</button>
                </div>
            </form>
        </div>';
    return $output;
}
add_filter('the_password_form', 'my_custom_password_form', 99);

add_filter('xmlrpc_enabled', '__return_false');

// 1. Tạo thêm cột "Ảnh" trước cột Tiêu đề
add_filter('manage_mon-an_posts_columns', function($columns) {
    $new_columns = [];
    foreach ($columns as $key => $title) {
        if ($key === 'title') {
            $new_columns['dish_thumb'] = 'Ảnh';
        }
        $new_columns[$key] = $title;
    }
    return $new_columns;
});

// 2. Lấy ảnh đại diện (Featured Image) đổ vào cột vừa tạo
add_action('manage_mon-an_posts_custom_column', function($column, $post_id) {
    if ($column !== 'dish_thumb') {
        return;
    }

    if (has_post_thumbnail($post_id)) {
        echo get_the_post_thumbnail($post_id, 'thumbnail');
    } else {
        echo '<span class="dish-thumb-empty">—</span>';
    }
}, 10, 2);

// 3. Căn chỉnh giao diện cột ảnh (chỉ load ở màn hình danh sách mon-an)
add_action('admin_head', function() {
    $screen = get_current_screen();
    if (!$screen || $screen->base !== 'edit' || $screen->post_type !== 'mon-an') {
        return;
    }
    ?>
    <style>
        .widefat th.column-dish_thumb,
        .widefat td.column-dish_thumb {
            width: 50px;
            text-align: center;
        }
        .widefat thead th.column-dish_thumb,
        .widefat tfoot th.column-dish_thumb {
            color: var(--wp-admin-theme-color, #2271b1);
        }
        .widefat td.column-dish_thumb {
            vertical-align: middle;
        }
        .widefat td.column-dish_thumb img {
            display: block;
            max-width: 100%;
            height: auto;
            margin: 0 auto;
        }
        .widefat td.column-dish_thumb .dish-thumb-empty {
            color: #999;
        }
    </style>
    <?php
});