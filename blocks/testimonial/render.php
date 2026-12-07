<?php
/**
 * Server render for blockkit/testimonial.
 *
 * The stars are built here, not in the editor, so the rating a visitor sees can
 * never drift from the attribute, and it carries an accessible label.
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Inner block content (unused).
 * @var WP_Block $block      Block instance.
 *
 * @package Blockkit
 */

use function Blockkit\clamp;

$quote  = isset( $attributes['quote'] ) ? (string) $attributes['quote'] : '';
$author = isset( $attributes['author'] ) ? (string) $attributes['author'] : '';
$role   = isset( $attributes['role'] ) ? (string) $attributes['role'] : '';
$rating = clamp( $attributes['rating'] ?? 0, 0, 5 );

$wrapper = get_block_wrapper_attributes( array( 'class' => 'blockkit-testimonial' ) );
?>
<figure <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $rating > 0 ) : ?>
		<div class="blockkit-testimonial__rating" role="img" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: star rating out of five. */ __( 'Rated %d out of 5', 'blockkit' ), $rating ) ); ?>">
			<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
				<span class="blockkit-testimonial__star<?php echo $i <= $rating ? ' is-filled' : ''; ?>" aria-hidden="true">&#9733;</span>
			<?php endfor; ?>
		</div>
	<?php endif; ?>

	<blockquote class="blockkit-testimonial__quote"><?php echo wp_kses_post( $quote ); ?></blockquote>

	<?php if ( '' !== trim( $author ) || '' !== trim( $role ) ) : ?>
		<figcaption class="blockkit-testimonial__byline">
			<?php if ( '' !== trim( $author ) ) : ?>
				<span class="blockkit-testimonial__author"><?php echo esc_html( $author ); ?></span>
			<?php endif; ?>
			<?php if ( '' !== trim( $role ) ) : ?>
				<span class="blockkit-testimonial__role"><?php echo esc_html( $role ); ?></span>
			<?php endif; ?>
		</figcaption>
	<?php endif; ?>
</figure>
