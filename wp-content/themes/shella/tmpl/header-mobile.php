<?php 
defined( 'ABSPATH' ) or die(); ?>

<!-- #site-header-mobile -->
<div id="site-header-mobile" class="site-header-mobile">
	<div class="header-content <?php echo get_theme_mod('mobile_hide_breadcrumbs') ? 'hide_breadcrumbs' : '' ?>">
		<div class="top-bar-box">
			<div class="container">
				<i class="menu-trigger"></i>
				<div class="site_logotype">
					<a href="<?php echo esc_url( home_url('') ) ?>">
						<?php shella_logo('mobile_logotype', 'mobile_logo_dimensions', 'h3') ?>
					</a>
				</div>
				<div class="header_icons">
					<?php get_template_part( 'tmpl/header-icons' ); ?>
				</div>
			</div>
		</div>
		<div class="menu-box">
			<div class="main-menu-wrapper">
				<nav class="menu-main-container">
					<div class="close-menu-wrapper">
						<i class="close-menu"></i>
					</div>
					<div class="mobile-search">
						<?php get_search_form() ?>
					</div>
					<?php wp_nav_menu( main_menu_args() ) ?>
				</nav>
			</div>
			<?php if( class_exists('SitePress') ) : ?>
				<div class='mobile_secondary_info'>
					<?php do_action('wpml_add_language_selector'); ?>
				</div>
			<?php endif; ?>
		</div>
		<?php get_template_part( 'tmpl/header-breadcrumbs' ); ?>
	</div>			
</div>
<!-- \#site-header-mobile -->