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
	// Avada keeps the copyright switch and text in Footer Content.
	'assign' => array(
		'copyright'      => 'content',
		'copyright_text' => 'content',
	),
	// avada-footer v1 (patch 272): Avada Options > Footer, field for field.
	'descs' => array(
		'widgets_on'       => __( 'Turn on to display footer widgets.', 'wee-core' ),
		'columns'          => __( 'Controls the number of columns in the footer.', 'wee-core' ),
		'center_content'   => __( 'Turn on to center the footer widget content.', 'wee-core' ),
		'effect'           => __( 'Select a special effect for the footer area.', 'wee-core' ),
		'copyright'        => __( 'Turn on to display the copyright bar.', 'wee-core' ),
		'copy_center'      => __( 'Turn on to center the copyright bar content.', 'wee-core' ),
		'copyright_text'   => __( 'Enter the text that displays in the copyright bar. HTML markup can be used. {year} and {site} are replaced.', 'wee-core' ),
		'bg_img'           => __( 'Select an image for the footer widget background. If left empty, the footer background color will be used.', 'wee-core' ),
		'bg_full'          => __( 'Turn on to have the footer background image display at 100% in width and height according to the window size.', 'wee-core' ),
		'bg_repeat'        => __( 'Controls how the background image repeats.', 'wee-core' ),
		'bg_position'      => __( 'Controls how the background image is positioned.', 'wee-core' ),
		'full_width'       => __( 'Turn on to have the footer area display at 100% width according to the window size. Turn off to follow site width.', 'wee-core' ),
		'padding'          => __( 'Controls the top/right/bottom/left padding for the footer. Enter values including any valid CSS unit, ex: 60px, 64px, 0px, 0px.', 'wee-core' ),
		'bg'               => __( 'Controls the background color of the footer.', 'wee-core' ),
		'border_width'     => __( 'Controls the size of the top footer border. In pixels.', 'wee-core' ),
		'border_color'     => __( 'Controls the border colors of the footer.', 'wee-core' ),
		'divider_on'       => __( 'Turn on to have the footer widget area display vertical divider line between columns.', 'wee-core' ),
		'divider_size'     => __( 'Controls the size of the vertical divider line between footer widget area columns. In pixels.', 'wee-core' ),
		'divider_style'    => __( 'Controls the style of the vertical divider line between footer widget area columns.', 'wee-core' ),
		'divider_color'    => __( 'Controls the divider color in the footer widgets and also the vertical divider lines between widget areas.', 'wee-core' ),
		'widgets_pad'      => __( 'Controls the right/left padding for the footer widget areas. Enter value including any valid CSS unit, ex: 16px.', 'wee-core' ),
		'copy_pad'         => __( 'Controls the top/bottom padding for the copyright area. Enter values including any valid CSS unit, ex: 20px, 20px.', 'wee-core' ),
		'copy_bg'          => __( 'Controls the background color of the footer copyright area.', 'wee-core' ),
		'copy_border_size' => __( 'Controls the size of the top copyright border. In pixels.', 'wee-core' ),
		'copy_border'      => __( 'Controls the border colors for the footer copyright area.', 'wee-core' ),
		'head_typo'        => __( 'These settings control the typography for the footer headings.', 'wee-core' ),
		'text'             => __( 'Controls the text color of the footer font.', 'wee-core' ),
		'link'             => __( 'Controls the text color of the footer link font.', 'wee-core' ),
		'link_hover'       => __( 'Controls the text hover color of the footer link font.', 'wee-core' ),
		'copy_color'       => __( 'Controls the text color of the footer copyright area.', 'wee-core' ),
		'copy_link'        => __( 'Controls the link color of the footer copyright area.', 'wee-core' ),
		'copy_link_hover'  => __( 'Controls the link hover color of the footer copyright area.', 'wee-core' ),
		'copy_size'        => __( 'Controls the font size for the copyright text. Enter value including CSS unit (px, em, rem), ex: 13px.', 'wee-core' ),
	),
	'field_order' => array(
		'note_content', 'widgets_on', 'columns', 'center_content', 'effect', 'copyright', 'copy_center', 'copyright_text',
		'note_bg', 'bg_img', 'bg_full', 'bg_repeat', 'bg_position',
		'note_style', 'full_width', 'padding', 'bg', 'border_width', 'border_color', 'divider_on', 'divider_size', 'divider_style', 'divider_color', 'widgets_pad',
		'copy_pad', 'copy_bg', 'copy_border_size', 'copy_border',
		'head_title', 'head_typo', 'head_font', 'head_weight', 'head_size', 'head_lh', 'head_ls', 'head_case', 'heading_color',
		'text', 'link', 'link_hover', 'copy_color', 'copy_link', 'copy_link_hover', 'copy_size',
	),
	'fields_override' => array(
		'columns'      => F::n( __( 'Footer columns', 'wee-core' ), 'content', '', '', '', '', array( 'min' => 1, 'max' => 6, 'step' => 1 ) ),
		'bg_repeat'    => F::s( __( 'Background repeat', 'wee-core' ), 'bg_image', array( 'repeat' => __( 'Repeat All', 'wee-core' ), 'repeat-x' => __( 'Repeat Horizontally', 'wee-core' ), 'repeat-y' => __( 'Repeat Vertically', 'wee-core' ), 'no-repeat' => __( 'No Repeat', 'wee-core' ) ), 'no-repeat', 'footer.wp-block-template-part', 'background-repeat' ),
		'bg_position'  => F::s( __( 'Background position', 'wee-core' ), 'bg_image', array( 'top left' => 'top left', 'top center' => 'top center', 'top right' => 'top right', 'center left' => 'center left', 'center center' => 'center center', 'center right' => 'center right', 'bottom left' => 'bottom left', 'bottom center' => 'bottom center', 'bottom right' => 'bottom right' ), 'center center', 'footer.wp-block-template-part', 'background-position' ),
		'border_width' => F::n( __( 'Top border width', 'wee-core' ), 'style', '0', '', '', '', array( 'min' => 0, 'max' => 50, 'step' => 1 ) ),
		'copy_pad'     => F::sp( __( 'Copyright top and bottom padding', 'wee-core' ), 'copyright', '.weelloow-copyright', 'padding', '', array( 'sides' => array( 0, 2 ) ) ),
	),
	'fields' => array(
		'note_content'     => F::note( '<strong>IMPORTANT NOTE:</strong> ' . __( 'For more flexibility and a modern, more performant setup, we recommend using the Theme Builder to create a custom Footer Layout.', 'wee-core' ) . ' <a href="' . esc_url( admin_url( 'admin.php?page=wee-theme-builder' ) ) . '" target="_blank" rel="noopener">' . __( 'visit this page.', 'wee-core' ) . '</a>', 'content' ),
		'note_bg'          => F::note( '<strong>IMPORTANT NOTE:</strong> ' . __( 'For more flexibility and a modern, more performant setup, we recommend using the Theme Builder to create a custom Footer Layout.', 'wee-core' ) . ' <a href="' . esc_url( admin_url( 'admin.php?page=wee-theme-builder' ) ) . '" target="_blank" rel="noopener">' . __( 'visit this page.', 'wee-core' ) . '</a>', 'bg_image' ),
		'note_style'       => F::note( '<strong>IMPORTANT NOTE:</strong> ' . __( 'For more flexibility and a modern, more performant setup, we recommend using the Theme Builder to create a custom Footer Layout.', 'wee-core' ) . ' <a href="' . esc_url( admin_url( 'admin.php?page=wee-theme-builder' ) ) . '" target="_blank" rel="noopener">' . __( 'visit this page.', 'wee-core' ) . '</a>', 'style' ),
		'head_title'       => F::note( __( 'Footer Typography', 'wee-core' ), 'style', array( 'style' => 'title' ) ),
		'widgets_on'       => F::t( __( 'Footer widgets', 'wee-core' ), 'content', true, 'footer.wp-block-template-part .wp-block-columns,footer.wp-block-template-part .wee-builder>.wee-container:first-child:not(:last-child)', '', 'display:none' ),
		'center_content'   => F::t( __( 'Centre footer widgets content', 'wee-core' ), 'content', false, \WeeCore\Options\Parity\FooterBg::COLS, 'text-align:center' ),
		'effect'           => F::choice(
			__( 'Footer special effect', 'wee-core' ),
			array(
				'none'                                 => __( 'None', 'wee-core' ),
				'footer_parallax_effect'               => __( 'Footer Parallax Effect', 'wee-core' ),
				'footer_area_bg_parallax'              => __( 'Parallax Background Image', 'wee-core' ),
				'footer_sticky'                        => __( 'Sticky Footer', 'wee-core' ),
				'footer_sticky_with_parallax_bg_image' => __( 'Sticky Footer and Parallax Background Image', 'wee-core' ),
			),
			'none',
			array(
				'group'       => 'content',
				'style'       => 'radio',
				'choice_desc' => array(
					'footer_parallax_effect'               => __( 'This enables a fixed footer with parallax scrolling effect.', 'wee-core' ),
					'footer_area_bg_parallax'              => __( 'This enables a parallax effect on the background image selected in "Background Image For Footer Widget Area" field.', 'wee-core' ),
					'footer_sticky'                        => __( 'This enables a sticky footer. On short pages, the footer will always stick at the bottom, just "above the fold". On long enough pages, it will act just like a normal footer. IMPORTANT: This will not work properly when using a Left or Right Side Header layout and the side header is larger than the viewport.', 'wee-core' ),
					'footer_sticky_with_parallax_bg_image' => __( 'This enables a sticky footer together with a parallax effect on the background image. On short pages, the footer will always stick at the bottom, just "above the fold". On long enough pages, it will act just like a normal footer.', 'wee-core' ),
				),
			)
		),
		'copy_center'      => F::toggle( __( 'Center Copyright Content', 'wee-core' ), false, array( 'group' => 'content' ) ),
		'bg_full'          => F::toggle( __( '100% Background Image', 'wee-core' ), false, array( 'group' => 'bg_image' ) ),
		'padding'          => F::sp( __( 'Footer Padding', 'wee-core' ), 'style', 'footer.wp-block-template-part', 'padding', '32px||32px|' ),
		'full_width'       => F::t( __( '100% footer width', 'wee-core' ), 'style', false, 'footer.wp-block-template-part .is-layout-constrained>*,footer.wp-block-template-part .wee-container--boxed', 'max-width:none!important' ),
		'divider_on'       => F::toggle( __( 'Vertical divider between widgets', 'wee-core' ), false, array( 'group' => 'style' ) ),
		'divider_size'     => F::n( __( 'Divider thickness', 'wee-core' ), 'style', '1', '', '', '', array( 'min' => 0, 'max' => 50, 'step' => 1 ) ),
		'divider_style'    => F::select( __( 'Divider line style', 'wee-core' ), array( 'none' => __( 'None', 'wee-core' ), 'solid' => __( 'Solid', 'wee-core' ), 'dashed' => __( 'Dashed', 'wee-core' ), 'dotted' => __( 'Dotted', 'wee-core' ), 'double' => __( 'Double', 'wee-core' ), 'groove' => __( 'Groove', 'wee-core' ), 'ridge' => __( 'Ridge', 'wee-core' ) ), 'solid', array( 'group' => 'style' ) ),
		'divider_color'    => F::color( __( 'Divider colour', 'wee-core' ), '', array( 'group' => 'style' ) ),
		'widgets_pad'      => F::d( __( 'Widgets area padding', 'wee-core' ), 'style', \WeeCore\Options\Parity\FooterBg::COLS, 'padding-inline' ),
		'copy_border_size' => F::n( __( 'Copyright Border Size', 'wee-core' ), 'copyright', '0', '', '', '', array( 'min' => 0, 'max' => 50, 'step' => 1 ) ),
		'head_typo'        => F::typo( __( 'Footer Headings Typography', 'wee-core' ), 'style', array( 'family' => 'head_font', 'variant' => 'head_weight', 'size' => 'head_size', 'line_height' => 'head_lh', 'spacing' => 'head_ls', 'transform' => 'head_case', 'color' => 'heading_color' ) ),
		'head_font'        => F::f( __( 'Footer headings font', 'wee-core' ), 'style', \WeeCore\Options\Parity\FooterBg::HEADS ),
		'head_size'        => F::d( __( 'Footer headings size', 'wee-core' ), 'style', \WeeCore\Options\Parity\FooterBg::HEADS, 'font-size' ),
		'head_weight'      => F::s( __( 'Footer headings weight', 'wee-core' ), 'style', array( '' => __( 'Default', 'wee-core' ), '100' => '100', '200' => '200', '300' => '300', '400' => '400', '500' => '500', '600' => '600', '700' => '700', '800' => '800', '900' => '900' ), '', \WeeCore\Options\Parity\FooterBg::HEADS, 'font-weight' ),
		'head_lh'          => F::d( __( 'Footer headings line height', 'wee-core' ), 'style', \WeeCore\Options\Parity\FooterBg::HEADS, 'line-height' ),
		'head_ls'          => F::d( __( 'Footer headings letter spacing', 'wee-core' ), 'style', \WeeCore\Options\Parity\FooterBg::HEADS, 'letter-spacing' ),
		'head_case'        => F::s( __( 'Footer headings text case', 'wee-core' ), 'style', array( '' => __( 'Default', 'wee-core' ), 'none' => __( 'None', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'lowercase' => __( 'Lowercase', 'wee-core' ), 'capitalize' => __( 'Capitalize', 'wee-core' ) ), '', \WeeCore\Options\Parity\FooterBg::HEADS, 'text-transform' ),
		'copy_link'        => F::c( __( 'Copyright Link Color', 'wee-core' ), 'copyright', '.weelloow-copyright a', 'color' ),
		'copy_link_hover'  => F::c( __( 'Copyright Link Hover Color', 'wee-core' ), 'copyright', '.weelloow-copyright a:hover', 'color' ),
	),
	'css' => static function ( array $v ): string {
		return \WeeCore\Options\Parity\FooterBg::footer_css( $v );
	},
);
