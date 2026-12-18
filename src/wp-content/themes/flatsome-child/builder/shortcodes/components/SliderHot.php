<?php

function SliderHot($atts)
{
    extract(shortcode_atts(array(
        'class' => '',
    ), $atts));
    ob_start();
?>
<div class="SliderHot <?php echo esc_attr($class); ?>">
    <div class="SlideSliderHot swiper">
        <?php if (function_exists('have_rows') && have_rows('slider_uu_dai', 'option')) : ?>
            <div class="swiper-wrapper list_slider_uu_dai">
                <?php
                while (have_rows('slider_uu_dai', 'option')) : the_row();
                    $image_uu_dai = get_sub_field('image_uu_dai');
                    $is_hot       = get_sub_field('is_hot');
                    $link_uu_dai  = get_sub_field('link_uu_dai');

                    if (is_array($image_uu_dai)) {
                        $image_url = !empty($image_uu_dai['url']) ? $image_uu_dai['url'] : '';
                        $image_alt = !empty($image_uu_dai['alt']) ? $image_uu_dai['alt'] : 'Ưu đãi';
                    } elseif (is_numeric($image_uu_dai)) {
                        $image_url = wp_get_attachment_image_url((int) $image_uu_dai, 'full');
                        $image_alt = get_post_meta((int) $image_uu_dai, '_wp_attachment_image_alt', true) ?: 'Ưu đãi';
                    } else {
                        $image_url = (string) $image_uu_dai;
                        $image_alt = 'Ưu đãi';
                    }
                ?>
                    <div class="card-item swiper-slide">
                        <?php if (!empty($is_hot)) : ?>
                            <div class="slider-hot-badge">
                                <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/img/icons/uu-dai-hot.png'); ?>" alt="Ưu đãi Hot" class="badge-hot-img">
                            </div>
                        <?php endif; ?>
                        <div class="card-slider-hot-img">
                            <?php if (!empty($link_uu_dai)) : ?>
                                <a href="<?php echo esc_url($link_uu_dai); ?>" class="block _4yir">
                                    <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt); ?>">
                                </a>
                            <?php else : ?>
                                <div class="block _4yir">
                                    <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt); ?>">
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            <div class="swiper-pagination pagination-slider-hot"></div>
        <?php endif; ?>
    </div>
</div>
<?php
    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}

add_shortcode('SliderHot', 'SliderHot');
