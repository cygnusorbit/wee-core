<?php
/**
 * Field sanitizers: nothing odd gets into CSS.
 *
 * @package WeeCore
 */

use WeeCore\Options\Fields;

class FieldsTest extends WP_UnitTestCase {

	private function field( string $type, array $extra = array() ): array {
		return Fields::normalize( 'f', array( 'type' => $type ) + $extra );
	}

	public function test_toggle_is_one_or_zero(): void {
		$f = $this->field( 'toggle', array( 'default' => true ) );

		$this->assertSame( '1', Fields::sanitize( $f, '1' ) );
		$this->assertSame( '0', Fields::sanitize( $f, '0' ) );
		$this->assertSame( '0', Fields::sanitize( $f, 'banana' ) );
	}

	public function test_dimension_accepts_lengths_and_refuses_css_injection(): void {
		$f = $this->field( 'dimension', array( 'default' => '1200px' ) );

		foreach ( array( '960px', '80%', '2.5rem', '0', 'auto', '-10px' ) as $ok ) {
			$this->assertSame( $ok, Fields::sanitize( $f, $ok ), $ok );
		}

		foreach ( array( '10px;color:red', 'expression(1)', 'url(x)', '12 px', 'px' ) as $bad ) {
			$this->assertSame( '1200px', Fields::sanitize( $f, $bad ), $bad );
		}
	}

	public function test_color_accepts_hex_and_rgb_only(): void {
		$f = $this->field( 'color', array( 'default' => '' ) );

		$this->assertSame( '#abc', Fields::sanitize( $f, '#abc' ) );
		$this->assertSame( 'rgba(0, 0, 0, .5)', Fields::sanitize( $f, 'rgba(0, 0, 0, .5)' ) );
		$this->assertSame( '', Fields::sanitize( $f, '' ), 'empty stays empty when the default is empty' );
		$this->assertSame( '', Fields::sanitize( $f, 'red;}body{display:none' ) );
		$this->assertSame( '', Fields::sanitize( $f, 'url(javascript:1)' ) );
	}

	public function test_number_is_clamped(): void {
		$f = $this->field( 'number', array( 'default' => 1024, 'min' => 600, 'max' => 1600 ) );

		$this->assertSame( '1024', Fields::sanitize( $f, '1024' ) );
		$this->assertSame( '600', Fields::sanitize( $f, '10' ) );
		$this->assertSame( '1600', Fields::sanitize( $f, '99999' ) );
		$this->assertSame( '1024', Fields::sanitize( $f, 'abc' ) );
	}

	public function test_choice_and_select_only_take_listed_values(): void {
		$f = $this->field( 'choice', array( 'default' => 'wide', 'choices' => array( 'boxed' => 'Boxed', 'wide' => 'Wide' ) ) );

		$this->assertSame( 'boxed', Fields::sanitize( $f, 'boxed' ) );
		$this->assertSame( 'wide', Fields::sanitize( $f, 'round' ) );
		$this->assertSame( 'wide', Fields::sanitize( $f, array( 'boxed' ) ), 'arrays fall back' );
	}

	public function test_font_stack_refuses_braces_and_semicolons(): void {
		$f = $this->field( 'font', array( 'default' => '' ) );

		$this->assertSame( '"Inter", Arial, sans-serif', Fields::sanitize( $f, '"Inter", Arial, sans-serif' ) );
		$this->assertSame( '', Fields::sanitize( $f, 'Arial;}body{x:y' ) );
	}

	public function test_toggle_renders_a_slide_switch_not_a_checkbox(): void {
		$html = Fields::render( 'layout', $this->field( 'toggle', array( 'label' => 'Go' ) ), '1' );

		$this->assertStringContainsString( 'role="switch"', $html );
		$this->assertStringContainsString( 'aria-checked="true"', $html );
		$this->assertStringNotContainsString( 'type="checkbox"', $html );
	}
}
