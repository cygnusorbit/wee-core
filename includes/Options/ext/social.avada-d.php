<?php
/**
 * Options section extension (Avada parity layer D, patch 276): social media, field for field.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Social;

defined( 'ABSPATH' ) || exit;

$weeo_tips = array( 'top' => __( 'Top', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ), 'bottom' => __( 'Bottom', 'wee-core' ), 'left' => __( 'Left', 'wee-core' ), 'none' => __( 'None', 'wee-core' ) );
$weeo_type = array( 'custom' => __( 'Custom Colors', 'wee-core' ), 'brand' => __( 'Brand Colors', 'wee-core' ) );
$weeo_note = static function ( string $what ): string {
	/* translators: %s: Header or Footer */
	return '<strong>IMPORTANT NOTE:</strong> ' . sprintf( __( 'For more flexibility and a modern, more performant setup, we recommend using the Theme Builder to create a custom %s Layout.', 'wee-core' ), $what ) . ' <a href="' . esc_url( admin_url( 'admin.php?page=wee-theme-builder' ) ) . '" target="_blank" rel="noopener">' . __( 'visit this page.', 'wee-core' ) . '</a>';
};
$weeo_loc  = static function ( string $p, string $sel, string $title, string $tip, string $font ) use ( $weeo_tips, $weeo_type ): array {
	$g = 'hdr' === $p ? 'header' : ( 'ftr' === $p ? 'footer' : 'sharing' );

	return array(
		$p . '_font'       => F::d( sprintf( /* translators: %s: Header, Footer or Social Sharing */ __( '%s Social Icon Font Size', 'wee-core' ), $title ), $g, $sel, '--ws-font', $font ),
		$p . '_tip'        => F::choice( sprintf( /* translators: %s: location */ __( '%s Social Icon Tooltip Position', 'wee-core' ), $title ), $weeo_tips, $tip, array( 'group' => $g ) ),
		$p . '_color_type' => F::choice( sprintf( /* translators: %s: location */ __( '%s Social Icon Color Type', 'wee-core' ), $title ), $weeo_type, 'custom', array( 'group' => $g ) ),
		$p . '_boxed'      => F::toggle( sprintf( /* translators: %s: location */ __( '%s Social Icons Boxed', 'wee-core' ), $title ), false, array( 'group' => $g ) ),
		$p . '_radius'     => F::d( sprintf( /* translators: %s: location */ __( '%s Social Icon Boxed Radius', 'wee-core' ), $title ), $g, $sel, '--ws-radius', '4px' ),
		$p . '_pad'        => F::d( sprintf( /* translators: %s: location */ __( '%s Social Icon Boxed Padding', 'wee-core' ), $title ), $g, $sel, '--ws-pad', '8px' ),
	);
};

$weeo_fields = array(
	'note_icons'     => F::note( '<strong>IMPORTANT NOTE:</strong> ' . __( 'This tab controls the social networks that display in legacy headers and footers. Custom icons created here can also be used in the Social Links and the Person element.', 'wee-core' ), 'icons' ),
	'icons'          => F::socials( __( 'Social Media Icons / Links', 'wee-core' ), 'icons', Social::network_choices() ),
	'note_hdr'       => F::note( $weeo_note( __( 'Header', 'wee-core' ) ), 'header' ),
	'note_ftr'       => F::note( $weeo_note( __( 'Footer', 'wee-core' ) ), 'footer' ),
	'share_info'     => F::note( __( 'Social Sharing Icons', 'wee-core' ), 'sharing', array( 'style' => 'title' ) ),
	'share_networks' => F::multi( __( 'Social Sharing', 'wee-core' ), 'sharing', Social::share_choices(), 'facebook,twitter,linkedin,email' ),
	'share_icon_color' => F::c( __( 'Social Sharing Icon Color', 'wee-core' ), 'sharing', '.weelloow-social--share', '--weelloow-social-color' ),
	'share_box_color'  => F::c( __( 'Social Sharing Icon Box Color', 'wee-core' ), 'sharing', '.weelloow-social--share', '--weelloow-social-bg' ),
);
$weeo_fields += $weeo_loc( 'hdr', '.weelloow-social--hdr', __( 'Header', 'wee-core' ), 'bottom', '16px' );
$weeo_fields += $weeo_loc( 'ftr', '.weelloow-social--ftr', __( 'Footer', 'wee-core' ), 'top', '16px' );

$weeo_share = $weeo_loc( 'share', '.weelloow-social--share', __( 'Social Sharing', 'wee-core' ), 'top', '16px' );
$weeo_fields['share_font']        = $weeo_share['share_font'];
$weeo_fields['share_tip']         = F::choice( __( 'Social Sharing Icons Tooltip Position', 'wee-core' ), $weeo_tips, 'top', array( 'group' => 'sharing' ) );
$weeo_fields['share_color_type']  = $weeo_share['share_color_type'];
$weeo_fields['share_boxed']       = F::toggle( __( 'Social Sharing Icons Boxed', 'wee-core' ), false, array( 'group' => 'sharing' ) );
$weeo_fields['share_icon_radius'] = F::d( __( 'Social Sharing Icon Boxed Radius', 'wee-core' ), 'sharing', '.weelloow-social--share', '--ws-radius', '4px' );
$weeo_fields['share_icon_pad']    = F::d( __( 'Social Sharing Icons Boxed Padding', 'wee-core' ), 'sharing', '.weelloow-social--share', '--ws-pad', '8px' );

return array(
	// avada-social v1
	'fields'          => $weeo_fields,
	'fields_override' => array(
		'share_pad' => F::sp( __( 'Sharing box padding', 'wee-core' ), 'sharing', '.weelloow-share', 'padding' ),
	),
	'descs'           => array(
		'icons'             => __( 'Social media links use a repeater field and allow one network per field. Click the "Add" button to add additional fields.', 'wee-core' ),
		'hdr_font'          => __( 'Controls the font size of the header social icons. Enter value including CSS unit (px, em, rem), ex: 16px.', 'wee-core' ),
		'hdr_tip'           => __( 'Controls the tooltip position of the header social icons.', 'wee-core' ),
		'hdr_color_type'    => __( 'Custom colors allow you to choose a color for icons and boxes. Brand colors will use the exact brand color of each network for the icons or boxes.', 'wee-core' ),
		'hdr_color'         => __( 'Controls the color of the header social icons. This color will be used for all social icons in the header.', 'wee-core' ),
		'hdr_boxed'         => __( 'Controls if each icon is displayed in a small box.', 'wee-core' ),
		'hdr_bg'            => __( 'Controls the color of the social icon box.', 'wee-core' ),
		'hdr_radius'        => __( 'Controls the box radius. Enter value including any valid CSS unit, ex: 4px.', 'wee-core' ),
		'hdr_pad'           => __( 'Controls the interior padding of the box. Enter value including any valid CSS unit, ex: 8px.', 'wee-core' ),
		'in_footer'         => __( 'Turn on to display social icons in the footer copyright bar.', 'wee-core' ),
		'ftr_font'          => __( 'Controls the font size of the footer social icons. Enter value including CSS unit (px, em, rem), ex: 16px.', 'wee-core' ),
		'ftr_tip'           => __( 'Controls the tooltip position of the footer social icons.', 'wee-core' ),
		'ftr_color_type'    => __( 'Custom colors allow you to choose a color for icons and boxes. Brand colors will use the exact brand color of each network for the icons or boxes.', 'wee-core' ),
		'ftr_color'         => __( 'Controls the color of the footer social icons. This color will be used for all social icons in the footer.', 'wee-core' ),
		'ftr_boxed'         => __( 'Controls if each icon is displayed in a small box.', 'wee-core' ),
		'ftr_bg'            => __( 'Controls the color of the social icon box.', 'wee-core' ),
		'ftr_radius'        => __( 'Controls the box radius. Enter value including any valid CSS unit, ex: 4px.', 'wee-core' ),
		'ftr_pad'           => __( 'Controls the interior padding of the box. Enter value including any valid CSS unit, ex: 8px.', 'wee-core' ),
		'share_title'       => __( 'Insert a tagline for the social sharing boxes.', 'wee-core' ),
		'share_heading_color' => __( 'Controls the color of the tagline text in the social sharing boxes.', 'wee-core' ),
		'share_bg'          => __( 'Controls the background color of the social sharing boxes.', 'wee-core' ),
		'share_pad'         => __( 'Set the padding for the social sharing box.  Enter values including any valid CSS unit, ex: 1.25em, 1.25em, 1.25em, 1.25em.', 'wee-core' ),
		'share_networks'    => __( 'Select social network you want to be displayed in the social share box.', 'wee-core' ),
		'share_font'        => __( 'Controls the font size of the social icons in the social sharing boxes. Enter value including CSS unit (px, em, rem), ex: 16px.', 'wee-core' ),
		'share_tip'         => __( 'Controls the tooltip position of the social icons in the social sharing boxes.', 'wee-core' ),
		'share_color_type'  => __( 'Custom colors allow you to choose a color for icons and boxes. Brand colors will use the exact brand color of each network for the icons or boxes.', 'wee-core' ),
		'share_icon_color'  => __( 'Controls the color of the social icons in the social sharing boxes. This color will be used for all social icons.', 'wee-core' ),
		'share_boxed'       => __( 'Controls if each social icon is displayed in a small box.', 'wee-core' ),
		'share_box_color'   => __( 'Controls the color of the social icon box.', 'wee-core' ),
		'share_icon_radius' => __( 'Controls the box radius of the social icon box. Enter value including any valid CSS unit, ex: 4px.', 'wee-core' ),
		'share_icon_pad'    => __( 'Controls the interior padding of the social icon box. Enter value including any valid CSS unit, ex: 8px.', 'wee-core' ),
	),
	'deps'            => array(
		'share_title' => array(),
		'hdr_bg'      => array( 'hdr_boxed' => '1' ),
		'hdr_radius'  => array( 'hdr_boxed' => '1' ),
		'hdr_pad'     => array( 'hdr_boxed' => '1' ),
		'ftr_bg'      => array( 'ftr_boxed' => '1' ),
		'ftr_radius'  => array( 'ftr_boxed' => '1' ),
		'ftr_pad'     => array( 'ftr_boxed' => '1' ),
		'share_box_color'   => array( 'share_boxed' => '1' ),
		'share_icon_radius' => array( 'share_boxed' => '1' ),
		'share_icon_pad'    => array( 'share_boxed' => '1' ),
	),
	'field_order'     => array(
		'note_icons', 'icons',
		'note_hdr', 'hdr_font', 'hdr_tip', 'hdr_color_type', 'hdr_color', 'hdr_boxed', 'hdr_bg', 'hdr_radius', 'hdr_pad',
		'note_ftr', 'in_footer', 'ftr_font', 'ftr_tip', 'ftr_color_type', 'ftr_color', 'ftr_boxed', 'ftr_bg', 'ftr_radius', 'ftr_pad',
		'share_title', 'share_heading_color', 'share_bg', 'share_pad', 'share_info', 'share_networks', 'share_font', 'share_tip', 'share_color_type', 'share_icon_color', 'share_boxed', 'share_box_color', 'share_icon_radius', 'share_icon_pad',
	),
);
