<?php

function GoiTour($atts, $content)
{
    extract(shortcode_atts(array(
        'ids' => '',
        'class' => '',
    ), $atts));
    ob_start();
?>
<div class="UngDung <?php echo $class; ?>">
    <div class="AccordionUngDung" id="accordion-ung-dung">
        <?php
            $row_index = 0;
            // Check rows exists.
            if (have_rows('ung_dung', 'option')): ?>
        <?php
                // Loop through rows.
                while (have_rows('ung_dung', 'option')) : the_row();
                    // Load sub field value.
                    $image_ung_dung = get_sub_field('image_ung_dung');
                    $number_ung_dung = get_sub_field('number_ung_dung');
                    $title_ung_dung = get_sub_field('title_ung_dung');
                    $desc_dung_dung = get_sub_field('desc_dung_dung');
                    $is_active = ($row_index === 0) ? ' is-active' : '';
                    $row_index++;
                ?>
        <div class="UngDungItem<?php echo $is_active; ?>" data-index="<?php echo $row_index - 1; ?>">
            <div class="UngDungItem__bg">
                <?php if($image_ung_dung) { ?>
                <img src="<?php echo $image_ung_dung; ?>" alt="<?php echo $title_ung_dung; ?>">
                <?php } ?>
                <div class="UngDungItem__overlay"></div>
            </div>
            <div class="UngDungItem__number"><?php echo $number_ung_dung; ?></div>
            <div class="UngDungItem__content">
                <h3 class="UngDungItem__title"><?php echo $title_ung_dung; ?></h3>
                <p class="UngDungItem__desc"><?php echo $desc_dung_dung; ?></p>
            </div>
        </div>
        <?php
                endwhile;
            endif;
            ?>
    </div>
</div>
<?php

    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}

add_shortcode('GoiTour', 'GoiTour');