<?php
/**
 * Options section extension (Avada parity layer): titlebar.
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
	// avada-titlebar v1 (patch 269): Avada Options > Page Title Bar, field for field.
	'descs' => array(
		'enabled'           => __( 'Controls how the page title bar displays.', 'wee-core' ),
		'bar_extra'         => __( 'Controls what displays in the breadcrumbs area.', 'wee-core' ),
		'headings'          => __( 'Turn on to display the page title bar headings.', 'wee-core' ),
		'full_width'        => __( 'Turn on to have the page title bar area display at 100% width according to the viewport size. Turn off to follow site width.', 'wee-core' ),
		'height'            => __( 'Controls the height of the page title bar on desktop. Enter value including any valid CSS unit besides % which does not work for page title bar, ex: 300px.', 'wee-core' ),
		'height_mobile'     => __( 'Controls the height of the page title bar on mobile. Enter value including any valid CSS unit besides % which does not work for page title bar, ex: 240px.', 'wee-core' ),
		'bg'                => __( 'Controls the background color of the page title bar.', 'wee-core' ),
		'border_color'      => __( 'Controls the border colors of the page title bar.', 'wee-core' ),
		'title_size'        => __( 'Controls the font size for the page title bar main heading. Enter value including CSS unit (px, em, rem), ex: 54px.', 'wee-core' ),
		'title_line_height' => __( 'Controls the line height for the page title bar main heading. Enter value including any valid CSS unit, ex: normal.', 'wee-core' ),
		'text'              => __( 'Controls the text color of the page title bar main heading.', 'wee-core' ),
		'sub_size'          => __( 'Controls the font size for the page titlebar subheading. Enter value including CSS unit (px, em, rem), ex: 18px.', 'wee-core' ),
		'sub_color'         => __( 'Controls the text color of the page title bar subheading.', 'wee-core' ),
		'align'             => __( 'Choose the title and subhead text alignment. Breadcrumbs / search field will be on opposite side for left / right alignment and below the title for center alignment.', 'wee-core' ),
		'bg_img'            => __( 'Select an image for the page title bar background. If left empty, the page title bar background color will be used.', 'wee-core' ),
		'bg_img_retina'     => __( 'Select an image for the retina version of the page title bar background. It should be exactly 2x the size of the page title bar background.', 'wee-core' ),
		'bg_full'           => __( 'Turn on to have the page title bar background image display at 100% in width and height according to the window size.', 'wee-core' ),
		'parallax'          => __( 'Turn on to use a parallax scrolling effect on the background image.', 'wee-core' ),
		'fade'              => __( 'Turn on to have the page title text fade on scroll.', 'wee-core' ),
	),
	// Avada keeps every title bar option visible.
	'deps' => array(
		'show_on' => array(), 'hide_on_front' => array(), 'hide_content_title' => array(), 'align' => array(), 'height' => array(),
		'title_size' => array(), 'bg' => array(), 'text' => array(), 'border_width' => array(), 'border_color' => array(),
	),
	'field_order' => array(
		'note_tpl', 'enabled', 'bar_extra', 'headings',
		'head_style', 'full_width', 'height', 'height_mobile', 'bg', 'border_color', 'title_size', 'title_line_height', 'text', 'sub_size', 'sub_color', 'align',
		'head_bg', 'bg_img', 'bg_img_retina', 'bg_full', 'parallax', 'fade',
	),
	'fields_override' => array(
		'enabled' => F::select( __( 'Show the page title bar', 'wee-core' ), array( '1' => __( 'Show Bar and Content', 'wee-core' ), 'content' => __( 'Show Content Only', 'wee-core' ), '0' => __( 'Hide', 'wee-core' ) ), '0' ),
		'align'   => F::choice( __( 'Alignment', 'wee-core' ), array( 'left' => __( 'Left', 'wee-core' ), 'center' => __( 'Center', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ) ), 'left' ),
	),
	'fields' => array(
		'note_tpl'          => F::note( '<strong>IMPORTANT NOTE:</strong> ' . __( 'For more flexibility and a modern, more performant setup, we recommend using the Theme Builder to create a custom Page Title Bar Layout.', 'wee-core' ) . ' <a href="' . esc_url( admin_url( 'admin.php?page=wee-theme-builder' ) ) . '" target="_blank" rel="noopener">' . __( 'visit this page.', 'wee-core' ) . '</a>', 'general' ),
		'head_style'        => F::note( __( 'Page Title Bar Styling', 'wee-core' ), 'style', array( 'style' => 'title' ) ),
		'head_bg'           => F::note( __( 'Page Title Bar Background Image', 'wee-core' ), 'bg_image', array( 'style' => 'title' ) ),
		'bar_extra'         => F::choice( __( 'Content next to the title', 'wee-core' ), array( 'none' => __( 'None', 'wee-core' ), 'crumbs' => __( 'Breadcrumbs', 'wee-core' ), 'search' => __( 'Search Bar', 'wee-core' ) ), 'crumbs', array( 'group' => 'general' ) ),
		'headings'          => F::toggle( __( 'Page Title Bar Headings', 'wee-core' ), true, array( 'group' => 'general' ) ),
		'full_width'        => F::t( __( 'Page Title Bar 100% Width', 'wee-core' ), 'style', false, '.weelloow-titlebar__inner', 'max-width:none' ),
		'title_line_height' => F::d( __( 'Page Title Bar Heading Line Height', 'wee-core' ), 'style', '.weelloow-titlebar__title', 'line-height' ),
		'sub_size'          => F::d( __( 'Page Title Bar Subheading Font Size', 'wee-core' ), 'style', '.weelloow-titlebar__sub', 'font-size' ),
		'sub_color'         => F::c( __( 'Page Title Bar Subheading Font Color', 'wee-core' ), 'style', '.weelloow-titlebar__sub', 'color' ),
		'bg_img_retina'     => F::image( __( 'Retina Page Title Bar Background Image', 'wee-core' ), array( 'group' => 'bg_image' ) ),
		'bg_full'           => F::t( __( '100% Background Image', 'wee-core' ), 'bg_image', false, '.weelloow-titlebar', 'background-size:cover;background-position:center center' ),
		'fade'              => F::toggle( __( 'Fade the title as the page scrolls', 'wee-core' ), false, array( 'group' => 'general' ) ),
	),
	'css' => static function ( array $v ): string {
		$css = \WeeCore\Options\Parity\Bars::titlebar_css( $v );

		if ( isset( $v['fade'] ) && '1' === $v['fade'] ) {
			$css .= '@keyframes weelloow-title-fade{to{opacity:0;transform:translateY(-24px)}}@supports(animation-timeline:scroll()){.weelloow-titlebar__inner{animation:weelloow-title-fade linear both;animation-timeline:scroll();animation-range:0 320px}}';
		}

		return $css;
	},
);
