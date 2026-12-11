<?php
/**
 * Toggles whose effect is a hook added when the options boot.
 *
 * The site boots once with the saved options. In the hook sweep the hooks booted with the defaults stay,
 * so these toggles are checked here: the boot-time hooks are removed first, then the options are booted.
 *
 * @package WeeCore
 */

use WeeCore\Options\Features;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class BootHooksTest extends WP_UnitTestCase {

	public function tear_down(): void {
		Store::reset_all();
		Registry::flush();
		Features::reset();
		parent::tear_down();
	}

	/**
	 * @param array<string,array<string,string>> $values Section values.
	 * @param string[]                           $hooks  Hooks emptied first.
	 */
	private function boot( array $values, array $hooks ): void {
		foreach ( $hooks as $hook ) {
			remove_all_filters( $hook );
		}

		Store::save_all( $values );
		Registry::flush();
		Features::reset();
		Features::run();
	}

	private function embed( string $src ): string {
		return (string) apply_filters( 'embed_oembed_html', '<iframe src="' . $src . '"></iframe>', 'https://example.test/v', array(), 0 );
	}

	public function test_youtube_and_vimeo_api_params(): void {
		$this->boot( array( 'advanced' => array( 'yt_api' => '1', 'vimeo_api' => '1' ) ), array( 'embed_oembed_html' ) );
		$this->assertStringContainsString( 'enablejsapi=1', $this->embed( 'https://www.youtube.com/embed/abcdefghijk?feature=oembed' ) );
		$this->assertStringContainsString( 'api=1', $this->embed( 'https://player.vimeo.com/video/1' ) );

		$this->boot( array( 'advanced' => array( 'yt_api' => '0', 'vimeo_api' => '0' ) ), array( 'embed_oembed_html' ) );
		$this->assertStringNotContainsString( 'enablejsapi', $this->embed( 'https://www.youtube.com/embed/abcdefghijk?feature=oembed' ) );
		$this->assertStringNotContainsString( 'api=1', $this->embed( 'https://player.vimeo.com/video/1' ) );
	}

	public function test_js_compiler(): void {
		$combine = array( \WeeCore\Options\Parity\Perf::class, 'combine_js' );

		$this->boot( array( 'performance' => array( 'js_compiler' => '1' ) ), array( 'wp_print_scripts', 'wp_print_footer_scripts' ) );
		$this->assertNotFalse( has_action( 'wp_print_scripts', $combine ) );
		$this->assertNotFalse( has_action( 'wp_print_footer_scripts', $combine ) );

		$this->boot( array( 'performance' => array( 'js_compiler' => '0' ) ), array( 'wp_print_scripts', 'wp_print_footer_scripts' ) );
		$this->assertFalse( has_action( 'wp_print_scripts', $combine ) );
		$this->assertFalse( has_action( 'wp_print_footer_scripts', $combine ) );
	}

	public function test_openstreetmap_retina_tiles_reach_the_map_script(): void {
		foreach ( array( '1' => '"retina":1', '0' => '"retina":0' ) as $on => $want ) {
			$GLOBALS['wp_scripts'] = null; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
			wp_register_script( 'wee-builder-osm', 'https://example.test/osm.js', array(), '1', true );
			wp_enqueue_script( 'wee-builder-osm' );

			$this->boot( array( 'builder' => array( 'openstreetmap_retina_tiles' => (string) $on ) ), array( 'wp_footer' ) );
			do_action( 'wp_footer' );

			$this->assertStringContainsString( $want, implode( '', (array) wp_scripts()->get_data( 'wee-builder-osm', 'before' ) ) );
		}
	}
}
