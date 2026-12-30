<?php
// Shortcode build
function QuyTrinh($atts, $content = null)
{
    extract(shortcode_atts(array(
        'layout' => 'home',
        'class'  => '',
    ), $atts));

    $allowed_layouts = array('home', 'detail');
    $layout = in_array($layout, $allowed_layouts, true) ? $layout : 'home';
    $wrapper_classes = trim('QuyTrinh swiper QuyTrinh--' . $layout . ' ' . $class);

    ob_start();
?>
<div class="<?php echo esc_attr($wrapper_classes); ?>">
    <?php if (have_rows('quy_trinh', 'option')) : ?>
    <div class="list_QuyTrinh swiper-wrapper">
        <?php
        while (have_rows('quy_trinh', 'option')) :
            the_row();
            $nam = get_sub_field('nam', 'option');
            $tieu_de_chi_tiet = ($layout === 'detail') ? get_sub_field('tieu_de_chi_tiet', 'option') : '';
            $noi_dung = ($layout === 'detail')
                ? get_sub_field('mota_chi_tiet', 'option')
                : get_sub_field('mota', 'option');
        ?>
        <div class="item_QuyTrinh swiper-slide">
            <div class="_0ngs">
                <div class="_6cyu">
                    <div class="_7rar">
                        <div class="_7vni"></div>
                    </div>
                </div>
                <div class="_8oao">
                    <?php if (trim((string) $nam) !== '') : ?>
                    <div class="_3jtx">
                        <span class="_5ipg"><?php echo esc_html((string) $nam); ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if ($layout === 'detail' && trim((string) $tieu_de_chi_tiet) !== '') : ?>
                    <h4 class="quy-trinh-title"><?php echo esc_html((string) $tieu_de_chi_tiet); ?></h4>
                    <?php endif; ?>
                    <?php if (trim((string) $noi_dung) !== '') : ?>
                    <div class="_7soq"><?php echo wp_kses_post((string) $noi_dung); ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <div class="_2tka">
        <div class="cntt-button-prev cntt-button-slide"><i class="fa-light fa-arrow-left-long"></i></div>
        <div class="cntt-button-next cntt-button-slide"><i class="fa-light fa-arrow-right-long"></i></div>
    </div>
    <?php endif; ?>
</div>
<?php
    echo do_shortcode((string) $content);
    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}

add_shortcode('QuyTrinh', 'QuyTrinh');