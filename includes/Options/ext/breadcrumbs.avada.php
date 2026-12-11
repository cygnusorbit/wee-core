<?php
/**
 * Options section extension (Avada parity layer): breadcrumbs.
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
	// avada-breadcrumbs v1 (patch 269): Avada Options > Breadcrumbs, field for field.
	'descs' => array(
		'on_mobile'     => __( 'Turn on to display breadcrumbs on mobile devices.', 'wee-core' ),
		'prefix'        => __( 'Controls the text before the breadcrumb menu.', 'wee-core' ),
		'home_label'    => __( 'Controls the text anchor of the Homelink. Leave empty for translatable default of "Home".', 'wee-core' ),
		'separator'     => __( 'Controls the type of separator between each breadcrumb.', 'wee-core' ),
		'font_size'     => __( 'Controls the font size for the breadcrumbs text. Enter value including CSS unit (px, em, rem), ex: 14px.', 'wee-core' ),
		'text'          => __( 'Controls the text color of the breadcrumbs font.', 'wee-core' ),
		'link_hover'    => __( 'Controls the text hover color of the breadcrumbs font.', 'wee-core' ),
		'prefix_color'  => __( 'Controls the text color of the breadcrumbs prefix. Leave empty to use the text color above.', 'wee-core' ),
		'current_color' => __( 'Controls the text color of the current page in the breadcrumbs path. Leave empty to use the text color above.', 'wee-core' ),
		'sep_color'     => __( 'Controls the separator color of the breadcrumbs. Leave empty to use the text color above.', 'wee-core' ),
		'show_cats'     => __( 'Turn on to display the post categories/terms in the breadcrumbs path.', 'wee-core' ),
		'show_archive'  => __( 'Turn on to display post type archives in the breadcrumbs path.', 'wee-core' ),
		'show_current'  => __( 'Turn on to display the post name in the breadcrumbs path.', 'wee-core' ),
	),
	// Avada keeps every breadcrumb option visible.
	'deps' => array(
		'position' => array(), 'hide_on_front' => array(), 'show_home' => array(), 'home_label' => array(), 'show_current' => array(),
		'prefix' => array(), 'separator' => array(), 'text' => array(), 'link' => array(),
	),
	'field_order' => array(
		'on_mobile', 'prefix', 'home_label', 'separator', 'font_size', 'text', 'link_hover', 'prefix_color', 'current_color', 'sep_color', 'show_cats', 'show_archive', 'show_current',
	),
	'fields_override' => array(
		'separator' => F::text( __( 'Separator', 'wee-core' ), '/', array( 'group' => 'general' ) ),
		'sep_color' => F::c( __( 'Separator colour', 'wee-core' ), 'style', '.weelloow-breadcrumbs li+li::before', 'color' ),
	),
	'fields' => array(
		'show_cats'     => F::toggle( __( 'Show post categories', 'wee-core' ), true, array( 'group' => 'general' ) ),
		'show_archive'  => F::toggle( __( 'Show post type archives', 'wee-core' ), true, array( 'group' => 'general' ) ),
		'prefix_color'  => F::c( __( 'Prefix colour', 'wee-core' ), 'style', '.weelloow-breadcrumbs__prefix', 'color' ),
		'on_mobile'     => F::toggle( __( 'Breadcrumbs on Mobile Devices', 'wee-core' ), false, array( 'group' => 'general' ) ),
		'current_color' => F::c( __( 'Breadcrumbs Current Page Color', 'wee-core' ), 'style', '.weelloow-breadcrumbs [aria-current]', 'color' ),
	),
	'css' => static function ( array $v ): string {
		return \WeeCore\Options\Parity\Bars::crumbs_css( $v );
	},
);
