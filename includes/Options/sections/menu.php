<?php
/**
 * Options section: Menu (the main navigation block).
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Menu', 'wee-core' ),
	'icon'   => 'dashicons-menu',
	'order'  => 55,
	'fields' => array(
		'font_size'       => F::dim( __( 'Link font size', 'wee-core' ), '', array( 'desc' => __( 'Leave empty to use the theme size.', 'wee-core' ) ) ),
		'weight'          => F::select(
			__( 'Link font weight', 'wee-core' ),
			array(
				'inherit' => __( 'Theme default', 'wee-core' ),
				'400'     => '400',
				'500'     => '500',
				'600'     => '600',
				'700'     => '700',
			),
			'inherit'
		),
		'uppercase'       => F::toggle( __( 'Uppercase links', 'wee-core' ), false ),
		'gap'             => F::dim( __( 'Space between links', 'wee-core' ) ),
		'color'           => F::color( __( 'Link colour', 'wee-core' ) ),
		'hover'           => F::color( __( 'Main Menu Font Hover/Active Color', 'wee-core' ) ),
		'active'          => F::color( __( 'Current page colour', 'wee-core' ) ),
		'underline_hover' => F::toggle( __( 'Underline on hover', 'wee-core' ), false ),
		'hide_arrows'     => F::toggle( __( 'Hide sub-menu arrows', 'wee-core' ), false ),
		'sub_bg'          => F::color( __( 'Main Menu Dropdown Background Color', 'wee-core' ) ),
		'sub_text'        => F::color( __( 'Main Menu Dropdown Font Color', 'wee-core' ) ),
		'sub_border'      => F::color( __( 'Sub-menu border colour', 'wee-core' ) ),
	),
	'css'    => static function ( array $v ): string {
		$n    = '.wp-block-navigation';
		$link = $n . ' .wp-block-navigation-item__content';
		$css  = '';

		if ( '' !== $v['font_size'] ) {
			$css .= $n . '{font-size:' . $v['font_size'] . '}';
		}

		if ( 'inherit' !== $v['weight'] ) {
			$css .= $link . '{font-weight:' . $v['weight'] . '}';
		}

		if ( '1' === $v['uppercase'] ) {
			$css .= $link . '{text-transform:uppercase;letter-spacing:.04em}';
		}

		if ( '' !== $v['gap'] ) {
			$css .= 'body ' . $n . ',body ' . $n . '__container{gap:' . $v['gap'] . '}';
		}

		if ( '' !== $v['color'] ) {
			$css .= $link . '{color:' . $v['color'] . '}';
		}

		if ( '' !== $v['hover'] ) {
			$css .= $link . ':hover,' . $link . ':focus{color:' . $v['hover'] . '}';
		}

		if ( '' !== $v['active'] ) {
			$css .= $n . ' .current-menu-item>' . $link . '{color:' . $v['active'] . '}';
		}

		if ( '1' === $v['underline_hover'] ) {
			$css .= $link . '{text-decoration:none}' . $link . ':hover{text-decoration:underline}';
		}

		if ( '1' === $v['hide_arrows'] ) {
			$css .= $n . '__submenu-icon{display:none}';
		}

		$sub = $n . '__submenu-container';

		if ( '' !== $v['sub_bg'] ) {
			$css .= $sub . '{background:' . $v['sub_bg'] . '}';
		}

		if ( '' !== $v['sub_text'] ) {
			$css .= $sub . ' a{color:' . $v['sub_text'] . '}';
		}

		if ( '' !== $v['sub_border'] ) {
			$css .= $sub . '{border-color:' . $v['sub_border'] . '}';
		}

		return $css;
	},
);
