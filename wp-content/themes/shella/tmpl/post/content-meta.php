<?php
defined( 'ABSPATH' ) or die();
?>
	
	<div class="post-meta-wrapper">
		<div class="post-date">
			<span><?php echo esc_html( get_the_date( get_option( 'date_format' ) ) ) ?></span>
		</div>

		<div class="post-author">
			<?php echo esc_html_x('posted by ', 'Post author', 'shella'); ?><span><?php echo get_the_author(); ?></span>
		</div>
	</div>