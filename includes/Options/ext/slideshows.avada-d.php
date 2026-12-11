<?php
/**
 * Options section extension (Avada parity layer D, patch 279): Slideshows and Elastic Slider, field for field.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Slider;
use WeeCore\Options\Store;

defined( 'ABSPATH' ) || exit;

$weeo_el = '.weelloow-slider--elastic';

return array(
	// avada-slideshows v1
	'fields' => array(
		'post_images'     => F::number( __( 'Posts Slideshow Images', 'wee-core' ), 5, array( 'min' => 1, 'max' => 30, 'step' => 1, 'group' => 'general' ) ),
		'video_dots'      => F::toggle( __( 'Pagination Circles Below Video Slides', 'wee-core' ), false, array( 'group' => 'general' ) ),
		'nav_box'         => F::dims( __( 'Navigation Box Dimensions', 'wee-core' ), 'general' ),
		'el_dims'         => F::dims( __( 'Elastic Slider Dimensions', 'wee-core' ), 'elastic', '100%|400px' ),
		'el_anim'         => F::choice( __( 'Animation Type', 'wee-core' ), array( 'sides' => __( 'Sides', 'wee-core' ), 'center' => __( 'Center', 'wee-core' ) ), 'sides', array( 'group' => 'elastic' ) ),
		'el_autoplay'     => F::toggle( __( 'Autoplay', 'wee-core' ), true, array( 'group' => 'elastic' ) ),
		'el_interval'     => F::number( __( 'Slideshow Interval', 'wee-core' ), 3000, array( 'min' => 0, 'max' => 30000, 'step' => 50, 'group' => 'elastic' ) ),
		'el_thumb_w'      => F::number( __( 'Thumbnail Width', 'wee-core' ), 150, array( 'min' => 0, 'max' => 500, 'step' => 1, 'group' => 'elastic' ) ),
		'el_caption_size' => F::d( __( 'Caption Font Size', 'wee-core' ), 'elastic', $weeo_el . ' .weelloow-slider__caption span', 'font-size' ),
	),
	'fields_override' => array(
		'interval' => F::number( __( 'Time per slide (ms)', 'wee-core' ), 5000, array( 'min' => 100, 'max' => 20000, 'step' => 50 ) ),
		'el_speed' => F::n( __( 'Elastic transition speed (ms)', 'wee-core' ), 'elastic', '', $weeo_el . ' .weelloow-slider__track', 'transition-duration', 'ms', array( 'min' => 0, 'max' => 5000, 'step' => 50 ) ),
	),
	'descs' => array(
		'post_images'      => __( 'Controls the number of featured image boxes for blog/portfolio posts and pages.', 'wee-core' ),
		'autoplay'         => __( 'Turn on to autoplay the slideshows.', 'wee-core' ),
		'smooth_height'    => __( 'Turn on to enable smooth height on slideshows when using images with different heights. Please note, smooth height is disabled on blog grid layout.', 'wee-core' ),
		'interval'         => __( 'Controls the speed of slideshows for the slider element and sliders within posts. ex: 1000 = 1 second.', 'wee-core' ),
		'video_dots'       => __( 'Turn on to show pagination circles below a video slide for the slider element. Turn off to hide them on video slides.', 'wee-core' ),
		'nav_box'          => __( 'Controls the width and height of the navigation box. Enter values including any valid CSS unit, ex: 30px, 30px.', 'wee-core' ),
		'arrow_size'       => __( 'Controls the font size of the navigation arrow. Enter value including CSS unit (px, em, rem), ex: 14px.', 'wee-core' ),
		'el_dims'          => __( 'Controls the width and height for the elastic slider. Enter values including any valid CSS unit, ex: 100%, 400px.', 'wee-core' ),
		'el_anim'          => __( 'Controls if the elastic slides animate from the sides or center.', 'wee-core' ),
		'el_autoplay'      => __( 'Turn on to autoplay the elastic slides.', 'wee-core' ),
		'el_interval'      => __( 'Controls how long each elastic slide is visible. ex: 1000 = 1 second.', 'wee-core' ),
		'el_speed'         => __( 'Controls the speed of the elastic slider slideshow. ex: 1000 = 1 second.', 'wee-core' ),
		'el_thumb_w'       => __( 'Controls the width of the elastic slider thumbnail images. In pixels.', 'wee-core' ),
		'el_title_size'    => __( 'Controls the font size for elastic slider title. Enter value including CSS unit (px, em, rem), ex: 42px.', 'wee-core' ),
		'el_caption_size'  => __( 'Controls the font size for elastic slider caption. Enter value including CSS unit (px, em, rem), ex: 20px.', 'wee-core' ),
		'el_title_color'   => __( 'Controls the color of the elastic slider title.', 'wee-core' ),
		'el_caption_color' => __( 'Controls the color of the elastic slider caption.', 'wee-core' ),
		'effect'           => __( 'Use the shortcode [weelloow_slider ids="12,15,18"] with media library image or video IDs. Add effect="elastic" for the Elastic Slider.', 'wee-core' ),
	),
	'deps' => array(
		'interval'    => array(),
		'pause_hover' => array(),
	),
	'field_order' => array(
		'post_images', 'autoplay', 'smooth_height', 'interval', 'video_dots', 'nav_box', 'arrow_size',
		'el_dims', 'el_anim', 'el_autoplay', 'el_interval', 'el_speed', 'el_thumb_w', 'el_title_size', 'el_caption_size', 'el_title_color', 'el_caption_color',
	),
	'css' => static function ( array $v ): string {
		$all = Store::values();

		return Slider::css( $v ) . Slider::elastic_css( isset( $all['elastic'] ) ? $all['elastic'] : array() );
	},
	'hooks' => static function ( array $v ): void {
		\WeeCore\Options\Parity\Gallery::boot();
	},
);
