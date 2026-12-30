<?php
function cws_vc_shortcode_sc_blog ( $atts = array(), $content = "" ){
	$defaults = array(
		/* -----> GENERAL TAB <----- */
		"post_tax"					=> "",
		"orderby"					=> "date",
		"order"						=> "DESC",
		"layout"					=> "def",
		"enable_masonry"			=> false,
		"enable_carousel"			=> false,
		"post_hide_meta_override"	=> false,
		"post_hide_meta"			=> "",
		"total_items_count"			=> "-1",
		"items_pp"					=> get_theme_mod("blog_posts_per_page"),
		"chars_count"				=> get_theme_mod('blog_chars_count'),
		"more_btn_text"				=> get_theme_mod('blog_read_more'),
		"el_class"					=> "",
		/* -----> STYLING TAB <----- */
		"custom_styles"				=> "",
		"customize_size"			=> false,
		"title_size"				=> "24px",
		"title_lh"					=> "31px",
		"customize_colors"			=> true,
		"meta_color"				=> "#898989",
		"meta_hover_color"			=> PRIMARY_COLOR,
		"text_color"				=> "#000",
		"title_color"				=> "#000",
		"title_hover_color"			=> PRIMARY_COLOR,
		"btn_style"					=> "default",
		"btn_color"					=> PRIMARY_COLOR,
		"btn_background"			=> "#fff",
		"btn_border"				=> PRIMARY_COLOR,
		"btn_hover_color"			=> "#fff",
		"btn_hover_background"		=> PRIMARY_COLOR,
		"btn_hover_border"			=> PRIMARY_COLOR,
	);

	$proc_atts = shortcode_atts( $defaults, $atts );
	extract( $proc_atts );

	/* -----> Variables declaration <----- */

	$out = $styles = $tax_query = $count = "";
	$id = uniqid( "cws_blog_" );
	$total_items_count = $total_items_count == '-1' ? 999 : $total_items_count;
	if( $layout == 'def' ){
		$layout = get_theme_mod('blog_view') == 'large' ? '1' : get_theme_mod('blog_columns');	
	}

	/* -----> Customize default styles <----- */
	if( !empty($custom_styles) ){
		$styles .= "
			#".$id."{
				".$custom_styles."
			}
		";
	}
	if( $customize_size ){
		if( !empty($title_size) ){
			$styles .= "
				#".$id." .post-title{
					font-size: ".esc_attr($title_size).";
				}
			";
		}
		if( !empty($title_lh) ){
			$styles .= "
				#".$id." .post-title{
					line-height: ".esc_attr($title_lh).";
				}
			";
		}
	}
	if( $customize_colors ){
		if( !empty($meta_color) ){
			$styles .= "
				#".$id." .blog .post-inner .post-categories a,
				#".$id." .blog .post-inner .post-meta-wrapper{
					color: ".esc_attr($meta_color).";
				}
			";
		}
		if( !empty($text_color) ){
			$styles .= "
				#".$id." .blog .post-content{
					color: ".esc_attr($text_color).";
				}
			";
		}
		if( !empty($title_color) ){
			$styles .= "
				#".$id." .blog .post-inner .post-title a{
					color: ".esc_attr($title_color).";
				}
			";
		}
		if( $btn_style == 'custom' ){
			if( !empty($btn_color) ){
				$styles .= "
					#".$id." .blog .post-inner .blog-readmore{
						color: ".esc_attr($btn_color).";
					}
				";
			}
			if( !empty($btn_background) ){
				$styles .= "
					#".$id." .blog .post-inner .blog-readmore{
						background-color: ".esc_attr($btn_background).";
					}
				";
			}
			if( !empty($btn_border) ){
				$styles .= "
					#".$id." .blog .post-inner .blog-readmore{
						border-color: ".esc_attr($btn_border).";
					}
				";
			}
		}
		$styles .= "
			@media 
				screen and (min-width: 1367px),
				screen and (min-width: 1200px) and (any-hover: hover),
				screen and (min-width: 1200px) and (min--moz-device-pixel-ratio:0),
				screen and (min-width: 1200px) and (-ms-high-contrast: none),
				screen and (min-width: 1200px) and (-ms-high-contrast: active)
			{
		";

			if( !empty($meta_hover_color) ){
				$styles .= "
					#".$id." .blog .post-inner .post-categories a:hover{
						color: ".esc_attr($meta_hover_color).";
					}
				";
			}
			if( !empty($title_hover_color) ){
				$styles .= "
					#".$id." .blog .post-inner .post-title a:hover{
						color: ".esc_attr($title_hover_color).";
					}
				";
			}
			if( $btn_style == 'custom' ){
				if( !empty($btn_hover_color) ){
					$styles .= "
						#".$id." .blog .post-inner .blog-readmore:hover{
							color: ".esc_attr($btn_hover_color).";
						}
					";
				}
				if( !empty($btn_hover_background) ){
					$styles .= "
						#".$id." .blog .post-inner .blog-readmore:hover{
							background-color: ".esc_attr($btn_hover_background).";
						}
					";
				}
				if( !empty($btn_hover_border) ){
					$styles .= "
						#".$id." .blog .post-inner .blog-readmore:hover{
							border-color: ".esc_attr($btn_hover_border).";
						}
					";
				}
			}

		$styles .= "
			}
		";
	}
	/* -----> End of default styles <----- */

	cws__vc_styles($styles);

	/* -----> Filter by Titles, Category, Tags, Formats <----- */
	if( !empty($atts['post_tax']) && $atts['post_tax'] != 'title' ){
		$tax_query = array(
			array(
				"taxonomy"	=> $atts['post_tax'],
				"field"		=> "slug",
				"operator"	=> "IN"
			)
		);

		if( $atts['post_tax'] == 'category' ){
			$terms = $atts['post_category_terms'];
			$tax_query[0]['terms'] = strripos($terms, ',') ? explode(',', $terms) : $terms;
		} else if( $atts['post_tax'] == 'post_tag' ){
			$terms = $atts['post_post_tag_terms'];
			$tax_query[0]['terms'] = strripos($terms, ',') ? explode(',', $terms) : $terms;
		} else if( $atts['post_tax'] == 'post_format' ){
			$terms = $atts['post_post_format_terms'];
			$tax_query[0]['terms'] = strripos($terms, ',') ? explode(',', $terms) : $terms;
		}
	}

	$query_atts = array(
		'post_type'				=> 'post',
		'post_status'			=> 'publish',
		'posts_per_page'		=> $items_pp,
		'paged'					=> get_query_var('paged'),
		'tax_query'				=> $tax_query,
		'orderby'				=> $orderby,
		'order'					=> $order,
		'ignore_sticky_posts'	=> true
	);

	if( !empty($atts['post_tax']) && $atts['post_tax'] == 'title' ){
		$query_atts['post__in'] = explode(',', $atts['titles']);
	}

	/* -----> Blog module output <----- */
	$q = new WP_Query( $query_atts );
	if ( $q->have_posts() ):
		ob_start();

		echo "<div id='".$id."' class='cws_blog_module_wrapper'>";

			if( $layout == 'large' ){
				echo '<div class="blog blog_large">';
					$count = 0;
					while( $q->have_posts() && $count < $total_items_count ):
						$q->the_post(); ?>

						<div id="post-<?php the_ID() ?>" <?php post_class( 'post' ) ?>>
							<div class="post-inner">
								<!-- Post Categories -->
								<?php 
									if( strripos($post_hide_meta, 'cats') === false )
										get_template_part( 'tmpl/post/content-category' );
								?>

								<!-- Post Title -->
								<?php 
									if( strripos($post_hide_meta, 'title') === false )
										get_template_part( 'tmpl/post/content-title' );
								?>

								<!-- Post Meta -->
								<?php 
									if( strripos($post_hide_meta, 'date_author') === false )
										get_template_part( 'tmpl/post/content-meta' );
								?>

								<!-- Featured Media -->
								<?php 
									if( strripos($post_hide_meta, 'featured') === false )
										get_template_part( 'tmpl/post/content-featured', get_post_format() );
								?>
								<!-- Post Content -->
								<div class="post-content">
									<?php echo shella__the_content($chars_count, $more_btn_text, $post_hide_meta) ?>
								</div>
							</div>
						</div>
					<?php $count++; endwhile;

				echo '</div>';
			} else {
				echo '<div class="blog blog_grid layout_'.$layout.'">';
					echo '<div class="content_inner'.($enable_masonry ? " masonry" : "").'" data-columns="'.$layout.'">';

						if( $enable_carousel ){
							echo '<div class="cws_carousel_wrapper" data-columns="2" data-pagination="on" data-navigation="on" data-draggable="on">';
								echo '<div class="cws_carousel">';
						}
						$count = 0;
						while( $q->have_posts() && $count < $total_items_count ):
							$q->the_post(); ?>
							<div id="post-<?php the_ID() ?>" <?php post_class( 'post' ) ?>>
								<div class="post-inner">
									<!-- Featured Media -->
									<?php get_template_part( 'tmpl/post/content-featured', get_post_format() ) ?>
									
									<div class="toggle-content">
										<!-- Post Title -->
										<?php 
											if( strripos($post_hide_meta, 'title') === false )
												get_template_part( 'tmpl/post/content-title' );
										?>

										<!-- Post Meta -->
										<?php 
											if( strripos($post_hide_meta, 'date_author') === false )
												get_template_part( 'tmpl/post/content-meta' );
										?>
										
										<div class="hidden">
											<!-- Post Categories -->
											<?php 
												if( strripos($post_hide_meta, 'cats') === false )
													get_template_part( 'tmpl/post/content-category' );
											?>

											<!-- Post Title -->
											<?php 
												if( strripos($post_hide_meta, 'title') === false )
													get_template_part( 'tmpl/post/content-title' );
											?>

											<!-- Post Meta -->
											<?php 
												if( strripos($post_hide_meta, 'date_author') === false )
													get_template_part( 'tmpl/post/content-meta' );
											?>
											<!-- Post Content -->
											<div class="post-content">
												<?php echo shella__the_content($chars_count, $more_btn_text, $post_hide_meta) ?>
											</div>
										</div>
									</div>
								</div>
							</div>
						<?php $count++; endwhile;

						if( $enable_carousel ){
								echo '</div>';
							echo '</div>';
						}

					echo '</div>';
				echo '</div>';
			}

			if( !$enable_carousel ) shella__pagination( $q, $total_items_count, $items_pp );

		echo "</div>";

		wp_reset_postdata();
		$out .= ob_get_clean();

		return $out;
	endif;
}
add_shortcode( 'cws_sc_blog', 'cws_vc_shortcode_sc_blog' );
?>