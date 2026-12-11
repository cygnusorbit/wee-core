<?php
/**
 * Saving, resetting and reading option values.
 *
 * @package WeeCore
 */

use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class StoreTest extends WP_UnitTestCase {

	public function set_up(): void {
		parent::set_up();
		Registry::flush();
		delete_option( Store::OPTION );
	}

	public function test_defaults_when_nothing_is_saved(): void {
		$this->assertSame( 'wide', Store::get( 'layout', 'layout' ) );
		$this->assertSame( '1200px', Store::get( 'layout', 'site_width' ) );
		$this->assertSame( '767', Store::get( 'responsive', 'mobile_breakpoint' ) );
	}

	public function test_save_keeps_valid_values_and_drops_bad_ones(): void {
		Store::save_all(
			array(
				'layout' => array( 'layout' => 'boxed', 'site_width' => '1000px', 'content_width' => '1;color:red' ),
				'nope'   => array( 'x' => 'y' ),
			)
		);

		$this->assertSame( 'boxed', Store::get( 'layout', 'layout' ) );
		$this->assertSame( '1000px', Store::get( 'layout', 'site_width' ) );
		$this->assertSame( '720px', Store::get( 'layout', 'content_width' ), 'bad value falls back to the default' );
		$this->assertArrayNotHasKey( 'nope', Store::values() );
	}

	public function test_a_field_that_was_not_submitted_keeps_its_value(): void {
		Store::save_all( array( 'layout' => array( 'site_width' => '900px' ) ) );
		Store::save_all( array( 'layout' => array( 'layout' => 'boxed' ) ) );

		$this->assertSame( '900px', Store::get( 'layout', 'site_width' ) );
		$this->assertSame( 'boxed', Store::get( 'layout', 'layout' ) );
	}

	public function test_reset_section_touches_only_that_section(): void {
		Store::save_all(
			array(
				'layout' => array( 'layout' => 'boxed' ),
				'colors' => array( 'primary' => '#ff0000' ),
			)
		);

		$this->assertTrue( Store::reset_section( 'layout' ) );
		$this->assertSame( 'wide', Store::get( 'layout', 'layout' ) );
		$this->assertSame( '#ff0000', Store::get( 'colors', 'primary' ) );
		$this->assertFalse( Store::reset_section( 'does-not-exist' ) );
	}

	public function test_reset_all(): void {
		Store::save_all( array( 'colors' => array( 'primary' => '#ff0000' ) ) );
		Store::reset_all();

		$this->assertSame( '#2b59ff', Store::get( 'colors', 'primary' ) );
		$this->assertFalse( get_option( Store::OPTION ) );
	}
}
