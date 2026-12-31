<?php

function ServiceOther($atts)
{
    extract(shortcode_atts(array(
        'source' => 'list_service_other',
        'rows'   => 'one',
        'class'  => '',
    ), $atts));

    $field_map = array(
        'list_service_other' => array(
            'repeater' => 'list_service_other',
            'heading'  => 'heading_service_other',
            'image'    => 'image_service_other',
            'link'     => 'link_service_other',
        ),
        'list_menu_store' => array(
            'repeater' => 'list_menu_store',
            'heading'  => 'heading_menu_store',
            'image'    => 'image_menu_store',
            'link'     => 'link_menu_store',
        ),
    );

    $config     = isset($field_map[$source]) ? $field_map[$source] : $field_map['list_service_other'];
    $rows_count = in_array((string) $rows, array('2', 'two'), true) ? 2 : 1;
    $slider_id  = function_exists('wp_unique_id') ? wp_unique_id('service-other-') : uniqid('service-other-');
    $extra_cls  = ($rows_count === 2) ? 'is-two-rows' : '';

    $items = array();
    if (function_exists('have_rows') && have_rows($config['repeater'], 'option')) {
        while (have_rows($config['repeater'], 'option')) {
            the_row();
            $image_raw = get_sub_field($config['image']);
            if (is_array($image_raw)) {
                $image_url = !empty($image_raw['url']) ? $image_raw['url'] : '';
            } elseif (is_numeric($image_raw)) {
                $image_url = wp_get_attachment_image_url((int) $image_raw, 'full');
            } else {
                $image_url = (string) $image_raw;
            }

            $items[] = array(
                'heading' => (string) get_sub_field($config['heading']),
                'image'   => $image_url,
                'link'    => (string) get_sub_field($config['link']),
            );
        }
    }

    $render_card = function ($item, $slide_class = '') {
        $has_link = trim($item['link']) !== '';
        $has_title = trim($item['heading']) !== '';
        ob_start();
        ?>
        <div class="card-item <?php echo esc_attr($slide_class); ?>">
            <div class="card-service-other-img">
                <?php if ($has_link) : ?>
                    <a href="<?php echo esc_url($item['link']); ?>" class="block _4yir">
                        <img src="<?php echo esc_url($item['image']); ?>" alt="<?php echo esc_attr($item['heading']); ?>">
                    </a>
                <?php else : ?>
                    <div class="block _4yir">
                        <img src="<?php echo esc_url($item['image']); ?>" alt="<?php echo esc_attr($item['heading']); ?>">
                    </div>
                <?php endif; ?>
            </div>
            <?php if ($has_title) : ?>
                <div class="card-service-other-title">
                    <?php if ($has_link) : ?>
                        <a href="<?php echo esc_url($item['link']); ?>" class="_7hjf block">
                            <h3 class="_2wqm-title textLine-1"><?php echo esc_html($item['heading']); ?></h3>
                        </a>
                    <?php else : ?>
                        <div class="_7hjf block">
                            <h3 class="_2wqm-title textLine-1"><?php echo esc_html($item['heading']); ?></h3>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    };

    ob_start();
?>
<div class="ServiceOther <?php echo esc_attr(trim($extra_cls . ' ' . $class)); ?>">
    <div class="center-flex headding-category">
        <div class="cntt-navigation">
            <div class="cntt-button-service-other-prev cntt-button"><i class="fa-light fa-arrow-left-long"></i></div>
            <div class="cntt-button-service-other-next cntt-button"><i class="fa-light fa-arrow-right-long"></i></div>
        </div>
    </div>
    <div class="SlideServiceOther swiper" data-rows="<?php echo esc_attr($rows_count); ?>" data-swiper-id="<?php echo esc_attr($slider_id); ?>">
        <?php if (!empty($items)) : ?>
            <div class="swiper-wrapper <?php echo esc_attr($config['repeater']); ?>">
                <?php if ($rows_count === 2) : ?>
                    <?php foreach (array_chunk($items, 2) as $pair) : ?>
                        <div class="swiper-slide service-other-col">
                            <?php
                            foreach ($pair as $item) {
                                echo $render_card($item);
                            }
                            ?>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <?php foreach ($items as $item) : ?>
                        <?php echo $render_card($item, 'swiper-slide'); ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php
    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}

add_shortcode('ServiceOther', 'ServiceOther');
