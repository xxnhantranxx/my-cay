<?php
get_header();

if (have_posts()) :
    while (have_posts()) :
        the_post();

        $post_id = get_the_ID();
        $branch_title = get_the_title($post_id);

        // Taxonomy city_branch
        $terms = get_the_terms($post_id, 'city_branch');
        $primary_term = (!is_wp_error($terms) && !empty($terms)) ? $terms[0] : null;
        $primary_term_link = '';
        if ($primary_term) {
            $raw_term_link = get_term_link($primary_term);
            $primary_term_link = (!is_wp_error($raw_term_link) && !empty($raw_term_link)) ? $raw_term_link : '';
        }

        $banner_title = $primary_term ? ('Chi nhánh ' . $primary_term->name) : 'Chi nhánh';

        echo do_shortcode('[section label="Banner Top" padding="0px" class="section_page_banner"]
            [BannerWebsite img="388" class="banner-page"]
                <h2>' . esc_html($banner_title) . '</h2>
            [/BannerWebsite]
        [/section]');

        // ACF fields
        $raw_address = function_exists('get_field')
            ? get_field('adress_branch', $post_id)
            : get_post_meta($post_id, 'adress_branch', true);
        $address = (is_scalar($raw_address) && trim((string) $raw_address) !== '')
            ? trim((string) $raw_address)
            : $branch_title;

        $raw_hotline = function_exists('get_field')
            ? get_field('hotline_branch', $post_id)
            : get_post_meta($post_id, 'hotline_branch', true);
        $hotline = is_scalar($raw_hotline) ? trim((string) $raw_hotline) : '';
        $hotline_href = $hotline !== '' ? preg_replace('/[^0-9+]/', '', $hotline) : '';

        $raw_map = function_exists('get_field')
            ? get_field('map_branch', $post_id)
            : get_post_meta($post_id, 'map_branch', true);
        $lat = null;
        $lng = null;
        if (is_array($raw_map) && isset($raw_map['lat'], $raw_map['lng']) && is_numeric($raw_map['lat']) && is_numeric($raw_map['lng'])) {
            $lat = (float) $raw_map['lat'];
            $lng = (float) $raw_map['lng'];
        }

        if ($lat !== null && $lng !== null) {
            $direction_url = 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($lat . ',' . $lng);
        } else {
            $direction_url = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($address);
        }

        $archive_url = get_post_type_archive_link('chi-nhanh');
        if (empty($archive_url)) {
            $archive_url = home_url('/');
        }

        // Google Maps API key từ filter ACF (general.php)
        $gmap_api = apply_filters('acf/fields/google_map/api', array('key' => ''));
        $gmap_key = isset($gmap_api['key']) ? trim((string) $gmap_api['key']) : '';

        $has_editor_content = trim((string) get_post_field('post_content', $post_id)) !== '';
?>

<section class="section SingleBranchMain">
    <div class="section-bg fill"></div>
    <div class="section-content relative">
        <div class="row row-small sb-r1">
            <div class="col large-5 medium-12 small-12 pb-0 sb-col-info">
                <div class="col-inner">
                    <div class="sb-info-card">
                        <a href="<?php echo esc_url($archive_url); ?>" class="sb-back-link">
                            <i class="fa-light fa-arrow-left-long" aria-hidden="true"></i>
                            <span>Tất cả chi nhánh</span>
                        </a>

                        <?php if ($primary_term) : ?>
                            <div class="sb-badge-wrap">
                                <?php if ($primary_term_link !== '') : ?>
                                    <a href="<?php echo esc_url($primary_term_link); ?>" class="sb-city-badge">
                                        <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                                        <span><?php echo esc_html($primary_term->name); ?></span>
                                    </a>
                                <?php else : ?>
                                    <span class="sb-city-badge">
                                        <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                                        <span><?php echo esc_html($primary_term->name); ?></span>
                                    </span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <h1 class="sb-title"><?php echo esc_html($branch_title); ?></h1>

                        <?php if (has_post_thumbnail($post_id)) : ?>
                            <div class="sb-thumb">
                                <?php echo get_the_post_thumbnail($post_id, 'large'); ?>
                            </div>
                        <?php endif; ?>

                        <div class="sb-meta-list">
                            <div class="sb-meta-item">
                                <span class="sb-meta-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
                                <div class="sb-meta-body">
                                    <span class="sb-meta-label">Địa chỉ</span>
                                    <p class="sb-meta-value"><?php echo esc_html($address); ?></p>
                                    <button
                                        type="button"
                                        class="sb-copy-btn"
                                        data-copy="<?php echo esc_attr($address); ?>"
                                    >
                                        <i class="fa-light fa-copy" aria-hidden="true"></i>
                                        <span>Copy địa chỉ</span>
                                    </button>
                                </div>
                            </div>

                            <?php if ($hotline !== '') : ?>
                                <div class="sb-meta-item">
                                    <span class="sb-meta-icon"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
                                    <div class="sb-meta-body">
                                        <span class="sb-meta-label">Hotline</span>
                                        <a href="tel:<?php echo esc_attr($hotline_href); ?>" class="sb-meta-value sb-meta-phone">
                                            <?php echo esc_html($hotline); ?>
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="sb-actions">
                            <a
                                href="<?php echo esc_url($direction_url); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="sb-btn sb-btn--primary"
                            >
                                <i class="fa-solid fa-diamond-turn-right" aria-hidden="true"></i>
                                <span>Chỉ đường</span>
                            </a>

                            <?php if ($hotline !== '') : ?>
                                <a href="tel:<?php echo esc_attr($hotline_href); ?>" class="sb-btn sb-btn--outline">
                                    <i class="fa-solid fa-phone-volume" aria-hidden="true"></i>
                                    <span>Gọi đặt bàn</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col large-7 medium-12 small-12 pb-0 sb-col-map">
                <div class="col-inner">
                    <div class="sb-map-wrap">
                        <div id="single-branch-map" class="sb-map"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if ($has_editor_content) : ?>
<section class="section SingleBranchContent">
    <div class="section-bg fill"></div>
    <div class="section-content relative">
        <div class="row row-small sb-r2">
            <div class="col large-12 medium-12 small-12 pb-0">
                <div class="col-inner">
                    <div class="sb-content-box entry-content">
                        <?php the_content(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php
// Chi nhánh khác cùng khu vực (fallback sang toàn quốc nếu khu vực chỉ có 1 chi nhánh)
$related_heading = 'Chi nhánh khác';
$related_args = array(
    'post_type'              => 'chi-nhanh',
    'post_status'            => 'publish',
    'posts_per_page'         => 8,
    'post__not_in'           => array($post_id),
    'orderby'                => 'date',
    'order'                  => 'ASC',
    'no_found_rows'          => true,
    'update_post_meta_cache' => true,
);

$related_query = null;
if ($primary_term) {
    $same_city_args = $related_args;
    $same_city_args['tax_query'] = array(
        array(
            'taxonomy' => 'city_branch',
            'field'    => 'term_id',
            'terms'    => (int) $primary_term->term_id,
        ),
    );
    $same_city_query = new WP_Query($same_city_args);
    if ($same_city_query->have_posts()) {
        $related_query = $same_city_query;
        $related_heading = 'Chi nhánh khác tại ' . $primary_term->name;
    }
}

if (!$related_query) {
    $fallback_query = new WP_Query($related_args);
    if ($fallback_query->have_posts()) {
        $related_query = $fallback_query;
    }
}

if ($related_query && $related_query->have_posts()) :
?>
<section class="section SingleBranchRelated">
    <div class="section-bg fill"></div>
    <div class="section-content relative">
        <div class="row row-small sb-r3">
            <div class="col large-12 medium-12 small-12 pb-0">
                <div class="col-inner">
                    <div class="sb-related-header">
                        <h2 class="sb-related-title"><?php echo esc_html($related_heading); ?></h2>
                        <?php if ($primary_term && $primary_term_link !== '' && strpos($related_heading, $primary_term->name) !== false) : ?>
                            <a href="<?php echo esc_url($primary_term_link); ?>" class="sb-related-more">
                                <span>Xem tất cả</span>
                                <i class="fa-light fa-arrow-right-long" aria-hidden="true"></i>
                            </a>
                        <?php else : ?>
                            <a href="<?php echo esc_url($archive_url); ?>" class="sb-related-more">
                                <span>Xem tất cả</span>
                                <i class="fa-light fa-arrow-right-long" aria-hidden="true"></i>
                            </a>
                        <?php endif; ?>
                    </div>

                    <div class="sb-related-grid">
                        <?php while ($related_query->have_posts()) : $related_query->the_post();
                            $rel_id = get_the_ID();
                            $rel_title = get_the_title($rel_id);
                            $rel_raw_addr = function_exists('get_field')
                                ? get_field('adress_branch', $rel_id)
                                : get_post_meta($rel_id, 'adress_branch', true);
                            $rel_addr = (is_scalar($rel_raw_addr) && trim((string) $rel_raw_addr) !== '')
                                ? trim((string) $rel_raw_addr)
                                : $rel_title;
                            $rel_raw_phone = function_exists('get_field')
                                ? get_field('hotline_branch', $rel_id)
                                : get_post_meta($rel_id, 'hotline_branch', true);
                            $rel_phone = is_scalar($rel_raw_phone) ? trim((string) $rel_raw_phone) : '';
                        ?>
                            <a href="<?php echo esc_url(get_permalink($rel_id)); ?>" class="sb-related-card" title="<?php echo esc_attr($rel_addr); ?>">
                                <h3 class="sb-related-card-title"><?php echo esc_html($rel_title); ?></h3>
                                <p class="sb-related-card-addr"><?php echo esc_html($rel_addr); ?></p>
                                <?php if ($rel_phone !== '') : ?>
                                    <span class="sb-related-card-phone">
                                        <i class="fa-solid fa-phone" aria-hidden="true"></i>
                                        <?php echo esc_html($rel_phone); ?>
                                    </span>
                                <?php endif; ?>
                            </a>
                        <?php endwhile; wp_reset_postdata(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<script type="application/json" id="single-branch-map-data"><?php echo wp_json_encode(array(
    'title'         => $branch_title,
    'address'       => $address,
    'hotline'       => $hotline,
    'direction_url' => $direction_url,
    'lat'           => $lat,
    'lng'           => $lng,
)); ?></script>

<script>
(function () {
    'use strict';

    // Copy địa chỉ
    var copyBtn = document.querySelector('.sb-copy-btn');
    if (copyBtn) {
        copyBtn.addEventListener('click', function () {
            var text = copyBtn.getAttribute('data-copy') || '';
            var labelEl = copyBtn.querySelector('span');
            if (!text) return;

            function markCopied() {
                if (!labelEl) return;
                var original = labelEl.textContent;
                copyBtn.classList.add('is-copied');
                labelEl.textContent = 'Đã copy địa chỉ!';
                setTimeout(function () {
                    copyBtn.classList.remove('is-copied');
                    labelEl.textContent = original;
                }, 1800);
            }

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(markCopied).catch(function () {});
            } else {
                var ta = document.createElement('textarea');
                ta.value = text;
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                try {
                    document.execCommand('copy');
                    markCopied();
                } catch (e) {}
                document.body.removeChild(ta);
            }
        });
    }

    // Google Maps
    var mapEl = document.getElementById('single-branch-map');
    var dataEl = document.getElementById('single-branch-map-data');
    if (!mapEl || !dataEl) return;

    var branch = null;
    try {
        branch = JSON.parse(dataEl.textContent || 'null');
    } catch (e) {
        branch = null;
    }

    if (!branch || branch.lat === null || branch.lng === null) {
        mapEl.innerHTML = '<div class="sb-map-fallback">Chưa cập nhật tọa độ bản đồ cho chi nhánh này.</div>';
        return;
    }

    function escapeHtml(str) {
        var div = document.createElement('div');
        div.textContent = str == null ? '' : String(str);
        return div.innerHTML;
    }

    window.initSingleBranchMap = function () {
        if (!window.google || !window.google.maps) {
            mapEl.innerHTML = '<div class="sb-map-fallback">Không thể tải bản đồ Google Maps.</div>';
            return;
        }

        var pos = { lat: branch.lat, lng: branch.lng };
        var map = new google.maps.Map(mapEl, {
            center: pos,
            zoom: 16,
            mapTypeControl: true,
            streetViewControl: true,
            fullscreenControl: true,
        });

        var marker = new google.maps.Marker({
            position: pos,
            map: map,
            title: branch.title,
        });

        var html = '<div class="ba-infowindow">';
        html += '<h4 class="ba-iw-title">' + escapeHtml(branch.title) + '</h4>';
        html += '<p class="ba-iw-address">' + escapeHtml(branch.address) + '</p>';
        if (branch.hotline) {
            html += '<p class="ba-iw-hotline">Hotline: ' + escapeHtml(branch.hotline) + '</p>';
        }
        html += '<div class="ba-iw-actions">';
        html += '<a href="' + escapeHtml(branch.direction_url) + '" target="_blank" rel="noopener noreferrer">Chỉ đường</a>';
        html += '</div></div>';

        var infoWindow = new google.maps.InfoWindow({ content: html });
        infoWindow.open(map, marker);

        marker.addListener('click', function () {
            infoWindow.open(map, marker);
        });
    };

    <?php if ($gmap_key !== '') : ?>
    if (window.google && window.google.maps) {
        window.initSingleBranchMap();
    } else {
        var gScript = document.createElement('script');
        gScript.src = 'https://maps.googleapis.com/maps/api/js?key=<?php echo esc_js($gmap_key); ?>&callback=initSingleBranchMap';
        gScript.async = true;
        gScript.defer = true;
        gScript.onerror = function () {
            mapEl.innerHTML = '<div class="sb-map-fallback">Không thể tải Google Maps. Vui lòng thử lại sau.</div>';
        };
        document.head.appendChild(gScript);
    }
    <?php else : ?>
    mapEl.innerHTML = '<div class="sb-map-fallback">Chưa cấu hình Google Maps API key.</div>';
    <?php endif; ?>
})();
</script>

<?php
    endwhile;
endif;

get_footer();
