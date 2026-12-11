<?php
/**
 * Options section extension: colors.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'palette' => __( 'Color Palette', 'wee-core' ),
		'global' => __( 'Global Colors', 'wee-core' ),
		'ui' => __( 'Buttons and Forms', 'wee-core' ),
	),
	'assign' => array(
		'primary' => 'palette',
		'secondary' => 'palette',
		'accent' => 'palette',
		'text' => 'palette',
		'background' => 'palette',
		'heading' => 'global',
		'link' => 'global',
		'link_hover' => 'global',
	),
	'fields' => array(
		'border' => F::c( __( 'Border colour', 'wee-core' ), 'global', ':root', '--weelloow-color-border' ),
		'hr' => F::c( __( 'Divider line colour', 'wee-core' ), 'global', 'hr,.wp-block-separator', 'border-color' ),
		'quote' => F::c( __( 'Quote bar colour', 'wee-core' ), 'global', 'blockquote,.wp-block-quote', 'border-left-color' ),
		'code_bg' => F::c( __( 'Code background', 'wee-core' ), 'global', 'code,pre', 'background' ),
		'btn_bg' => F::c( __( 'Button background', 'wee-core' ), 'ui', '.wp-element-button,.wp-block-button__link,button[type=submit],input[type=submit]', 'background-color' ),
		'btn_text' => F::c( __( 'Button text colour', 'wee-core' ), 'ui', '.wp-element-button,.wp-block-button__link,button[type=submit],input[type=submit]', 'color' ),
		'btn_hover_bg' => F::c( __( 'Button hover background', 'wee-core' ), 'ui', '.wp-element-button:hover,.wp-block-button__link:hover,button[type=submit]:hover,input[type=submit]:hover', 'background-color' ),
		'btn_hover_text' => F::c( __( 'Button hover text colour', 'wee-core' ), 'ui', '.wp-element-button:hover,.wp-block-button__link:hover,button[type=submit]:hover,input[type=submit]:hover', 'color' ),
		'btn_radius' => F::d( __( 'Button corner radius', 'wee-core' ), 'ui', '.wp-element-button,.wp-block-button__link,button[type=submit],input[type=submit]', 'border-radius' ),
		'btn_border' => F::c( __( 'Button border colour', 'wee-core' ), 'ui', '.wp-element-button,.wp-block-button__link,button[type=submit],input[type=submit]', 'border-color' ),
		'input_bg' => F::c( __( 'Form field background', 'wee-core' ), 'ui', 'input[type=text],input[type=email],input[type=url],input[type=search],input[type=tel],input[type=number],input[type=password],textarea,select', 'background-color' ),
		'input_text' => F::c( __( 'Form field text colour', 'wee-core' ), 'ui', 'input[type=text],input[type=email],input[type=url],input[type=search],input[type=tel],input[type=number],input[type=password],textarea,select', 'color' ),
		'input_border' => F::c( __( 'Form field border colour', 'wee-core' ), 'ui', 'input[type=text],input[type=email],input[type=url],input[type=search],input[type=tel],input[type=number],input[type=password],textarea,select', 'border-color' ),
		'input_radius' => F::d( __( 'Form field corner radius', 'wee-core' ), 'ui', 'input[type=text],input[type=email],input[type=url],input[type=search],input[type=tel],input[type=number],input[type=password],textarea,select', 'border-radius' ),
		'placeholder' => F::c( __( 'Placeholder colour', 'wee-core' ), 'ui', 'input::placeholder,textarea::placeholder', 'color' ),
	),
);
