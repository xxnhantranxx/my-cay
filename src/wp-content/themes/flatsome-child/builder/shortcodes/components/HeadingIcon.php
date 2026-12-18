<?php
function HeadingIcon($atts, $content)
{
    extract(shortcode_atts(array(
        'class' => '',
        'subtitle' => '',
        'subtitle_color' => '',
        'title' => '',
        'title_color' => '',
        'description' => '',
        'align' => '',
    ), $atts));

    $wrapper_style = '';
    if (in_array($align, array('left', 'center', 'right'), true)) {
        $wrapper_style = 'text-align: ' . $align . ';';
    }
    $subtitle_style = !empty($subtitle_color) ? 'color: ' . $subtitle_color . ';' : '';
    $title_style = !empty($title_color) ? 'color: ' . $title_color . ';' : '';

    ob_start();
?>
<div class="HeadingIcon <?php echo esc_attr($class); ?>"<?php if ($wrapper_style) : ?> style="<?php echo esc_attr($wrapper_style); ?>"<?php endif; ?>>
    <?php if (trim((string) $subtitle) !== '') : ?>
    <h4 class="subtitle wow animate__animated animate__fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.1s"<?php if ($subtitle_style) : ?> style="<?php echo esc_attr($subtitle_style); ?>"<?php endif; ?>>
        <span><?php echo $subtitle; ?></span>
    </h4>
    <?php endif; ?>
    <?php if (trim((string) $title) !== '') : ?>
    <h2 class="title wow animate__animated animate__fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.3s"<?php if ($title_style) : ?> style="<?php echo esc_attr($title_style); ?>"<?php endif; ?>>
        <?php echo $title; ?></h2>
    <?php endif; ?>
    <?php if($description): ?>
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
