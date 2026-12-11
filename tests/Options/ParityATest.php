<?php
/**
 * Avada parity, phase A: header, menu, logo, breadcrumbs, title bar, footer, responsive.
 *
 * @package WeeCore
 */

use WeeCore\Options\Chrome;
use WeeCore\Options\Features;
use WeeCore\Options\Output;
use WeeCore\Options\Parity\ThemeCore;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class ParityATest extends WP_UnitTestCase {

	public function tear_down(): void {
		Store::reset_all();
		Registry::flush();
		Features::reset();
		Chrome::reset();

		parent::tear_down();
	}

	/** @param array<string,array<string,string>> $values Section values. */
	private function boot( array $values ): string {
		Store::save_all( $values );
		Registry::flush();
		Features::reset();
		Chrome::reset();
		Features::run();

		return Output::css();
	}

	private function header( string $inner = '' ): string {
		return Features::render_block( '<header class="wp-block-template-part">' . $inner . '</header>', array( 'blockName' => 'core/template-part', 'attrs' => array( 'slug' => 'header', 'theme' => get_stylesheet() ) ) );
	}

	public function test_avada_layer_files_load_and_add_fields(): void {
		$sections = Registry::sections();

		foreach ( array( 'responsive' => 'break_grid', 'header' => 'slot_left', 'menu' => 'nav_height', 'logo' => 'custom_link', 'breadcrumbs' => 'show_cats', 'titlebar' => 'bar_extra', 'footer' => 'effect', 'background' => 'pattern', 'typography' => 'h4_color', 'layout' => 'hundredp_padding' ) as $sid => $fid ) {
			$this->assertArrayHasKey( $fid, $sections[ $sid ]['fields'], "$sid.$fid missing" );
		}
	}

	public function test_responsive_breakpoints_and_fluid_text(): void {
		$css = $this->boot( array( 'responsive' => array( 'break_grid' => '900', 'break_header' => '1100', 'break_content' => '700', 'break_sidebar' => '800', 'small_max' => '500', 'medium_max' => '900', 'fluid_sens' => '0.5', 'fluid_min' => '0.8' ) ) );

		$this->assertStringContainsString( '@media(max-width:900px){.wp-block-post-template.is-layout-grid', $css );
		$this->assertStringContainsString( '@media(min-width:601px) and (max-width:1100px)', $css );
		$this->assertStringContainsString( '@media(max-width:700px){.wp-block-columns', $css );
		$this->assertStringContainsString( '@media(max-width:800px){.weelloow-sidebar', $css );
		$this->assertStringContainsString( '@media(max-width:500px){.weelloow-hide-small', $css );
		$this->assertStringContainsString( '@media(min-width:501px) and (max-width:900px){.weelloow-hide-medium', $css );
		$this->assertStringContainsString( '@media(min-width:901px){.weelloow-hide-large', $css );
		$this->assertStringContainsString( 'html{font-size:clamp(12.8px', $css );
	}

	public function test_zoom_off_registers_the_viewport_rewrite(): void {
		$before = has_action( 'template_redirect' );
		$this->boot( array( 'responsive' => array( 'zoom' => '1' ) ) );
		$this->assertSame( $before, has_action( 'template_redirect' ), 'zoom on adds nothing' );

		$this->boot( array( 'responsive' => array( 'zoom' => '0' ) ) );
		$this->assertNotSame( false, has_action( 'template_redirect' ) );
		remove_all_actions( 'template_redirect' );
	}

	public function test_side_header_writes_css_and_body_class(): void {
		$css = $this->boot( array( 'header' => array( 'position' => 'left', 'side_width' => '300' ) ) );

		$this->assertStringContainsString( '--weelloow-side-header:300px', $css );
		$this->assertStringContainsString( 'padding-left:var(--weelloow-side-header)', $css );
		$this->assertContains( 'weelloow-header-side-left', Output::body_class( array() ) );

		$css = $this->boot( array( 'header' => array( 'position' => 'top' ) ) );
		$this->assertStringNotContainsString( '--weelloow-side-header', $css );
	}

	public function test_header_slots_render_contact_tagline_banner(): void {
		// Avada: content 1 / 2 are the top bar, content 3 (tagline, search, banner) sits beside the logo.
		$this->boot( array( 'header' => array( 'layout' => 'v4', 'slot_left' => 'contact_info', 'slot_right' => 'leave_empty', 'slot_below' => 'tagline_and_search', 'phone' => '+1 555 0100', 'email' => 'hi@example.com', 'tagline' => 'Built to last' ) ) );
		$html = $this->header();

		$this->assertStringContainsString( 'href="tel:+15550100"', $html );
		$this->assertStringContainsString( 'weelloow-hdr-email', $html );
		$this->assertStringContainsString( 'Built to last', $html );
		$this->assertStringContainsString( 'weelloow-search-form', $html );

		$this->boot( array( 'header' => array( 'layout' => 'v4', 'slot_left' => 'contact_info', 'slot_below' => 'banner', 'phone' => '+1 555 0100', 'banner' => '<b>Sale</b><script>x()</script>' ) ) );
		$html = $this->header();

		$this->assertStringContainsString( '<b>Sale</b>', $html );
		$this->assertStringNotContainsString( '<script>', $html );
		$this->assertLessThan( strpos( $html, '</header>' ), strpos( $html, 'weelloow-hdr-slots' ), 'slots sit inside the header' );
	}

	public function test_empty_slots_add_nothing(): void {
		$this->boot( array( 'header' => array( 'layout' => 'v4', 'slot_left' => 'leave_empty', 'slot_right' => 'leave_empty', 'slot_below' => 'none' ) ) );

		$this->assertStringNotContainsString( 'weelloow-hdr-slot', $this->header() );
	}

	public function test_menu_search_and_mobile_search_markup(): void {
		$this->boot( array( 'menu' => array( 'nav_search' => '1', 'mob_search' => '1', 'nav_search_layout' => 'dropdown' ) ) );
		$html = $this->header( '<nav class="wp-block-navigation"><ul></ul></nav>' );

		$this->assertStringContainsString( 'weelloow-nav-search--drop', $html );
		$this->assertStringContainsString( 'weelloow-mobile-search', $html );
		$this->assertLessThan( strpos( $html, '<nav' ), strpos( $html, 'weelloow-mobile-search' ), 'the phone search sits above the menu' );

		$this->boot( array( 'menu' => array( 'nav_search' => '1', 'nav_search_layout' => 'overlay' ) ) );
		$this->assertStringContainsString( 'weelloow-nav-search--inline', $this->header( '<nav class="wp-block-navigation"></nav>' ) );
	}

	public function test_menu_dropdown_animation_and_height(): void {
		$css = $this->boot( array( 'menu' => array( 'nav_height' => '64', 'drop_anim' => 'slide', 'mob_slideout' => '1', 'highlight' => 'bottombar' ) ) );

		$this->assertStringContainsString( 'min-height:64px', $css );
		$this->assertStringContainsString( 'translateY(10px)', $css );
		$this->assertStringContainsString( 'border-left:2px solid currentColor', $css );
		$this->assertStringContainsString( 'box-shadow:inset 0 -3px 0 currentColor', $css );
	}

	public function test_logo_custom_link_rewrites_both_logo_markups(): void {
		$ours = '<a class="weelloow-logo" href="http://example.org/" rel="home"><img src="l.png"></a>';
		$core = '<a href="http://example.org/" class="custom-logo-link" rel="home"><img src="l.png"></a>';

		$this->assertStringContainsString( 'href="https://shop.example.com/start"', ThemeCore::set_logo_link( $ours, 'https://shop.example.com/start' ) );
		$this->assertStringContainsString( 'href="https://shop.example.com/start"', ThemeCore::set_logo_link( $core, 'https://shop.example.com/start' ) );
		$this->assertSame( $ours, ThemeCore::set_logo_link( $ours, '' ) );
	}

	public function test_footer_effects_and_widgets_toggle(): void {
		$css = $this->boot( array( 'footer' => array( 'effect' => 'footer_parallax_effect', 'widgets_on' => '0' ) ) );

		$this->assertStringContainsString( 'position:sticky;bottom:0;z-index:0', $css );
		$this->assertStringContainsString( 'footer.wp-block-template-part .wp-block-columns,', $css );

		$css = $this->boot( array( 'footer' => array( 'effect' => 'footer_sticky' ) ) );
		$this->assertStringContainsString( '.wp-site-blocks>footer{margin-top:auto}', $css );
	}

	public function test_background_pattern_and_colour(): void {
		$css = $this->boot( array( 'background' => array( 'pattern_on' => '1', 'pattern' => 'dots', 'pattern_color' => '#112233' ) ) );

		$this->assertStringContainsString( 'radial-gradient(var(--weelloow-pattern', $css );
		$this->assertStringContainsString( '--weelloow-pattern:#112233', $css );
	}

	public function test_typography_heading_and_link_decoration(): void {
		$css = $this->boot( array( 'typography' => array( 'h4_color' => '#abcdef', 'h5_case' => 'uppercase', 'link_style' => 'wavy', 'link_thickness' => '3px' ) ) );

		$this->assertStringContainsString( 'h4{color:#abcdef}', $css );
		$this->assertStringContainsString( 'text-transform:uppercase', $css );
		$this->assertStringContainsString( 'text-decoration-style:wavy', $css );
		$this->assertStringContainsString( 'text-decoration-thickness:3px', $css );
	}

	public function test_breadcrumb_separator_override_is_sanitised(): void {
		$css = $this->boot( array( 'breadcrumbs' => array( 'separator' => 'x}html{outline:9px' ) ) );

		$this->assertStringNotContainsString( 'outline:9px', $css );
		$this->assertStringContainsString( '--weelloow-bc-sep:"xht"', $css );
	}

	public function test_breadcrumbs_can_drop_categories_and_post_type_archives(): void {
		$cat  = self::factory()->category->create( array( 'name' => 'Crumbcat' ) );
		$post = self::factory()->post->create( array( 'post_title' => 'Crumb post', 'post_category' => array( $cat ) ) );

		$this->go_to( get_permalink( $post ) );

		$bc    = array( 'show_home' => '1', 'home_label' => 'Home', 'show_current' => '1', 'show_cats' => '1', 'show_archive' => '1' );
		$with  = wp_list_pluck( Chrome::trail( $bc ), 0 );
		$bc2   = array_merge( $bc, array( 'show_cats' => '0' ) );
		$without = wp_list_pluck( Chrome::trail( $bc2 ), 0 );

		$this->assertContains( 'Crumbcat', $with );
		$this->assertNotContains( 'Crumbcat', $without );
	}

	public function test_title_bar_can_hold_a_search_box_instead_of_crumbs(): void {
		$page = self::factory()->post->create( array( 'post_type' => 'page', 'post_title' => 'Find page' ) );
		$this->boot( array( 'titlebar' => array( 'enabled' => '1', 'bar_extra' => 'search' ), 'breadcrumbs' => array( 'enabled' => '1', 'hide_on_front' => '0' ) ) );
		$this->go_to( get_permalink( $page ) );

		$html = Chrome::after_header();
		$this->assertStringContainsString( 'weelloow-titlebar__search', $html );
		$this->assertStringNotContainsString( 'weelloow-breadcrumbs', $html );

		$this->boot( array( 'titlebar' => array( 'enabled' => '1', 'bar_extra' => 'none' ), 'breadcrumbs' => array( 'enabled' => '1', 'hide_on_front' => '0' ) ) );
		$html = Chrome::after_header();
		$this->assertStringNotContainsString( 'weelloow-titlebar__search', $html );
	}

	public function test_title_bar_fade_uses_scroll_animation(): void {
		$css = $this->boot( array( 'titlebar' => array( 'fade' => '1' ) ) );

		$this->assertStringContainsString( 'animation-timeline:scroll()', $css );
		$this->assertStringNotContainsString( 'animation-timeline', $this->boot( array( 'titlebar' => array( 'fade' => '0' ) ) ) );
	}
}
