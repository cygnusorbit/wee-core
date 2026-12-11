<?php
/**
 * Options section extension (Avada parity layer): header.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

$weeo_note = '<strong>IMPORTANT NOTE:</strong> For more flexibility and a modern, more performant setup, we recommend using the Theme Builder to create a custom Header Layout. <a href="' . esc_url( admin_url( 'admin.php?page=wee-theme-builder' ) ) . '" target="_blank" rel="noopener">visit this page.</a>';
$weeo_slot = array(
	'contact_info' => __( 'Contact Info', 'wee-core' ),
	'social_links' => __( 'Social Links', 'wee-core' ),
	'navigation'   => __( 'Navigation', 'wee-core' ),
	'leave_empty'  => __( 'Leave Empty', 'wee-core' ),
);

return array(
	'groups_add' => array(
	),
	'assign' => array(
	),
	'descs' => array(
		'layout' => __( 'Controls the general layout of the header. Headers 2-5 allow additional content areas via the header content options 1-3. Header 6 only allows parent level menu items, no child levels will display. The main menu height, header padding and logo margin options will auto adjust based off your selection for ideal aesthetics.', 'wee-core' ),
		'position' => __( 'Controls the position of the header to be in the top, left or right of the site. The main menu height, header padding and logo margin options will auto adjust based off your selection for ideal aesthetics.', 'wee-core' ),
		'slider_pos' => __( 'Select if the slider shows below or above the header. This only works for slider shortcodes that are used in the Page Options box, not for globally assigned sliders.', 'wee-core' ),
		'slot_left' => __( 'Controls the content that displays in the top left section.', 'wee-core' ),
		'slot_right' => __( 'Controls the content that displays in the top right section.', 'wee-core' ),
		'slot_below' => __( 'Controls the content that displays in the middle right section.', 'wee-core' ),
		'phone' => __( 'This content will display if you have "Contact Info" selected for the Header Content 1 or 2 option above.', 'wee-core' ),
		'email' => __( 'This content will display if you have "Contact Info" selected for the Header Content 1 or 2 option above.', 'wee-core' ),
		'tagline' => __( 'This content will display if you have "Tagline" selected for the Header Content 3 option above.', 'wee-core' ),
		'banner' => __( 'This content will display if you have "Banner" selected for the Header Content 3 option above. Add HTML banner code for Header Content 3. Elements, like buttons, can be used here also.', 'wee-core' ),
		'bg_img' => __( 'Select an image for the header background. If left empty, the header background color will be used. For top headers the image displays on top of the header background color and will only display if header background color opacity is set to 1. For side headers the image displays behind the header background color so the header background opacity must be set below 1 to see the image.', 'wee-core' ),
		'bg_full' => __( 'Turn on to have the header background image display at 100% in width and height according to the window size.', 'wee-core' ),
		'bg_parallax' => __( 'Turn on to use a parallax scrolling effect on the background image. Only works for top header position.', 'wee-core' ),
		'bg_repeat' => __( 'Controls how the background image repeats.', 'wee-core' ),
		'bg_size' => __( 'Controls how large the header background image is drawn.', 'wee-core' ),
		'bg_position' => __( 'Controls where the header background image sits inside the header.', 'wee-core' ),
		'shadow' => __( 'Turn on to display a header drop shadow.', 'wee-core' ),
		'full_width' => __( 'Turn on to have the header area display at 100% width according to the window size. Turn off to follow site width.', 'wee-core' ),
		'bg' => __( 'Controls the background color and opacity for the header. For top headers, opacity set below 1 will remove the header height completely. For side headers, opacity set below 1 will display a color overlay.', 'wee-core' ),
		'text' => __( 'Controls the color of the site title and menu links in the header.', 'wee-core' ),
		'link_hover' => __( 'Controls the color of header links when hovered.', 'wee-core' ),
		'border_color' => __( 'Controls the border colors for the header. If using left or right header position it controls the menu divider lines.', 'wee-core' ),
		'border_width' => __( 'Controls the width of the bottom border of the header. Enter value including CSS unit, ex: 1px. Use 0px for no border.', 'wee-core' ),
		'radius' => __( 'Controls the corner radius of the header. Enter value including CSS unit, ex: 8px.', 'wee-core' ),
		'blur' => __( 'Turn on to blur the page content that shows through a transparent header background.', 'wee-core' ),
		'tagline_size' => __( 'Controls the font size for the tagline text. Enter value including CSS unit (px, em, rem), ex: 16px.', 'wee-core' ),
		'tagline_color' => __( 'Controls the font color for the tagline text.', 'wee-core' ),
		'min_height' => __( 'Controls the minimum height of the header. Enter value including CSS unit, ex: 80px.', 'wee-core' ),
		'content_max' => __( 'Controls the maximum width of the header content. Enter value including CSS unit, ex: 1200px.', 'wee-core' ),
		'items_gap' => __( 'Controls the space between the items in the header. Enter value including CSS unit, ex: 24px.', 'wee-core' ),
		'v_align' => __( 'Controls how the header items line up vertically.', 'wee-core' ),
		'hide_tagline' => __( 'Turn on to hide the site tagline in the header.', 'wee-core' ),
		'hide_site_title' => __( 'Turn on to hide the site title in the header.', 'wee-core' ),
		'overlay' => __( 'Turn on to display the header on top of the page content. The page content starts under the header.', 'wee-core' ),
		'hide_mobile' => __( 'Turn on to hide the header on phones.', 'wee-core' ),
		'mobile_pad' => __( 'Controls the top and bottom padding of the header on phones. Enter value including CSS unit, ex: 12px.', 'wee-core' ),
		'mobile_gap' => __( 'Controls the space between the header items on phones. Enter value including CSS unit, ex: 12px.', 'wee-core' ),
		'sticky' => __( 'Turn on to enable a sticky header.', 'wee-core' ),
		'shrink_at' => __( 'Controls how far in pixels the page must be scrolled before the sticky header shrinks.', 'wee-core' ),
		'shrunk_pad' => __( 'Controls the top and bottom padding of the sticky header. Enter value including CSS unit, ex: 8px.', 'wee-core' ),
		'shrunk_logo' => __( 'Controls the logo width in the sticky header. Enter value including CSS unit, ex: 120px.', 'wee-core' ),
		'sticky_z' => __( 'Controls the stacking order (z-index) of the header. A higher number places it above other page elements.', 'wee-core' ),
		'padding' => __( 'Controls the top/right/bottom/left padding for the header. Enter values including any valid CSS unit, ex: 0px, 0px, 0px, 0px.', 'wee-core' ),
		'archive_bg' => __( 'Controls the background color and opacity for the header on archive pages, search page and 404 page.', 'wee-core' ),
		'top_bg' => __( 'Controls the background color of the top header section used in Headers 2-5.', 'wee-core' ),
		'sticky_tablet' => __( 'Turn on to enable a sticky header when scrolling on tablets.', 'wee-core' ),
		'sticky_mobile' => __( 'Turn on to enable a sticky header when scrolling on mobiles.', 'wee-core' ),
		'sticky_layout' => __( 'Controls what displays in the sticky header when using header v4 - v5.', 'wee-core' ),
		'sticky_nav_pad' => __( 'Controls the space between each menu item in the sticky header. In pixels.', 'wee-core' ),
		'sticky_nav_size' => __( 'Controls the font size of the menu items in the sticky header. Enter value including CSS unit (px, em, rem), ex: 14px.', 'wee-core' ),
		'side_width' => __( 'Controls the width of the left or right side header. In pixels.', 'wee-core' ),
		'shrink' => __( 'Turn on to allow the sticky header to animate to a smaller height when activated. Only works with header v1 - v3, v6 and v7.', 'wee-core' ),
		'shrunk_shadow' => __( 'Turn on to display a sticky header drop shadow.', 'wee-core' ),
		'shrunk_bg' => __( 'Controls the background color for the sticky header.', 'wee-core' ),
		'shrunk_text' => __( 'Controls the color for main menu text in the sticky header.', 'wee-core' ),
	),
	'deps' => array(
		'slot_below'      => array( 'layout' => 'v4|v5' ),
		'tagline'         => array( 'slot_below' => 'tagline|tagline_and_search', 'layout' => 'v4|v5' ),
		'banner'          => array( 'slot_below' => 'banner', 'layout' => 'v4|v5' ),
		'bg_full'         => array( 'bg_img' => '!' ),
		'bg_parallax'     => array( 'bg_img' => '!' ),
		'bg_repeat'       => array( 'bg_img' => '!' ),
		'bg_size'         => array( 'bg_img' => '!' ),
		'bg_position'     => array( 'bg_img' => '!' ),
		'side_width'      => array( 'position' => 'left|right' ),
		'top_bg'          => array( 'layout' => 'v2|center|v4|v5' ),
		'tagline_size'    => array( 'layout' => 'v4' ),
		'tagline_color'   => array( 'layout' => 'v4' ),
		'sticky_layout'   => array( 'layout' => 'v4|v5' ),
	),
	'field_order' => array(
		'note_content', 'layout', 'position', 'slider_pos', 'slot_left', 'slot_right', 'slot_below', 'phone', 'email', 'tagline', 'banner',
		'note_bg', 'bg_img', 'bg_full', 'bg_parallax', 'bg_repeat', 'bg_size', 'bg_position',
		'note_styling', 'side_width', 'padding', 'shadow', 'full_width', 'bg', 'archive_bg', 'border_color', 'top_bg', 'tagline_size', 'tagline_color',
		'note_sticky', 'sticky', 'sticky_tablet', 'sticky_mobile', 'shrink', 'sticky_layout', 'shrunk_shadow', 'shrunk_bg', 'shrunk_text', 'sticky_nav_pad', 'sticky_nav_size',
	),
	'fields' => array(
		'note_content' => F::note( $weeo_note, 'content' ),
		'note_bg' => F::note( $weeo_note, 'bg_image' ),
		'note_styling' => F::note( $weeo_note, 'styling' ),
		'note_sticky' => F::note( $weeo_note, 'sticky' ),
		'bg_full' => F::t( __( '100% Background Image', 'wee-core' ), 'bg_image', false, 'header.wp-block-template-part', 'background-size:cover;background-position:center' ),
		'bg_parallax' => F::t( __( 'Parallax Background Image', 'wee-core' ), 'bg_image', false, 'header.wp-block-template-part', 'background-attachment:fixed' ),
		'position' => F::choice( __( 'Header position', 'wee-core' ), array( 'top' => __( 'Top', 'wee-core' ), 'left' => __( 'Left', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ) ), 'top', array( 'group' => 'content' ) ),
		'side_width' => F::n( __( 'Header width for left/right position', 'wee-core' ), 'styling', 280, '', '', '', array( 'min' => 0, 'max' => 800, 'step' => 1 ) ),
		'slider_pos' => F::select( __( 'Slider position', 'wee-core' ), array( 'below' => __( 'Below', 'wee-core' ), 'above' => __( 'Above', 'wee-core' ) ), 'below', array( 'group' => 'content' ) ),
		'slot_left' => F::select( __( 'Header content 1', 'wee-core' ), $weeo_slot, 'social_links', array( 'group' => 'content' ) ),
		'slot_right' => F::select( __( 'Header content 2', 'wee-core' ), $weeo_slot, 'navigation', array( 'group' => 'content' ) ),
		'slot_below' => F::select( __( 'Header content 3', 'wee-core' ), array( 'tagline' => __( 'Tagline', 'wee-core' ), 'search' => __( 'Search', 'wee-core' ), 'tagline_and_search' => __( 'Tagline And Search', 'wee-core' ), 'banner' => __( 'Banner', 'wee-core' ), 'none' => __( 'Leave Empty', 'wee-core' ) ), 'tagline_and_search', array( 'group' => 'content' ) ),
		'phone' => F::text( __( 'Phone number for contact info', 'wee-core' ), '', array( 'group' => 'content' ) ),
		'email' => F::text( __( 'Email address for contact info', 'wee-core' ), '', array( 'group' => 'content' ) ),
		'tagline' => F::area( __( 'Tagline for content 3', 'wee-core' ), 'text', '', array( 'rows' => 3, 'group' => 'content' ) ),
		'banner' => F::area( __( 'Banner code for content 3', 'wee-core' ), 'html', '', array( 'rows' => 6, 'group' => 'content' ) ),
		'tagline_size' => F::d( __( 'Header tagline font size', 'wee-core' ), 'styling', '.weelloow-hdr-tagline', 'font-size', '16px' ),
		'tagline_color' => F::c( __( 'Header tagline colour', 'wee-core' ), 'styling', '.weelloow-hdr-tagline', 'color' ),
		'archive_bg' => F::c( __( 'Archive header background colour', 'wee-core' ), 'styling', 'body.archive header.wp-block-template-part,body.search header.wp-block-template-part,body.error404 header.wp-block-template-part', 'background' ),
		'top_bg' => F::c( __( 'Header top background colour', 'wee-core' ), 'styling', '.weelloow-hdr-slots--bar', 'background' ),
		'sticky_tablet' => F::t( __( 'Sticky header on tablets', 'wee-core' ), 'sticky', false ),
		'sticky_mobile' => F::t( __( 'Sticky header on mobiles', 'wee-core' ), 'sticky', false ),
		'sticky_layout' => F::choice( __( 'Sticky header display for headers 4 - 5', 'wee-core' ), array( 'menu_only' => __( 'Menu Only', 'wee-core' ), 'menu_logo' => __( 'Menu + Logo Area', 'wee-core' ) ), 'menu_only', array( 'group' => 'sticky' ) ),
		'sticky_nav_pad' => F::n( __( 'Sticky header menu item padding', 'wee-core' ), 'sticky', 35, 'header.wp-block-template-part.is-shrunk .wp-block-navigation', 'gap', 'px', array( 'min' => 0, 'max' => 200, 'step' => 1 ) ),
		'sticky_nav_size' => F::d( __( 'Sticky header navigation font size', 'wee-core' ), 'sticky', 'header.wp-block-template-part.is-shrunk .wp-block-navigation a', 'font-size', '14px' ),
	),
	'css' => static function ( array $v ): string {
		$h   = 'header.wp-block-template-part';
		$css = '';

		if ( isset( $v['sticky'] ) && '1' === $v['sticky'] ) {
			$static = $h . '{position:static}';
			$stick  = $h . '{position:-webkit-sticky;position:sticky;top:0}';

			if ( empty( $v['sticky_tablet'] ) || '1' !== $v['sticky_tablet'] ) {
				$css .= '@media(max-width:1024px){' . $static . '}';
			}

			if ( empty( $v['sticky_mobile'] ) || '1' !== $v['sticky_mobile'] ) {
				$css .= '@media(max-width:640px){' . $static . '}';
			} elseif ( empty( $v['sticky_tablet'] ) || '1' !== $v['sticky_tablet'] ) {
				$css .= '@media(max-width:640px){' . $stick . '}';
			}

			if ( isset( $v['layout'], $v['sticky_layout'] ) && in_array( $v['layout'], array( 'v4', 'v5' ), true ) && 'menu_only' === $v['sticky_layout'] ) {
				$css .= $h . '.is-shrunk .wp-block-site-title,' . $h . '.is-shrunk .wp-block-site-logo{display:none}';
			}
		}

		$pos = isset( $v['position'] ) ? (string) $v['position'] : 'top';

		if ( 'left' !== $pos && 'right' !== $pos ) {
			return $css;
		}

		$w = isset( $v['side_width'] ) && is_numeric( $v['side_width'] ) ? (string) (float) $v['side_width'] . 'px' : '280px';

		return $css . ':root{--weelloow-side-header:' . $w . '}@media(min-width:783px){header.wp-block-template-part{position:fixed;top:0;bottom:0;' . $pos . ':0;width:var(--weelloow-side-header);overflow-y:auto;z-index:99}.wp-site-blocks{padding-' . $pos . ':var(--weelloow-side-header)}header.wp-block-template-part .is-layout-flex{flex-direction:column;align-items:flex-start}}';
	},
	'body_class' => static function ( array $v ): array {
		$pos = isset( $v['position'] ) ? (string) $v['position'] : 'top';

		return 'left' === $pos || 'right' === $pos ? array( 'weelloow-header-side-' . $pos ) : array();
	},
	'hooks' => static function ( array $v ): void {
		register_nav_menu( 'weelloow-top', __( 'Secondary Top Menu', 'wee-core' ) );
		\WeeCore\Options\Parity\ThemeCore::header_slots( $v );
		\WeeCore\Options\Parity\PageSlider::boot( isset( $v['slider_pos'] ) ? (string) $v['slider_pos'] : 'below' );
	},
);
