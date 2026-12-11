<?php
/**
 * Options section extension: contact.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'form' => __( 'Contact Form', 'wee-core' ),
		'map' => __( 'Google Map', 'wee-core' ),
		'mapstyle' => __( 'Google Map Styling', 'wee-core' ),
	),
	'assign' => array(
		'enabled' => 'form',
		'recipient' => 'form',
		'subject' => 'form',
		'phone' => 'form',
		'button' => 'form',
		'success' => 'form',
		'error' => 'form',
		'send_copy' => 'form',
		'min_seconds' => 'form',
	),
	'fields' => array(
		'map_on' => F::t( __( 'Enable the [weelloow_map] shortcode', 'wee-core' ), 'map', false, '', '', '', array( 'desc' => __( 'Shows a Google map from an address. No API key needed.', 'wee-core' ) ) ),
		'map_address' => F::text( __( 'Address or place', 'wee-core' ), '', array( 'group' => 'map' ) ),
		'map_zoom' => F::n( __( 'Zoom (1 to 21)', 'wee-core' ), 'map', 14, '', '', '', array( 'min' => 1, 'max' => 21, 'step' => 1 ) ),
		'map_type' => F::s( __( 'Map type', 'wee-core' ), 'map', array( 'm' => __( 'Roadmap', 'wee-core' ), 'k' => __( 'Satellite', 'wee-core' ), 'h' => __( 'Hybrid', 'wee-core' ), 'p' => __( 'Terrain', 'wee-core' ) ), 'm' ),
		'map_title' => F::text( __( 'Map title (for screen readers)', 'wee-core' ), 'Map', array( 'group' => 'map' ) ),
		'map_link' => F::t( __( 'Show a "View larger map" link', 'wee-core' ), 'map', true ),
		'map_lazy' => F::t( __( 'Load the map only when it scrolls into view', 'wee-core' ), 'map', true ),
		'map_radius' => F::d( __( 'Corner radius', 'wee-core' ), 'map', '.weelloow-map iframe', 'border-radius' ),
		'map_border' => F::c( __( 'Border colour', 'wee-core' ), 'map', '.weelloow-map iframe', 'border-color' ),
		'map_border_w' => F::d( __( 'Border width', 'wee-core' ), 'map', '.weelloow-map iframe', 'border-width' ),
		'map_shadow' => F::t( __( 'Shadow', 'wee-core' ), 'map', false, '.weelloow-map iframe', 'box-shadow:0 6px 22px rgba(0,0,0,.15)' ),
		'map_height_mobile' => F::d( __( 'Phone height', 'wee-core' ), 'map', '.weelloow-map iframe', 'height', '', array( 'media' => 'mobile' ) ),
		'map_align' => F::s( __( 'Alignment', 'wee-core' ), 'map', array( '' => __( 'Left', 'wee-core' ), 'center' => __( 'Centre', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ) ), '', '.weelloow-map', 'margin-inline', array( 'map' => array( 'center' => 'margin-inline:auto', 'right' => 'margin-left:auto' ) ) ),
		'ms_gray' => F::n( __( 'Greyscale (0 to 1)', 'wee-core' ), 'mapstyle', '', '.weelloow-map iframe', '--wm-gray', '', array( 'min' => 0, 'max' => 1, 'step' => 0.05 ) ),
		'ms_sat' => F::n( __( 'Saturation (1 = normal)', 'wee-core' ), 'mapstyle', '', '.weelloow-map iframe', '--wm-sat', '', array( 'min' => 0, 'max' => 3, 'step' => 0.1 ) ),
		'ms_sepia' => F::n( __( 'Sepia (0 to 1)', 'wee-core' ), 'mapstyle', '', '.weelloow-map iframe', '--wm-sepia', '', array( 'min' => 0, 'max' => 1, 'step' => 0.05 ) ),
		'ms_contrast' => F::n( __( 'Contrast (1 = normal)', 'wee-core' ), 'mapstyle', '', '.weelloow-map iframe', '--wm-contrast', '', array( 'min' => 0.5, 'max' => 2, 'step' => 0.05 ) ),
		'ms_bright' => F::n( __( 'Brightness (1 = normal)', 'wee-core' ), 'mapstyle', '', '.weelloow-map iframe', '--wm-bright', '', array( 'min' => 0.3, 'max' => 2, 'step' => 0.05 ) ),
		'ms_invert' => F::t( __( 'Dark map', 'wee-core' ), 'mapstyle', false, '.weelloow-map iframe', '--wm-invert:.92' ),
		'ms_reset_hover' => F::t( __( 'Show normal colours on hover', 'wee-core' ), 'mapstyle', false, '.weelloow-map:hover iframe', '--wm-gray:0;--wm-sat:1;--wm-sepia:0;--wm-invert:0;--wm-contrast:1;--wm-bright:1' ),
	),
	'hooks'  => static function ( array $v ): void {
		if ( '1' !== $v['map_on'] && '' === trim( (string) ( $v['map_addresses'] ?? '' ) ) && '' === trim( (string) $v['map_address'] ) ) {
			return;
		}

		add_shortcode(
			'weelloow_map',
			static function ( $atts ) use ( $v ): string {
				$atts = shortcode_atts(
					array(
						'address' => '',
						'zoom'    => '',
					),
					is_array( $atts ) ? $atts : array()
				);

				return \WeeCore\Options\Parity\Map::html( $v, $atts );
			}
		);
	},
	'css'    => static function ( array $v ): string {
		return '.weelloow-map iframe{display:block;width:100%;border:0 solid transparent;filter:grayscale(var(--wm-gray,0)) saturate(var(--wm-sat,1)) sepia(var(--wm-sepia,0)) contrast(var(--wm-contrast,1)) brightness(var(--wm-bright,1)) invert(var(--wm-invert,0))}.weelloow-map__link{margin:6px 0 0;font-size:.85em}';
	},
);
