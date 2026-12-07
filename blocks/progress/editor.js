( function ( wp ) {
	const el = wp.element.createElement;
	const { useBlockProps, InspectorControls } = wp.blockEditor;
	const { PanelBody, TextControl, RangeControl, ToggleControl, Button } = wp.components;
	const { __ } = wp.i18n;

	wp.blocks.registerBlockType( 'blockkit/progress', {
		edit: function ( props ) {
			const { attributes, setAttributes } = props;
			const items = attributes.items || [];
			const blockProps = useBlockProps( { className: 'blockkit-progress' } );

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
						{ title: __( 'Display', 'blockkit' ) },
						el( ToggleControl, {
							label: __( 'Show percentages', 'blockkit' ),
							checked: !! attributes.showValues,
							onChange: function ( showValues ) {
								setAttributes( { showValues: showValues } );
							},
						} )
					)
				),
				el(
					'div',
					blockProps,
					items.map( function ( item, index ) {
						const percent = Math.max( 0, Math.min( 100, parseInt( item.percent, 10 ) || 0 ) );
						return el(
							'div',
							{ className: 'blockkit-progress__item blockkit-progress__item--editor', key: index },
							el( TextControl, {
								label: __( 'Label', 'blockkit' ),
								value: item.label || '',
								onChange: function ( value ) {
									update( index, 'label', value );
								},
							} ),
							el( RangeControl, {
								label: __( 'Percent', 'blockkit' ),
								value: percent,
								min: 0,
								max: 100,
								onChange: function ( value ) {
									update( index, 'percent', String( value ) );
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
								setAttributes( { items: items.concat( [ { label: '', percent: '50' } ] ) } );
							},
						},
						__( 'Add a bar', 'blockkit' )
					)
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
