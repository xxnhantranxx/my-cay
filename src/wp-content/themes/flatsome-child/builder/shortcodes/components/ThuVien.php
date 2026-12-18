<?php
// Shortcode build
function ThuVien($atts)
{
    $atts = shortcode_atts(array(
        'class' => '',
    ), $atts);

    $class = esc_attr($atts['class']);
    ob_start();
?>
<div class="ThuVien <?php echo $class; ?>">
    <?php if (function_exists('have_rows') && have_rows('thu_vien', 'option')) : ?>
        <div class="thu-vien-nav">
            <div class="cntt-button-thu-vien-prev cntt-button" aria-label="Previous">
                <i class="fa-light fa-arrow-left-long"></i>
            </div>
            <div class="cntt-button-thu-vien-next cntt-button" aria-label="Next">
                <i class="fa-light fa-arrow-right-long"></i>
            </div>
        </div>
        <div class="SlideThuVien swiper">
            <div class="swiper-wrapper list_thu_vien">
                <?php
                while (have_rows('thu_vien', 'option')) : the_row();
                    $anh_thu_vien = get_sub_field('anh_thu_vien', 'option');

                    if (is_array($anh_thu_vien)) {
                        $image_url = !empty($anh_thu_vien['url']) ? $anh_thu_vien['url'] : '';
                        $image_alt = !empty($anh_thu_vien['alt']) ? $anh_thu_vien['alt'] : 'Thư viện ảnh';
                    } elseif (is_numeric($anh_thu_vien)) {
                        $image_url = wp_get_attachment_image_url((int) $anh_thu_vien, 'full');
                        $image_alt = get_post_meta((int) $anh_thu_vien, '_wp_attachment_image_alt', true) ?: 'Thư viện ảnh';
                    } else {
                        $image_url = (string) $anh_thu_vien;
                        $image_alt = 'Thư viện ảnh';
                    }

                    if (empty($image_url)) {
                        continue;
                    }
                ?>
                    <div class="item_ThuVien swiper-slide">
                        <div class="card-thu-vien-img" data-fancybox="thu-vien" data-src="<?php echo esc_url($image_url); ?>">
                            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt); ?>">
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php
    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}

add_shortcode('ThuVien', 'ThuVien');
