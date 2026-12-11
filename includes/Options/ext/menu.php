<?php
/**
 * Options section extension: menu.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Features;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'main' => __( 'Main Menu', 'wee-core' ),
		'flyout' => __( 'Flyout Menu', 'wee-core' ),
		'secondary' => __( 'Secondary Top Menu', 'wee-core' ),
		'mobile' => __( 'Mobile Menu', 'wee-core' ),
		'mega' => __( 'Legacy Mega Menu', 'wee-core' ),
		'icons' => __( 'Main Menu Icons', 'wee-core' ),
	),
	'assign' => array(
		'font_size' => 'main',
		'weight' => 'main',
		'uppercase' => 'main',
		'gap' => 'main',
		'color' => 'main',
		'hover' => 'main',
		'active' => 'main',
		'underline_hover' => 'main',
		'hide_arrows' => 'main',
		'sub_bg' => 'main',
		'sub_text' => 'main',
		'sub_border' => 'main',
	),
	'fields' => array(
		'font_family' => F::f( __( 'Link font', 'wee-core' ), 'main', '.wp-block-navigation .wp-block-navigation-item__content' ),
		'letter_spacing' => F::d( __( 'Letter spacing', 'wee-core' ), 'main', '.wp-block-navigation .wp-block-navigation-item__content', 'letter-spacing' ),
		'link_pad' => F::d( __( 'Link padding', 'wee-core' ), 'main', '.wp-block-navigation .wp-block-navigation-item__content', 'padding' ),
		'link_radius' => F::d( __( 'Link corner radius', 'wee-core' ), 'main', '.wp-block-navigation .wp-block-navigation-item__content', 'border-radius' ),
		'hover_bg' => F::c( __( 'Link hover background', 'wee-core' ), 'main', '.wp-block-navigation .wp-block-navigation-item__content:hover', 'background' ),
		'active_bg' => F::c( __( 'Current page background', 'wee-core' ), 'main', '.wp-block-navigation .current-menu-item>.wp-block-navigation-item__content', 'background' ),
		'transition' => F::n( __( 'Hover transition (ms)', 'wee-core' ), 'main', '', '.wp-block-navigation .wp-block-navigation-item__content', 'transition-duration', 'ms', array( 'min' => 0, 'max' => 2000, 'step' => 50 ) ),
		'menu_align' => F::s( __( 'Main Menu Text Align', 'wee-core' ), 'main', array( '' => __( 'Theme default', 'wee-core' ), 'flex-start' => __( 'Left', 'wee-core' ), 'center' => __( 'Centre', 'wee-core' ), 'flex-end' => __( 'Right', 'wee-core' ) ), '', '.wp-block-navigation__container', 'justify-content' ),
		'menu_text_hover_underline_color' => F::c( __( 'Underline colour', 'wee-core' ), 'main', '.wp-block-navigation .wp-block-navigation-item__content:hover', 'text-decoration-color' ),
		'sub_width' => F::d( __( 'Sub-menu minimum width', 'wee-core' ), 'main', '.wp-block-navigation .wp-block-navigation__submenu-container', 'min-width' ),
		'sub_radius' => F::d( __( 'Sub-menu corner radius', 'wee-core' ), 'main', '.wp-block-navigation .wp-block-navigation__submenu-container', 'border-radius' ),
		'sub_shadow' => F::t( __( 'Sub-menu shadow', 'wee-core' ), 'main', false, '.wp-block-navigation .wp-block-navigation__submenu-container', 'box-shadow:0 8px 24px rgba(0,0,0,.12)' ),
		'sub_pad' => F::d( __( 'Sub-menu link padding', 'wee-core' ), 'main', '.wp-block-navigation .wp-block-navigation__submenu-container .wp-block-navigation-item__content', 'padding' ),
		'sub_hover_bg' => F::c( __( 'Main Menu Dropdown Background Hover Color', 'wee-core' ), 'main', '.wp-block-navigation .wp-block-navigation__submenu-container .wp-block-navigation-item__content:hover', 'background' ),
		'sub_hover_text' => F::c( __( 'Sub-menu link hover colour', 'wee-core' ), 'main', '.wp-block-navigation .wp-block-navigation__submenu-container .wp-block-navigation-item__content:hover', 'color' ),
		'sub_font_size' => F::d( __( 'Sub-menu font size', 'wee-core' ), 'main', '.wp-block-navigation .wp-block-navigation__submenu-container', 'font-size' ),
		'sub_divider' => F::c( __( 'Main Menu Dropdown Separator Color', 'wee-core' ), 'main', '.wp-block-navigation .wp-block-navigation__submenu-container .wp-block-navigation-item', 'border-bottom-color' ),
		'arrow_color' => F::c( __( 'Sub-menu arrow colour', 'wee-core' ), 'main', '.wp-block-navigation .wp-block-navigation__submenu-icon svg', 'stroke' ),
		'items_stretch' => F::t( __( 'Spread links across the full width', 'wee-core' ), 'main', false, '.wp-block-navigation__container', 'width:100%;justify-content:space-between' ),
		'menu_hide_desktop' => F::t( __( 'Hide the menu on desktops', 'wee-core' ), 'main', false, '.wp-block-navigation:not(.is-menu-open) .wp-block-navigation__container', 'display:none', '', array( 'desc' => __( 'Useful with a flyout-only design.', 'wee-core' ) ) ),
		'flyout_on' => F::tb( __( 'Open the mobile menu as a side flyout', 'wee-core' ), 'flyout', 'weelloow-menu-flyout', false, array( 'desc' => __( 'Slides in from the right instead of covering the screen.', 'wee-core' ) ) ),
		'flyout_width' => F::d( __( 'Flyout width', 'wee-core' ), 'flyout', 'body.weelloow-menu-flyout .wp-block-navigation__responsive-container.is-menu-open', 'width', '360px' ),
		'flyout_bg' => F::c( __( 'Flyout background', 'wee-core' ), 'flyout', 'body.weelloow-menu-flyout .wp-block-navigation__responsive-container.is-menu-open', 'background-color' ),
		'flyout_text' => F::c( __( 'Flyout text colour', 'wee-core' ), 'flyout', 'body.weelloow-menu-flyout .wp-block-navigation__responsive-container.is-menu-open', 'color' ),
		'flyout_pad' => F::d( __( 'Flyout Menu Item Padding', 'wee-core' ), 'flyout', 'body.weelloow-menu-flyout .wp-block-navigation__responsive-container.is-menu-open .wp-block-navigation__responsive-dialog', 'padding' ),
		'flyout_font_size' => F::d( __( 'Flyout link size', 'wee-core' ), 'flyout', 'body.weelloow-menu-flyout .wp-block-navigation__responsive-container.is-menu-open a', 'font-size' ),
		'flyout_shadow' => F::t( __( 'Flyout shadow', 'wee-core' ), 'flyout', true, 'body.weelloow-menu-flyout .wp-block-navigation__responsive-container.is-menu-open', 'box-shadow:-8px 0 32px rgba(0,0,0,.18)' ),
		'top_on' => F::t( __( 'Show the top bar above the header', 'wee-core' ), 'secondary', false ),
		'top_left' => F::text( __( 'Left text', 'wee-core' ), '', array( 'group' => 'secondary' ) ),
		'top_right' => F::text( __( 'Right text', 'wee-core' ), '', array( 'group' => 'secondary' ) ),
		'top_bg' => F::c( __( 'Background colour', 'wee-core' ), 'secondary', '.weelloow-topbar', 'background', '#111827' ),
		'top_color' => F::c( __( 'Secondary Menu Font Color', 'wee-core' ), 'secondary', '.weelloow-topbar', 'color', '#ffffff' ),
		'top_link' => F::c( __( 'Link colour', 'wee-core' ), 'secondary', '.weelloow-topbar a', 'color' ),
		'top_size' => F::d( __( 'Font size', 'wee-core' ), 'secondary', '.weelloow-topbar', 'font-size', '13px' ),
		'top_pad' => F::d( __( 'Top and bottom padding', 'wee-core' ), 'secondary', '.weelloow-topbar', 'padding-block', '6px' ),
		'top_border' => F::c( __( 'Bottom border colour', 'wee-core' ), 'secondary', '.weelloow-topbar', 'border-bottom-color' ),
		'top_hide_mobile' => F::t( __( 'Hide on phones', 'wee-core' ), 'secondary', true, '.weelloow-topbar', 'display:none', '', array( 'media' => 'mobile' ) ),
		'm_bg' => F::c( __( 'Menu background', 'wee-core' ), 'mobile', '.wp-block-navigation__responsive-container.is-menu-open', 'background-color' ),
		'm_text' => F::c( __( 'Link colour', 'wee-core' ), 'mobile', '.wp-block-navigation__responsive-container.is-menu-open a', 'color' ),
		'm_size' => F::d( __( 'Link size', 'wee-core' ), 'mobile', '.wp-block-navigation__responsive-container.is-menu-open a', 'font-size' ),
		'm_weight' => F::s( __( 'Link weight', 'wee-core' ), 'mobile', array( '' => __( 'Theme default', 'wee-core' ), '400' => __( '400', 'wee-core' ), '500' => __( '500', 'wee-core' ), '600' => __( '600', 'wee-core' ), '700' => __( '700', 'wee-core' ) ), '', '.wp-block-navigation__responsive-container.is-menu-open a', 'font-weight' ),
		'm_upper' => F::t( __( 'Uppercase links', 'wee-core' ), 'mobile', false, '.wp-block-navigation__responsive-container.is-menu-open a', 'text-transform:uppercase' ),
		'm_gap' => F::d( __( 'Space between links', 'wee-core' ), 'mobile', '.wp-block-navigation__responsive-container.is-menu-open .wp-block-navigation__container', 'gap' ),
		'm_align' => F::s( __( 'Mobile Menu Text Align', 'wee-core' ), 'mobile', array( '' => __( 'Theme default', 'wee-core' ), 'left' => __( 'Left', 'wee-core' ), 'center' => __( 'Centre', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ) ), '', '.wp-block-navigation__responsive-container.is-menu-open .wp-block-navigation__container', 'text-align' ),
		'm_pad' => F::d( __( 'Menu padding', 'wee-core' ), 'mobile', '.wp-block-navigation__responsive-container.is-menu-open .wp-block-navigation__responsive-dialog', 'padding' ),
		'm_divider' => F::c( __( 'Mobile Menu Border Color', 'wee-core' ), 'mobile', '.wp-block-navigation__responsive-container.is-menu-open .wp-block-navigation-item', 'border-bottom-color' ),
		'm_sub_indent' => F::d( __( 'Sub-menu indent', 'wee-core' ), 'mobile', '.wp-block-navigation__responsive-container.is-menu-open .wp-block-navigation__submenu-container', 'padding-left' ),
		'burger_color' => F::c( __( 'Mobile Menu Toggle Color', 'wee-core' ), 'mobile', '.wp-block-navigation__responsive-container-open', 'color' ),
		'burger_bg' => F::c( __( 'Menu button background', 'wee-core' ), 'mobile', '.wp-block-navigation__responsive-container-open', 'background' ),
		'burger_size' => F::d( __( 'Menu button size', 'wee-core' ), 'mobile', '.wp-block-navigation__responsive-container-open svg', 'width' ),
		'close_color' => F::c( __( 'Close button colour', 'wee-core' ), 'mobile', '.wp-block-navigation__responsive-container-close', 'color' ),
		'm_sub_bg' => F::c( __( 'Sub-menu background', 'wee-core' ), 'mobile', '.wp-block-navigation__responsive-container.is-menu-open .wp-block-navigation__submenu-container', 'background' ),
		'mega_width' => F::d( __( 'Legacy Mega Menu Wrapper Max Width', 'wee-core' ), 'mega', '.wp-block-navigation .weelloow-mega > .wp-block-navigation__submenu-container', 'min-width', '', array( 'desc' => __( 'Add the CSS class weelloow-mega to a menu item in the editor to turn its sub-menu into a wide panel.', 'wee-core' ) ) ),
		'mega_bg' => F::c( __( 'Mega panel background', 'wee-core' ), 'mega', '.wp-block-navigation .weelloow-mega > .wp-block-navigation__submenu-container', 'background' ),
		'mega_pad' => F::d( __( 'Mega panel padding', 'wee-core' ), 'mega', '.wp-block-navigation .weelloow-mega > .wp-block-navigation__submenu-container', 'padding' ),
		'mega_cols' => F::n( __( 'Mega panel columns', 'wee-core' ), 'mega', '', '.wp-block-navigation .weelloow-mega > .wp-block-navigation__submenu-container', 'column-count', '', array( 'min' => 1, 'max' => 6 ) ),
		'mega_border' => F::c( __( 'Mega panel border colour', 'wee-core' ), 'mega', '.wp-block-navigation .weelloow-mega > .wp-block-navigation__submenu-container', 'border-color' ),
		'mega_shadow' => F::t( __( 'Mega panel shadow', 'wee-core' ), 'mega', false, '.wp-block-navigation .weelloow-mega > .wp-block-navigation__submenu-container', 'box-shadow:0 12px 32px rgba(0,0,0,.14)' ),
		'icon_size' => F::d( __( 'Icon size', 'wee-core' ), 'icons', '.wp-block-navigation .wp-block-navigation-item__content svg,.wp-block-navigation .wp-block-navigation-item__content img', 'width' ),
		'icon_color' => F::c( __( 'Main Menu Icon Color', 'wee-core' ), 'icons', '.wp-block-navigation .wp-block-navigation-item__content svg', 'fill' ),
		'icon_hover' => F::c( __( 'Main Menu Icon Hover Color', 'wee-core' ), 'icons', '.wp-block-navigation .wp-block-navigation-item__content:hover svg', 'fill' ),
		'icon_gap' => F::d( __( 'Gap between icon and text', 'wee-core' ), 'icons', '.wp-block-navigation .wp-block-navigation-item__content', 'gap' ),
		'icon_pos' => F::s( __( 'Icon position', 'wee-core' ), 'icons', array( '' => __( 'Before the text', 'wee-core' ), 'row-reverse' => __( 'After the text', 'wee-core' ), 'column' => __( 'Above the text', 'wee-core' ) ), '', '.wp-block-navigation .wp-block-navigation-item__content', 'flex-direction' ),
	),
	'hooks'  => static function ( array $v ): void {
		if ( '1' !== $v['top_on'] ) {
			return;
		}

		Features::inject(
			'header',
			'before',
			static function () use ( $v ): string {
				$left  = '' !== trim( $v['top_left'] ) ? '<span class="weelloow-topbar__left">' . esc_html( $v['top_left'] ) . '</span>' : '';
				$right = '' !== trim( $v['top_right'] ) ? '<span class="weelloow-topbar__right">' . esc_html( $v['top_right'] ) . '</span>' : '';

				return '<div class="weelloow-topbar"><div class="weelloow-topbar__inner">' . $left . $right . '</div></div>';
			}
		);
	},
	'css'    => static function ( array $v ): string {
		return '1' === $v['top_on'] ? '.weelloow-topbar__inner{display:flex;justify-content:space-between;gap:16px;max-width:var(--wp--style--global--wide-size,1200px);margin:0 auto;padding-inline:24px}' : '';
	},
);
