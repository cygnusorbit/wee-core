<?php
/**
 * @package WeeCore
 */

use WeeCore\Options\Abilities;
use WeeCore\Options\Store;

final class OptionsAbilitiesTest extends WP_UnitTestCase {

	public function set_up(): void {
		parent::set_up();
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
	}

	public function test_secret_and_blocked_detection(): void {
		$this->assertTrue( Abilities::is_secret( 'recaptcha_secret' ) );
		$this->assertFalse( Abilities::is_secret( 'header_height' ) );
		$this->assertFalse( Abilities::is_secret( 'no_app_passwords', 'toggle' ) );
		$this->assertNotSame( '', Abilities::blocked_reason( 'customcss', 'x', array( 'type' => 'text', 'format' => 'text' ) ) );
		$this->assertNotSame( '', Abilities::blocked_reason( 'header', 'x', array( 'type' => 'textarea', 'format' => 'js' ) ) );
		$this->assertSame( '', Abilities::blocked_reason( 'header', 'x', array( 'type' => 'text', 'format' => 'text' ) ) );
	}

	public function test_unknown_section_is_an_error(): void {
		$this->assertWPError( Abilities::get_options( array( 'section' => 'nope' ) ) );
		$this->assertWPError( Abilities::update_options( array( 'section' => 'customcss', 'values' => array( 'a' => 'b' ) ) ) );
	}

	public function test_update_then_restore(): void {
		$sections = \WeeCore\Options\Registry::sections();
		$sid      = 'header';
		$fid      = '';
		foreach ( $sections[ $sid ]['fields'] as $id => $field ) {
			if ( 'toggle' === $field['type'] && '' === Abilities::blocked_reason( $sid, (string) $id, $field ) ) {
				$fid = (string) $id;
				break;
			}
		}
		$this->assertNotSame( '', $fid );
		$was = Store::get( $sid, $fid );
		$out = Abilities::update_options( array( 'section' => $sid, 'values' => array( $fid => '1' === $was ? false : true ) ) );
		$this->assertTrue( $out['saved'] );
		$this->assertNotSame( $was, Store::get( $sid, $fid ) );
		Abilities::restore_options();
		$this->assertSame( $was, Store::get( $sid, $fid ) );
	}

	public function test_subscriber_cannot_manage(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$this->assertFalse( Abilities::can_manage() );
	}
}
