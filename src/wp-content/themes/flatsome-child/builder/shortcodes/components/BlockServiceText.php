<?php
function BlockServiceText($atts, $content)
{
    extract(shortcode_atts(array(
        'class' => '',
        'subtitle' => '',
        'title' => '',
        'description' => '',
    ), $atts));
    ob_start();
?>
    <div class="BlockServiceText <?php echo $class; ?>">
        <h2 class="title wow animate__animated animate__fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.3s"><?php echo $title; ?></h2>
        <?php if($description): ?>
            <p class="description wow animate__animated animate__fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.5s"><?php echo $description; ?></p>
        <?php endif; ?>
        <div class="wow animate__animated animate__bounceIn" data-wow-duration="0.8s" data-wow-delay="0.7s">
            <?php echo do_shortcode($content); ?>
        </div>
    </div>
<?php
    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}

add_shortcode('BlockServiceText', 'BlockServiceText');
