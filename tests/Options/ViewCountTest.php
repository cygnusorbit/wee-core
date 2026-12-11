<?php
/**
 * Post view counter: each switch changes what is counted.
 *
 * @package WeeCore
 */

use WeeCore\Options\Features;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class ViewCountTest extends WP_UnitTestCase {

	private int $post_id = 0;

	public function set_up(): void {
		parent::set_up();
		$this->post_id = self::factory()->post->create( array( 'post_title' => 'Counted' ) );
	}

	public function tear_down(): void {
		unset( $_SERVER['HTTP_USER_AGENT'], $_COOKIE[ 'weelloow_pv_' . $this->post_id ] );
		Store::reset_all();
		Registry::flush();
		Features::reset();
		parent::tear_down();
	}

	private function visit( array $opts, string $role, string $agent = 'Mozilla/5.0', bool $seen = false ): int {
		global $wp_filter;

		$saved = array();

		foreach ( $wp_filter as $name => $hook ) {
			$saved[ $name ] = clone $hook;
		}

		// Only this visit's counter: the one booted with the default options must not count too.
		remove_all_actions( 'template_redirect' );
		Store::save_all( array( 'extras' => array_merge( array( 'pv_method' => 'page_load', 'pv_types' => 'post' ), $opts ) ) );
		Registry::flush();
		Features::reset();
		Features::run();
		delete_post_meta( $this->post_id, 'weelloow_views' );
		unset( $_COOKIE[ 'weelloow_pv_' . $this->post_id ] );

		if ( $seen ) {
			$_COOKIE[ 'weelloow_pv_' . $this->post_id ] = '1';
		}

		$_SERVER['HTTP_USER_AGENT'] = $agent;
		wp_set_current_user( 'guest' === $role ? 0 : self::factory()->user->create( array( 'role' => $role ) ) );
		$this->go_to( get_permalink( $this->post_id ) );

		ob_start();
		do_action( 'template_redirect' );
		ob_end_clean();

		$views = (int) get_post_meta( $this->post_id, 'weelloow_views', true );

		foreach ( array_keys( $wp_filter ) as $name ) {
			if ( ! isset( $saved[ $name ] ) ) {
				unset( $wp_filter[ $name ] );
			}
		}

		foreach ( $saved as $name => $hook ) {
			$wp_filter[ $name ] = clone $hook;
		}

		return $views;
	}

	public function test_visitors_are_counted(): void {
		$this->assertSame( 1, $this->visit( array(), 'guest' ) );
	}

	public function test_editors_are_skipped_only_when_asked(): void {
		$this->assertSame( 0, $this->visit( array( 'pv_counting' => 'logged_out' ), 'editor' ) );
		$this->assertSame( 1, $this->visit( array( 'pv_counting' => 'all' ), 'editor' ) );
	}

	public function test_bots_are_skipped_only_when_asked(): void {
		$this->assertSame( 0, $this->visit( array( 'pv_skip_bots' => '1' ), 'guest', 'Googlebot/2.1' ) );
		$this->assertSame( 1, $this->visit( array( 'pv_skip_bots' => '0' ), 'guest', 'Googlebot/2.1' ) );
	}

	public function test_unique_mode_counts_a_visitor_once(): void {
		$this->assertSame( 1, $this->visit( array( 'pv_unique' => '1' ), 'guest' ) );
		$this->assertSame( 0, $this->visit( array( 'pv_unique' => '1' ), 'guest', 'Mozilla/5.0', true ) );
		$this->assertSame( 1, $this->visit( array( 'pv_unique' => '0' ), 'guest', 'Mozilla/5.0', true ) );
	}
}
