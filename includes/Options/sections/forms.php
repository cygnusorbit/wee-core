<?php
/**
 * Options section: Forms (inputs and buttons across the site).
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Forms', 'wee-core' ),
	'icon'   => 'dashicons-feedback',
	'order'  => 125,
	'fields' => array(
		'input_bg'       => F::color( __( 'Field background', 'wee-core' ) ),
		'input_text'     => F::color( __( 'Field text colour', 'wee-core' ) ),
		'border_color'   => F::color( __( 'Field border colour', 'wee-core' ) ),
		'border_width'   => F::dim( __( 'Field border width', 'wee-core' ) ),
		'radius'         => F::dim( __( 'Field corner radius', 'wee-core' ) ),
		'height'         => F::dim( __( 'Field minimum height', 'wee-core' ) ),
		'focus'          => F::color( __( 'Field border colour on focus', 'wee-core' ) ),
		'label_weight'   => F::select(
			__( 'Label font weight', 'wee-core' ),
			array(
				'inherit' => __( 'Theme default', 'wee-core' ),
				'400'     => '400',
				'600'     => '600',
				'700'     => '700',
			),
			'inherit'
		),
		'btn_bg'         => F::color( __( 'Button background', 'wee-core' ) ),
		'btn_text'       => F::color( __( 'Button text colour', 'wee-core' ) ),
		'btn_hover_bg'   => F::color( __( 'Button hover background', 'wee-core' ) ),
		'btn_hover_text' => F::color( __( 'Button hover text colour', 'wee-core' ) ),
		'btn_radius'     => F::dim( __( 'Button corner radius', 'wee-core' ) ),
		'btn_pad_y'      => F::dim( __( 'Button vertical padding', 'wee-core' ) ),
		'btn_pad_x'      => F::dim( __( 'Button horizontal padding', 'wee-core' ) ),
	),
	'css'    => static function ( array $v ): string {
		$s     = '.wp-site-blocks ';
		$in    = array();
		$focus = array();

		foreach ( array( 'text', 'email', 'url', 'tel', 'number', 'password', 'search' ) as $t ) {
			$in[]    = $s . 'input[type=' . $t . ']';
			$focus[] = $s . 'input[type=' . $t . ']:focus';
		}

		$in[]    = $s . 'textarea';
		$in[]    = $s . 'select';
		$focus[] = $s . 'textarea:focus';
		$focus[] = $s . 'select:focus';
		$fields  = implode( ',', $in );
		$btn     = $s . 'button[type=submit],' . $s . 'input[type=submit],' . $s . '.wp-element-button,' . $s . '.wp-block-button__link';
		$hover   = $s . 'button[type=submit]:hover,' . $s . 'input[type=submit]:hover,' . $s . '.wp-element-button:hover,' . $s . '.wp-block-button__link:hover';

		$css  = F::rule(
			$fields,
			array(
				'background'    => $v['input_bg'],
				'color'         => $v['input_text'],
				'border-color'  => $v['border_color'],
				'border-width'  => trim( str_replace( '|', ' ', (string) $v['border_width'] ) ),
				'border-radius' => is_numeric( $v['radius'] ) ? $v['radius'] . 'px' : $v['radius'],
				'min-height'    => $v['height'],
			)
		);
		$css .= '' !== $v['border_width'] || '' !== $v['border_color'] ? $fields . '{border-style:solid}' : '';
		$css .= F::rule( implode( ',', $focus ), array( 'border-color' => $v['focus'] ) );
		$css .= 'inherit' !== $v['label_weight'] ? $s . 'label{font-weight:' . $v['label_weight'] . '}' : '';
		$css .= F::rule(
			$btn,
			array(
				'background'     => $v['btn_bg'],
				'color'          => $v['btn_text'],
				'border-radius'  => $v['btn_radius'],
				'padding-top'    => $v['btn_pad_y'],
				'padding-bottom' => $v['btn_pad_y'],
				'padding-left'   => $v['btn_pad_x'],
				'padding-right'  => $v['btn_pad_x'],
			)
		);

		return $css . F::rule(
			$hover,
			array(
				'background' => $v['btn_hover_bg'],
				'color'      => $v['btn_hover_text'],
			)
		);
	},
);
