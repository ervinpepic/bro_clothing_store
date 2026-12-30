<?php defined( 'ABSPATH' ) or die(); ?>

<?php if( get_theme_mod('icon_custom_sb') ) : ?>
	<!-- Call Sidebar Icon -->
	<a href="#" class="custom_sidebar_trigger" data-sidebar="<?php echo get_theme_mod('custom_sidebar') ?>">
		<i class='icon-723'></i>
		<?php if( get_theme_mod('custom_sidebar_tooltip') ) : ?>
			<span class="hidden_title"><?php echo esc_html(get_theme_mod('custom_sidebar_tooltip')) ?></span>
		<?php endif; ?>
	</a>
<?php endif; ?>

<?php if( class_exists('WooCommerce') ) :
	$cws_woocommerce = new Shella_WooExt();
?>

	<?php if( get_theme_mod('icon_account') ) : ?>
		<!-- Account Icon -->
		<a href='<?php echo get_permalink( get_option('woocommerce_myaccount_page_id') ) ?>' class='cws_my_account'>
		<?php if( get_theme_mod('icon_account_tooltip') ) : ?>
			<span class='hidden_title'><?php echo esc_html(get_theme_mod('icon_account_tooltip')) ?></span>
		<?php endif; ?>
		</a>
	<?php endif; ?>
	
	<?php if( function_exists('tinv_get_option') && get_theme_mod('icon_wishlist') ) : ?>
		<!-- Wishlist Icon -->
		<?php if( get_theme_mod('icon_wishlist_tooltip') ) : ?>
			<span class='wishlist_hidden_title hidden_title'><?php echo esc_html(get_theme_mod('icon_wishlist_tooltip')) ?></span>
		<?php endif; ?>
		<?php echo do_shortcode('[ti_wishlist_products_counter]') ?>
	<?php endif; ?>

	<?php if( get_theme_mod('icon_compare') && get_theme_mod('woo_compare') ) : ?>
		<!-- Compare Icon -->
		<a class="cws_compare_trigger">
			<span class="cws_icon_preloader"></span>
			<span class="cws_compare_count"></span>
			<?php if( get_theme_mod('icon_compare_tooltip') ) : ?>
				<span class='hidden_title'><?php echo esc_html(get_theme_mod('icon_compare_tooltip')) ?></span>
			<?php endif; ?>
		</a>
	<?php endif; ?>
	
	<?php if( get_theme_mod('icon_cart') ) : ?>
		<!-- Mini Cart Icon -->
		<?php echo sprintf('%s', $cws_woocommerce->cws_woocommerce_get_mini_cart()) ?>
	<?php endif; ?>

<?php endif;

if( class_exists('SitePress') ){
	do_action('wpml_add_language_selector');
}