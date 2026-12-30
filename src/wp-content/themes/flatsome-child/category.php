<?php get_header(); ?>
<?php
$cat_title = single_cat_title('', false);
if (empty($cat_title)) {
    $cat_title = 'Tin tức';
}
echo do_shortcode('[section label="Banner Top" padding="0px" class="section_page_banner"]
    [BannerWebsite img="388" class="banner-page"]
        <h2>' . esc_html($cat_title) . '</h2>
    [/BannerWebsite]
[/section]');
?>
<section class="section MainVideosArchive">
    <div class="section-bg fill"></div>
    <div class="section-content relative">
        <!-- <div class="row row-small ar_video_r1">
            <div class="col large-12 medium-12 small-12 ar_video_r1_c1 pb-0">
                <div class="col-inner">
                    <div class="_7yob">
                        <h2 class="_7kvg"><?php // single_cat_title(); ?></h2>
                        <div class="_7mwl">
                            <div class="_3jlm"><?php // echo do_shortcode('[fe_widget]'); ?></div>
                        </div>
                    </div>
                    <div class="_7izj"><?php // echo do_shortcode('[fe_chips]'); ?></div>
                </div>
            </div>
        </div> -->
        <div class="row row-small ar_blogs_r2">
            <div class="col large-12 medium-12 small-12 ar_blogs_r2_c1 pb-0">
                <div class="col-inner">
                    <div class="inner-item BlogsBFF">
                        <div class="MainListBlogs">
                            <?php
                            if (have_posts()) :
                                while (have_posts()) : the_post();
                            ?>
                                <div class="item-blogs">
                                    <div class="box-image">
                                        <a href="<?php the_permalink(); ?>" class="block">
                                            <?php the_post_thumbnail('full', array('class' => 'img-fluid')); ?>
                                        </a>
                                        <div class="post-date">
                                            <span class="post-date-day"><?php echo get_the_date('d'); ?></span>
                                            <span class="post-date-month"><?php echo get_the_date('m/Y'); ?></span>
                                        </div>
                                    </div>
                                    <div class="box-text">
                                        <div class="post-title">
                                            <a href="<?php the_permalink(); ?>" class="title textLine-2"><?php the_title(); ?></a>
                                        </div>
                                        <div class="post-content">
                                            <p class="textLine-2"><?php echo get_the_excerpt(); ?></p>
                                        </div>
                                    </div>
                                    <a href="<?php the_permalink(); ?>" class="read-more">
                                        <span>Xem thêm</span>
                                        <i class="fa-light fa-arrow-right-long"></i>
                                    </a>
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