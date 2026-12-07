<?php
/**
 * Server render for blockkit/callout.
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Inner block content (unused).
 * @var WP_Block $block      Block instance.
 *
 * @package Blockkit
 */

use function Blockkit\one_of;

$tone    = one_of( $attributes['tone'] ?? 'info', array( 'info', 'success', 'warning' ), 'info' );
$heading = isset( $attributes['heading'] ) ? (string) $attributes['heading'] : '';
$body    = isset( $attributes['body'] ) ? (string) $attributes['body'] : '';

$labels = array(
	'info'    => __( 'Note', 'blockkit' ),
	'success' => __( 'Done', 'blockkit' ),
	'warning' => __( 'Careful', 'blockkit' ),
);

$wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'blockkit-callout blockkit-callout--' . $tone,
		'role'  => 'note',
	)
);
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by get_block_wrapper_attributes(). ?>>
	<span class="blockkit-callout__badge"><?php echo esc_html( $labels[ $tone ] ); ?></span>
	<div class="blockkit-callout__content">
		<?php if ( '' !== trim( $heading ) ) : ?>
			<p class="blockkit-callout__heading"><?php echo wp_kses_post( $heading ); ?></p>
		<?php endif; ?>
		<?php if ( '' !== trim( $body ) ) : ?>
			<div class="blockkit-callout__body"><?php echo wp_kses_post( $body ); ?></div>
		<?php endif; ?>
	</div>
</div>
