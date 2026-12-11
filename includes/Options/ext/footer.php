<?php
/**
 * Options section extension: footer.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'content' => __( 'Footer Content', 'wee-core' ),
		'bg_image' => __( 'Footer Background Image', 'wee-core' ),
		'style' => __( 'Footer Styling', 'wee-core' ),
		'copyright' => __( 'Copyright Bar', 'wee-core' ),
	),
	'assign' => array(
		'copyright' => 'copyright',
		'copyright_text' => 'copyright',
		'align' => 'content',
		'bg' => 'style',
		'text' => 'style',
		'link' => 'style',
		'pad_top' => 'style',
		'pad_bottom' => 'style',
		'border_width' => 'style',
		'border_color' => 'style',
	),
	'fields' => array(
		'columns' => F::s( __( 'Footer columns', 'wee-core' ), 'content', array( '' => __( 'Theme default', 'wee-core' ), '1' => __( '1', 'wee-core' ), '2' => __( '2', 'wee-core' ), '3' => __( '3', 'wee-core' ), '4' => __( '4', 'wee-core' ) ), '', 'footer.wp-block-template-part .wp-block-columns', 'display', array( 'map' => array( '1' => 'display:grid;grid-template-columns:1fr', '2' => 'display:grid;grid-template-columns:repeat(2,1fr)', '3' => 'display:grid;grid-template-columns:repeat(3,1fr)', '4' => 'display:grid;grid-template-columns:repeat(4,1fr)' ) ) ),
		'col_gap' => F::d( __( 'Gap between columns', 'wee-core' ), 'content', 'footer.wp-block-template-part .wp-block-columns', 'gap' ),
		'inner_max' => F::d( __( 'Content max width', 'wee-core' ), 'content', 'footer.wp-block-template-part .is-layout-constrained>*', 'max-width' ),
		'stack_mobile' => F::t( __( 'Stack columns on phones', 'wee-core' ), 'content', true, 'footer.wp-block-template-part .wp-block-columns', 'grid-template-columns:1fr', '', array( 'media' => 'mobile' ) ),
		'bg_img' => F::i( __( 'Background image', 'wee-core' ), 'bg_image', 'footer.wp-block-template-part' ),
		'bg_repeat' => F::s( __( 'Background repeat', 'wee-core' ), 'bg_image', array( '' => __( 'Default', 'wee-core' ), 'no-repeat' => __( 'No repeat', 'wee-core' ), 'repeat' => __( 'Repeat', 'wee-core' ) ), '', 'footer.wp-block-template-part', 'background-repeat' ),
		'bg_size' => F::s( __( 'Background size', 'wee-core' ), 'bg_image', array( '' => __( 'Default', 'wee-core' ), 'cover' => __( 'Cover', 'wee-core' ), 'contain' => __( 'Contain', 'wee-core' ), 'auto' => __( 'Auto', 'wee-core' ) ), '', 'footer.wp-block-template-part', 'background-size' ),
		'bg_position' => F::s( __( 'Background position', 'wee-core' ), 'bg_image', array( '' => __( 'Default', 'wee-core' ), 'center center' => __( 'Centre', 'wee-core' ), 'center top' => __( 'Top', 'wee-core' ), 'center bottom' => __( 'Bottom', 'wee-core' ) ), '', 'footer.wp-block-template-part', 'background-position' ),
		'font_size' => F::d( __( 'Font size', 'wee-core' ), 'style', 'footer.wp-block-template-part', 'font-size' ),
		'line_height' => F::n( __( 'Line height', 'wee-core' ), 'style', '', 'footer.wp-block-template-part', 'line-height', '', array( 'min' => 1, 'max' => 3, 'step' => 0.05 ) ),
		'heading_color' => F::c( __( 'Heading colour', 'wee-core' ), 'style', 'footer.wp-block-template-part h1,footer.wp-block-template-part h2,footer.wp-block-template-part h3,footer.wp-block-template-part h4,footer.wp-block-template-part h5,footer.wp-block-template-part h6', 'color' ),
		'link_hover' => F::c( __( 'Link hover colour', 'wee-core' ), 'style', 'footer.wp-block-template-part a:hover', 'color' ),
		'divider' => F::c( __( 'Divider colour inside the footer', 'wee-core' ), 'style', 'footer.wp-block-template-part hr,footer.wp-block-template-part .wp-block-separator', 'border-color' ),
		'hide_mobile' => F::t( __( 'Hide the footer on phones', 'wee-core' ), 'style', false, 'footer.wp-block-template-part', 'display:none', '', array( 'media' => 'mobile' ) ),
		'copy_bg' => F::c( __( 'Copyright bar background', 'wee-core' ), 'copyright', '.weelloow-copyright', 'background' ),
		'copy_color' => F::c( __( 'Copyright text colour', 'wee-core' ), 'copyright', '.weelloow-copyright', 'color' ),
		'copy_size' => F::d( __( 'Copyright font size', 'wee-core' ), 'copyright', '.weelloow-copyright', 'font-size' ),
		'copy_pad' => F::d( __( 'Copyright top and bottom padding', 'wee-core' ), 'copyright', '.weelloow-copyright', 'padding-block' ),
		'copy_border' => F::c( __( 'Copyright top border colour', 'wee-core' ), 'copyright', '.weelloow-copyright', 'border-top-color' ),
		'top_size' => F::d( __( 'Button size', 'wee-core' ), 'top', '.weelloow-top', 'width', '44px' ),
		'top_shadow' => F::t( __( 'Button shadow', 'wee-core' ), 'top', false, '.weelloow-top', 'box-shadow:0 4px 14px rgba(0,0,0,.25)' ),
		'top_at' => F::nj( __( 'Show after scrolling (px)', 'wee-core' ), 'top', 'topAt', 300, array( 'min' => 50, 'max' => 3000 ) ),
	),
);
