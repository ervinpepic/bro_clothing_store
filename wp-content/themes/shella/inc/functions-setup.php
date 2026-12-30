<?php
defined( 'ABSPATH' ) or die();

// Setup the theme navigation
add_action( 'after_setup_theme', 'shella__navigation' );

// Setup theme supports
add_action( 'after_setup_theme', 'shella__supports' );

// Setup custom widgets
add_action( 'after_setup_theme', 'cws__widgets' );

// Add action to register the needed scripts and styles
// for the theme
add_action( 'init', 'shella__register_assets', 5 );

// We need enqueue the scripts and styles before showing
// the content
add_action( 'wp_enqueue_scripts', 'shella__enqueue_assets', 5 );

// Enqueue fonts in footer to avoid render-block
add_action( 'get_footer', 'shella__enqueue_fonts' );
add_action( 'get_footer', 'shella__typography_styles' );

// Setup sidebars & widgets
add_action( 'widgets_init', 'shella__widgets_init' );

// Adding SVG support in the media library
add_filter( 'upload_mimes', 'shella__upload_mimes' );

// Update theme
add_filter('pre_set_site_transient_update_themes', 'cws_check_for_update' );

// After VC Init
add_action( 'vc_after_init', 'vc_after_init_actions' );


/**
 * Register the theme menu locations
 * 
 * @return  void
 * @since   1.0.0
 */
function shella__navigation() {
	register_nav_menus( array(
		'primary'   => esc_html__( 'Primary Menu', 'shella' ),
		'sliding'   => esc_html__( 'Sliding Menu', 'shella' ),
		'top'       => esc_html__( 'Top Menu', 'shella' )
	) );
}

/**
 * Add custom URL fields to media uploader
 *
 * @param $form_fields array, fields to include in attachment form
 * @param $post object, attachment record in database
 * @return $form_fields, modified form fields
 */
function cws_custom_media_field( $form_fields, $post ) {
    $form_fields['cws-custom-url'] = array(
        'label' => 'Custom URL',
        'input' => 'text',
        'value' => get_post_meta( $post->ID, 'cws_custom_url', true ),
        'helps' => 'Custom URL for CWS-Presentation module',
    );
 
    return $form_fields;
}
add_filter( 'attachment_fields_to_edit', 'cws_custom_media_field', 10, 2 );
 
/**
 * Save values of custom URL in media uploader
 *
 * @param $post array, the post data for database
 * @param $attachment array, attachment fields from $_POST form
 * @return $post array, modified post data
 */
function cws_custom_media_field_save( $post, $attachment ) {
    if( isset( $attachment['cws-custom-url'] ) )
        update_post_meta( $post['ID'], 'cws_custom_url', $attachment['cws-custom-url'] ); 
    return $post;
}
add_filter( 'attachment_fields_to_save', 'cws_custom_media_field_save', 10, 2 );

/**
 * Register the theme features support
 * 
 * @return  void
 */
function shella__supports() {
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-formats', array( 'gallery', 'link', 'quote', 'status', 'video', 'audio' ) );
	add_theme_support( 'html5', array( 'comment-list', 'search-form', 'comment-form', 'gallery', 'caption' ) );
	add_theme_support( 'custom-background', array('default-color' => '#fff') );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'align-wide' );
}

/**
 * Attach VC Editor to custom post types
 * 
 * @return  void
 */
function vc_after_init_actions() {
    if( function_exists('vc_set_default_editor_post_types') ){ 
        $list = array(
            'page',
            'cws-essentials',
        );
         
        vc_set_default_editor_post_types( $list );        
    }
}

/**
 * Register the theme custom widgets
 * 
 * @return  void
 */
function cws__widgets() {
	$widgets = array(
		'CWS_About',
		'CWS_Recent_Posts',
		'CWS_Icon_List',
		'CWS_Banner'
	);

	if( SHELLA__ACTIVE ){
        $cws_essentials = new CWS_Essentials();
        $cws_essentials->cws_register_widgets($widgets);
	}
}

/**
 * Register the theme assets
 * 
 * @return  void
 */
function shella__register_assets() {
	// Theme's styles
	wp_register_style( 'cws-theme', get_template_directory_uri() . '/assets/css/main.css', array(), SHELLA__VERSION, 'all' );

	// Theme's icons
	wp_register_style( 'cwsicons', get_template_directory_uri() . '/assets/fonts/cwsicons/style.css', array(), SHELLA__VERSION, 'all' );

	// Theme's scripts
	wp_register_script( 'cws-slick-slider', get_template_directory_uri() . '/assets/js/slick-slider.min.js', array( 'jquery' ), '1.8.1', true );
	wp_register_script( 'cws-js-cookie', get_template_directory_uri() . '/assets/js/js-cookie.js', array( 'jquery' ), '2.2.0', true );
	wp_register_script( 'cws-magnific-popup', get_template_directory_uri() . '/assets/js/magnific-popup.min.js', array( 'jquery' ), '1.1.0', true );
	wp_register_script( 'cws-theme', get_template_directory_uri() . '/assets/js/theme.js', array( 'cws-slick-slider', 'cws-js-cookie', 'cws-magnific-popup' ), SHELLA__VERSION, true );

	if ( $settings = get_option( 'line_settings' ) ) {
		wp_register_script( 'line-shortcode-maps-api', 'https://maps.google.com/maps/api/js?v=3&key=' . $settings['maps_api'], array(), false, true );
	}
}

function shella__enqueue_assets() {
	// The dynamic styles
	if ( locate_template( 'dynamic-styles.php' ) ) {
		// Load the script that generate the dynamic
		// stylesheets
		get_template_part( 'dynamic-styles' );
	}

	// Enqueue the main styles
	wp_enqueue_style( 'cws-theme' );

	// Enqueue the inline stylesheet
	wp_add_inline_style( 'cws-theme', shella__styles() );
	wp_add_inline_style( 'cws-theme', shella__scheme_styles() );

	// Enqueue the main script
	wp_enqueue_script( 'cws-theme' );

	// Enqueue the wp included masonry script
	wp_enqueue_script( 'masonry' );

	// Comment script
	if( is_singular() && comments_open() && get_option( 'thread_comments' ) ){
		wp_enqueue_script( 'comment-reply' );
	}
}

function shella__enqueue_fonts() {
	// Enqueue flaticons
    $cwsfi = get_option('cwsfi');
    if( !empty($cwsfi) && isset($cwsfi['css']) ){
        wp_enqueue_style( 'cwsfi-css', $cwsfi['css'], array(), SHELLA__VERSION, 'all' );
    } else {
        wp_enqueue_style( 'flaticons', get_template_directory_uri() . '/assets/fonts/flaticons/style.css', array(), SHELLA__VERSION, 'all' );
    };

	// Enqueue custom icons
	wp_enqueue_style( 'cwsicons' );

	// Font Awesome
    wp_enqueue_style( 'font-awesome', get_template_directory_uri() . '/assets/fonts/fa/font-awesome.min.css', array(), '5.12.1', 'all' );
}

function shella__widgets_init() {
	$sidebars = get_theme_mod('theme_sidebars');
	$sidebars = isset($sidebars) ? $sidebars :
	array(
		'blog_right' 	    => 'Blog Right',
        'page_right'        => 'Page Right',
        'custom_sidebar'	=> 'Custom Sidebar',
	);

	if( !empty($sidebars) && function_exists('register_sidebars') ){
		foreach( $sidebars as $key => $value ){
			if( !empty($value) ){
				register_sidebar( array(
					'name' => $value,
					'id' => strtolower(preg_replace("/[^a-z0-9\-]+/i", "_", esc_attr($key) )),
					'description' => esc_html_x( 'Shella sidebar area', 'backend', 'shella' ),
					'before_widget' => '<div class="cws-widget">',
					'after_widget' => '</div>',
					'before_title' => '<div class="widget-title h5">',
					'after_title' => '</div>',
				));
			}
		}
	}
}

/**
 * Register custom mime types for the theme
 * 
 * @param   array  $mimes  List of mime types
 * @return  array
 */
function shella__upload_mimes( $mimes ){
	$mimes['svg'] = 'image/svg+xml';
	$mimes['ico'] = 'image/x-icon';
	$mimes['dat'] = 'application/octet-stream';
	$mimes['txt'] = 'text/plain';

	return $mimes;
}

/**
 * Update theme
 * 
 * @return  bool
 */
function cws_check_for_update( $transient ){
	if( empty($transient->checked) ){ return $transient; }

	$theme_pc = trim(get_option('envato_purchase_code_shella'));
	if (empty($theme_pc)) {
		add_action( 'admin_notices', 'cws_an_purchase_code' );
	}

	$result = wp_remote_get('http://up.cwsthemes.com/products-updater.php?pc=' . $theme_pc . '&tname=' . 'shella');
	if (!is_wp_error( $result ) ) {
		if (200 == $result['response']['code'] && 0 != strlen($result['body']) ) {
			
			$resp = json_decode($result['body'], true);
			$h = isset( $resp['h'] ) ? (float) $resp['h'] : 0;
			$theme = wp_get_theme(get_template());
			if (isset($resp['new_version']) && version_compare( $theme->get('Version'), $resp['new_version'], '<' ) ) {
				$transient->response['shella'] = $resp;
			}

			// request and save plugins info
			$opt_res = wp_remote_get('http://up.cwsthemes.com/plugins/update.php', array( 'timeout' => 1));
			if ( is_array( $opt_res ) && ! is_wp_error( $opt_res ) ) {
				update_option('cws_plugin_ver', array('data' => $opt_res['body'], 'lasttime' => date('U')));
			}

			// end of request and save plugins info
		}
		else{
			unset($transient->response['shella']);
		}
	}
	return $transient;
}

// an stands for admin notice
function cws_an_purchase_code() {
	$cws_theme = wp_get_theme();
	echo "<div class='update-nag'>" . $cws_theme->get('Name') . esc_html__(' theme notice: Please insert your Item Purchase Code in Theme Options to get the latest theme updates!', 'shella') .'</div>';
}
# \UPDATE THEME