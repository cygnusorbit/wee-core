<?php
/**
 * Options section extension (Avada parity layer): typography.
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
		'h1_family' => F::f( __( 'H1 font', 'wee-core' ), 'headings', 'h1' ),
		'h1_weight' => F::s( __( 'H1 weight', 'wee-core' ), 'headings', array( '' => __( 'Same as headings', 'wee-core' ), '300' => __( '300', 'wee-core' ), '400' => __( '400', 'wee-core' ), '500' => __( '500', 'wee-core' ), '600' => __( '600', 'wee-core' ), '700' => __( '700', 'wee-core' ), '800' => __( '800', 'wee-core' ) ), '', 'h1', 'font-weight' ),
		'h1_line_height' => F::n( __( 'H1 line height', 'wee-core' ), 'headings', '', 'h1', 'line-height', '', array( 'min' => 0.8, 'max' => 2.5, 'step' => 0.05 ) ),
		'h1_color' => F::c( __( 'H1 colour', 'wee-core' ), 'headings', 'h1', 'color' ),
		'h1_spacing' => F::d( __( 'H1 letter spacing', 'wee-core' ), 'headings', 'h1', 'letter-spacing' ),
		'h1_case' => F::s( __( 'H1 text case', 'wee-core' ), 'headings', array( '' => __( 'Theme default', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'capitalize' => __( 'Capitalise', 'wee-core' ), 'none' => __( 'As typed', 'wee-core' ) ), '', 'h1', 'text-transform' ),
		'h1_margin_top' => F::d( __( 'H1 margin above', 'wee-core' ), 'headings', 'h1', 'margin-top' ),
		'h1_margin_bottom' => F::d( __( 'H1 margin below', 'wee-core' ), 'headings', 'h1', 'margin-bottom' ),
		'h2_family' => F::f( __( 'H2 font', 'wee-core' ), 'headings', 'h2' ),
		'h2_weight' => F::s( __( 'H2 weight', 'wee-core' ), 'headings', array( '' => __( 'Same as headings', 'wee-core' ), '300' => __( '300', 'wee-core' ), '400' => __( '400', 'wee-core' ), '500' => __( '500', 'wee-core' ), '600' => __( '600', 'wee-core' ), '700' => __( '700', 'wee-core' ), '800' => __( '800', 'wee-core' ) ), '', 'h2', 'font-weight' ),
		'h2_line_height' => F::n( __( 'H2 line height', 'wee-core' ), 'headings', '', 'h2', 'line-height', '', array( 'min' => 0.8, 'max' => 2.5, 'step' => 0.05 ) ),
		'h2_color' => F::c( __( 'H2 colour', 'wee-core' ), 'headings', 'h2', 'color' ),
		'h2_spacing' => F::d( __( 'H2 letter spacing', 'wee-core' ), 'headings', 'h2', 'letter-spacing' ),
		'h2_case' => F::s( __( 'H2 text case', 'wee-core' ), 'headings', array( '' => __( 'Theme default', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'capitalize' => __( 'Capitalise', 'wee-core' ), 'none' => __( 'As typed', 'wee-core' ) ), '', 'h2', 'text-transform' ),
		'h2_margin_top' => F::d( __( 'H2 margin above', 'wee-core' ), 'headings', 'h2', 'margin-top' ),
		'h2_margin_bottom' => F::d( __( 'H2 margin below', 'wee-core' ), 'headings', 'h2', 'margin-bottom' ),
		'h3_family' => F::f( __( 'H3 font', 'wee-core' ), 'headings', 'h3' ),
		'h3_weight' => F::s( __( 'H3 weight', 'wee-core' ), 'headings', array( '' => __( 'Same as headings', 'wee-core' ), '300' => __( '300', 'wee-core' ), '400' => __( '400', 'wee-core' ), '500' => __( '500', 'wee-core' ), '600' => __( '600', 'wee-core' ), '700' => __( '700', 'wee-core' ), '800' => __( '800', 'wee-core' ) ), '', 'h3', 'font-weight' ),
		'h3_line_height' => F::n( __( 'H3 line height', 'wee-core' ), 'headings', '', 'h3', 'line-height', '', array( 'min' => 0.8, 'max' => 2.5, 'step' => 0.05 ) ),
		'h3_color' => F::c( __( 'H3 colour', 'wee-core' ), 'headings', 'h3', 'color' ),
		'h3_spacing' => F::d( __( 'H3 letter spacing', 'wee-core' ), 'headings', 'h3', 'letter-spacing' ),
		'h3_case' => F::s( __( 'H3 text case', 'wee-core' ), 'headings', array( '' => __( 'Theme default', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'capitalize' => __( 'Capitalise', 'wee-core' ), 'none' => __( 'As typed', 'wee-core' ) ), '', 'h3', 'text-transform' ),
		'h3_margin_top' => F::d( __( 'H3 margin above', 'wee-core' ), 'headings', 'h3', 'margin-top' ),
		'h3_margin_bottom' => F::d( __( 'H3 margin below', 'wee-core' ), 'headings', 'h3', 'margin-bottom' ),
		'h4_family' => F::f( __( 'H4 font', 'wee-core' ), 'headings', 'h4' ),
		'h4_weight' => F::s( __( 'H4 weight', 'wee-core' ), 'headings', array( '' => __( 'Same as headings', 'wee-core' ), '300' => __( '300', 'wee-core' ), '400' => __( '400', 'wee-core' ), '500' => __( '500', 'wee-core' ), '600' => __( '600', 'wee-core' ), '700' => __( '700', 'wee-core' ), '800' => __( '800', 'wee-core' ) ), '', 'h4', 'font-weight' ),
		'h4_line_height' => F::n( __( 'H4 line height', 'wee-core' ), 'headings', '', 'h4', 'line-height', '', array( 'min' => 0.8, 'max' => 2.5, 'step' => 0.05 ) ),
		'h4_color' => F::c( __( 'H4 colour', 'wee-core' ), 'headings', 'h4', 'color' ),
		'h4_spacing' => F::d( __( 'H4 letter spacing', 'wee-core' ), 'headings', 'h4', 'letter-spacing' ),
		'h4_case' => F::s( __( 'H4 text case', 'wee-core' ), 'headings', array( '' => __( 'Theme default', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'capitalize' => __( 'Capitalise', 'wee-core' ), 'none' => __( 'As typed', 'wee-core' ) ), '', 'h4', 'text-transform' ),
		'h4_margin_top' => F::d( __( 'H4 margin above', 'wee-core' ), 'headings', 'h4', 'margin-top' ),
		'h4_margin_bottom' => F::d( __( 'H4 margin below', 'wee-core' ), 'headings', 'h4', 'margin-bottom' ),
		'h5_family' => F::f( __( 'H5 font', 'wee-core' ), 'headings', 'h5' ),
		'h5_weight' => F::s( __( 'H5 weight', 'wee-core' ), 'headings', array( '' => __( 'Same as headings', 'wee-core' ), '300' => __( '300', 'wee-core' ), '400' => __( '400', 'wee-core' ), '500' => __( '500', 'wee-core' ), '600' => __( '600', 'wee-core' ), '700' => __( '700', 'wee-core' ), '800' => __( '800', 'wee-core' ) ), '', 'h5', 'font-weight' ),
		'h5_line_height' => F::n( __( 'H5 line height', 'wee-core' ), 'headings', '', 'h5', 'line-height', '', array( 'min' => 0.8, 'max' => 2.5, 'step' => 0.05 ) ),
		'h5_color' => F::c( __( 'H5 colour', 'wee-core' ), 'headings', 'h5', 'color' ),
		'h5_spacing' => F::d( __( 'H5 letter spacing', 'wee-core' ), 'headings', 'h5', 'letter-spacing' ),
		'h5_case' => F::s( __( 'H5 text case', 'wee-core' ), 'headings', array( '' => __( 'Theme default', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'capitalize' => __( 'Capitalise', 'wee-core' ), 'none' => __( 'As typed', 'wee-core' ) ), '', 'h5', 'text-transform' ),
		'h5_margin_top' => F::d( __( 'H5 margin above', 'wee-core' ), 'headings', 'h5', 'margin-top' ),
		'h5_margin_bottom' => F::d( __( 'H5 margin below', 'wee-core' ), 'headings', 'h5', 'margin-bottom' ),
		'h6_family' => F::f( __( 'H6 font', 'wee-core' ), 'headings', 'h6' ),
		'h6_weight' => F::s( __( 'H6 weight', 'wee-core' ), 'headings', array( '' => __( 'Same as headings', 'wee-core' ), '300' => __( '300', 'wee-core' ), '400' => __( '400', 'wee-core' ), '500' => __( '500', 'wee-core' ), '600' => __( '600', 'wee-core' ), '700' => __( '700', 'wee-core' ), '800' => __( '800', 'wee-core' ) ), '', 'h6', 'font-weight' ),
		'h6_line_height' => F::n( __( 'H6 line height', 'wee-core' ), 'headings', '', 'h6', 'line-height', '', array( 'min' => 0.8, 'max' => 2.5, 'step' => 0.05 ) ),
		'h6_color' => F::c( __( 'H6 colour', 'wee-core' ), 'headings', 'h6', 'color' ),
		'h6_spacing' => F::d( __( 'H6 letter spacing', 'wee-core' ), 'headings', 'h6', 'letter-spacing' ),
		'h6_case' => F::s( __( 'H6 text case', 'wee-core' ), 'headings', array( '' => __( 'Theme default', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'capitalize' => __( 'Capitalise', 'wee-core' ), 'none' => __( 'As typed', 'wee-core' ) ), '', 'h6', 'text-transform' ),
		'h6_margin_top' => F::d( __( 'H6 margin above', 'wee-core' ), 'headings', 'h6', 'margin-top' ),
		'h6_margin_bottom' => F::d( __( 'H6 margin below', 'wee-core' ), 'headings', 'h6', 'margin-bottom' ),
		'ptitle_family' => F::f( __( 'Post title font', 'wee-core' ), 'headings', '.wp-block-post-title,.wp-block-post-title a' ),
		'ptitle_size' => F::d( __( 'Post title size', 'wee-core' ), 'headings', '.wp-block-post-title,.wp-block-post-title a', 'font-size' ),
		'ptitle_weight' => F::s( __( 'Post title weight', 'wee-core' ), 'headings', array( '' => __( 'Same as headings', 'wee-core' ), '300' => __( '300', 'wee-core' ), '400' => __( '400', 'wee-core' ), '500' => __( '500', 'wee-core' ), '600' => __( '600', 'wee-core' ), '700' => __( '700', 'wee-core' ), '800' => __( '800', 'wee-core' ) ), '', '.wp-block-post-title,.wp-block-post-title a', 'font-weight' ),
		'ptitle_line_height' => F::n( __( 'Post title line height', 'wee-core' ), 'headings', '', '.wp-block-post-title,.wp-block-post-title a', 'line-height', '', array( 'min' => 0.8, 'max' => 2.5, 'step' => 0.05 ) ),
		'ptitle_color' => F::c( __( 'Post title colour', 'wee-core' ), 'headings', '.wp-block-post-title,.wp-block-post-title a', 'color' ),
		'ptitle_case' => F::s( __( 'Post title text case', 'wee-core' ), 'headings', array( '' => __( 'Theme default', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'capitalize' => __( 'Capitalise', 'wee-core' ), 'none' => __( 'As typed', 'wee-core' ) ), '', '.wp-block-post-title,.wp-block-post-title a', 'text-transform' ),
		'pextra_family' => F::f( __( 'Post title extras font (widgets, lists)', 'wee-core' ), 'headings', '.widget-title,.wp-block-widget-group>.wp-block-heading,.wp-block-latest-posts__post-title' ),
		'pextra_size' => F::d( __( 'Post title extras size', 'wee-core' ), 'headings', '.widget-title,.wp-block-widget-group>.wp-block-heading,.wp-block-latest-posts__post-title', 'font-size' ),
		'pextra_weight' => F::s( __( 'Post title extras weight', 'wee-core' ), 'headings', array( '' => __( 'Same as headings', 'wee-core' ), '300' => __( '300', 'wee-core' ), '400' => __( '400', 'wee-core' ), '500' => __( '500', 'wee-core' ), '600' => __( '600', 'wee-core' ), '700' => __( '700', 'wee-core' ), '800' => __( '800', 'wee-core' ) ), '', '.widget-title,.wp-block-widget-group>.wp-block-heading,.wp-block-latest-posts__post-title', 'font-weight' ),
		'pextra_color' => F::c( __( 'Post title extras colour', 'wee-core' ), 'headings', '.widget-title,.wp-block-widget-group>.wp-block-heading,.wp-block-latest-posts__post-title', 'color' ),
		'adobe_id' => F::text( __( 'Adobe Fonts project ID', 'wee-core' ), '', array( 'desc' => __( 'The ID of your Adobe Fonts web project. Use the family names in the font fields.', 'wee-core' ), 'group' => 'custom' ) ),
		'link_line' => F::s( __( 'Link text decoration line', 'wee-core' ), 'body', array( '' => __( 'Theme default', 'wee-core' ), 'underline' => __( 'Underline', 'wee-core' ), 'overline' => __( 'Overline', 'wee-core' ), 'line-through' => __( 'Line through', 'wee-core' ), 'none' => __( 'None', 'wee-core' ) ), '', 'a:where(:not(.wp-element-button))', 'text-decoration-line' ),
		'link_style' => F::s( __( 'Link text decoration style', 'wee-core' ), 'body', array( '' => __( 'Theme default', 'wee-core' ), 'solid' => __( 'Solid', 'wee-core' ), 'dashed' => __( 'Dashed', 'wee-core' ), 'dotted' => __( 'Dotted', 'wee-core' ), 'wavy' => __( 'Wavy', 'wee-core' ), 'double' => __( 'Double', 'wee-core' ) ), '', 'a:where(:not(.wp-element-button))', 'text-decoration-style' ),
		'link_thickness' => F::d( __( 'Link text decoration thickness', 'wee-core' ), 'body', 'a:where(:not(.wp-element-button))', 'text-decoration-thickness' ),
		'link_line_hover' => F::s( __( 'Link hover decoration line', 'wee-core' ), 'body', array( '' => __( 'Theme default', 'wee-core' ), 'underline' => __( 'Underline', 'wee-core' ), 'overline' => __( 'Overline', 'wee-core' ), 'line-through' => __( 'Line through', 'wee-core' ), 'none' => __( 'None', 'wee-core' ) ), '', 'a:where(:not(.wp-element-button)):hover', 'text-decoration-line' ),
		'link_style_hover' => F::s( __( 'Link hover decoration style', 'wee-core' ), 'body', array( '' => __( 'Theme default', 'wee-core' ), 'solid' => __( 'Solid', 'wee-core' ), 'dashed' => __( 'Dashed', 'wee-core' ), 'dotted' => __( 'Dotted', 'wee-core' ), 'wavy' => __( 'Wavy', 'wee-core' ), 'double' => __( 'Double', 'wee-core' ) ), '', 'a:where(:not(.wp-element-button)):hover', 'text-decoration-style' ),
		'link_thickness_hover' => F::d( __( 'Link hover decoration thickness', 'wee-core' ), 'body', 'a:where(:not(.wp-element-button)):hover', 'text-decoration-thickness' ),
		'link_offset' => F::d( __( 'Link underline offset', 'wee-core' ), 'body', 'a:where(:not(.wp-element-button))', 'text-underline-offset' ),
	),
	'hooks' => static function ( array $v ): void {
		if ( isset( $v['adobe_id'] ) && '' !== (string) $v['adobe_id'] ) {
			\WeeCore\Options\Parity\ThemeCore::adobe_fonts( (string) $v['adobe_id'] );
		}
	},
);
