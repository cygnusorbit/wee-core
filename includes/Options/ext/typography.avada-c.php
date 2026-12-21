<?php
/**
 * Options section extension (Avada parity layer C, patch 275): typography, field for field.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	// avada-typography v1
	'descs' => array(
		'sets_box'             => __( 'Set your global typography sets. The sets defined here can be used from other global options, and element options. Each of the options within these sets can be individually overridden in options using the sets. IMPORTANT NOTE: If a global set that is used by other options gets deleted, these corresponding options will display the default font. Typography sets are internally stored with a fixed counter. Thus, adding a new set after deleting an old one, will set the same internal name to the new set.', 'wee-core' ),
		'body_typo'            => __( 'These settings control the typography for all body text.', 'wee-core' ),
		'link_underline'       => __( 'Turn on to enable text decoration on general links.', 'wee-core' ),
		'link_exclusions'      => __( 'Choose which elements should be excluded from the link decoration.', 'wee-core' ),
		'link_line'            => __( 'Controls the text decoration line of all general links.', 'wee-core' ),
		'link_style'           => __( 'Controls the text decoration style of all general links.', 'wee-core' ),
		'link_thickness'       => __( 'Controls the text decoration line thickness of all general links. Can be set in px, em or rem. Ex: 2px. Enter value including any valid CSS unit, ex: 1px.', 'wee-core' ),
		'link_offset'          => __( 'Controls the text decoration underline offset of all general links. Enter value including any valid CSS unit, ex: auto.', 'wee-core' ),
		'link_line_hover'      => __( 'Controls the text hover decoration line of all general links.', 'wee-core' ),
		'link_style_hover'     => __( 'Controls the text hover decoration style of all general links.', 'wee-core' ),
		'link_thickness_hover' => __( 'Controls the text hover decoration line thickness of all general links. Can be set in px, em or rem. Ex: 2px. Enter value including any valid CSS unit, ex: 1px.', 'wee-core' ),
		'link_offset_hover'    => __( 'Controls the text hover decoration underline offset of all general links. Enter value including any valid CSS unit, ex: auto.', 'wee-core' ),
		'h1_typo' => __( 'These settings control the typography for all H1 headings.', 'wee-core' ),
		'h2_typo' => __( 'These settings control the typography for all H2 headings.', 'wee-core' ),
		'h3_typo' => __( 'These settings control the typography for all H3 headings.', 'wee-core' ),
		'h4_typo' => __( 'These settings control the typography for all H4 headings.', 'wee-core' ),
		'h5_typo' => __( 'These settings control the typography for all H5 headings.', 'wee-core' ),
		'h6_typo' => __( 'These settings control the typography for all H6 headings.', 'wee-core' ),
		'ptitle_typo'          => __( 'These settings control the typography of all post titles including archive and single posts.IMPORTANT: On archive pages and in blog elements the linked post titles will use link color.', 'wee-core' ),
		'pextra_typo'          => __( 'These settings control the typography of single post title extras such as "Comments", "Related Posts or Projects" and "Author Titles"', 'wee-core' ),
		'custom_fonts'         => __( 'Upload a custom font to use throughout the site. All files are not necessary but are recommended for full browser support. You can upload as many custom fonts as you need. Click the "Add" button for additional upload boxes.', 'wee-core' ),
		'adobe_id'             => __( 'Enter the Adobe Fonts (formerly TypeKit) Web Project ID. You will need to save and reload the page.', 'wee-core' ),
	),
	'deps' => array(
		'body_font_custom'     => array(),
		'heading_font_custom'  => array(),
		'link_exclusions'      => array( 'link_underline' => '1' ),
		'link_line'            => array( 'link_underline' => '1' ),
		'link_style'           => array( 'link_underline' => '1' ),
		'link_thickness'       => array( 'link_underline' => '1' ),
		'link_offset'          => array( 'link_underline' => '1' ),
		'link_line_hover'      => array( 'link_underline' => '1' ),
		'link_style_hover'     => array( 'link_underline' => '1' ),
		'link_thickness_hover' => array( 'link_underline' => '1' ),
		'link_offset_hover'    => array( 'link_underline' => '1' ),
	),
	'field_order' => array(
		'sets_box', 'set_headings_family', 'set_headings_weight', 'set_headings_size', 'set_headings_line_height', 'set_headings_spacing', 'set_headings_case', 'set_subheadings_family', 'set_subheadings_weight', 'set_subheadings_size', 'set_subheadings_line_height', 'set_subheadings_spacing', 'set_subheadings_case', 'set_lead_family', 'set_lead_weight', 'set_lead_size', 'set_lead_line_height', 'set_lead_spacing', 'set_lead_case', 'set_body_family', 'set_body_weight', 'set_body_size', 'set_body_line_height', 'set_body_spacing', 'set_body_case', 'set_small_family', 'set_small_weight', 'set_small_size', 'set_small_line_height', 'set_small_spacing', 'set_small_case',
		'note_body', 'body_typo', 'body_font_custom', 'body_weight', 'body_size', 'body_line_height', 'body_spacing', 'body_color',
		'link_underline', 'link_exclusions', 'link_line', 'link_style', 'link_thickness', 'link_offset', 'link_line_hover', 'link_style_hover', 'link_thickness_hover', 'link_offset_hover',
		'note_heads', 'h1_typo', 'h1_family', 'h1_weight', 'h1_size', 'h1_line_height', 'h1_spacing', 'h1_margin_top', 'h1_margin_bottom', 'h1_case', 'h1_color', 'h2_typo', 'h2_family', 'h2_weight', 'h2_size', 'h2_line_height', 'h2_spacing', 'h2_margin_top', 'h2_margin_bottom', 'h2_case', 'h2_color', 'h3_typo', 'h3_family', 'h3_weight', 'h3_size', 'h3_line_height', 'h3_spacing', 'h3_margin_top', 'h3_margin_bottom', 'h3_case', 'h3_color', 'h4_typo', 'h4_family', 'h4_weight', 'h4_size', 'h4_line_height', 'h4_spacing', 'h4_margin_top', 'h4_margin_bottom', 'h4_case', 'h4_color', 'h5_typo', 'h5_family', 'h5_weight', 'h5_size', 'h5_line_height', 'h5_spacing', 'h5_margin_top', 'h5_margin_bottom', 'h5_case', 'h5_color', 'h6_typo', 'h6_family', 'h6_weight', 'h6_size', 'h6_line_height', 'h6_spacing', 'h6_margin_top', 'h6_margin_bottom', 'h6_case', 'h6_color',
		'ptitle_typo', 'ptitle_family', 'ptitle_weight', 'ptitle_size', 'ptitle_line_height', 'ptitle_spacing', 'ptitle_case', 'ptitle_color',
		'pextra_typo', 'pextra_family', 'pextra_weight', 'pextra_size', 'pextra_lh', 'pextra_spacing', 'pextra_case', 'pextra_color',
		'note_custom', 'custom_fonts', 'adobe_id',
	),
	'fields_override' => array(
		'body_weight'      => F::s( __( 'Body font weight', 'wee-core' ), 'body', array( '' => __( 'Default', 'wee-core' ), '100' => '100', '200' => '200', '300' => '300', '400' => '400', '500' => '500', '600' => '600', '700' => '700', '800' => '800', '900' => '900' ), '', 'body', 'font-weight' ),
		'h1_weight' => F::s( __( 'H1 weight', 'wee-core' ), 'headings', array( '' => __( 'Default', 'wee-core' ), '100' => '100', '200' => '200', '300' => '300', '400' => '400', '500' => '500', '600' => '600', '700' => '700', '800' => '800', '900' => '900' ), '', 'h1', 'font-weight' ),
		'h1_case' => F::s( __( 'H1 text case', 'wee-core' ), 'headings', array( '' => __( 'Default', 'wee-core' ), 'none' => __( 'None', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'lowercase' => __( 'Lowercase', 'wee-core' ), 'capitalize' => __( 'Capitalize', 'wee-core' ) ), '', 'h1', 'text-transform' ),
		'h2_weight' => F::s( __( 'H2 weight', 'wee-core' ), 'headings', array( '' => __( 'Default', 'wee-core' ), '100' => '100', '200' => '200', '300' => '300', '400' => '400', '500' => '500', '600' => '600', '700' => '700', '800' => '800', '900' => '900' ), '', 'h2', 'font-weight' ),
		'h2_case' => F::s( __( 'H2 text case', 'wee-core' ), 'headings', array( '' => __( 'Default', 'wee-core' ), 'none' => __( 'None', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'lowercase' => __( 'Lowercase', 'wee-core' ), 'capitalize' => __( 'Capitalize', 'wee-core' ) ), '', 'h2', 'text-transform' ),
		'h3_weight' => F::s( __( 'H3 weight', 'wee-core' ), 'headings', array( '' => __( 'Default', 'wee-core' ), '100' => '100', '200' => '200', '300' => '300', '400' => '400', '500' => '500', '600' => '600', '700' => '700', '800' => '800', '900' => '900' ), '', 'h3', 'font-weight' ),
		'h3_case' => F::s( __( 'H3 text case', 'wee-core' ), 'headings', array( '' => __( 'Default', 'wee-core' ), 'none' => __( 'None', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'lowercase' => __( 'Lowercase', 'wee-core' ), 'capitalize' => __( 'Capitalize', 'wee-core' ) ), '', 'h3', 'text-transform' ),
		'h4_weight' => F::s( __( 'H4 weight', 'wee-core' ), 'headings', array( '' => __( 'Default', 'wee-core' ), '100' => '100', '200' => '200', '300' => '300', '400' => '400', '500' => '500', '600' => '600', '700' => '700', '800' => '800', '900' => '900' ), '', 'h4', 'font-weight' ),
		'h4_case' => F::s( __( 'H4 text case', 'wee-core' ), 'headings', array( '' => __( 'Default', 'wee-core' ), 'none' => __( 'None', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'lowercase' => __( 'Lowercase', 'wee-core' ), 'capitalize' => __( 'Capitalize', 'wee-core' ) ), '', 'h4', 'text-transform' ),
		'h5_weight' => F::s( __( 'H5 weight', 'wee-core' ), 'headings', array( '' => __( 'Default', 'wee-core' ), '100' => '100', '200' => '200', '300' => '300', '400' => '400', '500' => '500', '600' => '600', '700' => '700', '800' => '800', '900' => '900' ), '', 'h5', 'font-weight' ),
		'h5_case' => F::s( __( 'H5 text case', 'wee-core' ), 'headings', array( '' => __( 'Default', 'wee-core' ), 'none' => __( 'None', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'lowercase' => __( 'Lowercase', 'wee-core' ), 'capitalize' => __( 'Capitalize', 'wee-core' ) ), '', 'h5', 'text-transform' ),
		'h6_weight' => F::s( __( 'H6 weight', 'wee-core' ), 'headings', array( '' => __( 'Default', 'wee-core' ), '100' => '100', '200' => '200', '300' => '300', '400' => '400', '500' => '500', '600' => '600', '700' => '700', '800' => '800', '900' => '900' ), '', 'h6', 'font-weight' ),
		'h6_case' => F::s( __( 'H6 text case', 'wee-core' ), 'headings', array( '' => __( 'Default', 'wee-core' ), 'none' => __( 'None', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'lowercase' => __( 'Lowercase', 'wee-core' ), 'capitalize' => __( 'Capitalize', 'wee-core' ) ), '', 'h6', 'text-transform' ),
		'ptitle_weight'    => F::s( __( 'Post title weight', 'wee-core' ), 'headings', array( '' => __( 'Default', 'wee-core' ), '100' => '100', '200' => '200', '300' => '300', '400' => '400', '500' => '500', '600' => '600', '700' => '700', '800' => '800', '900' => '900' ), '', '.wp-block-post-title,.wp-block-post-title a', 'font-weight' ),
		'ptitle_case'      => F::s( __( 'Post title text case', 'wee-core' ), 'headings', array( '' => __( 'Default', 'wee-core' ), 'none' => __( 'None', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'lowercase' => __( 'Lowercase', 'wee-core' ), 'capitalize' => __( 'Capitalize', 'wee-core' ) ), '', '.wp-block-post-title,.wp-block-post-title a', 'text-transform' ),
		'pextra_weight'    => F::s( __( 'Post title extras weight', 'wee-core' ), 'headings', array( '' => __( 'Default', 'wee-core' ), '100' => '100', '200' => '200', '300' => '300', '400' => '400', '500' => '500', '600' => '600', '700' => '700', '800' => '800', '900' => '900' ), '', '.widget-title,.wp-block-widget-group>.wp-block-heading,.wp-block-latest-posts__post-title', 'font-weight' ),
		'link_line'        => F::s( __( 'Link text decoration line', 'wee-core' ), 'body', array( 'none' => __( 'No Style', 'wee-core' ), 'overline' => __( 'Overline', 'wee-core' ), 'underline' => __( 'Underline', 'wee-core' ), 'line-through' => __( 'Line Through', 'wee-core' ), 'overline underline' => __( 'Overline & Underline', 'wee-core' ) ), 'underline', 'a:where(:not(.wp-element-button))', 'text-decoration-line' ),
		'link_style'       => F::s( __( 'Link text decoration style', 'wee-core' ), 'body', array( 'solid' => __( 'Solid', 'wee-core' ), 'double' => __( 'Double', 'wee-core' ), 'dotted' => __( 'Dotted', 'wee-core' ), 'dashed' => __( 'Dashed', 'wee-core' ), 'wavy' => __( 'Wavy', 'wee-core' ) ), 'solid', 'a:where(:not(.wp-element-button))', 'text-decoration-style' ),
		'link_line_hover'  => F::s( __( 'Link hover decoration line', 'wee-core' ), 'body', array( 'none' => __( 'No Style', 'wee-core' ), 'overline' => __( 'Overline', 'wee-core' ), 'underline' => __( 'Underline', 'wee-core' ), 'line-through' => __( 'Line Through', 'wee-core' ), 'overline underline' => __( 'Overline & Underline', 'wee-core' ) ), 'underline', 'a:where(:not(.wp-element-button)):hover', 'text-decoration-line' ),
		'link_style_hover' => F::s( __( 'Link hover decoration style', 'wee-core' ), 'body', array( 'solid' => __( 'Solid', 'wee-core' ), 'double' => __( 'Double', 'wee-core' ), 'dotted' => __( 'Dotted', 'wee-core' ), 'dashed' => __( 'Dashed', 'wee-core' ), 'wavy' => __( 'Wavy', 'wee-core' ) ), 'solid', 'a:where(:not(.wp-element-button)):hover', 'text-decoration-style' ),
	),
	'fields' => array(
		'note_body'         => F::note( '<strong>IMPORTANT NOTE:</strong> ' . __( 'This tab contains general typography options. Additional typography options for specific areas can be found within other tabs. Example: For menu typography options go to the menu tab.', 'wee-core' ), 'body' ),
		'note_heads'        => F::note( '<strong>IMPORTANT NOTE:</strong> ' . __( 'This tab contains heading typography options. Additional typography options for specific areas can be found within other tabs. Example: For menu typography options go to the menu tab.', 'wee-core' ), 'headings' ),
		'note_custom'       => F::note( '<strong>IMPORTANT NOTE:</strong> ' . __( 'Please upload your custom fonts below. Once you upload a custom font,', 'wee-core' ) . ' <strong>' . __( 'you will have to save your options and reload this page on your browser', 'wee-core' ) . '</strong>. ' . __( 'After you reload the page you will be able to select your new fonts - they will be available at the top of the fonts-list in the typography controls.', 'wee-core' ), 'custom' ),
		'sets_box'          => F::tsets(
			__( 'Typography Sets', 'wee-core' ),
			'global',
			array(
				'headings' => array( __( 'Headings', 'wee-core' ), array( 'family' => 'set_headings_family', 'backup' => 'set_headings_backup', 'variant' => 'set_headings_weight', 'size' => 'set_headings_size', 'line_height' => 'set_headings_line_height', 'spacing' => 'set_headings_spacing', 'transform' => 'set_headings_case' ) ),
				'subheadings' => array( __( 'Subheadings', 'wee-core' ), array( 'family' => 'set_subheadings_family', 'backup' => 'set_subheadings_backup', 'variant' => 'set_subheadings_weight', 'size' => 'set_subheadings_size', 'line_height' => 'set_subheadings_line_height', 'spacing' => 'set_subheadings_spacing', 'transform' => 'set_subheadings_case' ) ),
				'lead' => array( __( 'Lead', 'wee-core' ), array( 'family' => 'set_lead_family', 'backup' => 'set_lead_backup', 'variant' => 'set_lead_weight', 'size' => 'set_lead_size', 'line_height' => 'set_lead_line_height', 'spacing' => 'set_lead_spacing', 'transform' => 'set_lead_case' ) ),
				'body' => array( __( 'Body', 'wee-core' ), array( 'family' => 'set_body_family', 'backup' => 'set_body_backup', 'variant' => 'set_body_weight', 'size' => 'set_body_size', 'line_height' => 'set_body_line_height', 'spacing' => 'set_body_spacing', 'transform' => 'set_body_case' ) ),
				'small' => array( __( 'Small', 'wee-core' ), array( 'family' => 'set_small_family', 'backup' => 'set_small_backup', 'variant' => 'set_small_weight', 'size' => 'set_small_size', 'line_height' => 'set_small_line_height', 'spacing' => 'set_small_spacing', 'transform' => 'set_small_case' ) ),
			)
		),
		'body_typo'         => F::typo( __( 'Body Typography', 'wee-core' ), 'body', array( 'family' => 'body_font_custom', 'variant' => 'body_weight', 'size' => 'body_size', 'line_height' => 'body_line_height', 'spacing' => 'body_spacing', 'color' => 'body_color' ) ),
		'link_exclusions'   => F::multi( __( 'Exclude Elements From Link Decoration', 'wee-core' ), 'body', array( 'breadcrumbs' => __( 'Breadcrumbs', 'wee-core' ), 'buttons' => __( 'Buttons', 'wee-core' ), 'headings' => __( 'Headings', 'wee-core' ), 'menus' => __( 'Menus', 'wee-core' ), 'tocs' => __( 'TOC Elements', 'wee-core' ), 'tabstoggles' => __( 'Tabs & Toggles', 'wee-core' ), 'off_canvas' => __( 'Off Canvas', 'wee-core' ) ), 'buttons' ),
		'link_offset_hover' => F::d( __( 'Link Hover Text Decoration Underline Offset', 'wee-core' ), 'body', 'a:where(:not(.wp-element-button)):hover', 'text-underline-offset' ),
		'h1_typo' => F::typo( __( 'H1 Headings Typography', 'wee-core' ), 'headings', array( 'family' => 'h1_family', 'variant' => 'h1_weight', 'size' => 'h1_size', 'line_height' => 'h1_line_height', 'spacing' => 'h1_spacing', 'margin_top' => 'h1_margin_top', 'margin_bottom' => 'h1_margin_bottom', 'transform' => 'h1_case', 'color' => 'h1_color' ) ),
		'h2_typo' => F::typo( __( 'H2 Headings Typography', 'wee-core' ), 'headings', array( 'family' => 'h2_family', 'variant' => 'h2_weight', 'size' => 'h2_size', 'line_height' => 'h2_line_height', 'spacing' => 'h2_spacing', 'margin_top' => 'h2_margin_top', 'margin_bottom' => 'h2_margin_bottom', 'transform' => 'h2_case', 'color' => 'h2_color' ) ),
		'h3_typo' => F::typo( __( 'H3 Headings Typography', 'wee-core' ), 'headings', array( 'family' => 'h3_family', 'variant' => 'h3_weight', 'size' => 'h3_size', 'line_height' => 'h3_line_height', 'spacing' => 'h3_spacing', 'margin_top' => 'h3_margin_top', 'margin_bottom' => 'h3_margin_bottom', 'transform' => 'h3_case', 'color' => 'h3_color' ) ),
		'h4_typo' => F::typo( __( 'H4 Headings Typography', 'wee-core' ), 'headings', array( 'family' => 'h4_family', 'variant' => 'h4_weight', 'size' => 'h4_size', 'line_height' => 'h4_line_height', 'spacing' => 'h4_spacing', 'margin_top' => 'h4_margin_top', 'margin_bottom' => 'h4_margin_bottom', 'transform' => 'h4_case', 'color' => 'h4_color' ) ),
		'h5_typo' => F::typo( __( 'H5 Headings Typography', 'wee-core' ), 'headings', array( 'family' => 'h5_family', 'variant' => 'h5_weight', 'size' => 'h5_size', 'line_height' => 'h5_line_height', 'spacing' => 'h5_spacing', 'margin_top' => 'h5_margin_top', 'margin_bottom' => 'h5_margin_bottom', 'transform' => 'h5_case', 'color' => 'h5_color' ) ),
		'h6_typo' => F::typo( __( 'H6 Headings Typography', 'wee-core' ), 'headings', array( 'family' => 'h6_family', 'variant' => 'h6_weight', 'size' => 'h6_size', 'line_height' => 'h6_line_height', 'spacing' => 'h6_spacing', 'margin_top' => 'h6_margin_top', 'margin_bottom' => 'h6_margin_bottom', 'transform' => 'h6_case', 'color' => 'h6_color' ) ),
		'ptitle_typo'       => F::typo( __( 'Post Title Typography', 'wee-core' ), 'headings', array( 'family' => 'ptitle_family', 'variant' => 'ptitle_weight', 'size' => 'ptitle_size', 'line_height' => 'ptitle_line_height', 'spacing' => 'ptitle_spacing', 'transform' => 'ptitle_case', 'color' => 'ptitle_color' ) ),
		'ptitle_spacing'    => F::d( __( 'Post title letter spacing', 'wee-core' ), 'headings', '.wp-block-post-title,.wp-block-post-title a', 'letter-spacing' ),
		'pextra_typo'       => F::typo( __( 'Post Title Extras Typography', 'wee-core' ), 'headings', array( 'family' => 'pextra_family', 'variant' => 'pextra_weight', 'size' => 'pextra_size', 'line_height' => 'pextra_lh', 'spacing' => 'pextra_spacing', 'transform' => 'pextra_case', 'color' => 'pextra_color' ) ),
		'pextra_lh'         => F::d( __( 'Post title extras line height', 'wee-core' ), 'headings', '.widget-title,.wp-block-widget-group>.wp-block-heading,.wp-block-latest-posts__post-title', 'line-height' ),
		'pextra_spacing'    => F::d( __( 'Post title extras letter spacing', 'wee-core' ), 'headings', '.widget-title,.wp-block-widget-group>.wp-block-heading,.wp-block-latest-posts__post-title', 'letter-spacing' ),
		'pextra_case'       => F::s( __( 'Post title extras text case', 'wee-core' ), 'headings', array( '' => __( 'Default', 'wee-core' ), 'none' => __( 'None', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'lowercase' => __( 'Lowercase', 'wee-core' ), 'capitalize' => __( 'Capitalize', 'wee-core' ) ), '', '.widget-title,.wp-block-widget-group>.wp-block-heading,.wp-block-latest-posts__post-title', 'text-transform' ),
		'custom_fonts'      => F::fonts( __( 'Custom Fonts', 'wee-core' ), 'custom' ),
	),
	'css' => static function ( array $v ): string {
		return \WeeCore\Options\Parity\Typo::css( $v );
	},
);
