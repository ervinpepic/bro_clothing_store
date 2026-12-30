<?php

while ( have_posts() ) : the_post(); ?>

<i class="close_modal"></i>

<div class="product">
	<div id="product-<?php the_ID(); ?>" <?php post_class('product'); ?>>
		
		<?php
			if( !empty(get_post_meta(get_the_id(), '_cws_meta_key', true)) ){
				$thumbnails_quantity = get_post_meta(get_the_id(), '_cws_meta_key', true);
			} else if( !empty(get_theme_mod('woo_gallery_thumbnails_count')) ){
				$thumbnails_quantity = get_theme_mod('woo_gallery_thumbnails_count');
			} else {
				$thumbnails_quantity = 'all';
			}

			ob_start();
			do_action( 'cws_product_gallery' );
			$gallery = ob_get_clean();
		?>
		<div class="cws_gallery_summary_wrapper">
			<div class="woocommerce-product-gallery">
				<div class="flex-control-nav quick-view-gallery-thumbs" data-show="<?php echo esc_html($thumbnails_quantity); ?>">
					<?php do_action( 'cws_product_thumbs' ); ?>
				</div>
				<div class="quick-view-gallery">
					<?php echo !empty($gallery) ? $gallery : '<img src="'.woocommerce_placeholder_img_src().'" />' ?>
				</div>
			</div>
			<div class="summary entry-summary">
				<?php do_action( 'cws_product_summary' ); ?>
			</div>
		</div>

	</div>
</div>

<?php endwhile; // end of the loop.