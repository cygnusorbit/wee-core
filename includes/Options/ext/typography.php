<?php
/**
 * Options section extension: typography.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'global' => __( 'Global Typography', 'wee-core' ),
		'body' => __( 'Body Typography', 'wee-core' ),
		'headings' => __( 'Heading Typography', 'wee-core' ),
		'custom' => __( 'Custom Fonts', 'wee-core' ),
		'scale' => __( 'Size Scale', 'wee-core' ),
	),
	'assign' => array(
		'mono_font_custom' => 'global',
		'accent_font_custom' => 'global',
		'set_headings_family' => 'global',
		'set_headings_weight' => 'global',
		'set_headings_size' => 'global',
		'set_headings_line_height' => 'global',
		'set_headings_spacing' => 'global',
		'set_headings_case' => 'global',
		'set_subheadings_family' => 'global',
		'set_subheadings_weight' => 'global',
		'set_subheadings_size' => 'global',
		'set_subheadings_line_height' => 'global',
		'set_subheadings_spacing' => 'global',
		'set_subheadings_case' => 'global',
		'set_lead_family' => 'global',
		'set_lead_weight' => 'global',
		'set_lead_size' => 'global',
		'set_lead_line_height' => 'global',
		'set_lead_spacing' => 'global',
		'set_lead_case' => 'global',
		'set_body_family' => 'global',
		'set_body_weight' => 'global',
		'set_body_size' => 'global',
		'set_body_line_height' => 'global',
		'set_body_spacing' => 'global',
		'set_body_case' => 'global',
		'set_small_family' => 'global',
		'set_small_weight' => 'global',
		'set_small_size' => 'global',
		'set_small_line_height' => 'global',
		'set_small_spacing' => 'global',
		'set_small_case' => 'global',
		'scale_s' => 'scale',
		'scale_m' => 'scale',
		'scale_l' => 'scale',
		'scale_xl' => 'scale',
		'scale_xxl' => 'scale',
		'body_font' => 'body',
		'body_font_custom' => 'body',
		'body_size' => 'body',
		'body_line_height' => 'body',
		'link_underline' => 'body',
		'heading_font' => 'headings',
		'heading_font_custom' => 'headings',
		'heading_weight' => 'headings',
		'heading_line_height' => 'headings',
		'h1_size' => 'headings',
		'h2_size' => 'headings',
		'h3_size' => 'headings',
		'h4_size' => 'headings',
		'h5_size' => 'headings',
		'h6_size' => 'headings',
	),
	'fields' => array(
		'google_url' => F::url( __( 'Google Fonts stylesheet', 'wee-core' ), '', array( 'desc' => __( 'Paste the link from fonts.google.com (https://fonts.googleapis.com/...). Then use the family name in the font fields.', 'wee-core' ), 'group' => 'global' ) ),
		'root_size' => F::d( __( 'Root font size', 'wee-core' ), 'global', 'html', 'font-size' ),
		'smoothing' => F::t( __( 'Smooth font rendering', 'wee-core' ), 'global', false, 'body', '-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale' ),
		'optimize_legibility' => F::t( __( 'Optimise legibility', 'wee-core' ), 'global', false, 'body', 'text-rendering:optimizeLegibility' ),
		'body_weight' => F::s( __( 'Body font weight', 'wee-core' ), 'body', array( '' => __( 'Theme default', 'wee-core' ), '300' => __( '300', 'wee-core' ), '400' => __( '400', 'wee-core' ), '500' => __( '500', 'wee-core' ) ), '', 'body', 'font-weight' ),
		'body_spacing' => F::d( __( 'Body letter spacing', 'wee-core' ), 'body', 'body', 'letter-spacing' ),
		'body_color' => F::c( __( 'Body text colour', 'wee-core' ), 'body', 'body', 'color' ),
		'p_margin' => F::d( __( 'Paragraph spacing', 'wee-core' ), 'body', 'p', 'margin-bottom' ),
		'small_size' => F::d( __( 'Small text size', 'wee-core' ), 'body', 'small,.has-small-font-size', 'font-size' ),
		'list_indent' => F::d( __( 'List indent', 'wee-core' ), 'body', 'ul,ol', 'padding-left' ),
		'list_gap' => F::d( __( 'Space between list items', 'wee-core' ), 'body', 'li', 'margin-bottom' ),
		'link_weight' => F::s( __( 'Link weight', 'wee-core' ), 'body', array( '' => __( 'Same as text', 'wee-core' ), '500' => __( '500', 'wee-core' ), '600' => __( '600', 'wee-core' ), '700' => __( '700', 'wee-core' ) ), '', 'a:where(:not(.wp-element-button))', 'font-weight' ),
		'quote_size' => F::d( __( 'Quote font size', 'wee-core' ), 'body', 'blockquote,.wp-block-quote', 'font-size' ),
		'quote_style' => F::s( __( 'Quote style', 'wee-core' ), 'body', array( '' => __( 'Theme default', 'wee-core' ), 'italic' => __( 'Italic', 'wee-core' ), 'normal' => __( 'Upright', 'wee-core' ) ), '', 'blockquote,.wp-block-quote', 'font-style' ),
		'code_font' => F::f( __( 'Code font', 'wee-core' ), 'body', 'code,pre,kbd' ),
		'heading_spacing' => F::d( __( 'Heading letter spacing', 'wee-core' ), 'headings', 'h1,h2,h3,h4,h5,h6', 'letter-spacing' ),
		'heading_transform' => F::s( __( 'Heading text case', 'wee-core' ), 'headings', array( '' => __( 'Theme default', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'capitalize' => __( 'Capitalise', 'wee-core' ), 'none' => __( 'As typed', 'wee-core' ) ), '', 'h1,h2,h3,h4,h5,h6', 'text-transform' ),
		'heading_margin' => F::d( __( 'Heading bottom margin', 'wee-core' ), 'headings', 'h1,h2,h3,h4,h5,h6', 'margin-bottom' ),
		'h1_weight' => F::s( __( 'H1 weight', 'wee-core' ), 'headings', array( '' => __( 'Same as headings', 'wee-core' ), '400' => __( '400', 'wee-core' ), '500' => __( '500', 'wee-core' ), '600' => __( '600', 'wee-core' ), '700' => __( '700', 'wee-core' ), '800' => __( '800', 'wee-core' ), '900' => __( '900', 'wee-core' ) ), '', 'h1', 'font-weight' ),
		'h1_line_height' => F::n( __( 'H1 line height', 'wee-core' ), 'headings', '', 'h1', 'line-height', '', array( 'min' => 0.8, 'max' => 2.5, 'step' => 0.05 ) ),
		'h2_weight' => F::s( __( 'H2 weight', 'wee-core' ), 'headings', array( '' => __( 'Same as headings', 'wee-core' ), '400' => __( '400', 'wee-core' ), '500' => __( '500', 'wee-core' ), '600' => __( '600', 'wee-core' ), '700' => __( '700', 'wee-core' ), '800' => __( '800', 'wee-core' ) ), '', 'h2', 'font-weight' ),
		'h1_color' => F::c( __( 'H1 colour', 'wee-core' ), 'headings', 'h1', 'color' ),
		'h2_color' => F::c( __( 'H2 colour', 'wee-core' ), 'headings', 'h2', 'color' ),
	),
	'hooks'  => static function ( array $v ): void {
		add_action(
			'wp_head',
			static function () use ( $v ): void {
				$url = $v['google_url'];

				if ( '' !== $url && 0 === strpos( $url, 'https://fonts.googleapis.com/' ) ) {
					$href = \WeeCore\Options\Parity\Privacy::font_href( $url );

					if ( $href === $url ) {
						echo '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
					}

					echo '<link rel="stylesheet" href="' . esc_url( $href ) . '">' . "\n";
				}

				echo \WeeCore\Options\Parity\Typo::font_faces( isset( $v['custom_fonts'] ) ? (string) $v['custom_fonts'] : '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
			},
			5
		);
	},
);
