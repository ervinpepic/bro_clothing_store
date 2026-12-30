<?php 
defined( 'ABSPATH' ) or die(); ?>

	<?php if( !empty(get_theme_mod('top_bar_notice')) || ( class_exists('WooCommerce') && !empty(get_option('woocommerce_demo_store_notice')) ) ) : ?>
		<!-- Start Top Bar Notice -->
		<div class="top_bar_notice">
			<div class="container <?php if( get_theme_mod('top_bar_wide') ) echo 'wide_container'; ?>">
				<?php
					if( class_exists('WooCommerce') && get_option('woocommerce_demo_store') == 'yes' ){
						echo get_option('woocommerce_demo_store_notice');
					} else {
						echo get_theme_mod('top_bar_notice');
					}
				?>
				<span class="close-btn"></span>
			</div>
		</div>
	<?php endif; ?>

	<div id="site-header" class="site-header">
		<div class="header-content">
			<!-- Start Top Bar Box -->
			<div class="top-bar-box">
				<div class="container <?php if( get_theme_mod('top_bar_wide') ) echo 'wide_container'; ?>">
					<div class="site_logotype">
						<a href="<?php echo esc_url( home_url('') ) ?>">
							<?php shella_logo('logotype', 'logo_dimensions') ?>
						</a>
					</div>
					<div class="header_icons">
						<?php get_template_part( 'tmpl/header-icons' ); ?>
					</div>
				</div>
			</div>
			<!-- Start Menu Box -->
			<div class="menu-box">
				<div class="container <?php if( get_theme_mod('menu_wide') ) echo 'wide_container'; ?>">
					<nav class="menu-main-container" itemscope="itemscope">
						<?php wp_nav_menu( main_menu_args() ) ?>
					</nav>
					<?php if(( !empty(get_theme_mod('search_fn')) && (get_theme_mod('search_fn') != 'none') ) || empty(get_theme_mod('search_fn')) ) : ?>
						<div class="search-trigger">
							<?php echo esc_html_x('Search', 'Header', 'shella') ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<?php get_template_part( 'tmpl/header-breadcrumbs' ); ?>
		</div>			
		<!-- /.site-header-inner -->
	</div>
	<!-- /.site-header -->