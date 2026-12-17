<?php

function Team($atts)
{
    extract(shortcode_atts(array(
        'cat' => '',
        'offset' => 0,
        'count' => 8,
    ), $atts));
    ob_start();

    $terms = get_terms(array(
        'taxonomy' => 'type-team',
        'hide_empty' => false, // để hiển thị cả những term không có bài viết nào
    ));
    $cat_ids = array();
    foreach ($terms as $term) {
        $cat_ids[] = $term->term_id;
    }
    if ($cat == '') {
        $cat =  $cat_ids;
    }
?>
    <div class="Team">
        <div class="MainListTeam row">
            <?php
            $args = array(
                'post_type' => 'team',
                'tax_query' => array(                     //(array) - Lấy bài viết dựa theo taxonomy
                    'relation' => 'AND',                      //(string) - Mối quan hệ giữa các tham số bên trong, AND hoặc OR
                    array(
                        'taxonomy' => 'type-team',
                        'field' => 'id',
                        'terms' => $cat,
                    )
                ),
                'posts_per_page' => $count,
                'offset' => $offset,
                'order' => 'DESC',
                'orderby' => 'date',
            );
            $the_query = new WP_Query($args);

            if ($the_query->have_posts()) :
                while ($the_query->have_posts()) : $the_query->the_post(); 
                $chuc_vu = get_field('chuc_vu');
                $trinh_do_chuyen_mon = get_field('trinh_do_chuyen_mon');
                $thanh_tich = get_field('thanh_tich');
                ?>

                <div class="hands-ben col large-6 medium-6 small-12 RemovePaddingBottom">
                    <div class="col-inner">
                        <div class="inner-item">
                            <a href="#<?php echo get_the_ID(); ?>" class="team-link">
                                <div class="item-image">
                                    <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>" alt="">
                                </div>
                                <div class="item-content">
                                    <h3 class="_3bxa"><?php the_title(); ?></h3>
                                    <div class="wrap-chucvu">
                                        <span class="_7aza"><?php echo $chuc_vu; ?></span>
                                    </div>
                                    <div class="_5lui">
                                        <?php if($trinh_do_chuyen_mon) : ?>
                                        <div class="_7ieo">
                                            <div class="content-text"><?php echo $trinh_do_chuyen_mon; ?></div>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <?php if($thanh_tich) : ?>
                                        <div class="_9jjt">
                                            <div class="content-text"><?php echo $thanh_tich; ?></div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="read-more-btn">
                                        Xem thông tin <span class="plus-icon">+</span>
                                    </div>
                                </div>
                            </a>
                            <div id="<?php echo get_the_ID(); ?>" class="precures-owes lightbox-by-id lightbox-content lightbox-white mfp-hide">
                                <div class="_2qzs">
                                    <div class="item-image">
                                        <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>" alt="">
                                    </div>
                                    <div class="_6izh">
                                        <h3><?php the_title(); ?></h3>
                                        <span class="_7aza"><?php echo $chuc_vu; ?></span>
                                        <div class="_5lui">
                                            <div class="_7ieo">
                                                <?php echo $trinh_do_chuyen_mon; ?>
                                            </div>
                                            <div class="_9jjt">
                                                <?php echo $thanh_tich; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                    
                <?php endwhile;

            endif;
            wp_reset_postdata();
            ?>
        </div>
    </div>
<?php

    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}

add_shortcode('Team', 'Team');
