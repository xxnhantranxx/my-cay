<?php
function CardProduct($atts, $content = null)
{
    extract(shortcode_atts(array(
        'class'       => '',
        'img'         => '',
        'title'       => '',
        'price'       => '',
        'description' => '',
        'link'        => '',
    ), $atts));

    $image_url = '';
    if (!empty($img)) {
        $image_url = is_numeric($img) ? wp_get_attachment_image_url((int) $img, 'full') : $img;
    }

    $has_link = trim((string) $link) !== '';
    $tag = $has_link ? 'a' : 'div';
    $link_attr = $has_link ? ' href="' . esc_url($link) . '"' : '';

    ob_start();
?>
<div class="card-product <?php echo esc_attr($class); ?>">
    <<?php echo $tag; ?> class="card-product-inner" <?php echo $link_attr; ?>>
        <?php if (!empty($image_url)) : ?>
        <div class="card-product-img">
            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>">
        </div>
        <?php endif; ?>
        <div class="card-product-content">
            <?php if (trim((string) $title) !== '' || trim((string) $price) !== '') : ?>
            <div class="card-product-header">
                <?php if (trim((string) $title) !== '') : ?>
                <h3 class="card-product-title _2wqm-title"><?php echo $title; ?></h3>
                <?php endif; ?>
                <?php if (trim((string) $price) !== '') : ?>
                <span class="card-product-price"><?php echo $price; ?></span>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            <?php if (trim((string) $description) !== '') : ?>
            <div class="card-product-description">
                <p class="_21ux textLine-2"><?php echo $description; ?></p>
            </div>
            <?php endif; ?>
        </div>
    </<?php echo $tag; ?>>
</div>
<?php
    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}

add_shortcode('CardProduct', 'CardProduct');