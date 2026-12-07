<?php
/**
 * Dependencies for editor.js, read by WordPress when block.json points at
 * "file:./editor.js". Without this file WordPress registers the script with no
 * dependencies, so window.wp is not ready when the script runs and the block
 * shows up in the editor as unsupported.
 *
 * @package Blockkit
 */

return array(
	'dependencies' => array( 'wp-blocks', 'wp-block-editor', 'wp-components', 'wp-element', 'wp-i18n' ),
	'version'      => '1.0.0',
);
