<?php

/**
 * Lấy danh sách term của taxonomy danh-muc-mon-an (giữ cả danh mục rỗng).
 */
function menu_tabs_get_terms($term_ids_raw, $term_orderby)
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
 * Query món ăn 1 lần và gom nhóm theo term_id để tránh N+1 query.
 *
 * @return array{all: WP_Post[], by_term: array<int, WP_Post[]>}
 */
function menu_tabs_get_grouped_dishes($orderby, $order)
{
    $allowed_orderby = array('date', 'menu_order', 'title');
    $orderby = in_array($orderby, $allowed_orderby, true) ? $orderby : 'date';
    $order = strtoupper((string) $order) === 'ASC' ? 'ASC' : 'DESC';

    $query = new WP_Query(array(
        'post_type'              => 'mon-an',
        'post_status'            => 'publish',
        'posts_per_page'         => -1,
        'orderby'                => $orderby,
        'order'                  => $order,
        'no_found_rows'          => true,
        'update_post_meta_cache' => true,
        'update_post_term_cache' => true,
    ));

    $all_posts = array();
    $posts_by_term = array();

    if ($query->have_posts()) {
        foreach ($query->posts as $post) {
            $all_posts[] = $post;

            $post_terms = get_the_terms($post->ID, 'danh-muc-mon-an');
            if (is_wp_error($post_terms) || empty($post_terms)) {
                continue;
            }

            foreach ($post_terms as $term) {
                $posts_by_term[$term->term_id][] = $post;
            }
        }
    }

    return array(
        'all'     => $all_posts,
        'by_term' => $posts_by_term,
    );
}

/**
 * Render một card món ăn bằng chính shortcode CardProduct để giữ nguyên DOM và CSS.
 */
function menu_tabs_render_dish_card(WP_Post $post, $enable_link)
{
    $post_id = $post->ID;

    $raw_price = function_exists('get_field')
        ? get_field('price_dish', $post_id)
        : get_post_meta($post_id, 'price_dish', true);

    $raw_desc = function_exists('get_field')
        ? get_field('desc_dish', $post_id)
        : get_post_meta($post_id, 'desc_dish', true);

    $image_url = get_the_post_thumbnail_url($post_id, 'medium_large');

    return CardProduct(array(
        'img'         => $image_url ? $image_url : '',
        'title'       => get_the_title($post_id),
        'price'       => is_scalar($raw_price) ? esc_html((string) $raw_price) : '',
        'description' => is_scalar($raw_desc) ? wp_kses_post((string) $raw_desc) : '',
        'link'        => $enable_link ? get_permalink($post_id) : '',
    ));
}

function MenuTabs($atts, $content = null)
{
    static $instance = 0;
    $instance++;

    extract(shortcode_atts(array(
        'show_all_tab'  => 'true',
        'all_tab_label' => 'Tất cả',
        'term_ids'      => '',
        'posts_per_tab' => 6,
        'orderby'       => 'date',
        'order'         => 'DESC',
        'term_orderby'  => 'term_id',
        'enable_link'   => 'no',
        'class'         => '',
    ), $atts));

    $should_show_all = filter_var($show_all_tab, FILTER_VALIDATE_BOOLEAN);
    $all_label = trim((string) $all_tab_label) !== '' ? $all_tab_label : 'Tất cả';
    $limit = max(0, (int) $posts_per_tab);
    $use_link = ($enable_link === 'yes');

    $terms = menu_tabs_get_terms($term_ids, $term_orderby);
    if (!$should_show_all && empty($terms)) {
        return '';
    }

    $grouped_dishes = menu_tabs_get_grouped_dishes($orderby, $order);
    $id_prefix = $instance > 1 ? 'm' . $instance . '-' : '';

    // Chuẩn bị danh sách tab (tab nav + danh sách món tương ứng)
    $tabs = array();

    if ($should_show_all) {
        $all_posts = $grouped_dishes['all'];
        $selected_term_ids = array_filter(array_map('absint', explode(',', (string) $term_ids)));

        // Khi có lọc danh mục, giữ nguyên thứ tự $orderby/$order từ WP_Query cho tab "Tất cả"
        if (!empty($selected_term_ids)) {
            $allowed_post_ids = array();
            foreach ($terms as $term) {
                if (empty($grouped_dishes['by_term'][$term->term_id])) {
                    continue;
                }
                foreach ($grouped_dishes['by_term'][$term->term_id] as $dish) {
                    $allowed_post_ids[$dish->ID] = true;
                }
            }

            $all_posts = array_values(array_filter($grouped_dishes['all'], static function ($dish) use ($allowed_post_ids) {
                return isset($allowed_post_ids[$dish->ID]);
            }));
        }

        $tabs[] = array(
            'id'    => $id_prefix . sanitize_title($all_label),
            'label' => $all_label,
            'posts' => $limit > 0 ? array_slice($all_posts, 0, $limit) : $all_posts,
        );
    }

    $used_tab_ids = array();
    if (!empty($tabs)) {
        $used_tab_ids[$tabs[0]['id']] = true;
    }

    foreach ($terms as $term) {
        $base_id = $id_prefix . sanitize_title($term->slug);
        $tab_id = $base_id;
        $suffix = 2;
        while (isset($used_tab_ids[$tab_id])) {
            $tab_id = $base_id . '-' . $suffix;
            $suffix++;
        }
        $used_tab_ids[$tab_id] = true;

        $term_posts = isset($grouped_dishes['by_term'][$term->term_id])
            ? $grouped_dishes['by_term'][$term->term_id]
            : array();

        $tabs[] = array(
            'id'    => $tab_id,
            'label' => $term->name,
            'posts' => $limit > 0 ? array_slice($term_posts, 0, $limit) : $term_posts,
        );
    }

    $wrapper_classes = trim('tabbed-content tab_menu ' . $class);

    ob_start();
?>
<div class="<?php echo esc_attr($wrapper_classes); ?>">
    <ul class="nav nav-simple nav-uppercase nav-size-medium nav-left" role="tablist">
        <?php foreach ($tabs as $index => $tab) :
            $is_active = ($index === 0);
            $active_class = $is_active ? ' active' : '';
            $tabindex_attr = $is_active ? '' : ' tabindex="-1"';
        ?>
        <li id="tab-<?php echo esc_attr($tab['id']); ?>" class="tab<?php echo $active_class; ?> has-icon" role="presentation">
            <a href="#tab_<?php echo esc_attr($tab['id']); ?>"<?php echo $tabindex_attr; ?> role="tab" aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>" aria-controls="tab_<?php echo esc_attr($tab['id']); ?>">
                <span><?php echo esc_html($tab['label']); ?></span>
            </a>
        </li>
        <?php endforeach; ?>
    </ul>
    <div class="tab-panels">
        <?php foreach ($tabs as $index => $tab) :
            $is_active = ($index === 0);
            $active_class = $is_active ? ' active' : '';
        ?>
        <div id="tab_<?php echo esc_attr($tab['id']); ?>" class="panel<?php echo $active_class; ?> entry-content" role="tabpanel" aria-labelledby="tab-<?php echo esc_attr($tab['id']); ?>">
            <div class="Wraper">
                <?php if (!empty($tab['posts'])) : ?>
                    <?php foreach ($tab['posts'] as $dish_post) : ?>
                        <?php echo menu_tabs_render_dish_card($dish_post, $use_link); ?>
                    <?php endforeach; ?>
                <?php else : ?>
                    <p class="menu-tabs-empty">Chưa có món ăn nào trong danh mục này.</p>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php
    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}

add_shortcode('MenuTabs', 'MenuTabs');
