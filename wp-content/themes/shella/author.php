<?php
defined( 'ABSPATH' ) or die();

add_filter( 'shella__body_class', 'shella__blog_body_class' );
?>

	<?php get_header() ?>
		<?php if ( have_posts() ): ?>
			<?php get_template_part( 'tmpl/post/content-author' ) ?>
			<?php get_template_part( 'tmpl/post/loop', shella__option( 'blog__archive__style' ) ) ?>
		<?php else: ?>
			<div class="content">
				<?php get_template_part( 'tmpl/post/content', 'none' ) ?>
			</div>
		<?php endif ?>
	<?php get_footer() ?>
