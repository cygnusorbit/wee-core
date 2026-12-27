<?php
/**
 * Options section extension: logo.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'logo' => __( 'Logo', 'wee-core' ),
		'favicon' => __( 'Favicon', 'wee-core' ),
	),
	'assign' => array(
		'logo' => 'logo',
		'logo_retina' => 'logo',
		'width' => 'logo',
		'margin' => 'logo',
		'show_title' => 'logo',
		'favicon' => 'favicon',
	),
	'fields' => array(
		'max_height' => F::d( __( 'Logo height', 'wee-core' ), 'logo', '', '', '60px' ),
		'logo_align' => F::s( __( 'Logo alignment', 'wee-core' ), 'logo', array( '' => __( 'Theme default', 'wee-core' ), 'left' => __( 'Left', 'wee-core' ), 'center' => __( 'Centre', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ) ), '', '.wp-block-site-logo,.weelloow-logo', 'text-align' ),
		'logo_radius' => F::d( __( 'Corner radius', 'wee-core' ), 'logo', '.wp-block-site-logo img,.weelloow-logo img,.wee-site-logo img', 'border-radius' ),
		'logo_opacity' => F::n( __( 'Opacity (0 to 1)', 'wee-core' ), 'logo', '', '.wp-block-site-logo img,.weelloow-logo img,.wee-site-logo img', 'opacity', '', array( 'min' => 0, 'max' => 1, 'step' => 0.05 ) ),
		'logo_hover_opacity' => F::n( __( 'Hover opacity (0 to 1)', 'wee-core' ), 'logo', '', '.wp-block-site-logo a:hover img,.weelloow-logo a:hover img', 'opacity', '', array( 'min' => 0, 'max' => 1, 'step' => 0.05 ) ),
		'logo_mobile_width' => F::d( __( 'Phone logo width', 'wee-core' ), 'logo', '.wp-block-site-logo img,.weelloow-logo img,.wee-site-logo img', 'width', '', array( 'media' => 'mobile' ) ),
		'apple_icon' => F::image( __( 'Apple touch icon (180 x 180)', 'wee-core' ), array( 'desc' => __( 'PNG, shown when the site is added to an iPhone or iPad home screen.', 'wee-core' ), 'group' => 'favicon' ) ),
		'android_icon' => F::image( __( 'Android / Chrome icon (192 x 192)', 'wee-core' ), array( 'group' => 'favicon' ) ),
		'tile_icon' => F::image( __( 'Windows tile icon (270 x 270)', 'wee-core' ), array( 'group' => 'favicon' ) ),
		'tile_color' => F::c( __( 'Windows tile and browser theme colour', 'wee-core' ), 'favicon', '', 'color' ),
	),
	'hooks'  => static function ( array $v ): void {
		add_action(
			'wp_head',
			static function () use ( $v ): void {
				if ( '' !== $v['apple_icon'] ) {
					echo '<link rel="apple-touch-icon" sizes="180x180" href="' . esc_url( $v['apple_icon'] ) . '">' . "\n";
				}

				if ( '' !== $v['android_icon'] ) {
					echo '<link rel="icon" type="image/png" sizes="192x192" href="' . esc_url( $v['android_icon'] ) . '">' . "\n";
				}

				if ( '' !== $v['tile_icon'] ) {
					echo '<meta name="msapplication-TileImage" content="' . esc_url( $v['tile_icon'] ) . '">' . "\n";
				}

				if ( '' !== $v['tile_color'] ) {
					echo '<meta name="msapplication-TileColor" content="' . esc_attr( $v['tile_color'] ) . '"><meta name="theme-color" content="' . esc_attr( $v['tile_color'] ) . '">' . "\n";
				}
			},
			5
		);
	},
);
