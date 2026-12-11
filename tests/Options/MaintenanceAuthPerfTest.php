<?php
/**
 * Avada parity, patch 287: Maintenance Mode, Custom Auth Pages, Performance.
 *
 * @package WeeCore
 */

use WeeCore\Options\Features;
use WeeCore\Options\Maintenance;
use WeeCore\Options\Output;
use WeeCore\Options\Parity\Auth;
use WeeCore\Options\Parity\Legacy;
use WeeCore\Options\Parity\Perf;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class MaintenanceAuthPerfTest extends WP_UnitTestCase {

	public function set_up(): void {
		parent::set_up();
		Store::reset_all();
		Registry::flush();
	}

	/** @param array<string,array<string,string>> $values Values. */
	private function boot( array $values ): string {
		Store::save_all( $values );
		Registry::flush();
		Features::reset();
		Features::run();

		return Output::css();
	}

	public function test_rows_follow_avada_order(): void {
		$s = Registry::sections();

		$this->assertSame( array( 'mode', 'redirect_to', 'template', 'roles', 'exclude', 'title', 'robots' ), array_slice( array_keys( $s['maintenance']['fields'] ), 0, 7 ) );
		$this->assertSame( array( 'note_auth', 'login_id', 'register_id', 'lost_id', 'reset_id', 'redirect_mode', 'redirect_page', 'bypass' ), array_slice( array_keys( $s['authpages']['fields'] ), 0, 8 ) );
		$this->assertSame( 'note_pwa', array_keys( $s['performance']['fields'] )[35] );
	}

	public function test_legacy(): void {
		$this->assertSame( 'coming_soon', Legacy::maintenance( array( 'enabled' => '1', 'status' => '200' ) )['mode'] );
		$this->assertSame( 'editor', Legacy::maintenance( array( 'allow_role' => 'editors' ) )['roles'] );

		$p = Legacy::performance( array( 'emojis' => '1', 'migrate' => '0', 'webp_on' => '1', 'lazy_iframes' => '1', 'revisions' => '0', 'big_image' => '0', 'critical_css' => 'body{}' ) );
		$this->assertSame( 'disabled', $p['emojis'] );
		$this->assertSame( 'enabled', $p['migrate'] );
		$this->assertSame( 'webp', $p['upload_format'] );
		$this->assertSame( 'wordpress', $p['iframe_lazy'] );
		$this->assertSame( '-1', $p['revisions'] );
		$this->assertSame( '2560', $p['big_image'] );
		$this->assertSame( '1', $p['critical_on'] );
		$this->assertSame( 'off', $p['css_method'] );
	}

	public function test_maintenance_roles_robots_and_exclude(): void {
		$v = array_merge( Store::values()['maintenance'], array( 'enabled' => '1', 'roles' => 'editor', 'exclude' => "feed\nhttps://example.test/contact/", 'robots' => 'index', 'title' => 'Soon' ) );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$this->assertFalse( Maintenance::blocks( $v, '1.2.3.4' ) );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'author' ) ) );
		$this->assertTrue( Maintenance::blocks( $v, '1.2.3.4' ) );
		$this->assertTrue( Maintenance::excluded( $v, '/contact/' ) );
		$this->assertTrue( Maintenance::excluded( $v, '/feed/' ) );
		$this->assertStringContainsString( 'content="index,follow"', Maintenance::html( $v ) );
	}

	public function test_auth_pages_and_forms(): void {
		$page = self::factory()->post->create( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Sign in' ) );
		$this->boot( array( 'authpages' => array( 'login_id' => (string) $page, 'lost_id' => (string) $page ) ) );

		$this->assertSame( get_permalink( $page ), wp_login_url() );
		$this->assertSame( get_permalink( $page ), wp_lostpassword_url() );
		$this->assertStringContainsString( 'name="log"', do_shortcode( '[weelloow_auth_form]' ) );
		$this->assertStringContainsString( 'action=lostpassword', do_shortcode( '[weelloow_auth_form type="lostpassword"]' ) );
		$this->assertArrayHasKey( (string) $page, Auth::pages() );
	}

	public function test_performance_switches(): void {
		$css = $this->boot( array( 'performance' => array( 'offscreen' => '1', 'above_fold' => '2', 'revisions' => '0', 'big_image' => '0', 'upload_format' => 'webp', 'video_facade' => 'on', 'css_method' => 'db' ) ) );

		$this->assertStringContainsString( 'main>*:nth-child(n+3)', $css );
		$this->assertSame( 0, apply_filters( 'wp_revisions_to_keep', 10, get_post( self::factory()->post->create() ) ) );
		$this->assertFalse( apply_filters( 'big_image_size_threshold', 2560 ) );
		$this->assertSame( 'image/webp', apply_filters( 'image_editor_output_format', array() )['image/jpeg'] );
		$this->assertStringContainsString( 'weelloow-facade', apply_filters( 'the_content', '<iframe src="https://www.youtube.com/embed/abcdefghijk"></iframe>' ) );

		ob_start();
		Output::print_css();
		$this->assertStringContainsString( 'weelloow-options-css', (string) ob_get_clean() );
		$this->assertIsArray( get_option( 'weelloow_css_cache' ) );
		Perf::reset();
		$this->assertFalse( get_option( 'weelloow_css_cache' ) );
	}
}
