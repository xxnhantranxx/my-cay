<?php

/**
 * Lấy danh sách term danh-muc-mon-an cho thanh tab lọc (giữ cả danh mục rỗng).
 */
function menu_section_get_terms($term_ids_raw, $term_orderby)
{
    $allowed_term_orderby = array('term_id', 'name', 'count');
    $term_orderby = in_array($term_orderby, $allowed_term_orderby, true) ? $term_orderby : 'term_id';
    $term_order = ($term_orderby === 'count') ? 'DESC' : 'ASC';

    $args = array(
        'taxonomy'   => 'danh-muc-mon-an',
        'hide_empty' => false,
        'orderby'    => $term_orderby,
        'order'      => $term_order,
    );

    $selected_ids = array_filter(array_map('absint', explode(',', (string) $term_ids_raw)));
    if (!empty($selected_ids)) {
        $args['include'] = $selected_ids;
    }

    $terms = get_terms($args);
    if (is_wp_error($terms) || !is_array($terms)) {
        return array();
    }

    return $terms;
}

/**
 * Query món ăn cho 1 danh mục cụ thể hoặc tất cả (term_id = 0).
 *
 * @return WP_Post[]
 */
function menu_section_query_dishes($term_id, $posts_per_page, $orderby, $order)
{
    $allowed_orderby = array('date', 'menu_order', 'title');
    $orderby = in_array($orderby, $allowed_orderby, true) ? $orderby : 'date';
    $order = strtoupper((string) $order) === 'ASC' ? 'ASC' : 'DESC';

    $limit = (int) $posts_per_page;
    $query_limit = $limit > 0 ? min($limit, 50) : -1;

    $args = array(
        'post_type'              => 'mon-an',
        'post_status'            => 'publish',
        'posts_per_page'         => $query_limit,
        'orderby'                => $orderby,
        'order'                  => $order,
        'no_found_rows'          => true,
        'update_post_meta_cache' => true,
        'update_post_term_cache' => false,
    );

    $term_id = absint($term_id);
    if ($term_id > 0) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'danh-muc-mon-an',
                'field'    => 'term_id',
                'terms'    => $term_id,
            ),
        );
    }

    $query = new WP_Query($args);
    return $query->have_posts() ? $query->posts : array();
}

/**
 * Tính toán heading, mô tả, label & URL nút "Xem tất cả" theo term đang chọn.
 *
 * @return array{title: string, description: string, button_label: string, button_url: string}
 */
function menu_section_resolve_meta($term_id, $default_title, $default_desc, $custom_btn_text, $all_link, $prefer_custom_meta = false)
{
    $term_id = absint($term_id);
    $default_title = trim((string) $default_title);
    $default_desc = trim((string) $default_desc);
    $custom_btn_text = trim((string) $custom_btn_text);
    $all_link = trim((string) $all_link);

    $term = null;
    if ($term_id > 0) {
        $fetched = get_term($term_id, 'danh-muc-mon-an');
        if ($fetched && !is_wp_error($fetched)) {
            $term = $fetched;
        }
    }

    if ($term) {
        $term_link = get_term_link($term);
        $button_url = (!is_wp_error($term_link) && !empty($term_link)) ? $term_link : '#';
        $term_name_lower = function_exists('mb_strtolower')
            ? mb_strtolower($term->name, 'UTF-8')
            : strtolower($term->name);

        return array(
            'title'        => ($prefer_custom_meta && $default_title !== '') ? $default_title : $term->name,
            'description'  => ($prefer_custom_meta && $default_desc !== '') ? $default_desc : $term->description,
            'button_label' => $custom_btn_text !== '' ? $custom_btn_text : ('Xem tất cả ' . $term_name_lower),
            'button_url'   => $button_url,
        );
    }

    $archive_link = get_post_type_archive_link('mon-an');
    $fallback_url = !empty($archive_link) ? $archive_link : '#';

    return array(
        'title'        => $default_title !== '' ? $default_title : 'Tất cả món ăn',
        'description'  => $default_desc,
        'button_label' => $custom_btn_text !== '' ? $custom_btn_text : 'Xem tất cả thực đơn',
        'button_url'   => $all_link !== '' ? $all_link : $fallback_url,
    );
}

/**
 * Render một card món ăn (.menu-section-card) dùng chung cho slider và taxonomy grid.
 */
function menu_section_render_card(WP_Post $post, $enable_link = false)
{
    $post_id = $post->ID;
    $title = get_the_title($post_id);
    $image_url = get_the_post_thumbnail_url($post_id, 'medium_large');

    $raw_price = function_exists('get_field')
        ? get_field('price_dish', $post_id)
        : get_post_meta($post_id, 'price_dish', true);

    $raw_desc = function_exists('get_field')
        ? get_field('desc_dish', $post_id)
        : get_post_meta($post_id, 'desc_dish', true);

    $price_str = is_scalar($raw_price) ? trim((string) $raw_price) : '';
    $desc_str = is_scalar($raw_desc) ? trim((string) $raw_desc) : '';

    $tag = $enable_link ? 'a' : 'div';
    $link_attr = $enable_link ? ' href="' . esc_url(get_permalink($post_id)) . '"' : '';

    ob_start();
    ?>
    <div class="menu-section-card">
        <<?php echo $tag; ?> class="menu-section-card-inner"<?php echo $link_attr; ?>>
            <?php if (!empty($image_url)) : ?>
            <div class="menu-section-card-img">
                <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy">
            </div>
            <?php endif; ?>
            <div class="menu-section-card-body">
                <?php if ($title !== '') : ?>
                <h3 class="menu-section-card-title"><?php echo esc_html($title); ?></h3>
                <?php endif; ?>
                <?php if ($desc_str !== '') : ?>
                <div class="menu-section-card-desc">
                    <p class="textLine-3"><?php echo wp_kses_post($desc_str); ?></p>
                </div>
                <?php endif; ?>
                <?php if ($price_str !== '') : ?>
                <div class="menu-section-card-price"><?php echo nl2br(esc_html($price_str)); ?></div>
                <?php endif; ?>
            </div>
        </<?php echo $tag; ?>>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * Render danh sách .swiper-slide chứa card món ăn dọc cho Swiper.
 *
 * @param WP_Post[] $posts
 */
function menu_section_render_slides(array $posts, $enable_link = false)
{
    if (empty($posts)) {
        return '<div class="swiper-slide menu-section-empty-slide"><p class="menu-section-empty">Chưa có món ăn nào trong danh mục này.</p></div>';
    }

    $html = '';
    foreach ($posts as $post) {
        $html .= '<div class="swiper-slide">' . menu_section_render_card($post, $enable_link) . '</div>';
    }
    return $html;
}

function MenuSection($atts, $content = null)
{
    static $instance = 0;
    $instance++;

    extract(shortcode_atts(array(
        'show_tabs'      => 'false',
        'tab_term_ids'   => '',
        'term_orderby'   => 'term_id',
        'term_id'        => '',
        'title'          => '',
        'description'    => '',
        'posts_per_page' => 10,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'show_button'    => 'true',
        'btn_text'       => '',
        'all_link'       => '',
        'enable_link'    => 'no',
        'class'          => '',
    ), $atts));

    $has_tabs = filter_var($show_tabs, FILTER_VALIDATE_BOOLEAN);
    $has_button = filter_var($show_button, FILTER_VALIDATE_BOOLEAN);
    $use_link = ($enable_link === 'yes');

    $current_term_id = absint($term_id);
    $tabs = array();

    if ($has_tabs) {
        $tab_terms = menu_section_get_terms($tab_term_ids, $term_orderby);
        $valid_term_ids = array();
        foreach ($tab_terms as $term) {
            $tid = (int) $term->term_id;
            $valid_term_ids[$tid] = true;
            $tabs[] = array(
                'term_id' => $tid,
                'label'   => $term->name,
            );
        }

        // Luôn đồng bộ term đang hiển thị với 1 tab hợp lệ (mặc định tab đầu tiên)
        if (!empty($tabs) && !isset($valid_term_ids[$current_term_id])) {
            $current_term_id = $tabs[0]['term_id'];
        }
    }

    $posts = menu_section_query_dishes($current_term_id, $posts_per_page, $orderby, $order);
    $meta = menu_section_resolve_meta($current_term_id, $title, $description, $btn_text, $all_link, !$has_tabs);
    $wrapper_classes = trim('menu-section ' . $class);
    $section_id = 'menu-section-' . $instance;

    ob_start();
?>
<div
    id="<?php echo esc_attr($section_id); ?>"
    class="<?php echo esc_attr($wrapper_classes); ?>"
    data-posts-per-page="<?php echo esc_attr((int) $posts_per_page); ?>"
    data-orderby="<?php echo esc_attr($orderby); ?>"
    data-order="<?php echo esc_attr($order); ?>"
    data-enable-link="<?php echo $use_link ? 'yes' : 'no'; ?>"
    data-btn-text="<?php echo esc_attr($btn_text); ?>"
>
    <?php if ($has_tabs && !empty($tabs)) : ?>
    <div class="menu-section-tabs-wrap">
        <button type="button" class="menu-section-tabs-arrow menu-section-tabs-prev" aria-label="Tab trước" hidden>
            <i class="fa-light fa-chevron-left" aria-hidden="true"></i>
        </button>
        <ul class="menu-section-tabs" role="tablist">
            <?php foreach ($tabs as $tab) :
                $is_active = ((int) $tab['term_id'] === $current_term_id);
            ?>
            <li class="menu-section-tab-item" role="presentation">
                <button
                    type="button"
                    class="menu-section-tab<?php echo $is_active ? ' is-active' : ''; ?>"
                    data-term-id="<?php echo esc_attr($tab['term_id']); ?>"
                    role="tab"
                    aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>"
                >
                    <?php echo esc_html($tab['label']); ?>
                </button>
            </li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="menu-section-tabs-arrow menu-section-tabs-next" aria-label="Tab tiếp theo" hidden>
            <i class="fa-light fa-chevron-right" aria-hidden="true"></i>
        </button>
    </div>
    <?php endif; ?>

    <div class="menu-section-header">
        <h2 class="menu-section-title"><?php echo esc_html($meta['title']); ?></h2>
        <div class="menu-section-desc"<?php echo trim((string) $meta['description']) === '' ? ' style="display:none;"' : ''; ?>>
            <?php echo wp_kses_post($meta['description']); ?>
        </div>
    </div>

    <div class="menu-section-slider-wrap">
        <div class="swiper menu-section-slider">
            <div class="swiper-wrapper">
                <?php echo menu_section_render_slides($posts, $use_link); ?>
            </div>
        </div>
        <button type="button" class="menu-section-nav menu-section-prev" aria-label="Món trước">
            <i class="fa-light fa-chevron-left" aria-hidden="true"></i>
        </button>
        <button type="button" class="menu-section-nav menu-section-next" aria-label="Món tiếp theo">
            <i class="fa-light fa-chevron-right" aria-hidden="true"></i>
        </button>
    </div>

    <?php if ($has_button) : ?>
    <div class="menu-section-footer">
        <?php
        echo ButtonBFF(array(
            'title'            => esc_html($meta['button_label']),
            'link'             => $meta['button_url'],
            'show_suffix_icon' => 'true',
            'suffix_icon'      => 'fa-light fa-arrow-right-long',
            'class'            => 'menu-section-btn',
        ));
        ?>
    </div>
    <?php endif; ?>
</div>
<?php
    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}

add_shortcode('MenuSection', 'MenuSection');
