<?php
function BoxWebsite($atts, $content)
{
    extract(shortcode_atts(array(
        'align' => 'left',
        'img' => '',
        'icon' => '',
        'sub_title' => '',
        'title' => '',
        // 'desc' => '',
        'class' => '',
    ), $atts));
    if (empty($img)) {
        return '<div class="uxb-no-content uxb-image">Upload Image...</div>';
    }
    ob_start();
?>
    <div class="BoxWebsite <?php echo $class; ?> <?php echo $align; ?>">
        <?php if ($align == 'left') { ?>
            <div class="image-box-website">
                <div class="image-main">
                    <img src="<?php echo wp_get_attachment_image_url($img, 'full'); ?>">
                </div>
            </div>
        <?php } ?>
        <div class="text-box-website">
            <div class="inner-box">
                <div class="_3jta">
                    <h4 class="_1yba"><?php echo $sub_title; ?></h4>
                </div>
                <div class="_1cbw">
                    <h2 class="_5efw"><?php echo $title; ?></h2>
                </div>
                <div class="_7tpb">
                    <?php echo do_shortcode($content); ?>
                </div>
                <?php if (!empty($icon)) { ?>
                    <div class="_8czc"><img src="<?php echo wp_get_attachment_image_url($icon, 'full'); ?>"></div>
                <?php } ?>
            </div>
        </div>
        <?php if ($align == 'right') { ?>
            <div class="image-box-website">
                <div class="image-main">
                    <img src="<?php echo wp_get_attachment_image_url($img, 'full'); ?>">
                </div>
            </div>
        <?php } ?>
    </div>
<?php
    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}

add_shortcode('BoxWebsite', 'BoxWebsite');
