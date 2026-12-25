<?php
/**
 * The Options screen and its save / reset handler.
 *
 * @package WeeCore
 */

use WeeCore\Options\Page;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class PageTest extends WP_UnitTestCase {

	public function set_up(): void {
		parent::set_up();
		Registry::flush();
		delete_option( Store::OPTION );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
	}

	public function tear_down(): void {
		$_POST = array();
		unset( $_REQUEST['_wpnonce'], $_GET['section'] );
		parent::tear_down();
	}

	private function post( array $data ): void {
		$_POST                 = $data + array( 'action' => 'weelloow_options', '_wpnonce' => wp_create_nonce( 'weelloow_options' ) );
		$_REQUEST['_wpnonce']  = $_POST['_wpnonce'];
		$_REQUEST['_wp_http_referer'] = '/wp-admin/';

		add_filter( 'wp_redirect', '__return_false' );
		Page::handle();
		remove_filter( 'wp_redirect', '__return_false' );
	}

	public function test_screen_lists_every_section_and_uses_switches(): void {
		ob_start();
		Page::render();
		$html = (string) ob_get_clean();

		foreach ( Registry::sections() as $id => $section ) {
			$this->assertStringContainsString( 'data-weeo-tab="' . $id . '"', $html );
		}

		$this->assertStringContainsString( 'Save Changes', $html );
		$this->assertStringContainsString( 'Reset Section', $html );
		$this->assertStringContainsString( 'Reset All', $html );
		$this->assertStringContainsString( 'role="switch"', $html );
		$this->assertStringNotContainsString( 'type="checkbox"', $html );
	}

	public function test_screen_is_hidden_without_the_theme(): void {
		add_filter( 'template', static fn() => 'other-theme' );

		$this->assertArrayNotHasKey( Page::SLUG, Page::shell_pages( array() ) );
	}

	public function test_screen_is_registered_in_the_shell_list(): void {
		add_filter( 'template', static fn() => 'weelloow' );
		$pages = Page::shell_pages( array() );

		$this->assertArrayHasKey( Page::SLUG, $pages );
		$this->assertSame( 'primary', $pages[ Page::SLUG ]['group'] );
	}

	public function test_save_button_saves(): void {
		$this->post( array( 'weeo_op' => 'save', 'section' => 'layout', 'opt' => array( 'layout' => array( 'layout' => 'boxed', 'site_width' => '980px' ) ) ) );

		$this->assertSame( 'boxed', Store::get( 'layout', 'layout' ) );
		$this->assertSame( '980px', Store::get( 'layout', 'site_width' ) );
	}

	public function test_reset_section_and_reset_all_buttons(): void {
		Store::save_all( array( 'layout' => array( 'layout' => 'boxed' ), 'colors' => array( 'primary' => '#ff0000' ) ) );

		$this->post( array( 'weeo_op' => 'reset_section', 'section' => 'layout' ) );
		$this->assertSame( 'wide', Store::get( 'layout', 'layout' ) );
		$this->assertSame( '#ff0000', Store::get( 'colors', 'primary' ) );

		$this->post( array( 'weeo_op' => 'reset_all' ) );
		$this->assertSame( '#2b59ff', Store::get( 'colors', 'primary' ) );
	}

	public function test_visitors_without_rights_cannot_save(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'subscriber' ) ) );
		$this->expectException( WPDieException::class );

		$this->post( array( 'weeo_op' => 'save', 'opt' => array( 'layout' => array( 'layout' => 'boxed' ) ) ) );
	}
}
