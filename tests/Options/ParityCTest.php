<?php
/**
 * Avada parity, phase C: lightbox, slideshows, back to top, social, extras.
 *
 * @package WeeCore
 */

use WeeCore\Options\Chrome;
use WeeCore\Options\Features;
use WeeCore\Options\Output;
use WeeCore\Options\Parity\Components;
use WeeCore\Options\Registry;
use WeeCore\Options\Social;
use WeeCore\Options\Store;

class ParityCTest extends WP_UnitTestCase {

	public function tear_down(): void {
		Store::reset_all();
		Registry::flush();
		Features::reset();
		Chrome::reset();
		remove_all_filters( 'excerpt_more' );
		remove_all_filters( 'excerpt_length' );
		remove_all_filters( 'wp_trim_words' );
		remove_all_filters( 'comments_open' );
		remove_all_filters( 'show_admin_bar' );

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

	public function test_phase_c_fields_load(): void {
		$sections = Registry::sections();

		foreach ( array( array( 'lightbox', 'thumbs_pos' ), array( 'slideshows', 'smooth_height' ), array( 'social', 'icons' ), array( 'extras', 'top_icon' ), array( 'extras', 'pt_out' ) ) as list( $sid, $fid ) ) {
			$this->assertArrayHasKey( $fid, $sections[ $sid ]['fields'], "$sid.$fid missing" );
		}
	}

	public function test_lightbox_css_skin_blur_and_hover_caption(): void {
		$css = $this->boot( array( 'lightbox' => array( 'enabled' => '1', 'skin' => 'light', 'blur' => '6', 'cap_hover' => '1', 'slide_ms' => '450' ) ) );
		$js  = Features::js_options()['lightbox'];

		$this->assertStringContainsString( '--lb-blur:6px', $css );
		$this->assertSame( 'light', $js['skin'] );
		$this->assertTrue( $js['capHover'] );
		$this->assertSame( 450, $js['slideMs'] );
	}

	public function test_lightbox_script_options(): void {
		Store::save_all( array( 'lightbox' => array( 'enabled' => '1', 'thumbs_pos' => 'bottom', 'autoplay' => '1', 'autoplay_ms' => '2500', 'transition' => 'zoom', 'loop' => '0' ) ) );
		Registry::flush();
		$opts = Features::js_options();

		$this->assertSame( 'bottom', $opts['lightbox']['thumbsPos'] );
		$this->assertTrue( $opts['lightbox']['autoplay'] );
		$this->assertFalse( $opts['lightbox']['loop'] );
		$this->assertEquals( 2500, $opts['lightbox']['autoplayMs'] );
		$this->assertSame( 'zoom', $opts['lightbox']['transition'] );
		$this->assertArrayHasKey( 'selector', $opts['lightbox'] );
	}

	public function test_lightbox_off_sends_no_selector(): void {
		Store::save_all( array( 'lightbox' => array( 'enabled' => '0', 'thumbs_pos' => 'left' ) ) );
		Registry::flush();

		$opts = Features::js_options();

		$this->assertArrayNotHasKey( 'selector', $opts['lightbox'] ?? array() );
	}

	public function test_custom_social_icons_and_nofollow(): void {
		$sub  = array( 'icon' => 'custom', 'url' => 'https://example.test/sub', 'title' => 'Substack', 'image' => '' );
		$fb   = array( 'icon' => 'facebook', 'url' => 'https://facebook.test/x', 'title' => '', 'image' => '' );
		// nofollow / new tab moved to Extras (Avada: Extra > Miscellaneous).
		Store::save_all( array( 'extras' => array( 'nofollow' => '1', 'new_tab' => '1' ) ) );
		$v    = array_merge( Store::values()['social'], array( 'icons' => wp_json_encode( array( $sub, $fb ) ) ) );
		$html = Social::html( $v );

		$this->assertStringContainsString( 'aria-label="Substack"', $html );
		$this->assertStringContainsString( 'https://example.test/sub', $html );
		$this->assertStringContainsString( 'noopener noreferrer nofollow', $html );

		Store::save_all( array( 'extras' => array( 'nofollow' => '1', 'new_tab' => '0' ) ) );
		$this->assertStringContainsString( 'rel="nofollow"', Social::html( $v ) );

		$v['icons'] = wp_json_encode( array( $fb ) );
		$this->assertStringNotContainsString( 'Substack', Social::html( $v ) );
	}

	public function test_social_tooltip_position(): void {
		$this->boot( array( 'social' => array( 'ftr_tip' => 'bottom', 'icons' => wp_json_encode( array( array( 'icon' => 'facebook', 'url' => 'https://facebook.test/x' ) ) ) ) ) );

		$this->assertStringContainsString( 'weelloow-social--tip-bottom', Social::html( Store::values()['social'], 'ftr' ) );
	}

	public function test_excerpt_symbol_and_length(): void {
		$this->assertSame( 'More', Components::clean_more( '<b>More</b>' ) );

		remove_all_filters( 'excerpt_more' ); // Only the symbol under test: the site boots its own excerpt filters.
		Components::excerpt( '>>', 7, 'words' );

		$this->assertSame( ' >>', apply_filters( 'excerpt_more', ' [&hellip;]' ) );
		$this->assertSame( 7, apply_filters( 'excerpt_length', 55 ) );
	}

	public function test_excerpt_in_characters(): void {
		Components::excerpt( '', 10, 'chars' );

		$out = apply_filters( 'wp_trim_words', 'ignored', 55, '', 'The quick brown fox jumps over the lazy dog' );

		$this->assertSame( 'The quick…', $out );
	}

	public function test_comments_on_pages_and_staff_admin_bar(): void {
		$page = self::factory()->post->create( array( 'post_type' => 'page', 'comment_status' => 'closed' ) );
		$post = self::factory()->post->create( array( 'comment_status' => 'closed' ) );

		Components::page_comments();

		$this->assertTrue( apply_filters( 'comments_open', false, $page ) );
		$this->assertFalse( apply_filters( 'comments_open', false, $post ) );

		Components::admin_bar_staff_only();
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'subscriber' ) ) );
		$this->assertFalse( apply_filters( 'show_admin_bar', true ) );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$this->assertTrue( apply_filters( 'show_admin_bar', true ) );
	}

	public function test_back_to_top_script_options(): void {
		Store::save_all( array( 'extras' => array( 'totop_status' => 'desktop', 'top_icon' => 'chevron', 'top_instant' => '1' ) ) );
		Registry::flush();

		$o = Features::js_options();

		$this->assertSame( 'chevron', $o['extras']['topIcon'] );
		$this->assertTrue( $o['extras']['topInstant'] );
		$this->assertTrue( $o['extras']['totop'] );
	}
}
