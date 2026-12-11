<?php
/**
 * Options section extension: header.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'content' => __( 'Header Content', 'wee-core' ),
		'bg_image' => __( 'Header Background Image', 'wee-core' ),
		'styling' => __( 'Header Styling', 'wee-core' ),
		'sticky' => __( 'Sticky Header', 'wee-core' ),
	),
	'assign' => array(
		'layout' => 'content',
		'full_width' => 'styling',
		'bg' => 'styling',
		'text' => 'styling',
		'border_width' => 'styling',
		'border_color' => 'styling',
		'shadow' => 'styling',
		'sticky' => 'sticky',
	),
	'fields' => array(
		'min_height' => F::d( __( 'Minimum height', 'wee-core' ), 'content', 'header.wp-block-template-part', 'min-height' ),
		'content_max' => F::d( __( 'Content max width', 'wee-core' ), 'content', 'header.wp-block-template-part .is-layout-constrained>*', 'max-width' ),
		'items_gap' => F::d( __( 'Gap between header items', 'wee-core' ), 'content', 'header.wp-block-template-part .is-layout-flex', 'gap' ),
		'v_align' => F::s( __( 'Vertical alignment', 'wee-core' ), 'content', array( '' => __( 'Theme default', 'wee-core' ), 'flex-start' => __( 'Top', 'wee-core' ), 'center' => __( 'Middle', 'wee-core' ), 'flex-end' => __( 'Bottom', 'wee-core' ), 'stretch' => __( 'Stretch', 'wee-core' ) ), '', 'header.wp-block-template-part .is-layout-flex', 'align-items' ),
		'hide_tagline' => F::t( __( 'Hide the tagline', 'wee-core' ), 'content', false, 'header.wp-block-template-part .wp-block-site-tagline', 'display:none' ),
		'hide_site_title' => F::t( __( 'Hide the site title', 'wee-core' ), 'content', false, 'header.wp-block-template-part .wp-block-site-title', 'display:none' ),
		'overlay' => F::t( __( 'Overlay header on top of the page', 'wee-core' ), 'content', false, 'header.wp-block-template-part', 'position:absolute;left:0;right:0;top:0;z-index:99;width:100%', '', array( 'desc' => __( 'The page content starts under the header.', 'wee-core' ) ) ),
		'hide_mobile' => F::t( __( 'Hide the header on phones', 'wee-core' ), 'content', false, 'header.wp-block-template-part', 'display:none', '', array( 'media' => 'mobile' ) ),
		'mobile_pad' => F::d( __( 'Phone top and bottom padding', 'wee-core' ), 'content', 'header.wp-block-template-part', 'padding-block', '', array( 'media' => 'mobile' ) ),
		'mobile_gap' => F::d( __( 'Phone gap between items', 'wee-core' ), 'content', 'header.wp-block-template-part .is-layout-flex', 'gap', '', array( 'media' => 'mobile' ) ),
		'bg_img' => F::i( __( 'Background image', 'wee-core' ), 'bg_image', 'header.wp-block-template-part' ),
		'bg_repeat' => F::s( __( 'Background repeat', 'wee-core' ), 'bg_image', array( 'repeat' => __( 'Repeat All', 'wee-core' ), 'repeat-x' => __( 'Repeat Horizontally', 'wee-core' ), 'repeat-y' => __( 'Repeat Vertically', 'wee-core' ), 'no-repeat' => __( 'No Repeat', 'wee-core' ) ), 'no-repeat', 'header.wp-block-template-part', 'background-repeat' ),
		'bg_size' => F::s( __( 'Background size', 'wee-core' ), 'bg_image', array( '' => __( 'Default', 'wee-core' ), 'cover' => __( 'Cover', 'wee-core' ), 'contain' => __( 'Contain', 'wee-core' ), 'auto' => __( 'Auto', 'wee-core' ) ), '', 'header.wp-block-template-part', 'background-size' ),
		'bg_position' => F::s( __( 'Background position', 'wee-core' ), 'bg_image', array( '' => __( 'Default', 'wee-core' ), 'center center' => __( 'Centre', 'wee-core' ), 'left top' => __( 'Left top', 'wee-core' ), 'right top' => __( 'Right top', 'wee-core' ), 'center top' => __( 'Top', 'wee-core' ), 'center bottom' => __( 'Bottom', 'wee-core' ) ), '', 'header.wp-block-template-part', 'background-position' ),
		'link_hover' => F::c( __( 'Link hover colour', 'wee-core' ), 'styling', 'header.wp-block-template-part a:hover', 'color' ),
		'radius' => F::d( __( 'Corner radius', 'wee-core' ), 'styling', 'header.wp-block-template-part', 'border-radius' ),
		'blur' => F::t( __( 'Frosted glass effect', 'wee-core' ), 'styling', false, 'header.wp-block-template-part', 'backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px)' ),
		'shrink' => F::tj( __( 'Shrink when the page is scrolled', 'wee-core' ), 'sticky', 'headerShrink', false, array( 'desc' => __( 'Adds a compact look after the visitor scrolls.', 'wee-core' ) ) ),
		'shrink_at' => F::nj( __( 'Scroll distance before shrinking (px)', 'wee-core' ), 'sticky', 'headerShrinkAt', 60, array( 'min' => 10, 'max' => 600 ) ),
		'shrunk_pad' => F::d( __( 'Padding when shrunk', 'wee-core' ), 'sticky', 'header.wp-block-template-part.is-shrunk', 'padding-block' ),
		'shrunk_bg' => F::c( __( 'Background when shrunk', 'wee-core' ), 'sticky', 'header.wp-block-template-part.is-shrunk', 'background' ),
		'shrunk_text' => F::c( __( 'Link colour when shrunk', 'wee-core' ), 'sticky', 'header.wp-block-template-part.is-shrunk a', 'color' ),
		'shrunk_shadow' => F::t( __( 'Shadow when shrunk', 'wee-core' ), 'sticky', false, 'header.wp-block-template-part.is-shrunk', 'box-shadow:0 2px 14px rgba(0,0,0,.12)' ),
		'shrunk_logo' => F::d( __( 'Logo width when shrunk', 'wee-core' ), 'sticky', 'header.wp-block-template-part.is-shrunk .wp-block-site-logo img', 'width' ),
		'sticky_z' => F::n( __( 'Stacking order (z-index)', 'wee-core' ), 'sticky', '', 'header.wp-block-template-part', 'z-index', '', array( 'min' => 0, 'step' => 1 ) ),
	),
);
