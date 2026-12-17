<?php
// Shortcode build
function PartnerTab($atts)
{
    $atts = shortcode_atts(array(
        'class' => '',
    ), $atts);
    
    ob_start();
    
    if (have_rows('partner_tab', 'option')) {
        $loai_1 = array();
        $loai_2 = array();
        
        while (have_rows('partner_tab', 'option')) : the_row();
            $type = get_sub_field('type_partner');
            $partner_data = array(
                'image' => get_sub_field('image_logo_partner'),
                'url' => get_sub_field('link_logo_partner'),
            );
            if ($type == 'loai_1') {
                $loai_1[] = $partner_data;
            } elseif ($type == 'loai_2') {
                $loai_2[] = $partner_data;
            }
        endwhile;
        
        $class = esc_attr($atts['class']);
        ?>
<div class="PartnerTab <?php echo $class; ?>">
    <div class="partner-tab-controls">
        <div class="partner-tab-btn active" data-target="tab-loai-1">
            <span class="tab-radio"></span> Học thuật & Nghiên cứu
        </div>
        <div class="partner-tab-btn" data-target="tab-loai-2">
            <span class="tab-radio"></span> Khảo thí & Chứng chỉ
        </div>
    </div>

    <div class="partner-tab-content">
        <div id="tab-loai-1" class="partner-tab-pane active">
            <div class="swiper-container swiper-partner-tab swiper">
                <div class="swiper-wrapper">
                    <?php foreach ($loai_1 as $p): ?>
                    <div class="swiper-slide">
                        <a href="<?php echo esc_url($p['url']); ?>" target="_blank" class="partner-logo-link">
                            <img src="<?php echo esc_url($p['image']); ?>" alt="Partner">
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div id="tab-loai-2" class="partner-tab-pane">
            <div class="swiper-container swiper-partner-tab swiper">
                <div class="swiper-wrapper">
                    <?php foreach ($loai_2 as $p): ?>
                    <div class="swiper-slide">
                        <a href="<?php echo esc_url($p['url']); ?>" target="_blank" class="partner-logo-link">
                            <img src="<?php echo esc_url($p['image']); ?>" alt="Partner">
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
    }
    
    return ob_get_clean();
}

add_shortcode('PartnerTab', 'PartnerTab');