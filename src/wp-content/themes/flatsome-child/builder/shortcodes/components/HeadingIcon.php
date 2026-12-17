<?php
function HeadingIcon($atts, $content)
{
    extract(shortcode_atts(array(
        'class' => '',
        'subtitle' => '',
        'icon' => '',
        'title' => '',
        'description' => '',
    ), $atts));
    ob_start();
?>
<div class="HeadingIcon <?php echo $class; ?>">
    <?php
        if ($subtitle) { ?>
    <h4 class="subtitle wow animate__animated animate__fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.1s">
        <?php if ($icon): ?>
        <img src="<?php echo wp_get_attachment_image_url($icon, 'full'); ?>" alt="<?php echo $subtitle; ?>">
        <?php endif; ?>
        <span><?php echo $subtitle; ?></span>
    </h4>
    <?php } ?>
    <h2 class="title wow animate__animated animate__fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.3s">
        <?php echo $title; ?></h2>
    <?php if ($description): ?>
    <p class="description wow animate__animated animate__fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.5s">
        <?php echo $description; ?></p>
    <?php endif; ?>
</div>
<?php
    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}

add_shortcode('HeadingIcon', 'HeadingIcon');