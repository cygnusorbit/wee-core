<?php
/**
 * Options section extension (Avada parity layer): portfolio.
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
	'fields' => array(
		'layout' => F::choice( __( 'Archive layout', 'wee-core' ), array( '' => __( 'Theme default', 'wee-core' ), 'list' => __( 'One column list', 'wee-core' ) ), '', array( 'group' => 'general' ) ),
		'equal' => F::t( __( 'Equal heights', 'wee-core' ), 'general', false, 'body.post-type-archive-weelloow_portfolio .wp-block-post-template>li', 'height:100%' ),
		'text_layout' => F::m( __( 'Text layout', 'wee-core' ), 'general', array( '' => __( 'Theme default', 'wee-core' ), 'boxed' => __( 'Boxed', 'wee-core' ), 'plain' => __( 'Plain', 'wee-core' ) ), '', 'body.post-type-archive-weelloow_portfolio .wp-block-post-template>li', array( 'boxed' => 'border:1px solid rgba(128,128,128,.25);padding:1rem', 'plain' => 'border:0;padding:0;box-shadow:none;background:transparent' ) ),
		'text_align' => F::s( __( 'Text alignment', 'wee-core' ), 'general', array( '' => __( 'Theme default', 'wee-core' ), 'left' => __( 'Left', 'wee-core' ), 'center' => __( 'Centre', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ) ), '', 'body.post-type-archive-weelloow_portfolio .wp-block-post-template>li', 'text-align' ),
		'page_type' => F::choice( __( 'Pagination type', 'wee-core' ), array( 'numbers' => __( 'Page numbers', 'wee-core' ), 'prevnext' => __( 'Previous and next links only', 'wee-core' ), 'loadmore' => __( 'Load more button', 'wee-core' ), 'infinite' => __( 'Infinite scroll', 'wee-core' ) ), 'numbers', array( 'jskey' => 'pageType', 'group' => 'general' ) ),
		'lm_bg' => F::c( __( 'Load more button background', 'wee-core' ), 'general', '.weelloow-loadmore', 'background' ),
		'lm_color' => F::c( __( 'Load more button text', 'wee-core' ), 'general', '.weelloow-loadmore', 'color' ),
		'lm_hover_bg' => F::c( __( 'Load more button hover background', 'wee-core' ), 'general', '.weelloow-loadmore:hover', 'background' ),
		'lm_hover_color' => F::c( __( 'Load more button hover text', 'wee-core' ), 'general', '.weelloow-loadmore:hover', 'color' ),
		'new_window' => F::tj( __( 'Open project links in a new window', 'wee-core' ), 'general', 'newWindow', false ),
		'with_front' => F::toggle( __( 'Include the permalink front base', 'wee-core' ), true, array( 'desc' => __( 'Adds the front part of your permalink structure before the portfolio slug.', 'wee-core' ), 'depends' => array( 'enabled' => '1' ), 'group' => 'general' ) ),
		'width_100' => F::t( __( '100% width projects', 'wee-core' ), 'single', false, 'body.single-weelloow_portfolio .wp-block-post-content', 'max-width:none!important' ),
		'show_author' => F::t( __( 'Show the author', 'wee-core' ), 'single', true, 'body.single-weelloow_portfolio .wp-block-post-author,body.single-weelloow_portfolio .wp-block-post-author-name', '', 'display:none' ),
		'show_related' => F::t( __( 'Show related projects', 'wee-core' ), 'single', true, 'body.single-weelloow_portfolio .weelloow-related', '', 'display:none' ),
		'show_share' => F::t( __( 'Show the sharing box', 'wee-core' ), 'single', true, 'body.single-weelloow_portfolio .weelloow-share', '', 'display:none' ),
	),
	// css: Parity\Posts::portfolio_css() (patch 276).
	'js' => static function ( array $v ): array {
		return array( 'loadText' => __( 'Load more', 'wee-core' ) );
	},
);
