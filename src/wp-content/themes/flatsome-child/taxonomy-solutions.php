<?php get_header(); 
$imgbreadsolutions = get_field('imgbreadsolutions', 'option');
?>
    <div class="Image_Bread_Page">
        <img src="<?php echo $imgbreadsolutions; ?>" alt="Image Breadcrumd <?php single_cat_title(); ?>">
    </div>
    <div class="BreadCumdMain">
        <div class="row rowBreadCrumd">
            <div class="col large-12 col12BreadCrumd">
                <div class="col-inner">
                    <?php
                        if ( function_exists('yoast_breadcrumb') ) {
                            yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
                        } 
                    ?>
                </div>
            </div>
        </div>
    </div>
    <div class="Wrap_Page_Tax">
        <?php if(have_posts()){ ?>
            <div class="MainPageTax">
                <?php $countrow = 1; while(have_posts()): the_post(); ?>
                <div class="mainRowItemTax <?php if($countrow % 2 == 0){echo 'itemEven'; } ?>">
                    <div class="row large-columns-1 medium-columns-1 small-columns-1 rowAllItemPost">
                        <?php layout_service_solution(); ?>
                    </div>
                </div>
                <?php $countrow++; endwhile; ?>
                <div class="PageNaviCustom">
                    <?php flatsome_posts_pagination(); ?>
                </div>
            </div>
        <?php } else { ?>
            <div class="row rowNotFound">
                <div class="col large-12">
                    <div class="col-inner">
                        <p class="PnotFound">Giải Pháp đang được cập nhật. Quý khách vui lòng quay lại sau. Xin cảm ơn!</p>
                    </div>
                </div>
            </div>
        <?php } ?>
        
    </div>
<?php get_footer(); ?>