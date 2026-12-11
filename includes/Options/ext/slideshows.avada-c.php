<?php
/**
 * Options section extension (Avada parity layer): slideshows.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'groups_add' => array(
		'nav' => __( 'Navigation Boxes', 'wee-core' ),
	),
	'assign' => array(
	),
	'fields' => array(
		'smooth_height' => F::tb( __( 'Animate the height between slides', 'wee-core' ), 'general', 'weelloow-slider-smooth', false ),
		'arrow_border' => F::c( __( 'Arrow border colour', 'wee-core' ), 'nav', '.weelloow-slider__arrow', 'border-color' ),
		'arrow_hover_bg' => F::c( __( 'Arrow hover background', 'wee-core' ), 'nav', '.weelloow-slider__arrow:hover', 'background' ),
		'dot_gap' => F::d( __( 'Space between dots', 'wee-core' ), 'nav', '.weelloow-slider__dots', 'gap' ),
		'dot_radius' => F::d( __( 'Dot corner radius', 'wee-core' ), 'nav', '.weelloow-slider__dot', 'border-radius' ),
		'dots_pos' => F::m( __( 'Dots position', 'wee-core' ), 'nav', array( '' => __( 'Below the slides', 'wee-core' ), 'over' => __( 'On top of the slides', 'wee-core' ) ), '', '.weelloow-slider__dots', array( 'over' => 'position:absolute;left:0;right:0;bottom:10px;justify-content:center' ) ),
		'el_title_color' => F::c( __( 'Elastic title colour', 'wee-core' ), 'elastic', '.weelloow-slider--elastic .weelloow-slider__caption strong', 'color' ),
		'el_title_size' => F::d( __( 'Elastic title size', 'wee-core' ), 'elastic', '.weelloow-slider--elastic .weelloow-slider__caption strong', 'font-size' ),
		'el_fit' => F::m( __( 'Elastic image fit', 'wee-core' ), 'elastic', array( '' => __( 'Theme default', 'wee-core' ), 'cover' => __( 'Fill the slide', 'wee-core' ), 'contain' => __( 'Show the whole image', 'wee-core' ) ), '', '.weelloow-slider--elastic .weelloow-slider__slide img', array( 'cover' => 'object-fit:cover;width:100%;height:100%', 'contain' => 'object-fit:contain;width:100%;height:100%' ) ),
	),
	'css' => static function ( array $v ): string {
		return isset( $v['smooth_height'] ) && '1' === $v['smooth_height'] ? '.weelloow-slider{transition:height .35s ease}' : '';
	},
);
