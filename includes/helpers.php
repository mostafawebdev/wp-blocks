<?php
/**
 * Small, testable helpers shared by the block render files.
 *
 * @package Blockkit
 */

declare( strict_types = 1 );

namespace Blockkit;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Pick a value from a fixed list, or fall back.
 *
 * @param mixed  $value    Raw attribute value.
 * @param array  $allowed  Allowed values.
 * @param string $fallback Value to use when $value is not allowed.
 */
function one_of( mixed $value, array $allowed, string $fallback ): string {
	return in_array( $value, $allowed, true ) ? (string) $value : $fallback;
}

/**
 * Clamp a number to a range and round it.
 */
function clamp( mixed $value, int $min, int $max ): int {
	$number = is_numeric( $value ) ? (int) round( (float) $value ) : $min;

	return max( $min, min( $max, $number ) );
}

/**
 * Rows of a repeater attribute, keeping only the keys we render and dropping
 * rows where every kept key is empty. A hand-edited post can put anything in
 * an attribute, so the shape is never trusted.
 *
 * @param mixed $rows Raw attribute value.
 * @param array $keys Keys to keep, with the default for a missing one.
 * @return array<int, array<string, string>>
 */
function rows( mixed $rows, array $keys ): array {
	if ( ! is_array( $rows ) ) {
		return array();
	}

	$clean = array();

	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}

		$item    = array();
		$hasText = false;

		foreach ( $keys as $key => $default ) {
			$value        = isset( $row[ $key ] ) && is_scalar( $row[ $key ] ) ? (string) $row[ $key ] : (string) $default;
			$item[ $key ] = $value;
			$hasText      = $hasText || '' !== trim( $value );
		}

		if ( $hasText ) {
			$clean[] = $item;
		}
	}

	return $clean;
}
