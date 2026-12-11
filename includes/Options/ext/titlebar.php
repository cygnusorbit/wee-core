<?php
/**
 * Options section extension: titlebar.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'general' => __( 'General', 'wee-core' ),
		'style' => __( 'Title Bar Styling', 'wee-core' ),
		'bg_image' => __( 'Background Image', 'wee-core' ),
		'responsive' => __( 'Responsive', 'wee-core' ),
	),
	'assign' => array(
		'enabled' => 'general',
		'show_on' => 'general',
		'hide_on_front' => 'general',
		'hide_content_title' => 'general',
		'align' => 'general',
		'height' => 'style',
		'title_size' => 'style',
		'bg' => 'style',
		'text' => 'style',
		'border_width' => 'style',
		'border_color' => 'style',
	),
	'fields' => array(
		'title_font' => F::f( __( 'Title font', 'wee-core' ), 'style', '.weelloow-titlebar__title' ),
		'title_weight' => F::s( __( 'Title weight', 'wee-core' ), 'style', array( '' => __( 'Theme default', 'wee-core' ), '400' => __( '400', 'wee-core' ), '500' => __( '500', 'wee-core' ), '600' => __( '600', 'wee-core' ), '700' => __( '700', 'wee-core' ), '800' => __( '800', 'wee-core' ) ), '', '.weelloow-titlebar__title', 'font-weight' ),
		'title_transform' => F::s( __( 'Title text case', 'wee-core' ), 'style', array( '' => __( 'Theme default', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'capitalize' => __( 'Capitalise', 'wee-core' ), 'none' => __( 'As typed', 'wee-core' ) ), '', '.weelloow-titlebar__title', 'text-transform' ),
		'title_spacing' => F::d( __( 'Title letter spacing', 'wee-core' ), 'style', '.weelloow-titlebar__title', 'letter-spacing' ),
		'pad_y' => F::d( __( 'Top and bottom padding', 'wee-core' ), 'style', '.weelloow-titlebar', 'padding-block' ),
		'pad_x' => F::d( __( 'Left and right padding', 'wee-core' ), 'style', '.weelloow-titlebar', 'padding-inline' ),
		'inner_max' => F::d( __( 'Inner content max width', 'wee-core' ), 'style', '.weelloow-titlebar__inner', 'max-width' ),
		'radius' => F::d( __( 'Corner radius', 'wee-core' ), 'style', '.weelloow-titlebar', 'border-radius' ),
		'border_top' => F::c( __( 'Top border colour', 'wee-core' ), 'style', '.weelloow-titlebar', 'border-top-color' ),
		'bg_img' => F::i( __( 'Background image', 'wee-core' ), 'bg_image', '.weelloow-titlebar' ),
		'bg_size' => F::s( __( 'Background size', 'wee-core' ), 'bg_image', array( '' => __( 'Default', 'wee-core' ), 'cover' => __( 'Cover', 'wee-core' ), 'contain' => __( 'Contain', 'wee-core' ), 'auto' => __( 'Auto', 'wee-core' ) ), '', '.weelloow-titlebar', 'background-size' ),
		'bg_position' => F::s( __( 'Background position', 'wee-core' ), 'bg_image', array( '' => __( 'Default', 'wee-core' ), 'center center' => __( 'Centre', 'wee-core' ), 'center top' => __( 'Top', 'wee-core' ), 'center bottom' => __( 'Bottom', 'wee-core' ), 'left center' => __( 'Left', 'wee-core' ), 'right center' => __( 'Right', 'wee-core' ) ), '', '.weelloow-titlebar', 'background-position' ),
		'bg_repeat' => F::s( __( 'Background repeat', 'wee-core' ), 'bg_image', array( '' => __( 'Default', 'wee-core' ), 'no-repeat' => __( 'No repeat', 'wee-core' ), 'repeat' => __( 'Repeat', 'wee-core' ) ), '', '.weelloow-titlebar', 'background-repeat' ),
		'parallax' => F::t( __( 'Parallax (fixed) background', 'wee-core' ), 'bg_image', false, '.weelloow-titlebar', 'background-attachment:fixed' ),
		'bg_blend' => F::c( __( 'Colour tint over the image', 'wee-core' ), 'bg_image', '.weelloow-titlebar', 'background-color' ),
		'height_mobile' => F::d( __( 'Phone minimum height', 'wee-core' ), 'responsive', '.weelloow-titlebar', 'min-height', '', array( 'media' => 'mobile' ) ),
		'title_size_mobile' => F::d( __( 'Phone title size', 'wee-core' ), 'responsive', '.weelloow-titlebar__title', 'font-size', '', array( 'media' => 'mobile' ) ),
		'pad_mobile' => F::d( __( 'Phone top and bottom padding', 'wee-core' ), 'responsive', '.weelloow-titlebar', 'padding-block', '', array( 'media' => 'mobile' ) ),
		'hide_mobile' => F::t( __( 'Hide the bar on phones', 'wee-core' ), 'responsive', false, '.weelloow-titlebar', 'display:none', '', array( 'media' => 'mobile' ) ),
	),
);
