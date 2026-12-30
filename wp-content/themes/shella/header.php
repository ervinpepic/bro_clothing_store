<?php
defined( 'ABSPATH' ) or die();

$body_default = !SHELLA__ACTIVE ? 'data-default=true' : '';
$site_classes[] = sprintf( 'desktop-menu-%s', get_theme_mod( 'menu_mode' ) );
$custom_sidebar = get_post_meta(get_the_id(), '_cws_page_sidebar', true);
$custom_sidebar_pos = get_post_meta(get_the_id(), '_cws_page_sidebar_pos', true);
$custom_sidebar_wide = get_post_meta(get_the_id(), '_cws_page_sidebar_wide', true);

$sidebar = class_exists('WooCommerce') && ( is_shop() || is_product_tag() || is_product_category() ) ? shella__get_sidebar( get_queried_object_id() ) : shella__get_sidebar( get_queried_object_id(), $custom_sidebar, $custom_sidebar_pos, $custom_sidebar_wide );
$tb_sidebar = shella__get_sidebar( get_queried_object_id(), get_theme_mod('custom_sidebar'), 'right', 'default', get_theme_mod('custom_sidebar'), true );

?>

<!DOCTYPE html>
<html <?php language_attributes() ?> class="no-js">
	<head>
		<meta charset="<?php bloginfo( 'charset' ); ?>" />
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

		<link rel="profile" href="http://gmpg.org/xfn/11" />
		<link rel="pingback" href="<?php bloginfo( 'pingback_url' ) ?>" />

		<?php wp_head() ?>
	</head>
	<body <?php body_class() ?> <?php echo get_theme_mod('boxed_layout') ? 'data-boxed="true"' : '' ?> <?php echo esc_attr($body_default); ?> itemscope="itemscope" itemtype="http://schema.org/WebPage">
		<?php do_action( 'theme/above_site_wrapper' ) ?>
		
		<?php get_template_part( 'tmpl/header-search' ) ?>

		<div class="cws-blank-preloader"></div>
		<div class="body-overlay"></div>

		<?php 
			if( get_theme_mod('icon_custom_sb') && !empty($tb_sidebar) ){
				echo "<div class='custom_sidebars_wrapper'>";
					echo "<i class='close_custom_sidebar'></i>";
					echo sprintf('%s', $tb_sidebar);
				echo "</div>";
			}
		?>

		<div id="site" class="site wrap <?php echo esc_attr( join( ' ', $site_classes ) ) ?>">
			<?php echo !empty($sidebar) && !is_attachment() ? '<div class="sidebar_trigger"><i></i></div>' : '' ?>
		
			<?php
				// Sticky
				if( has_action('cws_custom_sticky') && !empty( get_post_meta(get_the_id(), 'cwshf_mb_post', true)['sticky'] ) ){
					do_action('cws_custom_sticky');
				} else {
					// Check if WPML is active and generate translated IDs.
					if ( function_exists('wpml_init_language_switcher') && get_theme_mod('custom_sticky_header') != 'default' ) {
						$cws_sticky_id = icl_object_id( get_theme_mod('custom_sticky_header'), 'page', false );
					} else {
						$cws_sticky_id = get_theme_mod('custom_sticky_header');
					}
					if( function_exists('cws_hf_init') && $cws_sticky_id != 'default' ){
						$custom_sticky_header = get_post_field( 'post_content', $cws_sticky_id );
						if( !empty($custom_sticky_header) ){
							$vc_custom_css = get_post_meta( $cws_sticky_id, '_wpb_shortcodes_custom_css', true );
							cws__vc_styles($vc_custom_css);

							echo "<div class='cws_sticky_template'>";
								echo "<div class='container'>";
									echo do_shortcode($custom_sticky_header);
								echo "</div>";
							echo "</div>";
						}
					} else {
						get_template_part( 'tmpl/sticky' );
					}
				}
				get_template_part( 'tmpl/sticky-mobile' );

				// Header
				if( has_action('cws_custom_header') && !empty( get_post_meta(get_the_id(), 'cwshf_mb_post', true)['header'] ) ){
					do_action('cws_custom_header');
				} else {
					// Check if WPML is active and generate translated IDs.
					if ( function_exists('wpml_init_language_switcher') && get_theme_mod('custom_header') != 'default' ) {
						$cws_header_id = icl_object_id( get_theme_mod('custom_header'), 'page', false );
					} else {
						$cws_header_id = get_theme_mod('custom_header');
					}
					if( function_exists('cws_hf_init') && $cws_header_id != 'default' ){
						$custom_header = get_post_field( 'post_content', $cws_header_id );
						if( !empty($custom_header) ){
							$vc_custom_css = get_post_meta( $cws_header_id, '_wpb_shortcodes_custom_css', true );
							cws__vc_styles($vc_custom_css);

							echo "<div class='cws_header_template'>";
								echo "<div class='container'>";
									echo do_shortcode($custom_header);
								echo "</div>";
							echo "</div>";
						}
					} else {
						get_template_part( 'tmpl/header' );
					}

				}
				// Mobile Header
				get_template_part( 'tmpl/header-mobile' );
			?>

			<?php if( !empty( get_post_meta(get_the_id(), '_cws_main_slider', true) ) ) : ?>
				<div class="cws_rev_slider container">
					<?php echo do_shortcode(get_post_meta(get_the_id(), '_cws_main_slider', true)) ?>
				</div>
			<?php endif;?>

			<div id="site-content" class="site-content">
				<!-- The main content -->
				<?php
					if( class_exists('WooCommerce') && (is_shop() || is_product()) ){
						echo '<div id="main-content" class="main-content container" itemprop="mainContentOfPage">';
					} else {
						echo '<main id="main-content" class="main-content container" itemprop="mainContentOfPage">';
					}
				?>
					<div class="main-content-inner<?php echo !empty($sidebar) && !is_attachment() ? ' has_sb' : '' ?>">

						<?php echo !empty($sidebar) && !is_attachment() ? $sidebar : '' ?>

						<div class="main-content-inner-wrap <?php echo !empty($custom_sidebar_wide) ? 'sb_'.$custom_sidebar_wide : '' ?>">