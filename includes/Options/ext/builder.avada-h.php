<?php
/**
 * Options section extension (Avada parity layer H, patch 294): Builder Elements batch 2b.
 * New Wee-Builder elements Counter Circle, FAQ, Flip Box, Gallery and Modal with Avada's rows.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Parity\ElementsD as D;

defined( 'ABSPATH' ) || exit;

$yn     = array( 'yes' => __( 'Yes', 'wee-core' ), 'no' => __( 'No', 'wee-core' ) );
$weight = array( '' => __( 'Default', 'wee-core' ), '100' => '100', '200' => '200', '300' => '300', '400' => '400', '500' => '500', '600' => '600', '700' => '700', '800' => '800', '900' => '900' );
$case   = array( '' => __( 'Default', 'wee-core' ), 'none' => __( 'None', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'lowercase' => __( 'Lowercase', 'wee-core' ), 'capitalize' => __( 'Capitalize', 'wee-core' ) );
$r      = static function ( int $min, int $max, $step = 1 ): array {
	return array( 'min' => $min, 'max' => $max, 'step' => $step );
};
$ch     = static function ( string $label, string $group, array $choices, string $default, array $x = array() ): array {
	return F::choice( $label, $choices, $default, array_merge( array( 'group' => $group ), $x ) );
};
$typo   = static function ( string $prefix, string $sel ) use ( $weight, $case ): array {
	return array(
		$prefix . '_font'   => array( F::f( __( 'Font', 'wee-core' ), 'faq', $sel ), '' ),
		$prefix . '_weight' => array( F::s( __( 'Font weight', 'wee-core' ), 'faq', $weight, '', $sel, 'font-weight' ), '' ),
		$prefix . '_size'   => array( F::d( __( 'Font size', 'wee-core' ), 'faq', $sel, 'font-size' ), '' ),
		$prefix . '_lh'     => array( F::d( __( 'Line height', 'wee-core' ), 'faq', $sel, 'line-height' ), '' ),
		$prefix . '_ls'     => array( F::d( __( 'Letter spacing', 'wee-core' ), 'faq', $sel, 'letter-spacing' ), '' ),
		$prefix . '_case'   => array( F::s( __( 'Text case', 'wee-core' ), 'faq', $case, '', $sel, 'text-transform' ), '' ),
	);
};
$parts  = static function ( string $prefix ): array {
	return array( 'family' => $prefix . '_font', 'variant' => $prefix . '_weight', 'size' => $prefix . '_size', 'line_height' => $prefix . '_lh', 'spacing' => $prefix . '_ls', 'transform' => $prefix . '_case' );
};

$rows = array_merge(
	array(
		// Counter Circles.
		'counter_filled_color'   => array( F::c( __( 'Counter Circles Filled Color', 'wee-core' ), 'counter-circle' ), __( 'Controls the color of the filled circle.', 'wee-core' ) ),
		'counter_unfilled_color' => array( F::c( __( 'Counter Circles Unfilled Color', 'wee-core' ), 'counter-circle' ), __( 'Controls the color of the unfilled circle.', 'wee-core' ) ),

		// FAQ.
		'faq_featured_image'              => array( F::t( __( 'FAQ Featured Images', 'wee-core' ), 'faq', false ), __( 'Turn on to display featured images.', 'wee-core' ) ),
		'faq_filters'                     => array( $ch( __( 'FAQ Filters', 'wee-core' ), 'faq', array( 'yes' => __( 'Show', 'wee-core' ), 'yes_without_all' => __( 'Show without "All"', 'wee-core' ), 'no' => __( 'Hide', 'wee-core' ) ), 'yes' ), __( 'Controls how the filters display for FAQs.', 'wee-core' ) ),
		'faq_accordion_type'              => array( $ch( __( 'FAQs in Toggles or Accordions', 'wee-core' ), 'faq', array( 'toggles' => __( 'Toggles', 'wee-core' ), 'accordions' => __( 'Accordions', 'wee-core' ) ), 'accordions' ), __( 'Toggles allow several items to be open at a time. Accordions only allow one item to be open at a time.', 'wee-core' ) ),
		'faq_accordion_boxed_mode'        => array( F::t( __( 'FAQ Items in Boxed Mode', 'wee-core' ), 'faq', false ), __( 'Turn on to display items in boxed mode. FAQ Item divider line must be disabled for this option to work.', 'wee-core' ) ),
		'faq_accordion_border_size'       => array( F::n( __( 'FAQ Item Boxed Mode Border Width', 'wee-core' ), 'faq', '1', '', '', '', $r( 0, 20 ) ), __( 'Controls the border size of the FAQ item. In pixels.', 'wee-core' ) ),
		'faq_accordian_border_color'      => array( F::c( __( 'FAQ Item Boxed Mode Border Color', 'wee-core' ), 'faq' ), __( 'Controls the border color of the FAQ item.', 'wee-core' ) ),
		'faq_accordian_background_color'  => array( F::c( __( 'FAQ Item Boxed Mode Background Color', 'wee-core' ), 'faq' ), __( 'Controls the background color of the FAQ item.', 'wee-core' ) ),
		'faq_accordian_hover_color'       => array( F::c( __( 'FAQ Item Boxed Mode Background Hover Color', 'wee-core' ), 'faq' ), __( 'Controls the background hover color of the FAQ item.', 'wee-core' ) ),
		'faq_accordion_divider_line'      => array( F::t( __( 'FAQ Item Divider Line', 'wee-core' ), 'faq', true ), __( 'Turn on to display a divider line between each item.', 'wee-core' ) ),
		'faq_accordion_divider_color'     => array( F::c( __( 'FAQ Item Divider Line Color', 'wee-core' ), 'faq' ), __( 'Controls the color of FAQ item divider line.', 'wee-core' ) ),
		'faq_accordion_divider_hover_color' => array( F::c( __( 'FAQ Item Divider Line Hover Color', 'wee-core' ), 'faq' ), __( 'Controls the hover color of FAQ item divider line.', 'wee-core' ) ),
		'faq_accordion_title_typography'  => array( F::typo( __( 'FAQ Item Title Typography', 'wee-core' ), 'faq', $parts( 'faq_title' ) ), __( 'Choose the typography for all FAQ items titles.', 'wee-core' ) ),
	),
	$typo( 'faq_title', D::FT ),
	array(
		'faq_accordion_icon_size'         => array( F::n( __( 'FAQ Item Icon Size', 'wee-core' ), 'faq', '', '', '', '', $r( 0, 40 ) ), __( 'Set the size of the icon. In pixels.', 'wee-core' ) ),
		'faq_accordian_icon_color'        => array( F::c( __( 'FAQ Item Icon Color', 'wee-core' ), 'faq' ), __( 'Controls the color of icon in FAQ box.', 'wee-core' ) ),
		'faq_accordion_icon_boxed'        => array( F::t( __( 'FAQ Item Icon Boxed Mode', 'wee-core' ), 'faq', true ), __( 'Turn on to display icon in boxed mode.', 'wee-core' ) ),
		'faq_accordian_inactive_color'    => array( F::c( __( 'FAQ Item Icon Inactive Box Color', 'wee-core' ), 'faq' ), __( 'Controls the color of the inactive FAQ box.', 'wee-core' ) ),
		'faq_accordion_content_typography' => array( F::typo( __( 'FAQ Item Content Typography', 'wee-core' ), 'faq', $parts( 'faq_content' ) ), __( 'Choose the typography for all FAQ items content.', 'wee-core' ) ),
	),
	$typo( 'faq_content', D::FC ),
	array(
		'faq_accordion_icon_align'        => array( $ch( __( 'FAQ Item Icon Alignment', 'wee-core' ), 'faq', array( 'left' => __( 'Left', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ) ), 'left' ), __( 'Controls the alignment of the icon.', 'wee-core' ) ),
		'faq_accordian_active_color'      => array( F::c( __( 'FAQ Title & Icon Hover Color', 'wee-core' ), 'faq', D::FT . ':hover', 'color' ), __( 'Controls the color of the item title and the icon ( the icon box, when boxed ) on hover.', 'wee-core' ) ),
		'faq_accordian_active_accent_color' => array( F::c( __( 'FAQ Title & Icon Active Color', 'wee-core' ), 'faq', ':where(.wee-faq) .wee-faq__item[open] > .wee-faq__title', 'color' ), __( 'Controls the color of the item title and the icon ( the icon box, when boxed ) while the item is open. Leave empty for the title color and the hover color of the icon.', 'wee-core' ) ),

		// Flip Boxes.
		'flip_boxes_flip_effect'    => array( $ch( __( 'Flip Effect', 'wee-core' ), 'flip-box', array( 'classic' => __( 'Classic', 'wee-core' ), '3d' => __( '3d', 'wee-core' ) ), 'classic' ), __( 'Set the flip effect for the boxes.', 'wee-core' ) ),
		'flip_boxes_flip_direction' => array( $ch( __( 'Flip Direction', 'wee-core' ), 'flip-box', array( 'left' => __( 'Flip Left', 'wee-core' ), 'right' => __( 'Flip Right', 'wee-core' ), 'up' => __( 'Flip Up', 'wee-core' ), 'down' => __( 'Flip Down', 'wee-core' ) ), 'right' ), __( 'Set the direction in which the boxes should flip.', 'wee-core' ) ),
		'flip_boxes_flip_duration'  => array( F::n( __( 'Flip Duration', 'wee-core' ), 'flip-box', '0.8', '', '', '', $r( 0, 2, 0.1 ) ), __( 'Set the speed at which the boxes flip.', 'wee-core' ) ),
		'flip_boxes_equal_heights'  => array( $ch( __( 'Equal Heights', 'wee-core' ), 'flip-box', $yn, 'no' ), __( 'Set to yes to display flip boxes to equal heights.', 'wee-core' ) ),
		'flip_boxes_front_bg'       => array( F::c( __( 'Flip Box Background Color Frontside', 'wee-core' ), 'flip-box' ), __( 'Controls the color of the frontside background.', 'wee-core' ) ),
		'flip_boxes_front_heading'  => array( F::c( __( 'Flip Box Heading Color Frontside', 'wee-core' ), 'flip-box' ), __( 'Controls the color of the frontside heading.', 'wee-core' ) ),
		'flip_boxes_front_text'     => array( F::c( __( 'Flip Box Text Color Frontside', 'wee-core' ), 'flip-box' ), __( 'Controls the color of the frontside text.', 'wee-core' ) ),
		'flip_boxes_back_bg'        => array( F::c( __( 'Flip Box Background Color Backside', 'wee-core' ), 'flip-box' ), __( 'Controls the color of the backside background.', 'wee-core' ) ),
		'flip_boxes_back_heading'   => array( F::c( __( 'Flip Box Heading Color Backside', 'wee-core' ), 'flip-box' ), __( 'Controls the color of the backside heading.', 'wee-core' ) ),
		'flip_boxes_back_text'      => array( F::c( __( 'Flip Box Text Color Backside', 'wee-core' ), 'flip-box' ), __( 'Controls the color of the backside text.', 'wee-core' ) ),
		'flip_boxes_border_size'    => array( F::n( __( 'Flip Box Border Size', 'wee-core' ), 'flip-box', '1', '', '', '', $r( 0, 50 ) ), __( 'Controls the border size of the flip box background. In pixels.', 'wee-core' ) ),
		'flip_boxes_border_color'   => array( F::c( __( 'Flip Box Border Color', 'wee-core' ), 'flip-box' ), __( 'Controls the border color of flip box background.', 'wee-core' ) ),
		'flip_boxes_border_radius'  => array( F::d( __( 'Flip Box Border Radius', 'wee-core' ), 'flip-box', '', '', '6px' ), __( 'Controls the border radius of the flip box background. Enter value including any valid CSS unit, ex: 6px.', 'wee-core' ) ),

		// Gallery.
		'gallery_limit'                 => array( F::n( __( 'Number Of Items', 'wee-core' ), 'gallery', '-1', '', '', '', $r( -1, 25 ) ), __( 'Choose the number of items you want to display. Set to -1 to display all. Set to 0 to use number of items from Settings > Reading.', 'wee-core' ) ),
		'gallery_pagination_type'       => array( $ch( __( 'Pagination Type', 'wee-core' ), 'gallery', array( 'button' => __( 'Load More Button', 'wee-core' ), 'infinite' => __( 'Infinite Scrolling', 'wee-core' ) ), 'button' ), __( 'Choose the pagination type.', 'wee-core' ) ),
		'gallery_load_more_button_text' => array( F::text( __( 'Load More Button Text', 'wee-core' ), 'Load More', array( 'group' => 'gallery' ) ), __( 'Insert custom load more button text.', 'wee-core' ) ),
		'gallery_picture_size'          => array( $ch( __( 'Picture Size', 'wee-core' ), 'gallery', array( 'fixed' => __( 'Fixed', 'wee-core' ), 'auto' => __( 'Auto', 'wee-core' ) ), 'auto' ), __( 'Fixed = width and height will be fixedAuto = width and height will adjust to the image.', 'wee-core' ) ),
		'gallery_layout'                => array( $ch( __( 'Gallery Layout', 'wee-core' ), 'gallery', array( 'grid' => __( 'Grid', 'wee-core' ), 'masonry' => __( 'Masonry', 'wee-core' ) ), 'grid' ), __( 'Select the gallery layout type.', 'wee-core' ) ),
		'gallery_columns'               => array( F::n( __( 'Number of Columns', 'wee-core' ), 'gallery', '3', '', '', '', $r( 1, 6 ) ), __( 'Set the number of columns per row. IMPORTANT: Masonry layout does not work with 1 column.', 'wee-core' ) ),
		'gallery_column_spacing'        => array( F::n( __( 'Column Spacing', 'wee-core' ), 'gallery', '10', '', '', '', $r( 0, 300 ) ), __( 'Controls the column spacing for gallery images. In pixels.', 'wee-core' ) ),
		'gallery_hover_type'            => array( F::s( __( 'Hover Type', 'wee-core' ), 'gallery', array( '' => __( 'Default', 'wee-core' ), 'none' => __( 'None', 'wee-core' ), 'zoomin' => __( 'Zoom In', 'wee-core' ), 'zoomout' => __( 'Zoom Out', 'wee-core' ), 'liftup' => __( 'Lift Up', 'wee-core' ) ), 'none' ), __( 'Select the hover effect type.', 'wee-core' ) ),
		'gallery_lightbox_content'      => array( $ch( __( 'Lightbox Content', 'wee-core' ), 'gallery', array( 'none' => __( 'None', 'wee-core' ), 'titles' => __( 'Titles', 'wee-core' ), 'captions' => __( 'Captions', 'wee-core' ), 'title_and_caption' => __( 'Titles & Captions', 'wee-core' ) ), 'none' ), __( 'Choose if titles and captions will display in the lightbox.', 'wee-core' ) ),
		'gallery_border_size'           => array( F::n( __( 'Gallery Image Border Size', 'wee-core' ), 'gallery', '0', '', '', '', $r( 0, 50 ) ), __( 'Controls the border size of the image. In pixels.', 'wee-core' ) ),
		'gallery_border_color'          => array( F::c( __( 'Gallery Image Border Color', 'wee-core' ), 'gallery' ), __( 'Controls the border color of the image.', 'wee-core' ) ),
		'gallery_border_radius'         => array( F::d( __( 'Gallery Image Border Radius', 'wee-core' ), 'gallery' ), __( 'Controls the border radius of the gallery images. Enter value including any valid CSS unit, ex: 0px.', 'wee-core' ) ),

		// Modal.
		'modal_bg_color'     => array( F::c( __( 'Modal Background Color', 'wee-core' ), 'modal' ), __( 'Controls the background color of the modal popup box.', 'wee-core' ) ),
		'modal_border_color' => array( F::c( __( 'Modal Border Color', 'wee-core' ), 'modal' ), __( 'Controls the border color of the modal popup box.', 'wee-core' ) ),
	)
);

$fields = array();
$descs  = array();

foreach ( $rows as $id => $row ) {
	$fields[ $id ] = $row[0];

	if ( '' !== $row[1] ) {
		$descs[ $id ] = $row[1];
	}
}

$groups = array();

// Avada's order: the new groups go in after the element they follow.
foreach ( array( 'counter' => array( 'counter-circle' => __( 'Counter Circles', 'wee-core' ) ), 'dropcap' => array( 'faq' => __( 'FAQ', 'wee-core' ), 'flip-box' => __( 'Flip Boxes', 'wee-core' ), 'gallery' => __( 'Gallery', 'wee-core' ) ), 'image' => array( 'modal' => __( 'Modal', 'wee-core' ) ) ) as $after => $add ) {
	$groups[ $after ] = $add;
}

return array(
	// avada-elements v4 (batch 2b)
	'groups_after' => $groups,
	'fields'       => $fields,
	'descs'        => $descs,
	'field_order'  => array_keys( $rows ),
	'hooks'        => array( D::class, 'hooks' ),
	'css'          => array( D::class, 'css' ),
);
