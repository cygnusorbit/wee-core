<?php
/**
 * Options section: Background (page background colour and image).
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Background', 'wee-core' ),
	'icon'   => 'dashicons-art',
	'order'  => 85,
	'fields' => array(
		'color'      => F::color( __( 'Page background colour', 'wee-core' ) ),
		'content_bg' => F::color( __( 'Content area background colour', 'wee-core' ), '', array( 'desc' => __( 'Behind the main content, above the page background.', 'wee-core' ) ) ),
		'image'      => F::image( __( 'Background image', 'wee-core' ) ),
		'repeat'     => F::select(
			__( 'Repeat', 'wee-core' ),
			array(
				'no-repeat' => __( 'No repeat', 'wee-core' ),
				'repeat'    => __( 'Repeat', 'wee-core' ),
				'repeat-x'  => __( 'Repeat horizontally', 'wee-core' ),
				'repeat-y'  => __( 'Repeat vertically', 'wee-core' ),
			),
			'no-repeat'
		),
		'size'       => F::select(
			__( 'Size', 'wee-core' ),
			array(
				'cover'   => __( 'Cover', 'wee-core' ),
				'contain' => __( 'Contain', 'wee-core' ),
				'auto'    => __( 'Original size', 'wee-core' ),
			),
			'cover'
		),
		'position'   => F::select(
			__( 'Position', 'wee-core' ),
			array(
				'center' => __( 'Centre', 'wee-core' ),
				'top'    => __( 'Top', 'wee-core' ),
				'bottom' => __( 'Bottom', 'wee-core' ),
				'left'   => __( 'Left', 'wee-core' ),
				'right'  => __( 'Right', 'wee-core' ),
			),
			'center'
		),
		'attachment' => F::select(
			__( 'Scrolling', 'wee-core' ),
			array(
				'scroll' => __( 'Scrolls with the page', 'wee-core' ),
				'fixed'  => __( 'Fixed (parallax)', 'wee-core' ),
			),
			'scroll'
		),
	),
	'css'    => static function ( array $v ): string {
		$css = '';
		$pos = array(
			'center' => 'center center',
			'top'    => 'center top',
			'bottom' => 'center bottom',
			'left'   => 'left center',
			'right'  => 'right center',
		);

		if ( '' !== $v['color'] ) {
			$css .= 'body,body.weelloow-boxed,html body.weelloow-builder-page{background-color:' . $v['color'] . '}';
		}

		if ( '' !== $v['image'] ) {
			$url  = str_replace( array( '\\', '"' ), array( '%5C', '%22' ), $v['image'] );
			$css .= 'body,body.weelloow-boxed,html body.weelloow-builder-page{background-image:url("' . $url . '");background-repeat:' . $v['repeat'] . ';background-size:' . $v['size'] . ';background-position:' . $pos[ $v['position'] ] . ';background-attachment:' . $v['attachment'] . '}';
		}

		if ( '' !== $v['content_bg'] ) {
			$css .= '.wp-site-blocks>main{background:' . $v['content_bg'] . '}';
		}

		return $css;
	},
);
