<?php
/**
 * What the saved options print on the front end.
 *
 * @package WeeCore
 */

use WeeCore\Options\Output;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class OutputTest extends WP_UnitTestCase {

	public function set_up(): void {
		parent::set_up();
		Registry::flush();
		delete_option( Store::OPTION );
	}

	public function test_widths_and_colours_reach_the_css_variables(): void {
		Store::save_all(
			array(
				'layout' => array( 'site_width' => '1100px', 'content_width' => '680px' ),
				'colors'     => array( 'primary' => '#ff6600' ),
				'typography' => array( 'link_hover' => '#112233' ), // Moved to Typography (patch 275).
			)
		);

		$css = Output::css();

		$this->assertStringContainsString( '--wp--style--global--wide-size:1100px', $css );
		$this->assertStringContainsString( '--wp--style--global--content-size:680px', $css );
		$this->assertStringContainsString( '--wp--preset--color--primary:#ff6600', $css );
		$this->assertStringContainsString( ':hover{color:#112233}', $css );
	}

	public function test_boxed_layout_adds_the_box_rules_and_body_class(): void {
		$this->assertStringNotContainsString( 'weelloow-boxed{', Output::css() );
		$this->assertContains( 'weelloow-wide', Output::body_class( array() ) );

		Store::save_all( array( 'layout' => array( 'layout' => 'boxed', 'boxed_shadow' => 'medium' ) ) );

		$this->assertStringContainsString( 'body.weelloow-boxed{', Output::css() );
		$this->assertStringContainsString( 'rgba(0,0,0,.22)', Output::css() );
		$this->assertContains( 'weelloow-boxed', Output::body_class( array() ) );
	}

	public function test_breakpoints_make_media_queries(): void {
		Store::save_all( array( 'responsive' => array( 'tablet_breakpoint' => '1100', 'mobile_breakpoint' => '640', 'mobile_side_padding' => '10px' ) ) );

		$css = Output::css();

		$this->assertStringContainsString( '@media (max-width:1100px)', $css );
		$this->assertStringContainsString( '@media (max-width:640px){body{padding-left:10px', $css );
	}

	public function test_typography_only_sets_what_was_chosen(): void {
		// Generic Pages styles plain pages with the site's font tokens on purpose, so switch it off to test typography alone.
		Store::save_all( array( 'genericpages' => array( 'apply' => '0' ) ) );

		$css = Output::css();
		$this->assertStringNotContainsString( 'font-family', $css, 'theme default fonts print no font-family' );

		Store::save_all( array( 'typography' => array( 'body_font' => 'serif', 'heading_weight' => '800', 'link_underline' => '0', 'h1_size' => '3rem' ) ) );
		$css = Output::css();

		$this->assertStringContainsString( 'font-family:Georgia', $css );
		$this->assertStringContainsString( 'font-weight:800', $css );
		$this->assertStringContainsString( 'h1{font-size:3rem}', $css );
		$this->assertStringContainsString( 'text-decoration:none', $css );
	}

	public function test_css_can_never_close_the_style_tag(): void {
		update_option( Store::OPTION, array( 'colors' => array( 'primary' => '</style><script>alert(1)</script>' ) ) );

		$this->assertStringNotContainsString( '</style>', Output::css() );
		$this->assertStringNotContainsString( '<script', Output::css() );
	}

	public function test_it_is_printed_in_the_head(): void {
		$this->assertNotFalse( has_action( 'wp_head', array( Output::class, 'print_css' ) ) );

		\WeeCore\Options\Store::save_all( array( 'performance' => array( 'css_method' => 'off' ) ) );
		\WeeCore\Options\Registry::flush();
		ob_start();
		Output::print_css();

		$this->assertStringContainsString( '<style id="weelloow-options-css">', (string) ob_get_clean() );
	}
}
