<?php
/**
 * Tệp xử lý các hàm AJAX
 */

// Đăng ký script cho tính năng live search
function register_live_search_scripts() {
    wp_enqueue_script('live-search', get_stylesheet_directory_uri() . '/js/web/LiveSearch.js', array('jquery'), '1.1', true);
    
    // Truyền biến AJAX URL và home URL vào JavaScript (tên riêng để tránh xung đột với ajax_object khác)
    wp_localize_script('live-search', 'live_search_object', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'home_url' => home_url()
    ));
}
add_action('wp_enqueue_scripts', 'register_live_search_scripts');

/**
 * Xử lý AJAX cho live search post, page, album (public read-only endpoint)
 */
function live_search_products_handler() {
    // Ghi log để debug (chỉ khi WP_DEBUG bật)
    if (defined('WP_DEBUG') && WP_DEBUG) {
        error_log('Live Search AJAX - Request received: ' . print_r($_POST, true));
    }
    
    // Lấy từ khóa tìm kiếm
    if (!isset($_POST['query'])) {
        wp_send_json_error(array(
            'message' => 'Query parameter is required.',
            'error_code' => 'missing_query'
        ), 400);
        return;
    }
    
    $query = sanitize_text_field(wp_unslash($_POST['query']));
    $query_length = function_exists('mb_strlen') ? mb_strlen($query, 'UTF-8') : strlen($query);
    
    // Kiểm tra nếu từ khóa tìm kiếm rỗng hoặc ít hơn 2 ký tự
    if (empty($query) || $query_length < 2) {
        wp_send_json_success(array(
            'found' => 0,
            'products' => array(),
        ));
        return;
    }
    
    try {
        // Thiết lập tham số tìm kiếm
        $args = array(
            'post_type'      => array('post', 'page', 'album', 'mon-an'),
            'post_status'    => 'publish',
            's'              => $query,
            'posts_per_page' => 4,
            'orderby'        => 'title',
            'order'          => 'ASC',
        );
        
        // Thực hiện tìm kiếm
        $search_query = new WP_Query($args);
        $total_found = $search_query->found_posts;
        $products = array();
        
        // Lấy dữ liệu kết quả
        if ($search_query->have_posts()) {
            while ($search_query->have_posts()) {
                $search_query->the_post();
                
                $post_type = get_post_type();
                $type_label = '';
                $excerpt_content = '';
                
                // Xác định nhãn và nội dung theo post type (giống như trong search.php)
                switch ($post_type) {
                    case 'post':
                        $type_label = 'Tin tức';
                        $excerpt_content = get_the_excerpt();
                        break;
                    case 'page':
                        $type_label = 'Trang';
                        $excerpt_content = get_the_excerpt();
                        break;
                    case 'album':
                        $type_label = 'Album';
                        $excerpt_content = get_field('description_album');
                        break;
                    case 'mon-an':
                        $type_label = 'Món ăn';
                        $raw_desc = function_exists('get_field')
                            ? get_field('desc_dish')
                            : get_post_meta(get_the_ID(), 'desc_dish', true);
                        $excerpt_content = is_scalar($raw_desc) ? wp_strip_all_tags((string) $raw_desc) : '';
                        break;
                }
                
                // Lấy thumbnail hoặc placeholder
                $thumbnail_url = '';
                if (has_post_thumbnail()) {
                    $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'thumbnail');
                } else {
                    $thumbnail_url = get_stylesheet_directory_uri() . '/img/image-plaholder.jpg';
                }
                
                $products[] = array(
                    'id' => get_the_ID(),
                    'title' => get_the_title(),
                    'permalink' => get_permalink(),
                    'thumbnail' => $thumbnail_url,
                    'type_label' => $type_label,
                    'excerpt' => $excerpt_content,
                );
            }
            wp_reset_postdata();
        }
        
        // Trả về kết quả dạng JSON
        wp_send_json_success(array(
            'found' => $total_found,
            'products' => $products,
        ));
        
    } catch (Exception $e) {
        // Ghi log lỗi
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log('Live Search AJAX - Exception: ' . $e->getMessage());
        }
        wp_send_json_error(array(
            'message' => 'An error occurred while searching.',
            'error_code' => 'search_exception'
        ), 500);
    }
}

// Đăng ký endpoint AJAX
add_action('wp_ajax_live_search_products', 'live_search_products_handler');
add_action('wp_ajax_nopriv_live_search_products', 'live_search_products_handler');

/**
 * Xử lý AJAX lọc danh mục cho component MenuSection.
 */
function menu_section_filter_handler()
{
    check_ajax_referer('menu_section_filter_nonce', 'nonce');

    if (!function_exists('menu_section_query_dishes')) {
        wp_send_json_error(array('message' => 'MenuSection component is unavailable.'), 500);
        return;
    }

    $term_id = isset($_POST['term_id']) ? absint(wp_unslash($_POST['term_id'])) : 0;
    $term = $term_id > 0 ? get_term($term_id, 'danh-muc-mon-an') : null;
    if (!$term || is_wp_error($term)) {
        wp_send_json_error(array('message' => 'Invalid or missing category.'), 400);
        return;
    }

    $posts_per_page = isset($_POST['posts_per_page']) ? absint(wp_unslash($_POST['posts_per_page'])) : 10;
    $orderby = isset($_POST['orderby']) ? sanitize_key(wp_unslash($_POST['orderby'])) : 'date';
    $order = isset($_POST['order']) ? sanitize_key(wp_unslash($_POST['order'])) : 'desc';
    $enable_link = isset($_POST['enable_link']) && wp_unslash($_POST['enable_link']) === 'yes';
    $btn_text = isset($_POST['btn_text']) ? sanitize_text_field(wp_unslash($_POST['btn_text'])) : '';

    $posts = menu_section_query_dishes($term_id, $posts_per_page, $orderby, $order);
    $meta = menu_section_resolve_meta($term_id, '', '', $btn_text, '', false);
    $cards_html = menu_section_render_slides($posts, $enable_link);

    wp_send_json_success(array(
        'title'        => $meta['title'],
        'description'  => wp_kses_post($meta['description']),
        'button_label' => $meta['button_label'],
        'button_url'   => $meta['button_url'],
        'cards_html'   => $cards_html,
    ));
}

add_action('wp_ajax_menu_section_filter', 'menu_section_filter_handler');
add_action('wp_ajax_nopriv_menu_section_filter', 'menu_section_filter_handler');