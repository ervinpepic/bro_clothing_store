<?php
defined( 'ABSPATH' ) or die();

// Logo Margins
if( get_theme_mod('logo_margins') ){
	$logo_margins = get_theme_mod('logo_margins');
	foreach( $logo_margins as $key => $value ){
		shella__define_style('.site_logotype', array(
			'margin-'.$key => $value
		));
	}
}
if( get_theme_mod('footer_logo_margins') ){
	$footer_logo_margins = get_theme_mod('footer_logo_margins');
	foreach( $footer_logo_margins as $key => $value ){
		shella__define_style('.footer-logo', array(
			'margin-'.$key => $value
		));
	}
}


/*
----> Boxed styles
*/
shella__define_style('body[data-boxed="true"] .site.wrap', array(
	'background-color' => esc_attr(get_theme_mod('boxed_bg_color', '#fff'))
));


/*
----> Copyrights styles
*/
shella__define_style('.site-footer', array(
	'background-color' => esc_attr(get_theme_mod('copyright_background', '#fff'))
));


/*
----> Typography styles
*/
$family = 'sans-serif';
$color = esc_html(get_theme_mod('body_font_color', '#000'));
$size = esc_html(get_theme_mod('body_font_size', '18px'));
$height = esc_html(get_theme_mod('body_font_height', 'initial'));

if( get_theme_mod('body_font_family') ){
	$family = esc_html( get_theme_mod('body_font_family') );
	$family = explode(',', $family);
	$family = $family[0];
}

shella__define_style( 'body, select', array(
	'font-family' 	=> $family,
	'color'			=> $color,
	'font-size'		=> $size,
	'line-height'	=> $height,
) );


/*
----> Sticky styles
*/
if( get_theme_mod('sticky_spacings') ){
	$sticky_paddings = get_theme_mod('sticky_spacings');
	foreach( $sticky_paddings as $key => $value ){
		shella__define_style('.site-sticky:not(.sticky-mobile) > .container', array(
			'padding-'.$key => $value
		));
	}
}
shella__define_style('.site-sticky', array(
	'background-color' => esc_attr(get_theme_mod('sticky_background', CWS_BACKGROUND_COLOR))
));
shella__define_style('
	.site-sticky nav[class^="menu-"] > .menu > .menu-item > a,
	.site-sticky nav[class^="menu-"] > .menu > .menu-item.menu-item-has-children:after', array(
		'color' => esc_attr(get_theme_mod('sticky_font_color', PRIMARY_COLOR))
	)
);



/*
----> Top Bar styles
*/
if( get_theme_mod('top_bar_spacings') ){
	$top_bar_paddings = get_theme_mod('top_bar_spacings');
	foreach( $top_bar_paddings as $key => $value ){
		shella__define_style('.site-header .top-bar-box', array(
			'padding-'.$key => $value
		));
	}
}
shella__define_style('
	.header_icons > a,
	.header_icons > .mini-cart > a', array(
		'color' => esc_attr(get_theme_mod('top_bar_font_color', PRIMARY_COLOR))
	)
);


/*
----> Mobile menu styles
*/
if( get_theme_mod('mobile_menu_spacings') ){
	$mobile_menu_paddings = get_theme_mod('mobile_menu_spacings');
	foreach( $mobile_menu_paddings as $key => $value ){
		shella__define_style('.site-header-mobile .top-bar-box, .sticky-mobile', array(
			'padding-'.$key => $value
		));
	}
}


/*
----> Menu styles
*/
if( get_theme_mod('menu_spacings') ){
	$menu_paddings = get_theme_mod('menu_spacings');
	foreach( $menu_paddings as $key => $value ){
		shella__define_style('nav[class^="menu-"] > ul > .menu-item > a', array(
			'padding-'.$key => $value
		));
	}
}
shella__define_style('
	nav[class^="menu-"] > .menu > .menu-item > a, 
	nav[class^="menu-"] > .menu > .menu-item.menu-item-has-children:after,
	.search-trigger', array( 
		'color' => esc_attr(get_theme_mod('menu_font_color', SECONDARY_COLOR)) 
	)
);
shella__define_style('
	nav[class^="menu-"] .sub-menu a', array(
		'color' => esc_attr(get_theme_mod('submenu_font_color', PRIMARY_COLOR))
	)
);


/*
----> Mobile Menu styles
*/
shella__define_style('
	.site-header-mobile nav[class^="menu-"] > .menu > .menu-item > a, 
	.site-header-mobile nav[class^="menu-"] > .menu > .menu-item.menu-item-has-children:after,
	.site-header-mobile nav[class^="menu-"] > .menu > .menu-item > a:hover,
	.site-header-mobile nav[class^="menu-"] > .menu > .menu-item.active > a,
	.site-header-mobile nav[class^="menu-"] > .menu > .menu-item.menu-item-has-children:hover:after,
	.site-header-mobile nav[class^="menu-"] .sub-menu .mobile-parent-link > a', array( 
		'color' => esc_attr(get_theme_mod('mobile_menu_font_color', PRIMARY_COLOR)) 
	)
);
shella__define_style('
	.site-header-mobile nav[class^="menu-"] .sub-menu a,
	.site-header-mobile nav[class^="menu-"] .sub-menu a:hover', array( 
		'color' => esc_attr(get_theme_mod('mobile_submenu_font_color', SECONDARY_COLOR)) 
	)
);


/*
----> Responsive styles
*/
shella__define_style('start-responsive', array(
	'desktop' => 'start'
));
// Sticky Menu
shella__define_style('
	.site-sticky nav[class^="menu-"] > .menu > .menu-item > a:hover,
	.site-sticky nav[class^="menu-"] > .menu > .menu-item.active > a,
	.site-sticky nav[class^="menu-"] > .menu > .menu-item.menu-item-has-children:hover:after', array(
		'color' => esc_attr(get_theme_mod('sticky_font_color_hover', SECONDARY_COLOR))
	)
);
// Default Menu
shella__define_style('
	nav[class^="menu-"] > .menu > .menu-item > a:hover,
	nav[class^="menu-"] > .menu > .menu-item.active > a,
	nav[class^="menu-"] > .menu > .menu-item.menu-item-has-children:hover:after,
	.search-trigger:hover', array(
		'color' => esc_attr(get_theme_mod('menu_font_color_hover', SECONDARY_COLOR))
	)
);
shella__define_style('
	nav[class^="menu-"] .sub-menu a:hover', array(
		'color' => esc_attr(get_theme_mod('submenu_font_color_hover', PRIMARY_COLOR))
	)
);
// Top Bar
shella__define_style('
	.header_icons > a:hover,
	.header_icons > .mini-cart > a:hover', array(
		'color' => esc_attr(get_theme_mod('top_bar_font_color_hover', SECONDARY_COLOR))
	)
);
shella__define_style('end-responsive', array(
	'desktop' => 'end'
));