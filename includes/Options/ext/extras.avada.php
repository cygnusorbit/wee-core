<?php
/**
 * Options section extension (Avada parity layer): extras.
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
		'pg_border_width' => F::n( __( 'Pagination Border Width', 'wee-core' ), 'pagination', '', '', '', '', array( 'min' => 0, 'max' => 10, 'step' => 1 ) ),
		'pg_nextprev' => F::t( __( 'Show the Previous and Next links', 'wee-core' ), 'pagination', true, '.wp-block-query-pagination-previous,.wp-block-query-pagination-next', '', 'display:none' ),
		'pg_range' => F::n( __( 'Pagination Range', 'wee-core' ), 'pagination', '', '', '', '', array( 'min' => 1, 'max' => 10, 'step' => 1 ) ),
		'gm_sep_style' => F::s( __( 'Grid separator style', 'wee-core' ), 'grid', array( '' => __( 'None', 'wee-core' ), 'solid' => __( 'Solid', 'wee-core' ), 'dashed' => __( 'Dashed', 'wee-core' ), 'dotted' => __( 'Dotted', 'wee-core' ), 'double' => __( 'Double', 'wee-core' ) ), '', 'body.blog .wp-block-post-template>li,body.archive .wp-block-post-template>li', 'border-bottom-style' ),
		'gm_sep_color' => F::c( __( 'Grid separator colour', 'wee-core' ), 'grid', 'body.blog .wp-block-post-template>li,body.archive .wp-block-post-template>li', 'border-bottom-color' ),
		'gm_box_bg' => F::c( __( 'Grid Element Color', 'wee-core' ), 'grid', 'body.blog .wp-block-post-template>li,body.archive .wp-block-post-template>li', 'background' ),
		'ro_grad_top' => F::c( __( 'Image Rollover Gradient Top Color', 'wee-core' ), 'rollover', '', 'color' ),
		'ro_grad_bottom' => F::c( __( 'Image Rollover Gradient Bottom Color', 'wee-core' ), 'rollover', '', 'color' ),
		'pv_mode' => F::choice( __( 'Visitor counter mode', 'wee-core' ), array( 'real' => __( 'Real count', 'wee-core' ), 'fuzzy' => __( 'Steady number between two limits', 'wee-core' ) ), 'real', array( 'group' => 'views' ) ),
	),
	'css' => static function ( array $v ): string {
		$css = '';
		$bw  = isset( $v['pg_border_width'] ) && is_numeric( $v['pg_border_width'] ) ? (int) $v['pg_border_width'] : -1;

		if ( $bw >= 0 ) {
			$css .= '.wp-block-query-pagination a,.wp-block-query-pagination .page-numbers{border-style:solid;border-width:' . $bw . 'px}';
		}

		return $css;
	},

);
