( function( jQuery ) {
	"use strict";

/* ===========> Helper scripts <=========== */
function is_mobile_device(){
	if ( navigator.userAgent.match( /(Android|iPhone|iPod|iPad|Phone|DROID|webOS|BlackBerry|Windows Phone|ZuneWP7|IEMobile|Tablet|Kindle|Playbook|Nexus|Xoom|SM-N900T|GT-N7100|SAMSUNG-SGH-I717|SM-T330NU)/ ) ) {
		return true;
	} else {
		return false;
	}
}
function cws_is_tablet_viewport () {
	if ( window.innerWidth > 767 && is_mobile_device() ){
		return true;
	} else {
		return false;
	}		
}
function is_mobile () {
	if ( window.innerWidth < 768 ){
		return true;
	} else {
		return false;
	}
}
function not_desktop(){
	if( (window.innerWidth < 1367 && is_mobile_device()) || window.innerWidth < 1200 ){
		return true;
	} else {
		return false;
	}
}
function cws_detect_browser(){
	var browser = 'unknown';

    if((navigator.userAgent.indexOf("Opera") || navigator.userAgent.indexOf('OPR')) != -1 ) {
        browser = 'Opera';
    }
    else if(navigator.userAgent.indexOf("Chrome") != -1 ){
        browser = 'Chrome';
    }
    else if(navigator.userAgent.indexOf("Safari") != -1){
        browser = 'Safari';
    }
    else if(navigator.userAgent.indexOf("Firefox") != -1 ){
        browser = 'Firefox';
    }
    else if((navigator.userAgent.indexOf("MSIE") != -1 ) || (!!document.documentMode == true )){
    	browser = 'IE';
    }

    jQuery('body').addClass('browser_'+browser);
}
function cws_resize_class() {
	var cwsBody = jQuery('body');
	if( is_mobile_device() && cws_is_tablet_viewport()){
		cwsBody.removeClass('cws_mobile');
		cwsBody.addClass('cws_tablet');
	} else if ( is_mobile_device() && is_mobile() ){
		cwsBody.removeClass('cws_tablet');
		cwsBody.addClass('cws_mobile');
	} else {
		cwsBody.removeClass('cws_tablet');
		cwsBody.removeClass('cws_mobile');
	}
}
function cws_is_mobile () {
	var device = is_mobile_device();
	var viewport = not_desktop();
	return device || viewport;
}


/* ===========> Scripts Init <=========== */
jQuery(document).ready(function (){
	cws_detect_browser();
	cws_resize_class();
	cws_hide_topbar_notice();
	cws_search_trigger();
	cws_click_overlay();
	cws_cookies_notification();
	cws_close_newsletter();
	cws_magnific_popup_init();
	cws_baner_hover();
	cws_scroll_to_top();
	cws_wishlist_hidden_title();
	cws_custom_sidebars();
	cws_fix_layout_paddings();
	cws_tips_touch();
});

window.addEventListener( "load", function() {
	cws_prepare_menu();
	cws_desktop_menu();
	cws_tablet_menu();
	cws_mobile_menu();
	cws_widget_menu();
	cws_show_sidebar();
	cws_masonry();
	cws_page_preloader();
	cws_carousel();
	cws_custom_carousel();
	cws_sticky_menu();
	cws_footer_on_bottom();
	cws_fix_megamenu_pos();
	cws_sticky_footer();
	cws_presentation();
});

jQuery(window).resize( function(){
	cws_resize_class();
	cws_masonry();
	cws_desktop_menu();
	cws_tablet_menu();
	cws_mobile_menu();
	cws_magnific_popup_init();
	cws_footer_on_bottom();
	cws_fix_megamenu_pos();
	cws_sticky_footer();
});

/* ===========> Scripts Declaration <=========== */
function cws_hide_topbar_notice(){
	jQuery('.top_bar_notice .close-btn').on('click', function() {
		jQuery(this).parents('.top_bar_notice').slideUp();
	});
}
function cws_search_trigger(){
	jQuery('.search-trigger').on('click', function() {
		jQuery('.site-search').slideDown(300);
		jQuery('.site-search').find('.search-field').focus();
		jQuery('body').addClass('active');
	});

	jQuery('.close-search').on('click', function() {
		jQuery('body').removeClass('active');
		jQuery('.site-search').slideUp(300);
	});
}
function cws_prepare_menu(){
	jQuery('.site-header-mobile .menu .menu-item').has('.sub-menu').each(function(i, el) {
		var parentLink = jQuery(this).children('a').clone();
		jQuery(this).children('.sub-menu').prepend("<li class='mobile-parent-link'></li>");
		jQuery(this).children('.sub-menu').children('.mobile-parent-link').prepend(parentLink);
	});
}
function cws_desktop_menu(){
	if( !not_desktop() ){
		jQuery('nav[class^="menu-"]').css('pointer-events', 'none');

		jQuery('nav[class^="menu-"] > .menu > .menu-item').has('.sub-menu').off();
		jQuery('nav[class^="menu-"] > .menu > .menu-item').has('.sub-menu').hover( function() {
			jQuery(this).toggleClass('active');
			jQuery(this).children('.sub-menu').stop().slideToggle(300).toggleClass('active');
		});

		jQuery('nav[class^="menu-"] .sub-menu > .menu-item-has-children').off();
		jQuery('nav[class^="menu-"] .sub-menu > .menu-item-has-children').hover( function() {
			jQuery(this).children('.sub-menu').toggle();
			jQuery(this).children('a').toggleClass('active');
		});

		jQuery('nav[class^="menu-"]').css('pointer-events', 'auto');
	}
}
function cws_tablet_menu(){
	var windowWidth = jQuery(window).width();

	if( cws_is_tablet_viewport() ){
		var this_is = {};
		var parent = {};
		var parentsSubMenus = {};

		jQuery('nav[class^="menu-"] .menu-item > a').off();
		jQuery('nav[class^="menu-"] .menu-item > a').on('click', function(e) {
			this_is = jQuery(this);
			parent = this_is.parent();
			parentsSubMenus = this_is.parents('.menu-item').children('.sub-menu');

			if( parent.has('.sub-menu').length == 1 ){
				e.preventDefault();
				parent.toggleClass('active');
				jQuery('nav[class^="menu-"] .sub-menu').not(parentsSubMenus).slideUp(300).removeClass('active');
				parent.children('.sub-menu').stop().slideToggle(300).toggleClass('active');
			}
		});
	}

	if( 
		jQuery('#site').hasClass('desktop-menu-landscape') && windowWidth < 1200 && windowWidth > 991 || 
		jQuery('#site').hasClass('desktop-menu-both') && windowWidth < 1200 && windowWidth > 768 
	){
		jQuery('body').on('click', function(e){
			if( jQuery(e.target).closest('nav[class^="menu-"]').length === 0 ){
				jQuery('nav[class^="menu-"] .sub-menu').slideUp(300).removeClass('active');
			}
		});
	}
}
function cws_mobile_menu(){
	jQuery('.menu-trigger').on('click', function(){
		jQuery('.site-header-mobile .menu-box').addClass('active');
		jQuery('body').addClass('active');
	});

	var currentMenuPos = 0;
	var thisSubmenu = '';
	var step = jQuery('.site-header-mobile nav[class^="menu-"]').width();
	var controlIcon = jQuery('.site-header-mobile .close-menu');

	cws_mobile_menu_back_and_close(controlIcon, currentMenuPos, step, thisSubmenu);

	jQuery('.site-header-mobile .menu .menu-item > a').off();
	jQuery('.site-header-mobile .menu .menu-item > a').on('click', function(e){
		currentMenuPos = parseInt(jQuery(this).closest('.menu').css('left'));
		thisSubmenu = jQuery(this).parent().children('.sub-menu'); 

		if( thisSubmenu.length != 0 ){
			e.preventDefault();

			// Move menu left
			currentMenuPos = currentMenuPos - step;
			jQuery(this).closest('.menu').css('left', currentMenuPos+'px');

			// Сontrol icon
			controlIcon.addClass('back');
			cws_mobile_menu_back_and_close(controlIcon, currentMenuPos, step, thisSubmenu);

			// Open current sub-menu & hide anouther
			var parentsSubMenus = jQuery(this).parents('.menu-item').children('.sub-menu');
			if( typeof parentsSubMenus != 'undefined' ){
				jQuery('.site-header-mobile .sub-menu').not(parentsSubMenus).hide().removeClass('active');
			}
			thisSubmenu.show().addClass('active');
		}
	});
}
function cws_mobile_menu_back_and_close( icon, currentMenuPos, step, thisSubmenu ){
	icon.off();

	icon.on('click', function(){
		currentMenuPos = currentMenuPos + step;

		if( currentMenuPos > 0 ){
			jQuery('.site-header-mobile .menu-box').removeClass('active');
			jQuery('body').removeClass('active');
		} else if( currentMenuPos == 0 ){
			icon.removeClass('back');
			icon.closest('nav[class^="menu-"]').children('.menu').css('left', currentMenuPos);
			thisSubmenu.fadeOut(300).removeClass('active');
		} else if( currentMenuPos < 0 ){
			icon.closest('nav[class^="menu-"]').children('.menu').css('left', currentMenuPos);
		}
	});
}
function cws_widget_menu(){
	jQuery('.cws-widget .menu-item').has('.sub-menu').append('<span class="open"></span>');
	jQuery('.cws-widget .menu-item .open').on('click', function() {
		var triggeredList = jQuery(this).parent();

		triggeredList.toggleClass('active');
		triggeredList.children('.sub-menu').stop().slideToggle(300);
	});

	jQuery('.cws-widget li').has('.children').append('<span class="open"></span>');
	jQuery('.cws-widget li .open').on('click', function() {
		var triggeredList = jQuery(this).parent();

		triggeredList.toggleClass('active');
		triggeredList.children('.children').stop().slideToggle(300);
	});
}
function cws_show_sidebar(){
	setTimeout(function(){
		var wH = jQuery(window).height();
		var dH = jQuery(document).height();
		var el = jQuery('.sidebar_trigger');
		var show = jQuery('.sticky_footer').length != 0 ? dH - jQuery('.sticky_footer').height() : dH;

		if( (wH * 2) > dH ){
			el.addClass('active');
		} else {
			jQuery(window).scroll(function() {
				if( (wH + jQuery(this).scrollTop()) >= (show * 0.7) ){
					el.addClass('active');
				} else {
					el.removeClass('active');
				}
			});
		}

		jQuery(el).on('click', function() {
			jQuery('body').addClass('show_sidebar').addClass('active');
		});

		jQuery('.close_sidebar').on('click', function() {
			jQuery('body').removeClass('show_sidebar').removeClass('active');
		});
	}, 1);
}
function cws_click_overlay(){
	jQuery('.body-overlay').on('click', function() {
		jQuery('body').removeClass('active').removeClass('show_sidebar').removeClass('show_newsletter');

		// Site Search default
		jQuery('.site-search').slideUp(300);

		// Mini Cart defaults
		jQuery('.mini-cart').removeClass('active');

		// Custom sidebars defaults
		jQuery('.custom_sidebars_wrapper').removeClass('active');
		jQuery('.custom_sidebars_wrapper').find('aside').hide();

		// Mobile menu defaults
		jQuery('.site-header-mobile .menu-box').removeClass('active');
		setTimeout(function(){
			jQuery('.site-header-mobile .menu-box .menu').css('left', '0');
			jQuery('.site-header-mobile .close-menu').removeClass('back');
		}, 300);
	});
}
function cws_masonry(){
	if( !is_mobile() ){
		jQuery('.blog_grid .content_inner.masonry').masonry({
			itemSelector: '.blog_grid .content_inner.masonry .post',
			columnWidth: '.blog_grid .content_inner.masonry .post',
		});

		jQuery('.cws_gallery_images').each(function(i, el){
			if( jQuery(el).hasClass('masonry') ){
				jQuery(el).masonry({
					itemSelector: '.cws_gallery_image',
					columnWidth: '.cws_gallery_image',
				});
			}
		});
	}
}
function cws_carousel(){
	jQuery( '.cws_carousel_wrapper' ).each( function() {

		var this_is = jQuery(this);

		if( this_is.find('.cws_carousel > *').length <= this_is.data('columns') ){
			return true;
		}

		/* -----> Getting carousel attributes <-----*/	
		var slidesToShow = this_is.data('columns');
		var slidesToScroll = this_is.data('slides-to-scroll');
		var infinite = this_is.data('infinite') == 'on';
		var pagination = this_is.data('pagination') == 'on';
		var navigation = this_is.data('navigation') == 'on';
		var autoHeight = this_is.data('auto-height') == 'on';
		var draggable = this_is.data('draggable') == 'on';
		var autoplay = this_is.data('autoplay') == 'on';
		var autoplaySpeed = this_is.data('autoplay-speed');
		var pauseOnHover = this_is.data('pause-on-hover') == 'on';
		var vertical = this_is.data('vertical') == 'on';
		var verticalSwipe = this_is.data('vertical-swipe') == 'on';
		var tabletLandscape = this_is.data('tablet-landscape');
		var tabletPortrait = this_is.data('tablet-portrait');
		var mobile = this_is.data('mobile');
		var carousel = this_is.children('.cws_carousel');
		var rtl = jQuery('body').hasClass('rtl');

		if( carousel.length == 0 ){
			carousel = this_is.find('.products.cws_carousel'); //Need for woocommerce shortcodes 
		}
		var responsive = { responsive: [] }

		/* -----> Collect attributes in aruments object <-----*/	
		var args = {
			slidesToShow: slidesToShow,
			slidesToScroll: slidesToScroll,
			infinite: infinite,
			dots: pagination,
			arrows: navigation,
			adaptiveHeight: autoHeight,
			draggable: draggable,
			autoplay: autoplay,	
			autoplaySpeed: autoplaySpeed,
			pauseOnHover: pauseOnHover, 
			vertical: vertical,
			verticalSwiping: verticalSwipe,
			rtl: rtl,
			margin: 20,
		}

		/* -----> Responsive rules <----- */
		if( typeof tabletLandscape !== 'undefined' )
			responsive.responsive.push( cws_carousel_responsive_array(1200, tabletLandscape) );
		
		if( typeof tabletPortrait !== 'undefined' )
			responsive.responsive.push( cws_carousel_responsive_array(992, tabletPortrait) );

		if( typeof mobile !== 'undefined' ){
			responsive.responsive.push( cws_carousel_responsive_array(768, mobile) );
		} else {
			responsive.responsive.push( cws_carousel_responsive_array(768, 1) );
		}
		
		args = jQuery.extend({}, args, responsive);

		/* -----> Carousel init <-----*/	
		carousel.slick(args);
	});
}
function cws_carousel_responsive_array( res, cols ){
	var out = {
		breakpoint: res,
		settings: {
			slidesToShow: cols,
			slidesToScroll: 1,
		}
	};

	if( res == 768 ){
		out.settings['dots'] = true;
		out.settings['arrows'] = false;
		out.settings['adaptiveHeight'] = true;
	}

	return out;
}
function cws_custom_carousel(){
	jQuery( '.cws_custom_carousel' ).each( function(i, el){
		var this_is = jQuery(this);
		var columns = '3';
		var custom_columns = this_is.attr('class');
		var rtl = jQuery('body').hasClass('rtl');

		custom_columns = custom_columns.match(/columns-(.*[0-9])/);

		if( custom_columns.length ){
			columns = custom_columns[1];
		}


		this_is.slick({
			slidesToShow: columns,
			slidesToScroll: 1,
			draggable: true,
			dots: true,
			arrows: false,
			rtl: rtl,
			responsive: [
				{
					breakpoint: 768,
					settings: {
						slidesToShow: 1,
					}
				}
			]
		});
	});
}
function cws_cookies_notification(){
	var cookies_box = jQuery('.cws-cookies-notification');

	if( typeof Cookies.get('cws_cookies') == 'undefined' ){
		cookies_box.show();
	}

	cookies_box.find('.apply').on('click', function(e){
		e.preventDefault();

		cookies_box.addClass('disabled');
		Cookies.set( 'cws_cookies', 'true', { expires: 14 } );
	});
}
function cws_page_preloader(){
	setTimeout(function() {
		jQuery('.cws-blank-preloader').addClass('disabled');
	}, 400);
}
function cws_close_newsletter(){
	var form_wrapper = jQuery('.cws_newsletter_form_wrapper');
	var form = jQuery('.cws_newsletter_form');
	var control = form.find('.control-row input');
	
	if( typeof Cookies.get('disable_newsletter') == 'undefined' && jQuery('.cws_newsletter_form_wrapper').length != 0 ){
		setTimeout(function(){
			jQuery('body').addClass('active').addClass('show_newsletter');
		}, 5000);
	}

	control.on('click', function(){
		if( typeof Cookies.get('disable_newsletter') == 'undefined' ){
			Cookies.set('disable_newsletter', 'true', { expires: 14 });
		} else {
			Cookies.remove('disable_newsletter');
		}
	});

	jQuery('.close_newsletter').on('click', function(){
		jQuery('body').removeClass('active').removeClass('show_newsletter');
	});
}
function cws_magnific_popup_init(){
	if( !is_mobile() ){
		jQuery('.cws_gallery_images').each(function(i, el){
			if( jQuery(el).hasClass('magnific') ){
				jQuery(el).magnificPopup({
					delegate: '.cws_gallery_image',
					type: 'image',
					gallery: {
						enabled: true,
						navigateByImgClick: true,
						tCounter: ''
				    }
				});
			}
		});
	}
}
function cws_baner_hover(){
	if( not_desktop() ){

		jQuery('.cws_banner_module.style_1').on('click', function(e){
			if( !jQuery(this).hasClass('active') ) {
				e.preventDefault();
			}

			jQuery('.cws_banner_module.style_1').removeClass('active');				
			jQuery(this).addClass('active');
		});

	}
}
function cws_scroll_to_top(){
	jQuery(window).on('scroll', function() {
		if( jQuery(this).scrollTop() > 500 ){
			jQuery('.button-up').addClass('active');
		} else {
			jQuery('.button-up').removeClass('active');
		}
	});

	jQuery('.button-up').on('click', function() {
		jQuery('html, body').animate({
			scrollTop: 0
		}, 1000)
	});
}
function cws_wishlist_hidden_title(){
	jQuery('.wishlist_hidden_title').each(function(){
            var this_is = jQuery(this);
            var wishlist = this_is.next();

            this_is.appendTo(wishlist);
        });
}
function cws_custom_sidebars(){
	var sidebar_area = jQuery('.custom_sidebars_wrapper');

	jQuery('.custom_sidebar_trigger').on('click', function(e){
		e.preventDefault();

		var sidebar = jQuery(this).data('sidebar');
		sidebar_area.find('aside.'+sidebar).show();

		setTimeout(function(){
			jQuery('body').addClass('active');
			sidebar_area.addClass('active');
		}, 50);
	});

	sidebar_area.find('.close_custom_sidebar').on('click', function(){
		sidebar_area.find('aside').hide();
		sidebar_area.removeClass('active');
		jQuery('body').removeClass('active');
	});
}
function cws_sticky_menu(){
	if( is_mobile() ){
		var sticky = jQuery('.site-sticky.sticky-mobile');
		var menu = jQuery('.site-header-mobile');
	} else {
		var sticky = jQuery('.site-sticky:not(.sticky-mobile)').length != 0 ? jQuery('.site-sticky:not(.sticky-mobile)') : jQuery('.cws_sticky_template');
		var menu = jQuery('.site-header').length != 0 ? jQuery('.site-header') : jQuery('.cws_header_template');
	}
	
	if( sticky.length != 0 ){
		var startScroll = document.documentElement.scrollTop;
		var show = menu.height() * 2;

		if( startScroll > show ){
			sticky.addClass('active');
		}

		jQuery(window).scroll(function(){
			if( jQuery(this).scrollTop() > show ){
				sticky.addClass('active');
			} else {
				sticky.removeClass('active');
				sticky.find('.sub-menu').removeClass('active').slideUp(300);
			}
		});
	}
}
function cws_footer_on_bottom(){
	var footer = jQuery('.cws_footer_template, #site-footer');
	var bodyHeight = jQuery('#site').height() - footer.height();
	var windowHeight = jQuery(window).height();

	if( !footer.hasClass('sticky_footer') ){
		if( windowHeight - footer.height() > bodyHeight ){
			footer.addClass('bottom');
		} else {
			footer.removeClass('bottom');
		}
	}
}
function cws_fix_megamenu_pos(){
	if( !is_mobile() ){
		setTimeout(function(){
			jQuery('.menu-item-object-megamenu_item').each(function(i, el) {
				var offset = jQuery(this).offset().left;
				if( !not_desktop() ){
					offset = offset + 8;
				}
				jQuery(this).find('.sub-menu').css('margin-left', '-'+offset+'px');
			});
		}, 50);
	} else {
		jQuery('.menu-item-object-megamenu_item .sub-menu').css('margin-left', '0');
	}
}
function cws_sticky_footer(){
	var windowWidth = jQuery(window).width();
	var windowHeight = jQuery(window).height();
	var footerHeight = jQuery('.cws_footer_template, #site-footer').innerHeight();
	var bodyHeight = jQuery('#site').height();
	var footer = jQuery('.sticky_footer');
	var content = jQuery('.before_footer_shortcode').length != 0 ? jQuery('.before_footer_shortcode') : jQuery('.site-content');

	if( footer.length != 0 && windowWidth > 991 ){
		if( bodyHeight < windowHeight && windowHeight - bodyHeight < footerHeight ){
			footer.removeClass('sticky_footer');
			content.css('margin-bottom', '0');
		} else {
			content.css('margin-bottom', Math.round(footerHeight)+'px');

			jQuery(window).scroll(function(){
				if( jQuery(this).scrollTop() < 100 && footerHeight > windowHeight / 2 ){
					footer.css('opacity', '0');
				} else {
					footer.css('opacity', '1');
				}
			});
		}
	} else {
		footer.css('opacity', '1');
		content.css('margin-bottom', '0');
	}
}
function cws_presentation(){
	if( !not_desktop() ){
		jQuery('.cws_presentation_module').each(function(i, el){
			var height = jQuery(el).find('.presentation_tab').height();
			jQuery(el).css('padding-bottom', height+'px');
		});
	}

	jQuery('.presentation_trigger').on('click', function(){
		var this_is = jQuery(this);

		if( !this_is.hasClass('active') ){
			var currentTab = jQuery(this).data('tab');

			jQuery('.presentation_tab').removeClass('active');
			jQuery('.presentation_trigger').removeClass('active');

			jQuery('[data-tab="'+currentTab+'"]').addClass('active');

			setTimeout(function(){
	 			var currentHeight = jQuery('div[data-tab="'+currentTab+'"]').height();
				this_is.closest('.cws_presentation_module').css('padding-bottom', currentHeight+'px');
			}, 125);
		}
	});

	if( !not_desktop() ){
		jQuery('.presentation_image_wrapper').on('mouseover', function(){
			var image = jQuery(this).find('.presentation_img');
			var imageHeight = image.height();
			var thisHeight = jQuery(this).innerHeight();

			if( imageHeight > thisHeight ){
				var different = imageHeight - thisHeight;
				jQuery(image).css('transform', 'translateY(-'+different+'px)');
				jQuery(image).css('-webkit-transform', 'translateY(-'+different+'px)');
				jQuery(image).css('-webkit-transition', (different*4)+' linear');
				jQuery(image).css('transition', (different*4)+'ms linear');
			}
		});

		jQuery('.presentation_image_wrapper').on('mouseout', function(){
			jQuery(this).find('.presentation_img').css('transform', 'translateY(0px)');
			jQuery(this).find('.presentation_img').css('-webkit-transform', 'translateY(0px)');
		});
	}
}
function cws_fix_layout_paddings(){
	var content = jQuery('.main-content-inner-wrap').text().replace(/\s/g,'');
	if( content.length == 0 ){
		jQuery('#site-content').css('padding-top', '0');
	}
}
function cws_tips_touch(){
	if( not_desktop() ){
		jQuery('.cws_tip').on('click', function(e){
			if( !jQuery(this).hasClass('active') ){
				e.preventDefault();
			}

			jQuery('.cws_tip').removeClass('active');
			jQuery(this).addClass('active');
		});

		jQuery('body').on('click', function(e){
			if( jQuery(e.target).closest('.cws_tip').length === 0 ){
				jQuery('.cws_tip').removeClass('active');
			}
		});
	}
}

} ).call( this, jQuery )