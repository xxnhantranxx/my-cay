<?php
function BranchFeatured($atts, $content = null)
{
    extract(shortcode_atts(array(
        'class'       => '',
        'img'         => '',
        'is_featured' => 'true',
        'title'       => '',
        'hotline'     => '',
        'hours'       => '',
        'link_text'   => 'Xem chi tiết',
        'link'        => '',
    ), $atts));

    $image_url = '';
    if (!empty($img)) {
        $image_url = is_numeric($img) ? wp_get_attachment_image_url((int) $img, 'full') : $img;
    }

    $show_badge = ($is_featured === 'true' || $is_featured === true || $is_featured === '1' || $is_featured === 1);
    $badge_url  = get_stylesheet_directory_uri() . '/img/branch_featured.png';
    $has_link   = trim((string) $link) !== '';
    $btn_label  = trim((string) $link_text) !== '' ? $link_text : 'Xem chi tiết';

    ob_start();
?>
<div class="branch-featured <?php echo esc_attr($class); ?>">
    <?php if (!empty($image_url) || $show_badge) : ?>
        <div class="branch-featured-media">
            <?php if ($show_badge) : ?>
                <div class="branch-featured-badge">
                    <img src="<?php echo esc_url($badge_url); ?>" alt="Chi nhánh nổi bật">
                </div>
            <?php endif; ?>
            <?php if (!empty($image_url)) : ?>
                <div class="branch-featured-img">
                    <?php if ($has_link) : ?>
                        <a href="<?php echo esc_url($link); ?>" class="block">
                            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>">
                        </a>
                    <?php else : ?>
                        <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>">
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="branch-featured-body">
        <?php if (trim((string) $title) !== '') : ?>
            <h3 class="branch-featured-title">
                <?php if ($has_link) : ?>
                    <a href="<?php echo esc_url($link); ?>"><?php echo $title; ?></a>
                <?php else : ?>
                    <?php echo $title; ?>
                <?php endif; ?>
            </h3>
        <?php endif; ?>

        <?php if (trim((string) $hotline) !== '' || trim((string) $hours) !== '') : ?>
            <div class="branch-featured-meta">
                <?php if (trim((string) $hotline) !== '') : ?>
                    <div class="branch-featured-row">
                        <i class="fa-light fa-phone-volume" aria-hidden="true"></i>
                        <span><?php echo $hotline; ?></span>
                    </div>
                <?php endif; ?>
                <?php if (trim((string) $hours) !== '') : ?>
                    <div class="branch-featured-row">
                        <i class="fa-light fa-clock" aria-hidden="true"></i>
                        <span><?php echo $hours; ?></span>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($has_link) : ?>
            <a href="<?php echo esc_url($link); ?>" class="branch-featured-link">
                <span><?php echo esc_html($btn_label); ?></span>
                <i class="fa-light fa-arrow-right-long" aria-hidden="true"></i>
            </a>
        <?php endif; ?>
    </div>
</div>
<?php
    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}

add_shortcode('BranchFeatured', 'BranchFeatured');
