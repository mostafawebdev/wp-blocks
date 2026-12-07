<?php
/**
 * Block tests that run inside a real WordPress install.
 *
 *     wp eval-file tests/render-test.php
 *
 * No PHPUnit and no WP test library: each block is rendered through do_blocks()
 * exactly as WordPress would render it on a page, and the resulting HTML is
 * checked. Exits non-zero when something fails, so it works in CI as is.
 *
 * @package Blockkit
 */

if ( ! defined( 'ABSPATH' ) ) {
	fwrite( STDERR, "Run this through wp eval-file inside a WordPress install.\n" );
	exit( 1 );
}

// eval-file runs this file inside a function, so counters live in $GLOBALS.
$GLOBALS['blockkit_failures'] = 0;
$GLOBALS['blockkit_checks']   = 0;

/**
 * Assert that a condition holds.
 */
function blockkit_assert( bool $condition, string $message ): void {
	++$GLOBALS['blockkit_checks'];

	if ( $condition ) {
		return;
	}

	++$GLOBALS['blockkit_failures'];
	fwrite( STDERR, "  FAIL  {$message}\n" );
}

/**
 * Render a block from serialized markup, the way a page render does it.
 */
function blockkit_render( string $name, array $attributes = array() ): string {
	$json = wp_json_encode( (object) $attributes );

	return do_blocks( '<!-- wp:' . $name . ' ' . $json . ' /-->' );
}

/**
 * Assert that a string contains a fragment.
 */
function blockkit_contains( string $haystack, string $needle, string $message ): void {
	blockkit_assert( str_contains( $haystack, $needle ), $message . ' (missing: ' . $needle . ')' );
}

/**
 * Assert that a string does not contain a fragment.
 */
function blockkit_absent( string $haystack, string $needle, string $message ): void {
	blockkit_assert( ! str_contains( $haystack, $needle ), $message . ' (found: ' . $needle . ')' );
}

echo "\nBlockkit block tests\n\n";

// ---------------------------------------------------------------------------
// Registration and metadata
// ---------------------------------------------------------------------------
echo "registration\n";

$expected = array( 'blockkit/callout', 'blockkit/testimonial', 'blockkit/stats', 'blockkit/faq', 'blockkit/progress' );
$registry = WP_Block_Type_Registry::get_instance();

foreach ( $expected as $name ) {
	blockkit_assert( $registry->is_registered( $name ), "{$name} is registered" );
}

$folders = glob( dirname( __DIR__ ) . '/blocks/*/block.json' );

foreach ( (array) $folders as $file ) {
	$data = json_decode( (string) file_get_contents( $file ), true );

	blockkit_assert( is_array( $data ), basename( dirname( $file ) ) . ': block.json parses' );
	blockkit_assert( 'blockkit/' . basename( dirname( $file ) ) === ( $data['name'] ?? '' ), basename( dirname( $file ) ) . ': name matches folder' );
	blockkit_assert( ! empty( $data['render'] ), basename( dirname( $file ) ) . ': has a server render file' );
	blockkit_assert( is_file( dirname( $file ) . '/editor.js' ), basename( dirname( $file ) ) . ': has an editor script' );

	$asset = dirname( $file ) . '/editor.asset.php';
	blockkit_assert( is_file( $asset ), basename( dirname( $file ) ) . ': declares editor script dependencies' );

	if ( is_file( $asset ) ) {
		$deps = include $asset;
		blockkit_assert( in_array( 'wp-blocks', $deps['dependencies'] ?? array(), true ), basename( dirname( $file ) ) . ': depends on wp-blocks' );
	}
	blockkit_assert( is_file( dirname( $file ) . '/style.css' ), basename( dirname( $file ) ) . ': has front-end styles' );
}

$categories = apply_filters( 'block_categories_all', array() );
$slugs      = array_column( $categories, 'slug' );
blockkit_assert( in_array( 'blockkit', $slugs, true ), 'the Blockkit category is added to the inserter' );

// ---------------------------------------------------------------------------
// Callout
// ---------------------------------------------------------------------------
echo "callout\n";

$html = blockkit_render( 'blockkit/callout', array( 'tone' => 'warning', 'heading' => 'Heads up', 'body' => 'Closing at 3pm.' ) );
blockkit_contains( $html, 'blockkit-callout--warning', 'warning tone class' );
blockkit_contains( $html, 'Heads up', 'heading is printed' );
blockkit_contains( $html, 'Closing at 3pm.', 'body is printed' );
blockkit_contains( $html, 'role="note"', 'carries a note role' );

$html = blockkit_render( 'blockkit/callout', array( 'tone' => 'purple', 'heading' => 'Odd tone' ) );
blockkit_contains( $html, 'blockkit-callout--info', 'an unknown tone falls back to info' );
blockkit_absent( $html, 'blockkit-callout--purple', 'the unknown tone is not printed' );

$html = blockkit_render( 'blockkit/callout', array( 'heading' => 'Safe', 'body' => '<script>alert(1)</script><strong>bold</strong>' ) );
blockkit_absent( $html, '<script', 'a script tag in the body is stripped' );
blockkit_contains( $html, '<strong>bold</strong>', 'allowed inline HTML survives' );

$html = blockkit_render( 'blockkit/callout', array( 'body' => 'Only a body.' ) );
blockkit_absent( $html, 'blockkit-callout__heading', 'an empty heading prints no heading element' );

// ---------------------------------------------------------------------------
// Testimonial
// ---------------------------------------------------------------------------
echo "testimonial\n";

$html = blockkit_render(
	'blockkit/testimonial',
	array( 'quote' => 'Saved us a day a week.', 'author' => 'Nour H.', 'role' => 'Ops lead', 'rating' => 4 )
);
blockkit_contains( $html, 'Saved us a day a week.', 'the quote is printed' );
blockkit_contains( $html, 'Nour H.', 'the author is printed' );
blockkit_contains( $html, 'Ops lead', 'the role is printed' );
blockkit_assert( 4 === substr_count( $html, 'is-filled' ), 'four stars are filled for a rating of 4' );
blockkit_contains( $html, 'aria-label="Rated 4 out of 5"', 'the rating has an accessible label' );

$html = blockkit_render( 'blockkit/testimonial', array( 'quote' => 'Ten out of five', 'rating' => 9 ) );
blockkit_assert( 5 === substr_count( $html, 'is-filled' ), 'a rating above five is clamped to five' );
blockkit_contains( $html, 'Rated 5 out of 5', 'the clamped rating is announced' );

$html = blockkit_render( 'blockkit/testimonial', array( 'quote' => 'No stars', 'rating' => 0 ) );
blockkit_absent( $html, 'blockkit-testimonial__rating', 'a rating of zero prints no stars at all' );

$html = blockkit_render( 'blockkit/testimonial', array( 'quote' => '<script>alert(1)</script>Quiet' ) );
blockkit_absent( $html, '<script', 'a script tag in the quote is stripped' );

// ---------------------------------------------------------------------------
// Stats
// ---------------------------------------------------------------------------
echo "stats\n";

$html = blockkit_render(
	'blockkit/stats',
	array(
		'columns' => 4,
		'items'   => array(
			array( 'value' => '12', 'label' => 'Sites' ),
			array( 'value' => '99.9%', 'label' => 'Uptime' ),
			array( 'value' => '', 'label' => '' ),
		),
	)
);
blockkit_contains( $html, 'blockkit-stats--cols-4', 'column count is in the class' );
blockkit_contains( $html, '99.9%', 'a figure is printed' );
blockkit_contains( $html, '<dl', 'the figures are a definition list' );
blockkit_assert( 2 === substr_count( $html, 'blockkit-stats__item' ), 'an empty row is dropped' );

$html = blockkit_render( 'blockkit/stats', array( 'items' => 'not-an-array' ) );
blockkit_assert( '' === trim( $html ), 'a malformed items attribute renders nothing' );

$html = blockkit_render( 'blockkit/stats', array( 'columns' => 9, 'items' => array( array( 'value' => '1', 'label' => 'One' ) ) ) );
blockkit_contains( $html, 'blockkit-stats--cols-4', 'too many columns clamps to four' );

$html = blockkit_render( 'blockkit/stats', array( 'items' => array( array( 'value' => '<b>7</b>', 'label' => 'Bold' ) ) ) );
blockkit_absent( $html, '<b>7</b>', 'figure text is escaped, not rendered as HTML' );

// ---------------------------------------------------------------------------
// FAQ
// ---------------------------------------------------------------------------
echo "faq\n";

$faq_items = array(
	array( 'question' => 'Do I need an account?', 'answer' => 'No, checkout works as a guest.' ),
	array( 'question' => 'Can I cancel?', 'answer' => 'Any time, from the account page.' ),
);

$html = blockkit_render( 'blockkit/faq', array( 'items' => $faq_items, 'withSchema' => true ) );
blockkit_contains( $html, '<details', 'each question is a details element' );
blockkit_contains( $html, '<summary', 'with a summary' );
blockkit_assert( 2 === substr_count( $html, '<details' ), 'both questions render' );
blockkit_contains( $html, 'application/ld+json', 'structured data is printed' );
blockkit_contains( $html, '"@type":"FAQPage"', 'the schema is a FAQPage' );
blockkit_contains( $html, 'Can I cancel?', 'the schema carries the questions' );

$html = blockkit_render( 'blockkit/faq', array( 'items' => $faq_items, 'withSchema' => false ) );
blockkit_absent( $html, 'application/ld+json', 'structured data can be turned off' );
blockkit_contains( $html, '<details', 'the questions still render without it' );

$html = blockkit_render(
	'blockkit/faq',
	array( 'items' => array( array( 'question' => '</script><script>alert(1)</script>', 'answer' => 'x' ) ) )
);
blockkit_assert( 1 === substr_count( $html, '<script' ), 'only the JSON-LD script tag is emitted' );

$html = blockkit_render( 'blockkit/faq', array( 'items' => array() ) );
blockkit_assert( '' === trim( $html ), 'an empty FAQ renders nothing' );

// ---------------------------------------------------------------------------
// Progress
// ---------------------------------------------------------------------------
echo "progress\n";

$html = blockkit_render(
	'blockkit/progress',
	array(
		'showValues' => true,
		'items'      => array(
			array( 'label' => 'Coverage', 'percent' => '72' ),
			array( 'label' => 'Over', 'percent' => '140' ),
			array( 'label' => 'Under', 'percent' => '-5' ),
		),
	)
);
blockkit_contains( $html, 'role="progressbar"', 'bars carry progressbar semantics' );
blockkit_contains( $html, 'aria-valuenow="72"', 'the value is announced' );
blockkit_contains( $html, 'aria-valuenow="100"', 'a value above 100 is clamped' );
blockkit_contains( $html, 'aria-valuenow="0"', 'a negative value is clamped' );
blockkit_contains( $html, 'width:72%', 'the bar is sized by inline style' );
blockkit_contains( $html, '>72%<', 'the percentage is shown' );

$html = blockkit_render( 'blockkit/progress', array( 'showValues' => false, 'items' => array( array( 'label' => 'Quiet', 'percent' => '30' ) ) ) );
blockkit_absent( $html, 'blockkit-progress__value', 'percentages can be hidden' );
blockkit_contains( $html, 'aria-valuenow="30"', 'the value is still announced when hidden' );

// ---------------------------------------------------------------------------
// Summary
// ---------------------------------------------------------------------------
$summary = sprintf(
	"\n%d checks, %d failed\n",
	$GLOBALS['blockkit_checks'],
	$GLOBALS['blockkit_failures']
);

echo $summary;

if ( $GLOBALS['blockkit_failures'] > 0 ) {
	exit( 1 );
}

echo "All block tests passed.\n";
