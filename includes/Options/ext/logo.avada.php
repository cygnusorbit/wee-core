<?php
/**
 * Options section extension (Avada parity layer): logo.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'groups_add' => array(
	),
	'assign' => array(
	),
	// avada-logo v1 (patch 265): Avada Options > Logo, field for field.
	'descs' => array(
		'logo_align'         => __( 'Controls the logo alignment. "Center" only works on Header 5 and Side Headers.', 'wee-core' ),
		'margin'             => __( 'Controls the top/right/bottom/left margins for the logo. Enter values including any valid CSS unit, ex: 34px, 34px, 0px, 0px.', 'wee-core' ),
		'logo_bg_on'         => __( 'Turn on to display a colored background for the logo.', 'wee-core' ),
		'logo_bg'            => __( 'Controls the background color for the logo.', 'wee-core' ),
		'custom_link'        => __( 'Enter a custom URL the site logo should link to. Leave empty to let logo link to the home page.', 'wee-core' ),
		'logo'               => __( 'Select an image file for your logo.', 'wee-core' ),
		'logo_retina'        => __( 'Select an image file for the retina version of the logo. It should be exactly 2x the size of the main logo.', 'wee-core' ),
		'sticky_logo'        => __( 'Select an image file for your sticky header logo.', 'wee-core' ),
		'sticky_logo_retina' => __( 'Select an image file for the retina version of the sticky header logo. It should be exactly 2x the size of the sticky header logo.', 'wee-core' ),
		'mobile_logo'        => __( 'Select an image file for your mobile logo.', 'wee-core' ),
		'mobile_logo_retina' => __( 'Select an image file for the retina version of the mobile logo. It should be exactly 2x the size of the mobile logo.', 'wee-core' ),
		'dark_logo'          => __( 'Select an image file for your logo in dark mode. Leave empty to use the default logo.', 'wee-core' ),
		'dark_logo_retina'   => __( 'Select an image file for the retina version of the dark mode logo. It should be exactly 2x the size of the dark mode logo.', 'wee-core' ),
		'favicon'            => __( 'Favicon for your website at 32px x 32px or 64px x 64px.', 'wee-core' ),
		'apple_icon'         => __( 'Favicon for Apple iOS devices at 180px x 180px.', 'wee-core' ),
		'android_icon'       => __( 'Favicon for Android-based devices at 192px x 192px.', 'wee-core' ),
		'tile_icon'          => __( 'Favicon for Microsoft Edge browsers at 270px x 270px.', 'wee-core' ),
	),
	'deps' => array(
		'logo_bg' => array( 'logo_bg_on' => '1' ),
	),
	'field_order' => array(
		'logo_align', 'margin', 'width', 'max_height', 'logo_bg_on', 'logo_bg', 'custom_link',
		'head_default', 'logo', 'logo_retina',
		'head_sticky', 'sticky_logo', 'sticky_logo_retina',
		'head_mobile', 'mobile_logo', 'mobile_logo_retina',
		'head_dark', 'dark_logo', 'dark_logo_retina',
		'favicon', 'apple_icon', 'android_icon', 'tile_icon',
	),
	'fields_override' => array(
		'logo_align'  => F::choice( __( 'Logo alignment', 'wee-core' ), array( 'left' => __( 'Left', 'wee-core' ), 'center' => __( 'Center', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ) ), 'left', array( 'group' => 'logo', 'sel' => 'header .wp-block-site-logo,header .weelloow-logo', 'map' => array( 'center' => 'margin-left:auto;margin-right:auto;text-align:center', 'right' => 'margin-left:auto;text-align:right' ) ) ),
	),
	'fields' => array(
		'logo_bg_on' => F::t( __( 'Logo background', 'wee-core' ), 'logo', false ),
		'logo_bg' => F::c( __( 'Logo background colour', 'wee-core' ), 'logo', '', 'background' ),
		'custom_link' => F::url( __( 'Logo custom link URL', 'wee-core' ), '', array( 'group' => 'logo' ) ),
		'sticky_logo' => F::image( __( 'Sticky Header Logo', 'wee-core' ), array( 'group' => 'logo', 'jskey' => 'stickyLogo' ) ),
		'head_default'       => F::note( __( 'Default Logo', 'wee-core' ), 'logo', array( 'style' => 'title' ) ),
		'head_sticky'        => F::note( __( 'Sticky Header Logo', 'wee-core' ), 'logo', array( 'style' => 'title' ) ),
		'head_mobile'        => F::note( __( 'Mobile Logo', 'wee-core' ), 'logo', array( 'style' => 'title' ) ),
		'head_dark'          => F::note( __( 'Dark Mode Logo', 'wee-core' ), 'logo', array( 'style' => 'title' ) ),
		'dark_logo'          => F::image( __( 'Dark Mode Logo', 'wee-core' ), array( 'group' => 'logo' ) ),
		'dark_logo_retina'   => F::image( __( 'Retina Dark Mode Logo', 'wee-core' ), array( 'group' => 'logo' ) ),
		'sticky_logo_retina' => F::image( __( 'Retina Sticky Header Logo', 'wee-core' ), array( 'group' => 'logo' ) ),
		'mobile_logo'        => F::image( __( 'Mobile Logo', 'wee-core' ), array( 'group' => 'logo' ) ),
		'mobile_logo_retina' => F::image( __( 'Retina Mobile Logo', 'wee-core' ), array( 'group' => 'logo' ) ),
	),
	'css' => static function ( array $v ): string {
		return \WeeCore\Options\Parity\Logo::css( $v );
	},
	'hooks' => static function ( array $v ): void {
		if ( isset( $v['custom_link'] ) && '' !== (string) $v['custom_link'] ) {
			\WeeCore\Options\Parity\ThemeCore::logo_link( (string) $v['custom_link'] );
			// wee-patch-1374: and on the builder's Site Logo element.
			add_filter(
				'wee_builder_site_logo_url',
				static function () use ( $v ) {
					return (string) $v['custom_link'];
				}
			);
		}

		\WeeCore\Options\Parity\Logo::boot( $v );
	},
);
