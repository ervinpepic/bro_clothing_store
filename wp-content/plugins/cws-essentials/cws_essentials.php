<?php
/*
Plugin Name: CWS Essentials
Plugin URI:  http://creaws.com
Description: Internal use for creaws/cwsthemes themes only.
Version:     1.0.7
Author:      Creative Web Solutions
Author URI:  http://creaws.com
License:     GPL2
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Domain Path: /languages
Text Domain: cws-essentials
*/

require_once( 'cws_metaboxes.php' );
require_once( 'cws_headers.php' );

if ( !class_exists( "CWS_Essentials" ) ){
	class CWS_Essentials {

		public function cws_register_widgets( $widgets ){
			foreach( $widgets as $w ){
				$php = SHELLA__PLUGINS_DIR . 'cws-essentials/widgets/' . strtolower($w) . '.php';

				if( file_exists($php) ){
					require_once $php;
					register_widget($w);
				}
			}
		}

		public function cws_get_file_contents( $file ){
			return file_get_contents($file);
		}
	}
}

$essentials = new CWS_Essentials();

?>