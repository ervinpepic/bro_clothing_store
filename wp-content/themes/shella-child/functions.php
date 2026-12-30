<?php

add_action( 'after_setup_theme', 'cws_child_theme_setup' );
function cws_child_theme_setup() {
    load_child_theme_textdomain( 'shella', get_stylesheet_directory() . '/languages' );
}
//* code goes here
function custom_login_stylesheet() {
	wp_enqueue_style('custom-login', get_stylesheet_directory_uri() . '/login/login-style.css');
}
add_action('login_enqueue_scripts', 'custom_login_stylesheet');

add_action('wp_enqueue_scripts', 'enqueue_parent_styles');

function enqueue_parent_styles() {
	wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
}

function wpb_login_logo_url() {
	return home_url();
}
add_filter('login_headerurl', 'wpb_login_logo_url');

function wpb_login_logo_url_title() {
	return 'Bro Clothing';
}
add_filter('login_headertext', 'wpb_login_logo_url_title');

function remove_logo_wp_admin() {
	global $wp_admin_bar;
	$wp_admin_bar->remove_menu('wp-logo');
}
add_action('wp_before_admin_bar_render', 'remove_logo_wp_admin', 0);

function custom_login_title($origtitle) {
	return 'Dobrodošli na admin panel Bro clothing prodavnice | ' . get_bloginfo('name');

}
add_filter('login_title', 'custom_login_title', 99);

function custom_admin_title($admin_title, $title) {
	return 'Admin Panel | ' . get_bloginfo('name');
}

add_filter('admin_title', 'custom_admin_title', 10, 2);

// Admin footer modification

function custom_footer_copyright() {
	echo '<span id="footer-thankyou"><a href="https://ervinpepic.com">Developed by Ervin Pepic</a></span>';
}

add_filter('admin_footer_text', 'custom_footer_copyright');

add_action( 'admin_menu', function () {
    global $menu;

    foreach ( $menu as $key => $item ) {
        if ( isset( $item[2] ) && 'woocommerce' === $item[2] ) {
            $menu[ $key ][0] = 'Bro Store';
        }
    }
}, 999 );

add_action( 'admin_footer', 'moj_default_variable_product' );

function moj_default_variable_product() {
    global $pagenow;

    if ( 'post-new.php' !== $pagenow ) {
        return;
    }

    if ( ! isset( $_GET['post_type'] ) || 'product' !== $_GET['post_type'] ) {
        return;
    }

    if ( ! class_exists( 'WooCommerce' ) ) {
        return;
    }
    ?>
    <script>
    (function () {
        function setVariableProduct() {
            var select = document.querySelector('#product-type, select[name="product-type"]');

            if (!select) {
                return false;
            }

            if (select.value === '' || select.value === 'simple') {
                select.value = 'variable';

                // WooCommerce osluškuje change event za prikaz Variation taba.
                select.dispatchEvent(new Event('change', { bubbles: true }));
            }

            return true;
        }

        if (!setVariableProduct()) {
            var observer = new MutationObserver(function () {
                if (setVariableProduct()) {
                    observer.disconnect();
                }
            });

            observer.observe(document.body, {
                childList: true,
                subtree: true
            });
        }
    })();
    </script>
    <?php
}


?>