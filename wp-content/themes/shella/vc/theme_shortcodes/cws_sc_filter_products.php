<?php
	/* -----> STYLING TAB PROPERTIES <----- */
	$styles =  array(
		array(
			"type"			=> "css_editor",
			"param_name"	=> "custom_styles",
			"group"			=> esc_html_x( "Styling", 'backend', 'shella' )
		)
	);

	/* -----> GET PRODUCT CATEGORIES <----- */
	$args = array(
	    'taxonomy'     => 'product_cat',
	    'orderby'      => 'name',
	    'hide_empty'   => 0
	);

	$all_categories = get_categories( $args );
	$category_array['None'] = 'none';

	foreach( $all_categories as $cat ){
		if( $cat->category_parent == 0 ){
			$category_array[$cat->name] = $cat->slug;
		}       
	}

	$params = cws_ext_merge_arrs( array(
		/* -----> GENERAL TAB <----- */
		array(
			array(
                'type' 			=> 'param_group',
                'heading' 		=> esc_html_x( 'Values', 'backend', 'shella' ),
                'param_name' 	=> 'values',
                'params' 		=> array(
					array(
						"type"			=> "textfield",
						"admin_label"	=> true,
						"heading"		=> esc_html_x( 'Title', 'backend', 'shella' ),
						"param_name"	=> "title",
						"value"			=> ""
					),
					array(
						"type"			=> "dropdown",
						"heading"		=> esc_html_x( 'Columns', 'backend', 'shella' ),
						"param_name"	=> "columns",
						"value"			=> array(
							esc_html_x( '1', 'backend', 'shella' ) => '1',
							esc_html_x( '2', 'backend', 'shella' ) => '2',
							esc_html_x( '3', 'backend', 'shella' ) => '3',
							esc_html_x( '4', 'backend', 'shella' ) => '4',
						),
						"std"			=> '4',
					),
					array(
						"type"			=> "textfield",
						"heading"		=> esc_html_x( 'Quantity', 'backend', 'shella' ),
						"param_name"	=> "quantity",
						"value"			=> "",
					),
					array(
						"type"			=> "dropdown",
						"heading"		=> esc_html_x( 'Filter by category', 'backend', 'shella' ),
						"param_name"	=> "category",
						"value"			=> $category_array
					),
					array(
						'type'				=> 'dropdown',
						'heading'			=> esc_html_x( 'Order by', 'backend', 'shella' ),
						'param_name'		=> 'orderby',
						"edit_field_class" 	=> "vc_col-xs-6",
						'value'				=> array(
							esc_html_x( 'Date', 'backend', 'shella' ) 	=> 'date',
							esc_html_x( 'ID', 'backend', 'shella' ) 	=> 'id',
							esc_html_x( 'Menu Order', 'backend', 'shella' ) 	=> 'menu_order',
							esc_html_x( 'Popularity', 'backend', 'shella' ) 	=> 'popularity',
							esc_html_x( 'Random', 'backend', 'shella' ) 	=> 'rand',
							esc_html_x( 'Product rating', 'backend', 'shella' ) 	=> 'rating',
							esc_html_x( 'Title', 'backend', 'shella' ) 	=> 'title',
						),
					),
					array(
						'type'				=> 'dropdown',
						'heading'			=> esc_html_x( 'Order', 'backend', 'shella' ),
						'param_name'		=> 'order',
						"edit_field_class" 	=> "vc_col-xs-6",
						'value'				=> array(
							esc_html_x( 'DESC', 'backend', 'shella' ) 	=> 'DESC',
							esc_html_x( 'ASC', 'backend', 'shella' ) 	=> 'ASC',
						),
					),
                ),
                "value"			=> "",
            ),
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Extra class name', 'backend', 'shella' ),
				"description"		=> esc_html_x( 'If you wish to style particular content element differently, then use this field to add a class name and then refer to it in your css file.', 'backend', 'shella' ),
				"param_name"		=> "el_class",
				"value"				=> ""
			),
		),
		/* -----> STYLING TAB <----- */
		$styles
	));

	/* -----> MODULE DACLARATION <----- */
	vc_map( array(
		"name"				=> esc_html_x( 'CWS Filter Products', 'backend', 'shella' ),
		"base"				=> "cws_sc_filter_products",
		"category"			=> "By CWS",
		"icon" 				=> "cws_icon",
		"weight"			=> 80,
		"params"			=> $params
	));

	if ( class_exists( 'WPBakeryShortCode' ) ) {
	    class WPBakeryShortCode_CWS_Sc_Filter_Products extends WPBakeryShortCode {
	    }
	}
?>