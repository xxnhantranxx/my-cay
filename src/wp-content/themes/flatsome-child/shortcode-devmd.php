<?php  function soluiton(){
	ob_start(); 
	$argSolu = new WP_Query(array('post_type' => 'giai-phap', 'posts_per_page' => 8, 'orderby' => 'date', 'order' => 'DESC'));
	if($argSolu->have_posts()):
	?>
	<div class="row rowslideSolution">
		<div class="col colSlideVariable col12Solutions nopadding_bottom small-12 large-12">
			<div class="col-inner">
				<div class="variable slickSlider my_slider slideSolution">
					<?php while($argSolu->have_posts()): $argSolu->the_post(); ?>
				    <div class="slickItem">
				    	<a href="<?php the_permalink(); ?>" class="plain aWrapSolution" aria-label="<?php the_title(); ?>">
				    		<div class="box-image imgItemSolution">
				    			<?php the_post_thumbnail(); ?>
				    		</div>
				    		<div class="infoItemSolution">
				    			<strong class="titItemSolution"><?php the_title(); ?></strong>
				    		</div>
				    	</a>
				    </div>
				    <?php endwhile; wp_reset_query(); ?>
			  	</div>

				<div class="ViewAndArrowSlick">
					<?php //if ($atts['show_arrow_slick'] == 'on') { ?>
						<div class="btnArowSlick">
							<button class="btnSlickmd prev-btn"></button>
							<span class="pagingSlick"></span>
							<button class="btnSlickmd next-btn"></button>
						</div>
					<?php //} ?>
				</div>
			</div>
		</div>
	</div>
	<?php endif; ?>

	<?php $solut = ob_get_contents(); 
	ob_end_clean();
	return $solut;
}
add_shortcode( 'solutions', 'soluiton' );

function service(){
	ob_start(); 
	$argServi = new WP_Query(array('post_type' => 'dich-vu', 'posts_per_page' => 6, 'orderby' => 'date', 'order' => 'DESC'));
	if($argServi->have_posts()):
	?>
	<div class="row rowslideService">
		<div class="col colSlideVariable col12Service nopadding_bottom small-12 large-12">
			<div class="col-inner">
				<div class="variable slickSlider slideServices">
					<?php while($argServi->have_posts()): $argServi->the_post(); ?>
				    <div class="slickItem">
				    	<a href="<?php the_permalink(); ?>" class="plain aWrapService" aria-label="<?php the_title(); ?>">
				    		<div class="box-image imgItemService">
				    			<?php the_post_thumbnail(); ?>
				    		</div>
				    		<div class="infoItemService">
				    			<h3 class="titItemService"><?php the_title(); ?></h3>
				    			<div class="excerptService">
				    				<?php
										$excerpt = get_the_excerpt();
										$excerpt = substr($excerpt, 0, 180);
										$result = substr($excerpt, 0, strrpos($excerpt, ' '));
										echo $result;
									?> 
				    			</div>
				    		</div>
				    	</a>
				    </div>
				    <?php endwhile; wp_reset_query(); ?>
			  	</div>
			</div>
		</div>
	</div>
	<?php endif; ?>

	<?php $servi = ob_get_contents(); 
	ob_end_clean();
	return $servi;
}
add_shortcode( 'services', 'service' );

function arrSlideSer(){
	ob_start(); ?>
	<div class="ArrSlideService">
		<div class="btnArowSlick">
			<button class="btnSlideSer prev-btn-service"></button>
			<button class="btnSlideSer next-btn-service"></button>
		</div>
	</div>
	<?php $arrwservi = ob_get_contents(); 
	ob_end_clean();
	return $arrwservi;
}
add_shortcode( 'arrow_slide_Service', 'arrSlideSer' );

function slideCustomer(){
	ob_start(); 
	$images = get_field('GallogoCustom', 'option');
	if( $images ):
	?>
	<div class="slickSlider slideCustomer">
		<?php foreach( $images as $image ): ?>
		<div class="slickItem">
			<img src="<?php echo esc_url($image['sizes']['medium']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
		</div>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
	<?php $slideCus = ob_get_contents(); 
	ob_end_clean();
	return $slideCus;
}
add_shortcode( 'slideCustomers', 'slideCustomer' );

function slide_doitac(){
	ob_start(); 
	$images = get_field('GallogoPartner', 'option');
	if( $images ):
	?>
	<div class="slickSlider slideCustomer">
		<?php foreach( $images as $image ): ?>
		<div class="slickItem">
			<img src="<?php echo esc_url($image['sizes']['medium']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
		</div>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
	<?php $slidedtac = ob_get_contents(); 
	ob_end_clean();
	return $slidedtac;
}
add_shortcode( 'slidedoitac', 'slide_doitac' );

function mostViewSolution(){
	ob_start(); 

	$mostSo = new WP_Query(array(
	    'post_type'         =>  'giai-phap',
	    'posts_per_page'    =>  3,
	    'meta_key'          =>  'post_views_count',
	    'orderby'           =>  'meta_value_num',
	    'order'             =>  'DESC'
	));
	if($mostSo->have_posts()):
	?>
	<div class="mostViewCustom">
		<?php while ($mostSo->have_posts()):$mostSo->the_post(); ?>
		<div class="ItemMostView">
			<a href="<?php the_permalink(); ?>" aria-label="<?php the_title(); ?>" class="plainMostview">
				<div class="box-image imgMostView">
					<?php the_post_thumbnail(); ?>
				</div>
				<div class="box-text infoMostView">
					<h5 class="titleMostView"><?php the_title(); ?></h5>
					<div class="excerptMostview">
						<?php
							$excerpt = get_the_excerpt();
							$excerpt = substr($excerpt, 0, 260);
							$result = substr($excerpt, 0, strrpos($excerpt, ' '));
							echo $result;
						?> 
					</div>
				</div>
			</a>
		</div>
		<?php endwhile; ?>
	</div>
	<?php endif; wp_reset_query();  ?>
	<?php $mostSolu = ob_get_contents(); 
	ob_end_clean();
	return $mostSolu;
}
add_shortcode( 'mostViewSolutions', 'mostViewSolution' );

function mostViewService(){
	ob_start(); 

	$mostSer = new WP_Query(array(
	    'post_type'         =>  'dich-vu',
	    'posts_per_page'    =>  3,
	    'meta_key'          =>  'post_views_count',
	    'orderby'           =>  'meta_value_num',
	    'order'             =>  'DESC'
	));
	if($mostSer->have_posts()):
	?>
	<div class="mostViewCustom">
		<?php while ($mostSer->have_posts()):$mostSer->the_post(); ?>
		<div class="ItemMostView">
			<a href="<?php the_permalink(); ?>" aria-label="<?php the_title(); ?>" class="plainMostview">
				<div class="box-image imgMostView">
					<?php the_post_thumbnail(); ?>
				</div>
				<div class="box-text infoMostView">
					<h5 class="titleMostView"><?php the_title(); ?></h5>
					<div class="excerptMostview">
						<?php
							$excerpt = get_the_excerpt();
							$excerpt = substr($excerpt, 0, 260);
							$result = substr($excerpt, 0, strrpos($excerpt, ' '));
							echo $result;
						?> 
					</div>
				</div>
			</a>
		</div>
		<?php endwhile; ?>
	</div>
	<?php endif; wp_reset_query();  ?>
	<?php $mostServi = ob_get_contents(); 
	ob_end_clean();
	return $mostServi;
}
add_shortcode( 'mostViewServices', 'mostViewService' );

function mostViewPost(){
	ob_start(); 

	$mostSer = new WP_Query(array(
	    'post_type'         =>  'post',
	    'posts_per_page'    =>  10,
	    'meta_key'          =>  'post_views_count',
	    'orderby'           =>  'meta_value_num',
	    'order'             =>  'DESC'
	));
	if($mostSer->have_posts()):
	?>
	<div class="mostViewCustom">
		<?php while ($mostSer->have_posts()):$mostSer->the_post(); ?>
		<div class="ItemMostView ItemPostMostView">
			<a href="<?php the_permalink(); ?>" aria-label="<?php the_title(); ?>" class="plainMostview">
				<span class="datePostMostView"><?php echo get_the_time('d/m/Y'); ?></span>
				<h5 class="titlePostView"><?php the_title(); ?></h5>
			</a>
		</div>
		<?php endwhile; ?>
	</div>
	<?php endif; wp_reset_query();  ?>
	<?php $mostPos = ob_get_contents(); 
	ob_end_clean();
	return $mostPos;
}
add_shortcode( 'mostViewPosts', 'mostViewPost' );

function layoutPostRelated(){ ?>
	<div class="col ItemPostRela">
		<div class="col-inner">
			<a href="<?php the_permalink(); ?>" aria-label="<?php the_title(); ?>" class="plainMostview">
				<div class="box-image imgMostView">
					<?php the_post_thumbnail(); ?>
				</div>
				<div class="box-text infoMostView">
					<div class="metaPostRela">
						<span class="datePostMostView"><?php echo get_the_time('d/m/Y'); ?></span>
					</div>
					<h5 class="titleMostView"><?php the_title(); ?></h5>
					<div class="excerptMostview">
						<?php
							$excerpt = get_the_excerpt();
							$excerpt = substr($excerpt, 0, 260);
							$result = substr($excerpt, 0, strrpos($excerpt, ' '));
							echo $result;
						?> 
					</div>
				</div>
			</a>
		</div>
	</div>
<?php }