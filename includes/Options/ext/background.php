<?php
/**
 * Options section extension: background.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'page' => __( 'Page Background', 'wee-core' ),
		'content' => __( 'Main Content Background', 'wee-core' ),
	),
	'assign' => array(
		'color' => 'page',
		'image' => 'page',
		'repeat' => 'page',
		'size' => 'page',
		'position' => 'page',
		'attachment' => 'page',
		'content_bg' => 'content',
	),
	'fields' => array(
		'content_img' => F::i( __( 'Content background image', 'wee-core' ), 'content', '.wp-site-blocks>main' ),
		'content_repeat' => F::s( __( 'Content background repeat', 'wee-core' ), 'content', array( '' => __( 'Default', 'wee-core' ), 'no-repeat' => __( 'No repeat', 'wee-core' ), 'repeat' => __( 'Repeat', 'wee-core' ) ), '', '.wp-site-blocks>main', 'background-repeat' ),
		'content_size' => F::s( __( 'Content background size', 'wee-core' ), 'content', array( '' => __( 'Default', 'wee-core' ), 'cover' => __( 'Cover', 'wee-core' ), 'contain' => __( 'Contain', 'wee-core' ), 'auto' => __( 'Auto', 'wee-core' ) ), '', '.wp-site-blocks>main', 'background-size' ),
		'content_position' => F::s( __( 'Content background position', 'wee-core' ), 'content', array( '' => __( 'Default', 'wee-core' ), 'center center' => __( 'Centre', 'wee-core' ), 'center top' => __( 'Top', 'wee-core' ), 'center bottom' => __( 'Bottom', 'wee-core' ) ), '', '.wp-site-blocks>main', 'background-position' ),
		'content_radius' => F::d( __( 'Content corner radius', 'wee-core' ), 'content', '.wp-site-blocks>main', 'border-radius' ),
		'content_shadow' => F::t( __( 'Content shadow', 'wee-core' ), 'content', false, '.wp-site-blocks>main', 'box-shadow:0 4px 24px rgba(0,0,0,.08)' ),
		'page_fixed_mobile' => F::t( __( 'Scroll (not fixed) page background on phones', 'wee-core' ), 'page', true, 'body', 'background-attachment:scroll', '', array( 'media' => 'mobile' ) ),
	),
);
