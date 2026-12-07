( function ( wp ) {
	const el = wp.element.createElement;
	const { useBlockProps, RichText, InspectorControls } = wp.blockEditor;
	const { PanelBody, RangeControl, TextControl } = wp.components;
	const { __ } = wp.i18n;

	function stars( rating ) {
		const out = [];
		for ( let i = 1; i <= 5; i++ ) {
			out.push(
				el(
					'span',
					{
						key: i,
						className: 'blockkit-testimonial__star' + ( i <= rating ? ' is-filled' : '' ),
						'aria-hidden': 'true',
					},
					'\u2605'
				)
			);
		}
		return out;
	}

	wp.blocks.registerBlockType( 'blockkit/testimonial', {
		edit: function ( props ) {
			const { attributes, setAttributes } = props;
			const blockProps = useBlockProps( { className: 'blockkit-testimonial' } );

			return el(
				wp.element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Byline and rating', 'blockkit' ) },
						el( TextControl, {
							label: __( 'Role or company', 'blockkit' ),
							value: attributes.role,
							onChange: function ( role ) {
								setAttributes( { role: role } );
							},
						} ),
						el( RangeControl, {
							label: __( 'Stars', 'blockkit' ),
							value: attributes.rating,
							min: 0,
							max: 5,
							onChange: function ( rating ) {
								setAttributes( { rating: rating } );
							},
						} )
					)
				),
				el(
					'figure',
					blockProps,
					attributes.rating > 0
						? el( 'div', { className: 'blockkit-testimonial__rating' }, stars( attributes.rating ) )
						: null,
					el( RichText, {
						tagName: 'blockquote',
						className: 'blockkit-testimonial__quote',
						value: attributes.quote,
						placeholder: __( 'What did they say?', 'blockkit' ),
						onChange: function ( quote ) {
							setAttributes( { quote: quote } );
						},
					} ),
					el(
						'figcaption',
						{ className: 'blockkit-testimonial__byline' },
						el( RichText, {
							tagName: 'span',
							className: 'blockkit-testimonial__author',
							value: attributes.author,
							placeholder: __( 'Name', 'blockkit' ),
							onChange: function ( author ) {
								setAttributes( { author: author } );
							},
						} ),
						attributes.role
							? el( 'span', { className: 'blockkit-testimonial__role' }, attributes.role )
							: null
					)
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
