<?php
/**
 * Options section: Layout (boxed or wide, widths, offsets, shadow, padding).
 *
 * @package WeeCore
 */

defined( 'ABSPATH' ) || exit;

return array(
	'title'      => __( 'Layout', 'wee-core' ),
	'icon'       => 'dashicons-layout',
	'order'      => 10,
	'fields'     => array(
		'layout'         => array(
			'type'    => 'choice',
			'label'   => __( 'Layout', 'wee-core' ),
			'desc'    => __( 'Controls the site layout.', 'wee-core' ),
			'choices' => array(
				'boxed' => __( 'Boxed', 'wee-core' ),
				'wide'  => __( 'Wide', 'wee-core' ),
			),
			'default' => 'wide',
		),
		'site_width'     => array(
			'type'    => 'dimension',
			'label'   => __( 'Site width', 'wee-core' ),
			'desc'    => __( 'Overall site width. Enter a value with a CSS unit, for example 1200px.', 'wee-core' ),
			'default' => '1200px',
		),
		'content_width'  => array(
			'type'    => 'dimension',
			'label'   => __( 'Content width', 'wee-core' ),
			'desc'    => __( 'Width of text and other constrained content inside the page, for example 720px.', 'wee-core' ),
			'default' => '720px',
		),
		'boxed_bg'       => array(
			'type'    => 'color',
			'label'   => __( 'Boxed mode outer background', 'wee-core' ),
			'desc'    => __( 'Colour shown around the box.', 'wee-core' ),
			'default' => '#f1f1f1',
			'depends' => array( 'layout' => 'boxed' ),
		),
		'boxed_top'      => array(
			'type'    => 'dimension',
			'label'   => __( 'Boxed mode top offset', 'wee-core' ),
			'default' => '0px',
			'depends' => array( 'layout' => 'boxed' ),
		),
		'boxed_bottom'   => array(
			'type'    => 'dimension',
			'label'   => __( 'Boxed mode bottom offset', 'wee-core' ),
			'default' => '0px',
			'depends' => array( 'layout' => 'boxed' ),
		),
		'boxed_shadow'   => array(
			'type'    => 'select',
			'label'   => __( 'Boxed mode shadow', 'wee-core' ),
			'choices' => array(
				'none'   => __( 'No shadow', 'wee-core' ),
				'light'  => __( 'Light', 'wee-core' ),
				'medium' => __( 'Medium', 'wee-core' ),
				'heavy'  => __( 'Heavy', 'wee-core' ),
			),
			'default' => 'none',
			'depends' => array( 'layout' => 'boxed' ),
		),
		'content_top'    => array(
			'type'    => 'dimension',
			'label'   => __( 'Page content top padding', 'wee-core' ),
			'default' => '0px',
		),
		'content_bottom' => array(
			'type'    => 'dimension',
			'label'   => __( 'Page content bottom padding', 'wee-core' ),
			'default' => '0px',
		),
		'side_padding'   => array(
			'type'    => 'dimension',
			'label'   => __( 'Page side padding', 'wee-core' ),
			'desc'    => __( 'Space on the left and right of the page on wide screens.', 'wee-core' ),
			'default' => '24px',
		),
	),
	'body_class' => static function ( array $v ): array {
		return array( 'boxed' === $v['layout'] ? 'weelloow-boxed' : 'weelloow-wide' );
	},
	'css'        => static function ( array $v ): string {
		$css = ':root{--weelloow-site-width:' . $v['site_width'] . ';--wp--style--global--wide-size:' . $v['site_width'] . ';--wp--style--global--content-size:' . $v['content_width'] . ';--weelloow-side-padding:' . $v['side_padding'] . '}';
		$css .= 'body{padding-left:var(--weelloow-side-padding);padding-right:var(--weelloow-side-padding)}';
		// A changed Site width also sizes boxed builder containers; the default leaves them alone. wee-patch-1258.
		if ( '1200px' !== $v['site_width'] ) {
			$css .= ':root{--wee-content-width:' . $v['site_width'] . '}';
		}
		$css .= '.wp-site-blocks>main{padding-top:' . $v['content_top'] . ';padding-bottom:' . $v['content_bottom'] . '}';

		if ( 'boxed' === $v['layout'] ) {
			$shadows = array(
				'none'   => 'none',
				'light'  => '0 0 20px rgba(0,0,0,.12)',
				'medium' => '0 0 40px rgba(0,0,0,.22)',
				'heavy'  => '0 0 60px rgba(0,0,0,.4)',
			);

			$css .= 'html{background:' . $v['boxed_bg'] . '}';
			$css .= 'body.weelloow-boxed{box-sizing:border-box;max-width:' . $v['site_width'] . ';margin:' . $v['boxed_top'] . ' auto ' . $v['boxed_bottom'] . ';box-shadow:' . $shadows[ $v['boxed_shadow'] ] . ';background:var(--wp--preset--color--background,#fff)}';
		}

		return $css;
	},
);
