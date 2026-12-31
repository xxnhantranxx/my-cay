<?php
get_header();

if (have_posts()) :
    while (have_posts()) :
        the_post();

        $post_id = get_the_ID();
        $dish_title = get_the_title($post_id);

        // Taxonomy danh-muc-mon-an
        $terms = get_the_terms($post_id, 'danh-muc-mon-an');
        $primary_term = (!is_wp_error($terms) && !empty($terms)) ? $terms[0] : null;
        $primary_term_link = '';
        if ($primary_term) {
            $raw_term_link = get_term_link($primary_term);
            $primary_term_link = (!is_wp_error($raw_term_link) && !empty($raw_term_link)) ? $raw_term_link : '';
        }

        $banner_title = $primary_term ? $primary_term->name : 'Thực đơn';

        echo do_shortcode('[section label="Banner Top" padding="0px" class="section_page_banner"]
            [BannerWebsite img="388" class="banner-page"]
                <h2>' . esc_html($banner_title) . '</h2>
            [/BannerWebsite]
        [/section]');

        // ACF fields
        $raw_price = function_exists('get_field')
            ? get_field('price_dish', $post_id)
            : get_post_meta($post_id, 'price_dish', true);
        $price_str = is_scalar($raw_price) ? trim((string) $raw_price) : '';

        $raw_desc = function_exists('get_field')
            ? get_field('desc_dish', $post_id)
            : get_post_meta($post_id, 'desc_dish', true);
        $desc_str = is_scalar($raw_desc) ? trim((string) $raw_desc) : '';

        $image_full_url = get_the_post_thumbnail_url($post_id, 'full');
        $image_large_url = get_the_post_thumbnail_url($post_id, 'large');
        $placeholder_url = get_stylesheet_directory_uri() . '/img/image-plaholder.jpg';

        $menu_archive_url = get_post_type_archive_link('mon-an');
        if (empty($menu_archive_url)) {
            $menu_archive_url = home_url('/');
        }
        $back_url = ($primary_term_link !== '') ? $primary_term_link : $menu_archive_url;
        $back_label = $primary_term ? $primary_term->name : 'Tất cả thực đơn';
        $back_label_lower = function_exists('mb_strtolower')
            ? mb_strtolower($back_label, 'UTF-8')
            : strtolower($back_label);

        $branch_archive_url = get_post_type_archive_link('chi-nhanh');
        if (empty($branch_archive_url)) {
            $branch_archive_url = home_url('/chi-nhanh/');
        }

        $has_editor_content = trim((string) get_post_field('post_content', $post_id)) !== '';
?>

<section class="section SingleDishMain">
    <div class="section-bg fill"></div>
    <div class="section-content relative">
        <div class="row row-small sd-r1">
            <div class="col large-5 medium-12 small-12 pb-0 sd-col-gallery">
                <div class="col-inner">
                    <div class="sd-image-card">
                        <?php if (!empty($image_large_url)) : ?>
                            <a
                                href="<?php echo esc_url($image_full_url ?: $image_large_url); ?>"
                                class="sd-image-link"
                                data-fancybox="dish-gallery"
                                data-caption="<?php echo esc_attr($dish_title); ?>"
                            >
                                <img
                                    src="<?php echo esc_url($image_large_url); ?>"
                                    alt="<?php echo esc_attr($dish_title); ?>"
                                    class="sd-main-img"
                                >
                                <span class="sd-zoom-badge" aria-hidden="true">
                                    <i class="fa-light fa-magnifying-glass-plus"></i>
                                </span>
                            </a>
                        <?php else : ?>
                            <div class="sd-image-link is-placeholder">
                                <img
                                    src="<?php echo esc_url($placeholder_url); ?>"
                                    alt="<?php echo esc_attr($dish_title); ?>"
                                    class="sd-main-img"
                                >
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col large-7 medium-12 small-12 pb-0 sd-col-info">
                <div class="col-inner">
                    <div class="sd-info-card">
                        <a href="<?php echo esc_url($back_url); ?>" class="sd-back-link">
                            <i class="fa-light fa-arrow-left-long" aria-hidden="true"></i>
                            <span><?php echo esc_html($back_label); ?></span>
                        </a>

                        <?php if (!is_wp_error($terms) && !empty($terms)) : ?>
                            <div class="sd-badge-wrap">
                                <?php foreach ($terms as $term) :
                                    $term_href = get_term_link($term);
                                    $has_term_link = !is_wp_error($term_href) && !empty($term_href);
                                ?>
                                    <?php if ($has_term_link) : ?>
                                        <a href="<?php echo esc_url($term_href); ?>" class="sd-cat-badge">
                                            <i class="fa-solid fa-bowl-hot" aria-hidden="true"></i>
                                            <span><?php echo esc_html($term->name); ?></span>
                                        </a>
                                    <?php else : ?>
                                        <span class="sd-cat-badge">
                                            <i class="fa-solid fa-bowl-hot" aria-hidden="true"></i>
                                            <span><?php echo esc_html($term->name); ?></span>
                                        </span>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <h1 class="sd-title"><?php echo esc_html($dish_title); ?></h1>

                        <?php if ($price_str !== '') : ?>
                            <div class="sd-price-box">
                                <span class="sd-price-label">Giá tham khảo</span>
                                <div class="sd-price-value"><?php echo nl2br(esc_html($price_str)); ?></div>
                            </div>
                        <?php endif; ?>

                        <?php if ($desc_str !== '') : ?>
                            <div class="sd-desc-box">
                                <div class="sd-desc-content"><?php echo wp_kses_post($desc_str); ?></div>
                            </div>
                        <?php endif; ?>

                        <div class="sd-highlights">
                            <div class="sd-highlight-item">
                                <i class="fa-solid fa-fire-flame-curved" aria-hidden="true"></i>
                                <span>Chuẩn vị Hàn Quốc</span>
                            </div>
                            <div class="sd-highlight-item">
                                <i class="fa-solid fa-leaf" aria-hidden="true"></i>
                                <span>Nguyên liệu tươi ngon</span>
                            </div>
                            <div class="sd-highlight-item">
                                <i class="fa-solid fa-pepper-hot" aria-hidden="true"></i>
                                <span>Chế biến nóng hổi</span>
                            </div>
                        </div>

                        <div class="sd-actions">
                            <a href="<?php echo esc_url($branch_archive_url); ?>" class="sd-btn sd-btn--primary">
                                <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                                <span>Tìm chi nhánh gần bạn</span>
                            </a>

                            <a href="<?php echo esc_url($back_url); ?>" class="sd-btn sd-btn--outline">
                                <i class="fa-light fa-utensils" aria-hidden="true"></i>
                                <span>Xem toàn bộ <?php echo esc_html($back_label_lower); ?></span>
                            </a>
                        </div>

                        <div class="sd-share-row">
                            <span class="sd-share-label">Chia sẻ món ngon:</span>
                            <div class="sd-share-buttons">
                                <?php echo do_shortcode('[share]'); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if ($has_editor_content) : ?>
<section class="section SingleDishContent">
    <div class="section-bg fill"></div>
    <div class="section-content relative">
        <div class="row row-small sd-r2">
            <div class="col large-12 medium-12 small-12 pb-0">
                <div class="col-inner">
                    <div class="sd-content-box entry-content">
                        <h2 class="sd-content-heading">Thông tin chi tiết món ăn</h2>
                        <?php the_content(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php
        // Món ăn cùng danh mục (fallback sang món ăn khác nếu danh mục chỉ có 1 món)
        $related_heading = 'Có thể bạn sẽ thích';
        $related_more_url = $menu_archive_url;
        $related_args = array(
            'post_type'              => 'mon-an',
            'post_status'            => 'publish',
            'posts_per_page'         => 5,
            'post__not_in'           => array($post_id),
            'orderby'                => 'date',
            'order'                  => 'DESC',
            'no_found_rows'          => true,
            'update_post_meta_cache' => true,
        );

        $related_query = null;
        if ($primary_term) {
            $same_cat_args = $related_args;
            $same_cat_args['tax_query'] = array(
                array(
                    'taxonomy' => 'danh-muc-mon-an',
                    'field'    => 'term_id',
                    'terms'    => (int) $primary_term->term_id,
                ),
            );
            $same_cat_query = new WP_Query($same_cat_args);
            if ($same_cat_query->have_posts()) {
                $related_query = $same_cat_query;
                $related_heading = 'Món ngon cùng danh mục ' . $primary_term->name;
                if ($primary_term_link !== '') {
                    $related_more_url = $primary_term_link;
                }
            }
        }

        if (!$related_query) {
            $fallback_query = new WP_Query($related_args);
            if ($fallback_query->have_posts()) {
                $related_query = $fallback_query;
            }
        }

        if ($related_query && $related_query->have_posts() && function_exists('menu_section_render_card')) :
?>
<section class="section SingleDishRelated">
    <div class="section-bg fill"></div>
    <div class="section-content relative">
        <div class="row row-small sd-r3">
            <div class="col large-12 medium-12 small-12 pb-0">
                <div class="col-inner">
                    <div class="sd-related-header">
                        <h2 class="sd-related-title"><?php echo esc_html($related_heading); ?></h2>
                        <a href="<?php echo esc_url($related_more_url); ?>" class="sd-related-more">
                            <span>Xem tất cả</span>
                            <i class="fa-light fa-arrow-right-long" aria-hidden="true"></i>
                        </a>
                    </div>

                    <div class="sd-related-grid">
                        <?php
                        foreach ($related_query->posts as $related_post) {
                            echo menu_section_render_card($related_post, true);
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
        endif;
        wp_reset_postdata();

    endwhile;
endif;

get_footer();
