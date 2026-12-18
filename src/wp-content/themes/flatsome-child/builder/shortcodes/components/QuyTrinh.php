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
        if (have_rows('quy_trinh', 'option')): ?>
    <div class="list_QuyTrinh swiper-wrapper">
        <?php
                // Loop through rows.
                while (have_rows('quy_trinh', 'option')) : the_row();
                    // Load sub field value.
                    $nam = get_sub_field('nam', 'option');
                    $mota = get_sub_field('mota', 'option'); ?>
        <div class="item_QuyTrinh swiper-slide">
            <div class="_0ngs">
                <div class="_6cyu">
                    <div class="_7rar">
                        <div class="_7vni"></div>
                    </div>
                </div>
                <div class="_8oao">
                    <div class="_3jtx">
                        <span class="_5ipg"><?php echo $nam; ?></span>
                    </div>
                    <div class="_7soq"><?php echo $mota; ?></div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <div class="_2tka">
        <div class="cntt-button-prev cntt-button-slide"><i class="fa-light fa-arrow-left-long"></i></div>
        <div class="cntt-button-next cntt-button-slide"><i class="fa-light fa-arrow-right-long"></i></div>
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