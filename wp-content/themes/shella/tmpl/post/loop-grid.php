<?php
defined( 'ABSPATH' ) or die();
?>

	<div class="content blog_grid" role="main" itemprop="mainContentOfPage">
		<div class="container">
			<?php if ( have_posts() ): ?>
				<div class="content_inner <?php echo esc_attr(get_theme_mod('blog_view')) ?>" data-columns="<?php echo esc_attr(get_theme_mod('blog_columns')) ?>">
					<?php while ( have_posts() ): the_post(); ?>
						<div id="post-<?php the_ID() ?>" <?php post_class( 'post' ) ?>>
							<div class="post-inner">
								<!-- Featured Media -->
								<?php get_template_part( 'tmpl/post/content-featured', get_post_format() ) ?>
								
								<div class="toggle-content">
									<?php get_template_part( 'tmpl/post/content-title' ) ?>

									<?php get_template_part( 'tmpl/post/content-meta' ) ?>
									
									<div class="hidden">
										<!-- Post Categories -->
										<?php get_template_part( 'tmpl/post/content-category' ) ?>

										<!-- Post Title -->
										<?php get_template_part( 'tmpl/post/content-title' ) ?>

										<!-- Post Meta -->
										<?php get_template_part( 'tmpl/post/content-meta' ) ?>
										<!-- Post Content -->
										<div class="post-content">
											<?php echo shella__the_content(get_theme_mod('blog_chars_count')) ?>
										</div>
									</div>
								</div>
							</div>
						</div>
					<?php endwhile ?>
				</div>

				<?php shella__pagination() ?>
			<?php else: ?>
				<?php get_template_part( 'tmpl/post/content-none' ) ?>
			<?php endif ?>
		</div>
	</div>
	<!-- /.content -->
