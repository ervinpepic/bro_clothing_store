( function( wp ) {

	if ( ! wp || 'undefined' === typeof wp.blocks || 'undefined' === typeof wp.element ) {
		return;
	}

	var registerBlockType = wp.blocks.registerBlockType;
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var useBlockProps = wp.blockEditor && wp.blockEditor.useBlockProps ? wp.blockEditor.useBlockProps : function( props ) { return props || {}; };
	var settings = window.tinvwl_block_editor || window.tinvwl_add_to_wishlist || {};

	// Preview of the button; the real one is rendered by PHP for the product in the block context.
	var TinvWLButton = function( props ) {
		return el( 'div', { className: 'wp-block-button wc-block-components-product-button wc-block-button-tinvwl' },
			el( 'a', {
				'data-product_id': props.product.id,
				className: 'single-product button wp-block-button__link',
				title: __( 'Add to Wishlist', 'ti-woocommerce-wishlist' )
			},
			el( 'span', {}, __( 'Add to Wishlist', 'ti-woocommerce-wishlist' ) )
			) );
	};

	// Metadata (apiVersion 3, usesContext, parents) comes from assets/blocks/add-to-wishlist/block.json; the values here
	// are fallbacks for editors that did not receive the server definition.
	registerBlockType( 'tinvwl/add-to-wishlist', {
		apiVersion: 3,
		category: 'woocommerce-product-elements',
		keywords: [ __( 'WooCommerce', 'ti-woocommerce-wishlist' ) ],
		supports: {
			html: false
		},
		parent: [
			'woocommerce/all-products',
			'woocommerce/single-product',
			'core/post-template',
			'woocommerce/product-template'
		],
		usesContext: [ 'postId', 'postType' ],
		icon: el( 'img', {
			className: 'tinvwl-component-icon',
			src: ( settings.plugin_url || '' ) + 'assets/img/logo_heart.png',
			alt: ''
		}),
		title: __( 'Add to Wishlist', 'ti-woocommerce-wishlist' ),
		description: __( 'Display an add to wishlist button for the product.', 'ti-woocommerce-wishlist' ),
		edit: function( props ) {
			var postId = props.context && props.context.postId ? props.context.postId : 0;
			return el( 'div', useBlockProps(), el( TinvWLButton, { product: { id: postId } }) );
		}
	});

}( window.wp ) );
