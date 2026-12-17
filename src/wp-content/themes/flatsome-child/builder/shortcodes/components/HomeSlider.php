<?php
function HomeSlider($atts, $content)
{
    extract(shortcode_atts(array(
        'class' => '',
    ), $atts));
    ob_start();
?>
<div class="HomeSlider aos-init relative -mt-75px swiper <?php echo $class; ?>">
    <?php
        // Check rows exists.
        if (have_rows('slide_home', 'option')): ?>
    <div class="swiper-wrapper list_homeBanner">
        <?php
                // Loop through rows.
                while (have_rows('slide_home', 'option')) : the_row();
                    // Load sub field value.
                    $heading_slide_home = get_sub_field('heading_slide_home');
                    $subtitle_slide_home = get_sub_field('subtitle_slide_home');
                    $mo_ta_slide_home = get_sub_field('mo_ta_slide_home');
                    $text_button_slide_home = get_sub_field('text_button_slide_home');
                    $link_button_slide_home = get_sub_field('link_button_slide_home');
                    $type_slider = get_sub_field('type_slider');
                    $image_slide_home = get_sub_field('image_slide_home');
                    $video_slide_home = get_sub_field('video_slide_home');
                ?>
        <div class="swiper-slide item_homeBanner relative">
            <div class="img_background z-1">
                <?php if ($type_slider): ?>
                <img src="<?php echo $image_slide_home; ?>" class="w-full h-screen object-cover">
                <?php else: ?>
                <video src="<?php echo $video_slide_home; ?>" class="w-full h-screen object-cover" autoplay muted loop>
                </video>
                <?php endif; ?>
            </div>
            <div class="content_slide_home container bottom-30 left-1p2 -translate-x-1p2 z-2">
                <h4 class="subtitle_slide animate__animated animate__fadeInUp animate__delay-0s">
                    <?php echo $subtitle_slide_home; ?></h4>
                <h2 class="heading_slide_home animate__animated animate__fadeInUp animate__delay-0-5s">
                    <?php echo $heading_slide_home; ?>
                </h2>
                <p class="_1luf animate__animated animate__fadeInUp animate__delay-0-5s">
                    <?php echo $mo_ta_slide_home; ?>
                </p>
                <a href="<?php echo $link_button_slide_home; ?>"
                    class="button lowercase button_slide_home animate__animated animate__bounceIn animate__delay-1s"><span><?php echo $text_button_slide_home; ?></span><i
                        class="fa-regular fa-arrow-right"></i></a>
            </div>
        </div>
        <?php
                endwhile; ?>
    </div>
    <?php
        // No value.
        else :
        // Do something...
        endif; ?>
    <div class="_9byf">
        <div class="container">
            <div class="pagination-home-slider"></div>
            <div class="_9tfr">
                <div class="autoplay-progress">
                    <svg viewBox="0 0 100 100">
                        <circle class="progress-bg" cx="50" cy="50" r="46"></circle>
                        <circle class="progress-bar" cx="50" cy="50" r="46"></circle>
                    </svg>
                    <div class="pause-icon">
                        <i class="fa-solid fa-pause"></i>
                    </div>
                    <span style="display: none;"></span>
                </div>
                <div class="navigation-prev"><i class="fa-regular fa-chevron-left"></i></div>
                <div class="navigation-next"><i class="fa-regular fa-chevron-right"></i></div>
                <div class="pagination-home-slider" style="display: none !important;"></div>
            </div>
        </div>
    </div>
</div>
<?php
    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}

add_shortcode('HomeSlider', 'HomeSlider');