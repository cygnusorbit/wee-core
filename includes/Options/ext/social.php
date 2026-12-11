<?php
/**
 * Options section extension: social.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'icons' => __( 'Social Media Icons', 'wee-core' ),
		'header' => __( 'Header Social Icons Styling', 'wee-core' ),
		'footer' => __( 'Footer Social Icons Styling', 'wee-core' ),
		'sharing' => __( 'Social Sharing', 'wee-core' ),
	),
	'assign' => array(
		'facebook' => 'icons',
		'x' => 'icons',
		'instagram' => 'icons',
		'youtube' => 'icons',
		'linkedin' => 'icons',
		'tiktok' => 'icons',
		'pinterest' => 'icons',
		'github' => 'icons',
		'telegram' => 'icons',
		'whatsapp' => 'icons',
		'reddit' => 'icons',
		'snapchat' => 'icons',
		'vimeo' => 'icons',
		'spotify' => 'icons',
		'discord' => 'icons',
		'twitch' => 'icons',
		'dribbble' => 'icons',
		'behance' => 'icons',
		'medium' => 'icons',
		'threads' => 'icons',
		'bluesky' => 'icons',
		'mastodon' => 'icons',
		'rss' => 'icons',
		'email' => 'icons',
		'style' => 'icons',
		'size' => 'icons',
		'bg' => 'icons',
		'color' => 'icons',
		'new_tab' => 'icons',
		'in_header' => 'header',
		'in_footer' => 'footer',
		'share' => 'sharing',
		'share_title' => 'sharing',
	),
	'fields' => array(
		'hdr_size' => F::d( __( 'Icon size', 'wee-core' ), 'header', '.weelloow-social--hdr', '--weelloow-social-size' ),
		'hdr_bg' => F::c( __( 'Icon background', 'wee-core' ), 'header', '.weelloow-social--hdr', '--weelloow-social-bg' ),
		'hdr_color' => F::c( __( 'Icon colour', 'wee-core' ), 'header', '.weelloow-social--hdr', '--weelloow-social-color' ),
		'hdr_hover_bg' => F::c( __( 'Icon hover background', 'wee-core' ), 'header', '.weelloow-social--hdr a:hover', 'background' ),
		'hdr_gap' => F::d( __( 'Gap between icons', 'wee-core' ), 'header', '.weelloow-social--hdr', 'gap' ),
		'hdr_align' => F::s( __( 'Alignment', 'wee-core' ), 'header', array( '' => __( 'Theme default', 'wee-core' ), 'flex-start' => __( 'Left', 'wee-core' ), 'center' => __( 'Centre', 'wee-core' ), 'flex-end' => __( 'Right', 'wee-core' ) ), '', '.weelloow-social--hdr', 'justify-content' ),
		'hdr_margin' => F::d( __( 'Top and bottom margin', 'wee-core' ), 'header', '.weelloow-social--hdr', 'margin-block' ),
		'hdr_hide_mobile' => F::t( __( 'Hide on phones', 'wee-core' ), 'header', false, '.weelloow-social--hdr', 'display:none', '', array( 'media' => 'mobile' ) ),
		'ftr_size' => F::d( __( 'Icon size', 'wee-core' ), 'footer', '.weelloow-social--ftr', '--weelloow-social-size' ),
		'ftr_bg' => F::c( __( 'Icon background', 'wee-core' ), 'footer', '.weelloow-social--ftr', '--weelloow-social-bg' ),
		'ftr_color' => F::c( __( 'Icon colour', 'wee-core' ), 'footer', '.weelloow-social--ftr', '--weelloow-social-color' ),
		'ftr_hover_bg' => F::c( __( 'Icon hover background', 'wee-core' ), 'footer', '.weelloow-social--ftr a:hover', 'background' ),
		'ftr_gap' => F::d( __( 'Gap between icons', 'wee-core' ), 'footer', '.weelloow-social--ftr', 'gap' ),
		'ftr_align' => F::s( __( 'Alignment', 'wee-core' ), 'footer', array( '' => __( 'Theme default', 'wee-core' ), 'flex-start' => __( 'Left', 'wee-core' ), 'center' => __( 'Centre', 'wee-core' ), 'flex-end' => __( 'Right', 'wee-core' ) ), '', '.weelloow-social--ftr', 'justify-content' ),
		'ftr_margin' => F::d( __( 'Top and bottom margin', 'wee-core' ), 'footer', '.weelloow-social--ftr', 'margin-block' ),
		'ftr_hide_mobile' => F::t( __( 'Hide on phones', 'wee-core' ), 'footer', false, '.weelloow-social--ftr', 'display:none', '', array( 'media' => 'mobile' ) ),
		'share_align' => F::s( __( 'Share icons alignment', 'wee-core' ), 'sharing', array( '' => __( 'Theme default', 'wee-core' ), 'flex-start' => __( 'Left', 'wee-core' ), 'center' => __( 'Centre', 'wee-core' ), 'flex-end' => __( 'Right', 'wee-core' ) ), '', '.weelloow-share .weelloow-social', 'justify-content' ),
		'share_heading_size' => F::d( __( 'Share heading size', 'wee-core' ), 'sharing', '.weelloow-share h2', 'font-size' ),
		'share_heading_color' => F::c( __( 'Share heading colour', 'wee-core' ), 'sharing', '.weelloow-share h2', 'color' ),
		'share_top_border' => F::c( __( 'Line above the share links', 'wee-core' ), 'sharing', '.weelloow-share', 'border-top-color' ),
	),
);
