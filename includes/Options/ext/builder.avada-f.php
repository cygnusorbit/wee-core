<?php
/**
 * Options section extension (Avada parity layer F, patch 291): Builder Elements, phase 1b.
 * Avada rows for Blog (Posts Grid), Checklist (Icon list), Content Boxes (Icon Box), Countdown,
 * Counter Boxes (Counter), Image Before & After, Pricing Table (Pricing plan), Progress Bar,
 * Scroll Progress, Social Links, Syntax Highlighter (Code block), Tabs, Testimonials and Toggles (Accordion).
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Parity\ElementsB as E;

defined( 'ABSPATH' ) || exit;

$yn     = array( 'yes' => __( 'Yes', 'wee-core' ), 'no' => __( 'No', 'wee-core' ) );
$onoff  = array( 'yes' => __( 'On', 'wee-core' ), 'no' => __( 'Off', 'wee-core' ) );
$pos3   = array( 'on_bar' => __( 'On Bar', 'wee-core' ), 'above_bar' => __( 'Above Bar', 'wee-core' ), 'below_bar' => __( 'Below Bar', 'wee-core' ) );
$border = array( 'solid' => __( 'Solid', 'wee-core' ), 'dashed' => __( 'Dashed', 'wee-core' ), 'dotted' => __( 'Dotted', 'wee-core' ) );
$weight = array( '' => __( 'Default', 'wee-core' ), '100' => '100', '200' => '200', '300' => '300', '400' => '400', '500' => '500', '600' => '600', '700' => '700', '800' => '800', '900' => '900' );
$case   = array( '' => __( 'Default', 'wee-core' ), 'none' => __( 'None', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'lowercase' => __( 'Lowercase', 'wee-core' ), 'capitalize' => __( 'Capitalize', 'wee-core' ) );
$radius = array( 'labels' => array( __( 'Top Left', 'wee-core' ), __( 'Top Right', 'wee-core' ), __( 'Bottom Right', 'wee-core' ), __( 'Bottom Left', 'wee-core' ) ) );
$tb     = array( 'sides' => array( 0, 2 ) );
$r      = static function ( int $min, int $max, int $step = 1 ): array {
	return array( 'min' => $min, 'max' => $max, 'step' => $step );
};
$ch     = static function ( string $label, string $group, array $choices, string $default, array $x = array() ): array {
	return F::choice( $label, $choices, $default, array_merge( array( 'group' => $group ), $x ) );
};

$rows = array(
	// Blog (Posts Grid).
	'blog_grid_columns'                => array( F::n( __( 'Number of Columns', 'wee-core' ), 'posts-grid', '', '', '', '', $r( 1, 6 ) ), __( 'Set the number of columns per row for grid and masonry layout. IMPORTANT: Masonry layout does not work with 1 column.', 'wee-core' ) ),
	'blog_grid_column_spacing'         => array( F::n( __( 'Column Spacing', 'wee-core' ), 'posts-grid', '', E::PG, 'gap', 'px', $r( 0, 300 ) ), __( 'Controls the column spacing for blog posts for grid and masonry layout. In pixels.', 'wee-core' ) ),
	'blog_grid_padding'                => array( F::sp( __( 'Blog Grid Text Padding', 'wee-core' ), 'posts-grid', E::PG . ' .wee-posts-grid__body', 'padding' ), __( 'Controls the top/right/bottom/left padding of the blog text when using grid / masonry or timeline layout. Enter values including any valid CSS unit, ex: 30px, 25px, 25px, 25px.', 'wee-core' ) ),
	'blog_excerpt'                     => array( $ch( __( 'Content Display', 'wee-core' ), 'posts-grid', array( 'hide' => __( 'No Text', 'wee-core' ), 'yes' => __( 'Excerpt', 'wee-core' ), 'no' => __( 'Full Content', 'wee-core' ) ), 'yes' ), __( 'Controls if the post content displays an excerpt, full content or is completely disabled for blog elements.', 'wee-core' ) ),
	'blog_excerpt_length'              => array( F::n( __( 'Excerpt Length', 'wee-core' ), 'posts-grid', '', '', '', '', $r( 0, 500 ) ), __( 'Controls the number of words in the excerpts for blog elements.', 'wee-core' ) ),
	'blog_element_load_more_posts_button_bg_color'         => array( F::c( __( 'Load More Posts Button Background Color', 'wee-core' ), 'posts-grid', E::PGP, 'background-color' ), __( 'Controls the background color of the load more button for ajax post loading for blog elements.', 'wee-core' ) ),
	'blog_element_load_more_posts_button_text_color'       => array( F::c( __( 'Load More Posts Button Text Color', 'wee-core' ), 'posts-grid', E::PGP, 'color' ), __( 'Controls the text color of the load more button for ajax post loading for blog elements.', 'wee-core' ) ),
	'blog_element_load_more_posts_hover_button_bg_color'   => array( F::c( __( 'Load More Posts Button Hover Background Color', 'wee-core' ), 'posts-grid', E::PGP_HOVER, 'background-color' ), __( 'Controls the hover background color of the load more button for ajax post loading for blog elements.', 'wee-core' ) ),
	'blog_element_load_more_posts_hover_button_text_color' => array( F::c( __( 'Load More Posts Hover Button Text Color', 'wee-core' ), 'posts-grid', E::PGP_HOVER, 'color' ), __( 'Controls the hover text color of the load more button for ajax post loading for blog elements.', 'wee-core' ) ),

	// Checklist (Icon list).
	'checklist_icons_color'            => array( F::c( __( 'Checklist Icon Color', 'wee-core' ), 'icon-list', E::IL, '--wee-accent' ), __( 'Controls the color of the checklist icon.', 'wee-core' ) ),
	'checklist_circle'                 => array( F::t( __( 'Checklist Icon Circle', 'wee-core' ), 'icon-list', false ), __( 'Turn on if you want to display a circle background for checklists icons.', 'wee-core' ) ),
	'checklist_circle_color'           => array( F::c( __( 'Checklist Icon Circle Color', 'wee-core' ), 'icon-list' ), __( 'Controls the color of the checklist icon circle background.', 'wee-core' ) ),
	'checklist_text_color'             => array( F::c( __( 'Checklist Text Color', 'wee-core' ), 'icon-list', E::IL . ' .wee-icon-list__text', 'color' ), __( 'Controls the color of the checklist text.', 'wee-core' ) ),
	'checklist_item_size'              => array( F::d( __( 'Item Font Size', 'wee-core' ), 'icon-list', E::IL, 'font-size' ), __( 'Controls the font size of the list items. Enter value including any valid CSS unit, ex: 16px.', 'wee-core' ) ),
	'checklist_item_padding'           => array( F::sp( __( 'Item Padding', 'wee-core' ), 'icon-list', E::IL . ' .wee-icon-list__item', 'padding' ), __( 'Controls the padding size of the list items. Enter values including any valid CSS unit, ex: 0.35em, 0, 0.35em, 0.', 'wee-core' ) ),
	'checklist_divider'                => array( $ch( __( 'Divider Lines', 'wee-core' ), 'icon-list', $yn, 'no' ), __( 'Choose if a divider line shows between each list item.', 'wee-core' ) ),
	'checklist_divider_color'          => array( F::c( __( 'Divider Line Color', 'wee-core' ), 'icon-list' ), __( 'Controls the color of the divider lines.', 'wee-core' ) ),
	'checklist_odd_row_bgcolor'        => array( F::c( __( 'Checklist Odd Row Background Color', 'wee-core' ), 'icon-list', E::IL . ' .wee-icon-list__item:nth-child(odd)', 'background-color' ), __( 'Controls the background color of the checklist odd row.', 'wee-core' ) ),
	'checklist_even_row_bgcolor'       => array( F::c( __( 'Checklist Even Row Background Color', 'wee-core' ), 'icon-list', E::IL . ' .wee-icon-list__item:nth-child(even)', 'background-color' ), __( 'Controls the background color of the checklist even row.', 'wee-core' ) ),

	// Content Boxes (Icon Box).
	'content_box_bg_color'             => array( F::c( __( 'Content Box Background Color', 'wee-core' ), 'icon-box', E::IB, 'background-color' ), __( 'Controls the background color for content boxes.', 'wee-core' ) ),
	'content_box_title_size'           => array( F::n( __( 'Content Box Title Font Size', 'wee-core' ), 'icon-box', '', E::IB . ' .wee-icon-box__title', 'font-size', 'px', $r( 0, 250 ) ), __( 'Controls the size of the title text. In pixels.', 'wee-core' ) ),
	'content_box_title_color'          => array( F::c( __( 'Content Box Title Font Color', 'wee-core' ), 'icon-box', E::IB . ' .wee-icon-box__title', 'color' ), __( 'Controls the color of the title font.', 'wee-core' ) ),
	'content_box_body_color'           => array( F::c( __( 'Content Box Body Font Color', 'wee-core' ), 'icon-box', E::IB . ' .wee-icon-box__text', 'color' ), __( 'Controls the color of the body font.', 'wee-core' ) ),
	'content_box_icon_size'            => array( F::n( __( 'Content Box Icon Font Size', 'wee-core' ), 'icon-box', '', '', '', '', $r( 0, 250 ) ), __( 'Controls the size of the icon. In pixels.', 'wee-core' ) ),
	'content_box_icon_color'           => array( F::c( __( 'Content Box Icon Color', 'wee-core' ), 'icon-box', E::IBI, 'color' ), __( 'Controls the color of the content box icon.', 'wee-core' ) ),
	'content_box_icon_circle'          => array( $ch( __( 'Content Box Icon Background', 'wee-core' ), 'icon-box', $onoff, 'no' ), __( 'Turn on to display a background behind the icon.', 'wee-core' ) ),
	'content_box_icon_circle_radius'   => array( F::d( __( 'Content Box Icon Background Radius', 'wee-core' ), 'icon-box' ), __( 'Controls the border radius of the icon background. Enter value including any valid CSS unit, ex: 50%.', 'wee-core' ) ),
	'content_box_icon_bg_color'        => array( F::c( __( 'Content Box Icon Background Color', 'wee-core' ), 'icon-box' ), __( 'Controls the color of the icon background.', 'wee-core' ) ),
	'content_box_icon_bg_inner_border_color' => array( F::c( __( 'Content Box Icon Background Inner Border Color', 'wee-core' ), 'icon-box' ), __( 'Controls the inner border color of the icon background.', 'wee-core' ) ),
	'content_box_icon_bg_inner_border_size'  => array( F::n( __( 'Content Box Icon Background Inner Border Size', 'wee-core' ), 'icon-box', '', '', '', '', $r( 0, 20 ) ), __( 'Controls the inner border size of the icon background. In pixels.', 'wee-core' ) ),
	'content_box_icon_bg_outer_border_color' => array( F::c( __( 'Content Box Icon Background Outer Border Color', 'wee-core' ), 'icon-box' ), __( 'Controls the outer border color of the icon background.', 'wee-core' ) ),
	'content_box_icon_bg_outer_border_size'  => array( F::n( __( 'Content Box Icon Background Outer Border Size', 'wee-core' ), 'icon-box', '', '', '', '', $r( 0, 20 ) ), __( 'Controls the outer border size of the icon background. In pixels.', 'wee-core' ) ),
	'content_box_icon_hover_type'      => array( $ch( __( 'Content Box Hover Animation Type', 'wee-core' ), 'icon-box', array( 'none' => __( 'None', 'wee-core' ), 'fade' => __( 'Fade', 'wee-core' ), 'slide' => __( 'Slide', 'wee-core' ), 'pulsate' => __( 'Pulsate', 'wee-core' ) ), 'none' ), __( 'Controls the hover effect of the icon.', 'wee-core' ) ),
	'content_box_hover_animation_accent_color' => array( F::c( __( 'Content Box Hover Accent Color', 'wee-core' ), 'icon-box' ), __( 'Controls the accent color on hover.', 'wee-core' ) ),
	'content_box_link_type'            => array( $ch( __( 'Content Box Link Type', 'wee-core' ), 'icon-box', array( 'text' => __( 'Text', 'wee-core' ), 'button-bar' => __( 'Button Bar', 'wee-core' ), 'button' => __( 'Button', 'wee-core' ) ), 'text' ), __( 'Controls the type of link that displays in the content box.', 'wee-core' ) ),
	'content_box_button_span'          => array( $ch( __( 'Button Span', 'wee-core' ), 'icon-box', $yn, 'no' ), __( 'Choose to have the button span the full width.', 'wee-core' ) ),
	'content_box_link_area'            => array( $ch( __( 'Content Box Link Area', 'wee-core' ), 'icon-box', array( 'link-icon' => __( 'Link + Icon', 'wee-core' ), 'box' => __( 'Entire Content Box', 'wee-core' ) ), 'link-icon' ), __( 'Controls which area the link will be assigned to.', 'wee-core' ) ),
	'content_box_link_target'          => array( $ch( __( 'Content Box Link Target', 'wee-core' ), 'icon-box', array( '_self' => __( 'Same Window/Tab', 'wee-core' ), '_blank' => __( 'New Window/Tab', 'wee-core' ) ), '_self' ), __( 'Controls how the link will open.', 'wee-core' ) ),
	'content_box_margin'               => array( F::sp( __( 'Content Box Top/Bottom Margins', 'wee-core' ), 'icon-box', E::IB, 'margin', '', $tb ), __( 'Controls the top/bottom margin for content boxes. Enter values including any valid CSS unit, ex: 10px, 1em.', 'wee-core' ) ),

	// Countdown.
	'countdown_timezone'               => array( $ch( __( 'Countdown Timezone', 'wee-core' ), 'countdown', array( 'site_time' => __( 'Site Timezone', 'wee-core' ), 'user_time' => __( 'User Timezone', 'wee-core' ) ), 'user_time' ), __( 'Controls the timezone that is used for the countdown calculation.', 'wee-core' ) ),
	'countdown_layout'                 => array( $ch( __( 'Countdown Layout', 'wee-core' ), 'countdown', array( 'floated' => __( 'Floated', 'wee-core' ), 'stacked' => __( 'Stacked', 'wee-core' ) ), 'floated', array( 'sel' => E::CD, 'map' => array( 'stacked' => 'flex-direction:column;align-items:center' ) ) ), __( 'Select the layout of the coundown element.', 'wee-core' ) ),
	'countdown_show_weeks'             => array( $ch( __( 'Countdown Show Weeks', 'wee-core' ), 'countdown', $onoff, 'no' ), __( 'Turn on to display the number of weeks in the countdown.', 'wee-core' ) ),
	'countdown_label_position'         => array( $ch( __( 'Countdown Label Position', 'wee-core' ), 'countdown', array( 'text_flow' => __( 'Text Flow', 'wee-core' ), 'top' => __( 'Top', 'wee-core' ), 'bottom' => __( 'Bottom', 'wee-core' ) ), 'bottom', array( 'sel' => E::CD . ' .wee-countdown__unit', 'map' => array( 'text_flow' => 'flex-direction:row;align-items:baseline;gap:.35em', 'top' => 'flex-direction:column-reverse' ) ) ), __( 'Select the position of the date/time labels.', 'wee-core' ) ),
	'countdown_background_color'       => array( F::c( __( 'Countdown Background Color', 'wee-core' ), 'countdown', E::CD, 'background-color' ), __( 'Controls the background color for the countdown box.', 'wee-core' ) ),
	'countdown_background_image'       => array( F::i( __( 'Countdown Background Image', 'wee-core' ), 'countdown', E::CD ), __( 'Select an image for the countdown box background.', 'wee-core' ) ),
	'countdown_background_repeat'      => array( F::s( __( 'Countdown Background Repeat', 'wee-core' ), 'countdown', array( 'repeat' => __( 'Repeat All', 'wee-core' ), 'repeat-x' => __( 'Repeat Horizontal', 'wee-core' ), 'repeat-y' => __( 'Repeat Vertical', 'wee-core' ), 'no-repeat' => __( 'Repeat None', 'wee-core' ) ), 'no-repeat', E::CD, 'background-repeat' ), __( 'Controls how the background image repeats.', 'wee-core' ) ),
	'countdown_background_position'    => array( F::s( __( 'Countdown Background Position', 'wee-core' ), 'countdown', array( 'top left' => 'top left', 'top center' => 'top center', 'top right' => 'top right', 'center left' => 'center left', 'center center' => 'center center', 'center right' => 'center right', 'bottom left' => 'bottom left', 'bottom center' => 'bottom center', 'bottom right' => 'bottom right' ), 'center center', E::CD, 'background-position' ), __( 'Controls how the background image is positioned.', 'wee-core' ) ),
	'countdown_counter_box_spacing'    => array( F::d( __( 'Countdown Counter Box Spacing', 'wee-core' ), 'countdown', E::CD . ' .wee-countdown__units', 'gap' ), __( 'Controls the spacing between the counter boxes. Enter value including any valid CSS unit, ex: 10px.', 'wee-core' ) ),
	'countdown_counter_box_color'      => array( F::c( __( 'Countdown Counter Box Background Color', 'wee-core' ), 'countdown', E::CDU, 'background-color' ), __( 'Controls the background color for the counter boxes.', 'wee-core' ) ),
	'countdown_counter_padding'        => array( F::sp( __( 'Countdown Counter Box Padding', 'wee-core' ), 'countdown', E::CDU, 'padding' ), __( 'Set the padding for the counter boxes.  Enter values including any valid CSS unit, ex: 0.6em, 1.1em, 0.6em, 1.1em.', 'wee-core' ) ),
	'countdown_counter_border_size'    => array( F::n( __( 'Countdown Counter Border Size', 'wee-core' ), 'countdown', '', '', '', '', $r( 0, 50 ) ), __( 'Controls the border size of the counter boxes. In pixels.', 'wee-core' ) ),
	'countdown_counter_border_color'   => array( F::c( __( 'Countdown Counter Border Color', 'wee-core' ), 'countdown', E::CDU, 'border-color' ), __( 'Controls the border color of the counter boxes.', 'wee-core' ) ),
	'countdown_counter_border_radius'  => array( F::d( __( 'Countdown Counter Border Radius', 'wee-core' ), 'countdown', E::CDU, 'border-radius' ), __( 'Controls the border radius of the counter boxes. Enter value including any valid CSS unit, ex: 4px.', 'wee-core' ) ),
	'countdown_counter_font_size'      => array( F::d( __( 'Countdown Counter Font Size', 'wee-core' ), 'countdown', E::CD . ' .wee-countdown__num', 'font-size' ), __( 'Controls the font size for the countdown timer. Enter value including any valid CSS unit, ex: 18px.', 'wee-core' ) ),
	'countdown_counter_text_color'     => array( F::c( __( 'Countdown Counter Text Color', 'wee-core' ), 'countdown', E::CD . ' .wee-countdown__num', 'color' ), __( 'Controls the color for the countdown timer text.', 'wee-core' ) ),
	'countdown_label_font_size'        => array( F::d( __( 'Countdown Counter Label Font Size', 'wee-core' ), 'countdown', E::CD . ' .wee-countdown__label', 'font-size' ), __( 'Controls the font size for the countdown label. Enter value including any valid CSS unit, ex: 18px.', 'wee-core' ) ),
	'countdown_label_color'            => array( F::c( __( 'Countdown Counter Label Text Color', 'wee-core' ), 'countdown', E::CD . ' .wee-countdown__label', 'color' ), __( 'Controls the color for the countdown timer labels.', 'wee-core' ) ),
	'countdown_heading_font_size'      => array( F::d( __( 'Countdown Heading Font Size', 'wee-core' ), 'countdown' ), __( 'Controls the font size for the countdown heading. Enter value including any valid CSS unit, ex: 18px.', 'wee-core' ) ),
	'countdown_heading_text_color'     => array( F::c( __( 'Countdown Heading Text Color', 'wee-core' ), 'countdown' ), __( 'Controls the color for the countdown headings.', 'wee-core' ) ),
	'countdown_subheading_font_size'   => array( F::d( __( 'Countdown Subheading Font Size', 'wee-core' ), 'countdown' ), __( 'Controls the font size for the countdown subheading. Enter value including any valid CSS unit, ex: 14px.', 'wee-core' ) ),
	'countdown_subheading_text_color'  => array( F::c( __( 'Countdown Subheading Text Color', 'wee-core' ), 'countdown' ), __( 'Controls the color for the countdown subheadings.', 'wee-core' ) ),
	'countdown_link_text_color'        => array( F::c( __( 'Countdown Link Text Color', 'wee-core' ), 'countdown' ), __( 'Controls the color for the countdown link text.', 'wee-core' ) ),
	'countdown_link_target'            => array( $ch( __( 'Countdown Link Target', 'wee-core' ), 'countdown', array( '_self' => __( 'Same Window', 'wee-core' ), '_blank' => __( 'New Window', 'wee-core' ) ), '_self' ), __( 'Controls how the link will open.', 'wee-core' ) ),

	// Counter Boxes (Counter).
	'counter_box_speed'                => array( F::n( __( 'Counter Boxes Speed', 'wee-core' ), 'counter', '', '', '', '', $r( 500, 20000, 250 ) ), __( 'Controls the speed of the counter boxes elements. ex: 1000 = 1 second.', 'wee-core' ) ),
	'counter_box_color'                => array( F::c( __( 'Counter Boxes Value Font Color', 'wee-core' ), 'counter', E::CO . ' .wee-counter__value', 'color' ), __( 'Controls the color of the counter values and icons.', 'wee-core' ) ),
	'counter_box_title_size'           => array( F::n( __( 'Counter Boxes Value Font Size', 'wee-core' ), 'counter', '', E::CO . ' .wee-counter__value', 'font-size', 'px', $r( 1, 200 ) ), __( 'Controls the size of the counter value. In pixels.', 'wee-core' ) ),
	'counter_box_icon_size'            => array( F::n( __( 'Counter Boxes Icon Size', 'wee-core' ), 'counter', '50', '', '', '', $r( 1, 500 ) ), __( 'Controls the size of the icon. In pixels.', 'wee-core' ) ),
	'counter_box_body_color'           => array( F::c( __( 'Counter Boxes Body Font Color', 'wee-core' ), 'counter', E::CO . ' .wee-counter__title', 'color' ), __( 'Controls the color of the counter boxes body text.', 'wee-core' ) ),
	'counter_box_body_size'            => array( F::n( __( 'Counter Boxes Body Font Size', 'wee-core' ), 'counter', '', E::CO . ' .wee-counter__title', 'font-size', 'px', $r( 1, 200 ) ), __( 'Controls the size of the counter boxes body text. In pixels.', 'wee-core' ) ),
	'counter_box_border_color'         => array( F::c( __( 'Counter Boxes Border Color', 'wee-core' ), 'counter', E::CO, 'border-color' ), __( 'Controls the color of the counter boxes border.', 'wee-core' ) ),
	'counter_box_icon_top'             => array( $ch( __( 'Counter Boxes Icon On Top', 'wee-core' ), 'counter', $onoff, 'no' ), __( 'Turn on to display the icon on top of the counter value.', 'wee-core' ) ),

	// Image Before & After.
	'before_after_type'                => array( $ch( __( 'Effect Type', 'wee-core' ), 'before-after', array( 'before_after' => __( 'Slide', 'wee-core' ), 'switch' => __( 'Fade', 'wee-core' ) ), 'before_after' ), __( 'Select which type of effect your before and after image uses. "Slide" provides a handle to move back and forth while "Fade" changes the image on mouse hover.', 'wee-core' ) ),
	'before_after_font_size'           => array( F::n( __( 'Label Font Size', 'wee-core' ), 'before-after', '14', '', '', '', $r( 10, 100 ) ), __( 'Controls the font size of the label text. Note: font family is controlled by body font in Global Options. In pixels.', 'wee-core' ) ),
	'before_after_accent_color'        => array( F::c( __( 'Label Accent Color', 'wee-core' ), 'before-after' ), __( 'Controls the color of the label background and text. Text takes 100% of this color, background takes a % of it.', 'wee-core' ) ),
	'before_after_label_placement'     => array( F::s( __( 'Label Placement', 'wee-core' ), 'before-after', array( 'image-centered' => __( 'Image Centered', 'wee-core' ), 'image-up-down' => __( 'Image Up & Down', 'wee-core' ), 'out-image-up-down' => __( 'Outside Image Up & Down', 'wee-core' ) ), 'image-centered' ), __( 'Choose if labels are on top of the image and centered, on top of the image up & down or outside of the image up & down.', 'wee-core' ) ),
	'before_after_label_hover_type'    => array( F::s( __( 'Label Hover Type', 'wee-core' ), 'before-after', array( 'together' => __( 'Together', 'wee-core' ), 'individual' => __( 'Individual', 'wee-core' ) ), 'together' ), __( 'Choose if labels should appear together on hover, or if only the label of the currently hovered image should appear.', 'wee-core' ) ),
	'before_after_handle_type'         => array( F::s( __( 'Handle Design Style', 'wee-core' ), 'before-after', array( 'default' => __( 'Circle With Arrows', 'wee-core' ), 'square' => __( 'Square With Arrows', 'wee-core' ), 'rectangle' => __( 'Rectangle With Arrows', 'wee-core' ), 'arrows' => __( 'Arrows', 'wee-core' ), 'diamond' => __( 'Diamond', 'wee-core' ), 'circle' => __( 'Single Circle', 'wee-core' ) ), 'default' ), __( 'Controls the design of the handle used to change the before and after image.', 'wee-core' ) ),
	'before_after_handle_color'        => array( F::c( __( 'Handle Color', 'wee-core' ), 'before-after', E::BA . ' .wee-ba__line', 'background-color' ), __( 'Controls the color of the before and after image handle line and arrows. ex: #ffffff.', 'wee-core' ) ),
	'before_after_handle_bg'           => array( F::c( __( 'Handle Background Color', 'wee-core' ), 'before-after' ), __( 'Controls the background color of the before and after image handle switch. ex: #000000.', 'wee-core' ) ),
	'before_after_offset'              => array( F::n( __( 'Handle Offset', 'wee-core' ), 'before-after', '', '', '', '', $r( 0, 100 ) ), __( 'Controls where the handle will be positioned on page load allowing you to control how much of each image displays by default. In percentage.', 'wee-core' ) ),
	'before_after_orientation'         => array( $ch( __( 'Handle Orientation', 'wee-core' ), 'before-after', array( 'horizontal' => __( 'Horizontal', 'wee-core' ), 'vertical' => __( 'Vertical', 'wee-core' ) ), 'horizontal' ), __( 'Controls the position of the before and after image handle.', 'wee-core' ) ),
	'before_after_handle_movement'     => array( $ch( __( 'Handle Movement Control', 'wee-core' ), 'before-after', array( 'drag_click' => __( 'Drag & Click', 'wee-core' ), 'drag' => __( 'Drag Only', 'wee-core' ), 'hover' => __( 'Hover', 'wee-core' ) ), 'drag_click' ), __( 'Controls how the viewer interacts with the image handler. The image handle can use Drag & Click, Drag Only, or Hover.', 'wee-core' ) ),
	'before_after_transition_time'     => array( F::n( __( 'Image Fade Transition Speed', 'wee-core' ), 'before-after', '0.5', '', '', '', array( 'min' => 0, 'max' => 1, 'step' => 0.1 ) ), __( 'Controls the speed of the fade transition on mouse hover. In seconds.', 'wee-core' ) ),
	'before_after_border_size'         => array( F::n( __( 'Border Size', 'wee-core' ), 'before-after', '', '', '', '', $r( 0, 50 ) ), __( 'Controls the border size of the image before & after element. In pixels.', 'wee-core' ) ),
	'before_after_border_color'        => array( F::c( __( 'Border Color', 'wee-core' ), 'before-after', E::BA, 'border-color' ), __( 'Controls the border color of the image before & after element.', 'wee-core' ) ),
	'before_after_border_radius'       => array( F::d( __( 'Border Radius', 'wee-core' ), 'before-after', E::BA, 'border-radius' ), __( 'Controls the border radius of the image before & after element. Enter value including any valid CSS unit, ex: 0px.', 'wee-core' ) ),

	// Pricing Table (Pricing plan).
	'full_boxed_pricing_box_heading_color' => array( F::c( __( 'Connected Pricing Box Heading Color', 'wee-core' ), 'pricing-plan' ), __( 'Controls the color of connected pricing table headings.', 'wee-core' ) ),
	'sep_pricing_box_heading_color'    => array( F::c( __( 'Separated Pricing Box Heading Color', 'wee-core' ), 'pricing-plan', E::PR . ' .wee-pricing__name', 'color' ), __( 'Controls the color of separated pricing table headings.', 'wee-core' ) ),
	'pricing_box_color'                => array( F::c( __( 'Pricing Box Price Color', 'wee-core' ), 'pricing-plan', E::PR . ' .wee-pricing__price', 'color' ), __( 'Controls the color of the price.', 'wee-core' ) ),
	'pricing_bg_color'                 => array( F::c( __( 'Pricing Box Background Color', 'wee-core' ), 'pricing-plan', E::PR, 'background-color' ), __( 'Controls the color of the main background and title background.', 'wee-core' ) ),
	'pricing_background_color_hover'   => array( F::c( __( 'Pricing Box Background Hover Color', 'wee-core' ), 'pricing-plan', ':where(.wee-pricing:hover)', 'background-color' ), __( 'Controls the hover color of the main background and title background.', 'wee-core' ) ),
	'pricing_border_color'             => array( F::c( __( 'Pricing Box Border Color', 'wee-core' ), 'pricing-plan', E::PR, 'border-color' ), __( 'Controls the color of the outer border, pricing row and footer row backgrounds.', 'wee-core' ) ),
	'pricing_divider_color'            => array( F::c( __( 'Pricing Box Divider Color', 'wee-core' ), 'pricing-plan' ), __( 'Controls the color of the dividers in-between pricing rows.', 'wee-core' ) ),

	// Progress Bar.
	'progressbar_text_position'        => array( $ch( __( 'Progress Bar Active Value Position', 'wee-core' ), 'progress-bar', $pos3, 'above_bar' ), __( 'Select the position of the progress bar active value text.', 'wee-core' ) ),
	'progressbar_text_color'           => array( F::c( __( 'Progress Bar Active Value Color', 'wee-core' ), 'progress-bar', E::PB . ' .wee-progress__value', 'color' ), __( 'Controls the color of the progress bar active value text.', 'wee-core' ) ),
	'progressbar_maximum_value_text_position' => array( $ch( __( 'Progress Bar Maximum Value Position', 'wee-core' ), 'progress-bar', $pos3, 'on_bar' ), __( 'Select the position of the progress bar maximum value text.', 'wee-core' ) ),
	'progressbar_maximum_value_color'  => array( F::c( __( 'Progress Bar Maximum Value Color', 'wee-core' ), 'progress-bar' ), __( 'Controls the color of the progress bar maximum value text.', 'wee-core' ) ),
	'progressbar_height'               => array( F::d( __( 'Progress Bar Height', 'wee-core' ), 'progress-bar', E::PB . ' .wee-progress__track', 'height' ), __( 'Insert a height for the progress bar. Enter value including any valid CSS unit, ex: 48px.', 'wee-core' ) ),
	'progressbar_filled_color'         => array( F::c( __( 'Progress Bar Filled Color', 'wee-core' ), 'progress-bar', E::PB . ' .wee-progress__fill', 'background-color' ), __( 'Controls the color of the progress bar filled area.', 'wee-core' ) ),
	'progressbar_fully_filled_color'   => array( F::c( __( 'Progress Bar 100% Filled Color', 'wee-core' ), 'progress-bar', E::PB . ' .wee-progress__fill[style*="width:100%"]', 'background-color' ), __( 'Controls the color of the progress bar when it is fully filled. Leave empty if you want to keep the normal filled color.', 'wee-core' ) ),
	'progressbar_unfilled_color'       => array( F::c( __( 'Progress Bar Unfilled Color', 'wee-core' ), 'progress-bar', E::PB . ' .wee-progress__track', 'background-color' ), __( 'Controls the color of the progress bar unfilled area.', 'wee-core' ) ),
	'progressbar_filled_border_size'   => array( F::n( __( 'Progress Bar Filled Border Size', 'wee-core' ), 'progress-bar', '', '', '', '', $r( 0, 20 ) ), __( 'Controls the border size of the progress bar filled area. In pixels.', 'wee-core' ) ),
	'progressbar_filled_border_color'  => array( F::c( __( 'Progress Bar Filled Border Color', 'wee-core' ), 'progress-bar' ), __( 'Controls the border color of the progress bar filled area.', 'wee-core' ) ),

	// Scroll Progress.
	'scroll_progress_position'         => array( $ch( __( 'Progress Bar Position', 'wee-core' ), 'scroll-progress', array( 'flow' => __( 'Content Flow', 'wee-core' ), 'top' => __( 'Fixed to Top', 'wee-core' ), 'bottom' => __( 'Fixed to Bottom', 'wee-core' ) ), 'top' ), __( 'Select the position of the progress bar..', 'wee-core' ) ),
	'scroll_progress_height'           => array( F::d( __( 'Progress Bar Height', 'wee-core' ), 'scroll-progress' ), __( 'Insert a height for the progress bar. Enter value including any valid CSS unit, ex: 10px.', 'wee-core' ) ),
	'scroll_progress_background_color' => array( F::c( __( 'Background Color', 'wee-core' ), 'scroll-progress', E::SP, 'background-color' ), __( 'Controls the background color of the progress bar.', 'wee-core' ) ),
	'scroll_progress_progress_color'   => array( F::c( __( 'Progress Color', 'wee-core' ), 'scroll-progress', E::SP . ' .wee-scroll-progress__fill', 'background-color' ), __( 'Controls the color of the progress bar.', 'wee-core' ) ),
	'scroll_progress_border_size'      => array( F::n( __( 'Progress Bar Border Size', 'wee-core' ), 'scroll-progress', '', '', '', '', $r( 0, 20 ) ), __( 'Controls the border size of the progress bar. In pixels.', 'wee-core' ) ),
	'scroll_progress_border_color'     => array( F::c( __( 'Progress Bar Border Color', 'wee-core' ), 'scroll-progress' ), __( 'Controls the border color of the progress bar.', 'wee-core' ) ),
	'scroll_progress_border_radius'    => array( F::sp( __( 'Border Radius', 'wee-core' ), 'scroll-progress', '', 'padding', '', $radius ), __( 'Set the border radius of the progress bar. Enter values including any valid CSS unit, ex: 0px, 0px, 0px, 0px.', 'wee-core' ) ),

	// Social Links (Social Icons).
	'social_links_margin'              => array( F::sp( __( 'Margins', 'wee-core' ), 'social-icons', E::SO, 'margin' ), __( 'Controls the margin around social links element. Enter values including any valid CSS unit, ex: 0px, 0px, 0px, 0px.', 'wee-core' ) ),
	'social_links_tooltip_placement'   => array( $ch( __( 'Social Links Icons Tooltip Position', 'wee-core' ), 'social-icons', array( 'Top' => __( 'Top', 'wee-core' ), 'Right' => __( 'Right', 'wee-core' ), 'Bottom' => __( 'Bottom', 'wee-core' ), 'Left' => __( 'Left', 'wee-core' ), 'None' => __( 'None', 'wee-core' ) ), 'None' ), __( 'Controls the tooltip position of the social links icons.', 'wee-core' ) ),
	'social_links_font_size'           => array( F::d( __( 'Icons Font Size', 'wee-core' ), 'social-icons', E::SO, 'font-size' ), __( 'Controls the font size for the social link icons. Enter value including CSS unit (px, em, rem), ex: 16px.', 'wee-core' ) ),
	'social_links_color_type'          => array( $ch( __( 'Icon Color Type', 'wee-core' ), 'social-icons', array( 'custom' => __( 'Custom Colors', 'wee-core' ), 'brand' => __( 'Brand Colors', 'wee-core' ) ), 'custom' ), __( 'Custom colors allow you to choose a color for icons and boxes. Brand colors will use the exact brand color of each network for the icons or boxes.', 'wee-core' ) ),
	'social_links_icon_color'          => array( F::c( __( 'Icons Color', 'wee-core' ), 'social-icons', E::SOL, 'color' ), __( 'Controls the color of the custom icons.', 'wee-core' ) ),
	'social_links_icon_color_hover'    => array( F::c( __( 'Icons Hover Color', 'wee-core' ), 'social-icons', E::SOL_HOVER, 'color' ), __( 'Controls the color of the custom icons on hover.', 'wee-core' ) ),
	'social_links_boxed'               => array( F::t( __( 'Boxed Style', 'wee-core' ), 'social-icons', false ), __( 'Turn on to have the icon displayed in a small box. Turn off to have the icon displayed with no box.', 'wee-core' ) ),
	'social_links_boxed_padding'       => array( F::d( __( 'Box Padding', 'wee-core' ), 'social-icons' ), __( 'Enter value including any valid CSS unit, ex: 8px.', 'wee-core' ) ),
	'social_links_box_color'           => array( F::c( __( 'Box Background', 'wee-core' ), 'social-icons' ), __( 'Select a custom social icon box background color.', 'wee-core' ) ),
	'social_links_box_color_hover'     => array( F::c( __( 'Box Hover Background', 'wee-core' ), 'social-icons' ), __( 'Select a custom social icon box background color on hover.', 'wee-core' ) ),
	'social_links_border'              => array( F::sp( __( 'Box Border Size', 'wee-core' ), 'social-icons' ), __( 'Controls the borders size of social icon box. Enter values including any valid CSS unit, ex: 0px, 0px, 0px, 0px.', 'wee-core' ) ),
	'social_links_boxed_radius'        => array( F::d( __( 'Box Radius', 'wee-core' ), 'social-icons' ), __( 'Box radius for the social icons. Enter value including any valid CSS unit, ex: 4px.', 'wee-core' ) ),
	'social_links_border_color'        => array( F::c( __( 'Border Color', 'wee-core' ), 'social-icons', E::SOL, 'border-color' ), __( 'Controls the borders color of social icon box.', 'wee-core' ) ),
	'social_links_border_color_hover'  => array( F::c( __( 'Border Hover Color', 'wee-core' ), 'social-icons', E::SOL_HOVER, 'border-color' ), __( 'Controls the borders color of social icon box on hover.', 'wee-core' ) ),

	// Syntax Highlighter (Code block).
	'syntax_highlighter_theme'         => array( $ch( __( 'Highlighter Theme', 'wee-core' ), 'code-block', array( 'default' => __( 'Light 1', 'wee-core' ), 'elegant' => __( 'Light 2', 'wee-core' ), 'hopscotch' => __( 'Dark 1', 'wee-core' ), 'oceanic-next' => __( 'Dark 2', 'wee-core' ) ), 'oceanic-next' ), __( 'Select which theme you want to use for code highlighting.', 'wee-core' ) ),
	'syntax_highlighter_line_numbers'  => array( $ch( __( 'Line Numbers', 'wee-core' ), 'code-block', $yn, 'no' ), __( 'Choose if you want to display or hide line numbers.', 'wee-core' ) ),
	'syntax_highlighter_line_number_background_color' => array( F::c( __( 'Line Numbers Background Color', 'wee-core' ), 'code-block' ), __( 'Controls the background color for the line numbers. If left empty, color from selected theme will be used.', 'wee-core' ) ),
	'syntax_highlighter_line_number_text_color'       => array( F::c( __( 'Line Numbers Text Color', 'wee-core' ), 'code-block' ), __( 'Controls the color for line number text. If left empty, color from selected theme will be used.', 'wee-core' ) ),
	'syntax_highlighter_line_wrapping' => array( $ch( __( 'Line Wrapping', 'wee-core' ), 'code-block', array( 'scroll' => __( 'Scroll', 'wee-core' ), 'break' => __( 'Break', 'wee-core' ) ), 'scroll' ), __( 'Controls whether the long line should break or add horizontal scroll.', 'wee-core' ) ),
	'syntax_highlighter_copy_to_clipboard'      => array( $ch( __( 'Copy to Clipboard', 'wee-core' ), 'code-block', $yn, 'yes' ), __( 'Choose if you want to allow your visitors to easily copy your code with a click of the button.', 'wee-core' ) ),
	'syntax_highlighter_copy_to_clipboard_text' => array( F::text( __( 'Copy to Clipboard Text', 'wee-core' ), '', array( 'group' => 'code-block' ) ), __( 'Enter text to be displayed for user to click to copy.', 'wee-core' ) ),
	'syntax_highlighter_font_size'     => array( F::n( __( 'Font Size', 'wee-core' ), 'code-block', '', E::CB . ' .wee-code__pre', 'font-size', 'px', $r( 10, 100 ) ), __( 'Controls the font size of the syntax highlight code. In pixels.', 'wee-core' ) ),
	'syntax_highlighter_background_color' => array( F::c( __( 'Background Color', 'wee-core' ), 'code-block', E::CB, 'background-color' ), __( 'Controls the background color for code highlight area.', 'wee-core' ) ),
	'syntax_highlighter_border_size'   => array( F::n( __( 'Border Size', 'wee-core' ), 'code-block', '', '', '', '', $r( 0, 50 ) ), __( 'Controls the border size of the syntax highlighter. In pixels.', 'wee-core' ) ),
	'syntax_highlighter_border_color'  => array( F::c( __( 'Border Color', 'wee-core' ), 'code-block', E::CB, 'border-color' ), __( 'Controls the border color.', 'wee-core' ) ),
	'syntax_highlighter_border_style'  => array( $ch( __( 'Border Style', 'wee-core' ), 'code-block', $border, 'solid' ), __( 'Controls the border style.', 'wee-core' ) ),
	'syntax_highlighter_margin'        => array( F::sp( __( 'Margins', 'wee-core' ), 'code-block', E::CB, 'margin' ), __( 'Controls the margin around syntax highlighter element. Enter values including any valid CSS unit, ex: 0px, 0px, 0px, 0px.', 'wee-core' ) ),

	// Tabs.
	'tabs_info'                        => array( F::note( '<strong>' . esc_html__( 'IMPORTANT NOTE:', 'wee-core' ) . '</strong> ' . esc_html__( 'These tab global options control both the tab element and WeellooW tab widget', 'wee-core' ), 'tabs' ), '' ),
	'tabs_bg_color'                    => array( F::c( __( 'Tabs Background Color + Hover Color', 'wee-core' ), 'tabs' ), __( 'Controls the color of the active tab, tab hover and content background.', 'wee-core' ) ),
	'tabs_inactive_color'              => array( F::c( __( 'Tabs Inactive Color', 'wee-core' ), 'tabs', E::TT, 'background-color' ), __( 'Controls the color of the inactive tabs as well as the post date box layout for the WeellooW Tab Widget.', 'wee-core' ) ),
	'tabs_title_border_radius'         => array( F::sp( __( 'Tabs Title Border Radius', 'wee-core' ), 'tabs', '', 'padding', '', $radius ), __( 'Controls the border radius of tabs title. Enter values including any valid CSS unit, ex: 0px, 0px, 0px, 0px.', 'wee-core' ) ),
	'tabs_border_color'                => array( F::c( __( 'Tabs Border Color', 'wee-core' ), 'tabs', E::TA . ' .wee-tabs__list', 'border-color' ), __( 'Controls the color of the tab border.', 'wee-core' ) ),
	'tabs_title_padding'               => array( F::sp( __( 'Tabs Title Padding', 'wee-core' ), 'tabs', E::TT, 'padding' ), __( 'Controls the padding of tabs title. Enter values including any valid CSS unit, ex: 10px, 1em.', 'wee-core' ) ),
	'tabs_content_padding'             => array( F::sp( __( 'Tabs Content Padding', 'wee-core' ), 'tabs', E::TA . ' .wee-tabs__panel', 'padding' ), __( 'Controls the padding of tabs content. Enter values including any valid CSS unit, ex: 10px, 1em.', 'wee-core' ) ),
	'tabs_icon_position'               => array( $ch( __( 'Icon Position', 'wee-core' ), 'tabs', array( 'left' => __( 'Left', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ), 'top' => __( 'Top', 'wee-core' ) ), 'left' ), __( 'Choose the position of the icon on the tab.', 'wee-core' ) ),
	'tabs_icon_size'                   => array( F::n( __( 'Tabs Icon Size', 'wee-core' ), 'tabs', '16', '', '', '', $r( 1, 150 ) ), __( 'Set the size of the icon. In pixels.', 'wee-core' ) ),
	'tabs_icon_color'                  => array( F::c( __( 'Tabs Icon Color', 'wee-core' ), 'tabs' ), __( 'Set the color of the icon.', 'wee-core' ) ),
	'tabs_icon_active_color'           => array( F::c( __( 'Active Tab Icon Color', 'wee-core' ), 'tabs' ), __( 'Set the color of the active tab icon.', 'wee-core' ) ),
	'tabs_title_color'                 => array( F::c( __( 'Tabs Title Color', 'wee-core' ), 'tabs', E::TT, 'color' ), __( 'Set the color of the tabs title.', 'wee-core' ) ),
	'tabs_active_title_color'          => array( F::c( __( 'Tabs Active Title Color', 'wee-core' ), 'tabs', E::TT_ON, 'color' ), __( 'Set the color of the tabs active title.', 'wee-core' ) ),
	'tabs_active_border_size'          => array( F::n( __( 'Tabs Active Border Size', 'wee-core' ), 'tabs', '', '', '', '', $r( 0, 20 ) ), __( 'Controls the thickness of the accent border on the active tab for the classic design, in pixels. In pixels.', 'wee-core' ) ),
	'tabs_autoplay_speed'              => array( F::n( __( 'Tabs Rotation Interval', 'wee-core' ), 'tabs', '5000', '', '', '', $r( 1000, 20000, 500 ) ), __( 'Controls how long each tab stays active when "Auto Rotate Tabs" is enabled on the element, in milliseconds.', 'wee-core' ) ),
	'tabs_autoplay_indicator_color'    => array( F::c( __( 'Tabs Rotation Indicator Color', 'wee-core' ), 'tabs' ), __( 'Set the color of the rotation progress indicator. Leave empty to use the active tab border color.', 'wee-core' ) ),
	'tabs_autoplay_indicator_size'     => array( F::n( __( 'Tabs Rotation Indicator Size', 'wee-core' ), 'tabs', '3', '', '', '', $r( 1, 10 ) ), __( 'Set the thickness of the rotation progress indicator, in pixels. Only used by the classic design. In pixels.', 'wee-core' ) ),
	'tabs_mobile_breakpoint'           => array( $ch( __( 'Tabs Mobile Breakpoint', 'wee-core' ), 'tabs', array( 'medium' => __( 'Medium', 'wee-core' ), 'small' => __( 'Small', 'wee-core' ) ), 'medium' ), __( 'Choose when the tabs will switch to mobile mode.', 'wee-core' ) ),
	'tabs_mobile_mode'                 => array( $ch( __( 'Tabs Mobile Mode', 'wee-core' ), 'tabs', array( 'accordion' => __( 'Accordion', 'wee-core' ), 'toggle' => __( 'Toggle', 'wee-core' ), 'carousel' => __( 'Carousel', 'wee-core' ) ), 'accordion' ), __( 'Choose the tabs mode for mobile devices. Carousel will be come active only, if tabs don\'t fit the device screen width.', 'wee-core' ) ),
	'tabs_mobile_sticky_tabs'          => array( $ch( __( 'Mobile Sticky Tabs', 'wee-core' ), 'tabs', $yn, 'no' ), __( 'Set tabs to sticky for carousel mode on mobile, useful for long content.', 'wee-core' ) ),

	// Testimonials (Testimonial).
	'testimonial_bg_color'             => array( F::c( __( 'Testimonial Background Color', 'wee-core' ), 'testimonial', E::TE, 'background-color' ), __( 'Controls the color of the testimonial background.', 'wee-core' ) ),
	'testimonial_border_width'         => array( F::sp( __( 'Testimonial Border Size', 'wee-core' ), 'testimonial' ), __( 'Set the border size of the testimonial. Enter values including any valid CSS unit, ex: 0px, 0px, 0px, 0px.', 'wee-core' ) ),
	'testimonial_border_style'         => array( $ch( __( 'Testimonial Border Style', 'wee-core' ), 'testimonial', $border, 'solid' ), __( 'Controls the border style of the testimonial.', 'wee-core' ) ),
	'testimonial_border_color'         => array( F::c( __( 'Testimonial Border Color', 'wee-core' ), 'testimonial', E::TE, 'border-color' ), __( 'Controls the border color of the testimonial.', 'wee-core' ) ),
	'testimonial_border_radius'        => array( F::sp( __( 'Testimonial Border Radius', 'wee-core' ), 'testimonial', '', 'padding', '', $radius ), __( 'Set the border radius of the testimonial. Enter values including any valid CSS unit, ex: 0px, 0px, 0px, 0px.', 'wee-core' ) ),
	'testimonial_text_color'           => array( F::c( __( 'Testimonial Text Color', 'wee-core' ), 'testimonial', E::TE . ' .wee-testimonial__quote', 'color' ), __( 'Controls the color of the testimonial text.', 'wee-core' ) ),
	'testimonials_speed'               => array( F::n( __( 'Testimonials Speed', 'wee-core' ), 'testimonial', '4000', '', '', '', $r( 0, 20000, 250 ) ), __( 'Controls the speed of the testimonial slider. ex: 1000 = 1 second. IMPORTANT: Setting speed to 0 will disable autoplay for testimonials slider.', 'wee-core' ) ),
	'testimonials_random'              => array( F::t( __( 'Random Order', 'wee-core' ), 'testimonial', false ), __( 'Turn on to display testimonials in a random order.', 'wee-core' ) ),

	// Toggles (Accordion).
	'accordion_type'                   => array( $ch( __( 'Toggles or Accordions', 'wee-core' ), 'accordion', array( 'toggles' => __( 'Toggles', 'wee-core' ), 'accordions' => __( 'Accordions', 'wee-core' ) ), 'accordions' ), __( 'Toggles allow several items to be open at a time. Accordions only allow one item to be open at a time.', 'wee-core' ) ),
	'accordion_boxed_mode'             => array( F::t( __( 'Toggle Boxed Mode', 'wee-core' ), 'accordion', false ), __( 'Turn on to display items in boxed mode. Toggle divider line must be disabled for this option to work.', 'wee-core' ) ),
	'accordion_border_size'            => array( F::n( __( 'Toggle Boxed Mode Border Width', 'wee-core' ), 'accordion', '1', '', '', '', $r( 0, 20 ) ), __( 'Controls the border size of the toggle item. In pixels.', 'wee-core' ) ),
	'accordian_border_color'           => array( F::c( __( 'Toggle Boxed Mode Border Color', 'wee-core' ), 'accordion' ), __( 'Controls the border color of the toggle item.', 'wee-core' ) ),
	'accordian_background_color'       => array( F::c( __( 'Toggle Boxed Mode Background Color', 'wee-core' ), 'accordion' ), __( 'Controls the background color of the toggle item.', 'wee-core' ) ),
	'accordian_hover_color'            => array( F::c( __( 'Toggle Boxed Mode Background Hover Color', 'wee-core' ), 'accordion' ), __( 'Controls the background hover color of the toggle item.', 'wee-core' ) ),
	'accordion_divider_line'           => array( F::t( __( 'Toggle Divider Line', 'wee-core' ), 'accordion', true ), __( 'Turn on to display a divider line between each item.', 'wee-core' ) ),
	'accordion_divider_color'          => array( F::c( __( 'Divider Line Color', 'wee-core' ), 'accordion' ), __( 'Controls the color of toggle divider line.', 'wee-core' ) ),
	'accordion_divider_hover_color'    => array( F::c( __( 'Divider Line Hover Color', 'wee-core' ), 'accordion' ), __( 'Controls the hover color of toggle divider line.', 'wee-core' ) ),
	'accordion_title_typography'       => array( F::typo( __( 'Toggle Title Typography', 'wee-core' ), 'accordion', array( 'family' => 'acc_title_font', 'variant' => 'acc_title_weight', 'size' => 'acc_title_size', 'line_height' => 'acc_title_lh', 'spacing' => 'acc_title_ls', 'transform' => 'acc_title_case' ) ), __( 'Choose the typography for all toggle titles.', 'wee-core' ) ),
	'acc_title_font'                   => array( F::f( __( 'Toggle title font', 'wee-core' ), 'accordion', E::AT ), '' ),
	'acc_title_weight'                 => array( F::s( __( 'Toggle title weight', 'wee-core' ), 'accordion', $weight, '', E::AT, 'font-weight' ), '' ),
	'acc_title_size'                   => array( F::d( __( 'Toggle title size', 'wee-core' ), 'accordion', E::AT, 'font-size' ), '' ),
	'acc_title_lh'                     => array( F::d( __( 'Toggle title line height', 'wee-core' ), 'accordion', E::AT, 'line-height' ), '' ),
	'acc_title_ls'                     => array( F::d( __( 'Toggle title letter spacing', 'wee-core' ), 'accordion', E::AT, 'letter-spacing' ), '' ),
	'acc_title_case'                   => array( F::s( __( 'Toggle title text case', 'wee-core' ), 'accordion', $case, '', E::AT, 'text-transform' ), '' ),
	'accordion_icon_size'              => array( F::n( __( 'Toggle Icon Size', 'wee-core' ), 'accordion', '', E::AI, 'font-size', 'px', $r( 1, 40 ) ), __( 'Set the size of the icon. In pixels.', 'wee-core' ) ),
	'accordian_icon_color'             => array( F::c( __( 'Toggle Icon Color', 'wee-core' ), 'accordion', E::AI, 'color' ), __( 'Controls the color of icon in toggle box.', 'wee-core' ) ),
	'accordion_icon_boxed'             => array( F::t( __( 'Toggle Icon Boxed Mode', 'wee-core' ), 'accordion', false ), __( 'Turn on to display toggle icon in boxed mode.', 'wee-core' ) ),
	'accordian_inactive_color'         => array( F::c( __( 'Toggle Icon Inactive Box Color', 'wee-core' ), 'accordion' ), __( 'Controls the color of the inactive toggle box.', 'wee-core' ) ),
	'accordion_content_typography'     => array( F::typo( __( 'Toggle Content Typography', 'wee-core' ), 'accordion', array( 'family' => 'acc_content_font', 'variant' => 'acc_content_weight', 'size' => 'acc_content_size', 'line_height' => 'acc_content_lh', 'spacing' => 'acc_content_ls', 'transform' => 'acc_content_case' ) ), __( 'Choose the typography for all toggle content.', 'wee-core' ) ),
	'acc_content_font'                 => array( F::f( __( 'Toggle content font', 'wee-core' ), 'accordion', E::AC ), '' ),
	'acc_content_weight'               => array( F::s( __( 'Toggle content weight', 'wee-core' ), 'accordion', $weight, '', E::AC, 'font-weight' ), '' ),
	'acc_content_size'                 => array( F::d( __( 'Toggle content size', 'wee-core' ), 'accordion', E::AC, 'font-size' ), '' ),
	'acc_content_lh'                   => array( F::d( __( 'Toggle content line height', 'wee-core' ), 'accordion', E::AC, 'line-height' ), '' ),
	'acc_content_ls'                   => array( F::d( __( 'Toggle content letter spacing', 'wee-core' ), 'accordion', E::AC, 'letter-spacing' ), '' ),
	'acc_content_case'                 => array( F::s( __( 'Toggle content text case', 'wee-core' ), 'accordion', $case, '', E::AC, 'text-transform' ), '' ),
	'accordian_active_color'           => array( F::c( __( 'Toggle Title & Icon Hover Color', 'wee-core' ), 'accordion', ':where(.wee-accordion) .wee-accordion__title:hover', 'color' ), __( 'Controls the color of the item title and the icon ( the icon box, when boxed ) on hover.', 'wee-core' ) ),
	'accordian_active_accent_color'    => array( F::c( __( 'Toggle Title & Icon Active Color', 'wee-core' ), 'accordion', ':where(.wee-accordion) details[open] > .wee-accordion__title', 'color' ), __( 'Controls the color of the item title and the icon ( the icon box, when boxed ) while the item is open. Leave empty for the title color and the hover color of the icon.', 'wee-core' ) ),
	'accordion_icon_align'             => array( $ch( __( 'Toggle Icon Alignment', 'wee-core' ), 'accordion', array( 'left' => __( 'Left', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ) ), 'right', array( 'sel' => E::AT, 'map' => array( 'left' => 'flex-direction:row-reverse;justify-content:flex-end' ) ) ), __( 'Controls the alignment of toggle icon.', 'wee-core' ) ),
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
	// avada-elements v2 (phase 1b)
	'fields'      => $fields,
	'descs'       => $descs,
	'field_order' => array_keys( $rows ),
	'hooks'       => array( E::class, 'hooks' ),
	'css'         => array( E::class, 'css' ),
);
