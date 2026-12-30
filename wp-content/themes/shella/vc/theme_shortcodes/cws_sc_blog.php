<?php

/* -----> STYLING TAB PROPERTIES <----- */
$styles = array(
	array(
		"type"			=> "css_editor",
		"param_name"	=> "custom_styles",
		"group"			=> esc_html_x( "Styling", 'CWS_VC_Blog', 'shella' )
	),
	array(
		"type"			=> "checkbox",
		"param_name"	=> "customize_size",
		"group"			=> esc_html_x( "Styling", 'CWS_VC_Blog', 'shella' ),
		"value"			=> array( esc_html_x( 'Customize Sizes', 'CWS_VC_Blog', 'shella' ) => true ),
	),
	array(
		"type"				=> "textfield",
		"heading"			=> esc_html_x( "Title Size", 'CWS_VC_Blog', 'shella' ),
		"param_name"		=> "title_size",
		"group"				=> esc_html_x( "Styling", 'CWS_VC_Blog', 'shella' ),
		"edit_field_class" 	=> "vc_col-xs-6",
		"value"				=> "24px",
		"dependency"		=> array(
			"element"	=> "customize_size",
			"not_empty"	=> true
		),
	),
	array(
		"type"				=> "textfield",
		"heading"			=> esc_html_x( "Title Line Height", 'CWS_VC_Blog', 'shella' ),
		"param_name"		=> "title_lh",
		"group"				=> esc_html_x( "Styling", 'CWS_VC_Blog', 'shella' ),
		"edit_field_class" 	=> "vc_col-xs-6",
		"value"				=> "31px",
		"dependency"		=> array(
			"element"	=> "customize_size",
			"not_empty"	=> true
		),
	),
	array(
		"type"			=> "checkbox",
		"param_name"	=> "customize_colors",
		"std"			=> "1",
		"group"			=> esc_html_x( "Styling", 'CWS_VC_Blog', 'shella' ),
		"value"			=> array( esc_html_x( 'Customize Colors', 'CWS_VC_Blog', 'shella' ) => true ),
	),
	array(
		"type"				=> "colorpicker",
		"heading"			=> esc_html_x( 'Meta Color', 'CWS_VC_Blog', 'shella' ),
		"param_name"		=> "meta_color",
		"group"				=> esc_html_x( "Styling", 'CWS_VC_Blog', 'shella' ),
		"edit_field_class" 	=> "vc_col-xs-4",
		"dependency"		=> array(
			"element"	=> "customize_colors",
			"not_empty"	=> true
		),
		"value"				=> "#898989",
	),
	array(
		"type"				=> "colorpicker",
		"heading"			=> esc_html_x( 'Meta Hover Color', 'CWS_VC_Blog', 'shella' ),
		"param_name"		=> "meta_hover_color",
		"group"				=> esc_html_x( "Styling", 'CWS_VC_Blog', 'shella' ),
		"edit_field_class" 	=> "vc_col-xs-4",
		"dependency"		=> array(
			"element"	=> "customize_colors",
			"not_empty"	=> true
		),
		"value"				=> PRIMARY_COLOR,
	),
	array(
		"type"				=> "colorpicker",
		"heading"			=> esc_html_x( 'Text Color', 'CWS_VC_Blog', 'shella' ),
		"param_name"		=> "text_color",
		"group"				=> esc_html_x( "Styling", 'CWS_VC_Blog', 'shella' ),
		"edit_field_class" 	=> "vc_col-xs-4",
		"dependency"		=> array(
			"element"	=> "customize_colors",
			"not_empty"	=> true
		),
		"value"				=> "#000",
	),
	array(
		"type"				=> "colorpicker",
		"heading"			=> esc_html_x( 'Title Color', 'CWS_VC_Blog', 'shella' ),
		"param_name"		=> "title_color",
		"group"				=> esc_html_x( "Styling", 'CWS_VC_Blog', 'shella' ),
		"edit_field_class" 	=> "vc_col-xs-4",
		"dependency"		=> array(
			"element"	=> "customize_colors",
			"not_empty"	=> true
		),
		"value"				=> "#000",
	),
	array(
		"type"				=> "colorpicker",
		"heading"			=> esc_html_x( 'Title Hover Color', 'CWS_VC_Blog', 'shella' ),
		"param_name"		=> "title_hover_color",
		"group"				=> esc_html_x( "Styling", 'CWS_VC_Blog', 'shella' ),
		"edit_field_class" 	=> "vc_col-xs-4",
		"dependency"		=> array(
			"element"	=> "customize_colors",
			"not_empty"	=> true
		),
		"value"				=> PRIMARY_COLOR,
	),
	array(
		"type"			=> "dropdown",
		"heading"		=> esc_html_x( 'Button Style', 'CWS_VC_Blog', 'shella' ),
		"param_name"	=> "btn_style",
		"group"			=> esc_html_x( "Styling", 'CWS_VC_Blog', 'shella' ),
		"value"			=> array(
			esc_html_x( 'Default', 'CWS_VC_Blog', 'shella' )	=> 'default',
			esc_html_x( 'Reversed', 'CWS_VC_Blog', 'shella' )	=> 'reversed',
			esc_html_x( 'Custom', 'CWS_VC_Blog', 'shella' )		=> 'custom',
		),
		"dependency"		=> array(
			"element"	=> "customize_colors",
			"not_empty"	=> true
		),
		"std"			=> 'default'
	),
	array(
		"type"				=> "colorpicker",
		"heading"			=> esc_html_x( 'Button Color', 'CWS_VC_Blog', 'shella' ),
		"param_name"		=> "btn_color",
		"group"				=> esc_html_x( "Styling", 'CWS_VC_Blog', 'shella' ),
		"edit_field_class" 	=> "vc_col-xs-4",
		"dependency"		=> array(
			"element"	=> "btn_style",
			"value"		=> "custom"
		),
		"value"				=> PRIMARY_COLOR
	),
	array(
		"type"				=> "colorpicker",
		"heading"			=> esc_html_x( 'Button Background', 'CWS_VC_Blog', 'shella' ),
		"param_name"		=> "btn_background",
		"group"				=> esc_html_x( "Styling", 'CWS_VC_Blog', 'shella' ),
		"edit_field_class" 	=> "vc_col-xs-4",
		"dependency"		=> array(
			"element"	=> "btn_style",
			"value"		=> "custom"
		),
		"value"				=> "#fff"
	),
	array(
		"type"				=> "colorpicker",
		"heading"			=> esc_html_x( 'Button Border', 'CWS_VC_Blog', 'shella' ),
		"param_name"		=> "btn_border",
		"group"				=> esc_html_x( "Styling", 'CWS_VC_Blog', 'shella' ),
		"edit_field_class" 	=> "vc_col-xs-4",
		"dependency"		=> array(
			"element"	=> "btn_style",
			"value"		=> "custom"
		),
		"value"				=> PRIMARY_COLOR
	),
	array(
		"type"				=> "colorpicker",
		"heading"			=> esc_html_x( 'Button Hover Color', 'CWS_VC_Blog', 'shella' ),
		"param_name"		=> "btn_hover_color",
		"group"				=> esc_html_x( "Styling", 'CWS_VC_Blog', 'shella' ),
		"edit_field_class" 	=> "vc_col-xs-4",
		"dependency"		=> array(
			"element"	=> "btn_style",
			"value"		=> "custom"
		),
		"value"				=> "#fff"
	),
	array(
		"type"				=> "colorpicker",
		"heading"			=> esc_html_x( 'Button Hover Background', 'CWS_VC_Blog', 'shella' ),
		"param_name"		=> "btn_hover_background",
		"group"				=> esc_html_x( "Styling", 'CWS_VC_Blog', 'shella' ),
		"edit_field_class" 	=> "vc_col-xs-4",
		"dependency"		=> array(
			"element"	=> "btn_style",
			"value"		=> "custom"
		),
		"value"				=> PRIMARY_COLOR
	),
	array(
		"type"				=> "colorpicker",
		"heading"			=> esc_html_x( 'Button Hover Border', 'CWS_VC_Blog', 'shella' ),
		"param_name"		=> "btn_hover_border",
		"group"				=> esc_html_x( "Styling", 'CWS_VC_Blog', 'shella' ),
		"edit_field_class" 	=> "vc_col-xs-4",
		"dependency"		=> array(
			"element"	=> "btn_style",
			"value"		=> "custom"
		),
		"value"				=> PRIMARY_COLOR
	),
);

/* -----> GET TAXONOMIES <----- */
$post_type = "post";
$taxonomies = array();

$taxes = get_object_taxonomies ( $post_type, 'object' );
$avail_taxes = array(
	esc_html_x( 'None', 'CWS_VC_Blog', 'shella' )	=> '',
	esc_html_x( 'Titles', 'CWS_VC_Blog', 'shella' )	=> 'title',
);

foreach ( $taxes as $tax => $tax_obj ){
	$tax_name = isset( $tax_obj->labels->name ) && !empty( $tax_obj->labels->name ) ? $tax_obj->labels->name : $tax;
	$avail_taxes[$tax_name] = $tax;
}

array_push( $taxonomies, array(
	"type"				=> "dropdown",
	"heading"			=> esc_html_x( 'Filter by', 'CWS_VC_Blog', 'shella' ),
	"param_name"		=> "post_tax",
	"value"				=> $avail_taxes
));

foreach ( $avail_taxes as $tax_name => $tax ) {
	if ($tax == 'title'){
		global $wpdb;
		$results = $wpdb->get_results( $wpdb->prepare( "SELECT ID, post_title FROM {$wpdb->posts} WHERE post_type LIKE %s and post_status = 'publish'", $post_type ) );
		$titles_arr = array();
	    foreach( $results as $index => $post ) {
	    	$post_title = $post->post_title;
	        $titles_arr[$post_title] =  $post->ID;
	    }
		array_push( $taxonomies, array(
			"type"				=> "cws_dropdown",
			"multiple"			=> "true",
			"heading"			=> esc_html_x( 'Titles', 'CWS_VC_Blog', 'shella' ),
			"param_name"		=> "titles",
			'edit_field_class'	=> 'inside-box vc_col-xs-12',
			"dependency"		=> array(
				"element"	=> "post_tax",
				"value"		=> 'title'
			),
			"value"				=> $titles_arr
		));		
	} else {
		$terms = get_terms( $tax );
		$avail_terms = array();
		if ( !is_a( $terms, 'WP_Error' ) ){
			foreach ( $terms as $term ) {
				$avail_terms[$term->name] = $term->slug;
			}
		}
		array_push( $taxonomies, array(
			"type"			=> "cws_dropdown",
			"multiple"		=> "true",
			"heading"		=> $tax_name,
			"param_name"	=> "{$post_type}_{$tax}_terms",
			"dependency"	=> array(
				"element"	=> "post_tax",
				"value"		=> $tax
				),
			"value"			=> $avail_terms
		));				
	}
}

$params = cws_ext_merge_arrs( array(
	/* -----> GENERAL TAB <----- */
	$taxonomies,
	array(
		array(
			'type'				=> 'dropdown',
			'heading'			=> esc_html_x( 'Order by', 'CWS_VC_Blog', 'shella' ),
			'param_name'		=> 'orderby',
			"edit_field_class" 	=> "vc_col-xs-6",
			"dependency"		=> array(
				"element"	=> "post_tax",
				"value"		=> array( "title","category","post_tag","post_format", )
			),
			'value'				=> array(
				esc_html_x( 'Date', 'CWS_VC_Blog', 'shella' ) 	=> 'date',
				esc_html_x( 'Title', 'CWS_VC_Blog', 'shella' ) 	=> 'title',
			),
		),
		array(
			'type'				=> 'dropdown',
			'heading'			=> esc_html_x( 'Order', 'CWS_VC_Blog', 'shella' ),
			'param_name'		=> 'order',
			"edit_field_class" 	=> "vc_col-xs-6",
			"dependency"		=> array(
				"element"	=> "post_tax",
				"value"		=> array( "title","category","post_tag","post_format", )
			),
			'value'				=> array(
				esc_html_x( 'DESC', 'CWS_VC_Blog', 'shella' ) 	=> 'DESC',
				esc_html_x( 'ASC', 'CWS_VC_Blog', 'shella' ) 	=> 'ASC',
			),
		),
		array(
			'type'				=> 'dropdown',
			'heading'			=> esc_html_x( 'Layout', 'CWS_VC_Blog', 'shella' ),
			'param_name'		=> 'layout',
			'value'				=> array(
				esc_html_x( 'Default', 'CWS_VC_Blog', 'shella' ) 		=> 'def',
				esc_html_x( 'Large Image', 'CWS_VC_Blog', 'shella' ) 	=> 'large',
				esc_html_x( 'Two Columns', 'CWS_VC_Blog', 'shella' ) 	=> '2',
				esc_html_x( 'Three Columns', 'CWS_VC_Blog', 'shella' ) 	=> '3',
				esc_html_x( 'Four Columns', 'CWS_VC_Blog', 'shella' ) 	=> '4',
				esc_html_x( 'Small', 'CWS_VC_Blog', 'shella' ) 			=> 'small',
			)
		),
		array(
			'type'				=> 'checkbox',
			'param_name'		=> 'enable_masonry',
			"dependency"		=> array(
				"element"	=> "layout",
				"value"		=> array( "2","3","4" )
			),
			'value'				=> array(
				esc_html_x( 'Masonry', 'CWS_VC_Blog', 'shella' ) => true
			),
		),
		array(
			'type'				=> 'checkbox',
			'param_name'		=> 'enable_carousel',
			"dependency"		=> array(
				"element"	=> "layout",
				"value"		=> "small"
			),
			'value'				=> array(
				esc_html_x( 'Carousel', 'CWS_VC_Blog', 'shella' ) => true
			),
		),
		array(
			'type'				=> 'checkbox',
			'param_name'		=> 'post_hide_meta_override',
			'value'				=> array(
				esc_html_x( 'Hide Meta Data', 'CWS_VC_Blog', 'shella' ) => true
			)
		),
		array(
			'type'			=> 'cws_dropdown',
			'multiple'		=> "true",
			'heading'		=> esc_html_x( 'Hide', 'CWS_VC_Blog', 'shella' ),
			'param_name'	=> 'post_hide_meta',
			'dependency'	=> array(
				'element'	=> 'post_hide_meta_override',
				'not_empty'	=> true
			),
			'value'			=> array(
				esc_html_x( 'None', 'CWS_VC_Blog', 'shella' )				=> '',
				esc_html_x( 'Title', 'CWS_VC_Blog', 'shella' )				=> 'title',
				esc_html_x( 'Categories', 'CWS_VC_Blog', 'shella' )			=> 'cats',
				esc_html_x( 'Date and  Author', 'CWS_VC_Blog', 'shella' )	=> 'date_author',
				esc_html_x( 'Featured', 'CWS_VC_Blog', 'shella' )			=> 'featured',
				esc_html_x( 'Read More', 'CWS_VC_Blog', 'shella' )			=> 'read_more',
				esc_html_x( 'Excerpt', 'CWS_VC_Blog', 'shella' )			=> 'excerpt',	
			)
		),
		array(
			"type"				=> "textfield",
			"heading"			=> esc_html_x( 'Items to display', 'CWS_VC_Blog', 'shella' ),
			"description"		=> esc_html_x( 'Enter "-1" to show all posts', 'CWS_VC_Blog', 'shella' ),
			"param_name"		=> "total_items_count",
			"edit_field_class" 	=> "vc_col-xs-4",
			"value"				=> '-1'
		),
		array(
			"type"				=> "textfield",
			"heading"			=> esc_html_x( 'Items per Page', 'CWS_VC_Blog', 'shella' ),
			"param_name"		=> "items_pp",
			"edit_field_class" 	=> "vc_col-xs-4",
			"dependency"		=> array(
				"element"	=> "layout",
				"value"		=> array( 'def','large','2','3','4' ),
			),
			"value"				=> get_theme_mod('blog_posts_per_page'),
		),
		array(
			'type'				=> 'textfield',
			'heading'			=> esc_html_x( 'Content Character Limit', 'CWS_VC_Blog', 'shella' ),
			'param_name'		=> 'chars_count',
			"edit_field_class" 	=> "vc_col-xs-4",
			'value'				=> get_theme_mod('blog_chars_count'),
		),
		array(
			"type"			=> "textfield",
			"heading"		=> esc_html_x( 'More button caption', 'CWS_VC_Blog', 'shella' ),
			"param_name"	=> "more_btn_text",
			"value"			=> get_theme_mod('blog_read_more'),
		),
		array(
			"type"			=> "textfield",
			"heading"		=> esc_html_x( 'Extra class name', 'CWS_VC_Blog', 'shella' ),
			"description"	=> esc_html_x( 'If you wish to style particular content element differently, then use this field to add a class name and then refer to it in your css file.', 'CWS_VC_Blog', 'shella' ),
			"param_name"	=> "el_class",
			"value"			=> ""
		),
	),
	$styles,
));

vc_map( array(
	"name"				=> esc_html_x( 'CWS Blog', 'CWS_VC_Blog', 'shella' ),
	"base"				=> "cws_sc_blog",
	'category'			=> "By CWS",
	"weight"			=> 80,
	"icon"     			=> "cws_icon",		
	"params"			=> $params
));

if ( class_exists( 'WPBakeryShortCode' ) ) {
    class WPBakeryShortCode_CWS_Sc_Blog extends WPBakeryShortCode {
    }
}

?>