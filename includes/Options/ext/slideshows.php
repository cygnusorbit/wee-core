<?php
/**
 * Options section extension: slideshows.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'general' => __( 'Slideshows', 'wee-core' ),
		'controls' => __( 'Arrows and Dots', 'wee-core' ),
		'captions' => __( 'Captions', 'wee-core' ),
		'elastic' => __( 'Elastic Slider', 'wee-core' ),
	),
	'assign' => array(
		'effect' => 'general',
		'autoplay' => 'general',
		'interval' => 'general',
		'pause_hover' => 'general',
		'speed' => 'general',
		'height' => 'general',
		'radius' => 'general',
		'arrows' => 'controls',
		'dots' => 'controls',
		'captions' => 'captions',
	),
	'fields' => array(
		'shadow' => F::t( __( 'Slideshow shadow', 'wee-core' ), 'general', false, '.weelloow-slider', 'box-shadow:0 8px 28px rgba(0,0,0,.18)' ),
		'max_width' => F::d( __( 'Maximum width', 'wee-core' ), 'general', '.weelloow-slider', 'max-width' ),
		'fit' => F::s( __( 'Image fit', 'wee-core' ), 'general', array( '' => __( 'Theme default', 'wee-core' ), 'cover' => __( 'Fill the slide', 'wee-core' ), 'contain' => __( 'Show the whole image', 'wee-core' ) ), '', '.weelloow-slider__slide img', 'object-fit' ),
		'arrow_bg' => F::c( __( 'Arrow background', 'wee-core' ), 'controls', '.weelloow-slider__arrow', 'background' ),
		'arrow_color' => F::c( __( 'Arrow colour', 'wee-core' ), 'controls', '.weelloow-slider__arrow', 'color' ),
		'arrow_size' => F::d( __( 'Arrow size', 'wee-core' ), 'controls', '.weelloow-slider__arrow', 'font-size' ),
		'arrow_radius' => F::d( __( 'Arrow corner radius', 'wee-core' ), 'controls', '.weelloow-slider__arrow', 'border-radius' ),
		'dot_color' => F::c( __( 'Dot colour', 'wee-core' ), 'controls', '.weelloow-slider__dot', 'background' ),
		'dot_active' => F::c( __( 'Active dot colour', 'wee-core' ), 'controls', '.weelloow-slider__dot.is-active', 'background' ),
		'dot_size' => F::d( __( 'Dot size', 'wee-core' ), 'controls', '.weelloow-slider__dot', 'width' ),
		'hide_arrows_mobile' => F::t( __( 'Hide arrows on phones', 'wee-core' ), 'controls', false, '.weelloow-slider__arrow', 'display:none', '', array( 'media' => 'mobile' ) ),
		'caption_bg' => F::c( __( 'Caption background', 'wee-core' ), 'captions', '.weelloow-slider__caption', 'background' ),
		'caption_color' => F::c( __( 'Caption colour', 'wee-core' ), 'captions', '.weelloow-slider__caption', 'color' ),
		'caption_size' => F::d( __( 'Caption font size', 'wee-core' ), 'captions', '.weelloow-slider__caption', 'font-size' ),
		'caption_align' => F::s( __( 'Caption alignment', 'wee-core' ), 'captions', array( '' => __( 'Theme default', 'wee-core' ), 'left' => __( 'Left', 'wee-core' ), 'center' => __( 'Centre', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ) ), '', '.weelloow-slider__caption', 'text-align' ),
		'caption_pad' => F::d( __( 'Caption padding', 'wee-core' ), 'captions', '.weelloow-slider__caption', 'padding' ),
		'el_easing' => F::m( __( 'Elastic bounce', 'wee-core' ), 'elastic', array( '' => __( 'Theme default', 'wee-core' ), 'soft' => __( 'Soft', 'wee-core' ), 'strong' => __( 'Strong', 'wee-core' ), 'none' => __( 'None (smooth)', 'wee-core' ) ), '', '.weelloow-slider--elastic .weelloow-slider__track', array( 'soft' => 'transition-timing-function:cubic-bezier(.34,1.3,.64,1)', 'strong' => 'transition-timing-function:cubic-bezier(.34,1.8,.64,1)', 'none' => 'transition-timing-function:ease' ) ),
		'el_speed' => F::n( __( 'Elastic transition speed (ms)', 'wee-core' ), 'elastic', '', '.weelloow-slider--elastic .weelloow-slider__track', 'transition-duration', 'ms', array( 'min' => 0, 'max' => 3000, 'step' => 50 ) ),
		'el_radius' => F::d( __( 'Elastic slider corner radius', 'wee-core' ), 'elastic', '.weelloow-slider--elastic', 'border-radius' ),
		'el_caption_bg' => F::c( __( 'Elastic caption background', 'wee-core' ), 'elastic', '.weelloow-slider--elastic .weelloow-slider__caption', 'background' ),
		'el_caption_color' => F::c( __( 'Elastic caption colour', 'wee-core' ), 'elastic', '.weelloow-slider--elastic .weelloow-slider__caption', 'color' ),
		'el_arrow_bg' => F::c( __( 'Elastic arrow background', 'wee-core' ), 'elastic', '.weelloow-slider--elastic .weelloow-slider__arrow', 'background' ),
		'el_dot_color' => F::c( __( 'Elastic dot colour', 'wee-core' ), 'elastic', '.weelloow-slider--elastic .weelloow-slider__dot', 'background' ),
	),
);
