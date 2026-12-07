<?php
/**
 * Server render for blockkit/progress.
 *
 * The percentage is clamped and rounded here, so a saved attribute of 140 or -3
 * still produces a valid bar and a truthful aria-valuenow.
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Inner block content (unused).
 * @var WP_Block $block      Block instance.
 *
 * @package Blockkit
 */

use function Blockkit\clamp;
use function Blockkit\rows;

$items = rows( $attributes['items'] ?? array(), array( 'label' => '', 'percent' => '0' ) );

if ( array() === $items ) {
	return;
}

$show_values = ! empty( $attributes['showValues'] );
$wrapper     = get_block_wrapper_attributes( array( 'class' => 'blockkit-progress' ) );
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php foreach ( $items as $item ) : ?>
		<?php $percent = clamp( $item['percent'], 0, 100 ); ?>
		<div class="blockkit-progress__item">
			<div class="blockkit-progress__head">
				<span class="blockkit-progress__label"><?php echo esc_html( $item['label'] ); ?></span>
				<?php if ( $show_values ) : ?>
					<span class="blockkit-progress__value"><?php echo esc_html( $percent . '%' ); ?></span>
				<?php endif; ?>
			</div>
			<div class="blockkit-progress__track" role="progressbar"
				aria-valuenow="<?php echo esc_attr( (string) $percent ); ?>"
				aria-valuemin="0" aria-valuemax="100"
				aria-label="<?php echo esc_attr( $item['label'] ); ?>">
				<span class="blockkit-progress__bar" style="width:<?php echo esc_attr( $percent . '%' ); ?>"></span>
			</div>
		</div>
	<?php endforeach; ?>
</div>
