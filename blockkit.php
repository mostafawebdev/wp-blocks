<?php
/**
 * Plugin Name:       Blockkit
 * Plugin URI:        https://github.com/mostafawebdev/wp-blocks
 * Description:       Five small Gutenberg blocks that render on the server: callout, testimonial, stats, FAQ and progress. No build step.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            Mostafa Ahmed
 * Author URI:        https://mostafaweb.info
 * License:           MIT
 * License URI:       https://opensource.org/licenses/MIT
 * Text Domain:       blockkit
 *
 * @package Blockkit
 */

declare( strict_types = 1 );

namespace Blockkit;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BLOCKKIT_VERSION', '1.0.0' );
define( 'BLOCKKIT_DIR', __DIR__ );

require_once __DIR__ . '/includes/helpers.php';

/**
 * Register every block found in blocks/<name>/block.json.
 */
function register_blocks(): void {
	$files = glob( BLOCKKIT_DIR . '/blocks/*/block.json' );

	if ( false === $files ) {
		return;
	}

	foreach ( $files as $file ) {
		register_block_type( dirname( $file ) );
	}
}
add_action( 'init', __NAMESPACE__ . '\\register_blocks' );

/**
 * A category of its own in the inserter, so the five blocks sit together.
 *
 * @param array<int, array<string, mixed>> $categories Existing categories.
 * @return array<int, array<string, mixed>>
 */
function add_block_category( array $categories ): array {
	array_unshift(
		$categories,
		array(
			'slug'  => 'blockkit',
			'title' => __( 'Blockkit', 'blockkit' ),
			'icon'  => 'screenoptions',
		)
	);

	return $categories;
}
add_filter( 'block_categories_all', __NAMESPACE__ . '\\add_block_category' );
