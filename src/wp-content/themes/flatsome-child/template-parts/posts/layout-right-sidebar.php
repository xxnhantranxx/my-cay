<?php
/**
 * Posts layout right sidebar.
 *
 * @package          Flatsome\Templates
 * @flatsome-version 3.16.0
 */

do_action('flatsome_before_blog');
$imgbreadBlogs = get_field('imgbreadBlogs', 'option');
?>
<?php if(!is_single()): ?>
	<div class="Image_Bread_Page">
	    <img src="<?php echo $imgbreadBlogs; ?>" alt="Image Breadcrumd <?php single_cat_title(); ?>">
	</div>
<?php endif; ?>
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

<?php if(!is_single() && flatsome_option('blog_featured') == 'top'){ get_template_part('template-parts/posts/featured-posts'); } ?>

<div class="row row-large <?php if(flatsome_option('blog_layout_divider')) echo 'row-divided ';?>">

	<div class="large-9 col">
	<?php if(!is_single() && flatsome_option('blog_featured') == 'content'){ get_template_part('template-parts/posts/featured-posts'); } ?>
	<?php
		if(is_single()){
			get_template_part( 'template-parts/posts/single');
			comments_template();
		} elseif(flatsome_option('blog_style_archive') && (is_archive() || is_search())){
			get_template_part( 'template-parts/posts/archive', flatsome_option('blog_style_archive') );
		} else {
			get_template_part( 'template-parts/posts/archive', flatsome_option('blog_style') );
		}
	?>
	</div>
	<div class="post-sidebar large-3 col">
		<?php flatsome_sticky_column_open( 'blog_sticky_sidebar' ); ?>
		<?php get_sidebar(); ?>
		<?php flatsome_sticky_column_close( 'blog_sticky_sidebar' ); ?>
	</div>
</div>

<?php if(is_singular('post')): ?>
<div class="RelatedPost">
	<div class="row rowPostRelated">
		<div class="col large-12 col12PostRelated">
			<div class="col-inner">
				<div class="titBoxPostRela">
					<h4>Tin liên quan</h4>
				</div>
				<?php 
				$taxonomy = get_the_terms(get_the_ID(), 'category');
				$category_ids = array();
			   	foreach($taxonomy as $individual_category) $category_ids[] = $individual_category->term_id;
			   	$argsRelated = array( 
			      	'post_type' =>  'post',
			      	'post__not_in' => array(get_the_ID()),
			      	'posts_per_page' => 8,
			      	'tax_query' => array(
			         	array(
			            	'taxonomy' => 'category',
			            	'field'    => 'term_id',
			            	'terms'    => $category_ids,
			         	),
			      	)
			   	);
			  	$queRelated = new wp_query($argsRelated);
			  	$countRela = $queRelated->found_posts;
			  	if($queRelated->have_posts()):
				?>
				<div class="rowItemPostRela row <?php if($countRela > 4){echo 'slideCustom'; } elseif($countRela < 4){echo 'slideMobile';} ?> large-columns-4 medium-columns-2 small-columns-1">
					<?php 
					while($queRelated -> have_posts()): $queRelated -> the_post();
						layoutPostRelated();
					endwhile; wp_reset_postdata();
					?>	
				</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
<?php endif; ?>

<?php
	do_action('flatsome_after_blog');
?>
