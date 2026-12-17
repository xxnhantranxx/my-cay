<?php get_header(); ?>
<section class="razes-ekes section breadcrumb-category">
    <div class="bg section-bg fill bg-fill bg-loaded">
        <img src="<?php echo home_url(); ?>/wp-content/uploads/2026/07/3133c03b-4fbc-4322-ace3-dd4b54dcd13a-1-2.jpg">
    </div>
    <div class="section-content relative">
        <div class="row row-large">
            <div class="col large-7 medium-7 small-12 RemovePaddingBottom">
                <div class="col-inner">
                    <?php
                    $terms = get_the_terms(get_the_ID(), 'chuong-trinh');
                    $term_name = '';
                    if (!empty($terms) && !is_wp_error($terms)) {
                        $term_name = $terms[0]->name;
                    }
                    ?>
                    <div class="_9vdr"><?php echo esc_html($term_name); ?></div>
                    <h1 class="_0whe"><?php echo get_the_title(); ?></h1>
                    <div class="edu-rating">
                        <?php
                        $danh_gia = get_field('danh_gia');
                        for ($i = 1; $i <= 5; $i++) {
                            if ($i <= $danh_gia) {
                                echo '<i class="fa-solid fa-star active-star"></i>';
                            } else {
                                echo '<i class="fa-solid fa-star empty-star"></i>';
                            }
                        }
                        ?>
                    </div>
                    <div class="_1qan">
                        <span class="edu-meta-text edu-students">
                            <i class="fa-light fa-user"></i>
                            Giảng viên: <?php echo get_field('giang_vien'); ?>
                        </span>
                        <span class="edu-meta-text edu-students">
                            <i class="fa-light fa-user"></i>
                            Học viên: <?php echo get_field('hoc_vien'); ?>
                        </span>
                        <span class="edu-meta-text edu-students">
                            <i class="fa-light fa-user"></i>
                            Thời lượng: <?php echo get_field('thoi_luong'); ?>
                        </span>
                    </div>
                    <div class="tubulous-sexy">
                        <a href="#popup-form-contact" class="button button-register-course">
                            <span>Đăng ký</span>
                            <i class="fa-light fa-arrow-right"></i>
                        </a>
                        <a href="#" class="button button-note-course" data-id="<?php the_ID(); ?>">
                            <span>Đánh dấu khóa học</span>
                            <i class="fa-light fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col large-5 medium-5 small-12 RemovePaddingBottom">
                <div class="col-inner">
                    <div class="box-img-edu">
                        <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>"
                            alt="<?php echo get_the_title(); ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="accited-qof section">
    <div class="section-bg fill"></div>
    <div class="section-content relative">
        <div class="_4xnv row row-small">
            <div class="_6tda col large-12 medium-12 small-12">
                <div class="col-inner">
                    <div class="block-tong-quan">
                        <h4 class="_4yqw">Tổng quan</h4>
                        <div class="_0jjz">
                            <?php echo get_field('tong_quan'); ?>
                        </div>
                    </div>
                    <div class="block-doi-tuong">
                        <h4 class="_4yqw">đối tượng</h4>
                        <div class="_0jjz">
                            <?php echo get_field('doi_tuong'); ?>
                        </div>
                    </div>
                    <div class="block-muc-tieu">
                        <h4 class="_4yqw">Mục tiêu khóa học</h4>
                        <div class="_0jjz">
                            <?php echo get_field('muc_tieu'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section other-education-courses">
    <div class="section-bg fill"></div>
    <div class="section-content relative">
        <div class="row row-small">
            <div class="col large-12">
                <div class="col-inner">
                    <h2 class="other-edu-title">KHÓA HỌC KHÁC</h2>
                    <div class="other-edu-grid">
                        <?php
                        $args = array(
                            'post_type'      => 'education',
                            'posts_per_page' => 3,
                            'post__not_in'   => array(get_the_ID()),
                            'orderby'        => 'rand',
                        );
                        $query = new WP_Query($args);
                        if ($query->have_posts()) :
                            while ($query->have_posts()) : $query->the_post();
                                $hoc_vien   = get_field('hoc_vien');
                                $thoi_luong = get_field('thoi_luong');
                                $danh_gia   = get_field('danh_gia');
                                if (empty($danh_gia)) {
                                    $danh_gia = 5;
                                }
                                $terms = get_the_terms(get_the_ID(), 'chuong-trinh');
                                $term_name = '';
                                if (!empty($terms) && !is_wp_error($terms)) {
                                    $term_name = $terms[0]->name;
                                }
                                $thumbnail_url = has_post_thumbnail()
                                    ? get_the_post_thumbnail_url(get_the_ID(), 'medium_large')
                                    : get_stylesheet_directory_uri() . '/img/image-plaholder.jpg';
                        ?>
                                <div class="item-education-grid-card">
                                    <div class="edu-card-thumbnail">
                                        <a href="<?php the_permalink(); ?>" class="edu-card-img-link">
                                            <img src="<?php echo esc_url($thumbnail_url); ?>"
                                                alt="<?php the_title_attribute(); ?>" loading="lazy">
                                            <?php if (!empty($term_name)) : ?>
                                                <div class="edu-card-img-overlay"><?php echo esc_html($term_name); ?></div>
                                            <?php endif; ?>
                                        </a>
                                    </div>
                                    <div class="edu-card-info">
                                        <div class="edu-card-meta-top">
                                            <?php if (!empty($term_name)) : ?>
                                                <span class="edu-card-term"><?php echo esc_html($term_name); ?></span>
                                            <?php endif; ?>
                                            <div class="edu-card-stars">
                                                <?php
                                                for ($i = 1; $i <= 5; $i++) {
                                                    if ($i <= $danh_gia) {
                                                        echo '<i class="fa-solid fa-star active-star"></i>';
                                                    } else {
                                                        echo '<i class="fa-solid fa-star empty-star"></i>';
                                                    }
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <div class="edu-card-meta-pills">
                                            <?php if (!empty($hoc_vien)) : ?>
                                                <span class="edu-card-pill">
                                                    <i class="fa-light fa-user-graduate"></i>
                                                    Học viên: <?php echo esc_html($hoc_vien); ?>
                                                </span>
                                            <?php endif; ?>
                                            <?php if (!empty($thoi_luong)) : ?>
                                                <span class="edu-card-pill">
                                                    <i class="fa-light fa-clock"></i>
                                                    <?php echo esc_html($thoi_luong); ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <h3 class="edu-card-title">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        </h3>
                                        <div class="edu-card-excerpt">
                                            <?php
                                            $excerpt = get_the_excerpt();
                                            $excerpt_length = 20;
                                            $excerpt_words = explode(' ', $excerpt);
                                            $truncated_excerpt = implode(' ', array_slice($excerpt_words, 0, $excerpt_length));
                                            echo esc_html($truncated_excerpt) . '...';
                                            ?>
                                            <a href="<?php the_permalink(); ?>" class="edu-card-readmore">Xem thêm <i
                                                    class="fa-light fa-arrow-right-long"></i></a>
                                        </div>
                                        <div class="edu-card-footer">
                                            <a href="<?php the_permalink(); ?>" class="edu-card-btn">
                                                Đăng ký <i class="fa-light fa-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                        <?php
                            endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php get_footer(); ?>