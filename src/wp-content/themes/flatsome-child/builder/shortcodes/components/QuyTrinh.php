<?php
// Shortcode build
function QuyTrinh($atts, $content)
{
    extract(shortcode_atts(array(
        'class' => '',
    ), $atts));
    ob_start();
?>
<div class="QuyTrinh swiper <?php echo $class; ?>">
    <?php
        // Check rows exists.
        if (have_rows('chuong_trinh_dao_tao', 'option')): ?>
    <div class="list_QuyTrinh swiper-wrapper">
        <?php
                // Loop through rows.
                while (have_rows('chuong_trinh_dao_tao', 'option')) : the_row();
                    // Load sub field value.
                    $anh_chuong_trinh = get_sub_field('anh_chuong_trinh');
                    $tieu_de_chuong_trinh = get_sub_field('tieu_de_chuong_trinh');
                    $desc_chuong_trinh = get_sub_field('desc_chuong_trinh'); 
                    ?>
        <div class="item_QuyTrinh swiper-slide">
            <div class="_7ejh">
                <div class="_1otf"><img src="<?php echo esc_url($anh_chuong_trinh); ?>"
                        alt="<?php echo esc_attr($tieu_de_chuong_trinh); ?>"></div>
                <div class="_2ivd">
                    <h3 class="_8smb textLine-2"><?php echo esc_html($tieu_de_chuong_trinh); ?></h3>
                    <p class="_1qgh textLine-2"><?php echo esc_html($desc_chuong_trinh); ?></p>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <!-- Navigation & Pagination -->
    <div class="quytrinh-pagination-container">
        <div class="quytrinh-progress-bar">
            <div class="quytrinh-progress-fill"></div>
        </div>
        <div class="quytrinh-controls">
            <div class="cntt-button-prev"><i class="fa-solid fa-caret-left"></i></div>
            <span class="quytrinh-fraction">1/1</span>
            <div class="cntt-button-next"><i class="fa-solid fa-caret-right"></i></div>
        </div>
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

add_shortcode('QuyTrinh', 'QuyTrinh');