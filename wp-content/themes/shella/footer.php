<?php
defined( 'ABSPATH' ) or die();
?>	

						</div>
						<!-- /.main-content-inner-wrap -->
					</div>
					<!-- /.main-content-inner -->
				<?php
					if( class_exists('WooCommerce') && (is_shop() || is_product()) ){
						echo '</div>';
					} else {
						echo '</main>';
					}
				?>
				<!-- /.main-content -->		
			</div>
			<!-- /.site-content -->

			<?php if( !empty( get_post_meta(get_the_id(), '_cws_page_end_shortcode', true) ) ) : ?>
				<div class="before_footer_shortcode container">
					<?php echo do_shortcode(get_post_meta(get_the_id(), '_cws_page_end_shortcode', true)) ?>
				</div>
			<?php endif;?>

			<?php
				if( has_action('cws_custom_footer') && !empty( get_post_meta(get_the_id(), 'cwshf_mb_post', true)['footer'] ) ){
					do_action('cws_custom_footer');
				} else {

					// Check if WPML is active and generate translated IDs.
					if ( function_exists('wpml_init_language_switcher') && get_theme_mod('custom_footer') != 'default' ) {
						$cws_footer_id = icl_object_id( get_theme_mod('custom_footer'), 'page', false );
						if (!$cws_footer_id){
							$cws_footer_id = apply_filters( 'wpml_object_id', get_theme_mod('custom_footer'), 'page', TRUE  );
						}
					} else {
						$cws_footer_id = get_theme_mod('custom_footer');
					}
					
					if( function_exists('cws_hf_init') && $cws_footer_id != 'default' ){
						$custom_footer = get_post_field( 'post_content', $cws_footer_id );
						if( !empty($custom_footer) ){
							$vc_custom_css = get_post_meta( $cws_footer_id, '_wpb_shortcodes_custom_css', true );
							cws__vc_styles($vc_custom_css);

							echo "<div class='cws_footer_template".( get_theme_mod('sticky_footer') ? ' sticky_footer' : '' )."'>";
								echo "<div class='container'>";
									echo do_shortcode($custom_footer);
								echo "</div>";
							echo "</div>";
						}
					} else {
						get_template_part( 'tmpl/footer' );
					}
				}
			?>

			<?php if( class_exists('WooCommerce') ) : ?>
				<div class="cws_woo_modal quick-view">
					<div class="cws_woo_modal_overlay"></div>
					<div class="modal_content_wrapper">
						<div class="cws_woo_modal_content"></div>
					</div>
				</div>

				<div class="cws_woo_modal compare">
					<div class="cws_woo_modal_overlay"></div>
					<div class="modal_content_wrapper">
						<div class="ajax_preloader modal_loader">
							<div class="dots-wrapper">
								<span></span>
								<span></span>
								<span></span>
							</div>
						</div>
						<div class="cws_woo_modal_content"></div>
					</div>
				</div>
			<?php endif; ?>

			<?php if(get_theme_mod('show_cookie_box')) : ?>
			<div class="cws-cookies-notification <?php echo get_theme_mod('show_cookie_box') ? '' : 'disabled'; ?>">
				<p><?php echo esc_html( get_theme_mod('cookie_text') ); ?></p>
				<div class="buttons">
					<a href="<?php echo get_permalink(get_theme_mod('cookie_privacy_link')); ?>" class="privacy">
						<?php echo esc_html( get_theme_mod('cookie_privacy_title') ); ?>
					</a>
					<a class="apply">
						<?php echo esc_html( get_theme_mod('cookie_apply_title') ); ?>
					</a>
				</div>
			</div>
			<?php endif; ?>
				
			<?php 
				$show_newsletter = false;
				$hide_option = !empty(get_theme_mod('newsletter_hide_on')) ? get_theme_mod('newsletter_hide_on') : array();
				foreach( $hide_option as $page ){
					if( empty($hide_option[0]) || ( ( $hide_option[0] == 'all' ) && ( $page == get_the_ID() ) ) || ( ( $hide_option[0] != 'all' ) && ( $page != get_the_ID() ) ) ){
						$show_newsletter = true;
					} else {
						$show_newsletter = false;
					}
					if($page == get_the_ID()){
						break;
					}
				}
			?>

			<?php if( SHELLA__ACTIVE && $show_newsletter ): ?>
				<div class="cws_newsletter_form_wrapper">
					<div class="cws_newsletter_form">
						<i class="close_newsletter"></i>
						<i class="newsletter_icon"></i>
						<?php echo !empty(get_theme_mod('newsletter_title')) ? '<h4>'.esc_html(get_theme_mod('newsletter_title')).'</h4>' : '' ?>
						<?php echo !empty(get_theme_mod('newsletter_description')) ? '<p>'.esc_html(get_theme_mod('newsletter_description')).'</p>' : '' ?>
						<?php echo do_shortcode(get_theme_mod('newsletter_form')); ?>
						<?php if( !empty(get_theme_mod('newsletter_disable')) ) : ?>
							<div class="control-row">
								<input id="control_checkbox" type="checkbox" />
								<label for="control_checkbox"><?php echo esc_html( get_theme_mod('newsletter_disable') ); ?></label>
							</div>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>

			<div class="ajax_preloader body_loader">
				<div class="dots-wrapper">
					<span></span>
					<span></span>
					<span></span>
				</div>
			</div>

			<div class="button-up"></div>
		</div>
		<!-- /.site-wrapper -->

		<div id="frame">
			<span class="frame_top"></span>
			<span class="frame_right"></span>
			<span class="frame_bottom"></span>
			<span class="frame_left"></span>
		</div>
		
		<?php wp_footer() ?>
	</body>
</html>