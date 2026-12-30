<?php
defined( 'ABSPATH' ) or die();


// Adding actions to display custom elements
// on the content top area
add_filter( 'body_class', 'shella__body_class' );


function shella__body_class( $classes ) {
	$classes[] = sprintf( 'sliding-desktop-%s', shella__option( 'sliding__menuDesktop' ) );
	$classes[] = sprintf( 'sliding-%s', shella__option( 'sliding__menuStyle' ) );

	return apply_filters( 'shella__body_class', $classes );
}

/**
 * An action callback to display the comments list and
 * comment form
 * 
 * @return  void
 * @since   1.0.0
 */
function shella__comments_list() {
	if ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
		return;
	}
	
	// If comments are open or we have at least one comment, load up the comment template.
	if ( is_singular() && ( comments_open() || get_comments_number() ) ) {
		comments_template();
	}
}


/**
 * An action callback to display the related posts content
 * at the bottom of the page.
 * 
 * @return  void
 * @since   1.0.0
 */
function shella__related_posts() {
	if ( is_single() ) {
		get_template_part( 'tmpl/post/content-related' );
	}
}


/**
 * The helper function to show the pagination bar
 * on the blog pages
 * 
 * @param   WP_Query  $query  The custom query
 * @param   $max_posts  Maximum posts will be shown
 * @param   $posts_per_page  Posts per each page
 * @return  void
 * @since   1.0.0
 */
function shella__pagination( $query = null, $max_posts = '', $posts_per_page = '', $type = 'standart' ) {
	global $wp_query;

	if ( !( $query instanceOf WP_Query ) )
		$query = &$wp_query;

	if( !empty($max_posts) && !empty($posts_per_page) ){
		$max_num_pages = (float)($max_posts / $posts_per_page);
		$max_num_pages = $max_num_pages > $query->max_num_pages ? $query->max_num_pages : $max_num_pages;
	} else {
		$max_num_pages = $query->max_num_pages;
	}

	// Don't print empty markup if there's only one page.
	if ( $max_num_pages < 2 ) return;

	if ( is_page_template() )
		$paged = get_query_var( 'page' ) ? intval( get_query_var( 'page' ) ) : 1;
	else
		$paged = get_query_var( 'paged' ) ? intval( get_query_var( 'paged' ) ) : 1;

	
	$pagenum_link = html_entity_decode( get_pagenum_link() );
	$query_args   = array();
	$url_parts    = explode( '?', $pagenum_link );
	$out 		  = '';

	if ( isset( $url_parts[1] ) ) {
		wp_parse_str( $url_parts[1], $query_args );
	}

	$pagenum_link = remove_query_arg( array_keys( $query_args ), $pagenum_link );
	$pagenum_link = trailingslashit( $pagenum_link ) . '%_%';

	// Set up paginated links.
	$links = paginate_links( array(
		'total'    	=> $max_num_pages,
		'current'  	=> $paged,
		'mid_size' 	=> 1,
		'add_args' 	=> array_map( 'urlencode', $query_args ),
		'prev_text' => esc_html__( 'PREV', 'shella' ),
		'next_text' => esc_html__( 'NEXT', 'shella' ),
	) );

	if( $type != 'standart' ){
		$links = get_next_posts_link( esc_html__( 'Load More', 'shella' ), $max_num_pages );
	}
	
	if( !empty($links) ){
		$out .= '<nav class="paging-navigation '.$type.'">';
			$out .= '<div class="pagination loop-pagination">'.$links.'</div>';
		$out .= '</nav>';
	}

	echo sprintf('%s', $out);
}

/**
 * The helper function which get the site breadcrumbs
 * 
 * @return  void
 * @since   1.0.0
 */
function shella_dimox_breadcrumbs(){
	/* === OPTIONS === */
	$text['home']	 = esc_html__( 'Home', 'shella' ); // text for the 'Home' link
	$text['category'] = esc_html__( 'Archive by Category "%s"', 'shella' ); // text for a category page
	$text['search']   = esc_html__( 'Search for "%s"', 'shella' ); // text for a search results page
	$text['taxonomy'] = esc_html__( 'Archive by %s "%s"', 'shella' );
	$text['tag']	  = esc_html__( 'Posts Tagged "%s"', 'shella' ); // text for a tag page
	$text['author'] = esc_html__( 'Articles Posted by %s', 'shella' ); // text for an author page
	$text['404']	  = esc_html__( 'Error 404', 'shella' ); // text for the 404 page

	$show_current   = 1; // 1 - show current post/page/category title in breadcrumbs, 0 - don't show
	$show_on_home   = 0; // 1 - show breadcrumbs on the homepage, 0 - don't show
	$show_on_404   	= 0; // 1 - show breadcrumbs on the 404, 0 - don't show
	$show_home_link = 1; // 1 - show the 'Home' link, 0 - don't show
	$show_title	 = 1; // 1 - show the title for the links, 0 - don't show
	$delimiter	  = "<span class='delimiter'>/</span>";
	$before		 = '<span class="current">'; // tag before the current crumb
	$after		  = '</span>'; // tag after the current crumb
	/* === END OF OPTIONS === */

	global $post;
	$home_link	= esc_url( home_url( '/' ) );
	$link_before  = '<span typeof="v:Breadcrumb">';
	$link_after   = '</span>';
	$link_attr	= ' property="v:title"';
	$link		 = $link_before . '<a' . $link_attr . ' href="%1$s">%2$s</a>' . $link_after;
	if ( isset( $post->post_parent ) ) {
		$parent_id	= $parent_id_2 = $post->post_parent;
	}

	$frontpage_id = get_option( 'page_on_front' );

	if ( ! $show_on_404 && is_404() ) {
		return;
	}

	if ( is_home() || is_front_page() || (empty( $post )) ) {

		if ( $show_on_home == 1 ) {
			echo '<nav class="bread-crumbs"><a href="' . $home_link . '">' . $text['home'] . '</a></nav>'; }
	} else {

		echo '<nav class="bread-crumbs">';
		if ( $show_home_link == 1 ) {
			echo '<a href="' . $home_link . '" property="v:title">' . $text['home'] . '</a>';
			if ( $frontpage_id == 0 || $parent_id != $frontpage_id ) { echo sprintf("%s", $delimiter ); }
		}

		if ( is_category() ) {
			$cat = get_category( get_query_var( 'cat' ) );
			$cat_name = isset( $cat->name ) ? $cat->name : '';
			$parent_cats = array();
			$has_parent_cat = false;
			$temp_cat = $cat;
			while ( true ) {
				if ( isset( $temp_cat->parent ) && $temp_cat->parent ) {
					array_push( $parent_cats, $temp_cat->parent );
					$temp_cat = get_category( $temp_cat->parent );
				} else {
					break;
				}
			}
			$parent_cats = array_reverse( $parent_cats );
			for ( $i = 0; $i < count( $parent_cats ); $i++ ) {
				$cur_cat_obj = get_category( $parent_cats[ $i ] );
				$cur_cat_name = isset( $cur_cat_obj->name ) ? $cur_cat_obj->name : '';
				if ( ! empty( $cur_cat_name ) && isset( $cur_cat_obj->term_id ) ) {
					$cur_cat_link = get_category_link( $cur_cat_obj->term_id );
					if($has_parent_cat){
						echo sprintf("%s", $delimiter);
					}
					printf( $link, $cur_cat_link, $cur_cat_name );
					$has_parent_cat = true;
				}
			}
			if ( $show_current == 1 ) {
				if($has_parent_cat){
					echo sprintf("%s", $delimiter);
				}
				echo sprintf("%s", $before) . sprintf( $text['category'], $cat_name );
			}
		} elseif ( is_tag() ) {
			echo sprintf("%s", $before) . sprintf( $text['tag'], single_tag_title( '', false ) ) . $after;

		} elseif ( is_author() ) {
			global $author;
			$userdata = get_userdata( $author );
			echo sprintf("%s", $before) . esc_html( sprintf( $text['author'], $userdata->display_name ) ) . $after;

		} elseif ( is_day() ) {
			echo sprintf( $link, get_year_link( get_the_time( 'Y' ) ), get_the_time( 'Y' ) ) . $delimiter;
			echo sprintf( $link, get_month_link( get_the_time( 'Y' ),get_the_time( 'm' ) ), get_the_time( 'F' ) ) . $delimiter;
			echo sprintf("%s", $before) . get_the_time( 'd' ) . $after;

		} elseif ( is_month() ) {
			echo sprintf( $link, get_year_link( get_the_time( 'Y' ) ), get_the_time( 'Y' ) ) . $delimiter;
			echo sprintf("%s", $before) . get_the_time( 'F' ) . $after;

		} elseif ( is_year() ) {
			echo sprintf("%s", $before) . get_the_time( 'Y' ) . $after;

		} elseif ( has_post_format() && ! is_singular() ) {
			echo get_post_format_string( get_post_format() );
		} else if ( is_tax( array( 'cws_portfolio_cat', 'cws_staff_member_department', 'cws_staff_member_position' ) ) ) {
			$tax_slug = get_query_var( 'taxonomy' );
			$term_slug = get_query_var( $tax_slug );
			$tax_obj = get_taxonomy( $tax_slug );
			$term_obj = get_term_by( 'slug', $term_slug, $tax_slug );
			$parent_terms = array();
			$has_parent_term = false;
			if ( isset( $tax_obj->hierarchical ) && $tax_obj->hierarchical ) {
				$temp_term_obj = $term_obj;
				while ( true ) {
					if ( isset( $temp_term_obj->parent ) && $temp_term_obj->parent ) {
						array_push( $parent_terms, $temp_term_obj->parent );
						$temp_term_obj = get_term_by( 'id', $temp_term_obj->parent, $tax_slug );
					} else {
						break;
					}
				}
				$parent_terms = array_reverse( $parent_terms );
				for ( $i = 0; $i < count( $parent_terms ); $i++ ) {
					$cur_term = get_term_by( 'id', $parent_terms[ $i ], $tax_slug );
					$cur_term_name = isset( $cur_term->name ) ? $cur_term->name : '';
					if ( ! empty( $cur_term_name ) && isset( $cur_term->term_id ) ) {
						$cur_term_link = get_term_link( $cur_term->term_id, $tax_slug );
						if($has_parent_term){
							echo sprintf("%s", $delimiter);
						}
						printf( $link, $cur_term_link, $cur_term_name );
						$has_parent_term = true;
					}
				}
			}
			if ( $show_current == 1 ) {
				$singular_tax_label = isset( $tax_obj->labels ) && isset( $tax_obj->labels->singular_name ) ? $tax_obj->labels->singular_name : '';
				$term_name = isset( $term_obj->name ) ? $term_obj->name : '';
				if($has_parent_term){
					echo sprintf("%s", $delimiter);
				}
				echo sprintf("%s", $before) . esc_html( sprintf( $text['taxonomy'], $singular_tax_label, $term_name ) );
			}
		} elseif ( is_archive() ) {
			if ( $show_current ) {
				$post_type = get_post_type();
				$post_type_obj = get_post_type_object( $post_type );
				$post_type_name = isset( $post_type_obj->label ) ? $post_type_obj->label : '';
				echo sprintf("%s", $before) . esc_html($post_type_name) . $after;
			}
		} elseif ( is_search() ) {
			echo sprintf("%s", $before) . sprintf( $text['search'], get_search_query() ) . $after;
		} elseif ( is_single() ) {
			$post_type = get_post_type();
			$post_type_obj = get_post_type_object( $post_type );
			$post_type_label = isset( $post_type_obj->label ) ? $post_type_obj->label : '';
			$post_type_link = get_post_type_archive_link( $post_type );
			if ( $post_type_obj->has_archive ) {
				printf( $link, $post_type_link, $post_type_label  );
				echo sprintf("%s", $delimiter);
			}

			if ( $show_current ) { echo sprintf("%s", $before) . esc_html(get_the_title()) . $after; }
		} elseif ( is_page() && ! $parent_id ) {
			echo sprintf("%s", $before) . esc_html(get_the_title()) . $after;
		} elseif ( is_page() && $parent_id ) {
			if ( $parent_id != $frontpage_id ) {
				$breadcrumbs = array();
				while ( $parent_id ) {
					$page = get_page( $parent_id );
					if ( $parent_id != $frontpage_id ) {
						$breadcrumbs[] = sprintf( $link, get_permalink( $page->ID ), esc_html(get_the_title($page->ID)) );
					}
					$parent_id = $page->post_parent;
				}
				$breadcrumbs = array_reverse( $breadcrumbs );
				for ( $i = 0; $i < count( $breadcrumbs ); $i++ ) {
					echo sprintf("%s", $breadcrumbs[ $i ]);
					if ( $i != count( $breadcrumbs ) -1 ) { echo sprintf("%s", $delimiter); }
				}
			}
			if ( $show_current == 1 ) {
				if ( $show_home_link == 1 || ($parent_id_2 != 0 && $parent_id_2 != $frontpage_id) ) { echo sprintf("%s", $delimiter); }
				echo sprintf("%s", $before) . esc_html(get_the_title()) . $after;
			}
		} elseif ( is_404() ) {
			echo sprintf("%s", $before) . esc_html($text['404']) . $after;
		}

		if ( get_query_var( 'paged' ) ) {
			echo sprintf("%s", $delimiter) . esc_html__( 'Page', 'shella' ) . ' ' . get_query_var( 'paged' );
		}
		echo '</nav><!-- .breadcrumbs -->';
	}
}

/**
 * The helper function which get the post read more button
 * 
 * @param  $read_more  custom read more button title
 * @param  $post_hide_meta  array with hidden comntent elements
 * @return  void
 * @since   1.0.0
 */
function shella__read_more( $title = '', $post_hide_meta = '' ){
	$post_permalink = get_permalink();
	$post_target    = '_self';
	$out 			= '';
	$title 			= empty($title) ? get_theme_mod('blog_read_more') : $title;

	if ( get_post_format() == 'link' ) {
		$post_permalink = get_post_meta( get_the_ID(), '_post_link', true );
		$post_target    = get_post_meta( get_the_ID(), '_post_link_target', true );
	}

	$out .= '<div class="blog-readmore-wrap">';
		$out .= '<a class="blog-readmore button" href="'. esc_url( $post_permalink ) .'" target="'. esc_attr( $post_target ) .'">';
			$out .= '<span>'. esc_html($title) .'</span>';
		$out .= '</a>';
	$out .= '</div>';

	if( strripos($post_hide_meta, 'read_more') !== false )
		$out = '';

	return $out;
}

/**
 * The helper function which get the post content
 * and apply the filters before output it into the browser
 * 
 * @param  $read_more  custom read more button title
 * @param  $max_length  maximal content length
 * @param  $post_hide_meta  array with hidden comntent elements
 * @return  void
 * @since   1.0.0
 */
function shella__the_content( $max_length = '', $read_more = '', $post_hide_meta = '' ){
	// let's check if the post has excerpt, if so, proceed with it instead of the content.
	if(has_excerpt()){
		$content = get_the_excerpt();
		return $content;
	} else {
		$content = get_the_content();
	}

	if (!empty($content)){
		$content 	= apply_filters( 'the_content', $content );
		$content 	= str_replace( ']]>', ']]&gt;', $content );
		$max_length = !empty($max_length) ? (int)$max_length : get_theme_mod('blog_chars_count');

		if( $max_length != '-1' ){
			if( strlen($content) > $max_length ){
				$content = str_replace( shella__read_more(), '', $content);
			    $content = trim( preg_replace( "/[\s]{2,}/", " ", strip_shortcodes(strip_tags($content)) ));
			    $content = substr($content, 0, $max_length) . '...';

				$content .= shella__read_more($read_more, $post_hide_meta);
			}

			if( $max_length == '0' ){
				$content = '';
			}
		}

		if( strripos($post_hide_meta, 'excerpt') !== false ){
			$content = shella__read_more($read_more, $post_hide_meta);
		}

		ob_start();
			wp_link_pages( array(
				'before'      => '<div class="paging-navigation in-post"><div class="pagination"><span class="page-links-title">' . esc_html__( 'Pages:', 'shella' ) . '</span>',
				'after'       => '</div></div>',
				'link_before' => '<span>',
				'link_after'  => '</span>',
			) );
		$content .= ob_get_clean();		
	}

	return $content;
}


/**
 * The helper function which get the specified sidebar
 * 
 * @return  void
 * @since   1.0.0
 */
function shella__get_sidebar( $id = null, $custom_sidebar = '', $custom_sidebar_pos = '', $wide = '400', $extra_class = '', $show_empty = false ){
	$page_type = 'page';
	$sidebar = null;
	$out = '';

	if( $id ){
		$post_type = get_post_type($id);

		switch ($post_type){
			case 'page':
				$page_type = 'page';
				break;
			case 'post':
				if( empty($custom_sidebar) || $custom_sidebar == 'default' ){
					$page_type = 'blog';
				}
				break;
			case 'attachment':
				$page_type = 'blog';
				break;
		}
	}

	if( is_home() || is_category() || is_archive() ) $page_type = 'blog';
	if( is_front_page() && !is_home() ) $page_type = null;

	if( class_exists('WooCommerce') ){
		if( (is_woocommerce() && is_archive()) || is_product_tag() || is_product_category() ){
			$page_type = 'woocommerce';
		} elseif( is_woocommerce() && is_single() ){
			$page_type = 'woocommerce_single';
		}
	}

	ob_start();
	dynamic_sidebar( get_theme_mod($page_type.'_sidebar') );
	$check_sidebar = ob_get_clean();

	if( !empty($custom_sidebar) && $custom_sidebar != 'default' ){
		ob_start();
		dynamic_sidebar( $custom_sidebar );
		$check_sidebar = ob_get_clean();
	}

	if( !empty($check_sidebar) ){
		$out = '<aside class="sidebar position_'.( (!empty($custom_sidebar_pos) && $custom_sidebar_pos != 'default') ? $custom_sidebar_pos : get_theme_mod($page_type.'_sidebar_position') ).' sb_'.(int)$wide.' '.(!empty($extra_class) ? $extra_class : '').'">';
			$out .= '<i class="close_sidebar"></i>';
			$out .= $check_sidebar;
		$out .= '</aside>';
	} else if( empty($check_sidebar) && !empty($custom_sidebar) && $show_empty == true ){
		$out = '<aside class="sidebar position_'.( !empty($custom_sidebar_pos) ? $custom_sidebar_pos : get_theme_mod($page_type.'_sidebar_position') ).' sb_'.(int)$wide.' '.(!empty($extra_class) ? $extra_class : '').'">';
			$out .= '<p class="empty_custom_sb_title">'.esc_html_x('Fill the custom sidebar or choose anouther one.', 'frontend', 'shella').'</p>';
		$out .= '</aside>';
	}

	return $out;
}

/**
 * Display the current page title on the header
 * 
 * @return  void
 * @since   1.0.0
 */
function shella__header_page_title() {
	global $wp_query;
	
	$title = '';
	$subtitle = '';

	if ( is_singular() ) {
		$title = get_the_title();
		$subtitle = '';

		if ( function_exists( 'get_field' ) ) {
			if ( $custom_title = get_field( 'title' ) ) {
				$title = $custom_title;
			}

			if ( $custom_subtitle = get_field( 'subtitle' ) ) {
				$subtitle = $custom_subtitle;
			}
		}
	}
	elseif ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
		if ( is_shop() ) {
			$title = get_page( get_option( 'woocommerce_shop_page_id' ) )->post_title;
		}
		elseif ( is_tax() ) {
			$title = get_queried_object()->name;
		}
	}
	elseif ( is_tax() || is_category() || is_tag() ) {
		$prefix = esc_html__( 'Archive for: ', 'shella' );

		if ( is_category() )
			$prefix = esc_html__( 'Archive for category: ', 'shella' );
		
		if ( is_tag() )
			$prefix = esc_html__( 'Archive for tag: ', 'shella' );
		
		$title = $prefix . get_queried_object()->name;
	}
	elseif ( is_year() ) {
		$title = sprintf( esc_html__( 'Archive for year: %s', 'shella' ), get_the_time( 'Y' ) );
	}
	elseif ( is_month() ) {
		$title = sprintf( esc_html__( 'Archive for month: %s', 'shella' ), get_the_time( 'F, Y' ) );
	}
	elseif ( is_day() || is_time() ) {
		$title = sprintf( esc_html__( 'Archive for date: %s', 'shella' ), get_the_time( 'F d, Y' ) );
	}
	elseif ( is_home() ) {
		if ( get_option( 'show_on_front' ) == 'page' ) {
			$page = get_page( get_option( 'page_for_posts' ) );
			$title = $page->post_title;

			if ( function_exists( 'get_field' ) ) {
				if ( $custom_title = get_field( 'title', $page->ID ) ) {
					$title = $custom_title;
				}

				if ( $custom_subtitle = get_field( 'subtitle', $page->ID ) ) {
					$subtitle = $custom_subtitle;
				}
			}	
		}
		else {
			$title = esc_html__( 'Blog', 'shella' );
		}
	}
	elseif ( is_author() ) {
		$title = sprintf( esc_html__( 'Archive for author: %s', 'shella' ), get_user_option( 'display_name', get_query_var( 'author' ) ) );
	}
	elseif ( is_search() ) {
		$keyword = get_query_var( 's' );
		$post_count = $wp_query->found_posts;
		
		if ( $post_count <= 1 )
			$title = sprintf( esc_html__( '%d search result for "%s"', 'shella' ), $post_count, $keyword );
		else
			$title = sprintf( esc_html__( '%d search results for "%s"', 'shella' ), $post_count, $keyword );
	}
	elseif ( is_post_type_archive() ) {
		$post_type        = shella__current_post_type();
		$post_type_object = get_post_type_object( $post_type );
		$title            = $post_type_object->labels->singular_name;

		if ( $post_type == 'postfolio' ) {
			$title = shella__option( 'portfolio_page_title', $post_type_object->labels->singular_name );
		}
	}
	elseif ( is_404() ) {
		$title = esc_html__( '404 - Page Not Found', 'shella' );
	}

	if ( ! empty( $subtitle ) ) {
		$subtitle = sprintf( '<p class="subtitle">%s</p>', $subtitle );
	}

	$title = apply_filters( 'glb/header_page_title', $title );
	$subtitle = apply_filters( 'glb/header_page_subtitle', $subtitle );
	
	printf( '<h1 class="page-title-inner">%s</h1>%s', esc_html( $title ), $subtitle );
}

add_filter( 'glb/header_page_title', function ( $title ) {
	if ( is_single() ) {
		$current_post_type = shella__current_post_type();

		if ( $current_post_type === 'post' ) {
			$homepage_display = get_option( 'show_on_front' );

			if ( $homepage_display === 'posts' ) {
				return esc_html__( 'Blog', 'shella' );
			} else {
				$page_id = get_option( 'page_for_posts' );
				$page = get_post( $page_id );

				return $page->post_title;
			}
		}
		elseif ( $current_post_type === 'product' ) {
			$page_id = get_option( 'woocommerce_shop_page_id' );
			$page = get_post( $page_id );

			return $page->post_title;
		}
		else {
			$post_type = get_post_type_object( $current_post_type );

			return $post_type->label;
		}
	}

	return $title;
} );
