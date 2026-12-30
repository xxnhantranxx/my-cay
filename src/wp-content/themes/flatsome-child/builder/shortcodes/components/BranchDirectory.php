<?php

function branch_directory_get_cities($term_orderby)
{
    $allowed_orderby = array('name', 'count', 'term_id');
    $term_orderby = in_array($term_orderby, $allowed_orderby, true) ? $term_orderby : 'name';
    $order = ($term_orderby === 'count') ? 'DESC' : 'ASC';

    $cities = get_terms(array(
        'taxonomy'   => 'city_branch',
        'hide_empty' => false,
        'orderby'    => $term_orderby,
        'order'      => $order,
    ));

    return (!is_wp_error($cities) && is_array($cities)) ? $cities : array();
}

function branch_directory_get_branches($posts_per_page, $orderby, $order)
{
    $allowed_orderby = array('date', 'menu_order', 'title');
    $orderby = in_array($orderby, $allowed_orderby, true) ? $orderby : 'date';
    $order = strtoupper((string) $order) === 'DESC' ? 'DESC' : 'ASC';

    $limit = (int) $posts_per_page;
    $query_limit = $limit > 0 ? $limit : -1;

    $query = new WP_Query(array(
        'post_type'              => 'chi-nhanh',
        'post_status'            => 'publish',
        'posts_per_page'         => $query_limit,
        'orderby'                => $orderby,
        'order'                  => $order,
        'no_found_rows'          => true,
        'update_post_meta_cache' => true,
        'update_post_term_cache' => true,
    ));

    return $query->have_posts() ? $query->posts : array();
}

function BranchDirectory($atts, $content = null)
{
    static $script_rendered = false;

    extract(shortcode_atts(array(
        'title'          => 'Hệ thống chi nhánh',
        'subtitle'       => 'SEOUL DELI TRÊN TOÀN QUỐC',
        'filter_label'   => 'Tìm chi nhánh gần bạn',
        'placeholder'    => 'Chọn tỉnh/thành phố',
        'posts_per_page' => 0,
        'orderby'        => 'date',
        'order'          => 'ASC',
        'term_orderby'   => 'name',
        'class'          => '',
    ), $atts));

    $cities = branch_directory_get_cities($term_orderby);
    $branches = branch_directory_get_branches($posts_per_page, $orderby, $order);
    $wrapper_classes = trim('branch-directory ' . $class);

    ob_start();
?>
<div class="<?php echo esc_attr($wrapper_classes); ?>">
    <div class="branch-directory-header">
        <div class="branch-directory-heading">
            <?php if (trim((string) $title) !== '') : ?>
            <h2 class="branch-directory-title"><?php echo esc_html($title); ?></h2>
            <?php endif; ?>
            <?php if (trim((string) $subtitle) !== '') : ?>
            <p class="branch-directory-subtitle"><?php echo esc_html($subtitle); ?></p>
            <?php endif; ?>
        </div>

        <div class="branch-directory-search">
            <div class="branch-directory-search-label">
                <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                <span><?php echo esc_html($filter_label); ?></span>
            </div>

            <div class="branch-directory-select-wrap">
                <select class="branch-directory-select" aria-label="<?php echo esc_attr($placeholder); ?>">
                    <option value=""><?php echo esc_html($placeholder); ?></option>
                    <?php foreach ($cities as $city) : ?>
                    <option value="<?php echo esc_attr($city->slug); ?>">
                        <?php echo esc_html($city->name); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <i class="fa-solid fa-caret-down branch-directory-select-icon" aria-hidden="true"></i>
            </div>

            <button type="button" class="branch-directory-search-btn" aria-label="Tìm chi nhánh">
                <i class="fa-light fa-magnifying-glass" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <div class="branch-directory-body">
        <?php if (!empty($branches)) : ?>
        <div class="branch-directory-list">
            <?php foreach ($branches as $branch) :
                $post_id = $branch->ID;

                $raw_address = function_exists('get_field')
                    ? get_field('adress_branch', $post_id)
                    : get_post_meta($post_id, 'adress_branch', true);
                $address = (is_scalar($raw_address) && trim((string) $raw_address) !== '')
                    ? trim((string) $raw_address)
                    : get_the_title($post_id);

                $raw_hotline = function_exists('get_field')
                    ? get_field('hotline_branch', $post_id)
                    : get_post_meta($post_id, 'hotline_branch', true);
                $hotline = is_scalar($raw_hotline) ? trim((string) $raw_hotline) : '';

                $terms = get_the_terms($post_id, 'city_branch');
                $city_slugs = array();
                if (!is_wp_error($terms) && !empty($terms)) {
                    foreach ($terms as $term) {
                        $city_slugs[] = $term->slug;
                    }
                }
            ?>
            <a
                href="<?php echo esc_url(get_permalink($post_id)); ?>"
                class="branch-directory-item"
                title="<?php echo esc_attr($address); ?>"
                data-cities="<?php echo esc_attr(implode(' ', $city_slugs)); ?>"
            >
                <span class="branch-directory-num" aria-hidden="true"></span>
                <div class="branch-directory-info">
                    <span class="branch-directory-address"><?php echo esc_html($address); ?></span>
                    <?php if ($hotline !== '') : ?>
                    <span class="branch-directory-hotline"><?php echo esc_html($hotline); ?></span>
                    <?php endif; ?>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <p class="branch-directory-empty" style="display: none;">Chưa có chi nhánh nào tại khu vực này.</p>
        <?php else : ?>
        <p class="branch-directory-empty">Chưa có chi nhánh nào.</p>
        <?php endif; ?>
    </div>
</div>

<?php if (!$script_rendered) :
    $script_rendered = true;
?>
<script>
    (function () {
        function filterBranchDirectory(container, selectedCity) {
            var items = container.querySelectorAll('.branch-directory-item');
            var visibleCount = 0;

            items.forEach(function (item) {
                var rawCities = item.getAttribute('data-cities') || '';
                var cityList = rawCities ? rawCities.split(/\s+/) : [];
                var isMatch = !selectedCity || cityList.indexOf(selectedCity) !== -1;

                item.style.display = isMatch ? '' : 'none';
                if (isMatch) {
                    visibleCount++;
                }
            });

            var emptyEl = container.querySelector('.branch-directory-empty');
            if (emptyEl) {
                emptyEl.style.display = visibleCount === 0 ? '' : 'none';
            }
        }

        document.addEventListener('change', function (e) {
            if (!e.target || !e.target.classList.contains('branch-directory-select')) {
                return;
            }
            var container = e.target.closest('.branch-directory');
            if (!container) return;

            filterBranchDirectory(container, e.target.value);
        });

        document.addEventListener('click', function (e) {
            var btn = e.target.closest ? e.target.closest('.branch-directory-search-btn') : null;
            if (!btn) return;

            var container = btn.closest('.branch-directory');
            if (!container) return;

            var selectEl = container.querySelector('.branch-directory-select');
            if (!selectEl) return;

            filterBranchDirectory(container, selectEl.value);
            selectEl.focus();
        });
    })();
</script>
<?php endif; ?>
<?php
    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}

add_shortcode('BranchDirectory', 'BranchDirectory');
