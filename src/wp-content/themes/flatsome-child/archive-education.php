<?php get_header(); ?>
<?php echo do_shortcode('[block id="banner-dao-tao"]'); ?>
<?php
// Lấy danh sách taxonomy "chuong-trinh"
$chuong_trinh_terms = get_terms(array(
    'taxonomy'   => 'chuong-trinh',
    'hide_empty' => true,
));

// Lấy danh sách tháng/năm đăng tải duy nhất từ post type "education"
global $wpdb;
$post_dates = $wpdb->get_results("
    SELECT DISTINCT YEAR(post_date) AS year, MONTH(post_date) AS month
    FROM $wpdb->posts
    WHERE post_type = 'education'
    AND post_status = 'publish'
    ORDER BY post_date DESC
");
?>
<section class="_8fcr section">
    <div class="section-bg fill"></div>
    <div class="section-content relative">
        <div class="_7bld row row-small">
            <div class="_2ole col large-12 medium-12 small-12">
                <div class="col-inner">
                    <div class="_4fef" id="education-filter-form">
                        <div class="_3wcz flter_text">
                            <i class="fa-light fa-magnifying-glass"></i>
                            <input type="text" name="flter_text" id="flter_text" placeholder="Tìm kiếm khóa học">
                        </div>
                        <div class="_3wcz flter_category">
                            <i class="fa-light fa-book-open"></i>
                            <select name="flter_chuong_trinh" id="flter_chuong_trinh">
                                <option value="">Chương trình</option>
                                <?php if (!is_wp_error($chuong_trinh_terms) && !empty($chuong_trinh_terms)) : ?>
                                <?php foreach ($chuong_trinh_terms as $term) : ?>
                                <option value="<?php echo esc_attr($term->slug); ?>">
                                    <?php echo esc_html($term->name); ?></option>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="_3wcz flter_time">
                            <i class="fa-light fa-calendar"></i>
                            <select name="flter_ngay_dang" id="flter_ngay_dang">
                                <option value="">Ngày đăng tải</option>
                                <?php if (!empty($post_dates)) : ?>
                                <?php foreach ($post_dates as $date_info) :
                                        $val = $date_info->year . '-' . sprintf('%02d', $date_info->month);
                                        $label = 'Tháng ' . sprintf('%02d', $date_info->month) . '/' . $date_info->year;
                                    ?>
                                <option value="<?php echo esc_attr($val); ?>"><?php echo esc_html($label); ?></option>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="_3wcz button-action">
                            <a href="javascript:void(0)" class="button" id="btn-filter-education">
                                <span>Tìm kiếm</span>
                                <i class="fa-light fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="ListEducationCol col large-12 medium-12 small-12 RemovePaddingBottom">
                <div class="col-inner">
                    <div class="inner-list-education"></div>
                    <div class="pagination-cntt">
                        <div id="pagination-education"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php get_footer(); ?>