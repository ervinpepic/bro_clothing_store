<?php
defined( 'ABSPATH' ) or die();
?>

	<?php get_header() ?>
		<div class="content">
			<div class="img">
				<img src="<?php echo get_template_directory_uri() ?>/assets/img/404.png" alt="404" />
			</div>
			<div class="info">
				<h1><?php echo esc_html_x( '404', '404 Page', 'shella' ) ?></h1>
				<h3><?php echo esc_html_x( 'Page Not Found', '404 Page', 'shella' ) ?></h3>
				<div class="content-404">
					<?php echo esc_html_x( 'We looked everywhere for this page.Are you sure the website URL is correct? Get in touch with the site owner.', '404 Page', 'shella' ) ?>
				</div>
				<a href="<?php echo esc_url(home_url( '/' )) ?>" class="button"><?php echo esc_html_x( 'GO BACK', '404 Page', 'shella' ) ?></a>
			</div>
		</div>
		<!-- /.content-inner -->
	<?php get_footer() ?>
