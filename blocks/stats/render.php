<?php
/**
 * Server render for blockkit/stats.
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Inner block content (unused).
 * @var WP_Block $block      Block instance.
 *
 * @package Blockkit
 */

use function Blockkit\clamp;
use function Blockkit\rows;

$items   = rows( $attributes['items'] ?? array(), array( 'value' => '', 'label' => '' ) );
$columns = clamp( $attributes['columns'] ?? 3, 2, 4 );

if ( array() === $items ) {
	return;
}

$wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'blockkit-stats blockkit-stats--cols-' . $columns,
	)
);
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<dl class="blockkit-stats__list">
		<?php foreach ( $items as $item ) : ?>
			<div class="blockkit-stats__item">
				<dt class="blockkit-stats__label"><?php echo esc_html( $item['label'] ); ?></dt>
				<dd class="blockkit-stats__value"><?php echo esc_html( $item['value'] ); ?></dd>
			</div>
		<?php endforeach; ?>
	</dl>
</div>
