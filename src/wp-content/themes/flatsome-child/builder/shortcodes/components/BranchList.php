<?php
function BranchList($atts, $content = null)
{
    static $script_rendered = false;

    extract(shortcode_atts(array(
        'class'       => '',
        'title'       => 'Tìm chi nhánh gần bạn',
        'placeholder' => 'Chọn tỉnh/thành phố',
        'btn_text'    => 'Xem tất cả chi nhánh trên bản đồ',
        'link'        => '',
        'orderby'     => 'count',
    ), $atts));

    $allowed_orderby = array('count', 'name', 'term_id');
    $orderby = in_array($orderby, $allowed_orderby, true) ? $orderby : 'count';
    $order = ($orderby === 'count') ? 'DESC' : 'ASC';

    // Lấy toàn bộ taxonomy city_branch kể cả thành phố chưa có chi nhánh nào (hide_empty => false)
    $cities = get_terms(array(
        'taxonomy'   => 'city_branch',
        'hide_empty' => false,
        'orderby'    => $orderby,
        'order'      => $order,
    ));

    if (is_wp_error($cities) || !is_array($cities)) {
        $cities = array();
    }

    $cta_url = trim((string) $link) !== '' ? $link : get_post_type_archive_link('chi-nhanh');
    if (empty($cta_url)) {
        $cta_url = '#';
    }

    ob_start();
?>
<div class="branch-finder <?php echo esc_attr($class); ?>">
    <div class="branch-finder-header">
        <div class="branch-finder-heading">
            <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
            <span><?php echo esc_html($title); ?></span>
        </div>

        <div class="branch-finder-select-wrap">
            <select class="branch-finder-select" aria-label="<?php echo esc_attr($placeholder); ?>">
                <option value=""><?php echo esc_html($placeholder); ?></option>
                <?php foreach ($cities as $city) : ?>
                    <option value="<?php echo esc_attr($city->slug); ?>">
                        <?php echo esc_html($city->name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <i class="fa-solid fa-caret-down branch-finder-select-icon" aria-hidden="true"></i>
        </div>
    </div>

    <div class="branch-finder-list">
        <?php if (!empty($cities)) : ?>
            <?php foreach ($cities as $city) :
                $count = (int) $city->count;
                $formatted_count = ($count > 0 && $count < 10) ? '0' . $count : (string) $count;
                $term_link = get_term_link($city);
                if (is_wp_error($term_link)) {
                    $term_link = '#';
                }
            ?>
                <a href="<?php echo esc_url($term_link); ?>" class="branch-finder-item" data-city="<?php echo esc_attr($city->slug); ?>">
                    <span class="branch-finder-city"><?php echo esc_html($city->name); ?></span>
                    <span class="branch-finder-count"><?php echo esc_html($formatted_count); ?> chi nhánh</span>
                    <i class="fa-light fa-chevron-right branch-finder-arrow" aria-hidden="true"></i>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <?php if (trim((string) $btn_text) !== '') : ?>
        <div class="branch-finder-footer">
            <a href="<?php echo esc_url($cta_url); ?>" class="branch-finder-btn">
                <i class="fa-light fa-map-location-dot" aria-hidden="true"></i>
                <span><?php echo esc_html($btn_text); ?></span>
                <i class="fa-light fa-arrow-right-long" aria-hidden="true"></i>
            </a>
        </div>
    <?php endif; ?>
</div>

<?php if (!$script_rendered) :
    $script_rendered = true;
?>
<script>
    document.addEventListener('change', function (e) {
        if (!e.target || !e.target.classList.contains('branch-finder-select')) {
            return;
        }
        var container = e.target.closest('.branch-finder');
        if (!container) return;

        var selected = e.target.value;
        var items = container.querySelectorAll('.branch-finder-item');
        items.forEach(function (item) {
            if (!selected || item.getAttribute('data-city') === selected) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    });
</script>
<?php endif; ?>
<?php
    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}

add_shortcode('BranchList', 'BranchList');
