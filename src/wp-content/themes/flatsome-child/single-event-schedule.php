<?php get_header(); ?>
<section class="section SingleEvent">
    <div class="section-bg fill"></div>
    <div class="section-content relative">
        <div class="row row-small single-event-r1">
            <div class="col large-9 medium-9 small-12 single-event-r1_c1 pb-0">
                <div class="col-inner SingleEventContent">
                    <?php if (have_posts()) : while (have_posts()) : the_post(); 
                        $time_event     = get_field('time_event');
                        $location_event = get_field('location_event');
                        
                        $categories = get_the_terms(get_the_ID(), 'category-event-schedule');
                        $cat_name = '';
                        if (!empty($categories) && !is_wp_error($categories)) {
                            $cat_name = $categories[0]->name;
                        }
                    ?>
                    <div class="single-event-header">
                        <?php if (!empty($cat_name)) : ?>
                            <span class="event-cat-tag"><?php echo esc_html($cat_name); ?></span>
                        <?php endif; ?>
                        <h1 class="single-event-title"><?php the_title(); ?></h1>
                    </div>
                    
                    <div class="event-meta-info-strip">
                        <div class="meta-strip-item">
                            <i class="fa-light fa-calendar-day"></i>
                            <div>
                                <span class="meta-label">Ngày tổ chức:</span>
                                <span class="meta-val"><?php echo get_the_date('d/m/Y'); ?></span>
                            </div>
                        </div>
                        <?php if (!empty($time_event)) : ?>
                            <div class="meta-strip-item">
                                <i class="fa-light fa-clock"></i>
                                <div>
                                    <span class="meta-label">Thời gian:</span>
                                    <span class="meta-val"><?php echo esc_html($time_event); ?></span>
                                </div>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($location_event)) : ?>
                            <div class="meta-strip-item">
                                <i class="fa-light fa-location-dot"></i>
                                <div>
                                    <span class="meta-label">Địa điểm:</span>
                                    <span class="meta-val"><?php echo esc_html($location_event); ?></span>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="event-sharing-strip">
                        <div class="SharePost">
                            <div class="_2lfc">
                                <span class="_8yeh">Chia sẻ sự kiện</span>
                                <i class="fa-light fa-share-nodes"></i>
                            </div>
                            <div class="_2dzo">
                                <?php echo do_shortcode('[share]'); ?>
                            </div>
                        </div>
                    </div>

                    <div class="single-event-thumbnail">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('full', array('class' => 'img-fluid')); ?>
                        <?php endif; ?>
                    </div>

                    <div class="single-event-content entry-content">
                        <?php the_content(); ?>
                    </div>
                    <?php endwhile; endif; ?>
                </div>
            </div>

            <div class="col large-3 medium-3 small-12 single-event-r1_c2 pb-0">
                <div class="col-inner SingleEventSidebar">
                    <div class="single-event-sidebar-title">
                        <h2>Sự kiện liên quan</h2>
                    </div>
                    <div class="single-event-sidebar-content">
                        <?php
                        $category_ids = array();
                        if ($categories && !is_wp_error($categories)) {
                            foreach ($categories as $category) {
                                $category_ids[] = $category->term_id;
                            }
                        }

                        $args = array(
                            'post_type'      => 'event-schedule',
                            'posts_per_page' => 5,
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                            'post_status'    => 'publish',
                            'post__not_in'   => array(get_the_ID()),
                        );

                        if (!empty($category_ids)) {
                            $args['tax_query'] = array(
                                array(
                                    'taxonomy' => 'category-event-schedule',
                                    'field'    => 'term_id',
                                    'terms'    => $category_ids,
                                ),
                            );
                        }

                        $query = new WP_Query($args);
                        if ($query->have_posts()) :
                            while ($query->have_posts()) : $query->the_post(); 
                                $sidebar_time = get_field('time_event');
                            ?>
                            <div class="single-event-sidebar-item">
                                <div class="image-post">
                                    <a href="<?php the_permalink(); ?>" class="block">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <?php the_post_thumbnail('thumbnail', array('class' => 'img-fluid')); ?>
                                        <?php else : ?>
                                            <img src="<?php echo get_stylesheet_directory_uri() . '/img/image-plaholder.jpg'; ?>" class="img-fluid" alt="Placeholder">
                                        <?php endif; ?>
                                    </a>
                                </div>
                                <div class="text-post">
                                    <h3 class="_6mmh">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h3>
                                    <div class="post-meta-sidebar">
                                        <span class="date"><i class="fa-light fa-calendar"></i> <?php echo get_the_date('d/m/Y'); ?></span>
                                        <?php if (!empty($sidebar_time)) : ?>
                                            <span class="time"><i class="fa-light fa-clock"></i> <?php echo esc_html($sidebar_time); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endwhile;
                        else :
                            echo '<p class="no-events">Không có sự kiện liên quan.</p>';
                        endif;
                        wp_reset_postdata();
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php get_footer(); ?>
