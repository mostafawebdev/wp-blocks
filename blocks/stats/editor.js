( function ( wp ) {
	const el = wp.element.createElement;
	const { useBlockProps, InspectorControls } = wp.blockEditor;
	const { PanelBody, RangeControl, TextControl, Button } = wp.components;
	const { __ } = wp.i18n;

	wp.blocks.registerBlockType( 'blockkit/stats', {
		edit: function ( props ) {
			const { attributes, setAttributes } = props;
			const items = attributes.items || [];
			const blockProps = useBlockProps( {
				className: 'blockkit-stats blockkit-stats--cols-' + attributes.columns,
			} );

			function update( index, key, value ) {
				const next = items.map( function ( item, i ) {
					if ( i !== index ) {
						return item;
					}
					const copy = Object.assign( {}, item );
					copy[ key ] = value;
					return copy;
				} );
				setAttributes( { items: next } );
			}

			function remove( index ) {
				setAttributes( {
					items: items.filter( function ( item, i ) {
						return i !== index;
					} ),
				} );
			}

			function add() {
				setAttributes( { items: items.concat( [ { value: '', label: '' } ] ) } );
			}

			return el(
				wp.element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Layout', 'blockkit' ) },
						el( RangeControl, {
							label: __( 'Columns', 'blockkit' ),
							value: attributes.columns,
							min: 2,
							max: 4,
							onChange: function ( columns ) {
								setAttributes( { columns: columns } );
							},
						} )
					)
				),
				el(
					'div',
					blockProps,
					el(
						'div',
						{ className: 'blockkit-stats__list blockkit-stats__list--editor' },
						items.map( function ( item, index ) {
							return el(
								'div',
								{ className: 'blockkit-stats__item blockkit-stats__item--editor', key: index },
								el( TextControl, {
									label: __( 'Figure', 'blockkit' ),
									value: item.value || '',
									onChange: function ( value ) {
										update( index, 'value', value );
									},
								} ),
								el( TextControl, {
									label: __( 'Label', 'blockkit' ),
									value: item.label || '',
									onChange: function ( value ) {
										update( index, 'label', value );
									},
								} ),
								el(
									Button,
									{
										isDestructive: true,
										variant: 'tertiary',
										onClick: function () {
											remove( index );
										},
									},
									__( 'Remove', 'blockkit' )
								)
							);
						} )
					),
					el(
						Button,
						{ variant: 'secondary', onClick: add },
						__( 'Add a figure', 'blockkit' )
					)
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
