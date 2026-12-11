<?php
/**
 * Options section: Slideshows (the [weelloow_slider ids="1,2,3"] shortcode).
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Slider;

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Slideshows', 'wee-core' ),
	'icon'   => 'dashicons-images-alt2',
	'order'  => 115,
	'fields' => array(
		'effect'      => F::select(
			__( 'Effect', 'wee-core' ),
			array(
				'slide'   => __( 'Slide', 'wee-core' ),
				'fade'    => __( 'Fade', 'wee-core' ),
				'elastic' => __( 'Elastic (slide with a bounce)', 'wee-core' ),
			),
			'slide',
			array( 'desc' => __( 'Use the shortcode [weelloow_slider ids="12,15,18"] with media library image IDs.', 'wee-core' ) )
		),
		'autoplay'    => F::toggle( __( 'Autoplay', 'wee-core' ), true ),
		'interval'    => F::number( __( 'Time per slide (ms)', 'wee-core' ), 5000, array( 'min' => 1000, 'max' => 30000, 'step' => 100, 'depends' => array( 'autoplay' => '1' ) ) ),
		'pause_hover' => F::toggle( __( 'Pause on hover', 'wee-core' ), true, array( 'depends' => array( 'autoplay' => '1' ) ) ),
		'speed'       => F::number( __( 'Transition speed (ms)', 'wee-core' ), 500, array( 'min' => 100, 'max' => 3000, 'step' => 50 ) ),
		'arrows'      => F::toggle( __( 'Previous and next arrows', 'wee-core' ), true ),
		'dots'        => F::toggle( __( 'Navigation dots', 'wee-core' ), true ),
		'captions'    => F::toggle( __( 'Show image captions', 'wee-core' ), true ),
		'height'      => F::dim( __( 'Slide height', 'wee-core' ), '420px' ),
		'radius'      => F::dim( __( 'Corner radius', 'wee-core' ), '0px' ),
	),
	'hooks'  => static function ( array $v ): void {
		if ( ! \WeeCore\Options\Parity\Advanced::flag( 'pt_slider', true ) ) {
			return;
		}

		add_shortcode(
			'weelloow_slider',
			static function ( $atts ) use ( $v ): string {
				$atts = is_array( $atts ) ? $atts : array();

				if ( isset( $atts['effect'] ) && 'elastic' === $atts['effect'] && ! \WeeCore\Options\Parity\Advanced::flag( 'pt_elastic', false ) ) {
					unset( $atts['effect'] );
				}

				return Slider::render( $v, $atts );
			}
		);
	},
	'css'    => static function ( array $v ): string {
		return ':root{--weelloow-slider-height:' . $v['height'] . ';--weelloow-slider-speed:' . (int) $v['speed'] . 'ms;--weelloow-slider-radius:' . $v['radius'] . '}';
	},
);
