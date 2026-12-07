<?php
/**
 * Server render for blockkit/faq.
 *
 * <details> needs no JavaScript and is keyboard- and screen-reader-friendly out
 * of the box. The structured data is emitted here too, from the same attributes,
 * so the two can never disagree.
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Inner block content (unused).
 * @var WP_Block $block      Block instance.
 *
 * @package Blockkit
 */

use function Blockkit\rows;

$items = rows( $attributes['items'] ?? array(), array( 'question' => '', 'answer' => '' ) );

if ( array() === $items ) {
	return;
}

$wrapper = get_block_wrapper_attributes( array( 'class' => 'blockkit-faq' ) );

$schema = array();

if ( ! empty( $attributes['withSchema'] ) ) {
	foreach ( $items as $item ) {
		if ( '' === trim( $item['question'] ) || '' === trim( $item['answer'] ) ) {
			continue;
		}

		$schema[] = array(
			'@type'          => 'Question',
			'name'           => wp_strip_all_tags( $item['question'] ),
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => wp_strip_all_tags( $item['answer'] ),
			),
		);
	}
}
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php foreach ( $items as $item ) : ?>
		<details class="blockkit-faq__item">
			<summary class="blockkit-faq__question"><?php echo esc_html( wp_strip_all_tags( $item['question'] ) ); ?></summary>
			<div class="blockkit-faq__answer"><?php echo wp_kses_post( $item['answer'] ); ?></div>
		</details>
	<?php endforeach; ?>
</div>
<?php if ( array() !== $schema ) : ?>
	<script type="application/ld+json">
		<?php
		echo wp_json_encode(
			array(
				'@context'   => 'https://schema.org',
				'@type'      => 'FAQPage',
				'mainEntity' => $schema,
			),
			JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES
		);
		?>
	</script>
<?php endif; ?>
