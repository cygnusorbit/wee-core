<?php
/**
 * Options section extension (Avada parity layer): performance.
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
	'fields' => array(
		'font_display' => F::choice( __( 'Web font display', 'wee-core' ), array( '' => __( 'Theme default', 'wee-core' ), 'swap' => __( 'Show text at once (swap)', 'wee-core' ), 'fallback' => __( 'Short wait, then fallback', 'wee-core' ), 'optional' => __( 'Use the font only if it is ready', 'wee-core' ), 'block' => __( 'Hide text until loaded', 'wee-core' ) ), '', array( 'group' => 'assets' ) ),
		'offscreen' => F::t( __( 'Skip drawing content that is off screen', 'wee-core' ), 'loading', false, '.wp-block-post-template>li,footer.wp-block-template-part', 'content-visibility:auto;contain-intrinsic-size:auto 600px' ),
		'svg_upload' => F::toggle( __( 'Let administrators upload SVG images', 'wee-core' ), false, array( 'group' => 'images' ) ),
		'webp_quality' => F::n( __( 'WebP quality', 'wee-core' ), 'images', '', '', '', '', array( 'min' => 30, 'max' => 100, 'step' => 1 ) ),
		'drop_sizes' => F::text( __( 'Image sizes not to create (comma separated)', 'wee-core' ), '', array( 'desc' => __( 'For example medium_large, 1536x1536, 2048x2048.', 'wee-core' ), 'group' => 'images' ) ),
	),
	'hooks' => static function ( array $v ): void {
		add_filter( 'wee_builder_font_display', array( \WeeCore\Options\Parity\Typo::class, 'display' ) ); // wee-patch-1194

		if ( isset( $v['font_display'] ) && '' !== $v['font_display'] ) {
			\WeeCore\Options\Parity\System::font_display( 'block' === $v['font_display'] ? 'block' : 'swap' );
		}

		$webp = false; // Upload Image Format: Parity\Perf (patch 287).
		$q    = isset( $v['webp_quality'] ) && is_numeric( $v['webp_quality'] ) ? (int) $v['webp_quality'] : 0;
		$drop = isset( $v['drop_sizes'] ) ? (string) $v['drop_sizes'] : '';

		if ( $webp || $q > 0 || '' !== trim( $drop ) ) {
			\WeeCore\Options\Parity\System::media( $webp, $q, $drop );
		}
	},
);
