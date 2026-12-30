<?php
defined( 'ABSPATH' ) or die();
?>
	
	<div class="content blog_large" role="main" itemprop="mainContentOfPage">
		<div class="container">
			<?php if ( have_posts() ): ?>
				<?php while ( have_posts() ): the_post(); ?>
					<div id="post-<?php the_ID() ?>" <?php post_class( 'post' ) ?>>
						<div class="post-inner">
							<!-- Post Categories -->
							<?php get_template_part( 'tmpl/post/content-category' ) ?>

							<!-- Post Title -->
							<?php get_template_part( 'tmpl/post/content-title' ) ?>

							<!-- Post Meta -->
							<?php get_template_part( 'tmpl/post/content-meta' ) ?>

							<!-- Featured Media -->
							<?php get_template_part( 'tmpl/post/content-featured', get_post_format() ) ?>

							<!-- Post Content -->
							<div class="post-content">
								<?php echo shella__the_content(get_theme_mod('blog_chars_count')) ?>
							</div>
						</div>
					</div>
				<?php endwhile ?>

				<?php shella__pagination() ?>
			<?php else: ?>
				<?php get_template_part( 'tmpl/post/content-none' ) ?>
			<?php endif ?>
		</div>
	</div>
	<!-- /.content -->
			