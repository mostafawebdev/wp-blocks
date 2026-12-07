( function ( wp ) {
	const el = wp.element.createElement;
	const { useBlockProps, RichText, InspectorControls } = wp.blockEditor;
	const { PanelBody, SelectControl } = wp.components;
	const { __ } = wp.i18n;

	wp.blocks.registerBlockType( 'blockkit/callout', {
		edit: function ( props ) {
			const { attributes, setAttributes } = props;
			const blockProps = useBlockProps( {
				className: 'blockkit-callout blockkit-callout--' + attributes.tone,
			} );

			return el(
				wp.element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Tone', 'blockkit' ) },
						el( SelectControl, {
							label: __( 'Tone', 'blockkit' ),
							value: attributes.tone,
							options: [
								{ label: __( 'Information', 'blockkit' ), value: 'info' },
								{ label: __( 'Success', 'blockkit' ), value: 'success' },
								{ label: __( 'Warning', 'blockkit' ), value: 'warning' },
							],
							onChange: function ( tone ) {
								setAttributes( { tone: tone } );
							},
						} )
					)
				),
				el(
					'div',
					blockProps,
					el( 'span', { className: 'blockkit-callout__badge' }, attributes.tone ),
					el(
						'div',
						{ className: 'blockkit-callout__content' },
						el( RichText, {
							tagName: 'p',
							className: 'blockkit-callout__heading',
							value: attributes.heading,
							placeholder: __( 'Callout heading', 'blockkit' ),
							onChange: function ( heading ) {
								setAttributes( { heading: heading } );
							},
						} ),
						el( RichText, {
							tagName: 'div',
							className: 'blockkit-callout__body',
							value: attributes.body,
							placeholder: __( 'What should people know?', 'blockkit' ),
							onChange: function ( body ) {
								setAttributes( { body: body } );
							},
						} )
					)
				)
			);
		},
		// Dynamic block: the front end comes from render.php.
		save: function () {
			return null;
		},
	} );
} )( window.wp );
