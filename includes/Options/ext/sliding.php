<?php
/**
 * Options section extension: sliding.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'general' => __( 'General', 'wee-core' ),
		'content' => __( 'Content', 'wee-core' ),
		'style' => __( 'Sliding Bar Styling', 'wee-core' ),
		'responsive' => __( 'Responsive', 'wee-core' ),
	),
	'assign' => array(
		'enabled' => 'general',
		'open' => 'general',
		'label' => 'general',
		'content' => 'content',
		'bg' => 'style',
		'text' => 'style',
		'link' => 'style',
		'padding' => 'style',
	),
	'fields' => array(
		'close_on_scroll' => F::tj( __( 'Close the bar when the page is scrolled', 'wee-core' ), 'general', 'closeOnScroll', false ),
		'toggle_side' => F::s( __( 'Toggle button position', 'wee-core' ), 'general', array( '' => __( 'Right', 'wee-core' ), 'center' => __( 'Centre', 'wee-core' ), 'left' => __( 'Left', 'wee-core' ) ), '', '.weelloow-sliding__toggle', 'margin-inline', array( 'map' => array( 'center' => 'margin-inline:auto', 'left' => 'margin-right:auto;margin-left:0', '' => 'margin-left:auto;margin-right:0' ) ) ),
		'speed' => F::n( __( 'Slide speed (ms)', 'wee-core' ), 'general', '', '.weelloow-sliding__panel', 'transition-duration', 'ms', array( 'min' => 0, 'max' => 3000, 'step' => 50 ) ),
		'sticky' => F::t( __( 'Keep the toggle fixed on screen', 'wee-core' ), 'general', false, '.weelloow-sliding', 'position:-webkit-sticky;position:sticky;top:0;z-index:101' ),
		'columns' => F::s( __( 'Columns', 'wee-core' ), 'content', array( '' => __( '1', 'wee-core' ), '2' => __( '2', 'wee-core' ), '3' => __( '3', 'wee-core' ), '4' => __( '4', 'wee-core' ) ), '', '.weelloow-sliding__inner', 'column-count' ),
		'col_gap' => F::d( __( 'Column gap', 'wee-core' ), 'content', '.weelloow-sliding__inner', 'column-gap' ),
		'inner_max' => F::d( __( 'Content max width', 'wee-core' ), 'content', '.weelloow-sliding__inner', 'max-width' ),
		'text_align' => F::s( __( 'Text alignment', 'wee-core' ), 'content', array( '' => __( 'Theme default', 'wee-core' ), 'left' => __( 'Left', 'wee-core' ), 'center' => __( 'Centre', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ) ), '', '.weelloow-sliding__inner', 'text-align' ),
		'font_size' => F::d( __( 'Font size', 'wee-core' ), 'content', '.weelloow-sliding__panel', 'font-size' ),
		'heading_color' => F::c( __( 'Heading colour', 'wee-core' ), 'content', '.weelloow-sliding__panel h1,.weelloow-sliding__panel h2,.weelloow-sliding__panel h3,.weelloow-sliding__panel h4', 'color' ),
		'toggle_bg' => F::c( __( 'Toggle background', 'wee-core' ), 'style', '.weelloow-sliding__toggle', 'background' ),
		'toggle_color' => F::c( __( 'Toggle text colour', 'wee-core' ), 'style', '.weelloow-sliding__toggle', 'color' ),
		'toggle_radius' => F::d( __( 'Toggle corner radius', 'wee-core' ), 'style', '.weelloow-sliding__toggle', 'border-radius' ),
		'toggle_size' => F::d( __( 'Toggle font size', 'wee-core' ), 'style', '.weelloow-sliding__toggle', 'font-size' ),
		'border' => F::c( __( 'Bottom border colour', 'wee-core' ), 'style', '.weelloow-sliding__panel', 'border-bottom-color' ),
		'link_hover' => F::c( __( 'Link hover colour', 'wee-core' ), 'style', '.weelloow-sliding__panel a:hover', 'color' ),
		'shadow' => F::t( __( 'Shadow under the panel', 'wee-core' ), 'style', false, '.weelloow-sliding__panel', 'box-shadow:0 6px 20px rgba(0,0,0,.18)' ),
		'hide_tablet' => F::t( __( 'Hide on tablets', 'wee-core' ), 'responsive', false, '.weelloow-sliding', 'display:none', '', array( 'media' => 'tablet' ) ),
		'cols_mobile' => F::s( __( 'Phone columns', 'wee-core' ), 'responsive', array( '' => __( '1', 'wee-core' ), '2' => __( '2', 'wee-core' ) ), '', '.weelloow-sliding__inner', 'column-count', array( 'media' => 'mobile' ) ),
	),
);
