<?php
// Shortcode build
function QuyTrinhDichVu($atts, $content)
{
    extract(shortcode_atts(array(
        'class' => '',
    ), $atts));
    ob_start();
?>
<div class="QuyTrinhDichVu swiper <?php echo $class; ?>">
    <?php
        // Check rows exists.
        if (have_rows('chuyen_nganh', 'option')): ?>
    <div class="list_QuyTrinhDichVu swiper-wrapper">
        <?php
                // Loop through rows.
                while (have_rows('chuyen_nganh', 'option')) : the_row();
                    // Load sub field value.
                    $icon_chuyen_nganh = get_sub_field('icon_chuyen_nganh'); // Trả về dạng url
                    $text_chuyen_nganh = get_sub_field('text_chuyen_nganh');
                    ?>
        <div class="item_QuyTrinhDichVu swiper-slide">
            <div class="_9nuqjns">
                <div class="quy-trinh-icon">
                    <?php if($icon_chuyen_nganh): ?>
                    <img src="<?php echo esc_url($icon_chuyen_nganh); ?>"
                        alt="<?php echo esc_attr($text_chuyen_nganh); ?>">
                    <?php endif; ?>
                </div>
                <div class="quy-trinh-content">
                    <h3 class="_0wtavwf"><?php echo esc_html($text_chuyen_nganh); ?></h3>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php
        // No value.
        else :
        // Do something...
        endif; ?>

    <?php echo do_shortcode($content);
    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}

add_shortcode('QuyTrinhDichVu', 'QuyTrinhDichVu');