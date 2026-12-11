<?php
/**
 * Options section extension: layout.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'general' => __( 'Layout', 'wee-core' ),
	),
	'assign' => array(
		'layout' => 'general',
		'site_width' => 'general',
		'content_width' => 'general',
		'boxed_bg' => 'general',
		'boxed_top' => 'general',
		'boxed_bottom' => 'general',
		'boxed_shadow' => 'general',
		'content_top' => 'general',
		'content_bottom' => 'general',
		'side_padding' => 'general',
	),
	'fields' => array(
		'page_template' => F::m( __( 'Default page template', 'wee-core' ), 'general', array( 'full' => __( '100% width', 'wee-core' ), 'site' => __( 'Site width', 'wee-core' ) ), 'full', '.wp-site-blocks>main', array( 'site' => 'max-width:var(--weelloow-site-width,1200px);margin-inline:auto' ), array( 'desc' => __( 'Whether pages stretch edge to edge or stay inside the site width.', 'wee-core' ) ) ),
		'boxed_radius' => F::d( __( 'Boxed mode corner radius', 'wee-core' ), 'general', 'body.weelloow-boxed', 'border-radius' ),
		'boxed_border' => F::c( __( 'Boxed mode border colour', 'wee-core' ), 'general', 'body.weelloow-boxed', 'border-color' ),
		'content_min' => F::d( __( 'Page content minimum height', 'wee-core' ), 'general', '.wp-site-blocks>main', 'min-height' ),
		'overflow_x' => F::t( __( 'Prevent horizontal scrolling', 'wee-core' ), 'general', false, 'html,body', 'overflow-x:hidden' ),
	),
);
