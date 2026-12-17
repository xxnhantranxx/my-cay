<?php
function CardOverView($atts, $content)
{
    extract(shortcode_atts(array(
        'class' => '',
        'img' => '',
        'title' => '',
        'description' => '',
        'link' => '',
    ), $atts));
    ob_start();
    $link = esc_url($link);
?>
<div class="card-overview wow animate__animated animate__zoomIn <?php echo $class; ?>" data-wow-duration="0.8s">
    <div class="card-overview-img">
        <a href="<?php echo $link; ?>" class="block _4yir">
            <img src="<?php echo wp_get_attachment_image_url($img,'full'); ?>">
        </a>
    </div>
    <div class="card-overview-body">
        <div class="card-overview-title">
            <a href="<?php echo $link; ?>" class="_7hjf block">
                <h3 class="_2wqm-title"><?php echo $title; ?></h3>
            </a>
        </div>
        <div class="card-overview-description">
            <p class="_1jjt textLine-2"><?php echo $description; ?></p>
        </div>
        <a href="<?php echo $link; ?>" class="card-overview-button">
            <span>Xem thêm</span>
            <i class="fa-regular fa-arrow-right"></i>
        </a>
    </div>
</div>
<?php
    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}

add_shortcode('CardOverView', 'CardOverView');