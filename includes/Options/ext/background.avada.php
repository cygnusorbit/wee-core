<?php
/**
 * Options section extension (Avada parity layer): background.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'groups_add' => array(
	),
	'assign' => array(
	),
	// avada-background v1 (patch 272): Avada Options > Background, field for field.
	'descs' => array(
		'image'          => __( 'Select an image to use for a full page background.', 'wee-core' ),
		'full'           => __( 'Turn on to have the page background image display at 100% in width and height according to the window size.', 'wee-core' ),
		'repeat'         => __( 'Controls how the background image repeats.', 'wee-core' ),
		'color'          => __( 'Controls the background color for the page. When the color value is set to anything below 100% opacity, the color will overlay the background image if one is uploaded.', 'wee-core' ),
		'pattern_on'     => __( 'Turn on to display a pattern in the page background.', 'wee-core' ),
		'content_bg'     => __( 'Controls the background color of the main content area.', 'wee-core' ),
		'content_img'    => __( 'Select an image to use for the main content area background.', 'wee-core' ),
		'content_full'   => __( 'Turn on to have the main content background image display at 100% in width and height according to the window size.', 'wee-core' ),
		'content_repeat' => __( 'Controls how the background image repeats.', 'wee-core' ),
	),
	'deps' => array(
		'pattern' => array( 'pattern_on' => '1' ),
	),
	'field_order' => array(
		'image', 'full', 'repeat', 'color', 'pattern_on', 'pattern',
		'content_bg', 'content_img', 'content_full', 'content_repeat',
	),
	'fields_override' => array(
		'repeat'         => F::select( __( 'Repeat', 'wee-core' ), array( 'repeat' => __( 'Repeat All', 'wee-core' ), 'repeat-x' => __( 'Repeat Horizontally', 'wee-core' ), 'repeat-y' => __( 'Repeat Vertically', 'wee-core' ), 'no-repeat' => __( 'No Repeat', 'wee-core' ) ), 'no-repeat' ),
		'content_repeat' => F::s( __( 'Content background repeat', 'wee-core' ), 'content', array( 'repeat' => __( 'Repeat All', 'wee-core' ), 'repeat-x' => __( 'Repeat Horizontally', 'wee-core' ), 'repeat-y' => __( 'Repeat Vertically', 'wee-core' ), 'no-repeat' => __( 'No Repeat', 'wee-core' ) ), 'no-repeat', '.wp-site-blocks>main', 'background-repeat' ),
	),
	'fields' => array(
		'full'          => F::toggle( __( '100% Background Image', 'wee-core' ), false, array( 'group' => 'page' ) ),
		'pattern_on'    => F::toggle( __( 'Background Pattern', 'wee-core' ), false, array( 'group' => 'page' ) ),
		'pattern'       => F::img( __( 'Background pattern', 'wee-core' ), 'page', array( 'dots' => __( 'Dots', 'wee-core' ), 'grid' => __( 'Grid', 'wee-core' ), 'lines' => __( 'Horizontal lines', 'wee-core' ), 'diagonal' => __( 'Diagonal lines', 'wee-core' ), 'checker' => __( 'Checkerboard', 'wee-core' ), 'cross' => __( 'Crosshatch', 'wee-core' ) ), \WeeCore\Options\Parity\FooterBg::TILES, 'dots', array( 'grid' => true ) ),
		'pattern_color' => F::c( __( 'Pattern colour', 'wee-core' ), 'page', 'body', '--weelloow-pattern' ),
		'content_full'  => F::toggle( __( '100% Background Image', 'wee-core' ), false, array( 'group' => 'content' ) ),
	),
	'css' => static function ( array $v ): string {
		return \WeeCore\Options\Parity\FooterBg::bg_css( $v );
	},
);
