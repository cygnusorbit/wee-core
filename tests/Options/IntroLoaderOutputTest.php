<?php
/**
 * The intro loader's front-end output reads the Extras settings.
 *
 * @package WeeCore
 */

use WeeCore\Options\Features;

final class IntroLoaderOutputTest extends WP_UnitTestCase {

	public function set_up(): void {
		parent::set_up();
		delete_option( 'wee_extras' );
		wp_styles()->remove( 'weelloow-intro' );
		wp_styles()->dequeue( 'weelloow-intro' );
		remove_all_actions( 'wp_body_open' );
	}

	private function css(): string {
		$data = wp_styles()->get_data( 'weelloow-intro', 'after' );
		return is_array( $data ) ? implode( '', $data ) : '';
	}

	private function markup(): string {
		ob_start();
		do_action( 'wp_body_open' );
		return (string) ob_get_clean();
	}

	private function save( array $v ): void {
		if ( ! class_exists( '\\WeeBuilder\\Extras\\Settings' ) ) {
			$this->markTestSkipped( 'Wee Builder is not loaded.' );
		}
		update_option( \WeeBuilder\Extras\Settings::OPTION, $v );
	}

	public function test_nothing_is_printed_while_the_loader_is_off(): void {
		$this->save( array( 'intro_loader' => '0' ) );
		Features::intro();

		$this->assertSame( '', $this->css() );
		$this->assertSame( '', $this->markup() );
	}

	public function test_text_time_and_colors_come_from_extras(): void {
		$this->save( array( 'intro_loader' => '1', 'intro_text' => 'Hello there', 'intro_ms' => '2500', 'intro_color' => '#ffcc00', 'intro_bg' => '#112233' ) );
		Features::intro();
		$css = $this->css();

		$this->assertStringContainsString( 'background:#112233', $css );
		$this->assertStringContainsString( 'color:#ffcc00', $css );
		$this->assertStringContainsString( '2.5s', $css );
		$this->assertStringContainsString( 'Hello there', $this->markup() );
	}

	public function test_theme_colors_are_used_when_none_are_chosen(): void {
		$this->save( array( 'intro_loader' => '1', 'intro_text' => 'Hi' ) );
		Features::intro();
		$css = $this->css();

		$this->assertStringContainsString( 'var(--wee-color-bg,#121316)', $css );
		$this->assertStringContainsString( 'var(--wee-color-text,#f2f1ee)', $css );
	}

	public function test_the_once_per_visit_script_follows_the_setting(): void {
		$this->save( array( 'intro_loader' => '1', 'intro_text' => 'Hi', 'intro_once' => '1' ) );
		Features::intro();
		$this->assertStringContainsString( 'sessionStorage', $this->markup() );

		wp_styles()->remove( 'weelloow-intro' );
		remove_all_actions( 'wp_body_open' );
		$this->save( array( 'intro_loader' => '1', 'intro_text' => 'Hi', 'intro_once' => '0' ) );
		Features::intro();
		$this->assertStringNotContainsString( 'sessionStorage', $this->markup() );
	}

	public function test_text_is_escaped(): void {
		$this->save( array( 'intro_loader' => '1', 'intro_text' => '<b onmouseover=x>Hi</b>' ) );
		Features::intro();

		$this->assertStringNotContainsString( '<b onmouseover', $this->markup() );
	}
}
