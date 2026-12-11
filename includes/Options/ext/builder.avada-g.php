<?php
/**
 * Options section extension (Avada parity layer G, patch 292): Builder Elements batch 2a.
 * New Wee-Builder elements Alert, Audio, Dropcap, Person, Popover, Section Separator,
 * Tag Cloud and Tagline Box, plus Avada's Animations group, each with Avada's rows.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Parity\ElementsC;

defined( 'ABSPATH' ) || exit;

$yn     = array( 'yes' => __( 'Yes', 'wee-core' ), 'no' => __( 'No', 'wee-core' ) );
$radius = array( 'labels' => array( __( 'Top Left', 'wee-core' ), __( 'Top Right', 'wee-core' ), __( 'Bottom Right', 'wee-core' ), __( 'Bottom Left', 'wee-core' ) ) );
$r      = static function ( int $min, int $max ): array {
	return array( 'min' => $min, 'max' => $max, 'step' => 1 );
};
$ch     = static function ( string $label, string $group, array $choices, string $default ): array {
	return F::choice( $label, $choices, $default, array( 'group' => $group ) );
};

$rows = array(
	// Alert.
	'info_bg_color'                    => array( F::c( __( 'General Background Color', 'wee-core' ), 'alert' ), __( 'Set the background color for general alert boxes.', 'wee-core' ) ),
	'info_accent_color'                => array( F::c( __( 'General Accent Color', 'wee-core' ), 'alert' ), __( 'Set the accent color for general alert boxes.', 'wee-core' ) ),
	'danger_bg_color'                  => array( F::c( __( 'Error Background Color', 'wee-core' ), 'alert' ), __( 'Set the background color for error alert boxes.', 'wee-core' ) ),
	'danger_accent_color'              => array( F::c( __( 'Error Accent Color', 'wee-core' ), 'alert' ), __( 'Set the accent color for error alert boxes.', 'wee-core' ) ),
	'success_bg_color'                 => array( F::c( __( 'Success Background Color', 'wee-core' ), 'alert' ), __( 'Set the background color for success alert boxes.', 'wee-core' ) ),
	'success_accent_color'             => array( F::c( __( 'Success Accent Color', 'wee-core' ), 'alert' ), __( 'Set the accent color for success alert boxes.', 'wee-core' ) ),
	'warning_bg_color'                 => array( F::c( __( 'Notice Background Color', 'wee-core' ), 'alert' ), __( 'Set the background color for notice alert boxes.', 'wee-core' ) ),
	'warning_accent_color'             => array( F::c( __( 'Notice Accent Color', 'wee-core' ), 'alert' ), __( 'Set the accent color for notice alert boxes.', 'wee-core' ) ),
	'alert_box_text_align'             => array( $ch( __( 'Content Alignment', 'wee-core' ), 'alert', array( 'left' => __( 'Left', 'wee-core' ), 'center' => __( 'Center', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ) ), 'center' ), __( 'Choose how the content should be displayed.', 'wee-core' ) ),
	'alert_box_text_transform'         => array( $ch( __( 'Text Transform', 'wee-core' ), 'alert', array( 'normal' => __( 'Normal', 'wee-core' ), 'capitalize' => __( 'Uppercase', 'wee-core' ) ), 'normal' ), __( 'Choose how the text is displayed.', 'wee-core' ) ),
	'alert_box_link_color_inheritance' => array( $ch( __( 'Link Color Inheritance', 'wee-core' ), 'alert', $yn, 'no' ), __( 'Choose if links should inherit the alert box text color.', 'wee-core' ) ),
	'alert_box_dismissable'            => array( $ch( __( 'Dismiss Button', 'wee-core' ), 'alert', array( 'boxed' => __( 'Boxed', 'wee-core' ), 'floated' => __( 'Floated', 'wee-core' ), 'no' => __( 'None', 'wee-core' ) ), 'boxed' ), __( 'Select if the alert box should be dismissable.', 'wee-core' ) ),
	'alert_box_shadow'                 => array( $ch( __( 'Box Shadow', 'wee-core' ), 'alert', $yn, 'no' ), __( 'Display a box shadow below the alert box.', 'wee-core' ) ),
	'alert_border_size'                => array( F::n( __( 'Border Size', 'wee-core' ), 'alert', '1', '', '', '', $r( 0, 50 ) ), __( 'Controls the border size of the alert boxes. In pixels.', 'wee-core' ) ),
	'alert_border_radius'              => array( F::sp( __( 'Border Radius', 'wee-core' ), 'alert', '', 'padding', '', $radius ), __( 'Set the border radius. Enter values including any valid CSS unit, ex: 0px, 0px, 0px, 0px.', 'wee-core' ) ),

	// Animations.
	'animation_offset'                 => array( F::s( __( 'Animation Offset', 'wee-core' ), 'animations', array( 'top-into-view' => __( 'Top of element hits bottom of viewport', 'wee-core' ), 'top-mid-of-view' => __( 'Top of element hits middle of viewport', 'wee-core' ), 'bottom-in-view' => __( 'Bottom of element enters viewport', 'wee-core' ) ), 'top-into-view' ), __( 'Controls when the animation should start.', 'wee-core' ) ),
	'status_css_animations'            => array( $ch( __( 'Element Appearance Animations', 'wee-core' ), 'animations', array( 'desktop_and_mobile' => __( 'Desktop & Mobile', 'wee-core' ), 'desktop' => __( 'Desktop Only', 'wee-core' ), 'off' => __( 'Off', 'wee-core' ) ), 'desktop_and_mobile' ), __( 'Select to enable animations for elements appearance.', 'wee-core' ) ),

	// Audio.
	'audio_max_width'                  => array( F::d( __( 'Maximum Width', 'wee-core' ), 'audio' ), __( 'Set the maximum width using a valid CSS value.', 'wee-core' ) ),
	'audio_background_color'           => array( F::c( __( 'Background Color', 'wee-core' ), 'audio' ), __( 'Controls the background color for the audio player.', 'wee-core' ) ),
	'audio_progressbar_color'          => array( F::c( __( 'Audio Progress Color', 'wee-core' ), 'audio' ), __( 'Select a color for the audio progress-bar.', 'wee-core' ) ),
	'audio_controls_color_scheme'      => array( $ch( __( 'Controls Color Scheme', 'wee-core' ), 'audio', array( 'light' => __( 'Light', 'wee-core' ), 'dark' => __( 'Dark', 'wee-core' ) ), 'dark' ), __( 'Depending on the background color you can change this value to "Light" or "Dark" to ensure controls are visible.', 'wee-core' ) ),
	'audio_border_size'                => array( F::n( __( 'Border Size', 'wee-core' ), 'audio', '0', '', '', '', $r( 0, 10 ) ), __( 'Set the border size. In pixels.', 'wee-core' ) ),
	'audio_border_color'               => array( F::c( __( 'Border Color', 'wee-core' ), 'audio' ), __( 'Controls the border color for the audio player.', 'wee-core' ) ),
	'audio_border_radius'              => array( F::sp( __( 'Border Radius', 'wee-core' ), 'audio', '', 'padding', '', $radius ), __( 'Set the border radius. Enter values including any valid CSS unit, ex: 0px, 0px, 0px, 0px.', 'wee-core' ) ),

	// Dropcap.
	'dropcap_color'                    => array( F::c( __( 'Dropcap Color', 'wee-core' ), 'dropcap' ), __( 'Controls the color of the dropcap text, or the dropcap box if a box is used.', 'wee-core' ) ),
	'dropcap_text_color'               => array( F::c( __( 'Dropcap Text Color', 'wee-core' ), 'dropcap' ), __( 'Controls the color of the dropcap text when a box is used.', 'wee-core' ) ),

	// Person.
	'person_shortcode_important_note_info' => array( F::note( '<strong>' . esc_html__( 'IMPORTANT NOTE:', 'wee-core' ) . '</strong> ' . esc_html__( 'The styling options for the social icons used in the person element are controlled through the options under the "Social Icons" group on this tab.', 'wee-core' ), 'person' ), '' ),
	'person_margin'                    => array( F::sp( __( 'Margins', 'wee-core' ), 'person' ), __( 'Controls the margin around person element. Enter values including any valid CSS unit, ex: 0px, 0px, 0px, 0px.', 'wee-core' ) ),
	'person_background_color'          => array( F::c( __( 'Person Background Color', 'wee-core' ), 'person' ), __( 'Controls the background color of the person area.', 'wee-core' ) ),
	'person_pic_style'                 => array( $ch( __( 'Person Picture Style Type', 'wee-core' ), 'person', array( 'none' => __( 'None', 'wee-core' ), 'glow' => __( 'Glow', 'wee-core' ), 'dropshadow' => __( 'Drop Shadow', 'wee-core' ), 'bottomshadow' => __( 'Bottom Shadow', 'wee-core' ) ), 'none' ), __( 'Select the style type.', 'wee-core' ) ),
	'person_pic_style_blur'            => array( F::n( __( 'Person Picture Glow / Drop Shadow Blur', 'wee-core' ), 'person', '3', '', '', '', $r( 0, 50 ) ), __( 'Choose the amount of blur added to glow or drop shadow effect. In pixels.', 'wee-core' ) ),
	'person_style_color'               => array( F::c( __( 'Person Style Color', 'wee-core' ), 'person' ), __( 'Controls the style color for all style types except border.', 'wee-core' ) ),
	'person_border_color'              => array( F::c( __( 'Person Border Color', 'wee-core' ), 'person' ), __( 'Controls the border color of the person image.', 'wee-core' ) ),
	'person_border_size'               => array( F::n( __( 'Person Border Size', 'wee-core' ), 'person', '0', '', '', '', $r( 0, 50 ) ), __( 'Controls the border size of the person image. In pixels.', 'wee-core' ) ),
	'person_border_radius'             => array( F::d( __( 'Person Border Radius', 'wee-core' ), 'person' ), __( 'Controls the border radius of the person image. Enter value including any valid CSS unit, ex: 0px.', 'wee-core' ) ),
	'person_alignment'                 => array( $ch( __( 'Person Content Alignment', 'wee-core' ), 'person', array( 'Left' => __( 'Left', 'wee-core' ), 'Center' => __( 'Center', 'wee-core' ), 'Right' => __( 'Right', 'wee-core' ) ), 'Left' ), __( 'Controls the alignment of the person content.', 'wee-core' ) ),
	'person_icon_position'             => array( $ch( __( 'Person Social Icon Position', 'wee-core' ), 'person', array( 'Top' => __( 'Top', 'wee-core' ), 'Bottom' => __( 'Bottom', 'wee-core' ) ), 'Top' ), __( 'Controls the position of the social icons.', 'wee-core' ) ),

	// Popover.
	'popover_heading_bg_color'         => array( F::c( __( 'Popover Heading Background Color', 'wee-core' ), 'popover' ), __( 'Controls the color of the popover heading background.', 'wee-core' ) ),
	'popover_content_bg_color'         => array( F::c( __( 'Popover Content Background Color', 'wee-core' ), 'popover' ), __( 'Controls the color of popover content background.', 'wee-core' ) ),
	'popover_border_color'             => array( F::c( __( 'Popover Border Color', 'wee-core' ), 'popover' ), __( 'Controls the border color of popover box.', 'wee-core' ) ),
	'popover_text_color'               => array( F::c( __( 'Popover Text Color', 'wee-core' ), 'popover' ), __( 'Controls the color of the popover text.', 'wee-core' ) ),
	'popover_placement'                => array( $ch( __( 'Popover Position', 'wee-core' ), 'popover', array( 'Top' => __( 'Top', 'wee-core' ), 'Right' => __( 'Right', 'wee-core' ), 'Bottom' => __( 'Bottom', 'wee-core' ), 'Left' => __( 'Left', 'wee-core' ) ), 'Top' ), __( 'Controls the position of the popover in reference to the triggering element.', 'wee-core' ) ),

	// Section Separator.
	'section_sep_border_size'          => array( F::n( __( 'Section Separator Border Size', 'wee-core' ), 'section-separator', '1', '', '', '', $r( 0, 50 ) ), __( 'Controls the border size of the section separator. In pixels.', 'wee-core' ) ),
	'section_sep_bg'                   => array( F::c( __( 'Section Separator Background Color', 'wee-core' ), 'section-separator' ), __( 'Controls the background color of the section separator style.', 'wee-core' ) ),
	'section_sep_border_color'         => array( F::c( __( 'Section Separator Border Color', 'wee-core' ), 'section-separator' ), __( 'Controls the border color of the separator.', 'wee-core' ) ),

	// Tag Cloud.
	'tagcloud_bg'                      => array( F::c( __( 'Tags Background Color', 'wee-core' ), 'tag-cloud' ), __( 'Choose the background color of the tags.', 'wee-core' ) ),
	'tagcloud_bg_hover'                => array( F::c( __( 'Tags Background Hover Color', 'wee-core' ), 'tag-cloud' ), __( 'Choose the background hover color of the tags.', 'wee-core' ) ),
	'tagcloud_color'                   => array( F::c( __( 'Tags Text Color', 'wee-core' ), 'tag-cloud' ), __( 'Choose the text color of the tags.', 'wee-core' ) ),
	'tagcloud_color_hover'             => array( F::c( __( 'Tags Text Hover Color', 'wee-core' ), 'tag-cloud' ), __( 'Choose the text hover color of the tags.', 'wee-core' ) ),
	'tagcloud_border_color'            => array( F::c( __( 'Tags Border Color', 'wee-core' ), 'tag-cloud' ), __( 'Choose the boder color of the tags.', 'wee-core' ) ),
	'tagcloud_border_color_hover'      => array( F::c( __( 'Tags Border Hover Color', 'wee-core' ), 'tag-cloud' ), __( 'Choose the boder hover color of the tags.', 'wee-core' ) ),

	// Tagline Box.
	'tagline_bg'                       => array( F::c( __( 'Tagline Box Background Color', 'wee-core' ), 'tagline-box' ), __( 'Controls the color of the tagline box background.', 'wee-core' ) ),
	'tagline_border_color'             => array( F::c( __( 'Tagline Box Border Color', 'wee-core' ), 'tagline-box' ), __( 'Controls the border color of the tagline box.', 'wee-core' ) ),
	'tagline_margin'                   => array( F::sp( __( 'Tagline Box Top/Bottom Margins', 'wee-core' ), 'tagline-box', '', 'padding', '', array( 'sides' => array( 0, 2 ) ) ), __( 'Controls the top/bottom margin of the tagline box. Enter values including any valid CSS unit, ex: 0px, 20px.', 'wee-core' ) ),
);

$fields = array();
$descs  = array();

foreach ( $rows as $id => $row ) {
	$fields[ $id ] = $row[0];

	if ( '' !== $row[1] ) {
		$descs[ $id ] = $row[1];
	}
}

return array(
	// avada-elements v3 (batch 2a)
	'groups'      => array(
		'alert'               => __( 'Alert', 'wee-core' ),
		'animations'          => __( 'Animations', 'wee-core' ),
		'audio'               => __( 'Audio', 'wee-core' ),
		'posts-grid'          => __( 'Posts Grid', 'wee-core' ),
		'button'              => __( 'Button', 'wee-core' ),
		'icon-list'           => __( 'Icon list', 'wee-core' ),
		'column'              => __( 'Column', 'wee-core' ),
		'container'           => __( 'Container', 'wee-core' ),
		'icon-box'            => __( 'Icon Box', 'wee-core' ),
		'countdown'           => __( 'Countdown', 'wee-core' ),
		'counter'             => __( 'Counter', 'wee-core' ),
		'dropcap'             => __( 'Dropcap', 'wee-core' ),
		'icon'                => __( 'Icon', 'wee-core' ),
		'before-after'        => __( 'Before / after', 'wee-core' ),
		'image'               => __( 'Image', 'wee-core' ),
		'person'              => __( 'Person', 'wee-core' ),
		'popover'             => __( 'Popover', 'wee-core' ),
		'pricing-plan'        => __( 'Pricing plan', 'wee-core' ),
		'progress-bar'        => __( 'Progress bar', 'wee-core' ),
		'scroll-progress'     => __( 'Scroll progress', 'wee-core' ),
		'section-separator'   => __( 'Section Separator', 'wee-core' ),
		'divider'             => __( 'Divider', 'wee-core' ),
		'social-icons'        => __( 'Social Icons', 'wee-core' ),
		'code-block'          => __( 'Code block', 'wee-core' ),
		'tabs'                => __( 'Tabs', 'wee-core' ),
		'tag-cloud'           => __( 'Tag Cloud', 'wee-core' ),
		'tagline-box'         => __( 'Tagline Box', 'wee-core' ),
		'testimonial'         => __( 'Testimonial', 'wee-core' ),
		'text'                => __( 'Text', 'wee-core' ),
		'heading'             => __( 'Heading', 'wee-core' ),
		'accordion'           => __( 'Accordion', 'wee-core' ),
		'video'               => __( 'Video', 'wee-core' ),
		'visibility'          => __( 'Visibility Size Options', 'wee-core' ),
		'general'             => __( 'Builder Access', 'wee-core' ),
		'spacer'              => __( 'Spacer', 'wee-core' ),
		'badge'               => __( 'Badge', 'wee-core' ),
		'image-box'           => __( 'Image Box', 'wee-core' ),
		'browser-frame'       => __( 'Browser frame', 'wee-core' ),
		'marquee'             => __( 'Marquee', 'wee-core' ),
		'timeline'            => __( 'Timeline', 'wee-core' ),
		'data-table'          => __( 'Table', 'wee-core' ),
		'pricing-toggle'      => __( 'Pricing toggle', 'wee-core' ),
		'site-logo'           => __( 'Site Logo', 'wee-core' ),
		'nav-menu'            => __( 'Nav Menu', 'wee-core' ),
		'search'              => __( 'Search', 'wee-core' ),
		'share-buttons'       => __( 'Share buttons', 'wee-core' ),
		'announcement-bar'    => __( 'Announcement bar', 'wee-core' ),
		'color-scheme-toggle' => __( 'Dark mode toggle', 'wee-core' ),
		'custom-cursor'       => __( 'Custom cursor', 'wee-core' ),
	),
	'fields'      => $fields,
	'descs'       => $descs,
	'field_order' => array_keys( $rows ),
	'hooks'       => array( ElementsC::class, 'hooks' ),
	'css'         => array( ElementsC::class, 'css' ),
);
