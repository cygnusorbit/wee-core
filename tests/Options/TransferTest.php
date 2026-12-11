<?php
/**
 * Avada parity, patch 289: Custom CSS and Import / Export.
 *
 * @package WeeCore
 */

use WeeCore\Options\Registry;
use WeeCore\Options\Store;
use WeeCore\Options\Transfer;

class TransferTest extends WP_UnitTestCase {

	public function set_up(): void {
		parent::set_up();
		Store::reset_all();
		Registry::flush();
	}

	public function test_custom_css_row_follows_avada(): void {
		$s = Registry::sections();

		$this->assertSame( 'css', array_keys( $s['customcss']['fields'] )[0] );
		$this->assertStringStartsWith( 'Enter your CSS code in the field below.', $s['customcss']['fields']['css']['desc'] );
	}

	public function test_export_then_import_round_trip(): void {
		Store::save_all( array( 'customcss' => array( 'css' => 'body{color:red}' ) ) );
		$json = Transfer::export();
		Store::reset_all();

		$this->assertTrue( Transfer::import( $json ) );
		$this->assertSame( 'body{color:red}', Store::get( 'customcss', 'css' ) );
		$this->assertFalse( Transfer::import( '{"other":1}' ) );
		$this->assertFalse( Transfer::import_url( '' ) );
	}

	public function test_export_link_needs_the_secret(): void {
		$this->assertSame( 32, strlen( Transfer::secret() ) );
		$this->assertStringContainsString( 'secret=' . Transfer::secret(), Transfer::link_url() );

		$_GET['secret'] = Transfer::secret();
		ob_start();
		Transfer::link();
		$out = ob_get_clean();
		unset( $_GET['secret'] );

		$this->assertStringContainsString( '"weelloow_options": 1', $out );
	}
}
