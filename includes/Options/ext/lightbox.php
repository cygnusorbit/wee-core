<?php
/**
 * Options section extension: lightbox.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'general' => __( 'General', 'wee-core' ),
		'appearance' => __( 'Appearance', 'wee-core' ),
		'toolbar' => __( 'Toolbar', 'wee-core' ),
		'arrows' => __( 'Arrows', 'wee-core' ),
		'caption' => __( 'Title and Caption', 'wee-core' ),
	),
	'assign' => array(
		'enabled' => 'general',
		'scope' => 'general',
		'group' => 'general',
		'overlay_close' => 'general',
		'opacity' => 'appearance',
		'caption' => 'caption',
	),
	'fields' => array(
		'overlay_color' => F::c( __( 'Background colour', 'wee-core' ), 'appearance', '.weelloow-lb', 'background' ),
		'img_radius' => F::d( __( 'Image corner radius', 'wee-core' ), 'appearance', '.weelloow-lb img', 'border-radius' ),
		'img_max' => F::d( __( 'Image maximum height', 'wee-core' ), 'appearance', '.weelloow-lb img', 'max-height' ),
		'img_border' => F::c( __( 'Image border colour', 'wee-core' ), 'appearance', '.weelloow-lb img', 'border-color' ),
		'img_shadow' => F::t( __( 'Image shadow', 'wee-core' ), 'appearance', false, '.weelloow-lb img', 'box-shadow:0 10px 40px rgba(0,0,0,.5)' ),
		'lb_pad' => F::d( __( 'Space around the image', 'wee-core' ), 'appearance', '.weelloow-lb', 'padding' ),
		'close_size' => F::d( __( 'Close button size', 'wee-core' ), 'toolbar', '.weelloow-lb__close', 'font-size' ),
		'close_color' => F::c( __( 'Close button colour', 'wee-core' ), 'toolbar', '.weelloow-lb__close', 'color' ),
		'close_bg' => F::c( __( 'Close button background', 'wee-core' ), 'toolbar', '.weelloow-lb__close', 'background' ),
		'close_radius' => F::d( __( 'Close button corner radius', 'wee-core' ), 'toolbar', '.weelloow-lb__close', 'border-radius' ),
		'arrow_size' => F::d( __( 'Arrow size', 'wee-core' ), 'arrows', '.weelloow-lb__prev,.weelloow-lb__next', 'font-size' ),
		'arrow_color' => F::c( __( 'Arrow colour', 'wee-core' ), 'arrows', '.weelloow-lb__prev,.weelloow-lb__next', 'color' ),
		'arrow_bg' => F::c( __( 'Arrow background', 'wee-core' ), 'arrows', '.weelloow-lb__prev,.weelloow-lb__next', 'background' ),
		'arrow_radius' => F::d( __( 'Arrow corner radius', 'wee-core' ), 'arrows', '.weelloow-lb__prev,.weelloow-lb__next', 'border-radius' ),
		'arrow_mobile_hide' => F::t( __( 'Hide arrows on phones', 'wee-core' ), 'arrows', false, '.lb3 .weelloow-lb__prev,.lb3 .weelloow-lb__next', 'display:none', '', array( 'media' => 'mobile' ) ),
		'cap_color' => F::c( __( 'Caption colour', 'wee-core' ), 'caption', '.weelloow-lb__caption', 'color' ),
		'cap_bg' => F::c( __( 'Caption background', 'wee-core' ), 'caption', '.weelloow-lb__caption', 'background' ),
		'cap_align' => F::s( __( 'Caption alignment', 'wee-core' ), 'caption', array( '' => __( 'Centre', 'wee-core' ), 'left' => __( 'Left', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ) ), '', '.weelloow-lb__caption', 'text-align' ),
		'cap_pad' => F::d( __( 'Caption padding', 'wee-core' ), 'caption', '.weelloow-lb__caption', 'padding' ),
	),
);
