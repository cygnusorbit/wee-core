<?php
/**
 * Options section extension (Avada parity layer): menu. menu-avada v2
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

$weeo_hb  = '<strong>IMPORTANT NOTE:</strong> For more flexibility and a modern, more performant setup, we recommend using the Theme Builder to create a custom Header Layout. <a href="' . esc_url( admin_url( 'admin.php?page=wee-theme-builder' ) ) . '" target="_blank" rel="noopener">visit this page.</a>';
$weeo_nav = '.wp-block-navigation';
$weeo_lnk = $weeo_nav . ' .wp-block-navigation-item__content';
$weeo_sub = $weeo_nav . ' .wp-block-navigation__submenu-container';
$weeo_sl  = $weeo_sub . ' .wp-block-navigation-item__content';
$weeo_mob = '.wp-block-navigation__responsive-container.is-menu-open';
$weeo_fly = 'body.weelloow-menu-flyout .wp-block-navigation__responsive-container.is-menu-open';
$weeo_top = '.weelloow-hdr-menu';

return array(
	'groups_add' => array(
	),
	'assign' => array(
	),
	'descs' => array(
		'nav_height' => __( 'Controls the menu height. In pixels.', 'wee-core' ),
		'highlight' => __( 'Controls the highlight style for main menu links and also affects the look of menu dropdowns. Arrow style cannot work with a transparent header background. Bar highlights will display vertically on side header layouts.', 'wee-core' ),
		'highlight_bg' => __( 'Controls the background color of main menu highlight.', 'wee-core' ),
		'arrow_size' => __( 'Controls the width and height of the main menu arrow. In pixels, ex: 23px, 12px.', 'wee-core' ),
		'highlight_border' => __( 'Controls the size of the menu highlight bar. In pixels.', 'wee-core' ),
		'nav_padding' => __( 'Controls the right padding for menu text (left on RTL). In pixels.', 'wee-core' ),
		'mobile_nav_padding' => __( 'Controls the right padding for menu text (left on RTL) when the normal desktop menu is used on mobile devices. In pixels.', 'wee-core' ),
		'sub_shadow' => __( 'Turn on to display a drop shadow on menu dropdowns.', 'wee-core' ),
		'drop_anim' => __( 'Controls the animation type for all sub-menus.', 'wee-core' ),
		'drop_top_border' => __( 'Controls top border size of dropdown menus and legacy mega menus. In pixels.', 'wee-core' ),
		'drop_width' => __( 'Controls the width of the dropdown. In pixels.', 'wee-core' ),
		'drop_pad' => __( 'Controls the top/bottom padding for dropdown menu items. In pixels.', 'wee-core' ),
		'drop_divider' => __( 'Turn on to display a divider line on dropdown menu items.', 'wee-core' ),
		'drop_indicator' => __( 'Turn on to display arrow indicators next to parent level menu items.', 'wee-core' ),
		'nav_search' => __( 'Turn on to display the search icon in the main menu.', 'wee-core' ),
		'nav_search_layout' => __( 'Controls the layout of the search bar in the main menu.', 'wee-core' ),
		'icon_circle' => __( 'Turn on to display a circle border on the cart and search icons.', 'wee-core' ),
		'highlight_radius' => __( 'Controls the border radius of all your menu highlight labels. Enter value including any valid CSS unit, ex: 2px.', 'wee-core' ),
		'sub_bg' => __( 'Controls the background color of the main menu dropdown.', 'wee-core' ),
		'sub_hover_bg' => __( 'Controls the background hover color of the main menu dropdown.', 'wee-core' ),
		'sub_divider' => __( 'Controls the color of the separators in the main menu dropdown.', 'wee-core' ),
		'menu_h45_bg' => __( 'Controls the background color of the main menu when using header 4 or 5.', 'wee-core' ),
		'menu_align' => __( 'Controls the main menu text alignment for top headers 4-5 and side headers.', 'wee-core' ),
		'hover' => __( 'Controls the color for main menu text hover and active states, highlight bar and dropdown border.', 'wee-core' ),
		'sub_text' => __( 'Controls the color for main menu dropdown text.', 'wee-core' ),
		'sub_font_size' => __( 'Controls the font size for main menu dropdown text. Enter value including any valid CSS unit, ex: 14px.', 'wee-core' ),
		'flyout_icon_size' => __( 'Controls the font size for the flyout menu icons. Enter value including any valid CSS unit, ex: 20px.', 'wee-core' ),
		'flyout_icon_pad' => __( 'Controls the right padding for flyout menu icons (left on RTL). In pixels.', 'wee-core' ),
		'flyout_icon_color' => __( 'Controls the color of the flyout menu icons.', 'wee-core' ),
		'flyout_icon_hover' => __( 'Controls the hover color of the flyout menu icons.', 'wee-core' ),
		'flyout_bg' => __( 'Controls the background color of the flyout menu.', 'wee-core' ),
		'flyout_dir' => __( 'Controls the direction the flyout menu starts from.', 'wee-core' ),
		'flyout_gap' => __( 'Controls the padding between flyout menu items. In pixels.', 'wee-core' ),
		'top_drop_width' => __( 'Controls the width of the secondary menu dropdown. In pixels.', 'wee-core' ),
		'top_divider' => __( 'Controls the divider color of the first level secondary menu.', 'wee-core' ),
		'top_sub_bg' => __( 'Controls the background color of the secondary menu dropdown.', 'wee-core' ),
		'top_sub_hover_bg' => __( 'Controls the background hover color of the secondary menu dropdown.', 'wee-core' ),
		'top_sub_sep' => __( 'Controls the color of the separators in the secondary menu dropdown.', 'wee-core' ),
		'snav_size' => __( 'Controls the font size for secondary menu text. Enter value including any valid CSS unit, ex: 12px.', 'wee-core' ),
		'top_line_height' => __( 'Controls the line height for secondary menu. Enter value including any valid CSS unit, ex: 48px.', 'wee-core' ),
		'snav_color' => __( 'Controls the color for secondary menu text.', 'wee-core' ),
		'snav_sub_color' => __( 'Controls the color for secondary menu dropdown text.', 'wee-core' ),
		'snav_sub_hover' => __( 'Controls the hover color for secondary menu dropdown text.', 'wee-core' ),
		'mob_design' => __( 'Controls the design of the mobile menu. Flyout design style only allows parent level menu items.', 'wee-core' ),
		'mob_icon_top' => __( 'Controls the top margin for the icons in the modern and flyout mobile menu design. In pixels.', 'wee-core' ),
		'mob_item_height' => __( 'Controls the height of each dropdown menu item. In pixels.', 'wee-core' ),
		'mob_slideout' => __( 'Turn on to allow dropdown sections to slide out when tapped.', 'wee-core' ),
		'mob_search' => __( 'Turn on to display the search icon/field in the mobile menu.', 'wee-core' ),
		'mob_indicator' => __( 'Turn on to display the mobile menu sub-menu indicator: "-".', 'wee-core' ),
		'mob_header_bg' => __( 'Controls the background color of the header on mobile devices.', 'wee-core' ),
		'mob_archive_header_bg' => __( 'Controls the background color of the archive page header on mobile devices.', 'wee-core' ),
		'nav_typo' => __( 'These settings control the typography for all main menu top-level items.', 'wee-core' ),
		'm_typo' => __( 'These settings control the typography for mobile menu.', 'wee-core' ),
		'm_bg' => __( 'Controls the background color of the mobile menu dropdown and classic mobile menu box.', 'wee-core' ),
		'm_hover_bg' => __( 'Controls the background hover color of the mobile menu dropdown.', 'wee-core' ),
		'm_divider' => __( 'Controls the border and divider colors of the mobile menu dropdown and classic mobile menu box.', 'wee-core' ),
		'burger_color' => __( 'Controls the color of the mobile menu toggle icon.', 'wee-core' ),
		'm_font_hover' => __( 'Controls the hover color of the mobile menu item. Also, used to highlight current mobile menu item.', 'wee-core' ),
		'm_align' => __( 'Controls the mobile menu text alignment.', 'wee-core' ),
		'mega_wrap' => __( 'Controls the max width of the legacy mega menu. On boxed side header layouts, "Viewport Width" will match "Site Width".', 'wee-core' ),
		'mega_width' => __( 'Controls the max width of the legacy mega menu. In pixels.', 'wee-core' ),
		'mega_interior' => __( 'For full width mega menus select if the interior menu content is contained to site width or 100% width.', 'wee-core' ),
		'mega_title_size' => __( 'Controls the font size for mega menu column titles. Enter value including any valid CSS unit, ex: 18px.', 'wee-core' ),
		'mega_item_pad' => __( 'Controls the top/bottom padding for mega menu dropdown items. In pixels.', 'wee-core' ),
		'mega_item_divider' => __( 'Turn on to display a divider between mega menu dropdown items.', 'wee-core' ),
		'icon_pos' => __( 'Controls the main menu icon position.', 'wee-core' ),
		'icon_size' => __( 'Controls the size of the top-level menu icons. In pixels.', 'wee-core' ),
		'icon_color' => __( 'Controls the color of the top-level main menu icons.', 'wee-core' ),
		'icon_hover' => __( 'Controls the hover color of the top-level main menu icons.', 'wee-core' ),
		'thumb_size' => __( 'Controls the width and height of the top-level mega menu thumbnails. Use "auto" for automatic resizing. Enter a value including any valid CSS unit, ex: 26px.', 'wee-core' ),
	),
	'deps' => array(
		'highlight_bg'     => array( 'highlight' => 'background' ),
		'arrow_size'       => array( 'highlight' => 'arrow' ),
		'highlight_border' => array( 'highlight' => 'bar|bottombar' ),
		'nav_search_layout' => array( 'nav_search' => '1' ),
		'mob_icon_top'     => array( 'mob_design' => 'modern|flyout' ),
		'mega_width'       => array( 'mega_wrap' => 'custom_width' ),
	),
	'field_order' => array(
		'note_main', 'nav_height', 'highlight', 'highlight_bg', 'arrow_size', 'highlight_border', 'nav_padding', 'mobile_nav_padding', 'sub_shadow', 'drop_anim', 'drop_top_border', 'drop_width', 'drop_pad', 'drop_divider', 'drop_indicator', 'nav_search', 'nav_search_layout', 'icon_circle', 'highlight_radius', 'sub_bg', 'sub_hover_bg', 'sub_divider', 'menu_h45_bg', 'nav_typo', 'font_family', 'font_size', 'weight', 'link_case', 'uppercase', 'letter_spacing', 'color', 'menu_align', 'hover', 'sub_text', 'sub_font_size',
		'note_flyout', 'flyout_icon_size', 'flyout_icon_pad', 'flyout_icon_color', 'flyout_icon_hover', 'flyout_bg', 'flyout_dir', 'flyout_gap',
		'note_secondary', 'top_drop_width', 'top_divider', 'top_sub_bg', 'top_sub_hover_bg', 'top_sub_sep', 'snav_size', 'top_line_height', 'snav_color', 'snav_sub_color', 'snav_sub_hover',
		'note_mobile', 'mob_design', 'mob_icon_top', 'mob_item_height', 'mob_slideout', 'mob_search', 'mob_indicator', 'mob_header_bg', 'mob_archive_header_bg', 'm_bg', 'm_hover_bg', 'm_divider', 'burger_color', 'm_typo', 'm_font', 'm_weight', 'm_size', 'm_lh', 'm_ls', 'm_case', 'm_text', 'm_font_hover', 'm_align',
		'note_mega', 'mega_wrap', 'mega_width', 'mega_interior', 'mega_title_size', 'mega_item_pad', 'mega_item_divider',
		'note_icons', 'icon_pos', 'icon_size', 'icon_color', 'icon_hover', 'thumb_size',
	),
	'fields_override' => array(
		'sub_shadow'    => F::t( __( 'Main Menu Drop Shadow', 'wee-core' ), 'main', false, $weeo_sub, 'box-shadow:0 8px 24px rgba(0,0,0,.12)' ),
		'sub_font_size' => F::d( __( 'Main Menu Dropdown Font Size', 'wee-core' ), 'main', $weeo_sub, 'font-size' ),
		'flyout_bg'     => F::c( __( 'Flyout Menu Background Color', 'wee-core' ), 'flyout', $weeo_fly, 'background-color' ),
		'flyout_pad'    => F::d( __( 'Flyout panel padding', 'wee-core' ), 'flyout', $weeo_fly . ' .wp-block-navigation__responsive-dialog', 'padding' ),
		'top_color'     => F::c( __( 'Top bar text colour', 'wee-core' ), 'secondary', '.weelloow-topbar', 'color', '#ffffff' ),
		'm_bg'          => F::c( __( 'Mobile Menu Background Color', 'wee-core' ), 'mobile', $weeo_mob, 'background-color' ),
		'mega_width'    => F::n( __( 'Legacy Mega Menu Max-Width', 'wee-core' ), 'mega', '', $weeo_nav . ' .weelloow-mega > .wp-block-navigation__submenu-container', 'max-width', 'px', array( 'min' => 0, 'max' => 4096, 'step' => 1 ) ),
		'icon_size'     => F::n( __( 'Main Menu Icon Size', 'wee-core' ), 'icons', '', $weeo_lnk . ' svg,' . $weeo_lnk . ' img', 'width', 'px', array( 'min' => 0, 'max' => 100, 'step' => 1 ) ),
		'icon_pos'      => F::choice( __( 'Main Menu Icon Position', 'wee-core' ), array( 'top' => __( 'Top', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ), 'bottom' => __( 'Bottom', 'wee-core' ), 'left' => __( 'Left', 'wee-core' ) ), 'left', array( 'group' => 'icons', 'sel' => $weeo_lnk, 'map' => array( 'top' => 'flex-direction:column', 'right' => 'flex-direction:row-reverse', 'bottom' => 'flex-direction:column-reverse' ) ) ),
	),
	'fields' => array(
		'note_main'          => F::note( $weeo_hb, 'main' ),
		'nav_typo'           => F::typo( __( 'Menus Typography', 'wee-core' ), 'main', array( 'family' => 'font_family', 'variant' => 'weight', 'size' => 'font_size', 'spacing' => 'letter_spacing', 'transform' => 'link_case', 'color' => 'color' ) ),
		'nav_height'         => F::n( __( 'Main Menu Height', 'wee-core' ), 'main', '', '', '', '', array( 'min' => 0, 'max' => 300, 'step' => 1 ) ),
		'highlight'          => F::choice( __( 'Main Menu Highlight Style', 'wee-core' ), array( 'bar' => __( 'Bar', 'wee-core' ), 'bottombar' => __( 'Bottombar', 'wee-core' ), 'arrow' => __( 'Arrow', 'wee-core' ), 'background' => __( 'Background', 'wee-core' ), 'textcolor' => __( 'Textcolor', 'wee-core' ) ), 'bar', array( 'group' => 'main' ) ),
		'highlight_bg'       => F::c( __( 'Main Menu Highlight Background Color', 'wee-core' ), 'main' ),
		'arrow_size'         => F::text( __( 'Main Menu Arrow Size', 'wee-core' ), '', array( 'group' => 'main' ) ),
		'highlight_border'   => F::n( __( 'Main Menu Highlight Bar Size', 'wee-core' ), 'main', '', '', '', '', array( 'min' => 0, 'max' => 40, 'step' => 1 ) ),
		'nav_padding'        => F::n( __( 'Main Menu Item Padding', 'wee-core' ), 'main', '', $weeo_lnk, 'padding-inline-end', 'px', array( 'min' => 0, 'max' => 200, 'step' => 1 ) ),
		'mobile_nav_padding' => F::n( __( 'Main Menu Item Padding On Mobile', 'wee-core' ), 'main', '', $weeo_lnk, 'padding-inline-end', 'px', array( 'min' => 0, 'max' => 200, 'step' => 1, 'media' => 'mobile' ) ),
		'drop_anim'          => F::choice( __( 'Main Menu Dropdown / Legacy Mega Menu Animation', 'wee-core' ), array( 'fade' => __( 'Fade', 'wee-core' ), 'slide' => __( 'Slide', 'wee-core' ) ), 'fade', array( 'group' => 'main' ) ),
		'drop_top_border'    => F::n( __( 'Main Menu Dropdown Top Border Size', 'wee-core' ), 'main', '', '', '', '', array( 'min' => 0, 'max' => 50, 'step' => 1 ) ),
		'drop_width'         => F::n( __( 'Main Menu Dropdown Width', 'wee-core' ), 'main', '', $weeo_sub, 'width', 'px', array( 'min' => 0, 'max' => 500, 'step' => 1 ) ),
		'drop_pad'           => F::n( __( 'Main Menu Dropdown Item Padding', 'wee-core' ), 'main', '', $weeo_sl, 'padding-block', 'px', array( 'min' => 0, 'max' => 50, 'step' => 1 ) ),
		'drop_divider'       => F::t( __( 'Main Menu Dropdown Divider', 'wee-core' ), 'main', false, $weeo_sub . ' .wp-block-navigation-item:not(:last-child)', 'border-bottom:1px solid rgba(128,128,128,.25)' ),
		'drop_indicator'     => F::choice( __( 'Main Menu Dropdown Indicator', 'wee-core' ), array( 'parent' => __( 'Parent', 'wee-core' ), 'parent_child' => __( 'Parent + Child', 'wee-core' ), 'none' => __( 'None', 'wee-core' ) ), 'parent', array( 'group' => 'main', 'sel' => $weeo_nav . ' .wp-block-navigation__submenu-icon', 'map' => array( 'none' => 'display:none' ) ) ),
		'nav_search'         => F::toggle( __( 'Main Menu Search Icon', 'wee-core' ), false, array( 'group' => 'main' ) ),
		'nav_search_layout'  => F::choice( __( 'Main Menu Search Layout', 'wee-core' ), array( 'dropdown' => __( 'Dropdown', 'wee-core' ), 'overlay' => __( 'Overlay', 'wee-core' ) ), 'dropdown', array( 'group' => 'main' ) ),
		'icon_circle'        => F::t( __( 'Main Menu Icon Circle Borders', 'wee-core' ), 'icons', false, $weeo_lnk . ' svg', 'border:1px solid currentColor;border-radius:50%;padding:4px;box-sizing:content-box', '', array( 'group' => 'main' ) ),
		'highlight_radius'   => F::d( __( 'Menu Highlight Label Radius', 'wee-core' ), 'main', '.weelloow-menu-label', 'border-radius' ),
		'menu_h45_bg'        => F::c( __( 'Main Menu Background Color For Header 4 & 5', 'wee-core' ), 'main' ),
		'link_size'          => F::d( __( 'Menu link font size', 'wee-core' ), 'main', $weeo_lnk, 'font-size' ),
		'link_weight'        => F::s( __( 'Menu link weight', 'wee-core' ), 'main', array( '' => __( 'Theme default', 'wee-core' ), '400' => '400', '500' => '500', '600' => '600', '700' => '700' ), '', $weeo_lnk, 'font-weight' ),
		'link_case'          => F::s( __( 'Menu link text case', 'wee-core' ), 'main', array( '' => __( 'Theme default', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'capitalize' => __( 'Capitalise', 'wee-core' ), 'none' => __( 'As typed', 'wee-core' ) ), '', $weeo_lnk, 'text-transform' ),
		'mega_divider'       => F::t( __( 'Divider between mega menu columns', 'wee-core' ), 'mega', false, $weeo_nav . ' .weelloow-mega>.wp-block-navigation__submenu-container>li+li', 'border-left:1px solid rgba(128,128,128,.25);padding-left:1rem' ),

		'note_flyout'        => F::note( '<strong>IMPORTANT NOTE:</strong> Flyout Menu Options are only available when using Header Layout #6 or the Mobile Flyout Menu design.', 'flyout' ),
		'flyout_icon_size'   => F::d( __( 'Flyout Menu Icon Font Size', 'wee-core' ), 'flyout', $weeo_fly . ' svg', 'width' ),
		'flyout_icon_pad'    => F::n( __( 'Flyout Menu Icon Padding', 'wee-core' ), 'flyout', '', $weeo_fly . ' svg', 'margin-inline-end', 'px', array( 'min' => 0, 'max' => 200, 'step' => 1 ) ),
		'flyout_icon_color'  => F::c( __( 'Flyout Menu Icon Color', 'wee-core' ), 'flyout', $weeo_fly . ' svg', 'fill' ),
		'flyout_icon_hover'  => F::c( __( 'Flyout Menu Icon Hover Color', 'wee-core' ), 'flyout', $weeo_fly . ' a:hover svg', 'fill' ),
		'flyout_dir'         => F::select( __( 'Flyout Menu Direction', 'wee-core' ), array( 'fade' => __( 'Fade', 'wee-core' ), 'left' => __( 'Left', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ), 'bottom' => __( 'Bottom', 'wee-core' ), 'top' => __( 'Top', 'wee-core' ) ), 'right', array( 'group' => 'flyout' ) ),
		'flyout_gap'         => F::n( __( 'Flyout Menu Item Padding', 'wee-core' ), 'flyout', '', $weeo_fly . ' .wp-block-navigation__container', 'gap', 'px', array( 'min' => 0, 'max' => 100, 'step' => 1 ) ),

		'note_secondary'     => F::note( '<strong>IMPORTANT NOTE:</strong> Secondary Top Menu Options are only available when using Header Layouts #2-5 with Navigation chosen for Header Content 1 or 2.', 'secondary' ),
		'top_drop_width'     => F::n( __( 'Secondary Menu Dropdown Width', 'wee-core' ), 'secondary', '', $weeo_top . ' .sub-menu', 'width', 'px', array( 'min' => 0, 'max' => 500, 'step' => 1 ) ),
		'top_divider'        => F::c( __( 'Secondary Menu Divider Color', 'wee-core' ), 'secondary' ),
		'top_sub_bg'         => F::c( __( 'Secondary Menu Dropdown Background Color', 'wee-core' ), 'secondary', $weeo_top . ' .sub-menu', 'background-color' ),
		'top_sub_hover_bg'   => F::c( __( 'Secondary Menu Dropdown Background Hover Color', 'wee-core' ), 'secondary', $weeo_top . ' .sub-menu a:hover', 'background-color' ),
		'top_sub_sep'        => F::c( __( 'Secondary Menu Dropdown Separator Color', 'wee-core' ), 'secondary' ),
		'snav_size'          => F::d( __( 'Secondary Menu Font Size', 'wee-core' ), 'secondary', $weeo_top . ' a', 'font-size' ),
		'top_line_height'    => F::d( __( 'Secondary Menu Line Height', 'wee-core' ), 'secondary', $weeo_top . ' a', 'line-height' ),
		'snav_color'         => F::c( __( 'Secondary Menu Font Color', 'wee-core' ), 'secondary', $weeo_top . ' a', 'color' ),
		'snav_sub_color'     => F::c( __( 'Secondary Menu Dropdown Font Color', 'wee-core' ), 'secondary', $weeo_top . ' .sub-menu a', 'color' ),
		'snav_sub_hover'     => F::c( __( 'Secondary Menu Dropdown Font Hover Color', 'wee-core' ), 'secondary', $weeo_top . ' .sub-menu a:hover', 'color' ),

		'note_mobile'        => F::note( '<strong>IMPORTANT NOTE:</strong> Mobile menus are only available when responsive mode is on. Set "Responsive Design" to ON in the Responsive section. With Header Layout #6 only a few of these options apply; the rest are on the Flyout Menu and Main Menu tabs.', 'mobile' ),
		'mob_design'         => F::choice( __( 'Mobile Menu Design Style', 'wee-core' ), array( 'classic' => __( 'Classic', 'wee-core' ), 'modern' => __( 'Modern', 'wee-core' ), 'flyout' => __( 'Flyout', 'wee-core' ) ), 'classic', array( 'group' => 'mobile', 'sel' => $weeo_mob, 'map' => array( 'modern' => 'text-align:center;font-size:1.25rem' ) ) ),
		'mob_icon_top'       => F::n( __( 'Mobile Menu Icons Top Margin', 'wee-core' ), 'mobile', '', '.wp-block-navigation__responsive-container-open', 'margin-top', 'px', array( 'min' => 0, 'max' => 200, 'step' => 1 ) ),
		'mob_item_height'    => F::n( __( 'Mobile Menu Dropdown Item Height', 'wee-core' ), 'mobile', '', $weeo_mob . ' .wp-block-navigation-item__content', 'min-height', 'px', array( 'min' => 0, 'max' => 200, 'step' => 1 ) ),
		'mob_slideout'       => F::toggle( __( 'Mobile Menu Dropdown Slide Outs', 'wee-core' ), false, array( 'group' => 'mobile' ) ),
		'mob_search'         => F::toggle( __( 'Display Mobile Menu Search Icon/Field', 'wee-core' ), false, array( 'group' => 'mobile' ) ),
		'mob_indicator'      => F::t( __( 'Mobile Menu Sub-Menu Indicator', 'wee-core' ), 'mobile', true, $weeo_mob . ' .wp-block-navigation__submenu-icon', '', 'display:none' ),
		'mob_header_bg'      => F::c( __( 'Mobile Header Background Color', 'wee-core' ), 'mobile', 'header.wp-block-template-part', 'background-color', '', array( 'media' => 'mobile' ) ),
		'mob_archive_header_bg' => F::c( __( 'Mobile Archive Header Background Color', 'wee-core' ), 'mobile', 'body.archive header.wp-block-template-part', 'background-color', '', array( 'media' => 'mobile' ) ),
		'm_hover_bg'         => F::c( __( 'Mobile Menu Background Hover Color', 'wee-core' ), 'mobile', $weeo_mob . ' .wp-block-navigation-item__content:hover', 'background-color' ),
		'm_font_hover'       => F::c( __( 'Mobile Menu Hover Color', 'wee-core' ), 'mobile', $weeo_mob . ' a:hover,' . $weeo_mob . ' .current-menu-item>a', 'color' ),
		'm_typo'             => F::typo( __( 'Mobile Menu Typography', 'wee-core' ), 'mobile', array( 'family' => 'm_font', 'variant' => 'm_weight', 'size' => 'm_size', 'line_height' => 'm_lh', 'spacing' => 'm_ls', 'transform' => 'm_case', 'color' => 'm_text' ) ),
		'm_font'             => F::f( __( 'Mobile Menu Font Family', 'wee-core' ), 'mobile', $weeo_mob . ' a' ),
		'm_lh'               => F::d( __( 'Mobile Menu Line Height', 'wee-core' ), 'mobile', $weeo_mob . ' a', 'line-height' ),
		'm_ls'               => F::d( __( 'Mobile Menu Letter Spacing', 'wee-core' ), 'mobile', $weeo_mob . ' a', 'letter-spacing' ),
		'm_case'             => F::s( __( 'Mobile Menu Text Transform', 'wee-core' ), 'mobile', array( '' => __( 'None', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'lowercase' => __( 'Lowercase', 'wee-core' ), 'capitalize' => __( 'Capitalize', 'wee-core' ) ), '', $weeo_mob . ' a', 'text-transform' ),
		'mob_item_pad'       => F::d( __( 'Mobile menu item top and bottom padding', 'wee-core' ), 'mobile', $weeo_mob . ' .wp-block-navigation-item__content', 'padding-block' ),

		'note_mega'          => F::note( '<strong>IMPORTANT NOTE:</strong> For more flexibility and a modern, more performant Mega Menu setup, we recommend using the Theme Builder to create a mega menu. The options below style the legacy mega menu (add the CSS class <code>weelloow-mega</code> to a menu item).', 'mega' ),
		'mega_wrap'          => F::choice( __( 'Legacy Mega Menu Wrapper Max Width', 'wee-core' ), array( 'site_width' => __( 'Site Width', 'wee-core' ), 'viewport_width' => __( 'Viewport Width', 'wee-core' ), 'custom_width' => __( 'Custom Width', 'wee-core' ) ), 'site_width', array( 'group' => 'mega' ) ),
		'mega_interior'      => F::choice( __( 'Legacy Mega Menu Interior Content Width', 'wee-core' ), array( 'site_width' => __( 'Site Width', 'wee-core' ), 'viewport_width' => __( 'Viewport Width', 'wee-core' ) ), 'viewport_width', array( 'group' => 'mega' ) ),
		'mega_title_size'    => F::d( __( 'Legacy Mega Menu Column Title Size', 'wee-core' ), 'mega', $weeo_nav . ' .weelloow-mega>.wp-block-navigation__submenu-container>li>a', 'font-size' ),
		'mega_item_pad'      => F::n( __( 'Legacy Mega Menu Dropdown Item Padding', 'wee-core' ), 'mega', '', $weeo_nav . ' .weelloow-mega .wp-block-navigation-item__content', 'padding-block', 'px', array( 'min' => 0, 'max' => 50, 'step' => 1 ) ),
		'mega_item_divider'  => F::t( __( 'Legacy Mega Menu Item Divider', 'wee-core' ), 'mega', false, $weeo_nav . ' .weelloow-mega .wp-block-navigation-item:not(:last-child)', 'border-bottom:1px solid rgba(128,128,128,.25)' ),

		'note_icons'         => F::note( '<strong>IMPORTANT NOTE:</strong> Icons are available for both the main and dropdown menus. However, the options below only apply to the main menu. Dropdown menu icons follow the dropdown font size and color.', 'icons' ),
		'thumb_size'         => F::text( __( 'Mega Menu Thumbnail Size', 'wee-core' ), '', array( 'group' => 'icons' ) ),
	),
	'css' => static function ( array $v ): string {
		$nav = '.wp-block-navigation';
		$lnk = $nav . ' .wp-block-navigation-item__content';
		$sub = $nav . ' .wp-block-navigation__submenu-container';
		$mob = '.wp-block-navigation__responsive-container.is-menu-open';
		$fly = 'body.weelloow-menu-flyout ' . $mob;
		$css = '';
		$get = static function ( string $k ) use ( $v ): string {
			return isset( $v[ $k ] ) ? trim( (string) $v[ $k ] ) : '';
		};
		$px  = static function ( string $x ): string {
			return is_numeric( $x ) ? $x . 'px' : $x;
		};
		$acc = '' !== $get( 'hover' ) ? $get( 'hover' ) : 'currentColor';

		if ( '' !== $get( 'nav_height' ) ) {
			$css .= $lnk . '{display:inline-flex;align-items:center;min-height:' . $px( $get( 'nav_height' ) ) . '}';
		}

		$bw  = '' !== $get( 'highlight_border' ) ? $px( $get( 'highlight_border' ) ) : '3px';
		$cur = $nav . ' .current-menu-item>.wp-block-navigation-item__content,' . $lnk . ':hover';

		switch ( $get( 'highlight' ) ) {
			case 'bar':
				if ( '' !== $get( 'highlight_border' ) ) {
					$css .= $cur . '{box-shadow:inset 0 ' . $bw . ' 0 ' . $acc . '}';
				}
				break;
			case 'bottombar':
				$css .= $cur . '{box-shadow:inset 0 -' . $bw . ' 0 ' . $acc . '}';
				break;
			case 'arrow':
				$ar   = '' !== $get( 'arrow_size' ) ? $get( 'arrow_size' ) : '12px';
				$css .= $nav . ' .current-menu-item>.wp-block-navigation-item__content{position:relative}' . $nav . ' .current-menu-item>.wp-block-navigation-item__content::after{content:"";position:absolute;left:50%;bottom:-1px;width:' . $ar . ';height:' . $ar . ';background:' . $acc . ';transform:translateX(-50%) rotate(45deg) scale(.5)}';
				break;
			case 'background':
				$bg   = '' !== $get( 'highlight_bg' ) ? $get( 'highlight_bg' ) : 'rgba(0,0,0,.07)';
				$css .= $cur . '{background:' . $bg . '}';
				break;
			case 'textcolor':
				$css .= $cur . '{color:' . $acc . '}';
				break;
		}

		if ( '' !== $get( 'drop_top_border' ) ) {
			$css .= $sub . '{border-top:' . $px( $get( 'drop_top_border' ) ) . ' solid ' . $acc . '}';
		}

		if ( '' !== $get( 'menu_h45_bg' ) && class_exists( '\\WeeCore\\Options\\Store' ) && in_array( \WeeCore\Options\Store::get( 'header', 'layout' ), array( 'v4', 'v5' ), true ) ) {
			$css .= $nav . '{background:' . $get( 'menu_h45_bg' ) . '}';
		}

		switch ( $get( 'drop_anim' ) ) {
			case 'fade':
				$css .= $sub . '{transition:opacity .25s ease,visibility .25s ease}';
				break;
			case 'slide':
				$css .= $sub . '{transform:translateY(10px);transition:opacity .25s ease,transform .25s ease,visibility .25s ease}' . $nav . ' .has-child:hover>.wp-block-navigation__submenu-container,' . $nav . ' .has-child:focus-within>.wp-block-navigation__submenu-container{transform:none}';
				break;
		}

		if ( '1' === $get( 'mob_slideout' ) ) {
			$css .= $mob . ' .wp-block-navigation__submenu-container{padding-left:1rem;border-left:2px solid currentColor}';
		}

		switch ( $get( 'flyout_dir' ) ) {
			case 'left':
				$css .= $fly . '{inset:0 auto 0 0;right:auto;left:0}';
				break;
			case 'top':
				$css .= $fly . '{inset:0 0 auto 0;width:100%!important;height:auto}';
				break;
			case 'bottom':
				$css .= $fly . '{inset:auto 0 0 0;width:100%!important;height:auto}';
				break;
			case 'fade':
				$css .= $fly . '{inset:0;width:100%!important;animation:weelloow-fade .25s ease}@keyframes weelloow-fade{from{opacity:0}to{opacity:1}}';
				break;
		}

		$top = '.weelloow-hdr-menu';

		if ( '' !== $get( 'top_divider' ) ) {
			$css .= $top . '>li+li{border-left:1px solid ' . $get( 'top_divider' ) . ';padding-left:16px}';
		}

		if ( '' !== $get( 'top_sub_sep' ) ) {
			$css .= $top . ' .sub-menu li{border-bottom:1px solid ' . $get( 'top_sub_sep' ) . '}';
		}

		$wrap = $nav . ' .weelloow-mega>.wp-block-navigation__submenu-container';

		if ( 'viewport_width' === $get( 'mega_wrap' ) ) {
			$css .= $wrap . '{width:100vw;max-width:100vw}';
		}

		if ( 'site_width' === $get( 'mega_interior' ) ) {
			$css .= $wrap . '{padding-inline:max(24px,calc((100% - var(--wp--style--global--wide-size,1200px))/2))}';
		}

		if ( '' !== $get( 'thumb_size' ) ) {
			$css .= $nav . ' img.weelloow-menu-thumb{width:' . $get( 'thumb_size' ) . ';height:' . $get( 'thumb_size' ) . '}';
		}

		return $css;
	},
	'body_class' => static function ( array $v ): array {
		return isset( $v['mob_design'] ) && 'flyout' === $v['mob_design'] ? array( 'weelloow-menu-flyout' ) : array();
	},
	'hooks' => static function ( array $v ): void {
		\WeeCore\Options\Parity\ThemeCore::nav_search( $v );
	},
);
