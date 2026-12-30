<?php
/**
 * Template part dùng chung cho archive-chi-nhanh.php và taxonomy-city_branch.php.
 *
 * @var array $args {
 *     @type bool   $show_filter Hiển thị thanh lọc tỉnh/quận hay không.
 *     @type int    $term_id     Lọc cứng theo term_id của city_branch (0 = lấy tất cả).
 *     @type string $empty_text  Nội dung khi không có chi nhánh.
 * }
 */

$part_args = wp_parse_args(isset($args) && is_array($args) ? $args : array(), array(
    'show_filter' => true,
    'term_id'     => 0,
    'empty_text'  => 'Chưa có chi nhánh nào.',
));

$show_filter = (bool) $part_args['show_filter'];
$filter_term_id = absint($part_args['term_id']);
$empty_text = (string) $part_args['empty_text'];

$parent_cities = array();
$child_districts = array();
$has_districts = false;
$initial_city = '';
$initial_district = '';

if ($show_filter) {
    $all_terms = get_terms(array(
        'taxonomy'   => 'city_branch',
        'hide_empty' => false,
        'orderby'    => 'name',
        'order'      => 'ASC',
    ));
    if (!is_wp_error($all_terms) && is_array($all_terms)) {
        foreach ($all_terms as $term) {
            if ((int) $term->parent === 0) {
                $parent_cities[] = $term;
            } else {
                $child_districts[] = $term;
            }
        }
    }
    $has_districts = !empty($child_districts);

    if (isset($_GET['city'])) {
        $initial_city = sanitize_title(wp_unslash($_GET['city']));
    }
    if (isset($_GET['district'])) {
        $initial_district = sanitize_title(wp_unslash($_GET['district']));
    }
}

$query_args = array(
    'post_type'              => 'chi-nhanh',
    'post_status'            => 'publish',
    'posts_per_page'         => -1,
    'orderby'                => 'date',
    'order'                  => 'ASC',
    'no_found_rows'          => true,
    'update_post_meta_cache' => true,
    'update_post_term_cache' => true,
);

if ($filter_term_id > 0) {
    $query_args['tax_query'] = array(
        array(
            'taxonomy'         => 'city_branch',
            'field'            => 'term_id',
            'terms'            => $filter_term_id,
            'include_children' => true,
        ),
    );
}

$branch_query = new WP_Query($query_args);
$branches_data = array();

if ($branch_query->have_posts()) {
    foreach ($branch_query->posts as $branch_post) {
        $post_id = $branch_post->ID;
        $title = get_the_title($post_id);
        $permalink = get_permalink($post_id);

        $raw_address = function_exists('get_field')
            ? get_field('adress_branch', $post_id)
            : get_post_meta($post_id, 'adress_branch', true);
        $address = (is_scalar($raw_address) && trim((string) $raw_address) !== '')
            ? trim((string) $raw_address)
            : $title;

        $raw_hotline = function_exists('get_field')
            ? get_field('hotline_branch', $post_id)
            : get_post_meta($post_id, 'hotline_branch', true);
        $hotline = is_scalar($raw_hotline) ? trim((string) $raw_hotline) : '';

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

        $city_slugs = array();
        $district_slugs = array();
        if ($show_filter) {
            $post_terms = get_the_terms($post_id, 'city_branch');
            if (!is_wp_error($post_terms) && !empty($post_terms)) {
                foreach ($post_terms as $pt) {
                    if ((int) $pt->parent === 0) {
                        $city_slugs[] = $pt->slug;
                    } else {
                        $district_slugs[] = $pt->slug;
                        $parent_term = get_term($pt->parent, 'city_branch');
                        if ($parent_term && !is_wp_error($parent_term)) {
                            $city_slugs[] = $parent_term->slug;
                        }
                    }
                }
            }
            $city_slugs = array_values(array_unique($city_slugs));
            $district_slugs = array_values(array_unique($district_slugs));
        }

        $branches_data[] = array(
            'id'            => $post_id,
            'title'         => $title,
            'address'       => $address,
            'hotline'       => $hotline,
            'permalink'     => $permalink,
            'direction_url' => $direction_url,
            'lat'           => $lat,
            'lng'           => $lng,
            'cities'        => $city_slugs,
            'districts'     => $district_slugs,
        );
    }
}

$gmap_api = apply_filters('acf/fields/google_map/api', array('key' => ''));
$gmap_key = isset($gmap_api['key']) ? trim((string) $gmap_api['key']) : '';
?>

<section class="section BranchArchiveMain">
    <div class="section-bg fill"></div>
    <div class="section-content relative">
        <?php if ($show_filter) : ?>
            <div class="row row-collapse ba-r1">
                <div class="col large-12 medium-12 small-12 pb-0">
                    <div class="col-inner">
                        <div class="ba-filter-bar">
                            <span class="ba-filter-label">
                                <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                                Tìm chi nhánh
                            </span>
                            <form class="ba-filter-form" method="get" action="" id="branch-archive-filter">
                                <div class="ba-select-wrap">
                                    <select id="ba-city-select" name="city" class="ba-select" aria-label="Chọn tỉnh, thành phố">
                                        <option value="">Chọn tỉnh, thành phố</option>
                                        <?php foreach ($parent_cities as $city) : ?>
                                            <option value="<?php echo esc_attr($city->slug); ?>" <?php selected($initial_city, $city->slug); ?>>
                                                <?php echo esc_html($city->name); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <i class="fa-solid fa-caret-down ba-select-icon" aria-hidden="true"></i>
                                </div>

                                <?php if ($has_districts) : ?>
                                    <div class="ba-select-wrap">
                                        <select id="ba-district-select" name="district" class="ba-select" aria-label="Chọn quận, huyện">
                                            <option value="">Chọn quận, huyện</option>
                                            <?php foreach ($child_districts as $district) :
                                                $parent_term = get_term($district->parent, 'city_branch');
                                                $parent_slug = ($parent_term && !is_wp_error($parent_term)) ? $parent_term->slug : '';
                                            ?>
                                                <option
                                                    value="<?php echo esc_attr($district->slug); ?>"
                                                    data-parent="<?php echo esc_attr($parent_slug); ?>"
                                                    <?php selected($initial_district, $district->slug); ?>
                                                >
                                                    <?php echo esc_html($district->name); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <i class="fa-solid fa-caret-down ba-select-icon" aria-hidden="true"></i>
                                    </div>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="row row-collapse ba-r2">
            <div class="col large-4 medium-5 small-12 pb-0 ba-col-list">
                <div class="col-inner">
                    <div class="ba-list" id="branch-archive-list">
                        <?php if (!empty($branches_data)) : ?>
                            <?php foreach ($branches_data as $index => $branch) : ?>
                                <article
                                    class="ba-item"
                                    data-index="<?php echo esc_attr($index); ?>"
                                    data-id="<?php echo esc_attr($branch['id']); ?>"
                                    data-cities="<?php echo esc_attr(implode(' ', $branch['cities'])); ?>"
                                    data-districts="<?php echo esc_attr(implode(' ', $branch['districts'])); ?>"
                                >
                                    <h3 class="ba-item-title">
                                        <a href="<?php echo esc_url($branch['permalink']); ?>">
                                            <?php echo esc_html($branch['title']); ?>
                                        </a>
                                    </h3>
                                    <p class="ba-item-address"><?php echo esc_html($branch['address']); ?></p>
                                    <?php if ($branch['hotline'] !== '') : ?>
                                        <p class="ba-item-hotline">
                                            <i class="fa-solid fa-phone" aria-hidden="true"></i>
                                            <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $branch['hotline'])); ?>">
                                                <?php echo esc_html($branch['hotline']); ?>
                                            </a>
                                        </p>
                                    <?php endif; ?>
                                    <div class="ba-item-actions">
                                        <a
                                            href="<?php echo esc_url($branch['direction_url']); ?>"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="ba-item-direction"
                                        >
                                            Chỉ đường
                                        </a>
                                        <a href="<?php echo esc_url($branch['permalink']); ?>" class="ba-item-detail">
                                            Chi tiết
                                        </a>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                            <p class="ba-empty" id="branch-archive-empty" style="display: none;">
                                Không tìm thấy chi nhánh phù hợp với khu vực đã chọn.
                            </p>
                        <?php else : ?>
                            <p class="ba-empty" id="branch-archive-empty"><?php echo esc_html($empty_text); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col large-8 medium-7 small-12 pb-0 ba-col-map">
                <div class="col-inner">
                    <div id="branch-archive-map" class="ba-map"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<script type="application/json" id="branch-archive-data"><?php echo wp_json_encode($branches_data); ?></script>

<script>
(function () {
    'use strict';

    var dataEl = document.getElementById('branch-archive-data');
    var mapEl = document.getElementById('branch-archive-map');
    var listEl = document.getElementById('branch-archive-list');
    var formEl = document.getElementById('branch-archive-filter');
    var citySelect = document.getElementById('ba-city-select');
    var districtSelect = document.getElementById('ba-district-select');
    var emptyEl = document.getElementById('branch-archive-empty');

    if (!dataEl || !mapEl || !listEl) return;

    var branches = [];
    try {
        branches = JSON.parse(dataEl.textContent || '[]');
    } catch (e) {
        branches = [];
    }

    var map = null;
    var infoWindow = null;
    var markers = [];
    var defaultCenter = { lat: 21.0285, lng: 105.8542 };

    function escapeHtml(str) {
        var div = document.createElement('div');
        div.textContent = str == null ? '' : String(str);
        return div.innerHTML;
    }

    function buildInfoWindowHtml(branch) {
        var html = '<div class="ba-infowindow">';
        html += '<h4 class="ba-iw-title">' + escapeHtml(branch.title) + '</h4>';
        html += '<p class="ba-iw-address">' + escapeHtml(branch.address) + '</p>';
        if (branch.hotline) {
            html += '<p class="ba-iw-hotline">Hotline: ' + escapeHtml(branch.hotline) + '</p>';
        }
        html += '<div class="ba-iw-actions">';
        html += '<a href="' + escapeHtml(branch.direction_url) + '" target="_blank" rel="noopener noreferrer">Chỉ đường</a>';
        html += '<span>·</span>';
        html += '<a href="' + escapeHtml(branch.permalink) + '">Xem chi tiết</a>';
        html += '</div></div>';
        return html;
    }

    function setActiveItem(index, shouldScroll) {
        var items = listEl.querySelectorAll('.ba-item');
        items.forEach(function (el) {
            var isMatch = el.getAttribute('data-index') === String(index);
            el.classList.toggle('is-active', isMatch);
            if (isMatch && shouldScroll) {
                el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        });
    }

    function focusBranch(index, shouldScrollList) {
        var branch = branches[index];
        if (!branch) return;

        setActiveItem(index, !!shouldScrollList);

        if (map && markers[index]) {
            map.panTo(markers[index].getPosition());
            if (map.getZoom() < 15) {
                map.setZoom(15);
            }
            infoWindow.setContent(buildInfoWindowHtml(branch));
            infoWindow.open(map, markers[index]);
        }
    }

    function syncDistrictOptions() {
        if (!districtSelect || !citySelect) return;
        var selectedCity = citySelect.value;
        var options = districtSelect.querySelectorAll('option');
        var keepCurrent = false;

        options.forEach(function (opt, idx) {
            if (idx === 0) return;
            var parentSlug = opt.getAttribute('data-parent') || '';
            var show = !selectedCity || parentSlug === selectedCity;
            opt.hidden = !show;
            opt.disabled = !show;
            if (show && opt.value === districtSelect.value) {
                keepCurrent = true;
            }
        });

        if (!keepCurrent) {
            districtSelect.value = '';
        }
    }

    function applyFilter() {
        var selectedCity = citySelect ? citySelect.value : '';
        var selectedDistrict = districtSelect ? districtSelect.value : '';
        var items = listEl.querySelectorAll('.ba-item');
        var visibleCount = 0;
        var bounds = (map && window.google && window.google.maps) ? new google.maps.LatLngBounds() : null;
        var validMarkerCount = 0;
        var singleMarkerPos = null;

        items.forEach(function (item) {
            var idx = parseInt(item.getAttribute('data-index'), 10);
            var citiesRaw = item.getAttribute('data-cities') || '';
            var districtsRaw = item.getAttribute('data-districts') || '';
            var cityList = citiesRaw ? citiesRaw.split(/\s+/) : [];
            var districtList = districtsRaw ? districtsRaw.split(/\s+/) : [];

            var matchCity = !selectedCity || cityList.indexOf(selectedCity) !== -1;
            var matchDistrict = !selectedDistrict || districtList.indexOf(selectedDistrict) !== -1;
            var visible = matchCity && matchDistrict;

            item.style.display = visible ? '' : 'none';
            if (visible) {
                visibleCount++;
            }

            if (markers[idx]) {
                markers[idx].setMap(visible ? map : null);
                if (visible && bounds) {
                    var pos = markers[idx].getPosition();
                    bounds.extend(pos);
                    validMarkerCount++;
                    singleMarkerPos = pos;
                }
            }
        });

        if (emptyEl) {
            emptyEl.style.display = visibleCount === 0 ? '' : 'none';
        }

        if (infoWindow) {
            infoWindow.close();
        }

        if (map && bounds) {
            if (validMarkerCount === 1 && singleMarkerPos) {
                map.setCenter(singleMarkerPos);
                map.setZoom(15);
            } else if (validMarkerCount > 1) {
                map.fitBounds(bounds);
            } else {
                map.setCenter(defaultCenter);
                map.setZoom(6);
            }
        }
    }

    listEl.addEventListener('click', function (e) {
        if (e.target.closest('a')) {
            return;
        }
        var item = e.target.closest('.ba-item');
        if (!item) return;
        var idx = parseInt(item.getAttribute('data-index'), 10);
        focusBranch(idx, false);
    });

    if (citySelect) {
        citySelect.addEventListener('change', function () {
            syncDistrictOptions();
            applyFilter();
        });
    }

    if (districtSelect) {
        districtSelect.addEventListener('change', applyFilter);
    }

    if (formEl) {
        formEl.addEventListener('submit', function (e) {
            e.preventDefault();
            applyFilter();
        });
    }

    window.initBranchArchiveMap = function () {
        if (!window.google || !window.google.maps) {
            mapEl.innerHTML = '<div class="ba-map-fallback">Không thể tải bản đồ Google Maps.</div>';
            return;
        }

        map = new google.maps.Map(mapEl, {
            center: defaultCenter,
            zoom: 6,
            mapTypeControl: true,
            streetViewControl: true,
            fullscreenControl: true,
        });
        infoWindow = new google.maps.InfoWindow();

        branches.forEach(function (branch, index) {
            if (branch.lat === null || branch.lng === null) {
                markers[index] = null;
                return;
            }
            var marker = new google.maps.Marker({
                position: { lat: branch.lat, lng: branch.lng },
                map: map,
                title: branch.title,
            });
            marker.addListener('click', function () {
                focusBranch(index, true);
            });
            markers[index] = marker;
        });

        applyFilter();
    };

    syncDistrictOptions();
    applyFilter();

    <?php if ($gmap_key !== '') : ?>
    if (window.google && window.google.maps) {
        window.initBranchArchiveMap();
    } else {
        var gScript = document.createElement('script');
        gScript.src = 'https://maps.googleapis.com/maps/api/js?key=<?php echo esc_js($gmap_key); ?>&callback=initBranchArchiveMap';
        gScript.async = true;
        gScript.defer = true;
        gScript.onerror = function () {
            mapEl.innerHTML = '<div class="ba-map-fallback">Không thể tải Google Maps. Vui lòng thử lại sau.</div>';
        };
        document.head.appendChild(gScript);
    }
    <?php else : ?>
    mapEl.innerHTML = '<div class="ba-map-fallback">Chưa cấu hình Google Maps API key.</div>';
    <?php endif; ?>
})();
</script>
