<?php
defined( 'ABSPATH' ) or die();

$featured_background_types = (array) shella__option( 'header__titlebar__backgroundFeatured' );
$current_post_type         = shella__current_post_type();
$show_featured_image       = ! in_array( $current_post_type, $featured_background_types ) && has_post_thumbnail();
?>

	<div id="post-<?php the_ID() ?>" <?php post_class( 'post' ) ?>>
		<div class="post-inner">
			<div class="post-header">
				<h1 class="post-title h2" itemprop="headline">
					<?php the_title(); ?>
				</h1>

				<?php get_template_part( 'tmpl/post/content-meta' ) ?>
			</div>
			<!-- /.post-header -->

			<?php if ( $show_featured_image ): ?>
				<div class="post-thumbnail">
					<?php the_post_thumbnail( 'post-thumbnail' ) ?>
				</div>
				<!-- /.post-thumbnail -->
			<?php endif ?>
			
			<div class="post-content" itemprop="text">
				<div class="post-content-inner">
					<?php the_content() ?>
				</div>
				<!-- /.post-content-inner -->

				<?php 
				wp_link_pages( array(
					'before'      => '<div class="paging-navigation in-post"><div class="pagination"><span class="page-links-title">' . esc_html__( 'Pages:', 'shella' ) . '</span>',
					'after'       => '</div></div>',
					'link_before' => '<span>',
					'link_after'  => '</span>',
				) );
				?>

				<?php
				if( !empty(get_the_tags()) || !empty(get_the_category()) ) : ?>
					<div class="post-meta">

					<?php if( !empty(get_the_category()) ){ ?>
						<div class="post-categories">
							<span><?php echo esc_html_x('CATEGORIES:', 'single page', 'shella'); ?></span>
							<?php the_category(' '); ?>
						</div>
					<?php }

					if( !empty(get_the_tags()) ){ ?>
						<div class="post-tags">
							<span><?php echo esc_html_x('TAGS:', 'single page', 'shella'); ?></span>
							<?php the_tags('', ' '); ?>
						</div>
					<?php } ?>

					</div>
					<!-- /.post-content-meta -->
				<?php endif; ?>
				
			</div>
			<!-- /.post-content -->

		</div>
		<!-- /.post-inner -->
	</div>