( function ( wp ) {
	const el = wp.element.createElement;
	const { useBlockProps, InspectorControls } = wp.blockEditor;
	const { PanelBody, TextControl, TextareaControl, ToggleControl, Button } = wp.components;
	const { __ } = wp.i18n;

	wp.blocks.registerBlockType( 'blockkit/faq', {
		edit: function ( props ) {
			const { attributes, setAttributes } = props;
			const items = attributes.items || [];
			const blockProps = useBlockProps( { className: 'blockkit-faq' } );

			function update( index, key, value ) {
				setAttributes( {
					items: items.map( function ( item, i ) {
						if ( i !== index ) {
							return item;
						}
						const copy = Object.assign( {}, item );
						copy[ key ] = value;
						return copy;
					} ),
				} );
			}

			return el(
				wp.element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Structured data', 'blockkit' ) },
						el( ToggleControl, {
							label: __( 'Output FAQPage JSON-LD', 'blockkit' ),
							help: __( 'Generated from these questions when the page renders.', 'blockkit' ),
							checked: !! attributes.withSchema,
							onChange: function ( withSchema ) {
								setAttributes( { withSchema: withSchema } );
							},
						} )
					)
				),
				el(
					'div',
					blockProps,
					items.map( function ( item, index ) {
						return el(
							'div',
							{ className: 'blockkit-faq__item blockkit-faq__item--editor', key: index },
							el( TextControl, {
								label: __( 'Question', 'blockkit' ),
								value: item.question || '',
								onChange: function ( value ) {
									update( index, 'question', value );
								},
							} ),
							el( TextareaControl, {
								label: __( 'Answer', 'blockkit' ),
								value: item.answer || '',
								onChange: function ( value ) {
									update( index, 'answer', value );
								},
							} ),
							el(
								Button,
								{
									isDestructive: true,
									variant: 'tertiary',
									onClick: function () {
										setAttributes( {
											items: items.filter( function ( entry, i ) {
												return i !== index;
											} ),
										} );
									},
								},
								__( 'Remove', 'blockkit' )
							)
						);
					} ),
					el(
						Button,
						{
							variant: 'secondary',
							onClick: function () {
								setAttributes( { items: items.concat( [ { question: '', answer: '' } ] ) } );
							},
						},
						__( 'Add a question', 'blockkit' )
					)
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
