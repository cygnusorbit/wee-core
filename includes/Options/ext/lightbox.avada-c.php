<?php
/**
 * Options section extension (Avada parity layer): lightbox.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'groups_add' => array(
		'behaviour' => __( 'Behaviour', 'wee-core' ),
		'skin' => __( 'Skin and Colours', 'wee-core' ),
		'thumbs' => __( 'Thumbnails', 'wee-core' ),
		'video' => __( 'Video', 'wee-core' ),
	),
	'assign' => array(
	),
	'fields' => array(
		'featured' => F::tj( __( 'Open the featured image of a single post in the lightbox', 'wee-core' ), 'behaviour', 'featured', false, array( 'depends' => array( 'enabled' => '1' ) ) ),
		'autoplay' => F::tj( __( 'Play the slideshow automatically', 'wee-core' ), 'behaviour', 'autoplay', false, array( 'depends' => array( 'enabled' => '1' ) ) ),
		'autoplay_ms' => F::nj( __( 'Time on each image (ms)', 'wee-core' ), 'behaviour', 'autoplayMs', '', array( 'min' => 1000, 'max' => 20000, 'step' => 250, 'depends' => array( 'enabled' => '1', 'autoplay' => '1' ) ) ),
		'swipe_close' => F::tj( __( 'Swipe up or down to close', 'wee-core' ), 'behaviour', 'swipeClose', false, array( 'depends' => array( 'enabled' => '1' ) ) ),
		'autohide' => F::tj( __( 'Hide the controls when idle', 'wee-core' ), 'behaviour', 'autohide', false, array( 'depends' => array( 'enabled' => '1' ) ) ),
		'autohide_ms' => F::nj( __( 'Idle time before hiding (ms)', 'wee-core' ), 'behaviour', 'autohideMs', '', array( 'min' => 1000, 'max' => 10000, 'step' => 250, 'depends' => array( 'enabled' => '1', 'autohide' => '1' ) ) ),
		'deeplink' => F::tj( __( 'Give every opened image its own web address', 'wee-core' ), 'behaviour', 'deeplink', false, array( 'depends' => array( 'enabled' => '1' ) ) ),
		'transition' => F::choice( __( 'Change effect', 'wee-core' ), array( '' => __( 'Fade', 'wee-core' ), 'slide' => __( 'Slide', 'wee-core' ), 'zoom' => __( 'Zoom', 'wee-core' ), 'none' => __( 'None', 'wee-core' ) ), '', array( 'jskey' => 'transition', 'depends' => array( 'enabled' => '1' ), 'group' => 'behaviour' ) ),
		'slide_ms' => F::n( __( 'Change speed (ms)', 'wee-core' ), 'behaviour', '300', '.weelloow-lb', '--weelloow-lb-speed', 'ms', array( 'min' => 0, 'max' => 2000, 'step' => 50 ) ),
		'open_ms' => F::n( __( 'Opening speed (ms)', 'wee-core' ), 'behaviour', '200', '.weelloow-lb', '--weelloow-lb-open', 'ms', array( 'min' => 0, 'max' => 2000, 'step' => 50 ) ),
		'scale' => F::m( __( 'Image scaling', 'wee-core' ), 'behaviour', array( '' => __( 'Fit inside the screen', 'wee-core' ), 'fill' => __( 'Fill the screen', 'wee-core' ), 'original' => __( 'Original size', 'wee-core' ) ), '', '.weelloow-lb img', array( 'fill' => 'max-height:92vh;min-height:60vh;object-fit:cover', 'original' => 'max-width:none;max-height:none' ) ),
		'skin' => F::choice( __( 'Skin', 'wee-core' ), array( 'dark' => __( 'Dark', 'wee-core' ), 'light' => __( 'Light', 'wee-core' ) ), 'dark', array( 'group' => 'skin' ) ),
		'text_color' => F::c( __( 'Text and icon colour', 'wee-core' ), 'skin', '.weelloow-lb,.weelloow-lb button,.weelloow-lb__caption,.weelloow-lb__bar', 'color' ),
		'accent' => F::c( __( 'Accent colour', 'wee-core' ), 'skin', '.weelloow-lb', '--weelloow-lb-accent' ),
		'blur' => F::n( __( 'Background blur (px)', 'wee-core' ), 'skin', '', '', '', '', array( 'min' => 0, 'max' => 30, 'step' => 1 ) ),
		'counter' => F::tj( __( 'Show the image counter', 'wee-core' ), 'skin', 'counter', false, array( 'depends' => array( 'enabled' => '1' ) ) ),
		'fullscreen' => F::tj( __( 'Show the full screen button', 'wee-core' ), 'skin', 'fullscreen', false, array( 'depends' => array( 'enabled' => '1' ) ) ),
		'download' => F::tj( __( 'Show the download button', 'wee-core' ), 'skin', 'download', false, array( 'depends' => array( 'enabled' => '1' ) ) ),
		'share' => F::tj( __( 'Show the share button', 'wee-core' ), 'skin', 'share', false, array( 'depends' => array( 'enabled' => '1' ) ) ),
		'icon_size' => F::d( __( 'Toolbar icon size', 'wee-core' ), 'skin', '.weelloow-lb__bar', '--weelloow-lb-icon' ),
		'bar_gap' => F::d( __( 'Space between toolbar icons', 'wee-core' ), 'skin', '.weelloow-lb__bar', 'gap' ),
		'thumb_size' => F::d( __( 'Thumbnail size', 'wee-core' ), 'thumbs', '.weelloow-lb__thumbs', '--weelloow-lb-thumb' ),
		'thumb_radius' => F::d( __( 'Thumbnail corner radius', 'wee-core' ), 'thumbs', '.weelloow-lb__thumbs button', 'border-radius' ),
		'cap_title' => F::tj( __( 'Show the image title above the description', 'wee-core' ), 'thumbs', 'capTitle', false, array( 'depends' => array( 'enabled' => '1' ) ) ),
		'cap_hover' => F::tb( __( 'Show the caption only on hover', 'wee-core' ), 'thumbs', 'weelloow-lb-cap-hover', false ),
		'video' => F::tj( __( 'Open YouTube, Vimeo and video file links in the lightbox', 'wee-core' ), 'video', 'video', false, array( 'depends' => array( 'enabled' => '1' ) ) ),
		'vid_auto' => F::tj( __( 'Start videos automatically', 'wee-core' ), 'video', 'vidAuto', false, array( 'depends' => array( 'enabled' => '1', 'video' => '1' ) ) ),
	),
	// css: lightbox v3, Parity\Lightbox::css() (patch 279).
);
