<?php
/**
 * Options section extension: responsive.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'general' => __( 'Responsive', 'wee-core' ),
	),
	'assign' => array(
		'tablet_breakpoint' => 'general',
		'mobile_breakpoint' => 'general',
		'tablet_side_padding' => 'general',
		'mobile_side_padding' => 'general',
		'columns_breakpoint' => 'general',
	),
	'fields' => array(
		'fixed_layout' => F::t( __( 'Use a fixed (non-responsive) layout', 'wee-core' ), 'general', false, 'body', 'min-width:var(--weelloow-site-width,1200px)', '', array( 'desc' => __( 'Turns the fluid layout off. The page keeps the site width on every screen.', 'wee-core' ) ) ),
		'tablet_font' => F::d( __( 'Tablet body font size', 'wee-core' ), 'general', 'body', 'font-size', '', array( 'media' => 'tablet' ) ),
		'mobile_font' => F::d( __( 'Phone body font size', 'wee-core' ), 'general', 'body', 'font-size', '', array( 'media' => 'mobile' ) ),
		'tablet_h1' => F::d( __( 'Tablet H1 size', 'wee-core' ), 'general', 'h1', 'font-size', '', array( 'media' => 'tablet' ) ),
		'mobile_h1' => F::d( __( 'Phone H1 size', 'wee-core' ), 'general', 'h1', 'font-size', '', array( 'media' => 'mobile' ) ),
		'mobile_h2' => F::d( __( 'Phone H2 size', 'wee-core' ), 'general', 'h2', 'font-size', '', array( 'media' => 'mobile' ) ),
		'mobile_h3' => F::d( __( 'Phone H3 size', 'wee-core' ), 'general', 'h3', 'font-size', '', array( 'media' => 'mobile' ) ),
		'images_fluid' => F::t( __( 'Make every image scale down to fit', 'wee-core' ), 'general', true, 'img,video,iframe', 'max-width:100%;height:auto' ),
		'stack_columns_tablet' => F::t( __( 'Stack columns on tablets', 'wee-core' ), 'general', false, '.wp-block-columns', 'flex-wrap:wrap!important', '', array( 'media' => 'tablet' ) ),
		'hide_desktop_class' => F::t( __( 'Enable the helper class weelloow-hide-desktop', 'wee-core' ), 'general', true, '.weelloow-hide-desktop', 'display:none!important', '', array( 'media' => 'min-width:1025px' ) ),
		'hide_mobile_class' => F::t( __( 'Enable the helper class weelloow-hide-mobile', 'wee-core' ), 'general', true, '.weelloow-hide-mobile', 'display:none!important', '', array( 'media' => 'mobile' ) ),
	),
);
