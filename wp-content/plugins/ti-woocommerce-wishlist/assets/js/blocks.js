// WooCommerce Blocks All Products

( function( wp ) {

	if ( ! wp || ( 'undefined' == typeof ( wp.element ) ) || 'undefined' == typeof ( wp.i18n ) ) {
		console.log( 'wp.element or wp.i18n not found - cannot load support for WooCommerce blocks' );
	}
	if ( 'undefined' == typeof ( window.React ) ) {
		console.log( 'No react, so we can\'t continue adding support for TI WooCOmmerce Wishlist to blocks.' );
		return;
	}

	var el = wp.element.createElement;
	var __ = wp.i18n.__;

	// The server sends the button markup as Store API product data: product.extensions.tinvwl.button.
	const TinvWLButton = ( props ) => {
		var data = props.product && props.product.extensions && props.product.extensions.tinvwl;
		if ( ! data || 'string' !== typeof data.button || ! data.button.match( /tinvwl-loop-button-wrapper/ ) ) {
			return null;
		}
		var btn = jQuery( '<div>' + data.button + '</div>' ).find( '.tinvwl-loop-button-wrapper' );
		if ( ! btn.length ) {
			return null;
		}
		return el( 'div', {
			dangerouslySetInnerHTML: {
				__html: btn.first().prop( 'outerHTML' )
			}
		});
	};

	const {registerBlockComponent} = wc.wcBlocksRegistry;
	const mainBlock = 'woocommerce/all-products';

	registerBlockComponent({
		main: mainBlock,
		blockName: 'tinvwl/add-to-wishlist',
		component: TinvWLButton,
		context: mainBlock
	});

}
( window.wp ) );
