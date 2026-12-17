<?php get_header(); ?>
<?php echo do_shortcode('[block id="banner-tin-tuc"]'); ?>
<section class="section p-0">
    <div class="section-bg fill"></div>
    <div class="section-content relative">
        <div class="row row-collapse row-full-width tab_v1">
            <?php
            $current_cat = get_queried_object();
            
            // Lấy tất cả các danh mục gốc (cấp 1 - parent = 0) để làm tab chuyển hướng
            $categories = get_terms( array(
                'taxonomy'   => 'category',
                'parent'     => 0,
                'hide_empty' => false, // Set thành true nếu muốn ẩn danh mục không có bài viết
            ) );
            
            if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
                foreach ( $categories as $cat ) {
                    // Kiểm tra xem danh mục trong vòng lặp có phải là danh mục đang xem hay không
                    $active_class = ( $current_cat->term_id == $cat->term_id ) ? 'active' : '';
                    ?>
            <div class="col button_tab medium-4 small-12 large-4">
                <div class="col-inner">
                    <p class="mb-0">
                        <a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"
                            class="<?php echo $active_class; ?>">
                            <?php echo esc_html( $cat->name ); ?>
                        </a>
                    </p>
                </div>
            </div>
            <?php
                }
            }
            ?>
        </div>
    </div>
</section>
<section class="section MainVideosArchive">
    <div class="section-bg fill"></div>
    <div class="section-content relative">
        <div class="row row-small ar_blogs_r2">
            <div class="col large-12 medium-12 small-12 ar_blogs_r2_c1 pb-0">
                <div class="col-inner">
                    <div class="inner-item ArchiveBlogs">
                        <div class="ArchiveListBlogs row row-small">
                            <?php
                            if (have_posts()) :
                                while (have_posts()) : the_post();
                            ?>
                            <div class="col large-4 medium-4 small-12 pb-0 mb-4">
                                <div class="col-inner h-100">
                                    <div class="archive-item-blogs">
                                        <div class="box-image">
                                            <a href="<?php the_permalink(); ?>" class="block">
                                                <?php the_post_thumbnail('full', array('class' => 'img-fluid')); ?>
                                            </a>
                                        </div>
                                        <div class="box-text">
                                            <div class="post-title">
                                                <a href="<?php the_permalink(); ?>"
                                                    class="title textLine-2"><?php the_title(); ?></a>
                                            </div>
                                            <div class="post-content">
                                                <p class="textLine-2"><?php echo get_the_excerpt(); ?></p>
                                            </div>
                                            <a href="<?php the_permalink(); ?>" class="btn-readmore">
                                                <i class="fa-regular fa-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                                endwhile;
                                wp_reset_postdata();
                            endif;
                            ?>
                        </div>
                        <div class="pagination-cntt">
                            <?php flatsome_posts_pagination(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php get_footer(); ?>