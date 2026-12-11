<?php
/**
 * Options section extension: breadcrumbs.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'general' => __( 'General', 'wee-core' ),
		'style' => __( 'Breadcrumbs Styling', 'wee-core' ),
	),
	'assign' => array(
		'enabled' => 'general',
		'position' => 'general',
		'hide_on_front' => 'general',
		'show_home' => 'general',
		'home_label' => 'general',
		'show_current' => 'general',
		'prefix' => 'general',
		'separator' => 'general',
		'text' => 'style',
		'link' => 'style',
	),
	'fields' => array(
		'font_size' => F::d( __( 'Font size', 'wee-core' ), 'style', '.weelloow-breadcrumbs', 'font-size' ),
		'font_weight' => F::s( __( 'Font weight', 'wee-core' ), 'style', array( '' => __( 'Theme default', 'wee-core' ), '400' => __( '400', 'wee-core' ), '500' => __( '500', 'wee-core' ), '600' => __( '600', 'wee-core' ), '700' => __( '700', 'wee-core' ) ), '', '.weelloow-breadcrumbs', 'font-weight' ),
		'transform' => F::s( __( 'Text case', 'wee-core' ), 'style', array( '' => __( 'Theme default', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'capitalize' => __( 'Capitalise', 'wee-core' ) ), '', '.weelloow-breadcrumbs', 'text-transform' ),
		'link_hover' => F::c( __( 'Link hover colour', 'wee-core' ), 'style', '.weelloow-breadcrumbs a:hover', 'color' ),
		'sep_color' => F::c( __( 'Separator colour', 'wee-core' ), 'style', '.weelloow-breadcrumbs .weelloow-breadcrumbs__sep', 'color' ),
		'bg' => F::c( __( 'Background colour', 'wee-core' ), 'style', '.weelloow-crumbbar', 'background' ),
		'pad_y' => F::d( __( 'Top and bottom padding', 'wee-core' ), 'style', '.weelloow-crumbbar', 'padding-block' ),
		'crumb_align' => F::s( __( 'Alignment', 'wee-core' ), 'style', array( '' => __( 'Theme default', 'wee-core' ), 'left' => __( 'Left', 'wee-core' ), 'center' => __( 'Centre', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ) ), '', '.weelloow-breadcrumbs', 'text-align' ),
	),
);
