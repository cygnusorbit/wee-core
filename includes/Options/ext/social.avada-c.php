<?php
/**
 * Options section extension (Avada parity layer): social.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'groups_add' => array(
		'boxes' => __( 'Icon Boxes', 'wee-core' ),
	),
	'assign' => array(
	),
	'fields' => array(
		'nofollow' => F::toggle( __( 'Add nofollow to social links', 'wee-core' ), false, array( 'group' => 'icons' ) ),
		'icon_border' => F::c( __( 'Icon border colour', 'wee-core' ), 'boxes', '.weelloow-social a', 'border-color' ),
		'icon_border_w' => F::d( __( 'Icon border thickness', 'wee-core' ), 'boxes', '.weelloow-social a', 'border-width' ),
		'tip_bg' => F::c( __( 'Tooltip background', 'wee-core' ), 'boxes', '.weelloow-social[class*="--tip-"] a::after', 'background' ),
		'tip_color' => F::c( __( 'Tooltip text colour', 'wee-core' ), 'boxes', '.weelloow-social[class*="--tip-"] a::after', 'color' ),
		'share_bg' => F::c( __( 'Sharing box background', 'wee-core' ), 'sharing', '.weelloow-share', 'background' ),
		'share_pad' => F::d( __( 'Sharing box padding', 'wee-core' ), 'sharing', '.weelloow-share', 'padding' ),
		'share_radius' => F::d( __( 'Sharing box corner radius', 'wee-core' ), 'sharing', '.weelloow-share', 'border-radius' ),
		'share_icon_size' => F::d( __( 'Sharing icon size', 'wee-core' ), 'sharing', '.weelloow-social--share', '--weelloow-social-size' ),
	),
	// css: tooltips are per location now (Social::classes, frontend.css avada-social v1).
);
