( function( jQuery ) {
	"use strict";

	function is_mobile_device(){
		if ( navigator.userAgent.match( /(Android|iPhone|iPod|iPad|Phone|DROID|webOS|BlackBerry|Windows Phone|ZuneWP7|IEMobile|Tablet|Kindle|Playbook|Nexus|Xoom|SM-N900T|GT-N7100|SAMSUNG-SGH-I717|SM-T330NU)/ ) ) {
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
	
	/* ===========> Set Compare Cookie <=========== */
	if( typeof Cookies.get('cws_compare') == 'undefined' ){
		Cookies.set( 'cws_compare', '', { expires: 31 } );
	}

	/* ===========> Variables Declaration <=========== */
	if( jQuery('body').hasClass('single') ){
		var default_price = jQuery('.entry-summary > .price').html();
	}
	var qv_nav_carousel;
	var qv_carousel;

	/* ===========> Scripts Init <=========== */
	window.addEventListener( "load", function() {
		cws_woo_default_scripts();
		cws_product_thumbnails_carousel();
		cws_attribute_change_image_init();
		cws_loop_thumbnail_custom_slider();
		cws_loop_image_hover();
		cws_trigger_mini_cart();
		cws_wishlist_availability_fix();
		cws_fix_compare_button_on_related();
		cws_smooth_review_link();
		cws_init_compare();
		cws_compare();
		if( !jQuery('body').hasClass('cws-swatches-remove')){
			cws_widget_filters();
		}
		cws_single_product_thumbs_arrows();
		/* ----> Ajax <---- */
		cws_quick_view();
		cws_open_compare();
		cws_ajax_loop_pagination();
		cws_filter_products();
		cws_fix_sticky_product();
		cws_fix_horizontal_thumbs_arrows();
	});

	jQuery(window).resize( function (){
		cws_trigger_mini_cart();
		cws_fix_horizontal_thumbs_arrows();
	});

	/* ===========> Scripts Declaration <=========== */
	function cws_woo_default_scripts(){
		setTimeout(function() {
			cws_woocommerce_variable();
			cws_ajax_add_to_cart();
		}, 100);

		jQuery('.variations select[name^="attribute"]').on('change', function(){
			cws_changle_slide_to_selected_img();
			cws_reset_button( jQuery(this) );
			cws_change_sale( jQuery(this).closest('.product') );

			setTimeout(function() {
				cws_woocommerce_variable();
			}, 1);

			if( !jQuery('body').hasClass('single') ){
				cws_change_price_on_loop( jQuery(this).closest('li.product') );
			}
		});
	}
	function cws_woo_ajax_scripts(){
		cws_quick_view_init_sliders();
		cws_quick_view_change_image();
		cws_close_modal();

		setTimeout(function() {
			cws_woocommerce_variable();
			cws_ajax_add_to_cart();
		}, 100);

		jQuery('.variations select[name^="attribute"]').on('change', function(){
			cws_reset_button( jQuery(this) );

			setTimeout(function(){
				cws_woocommerce_variable();
				cws_quick_view_change_image();
			}, 1);
		});
	}
	function cws_woocommerce_variable(){
		if( !jQuery('body').hasClass('cws-swatches-remove')){
			// Change Price, Availability and Description
			if( jQuery('body').hasClass('single') || jQuery('.cws_woo_modal').hasClass('active') ){
				var variation_availability = jQuery('.entry-summary .woocommerce-variation-availability .stock').text();
				var variation_price = jQuery('.entry-summary .woocommerce-variation-price .price').html();
				var variation_description = jQuery('.entry-summary .woocommerce-variation-description').html();

				if( typeof variation_price != 'undefined' && variation_price != '' ){
					jQuery('.entry-summary > .price').addClass('custom');
					jQuery('.entry-summary > .price').html(variation_price);
				}
				if( typeof variation_description != 'undefined' && variation_description != '' ){
					jQuery('.entry-summary .variant_description_wrapper').html(variation_description);
				} else {
					jQuery('.entry-summary .variant_description_wrapper').html('');
				}
				if( typeof variation_availability != 'undefined' && variation_availability != '' ){
					jQuery('.entry-summary .availability_wrapper .availability.custom').text(variation_availability);
					jQuery('.entry-summary .availability_wrapper').show();
				}

				if( jQuery('.entry-summary .single_add_to_cart_button').hasClass('wc-variation-selection-needed') ){
					jQuery('.entry-summary > .price').html(default_price);

					jQuery('.entry-summary .variant_description_wrapper').empty();

					jQuery('.entry-summary .availability_wrapper .availability.custom').empty();
					jQuery('.entry-summary .availability_wrapper').hide();
				}
			}

			// Change SKU
			var changed_sku = jQuery('.product_meta').find('.sku').html();
			jQuery('.sku.custom').html(changed_sku);

			// Remove previous variations wrapper
			jQuery('.cws_variables_wrapper').remove();

			// Create custom variations wrapper
			jQuery('.variations select[name^="attribute"]').each(function(i, el){
				var el_id = jQuery(el).attr('id');
				var is_color = false;

				if( el_id !== undefined ){
					if( (el_id.indexOf('color') + 1) != '0' ){
						is_color = true;
					}				
				}

				jQuery(el).closest('tr').append('<ul data-select="'+el_id+'" class="cws_variables_wrapper'+ (is_color ? ' color' : '') +'"></ul>');
			});

			// Create custom variations options
			jQuery('.variations select[name^="attribute"] option').each(function(i, el){
				var val = jQuery(el).attr('value');
				var text = jQuery(el).text();

				if( val != '' ){
					jQuery(el).closest('tr').find('.cws_variables_wrapper').append('<li data-value="'+val+'">'+text+'</li>');
				}
			});
			
			jQuery('.cws_variables_wrapper li').each(function(i, el){
				var select_value = jQuery(el).closest('tr').find('select[name^="attribute"]').val();
				
				// Active to default value
				if( jQuery(el).data('value') == select_value ){
					jQuery(el).addClass('active');
				}

				// Set HTML5 color
				if( jQuery(el).parent().hasClass('color') ){
					var el_color = jQuery(el).data('value');

					// check if hex color provided
					var isHex = /^([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/i.test(el_color); 
					if (isHex){
						jQuery(el).css('background-color', '#'+el_color);
					} else {
						jQuery(el).css('background-color', el_color);
					}
				}
			});

			// Main script
			jQuery('.cws_variables_wrapper li').on('click', function(){
				// Disable cws_loop_image_hover() script
				jQuery(this).closest('.product').find('.woocommerce-LoopProduct-link').off('mouseover');
				jQuery(this).closest('.product').find('.woocommerce-LoopProduct-link').off('mouseout');

				var trigger = jQuery(this).parent().data('select');
				var value = jQuery(this).data('value');

				jQuery(this).closest('ul').find('li').removeClass('active');
				jQuery(this).addClass('active');

				jQuery(this).closest('.product').find('.variations select#'+trigger).val(value);
				jQuery(this).closest('.product').find('.variations select#'+trigger).change();
			});
		}
		
	}
	function cws_change_price_on_loop( product ){
		setTimeout(function() {
			// Change price on loop
			var variation_price = product.find('.woocommerce-variation-price .price').html();
			if( typeof variation_price != 'undefined' ){
				product.find('.product_content_wrapper > .price').html(variation_price);
			}
		}, 1);
	}
	function cws_product_thumbnails_carousel(){
		var count = 0;
		var slider = false;
		var show = jQuery('.woocommerce-product-gallery').data('show');
		var vertical = jQuery('.woocommerce-product-gallery').data('vertical');
		if( show == 'all' ) show = 999;

		if( vertical == 'active' && !not_desktop() ){
			// Carousel init

			jQuery('.woocommerce-product-gallery .flex-control-thumbs li').each(function(i, el) {
				if( !slider ) count++;

				if( count > show ){
					jQuery('.woocommerce-product-gallery .flex-control-thumbs').slick({
						slidesToShow: show,
						slidesToScroll: 1,
						infinite: false,
						arrows: true,
						vertical: true,
						verticalSwiping: true
					});

					slider = true;
					count = 0;
				}
			});
		}
	}
	function cws_changle_slide_to_selected_img(){
		setTimeout(function() {
			if( jQuery('.flex-control-thumbs').hasClass('slick-slider') ){
				var active_index = jQuery('.woocommerce-product-gallery .flex-active').parent().data('slick-index');
				jQuery('.woocommerce-product-gallery .flex-control-thumbs').slick('slickGoTo', active_index);
			}
		},1);
	}
	function cws_attribute_change_image_init(){
		jQuery('.variations select[name^="attribute"]').on('change', function(){
			setTimeout(function() {
				cws_attribute_change_image();
			}, 1);
		});
	}
	function cws_attribute_change_image(){
		jQuery('ul.products .cws_variables_wrapper li').on('click', function() {
			var trigger = jQuery(this);
			var data_variations = trigger.closest('.product').find('.variations_form.cart').data('product_variations');
			var current_variant = trigger.closest('.product').find('.woocommerce-variation-add-to-cart .variation_id').val();

			data_variations = Object.entries(data_variations);

			jQuery(data_variations).each(function(key, value){
				if( current_variant == value[1]['variation_id'] ){
					trigger.closest('.product').find('.attachment-woocommerce_thumbnail').attr('src', value[1]['image']['thumb_src']);
					trigger.closest('.product').find('.attachment-woocommerce_thumbnail').removeAttr('srcset');
				}
			});
		});
	}
	function cws_loop_thumbnail_custom_slider(){
		jQuery('.cws_loop_image_buttons span').off();
		jQuery('.cws_loop_image_buttons span').on('click', function(e) {
			e.preventDefault();

			var trigger = jQuery(this);
			var direction = trigger.attr('class');
			var current_img = trigger.closest('.product').find('.woocommerce-LoopProduct-link img').attr('src');
			var gallery = trigger.closest('.product').find('.variations_form.cart').data('product_variations');
			var incoming_atts = [];
			var incoming_img = 0;
			var checker = 0;
			var secondChecker = true;

			// Disable cws_loop_image_hover() script
			trigger.closest('.product').find('.woocommerce-LoopProduct-link').off('mouseover');
			trigger.closest('.product').find('.woocommerce-LoopProduct-link').off('mouseout');

			gallery = Object.entries(gallery);

			var length = gallery.length - 1;

			jQuery(gallery).each(function(key, value){
				if( current_img == value[1]['image']['thumb_src'] ){
					checker = key;
					return false;
				}
			});

			for( var i=0; i<=length; i++ ){
				if( direction == 'prev' ){
					checker < length ? checker = checker + 1 : checker = 0;
				} else {
					checker >= 1 ? checker = checker - 1 : checker = length; 
				}

				if( gallery[checker][1]['image']['thumb_src'] != current_img ){

					incoming_img = gallery[checker][1]['image']['thumb_src'];
					incoming_atts = Object.entries(gallery[checker][1]['attributes']);

					jQuery(incoming_atts).each(function(key, value){
						if( value[1].length == 0 ){
							secondChecker = false;
						}
					});

					if( secondChecker == true ){
						break;
					}

					secondChecker = true;
				}
			}


			// Change product attributes after click
			jQuery(incoming_atts).each(function(key, value){
				trigger.closest('.product').find('select[data-attribute_name="'+value[0]+'"]').val(value[1]);
				trigger.closest('.product').find('select[data-attribute_name="'+value[0]+'"]').change();
			});

			// Change image after click
			trigger.closest('.product').find('.woocommerce-LoopProduct-link img').attr('src', incoming_img);
			trigger.closest('.product').find('.woocommerce-LoopProduct-link img').removeAttr('srcset');

		});
	}
	function cws_loop_image_hover(){
		jQuery('.woocommerce-LoopProduct-link').on('mouseover', function(){
			var trigger = jQuery(this);
			var hover_img = trigger.data('hover');

			if( hover_img && hover_img != '' ){
				trigger.find('img').attr('src', hover_img);
				trigger.find('img').removeAttr('srcset');
			}
		});

		jQuery('.woocommerce-LoopProduct-link').on('mouseout', function(){
			var trigger = jQuery(this);
			var default_img = trigger.data('default');

			if( default_img && default_img != '' ){
				trigger.find('img').attr('src', default_img);
			}
		});
	}
	function cws_reset_button( trigger ){
		trigger.closest('.product').find('.single_add_to_cart_button').removeClass('added');
	}
	function cws_trigger_mini_cart(){
		var cart = jQuery('.mini-cart');
		cart.off();

		if( cart.hasClass('sidebar-view') || jQuery(window).width() < 768 ){
			jQuery('.mini_cart_trigger').on('click', function(e){
				e.preventDefault();
				cart.addClass('active');
				jQuery('body').addClass('active');

				jQuery('.close_mini_cart').off();
				cws_close_mini_cart();
			});
		} else if ( cart.hasClass('popup-view') ){
			cart.on('mouseover', function(){
				jQuery(this).addClass('active');
			});

			cart.on('mouseleave', function(){
				jQuery(this).removeClass('active');
			});
		}

		jQuery(document.body).on('removed_from_cart', function(){
			jQuery('.close_mini_cart').off();
			cws_close_mini_cart();
		});
	}
	function cws_close_mini_cart(){
		jQuery('.close_mini_cart').on('click', function(){
			jQuery('.mini-cart').removeClass('active');
			jQuery('body').removeClass('active');
		});
	}
	function cws_wishlist_availability_fix(){
		if( jQuery('.tinv-wishlist').length != '0' ){

			jQuery('td.product-stock').each(function(key, value){
				var text = jQuery(value).find('p span:last-child').html();

				text = text.replace('AVAILABILITY: &lt;span&gt;', '');
				text = text.replace('&lt;/span&gt;', '');

				if( text != '' ){
					jQuery(value).find('p span:first-child').remove();
					jQuery(value).find('p span:last-child').html(text);
				} else {
					jQuery(value).find('p span:last-child').remove();
				}
			});
		}
	}
	function cws_close_modal(){
		jQuery('.cws_woo_modal_overlay, .cws_woo_modal .close_modal').on('click', function(){
			jQuery('.cws_woo_modal').removeClass('active');
			jQuery('body').css('overflow-y', 'visible');
		});

		jQuery(document).keyup(function(e){
            if( e.keyCode === 27 ){
				jQuery('.cws_woo_modal').removeClass('active');
				jQuery('body').css('overflow-y', 'visible');
            }
        });
	}
	function cws_change_sale( product ){
		setTimeout(function(){
			var sale_tag = product.find('.onsale');
			var sale_default = product.find('.onsale').data('default');

			if( product.find('.price del').length != '0' ){
				var regular = product.find('.price ins .amount').text().replace(',', '').match(/\d+/);
				var sale = product.find('.price del .amount').text().replace(',', '').match(/\d+/);

				var percent = 100 - (regular * 100 / sale);

				percent = Math.round(percent);
				percent = percent+'%';

				sale_tag.text(percent);
			} else {
				sale_tag.text(sale_default);
			}
		}, 2);
	}
	function cws_smooth_review_link(){
		jQuery('.woocommerce-review-link').on('click', function(e){
			e.preventDefault();

			document.querySelector(this.getAttribute('href')).scrollIntoView({
	            behavior: 'smooth'
	        });
		});
	}
	function cws_fix_sticky_product(){
		if( jQuery('.cws_sticky_template, .site-sticky').length != 0 && !window.innerWidth < 768 ){
			var stickyH = jQuery('.cws_sticky_template, .site-sticky').height();
			stickyH = stickyH + 10;
			jQuery('.woocommerce.single .content-area .site-main > .type-product .woocommerce-product-gallery, .woocommerce.single .content-area .site-main > .type-product .summary').css('top', stickyH+'px');	
		}
	}
	function cws_widget_filters(){
		jQuery('ul.woocommerce-widget-layered-nav-list').each(function(i, el){
			var filterBy = jQuery(el).find('.woocommerce-widget-layered-nav-list__item:not(.chosen) > a').one().attr('href');

			if( typeof filterBy != 'undefined' ){
				cws_widget_filter_helper( filterBy, jQuery(el) );
			} else {
				var filteredOne = jQuery(el).find('.woocommerce-widget-layered-nav-list__item > a').one().attr('href');
				cws_widget_filter_helper( filteredOne, jQuery(el) );
			}
		});
	}
	function cws_widget_filter_helper( filter, el ){
		filter = filter.match(/filter_(.*?=)/g);
		if(filter == null){
			filter = window.location.href;
			filter = filter.match(/filter_(.*?=)/g);
		}
		var lastMatch = filter.length;
		filter = jQuery(filter).last()[0];

		filter = filter.slice(0, -1);

		if( filter == 'filter_color' ){
			jQuery(el).find('.woocommerce-widget-layered-nav-list__item > a').each(function(k, v){

				var color = jQuery(v).html().toLowerCase();
				if(color !== null){
					var isHex = /^([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/i.test(color); 
					// check if hex color provided
					if (isHex){
						jQuery(v).parent().css('background-color', '#'+color);
					} else {
						jQuery(v).parent().css('background-color', color);
					}					
				}
			});
		}
		jQuery(el).closest('.cws-widget').addClass(filter);
	}
	function cws_single_product_thumbs_arrows(){
		setTimeout(function(){
			var element = jQuery('.type-product .woocommerce-product-gallery');
			var gallery = element.find('.flex-control-nav');
			var image = element.find('.flex-viewport, .quick-view-gallery');

			if( gallery.length > 0 && !not_desktop() && element.hasClass('layout-vertical_thumbs') ){
				if( gallery.innerHeight() < image.innerHeight() ){
					var difference = image.innerHeight() - gallery.innerHeight();
					// 13/33 padding bottom for product thumbnails gallery
					difference = image.hasClass('quick-view-gallery') ? difference + 33 : difference + 13;

					gallery.addClass('independent_arrows');
					gallery.css('padding-bottom', difference+'px' );
				}
			}
		}, 100);
	}
	function cws_fix_horizontal_thumbs_arrows(){
		if( jQuery('.layout-horizontal_thumbs').length > 0 ){
			var thumbsH = jQuery('.flex-control-nav').height();
			jQuery('.flex-direction-nav li').css('top', 'calc(50% - '+(thumbsH / 2)+'px)');
		}
	}

	/* ===========> Ajax Quick-View Declaration <=========== */
	function cws_quick_view(){
		var modal = jQuery('.cws_woo_modal.quick-view');

		jQuery('.cws_quick_view').off();
		jQuery('.cws_quick_view').on('click', function(){
			var ajax_product = jQuery(this).closest('.product').attr('class');
			ajax_product = ajax_product.match(/post-(.*[0-9])/)[1];

			jQuery.ajax({
				url: cws_ajaxurl,
				type: 'POST',
				dataType: 'html',
				data: {
					action: 'cws_quick_view',
					ajax_product: ajax_product
				},
				beforeSend: function( data ){
					jQuery('.ajax_preloader.body_loader').addClass('active');
				},
				success: function( data ){
		        	modal.find('.cws_woo_modal_content').html(data);
		        	if( !jQuery('body').hasClass('cws-swatches-remove')){
						var form_variation = modal.find('.variations_form');
					}

		        	setTimeout(function(){
		        		if( !jQuery('body').hasClass('cws-swatches-remove')){
							form_variation.each( function() {
								jQuery( this ).wc_variation_form();
							});
						}
						
						cws_woo_ajax_scripts();
						cws_compare();
						cws_single_product_thumbs_arrows();

						setTimeout(function(){
							jQuery('.ajax_preloader.body_loader').removeClass('active');
							if( !not_desktop() ){
								jQuery('body').css('overflow-y', 'hidden');
							}
							modal.addClass('active');
						}, 150);

		        	}, 100);
		        },
		        complete: function( data ){
		        	cws_quick_view_compare_button();
		        }
			});

			return false;
		});
	}
	function cws_quick_view_init_sliders(){
		// Define carousels
		qv_nav_carousel = jQuery('.cws_woo_modal.quick-view .quick-view-gallery-thumbs');
		qv_carousel = jQuery('.cws_woo_modal.quick-view .quick-view-gallery');

		var count = jQuery('.cws_woo_modal.quick-view .quick-view-gallery-thumbs > img').length;
		var show = qv_nav_carousel.data('show') - 2;
		var slidesToShow = count <= show ? count : show;
		var centerMode = count <= show ? false : true;
		var rtl = jQuery('body').hasClass('rtl');

		if( show == 'all' ) show = 999;

		if( count >= 2 ){
			qv_carousel.slick({
				slidesToShow: 1,
				slidesToScroll: 1,
				arrows: true,
				dots: false,
				fade: true,
				asNavFor: qv_nav_carousel,
				rtl: rtl
			});

			qv_nav_carousel.slick({
				slidesToShow: slidesToShow,
				slidesToScroll: 1,
				asNavFor: qv_carousel,
				arrows: true,
				vertical: true,
				verticalSwiping: true,
				centerMode: centerMode,
				focusOnSelect: true,
				infinite: true
			});
		}
	}
	function cws_quick_view_change_image(){
		// Create gallery & thumbnails
		if( jQuery('.cws_woo_modal.quick-view .product').hasClass('product-type-variable') ){
			var data = jQuery('.cws_woo_modal.quick-view .variations_form.cart').data('product_variations');
			var variation = jQuery('.cws_woo_modal.quick-view .variation_id').val();

			if( variation.length > 0 && variation != '0' ){
				data = Object.entries(data);

				jQuery(data).each(function(key, value){
					if( value[1]['variation_id'] == variation ){
						var current_img = value[1]['image']['full_src'];

						jQuery('.cws_woo_modal.quick-view .quick-view-gallery img').each(function(key, value){
							if( current_img == jQuery(value).attr('src') ){
								qv_carousel.slick('slickGoTo', jQuery(value).data('slick-index'));
							}
						});
					}
				});
			}
		}
	}

	/* ===========> Ajax Compare Declaration <=========== */
	function cws_update_cookie( name, value ){
		Cookies.remove(name);
		Cookies.set(name, value, { expires: 31 });
	}
	function cws_init_compare(){
		var compared = Cookies.get('cws_compare').split(',');
		var counter = 0;

		for ( var i = 0; i < compared.length; i++ ){
			jQuery('li.product.post-'+compared[i]).find('.cws_add_to_compare').addClass('compared');
			counter = compared != '' ? counter + 1 : 0;
		}

		counter != 0 ? jQuery('.cws_compare_count').text(counter) : jQuery('.cws_compare_count').text('0');
	}
	function cws_compare(){
		jQuery('.cws_add_to_compare').off();
		jQuery('.cws_add_to_compare').on('click', function(e){
			e.preventDefault();

			var this_is = jQuery(this);

			var compare_product = this_is.closest('.product').attr('class').match(/post-(\S[0-9]*)/)[1];
			var compared = Cookies.get('cws_compare');
			var compare_icon = jQuery('.site-header .cws_compare_count, .cws_header_template .cws_compare_count')[0];
			var compare_count = jQuery(compare_icon).text() != '' ? parseInt(jQuery(compare_icon).text()) : 0;
			var new_compare = '';

			if( compared == '' ){
				// Add first product to compare
				cws_update_cookie( 'cws_compare', compare_product );
				this_is.addClass('compared');
				compare_count++;
			} else {
				// Remove product from compare
				if( compared.indexOf(compare_product) + 1 != '0' ){
					var each_compared = compared.split(',');
					for ( var i = 0; i < each_compared.length; i++ ){
						if( each_compared[i] != compare_product ){
							new_compare += each_compared[i] + ',';
						}
					}
					new_compare = new_compare.substring(0, new_compare.length - 1);
					this_is.removeClass('compared');
					compare_count --;
				// Add product to compare
				} else {
					new_compare = compared + ',' + compare_product;
					this_is.addClass('compared');
					compare_count++;
				}
				cws_update_cookie( 'cws_compare', new_compare );
			}

			compare_count = compare_count == '0' ? '' : compare_count;
			jQuery('.cws_compare_count').text(compare_count);
		});
	}
	function cws_open_compare(){
		var modal = jQuery('.cws_woo_modal.compare');

		jQuery('.cws_compare_trigger').off();
		jQuery('.cws_compare_trigger').on('click', function(){
			jQuery.ajax({
				url: cws_ajaxurl,
				type: 'POST',
				dataType: 'html',
				data: {
					action: 'cws_compare',
					compare_products: Cookies.get('cws_compare')
				},
				beforeSend: function( xhr ){
					jQuery('.cws_compare_trigger').addClass('loading');
				},
				success: function( data ){
					modal.find('.cws_woo_modal_content').html(data);

					jQuery('.cws_woo_modal.compare').addClass('active');
					jQuery('.cws_compare_trigger').removeClass('loading');
					if( !not_desktop() ){
						jQuery('body').css('overflow-y', 'hidden');
					}

					cws_remove_compare_product(modal);
					cws_remove_all_compare(modal)
					cws_close_modal();
				}
			});
		});
	}
	function cws_remove_compare_product( modal ){
		jQuery('.cws_remove_compare_product').off();
		jQuery('.cws_remove_compare_product').on('click', function(){
			var compared = Cookies.get('cws_compare');
			var removed = jQuery(this).data('id');
			var each_compared = compared.split(',');
			var compare_products = '';

			for ( var i = 0; i < each_compared.length; i++ ){
				if( each_compared[i] != removed ){
					compare_products += each_compared[i] + ',';
				}
			}

			compare_products = compare_products.substring(0, compare_products.length - 1);
			cws_update_cookie( 'cws_compare', compare_products );

			jQuery.ajax({
				url: cws_ajaxurl,
				type: 'POST',
				dataType: 'html',
				data: {
					action: 'cws_compare',
					compare_products: compare_products
				},
				beforeSend: function( xhr ){
					jQuery('.modal_loader').addClass('active');
				},
				success: function( data ){
					modal.find('.cws_woo_modal_content').html(data);

					jQuery('.modal_loader').removeClass('active');
					jQuery('li.product.post-'+removed).find('.cws_add_to_compare').removeClass('compared');
					jQuery('.cws_compare_count').text(i-1);

					cws_remove_compare_product( modal );
					cws_remove_all_compare(modal);
					cws_close_modal();
				}
			});
		});
	}
	function cws_remove_all_compare( modal ){
		jQuery('.cws_compare_remove_all').off();
		jQuery('.cws_compare_remove_all').on('click', function(){
			var compare_products = '';

			cws_update_cookie( 'cws_compare', '' );

			jQuery.ajax({
				url: cws_ajaxurl,
				type: 'POST',
				dataType: 'html',
				data: {
					action: 'cws_compare',
					compare_products: compare_products
				},
				beforeSend: function( xhr ){
					jQuery('.modal_loader').addClass('active');
				},
				success: function( data ){
					modal.find('.cws_woo_modal_content').html(data);

					jQuery('.modal_loader').removeClass('active');
					jQuery('.cws_add_to_compare').removeClass('compared');
					jQuery('.cws_compare_count').text('');

					cws_close_modal();
				}
			});
		});
	}
	function cws_fix_compare_button_on_related(){
		jQuery('.related.products, .upsells.products').find('.cws_add_to_compare').replaceWith('<i class="cws_add_to_compare"><span class="cws_icon_preloader"></span></i>');
	}
	function cws_quick_view_compare_button(){
		var compared = Cookies.get('cws_compare').split(',');
		var product = jQuery('.cws_woo_modal_content div.type-product').attr('id').match(/product-(.*[0-9])/)[1];

		for ( var i = 0; i < compared.length; i++ ){
			if( compared[i] == product ){
				jQuery('.cws_woo_modal_content').find('.cws_add_to_compare').addClass('compared');
			}
		}
	}

	/* ===========> Ajax Add-To-Cart Declaration <=========== */
	function cws_ajax_add_to_cart(){

		if( (typeof wc_add_to_cart_params != 'undefined') && (wc_add_to_cart_params.cart_redirect_after_add == 'no') ){
		
			jQuery('.single_add_to_cart_button').off();
			jQuery('.single_add_to_cart_button').on('click', function(e){
				e.preventDefault();

				var button = jQuery(this);
				var form = button.closest('form.cart');
				var product_id = form.find('input[name=add-to-cart]').val() || button.val() || form.find('.variation_id').val();

				if( !product_id ) 
					return;
				if( button.is('.disabled') ) 
					return;

				var data = {
					action: 'cws_ajax_add_to_cart',
					'add-to-cart': product_id,
				};

				form.serializeArray().forEach(function(element){
					data[element.name] = element.value;
				});

				jQuery(document.body).trigger('adding_to_cart', [button, data]);

				jQuery.ajax({
					type: 'POST',
					'url': wc_add_to_cart_params.ajax_url,
					data: data,
					beforeSend: function( response ){
						button.removeClass('added').addClass('loading');
					},
					complete: function( response ){
						button.addClass('added').removeClass('loading');
					},
					success: function( response ){
						if( response.error & response.product_url ){
							window.location = response.product_url;
							return;
						} else {
							jQuery(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash, button]);
						}
					}
				});

				return false;
			});
		}
	}

	/* ===========> Ajax Filter Products <=========== */
	function cws_filter_products(){
		jQuery('.cws_filter_products_wrapper').each(function(i, el){

			jQuery(el).find('.cws_filter_product').on('click', function(){

				var this_is = jQuery(this);
				var category = this_is.data('category');
				var columns = this_is.data('columns');
				var quantity = this_is.data('quantity');
				var orderby = this_is.data('orderby');
				var order = this_is.data('order');

				jQuery.ajax({
					url: cws_ajaxurl,
					type: 'POST',
					dataType: 'html',
					data: {
						action: 'cws_filter_products',
						category: category,
						columns: columns,
						quantity: quantity,
						orderby: orderby,
						order: order
					},
					beforeSend: function( xhr ){
						jQuery(el).parent().find('.ajax_preloader').addClass('active');
						jQuery(el).addClass('loading');

						jQuery(el).find('.cws_filter_product').removeClass('active');
						this_is.addClass('active');
					},
					success: function( data ){
						jQuery(el).parent().find('.ajax_container').html(data);

						cws_ajax_reinit_scripts();

						setTimeout(function(){
							jQuery(el).removeClass('loading');
						}, 100);

						setTimeout(function(){
							jQuery(el).parent().find('.ajax_preloader').removeClass('active');
						}, 200);
					}
				});
			});

		});
	}

	/* ===========> Ajax Pagination <=========== */
	function cws_ajax_reinit_scripts(){
		// Reinit scripts
		jQuery('ul.products .cws_variables_wrapper li').unbind();
		jQuery.getScript("/wp-content/plugins/woocommerce/assets/js/frontend/add-to-cart-variation.min.js");

		cws_quick_view();
		cws_compare();

		setTimeout(function() {
			cws_woocommerce_variable();
			cws_ajax_add_to_cart();
			cws_loop_image_hover();
			cws_loop_thumbnail_custom_slider();

			jQuery('.variations select[name^="attribute"]').on('change', function(){
				cws_changle_slide_to_selected_img();
				cws_reset_button( jQuery(this) );
				cws_change_sale( jQuery(this).closest('.product') );

				setTimeout(function() {
					cws_woocommerce_variable();
				}, 1);

				setTimeout(function() {
					cws_attribute_change_image();
				}, 2);

				if( !jQuery('body').hasClass('single') ){
					cws_change_price_on_loop( jQuery(this).closest('li.product') );
				}
			});

		}, 200);
	}
	function cws_ajax_loop_pagination(){
		var button = jQuery('.woocommerce-pagination .cws_load_more');
		var can_be_loaded = true;

		if( button.data('pagination') == 'click' ){

			button.on('click', function(e){
				e.preventDefault();

				jQuery.ajax({
					url: cws_ajaxurl,
					type: 'POST',
					data: {
						action: 'cws_woo_load_more',
						query: woo_script_load_more_params.posts,
						page: woo_script_load_more_params.current_page
					},
					beforeSend: function( xhr ){
						button.addClass('active');
					},
					success: function( data ){
						if( data ){
							button.removeClass('active');
							jQuery('ul.products').append(data);

							woo_script_load_more_params.current_page++;

							cws_ajax_reinit_scripts();

							if( woo_script_load_more_params.current_page == woo_script_load_more_params.max_page ){
								button.remove();
							}
						} else {
							button.remove();
						}
					}
				});
			});

		} else if( button.data('pagination') == 'scroll' ){

			jQuery(window).scroll(function(){
				var window_end = jQuery(this).scrollTop() + jQuery(window).height();
				var products_end = jQuery('ul.products').offset().top + jQuery('ul.products').height();

				if( window_end >= products_end && can_be_loaded ){

					jQuery.ajax({
						url: cws_ajaxurl,
						type: 'POST',
						data: {
							action: 'cws_woo_load_more',
							query: woo_script_load_more_params.posts,
							page: woo_script_load_more_params.current_page
						},
						beforeSend: function( xhr ){
							can_be_loaded = false;
							button.addClass('active');
						},
						success: function( data ){
							if( data ){
								jQuery('ul.products').append(data);

								woo_script_load_more_params.current_page++;

								can_be_loaded = true;

								cws_ajax_reinit_scripts();

								if( woo_script_load_more_params.current_page == woo_script_load_more_params.max_page ){
									button.remove();
								}
							} else {
								button.remove();
							}
						}
					});

				}
			});
		}
	}

} ).call( this, jQuery )