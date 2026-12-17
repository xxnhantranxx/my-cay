<?php

//Cho phepos viết shortcode vào cf7
add_filter('wpcf7_form_elements', 'mycustom_wpcf7_form_elements');

function mycustom_wpcf7_form_elements($form)
{
    $form = do_shortcode($form);

    return $form;
}

function filter_search_by_title($where, $wp_query)
{
    global $wpdb;
    if ($search_term = $wp_query->get('s')) {
        $where .= " AND {$wpdb->posts}.post_title LIKE '%" . esc_sql($search_term) . "%'";
    }
    return $where;
}
add_filter('posts_where', 'filter_search_by_title', 10, 2);

// Loại bỏ tiền tố "Bảo vệ" khỏi tiêu đề post có mật khẩu
function remove_protected_title_format($format, $post)
{
    // Return format chỉ có %s để không thêm tiền tố
    return '%s';
}
add_filter('protected_title_format', 'remove_protected_title_format', 10, 2);

// Thêm form password vào post có mật khẩu
function my_custom_password_form()
{
    global $post;
    $label = 'pwbox-' . (empty($post->ID) ? rand() : $post->ID);
    $output = '
    <div class="boldgrid-section">
        <div class="container">
            <form action="' . esc_url(site_url('wp-login.php?action=postpass', 'login_post')) . '" class="form-inline post-password-form" method="post">
                <p>' . __('Nội dung này được bảo vệ bằng mật khẩu. Để xem nội dung này, vui lòng nhập mật khẩu của bạn bên dưới:') . '</p>
                <div class="password-form-group">
                    <input name="post_password" placeholder="Nhập mật khẩu" id="' . $label . '" type="password" size="20" class="form-control" />
                    <button type="submit" name="Submit" class="button-primary">' . esc_attr_x('Xem nội dung', 'post password form') . '</button>
                </div>
            </form>
        </div>';
    return $output;
}
add_filter('the_password_form', 'my_custom_password_form', 99);

add_filter('xmlrpc_enabled', '__return_false');

/**
 * =============================================
 * AJAX: Lọc & phân trang Event Schedule
 * =============================================
 */

// Đăng ký script cho trang archive event-schedule
function register_event_schedule_scripts()
{
    if (is_post_type_archive('event-schedule')) {
        wp_enqueue_script(
            'event-schedule-filter',
            get_stylesheet_directory_uri() . '/js/web/EventScheduleFilter.js',
            array('jquery'),
            filemtime(get_stylesheet_directory() . '/js/web/EventScheduleFilter.js'),
            true
        );

        wp_localize_script('event-schedule-filter', 'event_schedule_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('event_schedule_filter_nonce'),
        ));
    }

    if (is_post_type_archive('education')) {
        wp_enqueue_script(
            'education-filter',
            get_stylesheet_directory_uri() . '/js/web/EducationFilter.js',
            array('jquery'),
            filemtime(get_stylesheet_directory() . '/js/web/EducationFilter.js'),
            true
        );

        wp_localize_script('education-filter', 'education_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('education_filter_nonce'),
        ));
    }
}
add_action('wp_enqueue_scripts', 'register_event_schedule_scripts');

// Xử lý AJAX lọc event schedule
function ajax_filter_event_schedule()
{
    // Kiểm tra nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'event_schedule_filter_nonce')) {
        wp_send_json_error(array('message' => 'Xác thực thất bại.'), 403);
        return;
    }

    $paged         = isset($_POST['paged']) ? absint($_POST['paged']) : 1;
    $posts_per_page = 9;
    $filter_time     = isset($_POST['filter_time']) ? sanitize_text_field($_POST['filter_time']) : '';
    $filter_location = isset($_POST['filter_location']) ? sanitize_text_field($_POST['filter_location']) : '';
    $filter_category = isset($_POST['filter_category']) ? sanitize_text_field($_POST['filter_category']) : '';
    $filter_text     = isset($_POST['filter_text']) ? sanitize_text_field($_POST['filter_text']) : '';

    // Xây dựng WP_Query args
    $args = array(
        'post_type'      => 'event-schedule',
        'post_status'    => 'publish',
        'posts_per_page' => $posts_per_page,
        'paged'          => $paged,
        'orderby'        => 'date',
        'order'          => 'DESC',
    );

    // Meta query cho ACF fields
    $meta_query = array();

    if (!empty($filter_time)) {
        $meta_query[] = array(
            'key'     => 'time_event',
            'value'   => $filter_time,
            'compare' => '=',
        );
    }

    if (!empty($filter_location)) {
        $meta_query[] = array(
            'key'     => 'location_event',
            'value'   => $filter_location,
            'compare' => '=',
        );
    }

    if (count($meta_query) > 1) {
        $meta_query['relation'] = 'AND';
    }

    if (!empty($meta_query)) {
        $args['meta_query'] = $meta_query;
    }

    // Taxonomy query
    if (!empty($filter_category)) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'category-event-schedule',
                'field'    => 'slug',
                'terms'    => $filter_category,
            ),
        );
    }

    // Tìm kiếm theo tiêu đề
    if (!empty($filter_text)) {
        $args['s'] = $filter_text;
    }

    $query = new WP_Query($args);

    // Render HTML danh sách bài viết
    ob_start();
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $time_event     = get_field('time_event');
            $location_event = get_field('location_event');
            $thumbnail_url  = has_post_thumbnail()
                ? get_the_post_thumbnail_url(get_the_ID(), 'medium_large')
                : get_stylesheet_directory_uri() . '/img/image-plaholder.jpg';

            $categories = get_the_terms(get_the_ID(), 'category-event-schedule');
            $cat_name = '';
            if (!empty($categories) && !is_wp_error($categories)) {
                $cat_name = $categories[0]->name;
            }
?>
            <div class="item-event-schedule">
                <a href="<?php the_permalink(); ?>" class="event-link">
                    <div class="event-thumbnail">
                        <img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                        <div class="box-shape">
                            <?php if (!empty($time_event)) : ?>
                                <div class="event-meta-item event-time">
                                    <i class="fa-light fa-clock"></i>
                                    <span><?php echo esc_html($time_event); ?></span>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($location_event)) : ?>
                                <div class="event-meta-item event-location">
                                    <i class="fa-light fa-location-dot"></i>
                                    <span><?php echo esc_html($location_event); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="event-info">
                        <p class="name-category"><?php echo esc_html($cat_name); ?></p>
                        <h3 class="event-title textLine-2"><?php the_title(); ?></h3>
                        <?php
                        $excerpt = get_the_excerpt();
                        $excerpt_length = 30;
                        $excerpt_words = explode(' ', $excerpt);
                        $truncated_excerpt = implode(' ', array_slice($excerpt_words, 0, $excerpt_length));
                        echo '<p class="event-description textLine-3">' . esc_html($truncated_excerpt) . '</p>';
                        ?>
                    </div>
                </a>
            </div>
        <?php
        }
        wp_reset_postdata();
    } else {
        echo '<div class="event-no-results"><p>Không tìm thấy sự kiện nào phù hợp.</p></div>';
    }
    $html = ob_get_clean();

    $total_pages = $query->max_num_pages;

    wp_send_json_success(array(
        'html'       => $html,
        'found'      => $query->found_posts,
        'max_pages'  => $total_pages,
    ));
}
add_action('wp_ajax_filter_event_schedule', 'ajax_filter_event_schedule');
add_action('wp_ajax_nopriv_filter_event_schedule', 'ajax_filter_event_schedule');

/**
 * =============================================
 * AJAX: Lọc & phân trang Education
 * =============================================
 */
function ajax_filter_education()
{
    // Kiểm tra nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'education_filter_nonce')) {
        wp_send_json_error(array('message' => 'Xác thực thất bại.'), 403);
        return;
    }

    $paged               = isset($_POST['paged']) ? absint($_POST['paged']) : 1;
    $posts_per_page       = 6;
    $filter_chuong_trinh = isset($_POST['filter_chuong_trinh']) ? sanitize_text_field($_POST['filter_chuong_trinh']) : '';
    $filter_ngay_dang    = isset($_POST['filter_ngay_dang']) ? sanitize_text_field($_POST['filter_ngay_dang']) : '';
    $filter_text         = isset($_POST['filter_text']) ? sanitize_text_field($_POST['filter_text']) : '';

    $args = array(
        'post_type'      => 'education',
        'post_status'    => 'publish',
        'posts_per_page' => $posts_per_page,
        'paged'          => $paged,
        'orderby'        => 'date',
        'order'          => 'DESC',
    );

    // Lọc theo taxonomy "chuong-trinh"
    if (!empty($filter_chuong_trinh)) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'chuong-trinh',
                'field'    => 'slug',
                'terms'    => $filter_chuong_trinh,
            ),
        );
    }

    // Lọc theo ngày đăng bài (Tháng/Năm)
    if (!empty($filter_ngay_dang)) {
        list($year, $month) = explode('-', $filter_ngay_dang);
        $args['date_query'] = array(
            array(
                'year'  => intval($year),
                'month' => intval($month),
            ),
        );
    }

    // Tìm kiếm theo từ khóa (tiêu đề bài viết)
    if (!empty($filter_text)) {
        $args['s'] = $filter_text;
    }

    $query = new WP_Query($args);

    ob_start();
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();

            // Lấy các trường ACF
            $hoc_vien   = get_field('hoc_vien');
            $thoi_luong = get_field('thoi_luong');
            $danh_gia   = get_field('danh_gia');
            if (empty($danh_gia)) {
                $danh_gia = 5; // Mặc định là 5 sao
            }

            // Lấy danh mục chương trình đầu tiên
            $chuong_trinh_terms = get_the_terms(get_the_ID(), 'chuong-trinh');
            $term_name = '';
            if (!empty($chuong_trinh_terms) && !is_wp_error($chuong_trinh_terms)) {
                $term_name = $chuong_trinh_terms[0]->name;
            }

            $thumbnail_url = has_post_thumbnail()
                ? get_the_post_thumbnail_url(get_the_ID(), 'medium_large')
                : get_stylesheet_directory_uri() . '/img/image-plaholder.jpg';
        ?>
            <div class="item-education-card">
                <div class="education-image-col">
                    <a href="<?php the_permalink(); ?>" class="education-img-link">
                        <img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                    </a>
                </div>
                <div class="education-info-col">
                    <div class="education-meta-top">
                        <?php if (!empty($term_name)) : ?>
                            <span class="edu-term-tag"><?php echo esc_html($term_name); ?></span>
                        <?php endif; ?>

                        <div class="edu-rating">
                            <?php
                            for ($i = 1; $i <= 5; $i++) {
                                if ($i <= $danh_gia) {
                                    echo '<i class="fa-solid fa-star active-star"></i>';
                                } else {
                                    echo '<i class="fa-solid fa-star empty-star"></i>';
                                }
                            }
                            ?>
                        </div>

                        <?php if (!empty($hoc_vien)) : ?>
                            <span class="edu-meta-text edu-students">
                                <i class="fa-light fa-user-graduate"></i>
                                Học viên: <?php echo esc_html($hoc_vien); ?>
                            </span>
                        <?php endif; ?>

                        <?php if (!empty($thoi_luong)) : ?>
                            <span class="edu-meta-text edu-duration">
                                <i class="fa-light fa-clock"></i>
                                <?php echo esc_html($thoi_luong); ?>
                            </span>
                        <?php endif; ?>

                        <a href="<?php the_permalink(); ?>" class="edu-register-btn">
                            Đăng ký <i class="fa-light fa-arrow-right"></i>
                        </a>
                    </div>

                    <h3 class="education-title-heading">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h3>

                    <div class="education-excerpt">
                        <?php
                        $excerpt = get_the_excerpt();
                        $excerpt_length = 40;
                        $excerpt_words = explode(' ', $excerpt);
                        $truncated_excerpt = implode(' ', array_slice($excerpt_words, 0, $excerpt_length));
                        echo esc_html($truncated_excerpt) . '...';
                        ?>
                        <a href="<?php the_permalink(); ?>" class="edu-readmore">Xem thêm <i
                                class="fa-light fa-arrow-right-long"></i></a>
                    </div>
                </div>
            </div>
<?php
        }
        wp_reset_postdata();
    } else {
        echo '<div class="education-no-results"><p>Không tìm thấy khóa học nào phù hợp.</p></div>';
    }
    $html = ob_get_clean();

    $total_pages = $query->max_num_pages;

    wp_send_json_success(array(
        'html'      => $html,
        'found'     => $query->found_posts,
        'max_pages' => $total_pages,
    ));
}
add_action('wp_ajax_filter_education', 'ajax_filter_education');
add_action('wp_ajax_nopriv_filter_education', 'ajax_filter_education');
