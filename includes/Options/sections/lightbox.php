<?php
/**
 * Options section: Lightbox (click an image to see it large).
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Lightbox', 'wee-core' ),
	'icon'   => 'dashicons-format-gallery',
	'order'  => 120,
	'fields' => array(
		'enabled'       => F::toggle( __( 'Enable the lightbox', 'wee-core' ), false ),
		'scope'         => F::select(
			__( 'Images that open in the lightbox', 'wee-core' ),
			array(
				'content'   => __( 'Images in post and page content', 'wee-core' ),
				'galleries' => __( 'Gallery images only', 'wee-core' ),
				'all'       => __( 'All images on the page', 'wee-core' ),
			),
			'content',
			array( 'depends' => array( 'enabled' => '1' ) )
		),
		'group'         => F::toggle( __( 'Browse all images with arrows and the keyboard', 'wee-core' ), true, array( 'depends' => array( 'enabled' => '1' ) ) ),
		'caption'       => F::toggle( __( 'Show the image description under the image', 'wee-core' ), true, array( 'depends' => array( 'enabled' => '1' ) ) ),
		'overlay_close' => F::toggle( __( 'Close when the background is clicked', 'wee-core' ), true, array( 'depends' => array( 'enabled' => '1' ) ) ),
		'opacity'       => F::number( __( 'Background darkness', 'wee-core' ), 0.85, array( 'min' => 0.3, 'max' => 1, 'step' => 0.05, 'desc' => __( 'From 0.3 (light) to 1 (black).', 'wee-core' ), 'depends' => array( 'enabled' => '1' ) ) ),
	),
	'js'     => static function ( array $v ): array {
		if ( '1' !== $v['enabled'] ) {
			return array();
		}

		$selectors = array(
			'content'   => '.wp-block-post-content img,.entry-content img',
			'galleries' => '.wp-block-gallery img',
			'all'       => 'img',
		);

		return array(
			'selector'     => $selectors[ $v['scope'] ],
			'opacity'      => (float) $v['opacity'],
			'caption'      => '1' === $v['caption'],
			'group'        => '1' === $v['group'],
			'overlayClose' => '1' === $v['overlay_close'],
		);
	},
);
