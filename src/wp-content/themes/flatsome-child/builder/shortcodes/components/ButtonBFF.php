<?php

function button_bff_sanitize_icon_classes($raw_classes)
{
    $tokens = preg_split('/\s+/', trim((string) $raw_classes));
    if (!is_array($tokens)) {
        return '';
    }

    $clean = array_filter(array_map('sanitize_html_class', $tokens));
    return implode(' ', $clean);
}

function ButtonBFF($atts, $content = null)
{
    extract(shortcode_atts(array(
        'class'            => '',
        'title'            => '',
        'link'             => '',
        'show_prefix_icon' => 'false',
        'prefix_icon'      => '',
        'show_suffix_icon' => 'false',
        'suffix_icon'      => '',
    ), $atts));

    $link = esc_url($link);
    $prefix_icon_class = filter_var($show_prefix_icon, FILTER_VALIDATE_BOOLEAN)
        ? button_bff_sanitize_icon_classes($prefix_icon)
        : '';
    $suffix_icon_class = filter_var($show_suffix_icon, FILTER_VALIDATE_BOOLEAN)
        ? button_bff_sanitize_icon_classes($suffix_icon)
        : '';

    ob_start();
?>
<div class="ButtonBFF">
    <a href="<?php echo $link; ?>" class="button button-bff <?php echo esc_attr($class); ?>">
        <?php if ($prefix_icon_class !== '') : ?>
            <i class="<?php echo esc_attr($prefix_icon_class); ?> button-bff-icon button-bff-icon--prefix" aria-hidden="true"></i>
        <?php endif; ?>
        <span class="_7vko"><?php echo $title; ?></span>
        <?php if ($suffix_icon_class !== '') : ?>
            <i class="<?php echo esc_attr($suffix_icon_class); ?> button-bff-icon button-bff-icon--suffix" aria-hidden="true"></i>
        <?php endif; ?>
    </a>
</div>
<?php
    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}

add_shortcode('ButtonBFF', 'ButtonBFF');