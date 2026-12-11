<?php
/**
 * Options section extension (Avada parity layer): footer.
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
		'top_icon' => F::choice( __( 'Button symbol', 'wee-core' ), array( 'arrow' => __( 'Arrow', 'wee-core' ), 'chevron' => __( 'Chevron', 'wee-core' ), 'text' => __( 'Text only', 'wee-core' ) ), 'arrow', array( 'jskey' => 'topIcon', 'group' => 'top' ) ),
		'top_instant' => F::tj( __( 'Jump to the top without scrolling animation', 'wee-core' ), 'top', 'topInstant', false, array( 'depends' => array( 'back_to_top' => '1' ) ) ),
		'top_border' => F::c( __( 'Button border colour', 'wee-core' ), 'top', '.weelloow-top', 'border-color' ),
		'top_border_w' => F::d( __( 'Button border thickness', 'wee-core' ), 'top', '.weelloow-top', 'border-width' ),
		'top_pad' => F::d( __( 'Button padding', 'wee-core' ), 'top', '.weelloow-top', 'padding' ),
		'top_font' => F::d( __( 'Symbol size', 'wee-core' ), 'top', '.weelloow-top', 'font-size' ),
		'top_pulse' => F::tb( __( 'Gentle pulse', 'wee-core' ), 'top', 'weelloow-top-pulse', false ),
	),
);
