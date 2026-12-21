<?php
/**
 * Dark-mode colour switches (patch 649): each switch decides whether the saved
 * dark value reaches the builder tokens. The hook sweep cannot see this (the
 * dark values are empty by default), so it is tested here.
 *
 * @package WeeCore
 */

use WeeCore\Options\Features;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class DarkColorsTest extends WP_UnitTestCase {

	public function tear_down(): void {
		Store::reset_all();
		Registry::flush();
		Features::reset();

		parent::tear_down();
	}

	private function dark( array $colors ): array {
		Store::save_all( array( 'colors' => $colors ) );
		Registry::flush();
		Features::reset();
		Features::run();

		return (array) apply_filters( 'wee_builder_managed_dark', array() );
	}

	public function test_switch_on_sends_the_saved_value(): void {
		$dark = $this->dark( array( 'dark_primary_on' => '1', 'dark_primary' => '#112233' ) );

		$this->assertSame( '#112233', $dark['primary'] );
	}

	public function test_switch_off_clears_the_value(): void {
		$dark = $this->dark( array( 'dark_primary_on' => '0', 'dark_primary' => '#112233' ) );

		$this->assertSame( '', $dark['primary'] );
	}

	public function test_switch_defaults_to_off_so_an_unset_dark_value_is_cleared(): void {
		$dark = $this->dark( array( 'dark_primary' => '#112233' ) );

		$this->assertSame( '', $dark['primary'] );
	}

	public function test_background_switch_covers_both_slugs(): void {
		$dark = $this->dark( array( 'dark_background_on' => '1', 'dark_background' => '#0a0b0c' ) );

		$this->assertSame( '#0a0b0c', $dark['background'] );
		$this->assertSame( '#0a0b0c', $dark['bg'] );
	}
}
