<?php
function CardService($atts, $content)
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
<div class="card-service">
    <div class="card-service-title wow animate__animated animate__fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.1s">
        <h3 class="_2wqm-title"><?php echo $title; ?></h3>
    </div>
    <div class="card-service-img wow animate__animated animate__zoomIn" data-wow-duration="0.8s" data-wow-delay="0.3s">
        <img src="<?php echo wp_get_attachment_image_url($img,'full'); ?>">
    </div>
    <div class="card-service-description wow animate__animated animate__fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.5s">
        <p class="_21ux"><?php echo $description; ?></p>
    </div>
</div>
<?php
    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}

add_shortcode('CardService', 'CardService');