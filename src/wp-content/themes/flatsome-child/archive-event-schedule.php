<?php get_header(); ?>
<?php echo do_shortcode('[block id="banner-lich-event"]'); ?>
<?php
// Lấy danh sách giá trị duy nhất của ACF field time_event
$all_times = array();
$all_locations = array();
$meta_query_posts = get_posts(array(
    'post_type'      => 'event-schedule',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'fields'         => 'ids',
));
if ($meta_query_posts) {
    foreach ($meta_query_posts as $pid) {
        $time_val = get_field('time_event', $pid);
        $location_val = get_field('location_event', $pid);
        if (!empty($time_val) && !in_array($time_val, $all_times)) {
            $all_times[] = $time_val;
        }
        if (!empty($location_val) && !in_array($location_val, $all_locations)) {
            $all_locations[] = $location_val;
        }
    }
}
// Lấy danh sách taxonomy category-event-schedule
$event_categories = get_terms(array(
    'taxonomy'   => 'category-event-schedule',
    'hide_empty' => true,
));
?>
<section class="_8fcr section">
    <div class="section-bg fill"></div>
    <div class="section-content relative">
        <div class="_7bld row row-small">
            <div class="_2ole col large-12 medium-12 small-12">
                <div class="col-inner">
                    <div class="_4fef" id="event-filter-form">
                        <div class="_3wcz flter_time">
                            <i class="fa-light fa-calendar"></i>
                            <select name="flter_time" id="flter_time">
                                <option value="">Thời gian</option>
                                <?php foreach ($all_times as $time) : ?>
                                <option value="<?php echo esc_attr($time); ?>"><?php echo esc_html($time); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="_3wcz flter_location">
                            <i class="fa-light fa-location-dot"></i>
                            <select name="flter_location" id="flter_location">
                                <option value="">Vị trí</option>
                                <?php foreach ($all_locations as $location) : ?>
                                <option value="<?php echo esc_attr($location); ?>"><?php echo esc_html($location); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="_3wcz flter_category">
                            <select name="flter_category" id="flter_category">
                                <option value="">Tất cả danh mục</option>
                                <?php if (!is_wp_error($event_categories) && !empty($event_categories)) : ?>
                                <?php foreach ($event_categories as $cat) : ?>
                                <option value="<?php echo esc_attr($cat->slug); ?>"><?php echo esc_html($cat->name); ?>
                                </option>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="_3wcz flter_text">
                            <i class="fa-light fa-magnifying-glass"></i>
                            <input type="text" name="flter_text" id="flter_text" placeholder="Tên sự kiện tìm kiếm">
                        </div>
                        <div class="_3wcz button-action">
                            <a href="javascript:void(0)" class="button" id="btn-filter-event">
                                <span>Tìm kiếm</span>
                                <i class="fa-light fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="ListEventCol col large-12 medium-12 small-12 RemovePaddingBottom">
                <div class="col-inner">
                    <div class="inner-list-event"></div>
                    <div class="pagination-cntt">
                        <div id="pagination-event"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php get_footer(); ?>