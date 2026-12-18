<?php
function Wave($atts, $content)
{
    extract(shortcode_atts(array(
        'color' => '#FBFBFB',
        'margin_top' => '-52',
        'img' => '',
        'class' => '',
    ), $atts));
    $wave_color = !empty($color) ? $color : '#FBFBFB';
    $margin_top_val = ($margin_top !== '' && $margin_top !== null) ? trim((string) $margin_top) : '-52';
    $margin_top_css = is_numeric($margin_top_val) ? $margin_top_val . 'px' : $margin_top_val;
    ob_start();
?>
<div class="wave-container <?php echo esc_attr($class); ?>" style="margin-top: <?php echo esc_attr($margin_top_css); ?>; --wave-color: <?php echo esc_attr($wave_color); ?>;">
    <svg xmlns="http://www.w3.org/2000/svg" width="1366" height="52" viewBox="0 0 1366 52" fill="none">
        <path
            d="M583.247 39.292H-1V52H1368V39.292H789.153C762.755 36.3873 749.556 29.8517 723.597 14.6021C687.08 -10.9083 665.081 2.2571 641.763 14.6021C618.444 26.947 598.646 39.292 583.247 39.292Z"
            fill="<?php echo esc_attr($wave_color); ?>" />
    </svg>
    <?php
        if($img != ''):
        ?>
    <img src="<?php echo wp_get_attachment_image_url($img,'full'); ?>" class="_5wqe">
    <?php endif; ?>
</div>
<?php
    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}

add_shortcode('Wave', 'Wave');