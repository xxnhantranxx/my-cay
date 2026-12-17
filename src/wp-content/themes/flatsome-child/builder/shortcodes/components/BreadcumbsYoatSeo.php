<?php
function BreadcumbsYoatSeo($atts){
    extract(shortcode_atts(array(
        'class' => '',
    ), $atts));
    ob_start();
    ?>
    <section class="section breadcrumb-category no-padding bg-gray">
        <div class="bg section-bg fill bg-fill bg-loaded"></div>
        <div class="section-content relative">
            <div class="row row-collapse">
                <div class="col large-12 medium-12 small-12 RemovePaddingBottom">
                    <div class="col-inner wow animate__animated animate__fadeInUp" data-wow-duration="0.5s">
                        <?php
                        if (function_exists('yoast_breadcrumb')) {
                            yoast_breadcrumb('<div class="breadcrumbs">', '</div>');
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}

add_shortcode('BreadcumbsYoatSeo', 'BreadcumbsYoatSeo');