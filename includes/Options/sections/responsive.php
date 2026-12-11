<?php
/**
 * Options section: Responsive (breakpoints, side padding on small screens, column stacking).
 *
 * @package WeeCore
 */

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Responsive', 'wee-core' ),
	'icon'   => 'dashicons-smartphone',
	'order'  => 20,
	'fields' => array(
		'tablet_breakpoint'  => array(
			'type'    => 'number',
			'label'   => __( 'Tablet breakpoint (px)', 'wee-core' ),
			'desc'    => __( 'Screens up to this width use the tablet values below.', 'wee-core' ),
			'default' => 1024,
			'min'     => 600,
			'max'     => 1600,
			'step'    => 1,
		),
		'mobile_breakpoint'  => array(
			'type'    => 'number',
			'label'   => __( 'Mobile breakpoint (px)', 'wee-core' ),
			'desc'    => __( 'Screens up to this width use the mobile values below.', 'wee-core' ),
			'default' => 767,
			'min'     => 320,
			'max'     => 1000,
			'step'    => 1,
		),
		'tablet_side_padding' => array(
			'type'    => 'dimension',
			'label'   => __( 'Tablet side padding', 'wee-core' ),
			'default' => '24px',
		),
		'mobile_side_padding' => array(
			'type'    => 'dimension',
			'label'   => __( 'Mobile side padding', 'wee-core' ),
			'default' => '16px',
		),
		'columns_breakpoint' => array(
			'type'    => 'number',
			'label'   => __( 'Stack columns below (px)', 'wee-core' ),
			'desc'    => __( 'WordPress column blocks go one under another on screens up to this width. WordPress uses 781.', 'wee-core' ),
			'default' => 781,
			'min'     => 320,
			'max'     => 1400,
			'step'    => 1,
		),
	),
	'css'    => static function ( array $v ): string {
		$tablet = (int) $v['tablet_breakpoint'];
		$mobile = min( (int) $v['mobile_breakpoint'], $tablet );
		$stack  = (int) $v['columns_breakpoint'];

		$css  = '@media (max-width:' . $tablet . 'px){body{padding-left:' . $v['tablet_side_padding'] . ';padding-right:' . $v['tablet_side_padding'] . '}}';
		$css .= '@media (max-width:' . $mobile . 'px){body{padding-left:' . $v['mobile_side_padding'] . ';padding-right:' . $v['mobile_side_padding'] . '}}';
		$css .= '@media (min-width:' . ( $stack + 1 ) . 'px){.wp-block-columns:not(.is-not-stacked-on-mobile){flex-wrap:nowrap}.wp-block-columns:not(.is-not-stacked-on-mobile)>.wp-block-column{flex-basis:0;flex-grow:1}}';
		$css .= '@media (max-width:' . $stack . 'px){.wp-block-columns:not(.is-not-stacked-on-mobile){flex-wrap:wrap}.wp-block-columns:not(.is-not-stacked-on-mobile)>.wp-block-column{flex-basis:100%!important}}';

		return $css;
	},
);
