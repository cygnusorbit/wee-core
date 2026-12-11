<?php
/**
 * Options section extension (Avada parity layer): sliding bar.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	// avada-sliding v1 (patch 269): Avada Options > Sliding Bar, field for field.
	'descs' => array(
		'enabled'       => __( 'Turn on to display the sliding bar on desktops.', 'wee-core' ),
		'on_mobile'     => __( 'Turn on to display the sliding bar on mobiles. IMPORTANT: Due to mobile screen sizes and overlapping issues, when this option is enabled the triangle toggle style in the top right position will be forced for square and circle desktop styles.', 'wee-core' ),
		'open'          => __( 'Turn on to have the sliding bar open when the page loads.', 'wee-core' ),
		'position'      => __( 'Controls the position of the sliding bar to be in the top, right, bottom or left of the site.', 'wee-core' ),
		'width'         => __( 'Controls the width of the sliding bar on left/right layouts. Enter value including any valid CSS unit, ex: 300px.', 'wee-core' ),
		'sticky'        => __( 'Turn on to enable a sticky sliding bar.', 'wee-core' ),
		'columns'       => __( 'Controls the number of columns in the sliding bar.', 'wee-core' ),
		'col_align'     => __( 'Allows your sliding bar columns to be stacked (one above the other) or floated (side by side) when using the left or right position.', 'wee-core' ),
		'padding'       => __( 'Controls the top/right/bottom/left paddings of the sliding bar area. Enter values including any valid CSS unit, ex: 60px, 60px, 30px, 30px.', 'wee-core' ),
		'text_align'    => __( 'Controls sliding bar content alignment.', 'wee-core' ),
		'toggle_style'  => __( 'Controls the appearance of the sliding bar toggle.', 'wee-core' ),
		'bg'            => __( 'Controls the background color of the sliding bar.', 'wee-core' ),
		'divider'       => __( 'Controls the divider color in the sliding bar.', 'wee-core' ),
		'toggle_color'  => __( 'Controls the color of the sliding bar toggle icon and of the close icon when using the main menu icon as toggle style.', 'wee-core' ),
		'heading_size'  => __( 'Controls the font size for the sliding bar heading text. Enter value including CSS unit (px, em, rem), ex: 14px.', 'wee-core' ),
		'heading_color' => __( 'Controls the text color of the sliding bar heading font.', 'wee-core' ),
		'text'          => __( 'Controls the text color of the sliding bar font.', 'wee-core' ),
		'link'          => __( 'Controls the text color of the sliding bar link font.', 'wee-core' ),
		'link_hover'    => __( 'Controls the text hover color of the sliding bar link font.', 'wee-core' ),
		'border_on'     => __( 'Turn on to display a border line on the sliding bar which makes it stand out more.', 'wee-core' ),
	),
	'deps' => array(
		'width'     => array( 'position' => 'right|left' ),
		'col_align' => array( 'position' => 'right|left' ),
		'content' => array(), 'open' => array(), 'label' => array(), 'bg' => array(), 'text' => array(), 'link' => array(), 'padding' => array(),
	),
	'field_order' => array(
		'note_off', 'enabled', 'on_mobile', 'open', 'position', 'width', 'sticky', 'columns', 'col_align', 'padding', 'text_align',
		'head_style', 'toggle_style', 'bg', 'divider', 'toggle_color', 'heading_size', 'heading_color', 'text', 'link', 'link_hover', 'border_on',
	),
	'fields_override' => array(
		'columns'    => F::n( __( 'Columns', 'wee-core' ), 'content', '', '.weelloow-sliding__inner', 'column-count', '', array( 'min' => 1, 'max' => 6, 'step' => 1 ) ),
		'padding'    => F::sp( __( 'Padding', 'wee-core' ), 'style', '.weelloow-sliding__inner', 'padding', '24px|24px|24px|24px' ),
		'text_align' => F::choice( __( 'Text alignment', 'wee-core' ), array( 'left' => __( 'Left', 'wee-core' ), 'center' => __( 'Center', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ) ), 'left', array( 'group' => 'content', 'sel' => '.weelloow-sliding__inner', 'prop' => 'text-align' ) ),
	),
	'fields' => array(
		'note_off'     => F::note( '<strong>IMPORTANT NOTE:</strong> ' . __( 'For more flexibility and a modern, more performant Sliding Bar setup, we recommend using the Wee-Builder Off-Canvas element. To create an Off Canvas,', 'wee-core' ) . ' <a href="' . esc_url( admin_url( 'admin.php?page=wee-theme-builder' ) ) . '" target="_blank" rel="noopener">' . __( 'visit this page.', 'wee-core' ) . '</a>', 'general' ),
		'head_style'   => F::note( __( 'Sliding Bar Styling', 'wee-core' ), 'style', array( 'style' => 'title' ) ),
		'on_mobile'    => F::toggle( __( 'Sliding Bar On Mobile', 'wee-core' ), false, array( 'group' => 'general' ) ),
		'position'     => F::choice( __( 'Sliding Bar Position', 'wee-core' ), array( 'top' => __( 'Top', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ), 'bottom' => __( 'Bottom', 'wee-core' ), 'left' => __( 'Left', 'wee-core' ) ), 'top', array( 'group' => 'general' ) ),
		'width'        => F::d( __( 'Sliding Bar Width', 'wee-core' ), 'general', '', '', '300px' ),
		'col_align'    => F::choice( __( 'Sliding Bar Column Alignment', 'wee-core' ), array( 'stacked' => __( 'Stacked', 'wee-core' ), 'floated' => __( 'Floated', 'wee-core' ) ), 'stacked', array( 'group' => 'content' ) ),
		'toggle_style' => F::choice( __( 'Sliding Bar Toggle Style', 'wee-core' ), array( 'triangle' => __( 'Triangle', 'wee-core' ), 'rectangle' => __( 'Rectangle', 'wee-core' ), 'circle' => __( 'Circle', 'wee-core' ), 'menu' => __( 'Main Menu Icon', 'wee-core' ) ), 'rectangle', array( 'group' => 'style' ) ),
		'divider'      => F::c( __( 'Sliding Bar Item Divider Color', 'wee-core' ), 'style' ),
		'heading_size' => F::d( __( 'Sliding Bar Heading Font Size', 'wee-core' ), 'style', '.weelloow-sliding__panel h1,.weelloow-sliding__panel h2,.weelloow-sliding__panel h3,.weelloow-sliding__panel h4', 'font-size' ),
		'border_on'    => F::t( __( 'Border on Sliding Bar', 'wee-core' ), 'style', false ),
	),
	'css' => static function ( array $v ): string {
		return \WeeCore\Options\Parity\Bars::sliding_css( $v );
	},
);
