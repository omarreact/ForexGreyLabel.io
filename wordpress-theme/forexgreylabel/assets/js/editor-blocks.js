/**
 * Editor side of the theme's two dynamic blocks. Plain JavaScript (no build step).
 * Both blocks are rendered by PHP; the editor shows the same output through ServerSideRender.
 */
( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var SelectControl = wp.components.SelectControl;
	var TextControl = wp.components.TextControl;
	var TextareaControl = wp.components.TextareaControl;
	var Disabled = wp.components.Disabled;
	var ServerSideRender = wp.serverSideRender;

	wp.blocks.registerBlockType( 'forexgreylabel/theme-toggle', {
		edit: function () {
			return el( 'div', useBlockProps(),
				el( Disabled, null, el( ServerSideRender, { block: 'forexgreylabel/theme-toggle' } ) )
			);
		},
		save: function () { return null; }
	} );

	wp.blocks.registerBlockType( 'forexgreylabel/form', {
		edit: function ( props ) {
			var a = props.attributes;
			var set = function ( key ) {
				return function ( value ) {
					var next = {};
					next[ key ] = value;
					props.setAttributes( next );
				};
			};
			return el( 'div', useBlockProps(),
				el( InspectorControls, null,
					el( PanelBody, { title: __( 'Form settings', 'forexgreylabel' ), initialOpen: true },
						el( SelectControl, {
							label: __( 'Form type', 'forexgreylabel' ),
							value: a.formType,
							options: [
								{ label: __( 'Quote or demo request', 'forexgreylabel' ), value: 'quote' },
								{ label: __( 'Contact message', 'forexgreylabel' ), value: 'contact' },
								{ label: __( 'Newsletter sign-up', 'forexgreylabel' ), value: 'subscribe' }
							],
							onChange: set( 'formType' ),
							__nextHasNoMarginBottom: true
						} ),
						el( TextControl, {
							label: __( 'Title', 'forexgreylabel' ),
							help: __( 'Leave empty for the default title.', 'forexgreylabel' ),
							value: a.title,
							onChange: set( 'title' ),
							__nextHasNoMarginBottom: true
						} ),
						el( TextControl, {
							label: __( 'Button text', 'forexgreylabel' ),
							value: a.submitLabel,
							onChange: set( 'submitLabel' ),
							__nextHasNoMarginBottom: true
						} ),
						el( TextareaControl, {
							label: __( 'Thank-you message', 'forexgreylabel' ),
							value: a.successMessage,
							onChange: set( 'successMessage' ),
							__nextHasNoMarginBottom: true
						} ),
						el( TextControl, {
							label: __( 'Send submissions to', 'forexgreylabel' ),
							help: __( 'Email address. Leave empty to use the site admin email.', 'forexgreylabel' ),
							type: 'email',
							value: a.recipient,
							onChange: set( 'recipient' ),
							__nextHasNoMarginBottom: true
						} )
					)
				),
				el( Disabled, null, el( ServerSideRender, { block: 'forexgreylabel/form', attributes: a } ) )
			);
		},
		save: function () { return null; }
	} );
}( window.wp ) );
