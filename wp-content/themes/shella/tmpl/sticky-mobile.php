<?php 
defined( 'ABSPATH' ) or die(); ?>

<!-- #site-sticky-mobile -->
<div id="site-sticky-mobile" class="site-sticky sticky-mobile">
	<div class="container">
		<i class="menu-trigger"></i>
		<a class="site_logotype" href="<?php echo esc_url( home_url('') ) ?>">
			<?php shella_logo('mobile_logotype', 'mobile_logo_dimensions', 'h3') ?>
		</a>
		<div class="header_icons">
			<?php get_template_part( 'tmpl/header-icons' ); ?>
		</div>
	</div>
</div>
<!-- \#site-sticky-mobile -->