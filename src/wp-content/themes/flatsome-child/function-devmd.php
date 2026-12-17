<?php 
// Add All Css header
function style_core_devmd(){
    wp_register_style('css_screen_first', get_stylesheet_directory_uri() .'/css/first-devmd.css');
    wp_enqueue_style('css_screen_first');
    wp_register_style('slickcss', get_stylesheet_directory_uri() .'/css/slick.css');
    wp_enqueue_style('slickcss');
    wp_register_script('slickjs', get_stylesheet_directory_uri() . '/js/slick.js');
    wp_enqueue_script('slickjs');
    wp_register_script('customslickjs', get_stylesheet_directory_uri() . '/js/slick-custom.js');
    wp_enqueue_script('customslickjs');
}
add_action( 'wp_enqueue_scripts', 'style_core_devmd', 101 );

//Add All CSS AND SCRIPT TO FOOTER
function prefix_add_footer_styles() {
    wp_register_style('homecss', get_stylesheet_directory_uri() .'/css/custom-devmd.css');
    wp_enqueue_style('homecss');
    wp_register_style('childpage', get_stylesheet_directory_uri() .'/css/childpage-devmd.css');
    wp_enqueue_style('childpage');
    wp_register_style('responsive', get_stylesheet_directory_uri() .'/css/responsive-devmd.css');
    wp_enqueue_style('responsive');
    wp_register_script('jscore', get_stylesheet_directory_uri() . '/js/js-devmd.js');
    wp_enqueue_script('jscore');
};
add_action( 'get_footer', 'prefix_add_footer_styles' );

function nelio_max_image_size( $file ) {
    $size = $file['size'];
    $size = $size / 1024;
    $type = $file['type'];
    $is_image = strpos( $type, 'image' ) !== false;
    $limit = 2000;
    $limit_output = '2MB';

    if ( $is_image && $size > $limit ) {
        $file['error'] = 'Dung lượng ảnh vượt quá mức cho phép, vui lòng tải lên ảnh bé hơn ' . $limit_output;
    }//end if
    return $file;
}//end nelio_max_image_size()
add_filter( 'wp_handle_upload_prefilter', 'nelio_max_image_size' );

//** *Enable upload for webp image files.*/
function webp_upload_mimes($existing_mimes) {
    $existing_mimes['webp'] = 'image/webp';
    $existing_mimes['svg'] = 'image/svg+xml';
    return $existing_mimes;
}
add_filter('mime_types', 'webp_upload_mimes');

//Cho phép Upload định dang rar/ zip lên web
function zip_upload_mimes($existing_mimes = array()) {
    $existing_mimes['zip'] = 'application/zip';
    $existing_mimes['gz'] = 'application/x-gzip';
    $existing_mimes['rar'] = 'application/vnd.rar';
    return $existing_mimes;
}
add_filter('upload_mimes', 'zip_upload_mimes', 999, 1);

//** * Enable preview / thumbnail for webp image files.*/
function webp_is_displayable($result, $path) {
    if ($result === false) {
        $displayable_image_types = array( IMAGETYPE_WEBP );
        $info = @getimagesize( $path );

        if (empty($info)) {
            $result = false;
        } elseif (!in_array($info[2], $displayable_image_types)) {
            $result = false;
        } else {
            $result = true;
        }
    }

    return $result;
}
add_filter('file_is_displayable_image', 'webp_is_displayable', 10, 2);

if ( ! function_exists( 'hiepdesign_mce_text_sizes' ) ) {
    function hiepdesign_mce_text_sizes( $initArray ){
        $initArray['fontsize_formats'] = "9px 10px 12px 13px 14px 16px 17px 18px 19px 20px 21px 22px 24px 26px 28px 30px 32px 34px 36px 38px 40px 42px 44px 46px 48px 50px 52px 54px 56px 58px 60px 62px 64px 66px 68px 70px 72px 75px 78px 80px 85px 90px 96px 100px";
        return $initArray;
    }
    add_filter( 'tiny_mce_before_init', 'hiepdesign_mce_text_sizes', 99 );
}

add_action( 'init', function () {
    if ( function_exists( 'add_ux_builder_post_type' ) ) {
        add_ux_builder_post_type( 'giai-phap' );
        add_ux_builder_post_type( 'dich-vu' );
    }
} );

/*Creat Custom Post Type Solution*/
function cptui_register_my_cpts_solution() {
    $labels = [
        "name" => esc_html__( "Giải Pháp", "custom-post-type-ui" ),
        "singular_name" => esc_html__( "Giải Pháp", "custom-post-type-ui" ),
        "menu_name" => esc_html__( "Giải Pháp", "custom-post-type-ui" ),
        "all_items" => esc_html__( "Tất cả", "custom-post-type-ui" ),
        "add_new" => esc_html__( "Thêm mới", "custom-post-type-ui" ),
        "add_new_item" => esc_html__( "Thêm mới", "custom-post-type-ui" ),
        "edit_item" => esc_html__( "Sửa", "custom-post-type-ui" ),
        "new_item" => esc_html__( "Giải pháp mới", "custom-post-type-ui" ),
        "view_item" => esc_html__( "Xem", "custom-post-type-ui" ),
        "view_items" => esc_html__( "Xem", "custom-post-type-ui" ),
        "search_items" => esc_html__( "Tìm kiếm", "custom-post-type-ui" ),
        "not_found" => esc_html__( "Không tìm thấy giải pháp", "custom-post-type-ui" ),
        "not_found_in_trash" => esc_html__( "Không tìm thấy trong thùng rác", "custom-post-type-ui" ),
        "parent" => esc_html__( "Cha:", "custom-post-type-ui" ),
        "featured_image" => esc_html__( "Ảnh đại diện của giải pháp", "custom-post-type-ui" ),
        "set_featured_image" => esc_html__( "Chọn làm ảnh đại diện", "custom-post-type-ui" ),
        "remove_featured_image" => esc_html__( "Xoá ảnh đại diện giải pháp", "custom-post-type-ui" ),
        "use_featured_image" => esc_html__( "Sử dụng làm ảnh đại diện giải pháp", "custom-post-type-ui" ),
        "archives" => esc_html__( "Lưu trữ giải pháp", "custom-post-type-ui" ),
        "insert_into_item" => esc_html__( "Chèn", "custom-post-type-ui" ),
        "uploaded_to_this_item" => esc_html__( "Tải lên", "custom-post-type-ui" ),
        "filter_items_list" => esc_html__( "Lọc danh sách giải pháp", "custom-post-type-ui" ),
        "items_list_navigation" => esc_html__( "Danh sách giải pháp", "custom-post-type-ui" ),
        "items_list" => esc_html__( "Danh sách giải pháp", "custom-post-type-ui" ),
        "attributes" => esc_html__( "Thuộc tính giải pháp", "custom-post-type-ui" ),
        "name_admin_bar" => esc_html__( "Giải pháp", "custom-post-type-ui" ),
        "item_published" => esc_html__( "Đăng Giải Pháp", "custom-post-type-ui" ),
        "item_published_privately" => esc_html__( "Giải Pháp privately.", "custom-post-type-ui" ),
        "item_reverted_to_draft" => esc_html__( "Lư bản nháp", "custom-post-type-ui" ),
        "item_trashed" => esc_html__( "Thùng rác.", "custom-post-type-ui" ),
        "item_scheduled" => esc_html__( "Lên kế hoạch", "custom-post-type-ui" ),
        "item_updated" => esc_html__( "Cập nhật.", "custom-post-type-ui" ),
        "parent_item_colon" => esc_html__( "Cha:", "custom-post-type-ui" ),
    ];

    $args = [
        "label" => esc_html__( "Giải Pháp", "custom-post-type-ui" ),
        "labels" => $labels,
        "description" => "",
        "public" => true,
        "publicly_queryable" => true,
        "show_ui" => true,
        "show_in_rest" => true,
        "rest_base" => "",
        "rest_controller_class" => "WP_REST_Posts_Controller",
        "rest_namespace" => "wp/v2",
        "has_archive" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "delete_with_user" => false,
        "exclude_from_search" => false,
        "capability_type" => "post",
        "map_meta_cap" => true,
        "hierarchical" => true,
        "can_export" => false,
        "rewrite" => [ "slug" => "giai-phap", "with_front" => true ],
        "query_var" => true,
        "menu_icon" => "dashicons-networking",
        "supports" => [ "title", "editor", "thumbnail", "excerpt", "custom-fields", "page-attributes", "comments" ],
        "show_in_graphql" => false,
    ];

    register_post_type( "giai-phap", $args );
}
add_action( 'init', 'cptui_register_my_cpts_solution' );

/*Creat Custom Taxonomy Solution*/
function cptui_register_my_taxes_solution_cat() {
    $labels = [
        "name" => esc_html__( "Danh mục giải pháp", "custom-post-type-ui" ),
        "singular_name" => esc_html__( "Danh mục giải pháp", "custom-post-type-ui" ),
        "menu_name" => esc_html__( "Danh mục giải pháp", "custom-post-type-ui" ),
        "all_items" => esc_html__( "Tất cả", "custom-post-type-ui" ),
        "edit_item" => esc_html__( "Sửa", "custom-post-type-ui" ),
        "view_item" => esc_html__( "Xem", "custom-post-type-ui" ),
        "update_item" => esc_html__( "Cập nhật", "custom-post-type-ui" ),
        "add_new_item" => esc_html__( "Thêm mới", "custom-post-type-ui" ),
        "new_item_name" => esc_html__( "Tên danh mục giải pháp", "custom-post-type-ui" ),
        "parent_item" => esc_html__( "Danh mục giải pháp cha", "custom-post-type-ui" ),
        "parent_item_colon" => esc_html__( "Danh mục cha:", "custom-post-type-ui" ),
        "search_items" => esc_html__( "Tìm kiếm danh mục", "custom-post-type-ui" ),
        "popular_items" => esc_html__( "Danh mục phổ biến", "custom-post-type-ui" ),
        "separate_items_with_commas" => esc_html__( "Ngăn cách bằng dấu phẩy", "custom-post-type-ui" ),
        "add_or_remove_items" => esc_html__( "Thêm hoặc xoá danh mục giải pháp", "custom-post-type-ui" ),
        "choose_from_most_used" => esc_html__( "Chọn danh mục được sử dụng nhiều nhất", "custom-post-type-ui" ),
        "not_found" => esc_html__( "Không tìm thấy danh mục giải pháp", "custom-post-type-ui" ),
        "no_terms" => esc_html__( "Không có danh mục nào", "custom-post-type-ui" ),
        "items_list_navigation" => esc_html__( "Điều hướng danh sách danh mục dự án", "custom-post-type-ui" ),
        "items_list" => esc_html__( "Danh sách danh mục giải pháp", "custom-post-type-ui" ),
        "back_to_items" => esc_html__( "Quay lại", "custom-post-type-ui" ),
        "name_field_description" => esc_html__( "Tên xuất hiện trên trang web của bạn.", "custom-post-type-ui" ),
        "parent_field_description" => esc_html__( "Assign a parent term to create a hierarchy. The term Jazz, for example, would be the parent of Bebop and Big Band.", "custom-post-type-ui" ),
        "slug_field_description" => esc_html__( "The slug is the URL-friendly version of the name. It is usually all lowercase and contains only letters, numbers, and hyphens.", "custom-post-type-ui" ),
        "desc_field_description" => esc_html__( "The description is not prominent by default; however, some themes may show it.", "custom-post-type-ui" ),
    ];

    
    $args = [
        "label" => esc_html__( "Danh mục giải pháp", "custom-post-type-ui" ),
        "labels" => $labels,
        "public" => true,
        "publicly_queryable" => true,
        "hierarchical" => true,
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "query_var" => true,
        "rewrite" => [ 'slug' => 'solutions', 'with_front' => true,  'hierarchical' => true, ],
        "show_admin_column" => true,
        "show_in_rest" => true,
        "show_tagcloud" => false,
        "rest_base" => "solutions",
        "rest_controller_class" => "WP_REST_Terms_Controller",
        "rest_namespace" => "wp/v2",
        "show_in_quick_edit" => false,
        "sort" => true,
        "show_in_graphql" => false,
    ];
    register_taxonomy( "solutions", [ "giai-phap" ], $args );
}
add_action( 'init', 'cptui_register_my_taxes_solution_cat' );


/*Creat Custom Post Type Service*/
function cptui_register_my_cpts_service() {
    $labels = [
        "name" => esc_html__( "Dịch Vụ", "custom-post-type-ui" ),
        "singular_name" => esc_html__( "Dịch Vụ", "custom-post-type-ui" ),
        "menu_name" => esc_html__( "Dịch Vụ", "custom-post-type-ui" ),
        "all_items" => esc_html__( "Tất cả", "custom-post-type-ui" ),
        "add_new" => esc_html__( "Thêm mới", "custom-post-type-ui" ),
        "add_new_item" => esc_html__( "Thêm mới", "custom-post-type-ui" ),
        "edit_item" => esc_html__( "Sửa", "custom-post-type-ui" ),
        "new_item" => esc_html__( "Dịch Vụ mới", "custom-post-type-ui" ),
        "view_item" => esc_html__( "Xem", "custom-post-type-ui" ),
        "view_items" => esc_html__( "Xem", "custom-post-type-ui" ),
        "search_items" => esc_html__( "Tìm kiếm", "custom-post-type-ui" ),
        "not_found" => esc_html__( "Không tìm thấy Dịch Vụ", "custom-post-type-ui" ),
        "not_found_in_trash" => esc_html__( "Không tìm thấy trong thùng rác", "custom-post-type-ui" ),
        "parent" => esc_html__( "Cha:", "custom-post-type-ui" ),
        "featured_image" => esc_html__( "Ảnh đại diện của Dịch vụ", "custom-post-type-ui" ),
        "set_featured_image" => esc_html__( "Chọn làm ảnh đại diện", "custom-post-type-ui" ),
        "remove_featured_image" => esc_html__( "Xoá ảnh đại diện dịch vụ", "custom-post-type-ui" ),
        "use_featured_image" => esc_html__( "Sử dụng làm ảnh đại diện dịch vụ", "custom-post-type-ui" ),
        "archives" => esc_html__( "Lưu trữ Dịch vụ", "custom-post-type-ui" ),
        "insert_into_item" => esc_html__( "Chèn", "custom-post-type-ui" ),
        "uploaded_to_this_item" => esc_html__( "Tải lên", "custom-post-type-ui" ),
        "filter_items_list" => esc_html__( "Lọc danh sách dịch vụ", "custom-post-type-ui" ),
        "items_list_navigation" => esc_html__( "Danh sách dịch vụ", "custom-post-type-ui" ),
        "items_list" => esc_html__( "Danh sách dịch vụ", "custom-post-type-ui" ),
        "attributes" => esc_html__( "Thuộc tính dịch vụ", "custom-post-type-ui" ),
        "name_admin_bar" => esc_html__( "Dịch vụ", "custom-post-type-ui" ),
        "item_published" => esc_html__( "Đăng dịch vụ", "custom-post-type-ui" ),
        "item_published_privately" => esc_html__( "Dịch vụ privately.", "custom-post-type-ui" ),
        "item_reverted_to_draft" => esc_html__( "Lư bản nháp", "custom-post-type-ui" ),
        "item_trashed" => esc_html__( "Thùng rác.", "custom-post-type-ui" ),
        "item_scheduled" => esc_html__( "Lên kế hoạch", "custom-post-type-ui" ),
        "item_updated" => esc_html__( "Cập nhật.", "custom-post-type-ui" ),
        "parent_item_colon" => esc_html__( "Cha:", "custom-post-type-ui" ),
    ];

    $args = [
        "label" => esc_html__( "Dịch Vụ", "custom-post-type-ui" ),
        "labels" => $labels,
        "description" => "",
        "public" => true,
        "publicly_queryable" => true,
        "show_ui" => true,
        "show_in_rest" => true,
        "rest_base" => "",
        "rest_controller_class" => "WP_REST_Posts_Controller",
        "rest_namespace" => "wp/v2",
        "has_archive" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "delete_with_user" => false,
        "exclude_from_search" => false,
        "capability_type" => "post",
        "map_meta_cap" => true,
        "hierarchical" => true,
        "can_export" => false,
        "rewrite" => [ "slug" => "dich-vu", "with_front" => true ],
        "query_var" => true,
        "menu_icon" => "dashicons-cloud-saved",
        "supports" => [ "title", "editor", "thumbnail", "excerpt", "custom-fields", "page-attributes", "comments" ],
        "show_in_graphql" => false,
    ];

    register_post_type( "dich-vu", $args );
}
add_action( 'init', 'cptui_register_my_cpts_service' );

/*Creat Custom Taxonomy Solution*/
function cptui_register_my_taxes_service_cat() {
    $labels = [
        "name" => esc_html__( "Danh mục dịch vụ", "custom-post-type-ui" ),
        "singular_name" => esc_html__( "Danh mục dịch vụ", "custom-post-type-ui" ),
        "menu_name" => esc_html__( "Danh mục dịch vụ", "custom-post-type-ui" ),
        "all_items" => esc_html__( "Tất cả", "custom-post-type-ui" ),
        "edit_item" => esc_html__( "Sửa", "custom-post-type-ui" ),
        "view_item" => esc_html__( "Xem", "custom-post-type-ui" ),
        "update_item" => esc_html__( "Cập nhật", "custom-post-type-ui" ),
        "add_new_item" => esc_html__( "Thêm mới", "custom-post-type-ui" ),
        "new_item_name" => esc_html__( "Tên danh mục dịch vụ", "custom-post-type-ui" ),
        "parent_item" => esc_html__( "Danh mục dịch vụ cha", "custom-post-type-ui" ),
        "parent_item_colon" => esc_html__( "Danh mục cha:", "custom-post-type-ui" ),
        "search_items" => esc_html__( "Tìm kiếm danh mục", "custom-post-type-ui" ),
        "popular_items" => esc_html__( "Danh mục phổ biến", "custom-post-type-ui" ),
        "separate_items_with_commas" => esc_html__( "Ngăn cách bằng dấu phẩy", "custom-post-type-ui" ),
        "add_or_remove_items" => esc_html__( "Thêm hoặc xoá danh mục dịch vụ", "custom-post-type-ui" ),
        "choose_from_most_used" => esc_html__( "Chọn danh mục được sử dụng nhiều nhất", "custom-post-type-ui" ),
        "not_found" => esc_html__( "Không tìm thấy danh mục dịch vụ", "custom-post-type-ui" ),
        "no_terms" => esc_html__( "Không có danh mục nào", "custom-post-type-ui" ),
        "items_list_navigation" => esc_html__( "Điều hướng danh sách danh mục dịch vụ", "custom-post-type-ui" ),
        "items_list" => esc_html__( "Danh sách danh mục dịch vụ", "custom-post-type-ui" ),
        "back_to_items" => esc_html__( "Quay lại", "custom-post-type-ui" ),
        "name_field_description" => esc_html__( "Tên xuất hiện trên trang web của bạn.", "custom-post-type-ui" ),
        "parent_field_description" => esc_html__( "Assign a parent term to create a hierarchy. The term Jazz, for example, would be the parent of Bebop and Big Band.", "custom-post-type-ui" ),
        "slug_field_description" => esc_html__( "The slug is the URL-friendly version of the name. It is usually all lowercase and contains only letters, numbers, and hyphens.", "custom-post-type-ui" ),
        "desc_field_description" => esc_html__( "The description is not prominent by default; however, some themes may show it.", "custom-post-type-ui" ),
    ];

    
    $args = [
        "label" => esc_html__( "Danh mục giải pháp", "custom-post-type-ui" ),
        "labels" => $labels,
        "public" => true,
        "publicly_queryable" => true,
        "hierarchical" => true,
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "query_var" => true,
        "rewrite" => [ 'slug' => 'services', 'with_front' => true,  'hierarchical' => true, ],
        "show_admin_column" => true,
        "show_in_rest" => true,
        "show_tagcloud" => false,
        "rest_base" => "services",
        "rest_controller_class" => "WP_REST_Terms_Controller",
        "rest_namespace" => "wp/v2",
        "show_in_quick_edit" => false,
        "sort" => true,
        "show_in_graphql" => false,
    ];
    register_taxonomy( "services", [ "dich-vu" ], $args );
}
add_action( 'init', 'cptui_register_my_taxes_service_cat' );

function order_cusotm_post_type( $wp_query ) {
  if (is_admin()) {
    // Get the post type from the query
    $post_type = $wp_query->query['post_type'];
    if ( $post_type == 'giai-phap' || $post_type == 'dich-vu') {
      $wp_query->set('orderby', 'date');
      $wp_query->set('order', 'DESC');
    }
  }
}
add_filter('pre_get_posts', 'order_cusotm_post_type');

add_filter( 'pre_get_posts', 'order_custom_taxonomy_devmd' );
function order_custom_taxonomy_devmd( $query ) {
    if ( !is_admin() && $query->is_main_query() && is_tax('solutions') || is_tax('services')) {
        $query->set( 'orderby','date');
        $query->set( 'order','DESC');
    }
    return $query;
}

if( function_exists('acf_add_options_page') ) {
    acf_add_options_page(array(
        'page_title'    => 'Options',
        'menu_title'    => 'Options',
        'menu_slug'     => 'theme-general-settings',
        'capability'    => 'edit_posts',
        'redirect'      => false
    ));
    acf_add_options_sub_page(array(
        'page_title'    => 'BreadCrumd',
        'menu_title'    => 'BreadCrumd',
        'parent_slug'   => 'theme-general-settings',
    ));
    acf_add_options_sub_page(array(
        'page_title'    => 'Gallery Khách Hàng',
        'menu_title'    => 'Gallery Khách Hàng',
        'parent_slug'   => 'theme-general-settings',
    ));
    acf_add_options_sub_page(array(
        'page_title'    => 'Gallery Đối Tác',
        'menu_title'    => 'Gallery Đối Tác',
        'parent_slug'   => 'theme-general-settings',
    ));
}

function layout_service_solution(){ ?>
    <div class="col post-item ItemCustomPost">
        <div class="col-inner">
            <div class="box box-vertical box-text-bottom box-blog-post has-hover">
                <div class="box-image">
                    <div class="image-cover" style="padding-top:60%;">
                        <a href="<?php the_permalink(); ?>" class="plain" aria-label="<?php the_title(); ?>">
                            <?php the_post_thumbnail(); ?>
                        </a>
                    </div>
                </div>
                <div class="box-text text-left">
                    <div class="box-text-inner blog-post-inner">
                        <h5 class="post-title is-large ">
                            <a href="<?php the_permalink(); ?>" class="plain" aria-label="<?php the_title(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h5>
                        <p class="from_the_blog_excerpt ">
                            <?php $the_excerpt = get_the_excerpt(); echo flatsome_string_limit_words($the_excerpt, 60); ?>            
                        </p>
                        <div class="btnViewMore">
                            <a class="aviewpostsolu" href="<?php the_permalink(); ?>">Tìm hiểu thêm</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php }


function getPostViews($postID, $is_single = true){
   global $post;
   if(!$postID) $postID = $post->ID;
    $count_key = 'post_views_count';
    $count = get_post_meta($postID, $count_key, true);
    if(!$is_single){
        return '<span class="svl_show_count_only">'.$count.' Views</span>';
    }
    $nonce = wp_create_nonce('devvn_count_post');
    if($count == "0"){
        delete_post_meta($postID, $count_key);
        add_post_meta($postID, $count_key, '0');
        return '<span class="svl_post_view_count" data-id="'.$postID.'" data-nonce="'.$nonce.'">0 View</span>';
    }
    return '<span class="svl_post_view_count" data-id="'.$postID.'" data-nonce="'.$nonce.'">'.$count.' Views</span>';
}
function setPostViews($postID) {
    $count_key = 'post_views_count';
    $count = get_post_meta($postID, $count_key, true);
    if($count == "0" || empty($count) || !isset($count)){
        add_post_meta($postID, $count_key, 1);
        update_post_meta($postID, $count_key, 1);
    }else{
        $count++;
        update_post_meta($postID, $count_key, $count);
    }
}
add_action( 'wp_ajax_svl-ajax-counter', 'svl_ajax_callback' );
add_action( 'wp_ajax_nopriv_svl-ajax-counter', 'svl_ajax_callback' );
function svl_ajax_callback() {
    if ( !wp_verify_nonce( $_REQUEST['nonce'], "devvn_count_post")) {
        exit();
    }
    $count = 0;
   if ( isset( $_GET['p'] ) ) {
      global $post;
      $postID = intval($_GET['p']);
      $post = get_post( $postID );
      if($post && !empty($post) && !is_wp_error($post)){
         setPostViews($post->ID);
         $count_key = 'post_views_count';
          $count = get_post_meta($postID, $count_key, true);
      }
   }
   die($count.' Views');
}
add_action( 'wp_footer', 'svl_ajax_script', PHP_INT_MAX );
function svl_ajax_script() {
   if(!is_single()) return;
   ?>
   <script>
   (function($){
      $(document).ready( function() {
         $('.svl_post_view_count').each( function( i ) {
            var $id = $(this).data('id');
            var $nonce = $(this).data('nonce');
            var t = this;
            $.get('<?php echo admin_url( 'admin-ajax.php' ); ?>?action=svl-ajax-counter&nonce='+$nonce+'&p='+$id, function( html ) {
               $(t).html( html );
            });
         });
      });
   })(jQuery);
   </script>
   <?php
}

add_filter('manage_posts_columns', 'posts_column_views');
add_action('manage_posts_custom_column', 'posts_custom_column_views',5,2);
function posts_column_views($defaults){
    $defaults['post_views'] = __( 'Views' , '' );
    return $defaults;
}
function posts_custom_column_views($column_name, $id){
    if( $column_name === 'post_views' ) {
        echo getPostViews( get_the_ID(), false);
    }
}


if ( function_exists('register_sidebar') ) {
    $sidebar1 = array(
        'id' => 'sidebar_solution',
        'before_widget' => '<aside class="widget %2$s">',
        'after_widget' => '</aside>',
        'before_title' => '<span class="widget-title">',
        'after_title' => '</span>',        
        'name'=>__( 'Sidebar Giải Pháp', 'textdomain' ),
    );  
    $sidebar2 = array(
        'id' => 'sidebar_service',
        'before_widget' => '<aside class="widget %2$s">',
        'after_widget' => '</aside>',
        'before_title' => '<span class="widget-title">',
        'after_title' => '</span>',        
        'name'=>__( 'Sidebar Dịch Vụ', 'textdomain' ),  
    );
    register_sidebar($sidebar1);
    register_sidebar($sidebar2);
}