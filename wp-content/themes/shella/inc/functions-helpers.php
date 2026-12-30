<?php
defined( 'ABSPATH' ) or die();

/**
 * The helper function that will used to check
 * is it multi array
 *
 * @param   string  $arr  is array to check
 * @return  bool
 */
function is_multi_array( $arr ) {
    rsort( $arr );
    return isset( $arr[0] ) && is_array( $arr[0] );
}

/**
 * The helper function that will used to get
 * main menu properties for wp_nav_menu() function
 *
 * @return  array
 */
function main_menu_args(){
	return array(
		'theme_location'  	=> 'primary',
		'container'       	=> false,
		'menu_class'      	=> 'menu main-menu',
		'fallback_cb'     	=> false,
		'items_wrap'      	=> '<ul id="%1$s" class="%2$s">%3$s</ul>',
		'depth'           	=> 0
	);
}

/**
 * The helper function that will used to retrieve the
 * theme options value
 *
 * @param   string  $name  The option ID
 * @return  mixed
 */
function shella__option( $name ) {
	static $options;
	if (empty($options)) {
		global $wp_query;
		$pid = get_the_id();

		$theme_options = get_option(SHELLA__ID);
		if (empty($theme_options)) return null;
		$options = $theme_options;
	}

	$ret = null;
	if (is_customize_preview()) {
		global $cwsfw_settings;
		if (isset($cwsfw_settings[$name])) {
			$ret = $cwsfw_settings[$name];
			if (is_array($ret)) {
				$theme_options = get_option( SHELLA__ID );
				if (isset($theme_options[$name])) {
					$to = $theme_options[$name];
						foreach ($ret as $key => $value) {
							$to[$key] = $value;
						}
					$ret = $to;
				}
			}
			return $ret;
		}
	}

	$theme_options = get_option( SHELLA__ID );
	$ret = isset($theme_options[$name]) ? $theme_options[$name] : null;
	$ret = stripslashes_deep( $ret );
	
	return $ret;
}

/**
 * Return currently post type
 *
 * @return  strings
 */
function shella__current_post_type() {
	global $post, $typenow, $current_screen;

	//we have a post so we can just get the post type from that
	if ( true == isset( $post ) && true == isset( $post->post_type ) )
		return $post->post_type;

	//check the global $typenow - set in admin.php
	elseif ( true == isset( $typenow ) )
		return $typenow;

	//check the global $current_screen object - set in sceen.php
	elseif ( true == isset( $current_screen ) && true == isset( $current_screen->post_type ) )
		return $current_screen->post_type;

	//lastly check the post_type querystring
	elseif ( true == isset( $_REQUEST['post_type'] ) )
		return sanitize_key( $_REQUEST['post_type'] );

	//we do not know the post type!
	return null;
}

/**
 * The helper function for showing the logo was set
 * from the theme customize
 *
 * @param   string  $logo_field  The option id
 *
 * @return  void
 * @since   1.0.0
 */
function shella_logo( $logo_field = '', $logo_dimensions = '', $tag = 'h1' ){
	if( !empty( get_theme_mod($logo_field) ) ){

		$logo_id = get_theme_mod($logo_field);
		$logo_sizes = 'full';
		
		if( !empty($logo_dimensions) ){
			$logo_dimensions = get_theme_mod($logo_dimensions);

			$logo_width = !empty($logo_dimensions['width']) ? $logo_dimensions['width'] : 0;
			$logo_width = (int)$logo_width;

			$logo_height = !empty($logo_dimensions['height']) ? $logo_dimensions['height'] : 0;
			$logo_height = (int)$logo_height;
		}

		if( !empty($logo_width) && !empty($logo_height) ){
			$logo_sizes = array($logo_width, $logo_height);
		} else if( !empty($logo_height) ){
			$logo_sizes = array(0, $logo_height);
		} else if( !empty($logo_width) ){
			$logo_sizes = array($logo_width, 0);
		}

		echo wp_get_attachment_image( $logo_id, $logo_sizes );
	} else {
		echo "<".$tag." class='sitename'>";
			echo get_bloginfo('name');
		echo "</".$tag.">";
	}
}

/**
 * This function will be used to generate the HTML attributes
 * string from an given array
 *
 * @param   array  $attrs  The attribute list
 *
 * @return  string
 * @since   1.0.0
 */
function shella__attributes( $attrs ) {
	$attributes = array();

	foreach ( $attrs as $name => $value ) {
		$attributes[] = sprintf( '%s="%s"', esc_attr( $name ), esc_attr( $value ) );
	}

	return join( ' ', $attributes );
}