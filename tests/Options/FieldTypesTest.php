<?php
/**
 * The textarea, url and image field types.
 *
 * @package WeeCore
 */

use WeeCore\Options\Fields;

class FieldTypesTest extends WP_UnitTestCase {

	private function field( string $type, array $extra = array() ): array {
		return Fields::normalize( 'x', array_merge( array( 'type' => $type ), $extra ) );
	}

	public function test_css_textarea_drops_tags_but_keeps_child_selectors(): void {
		$f = $this->field( 'textarea', array( 'format' => 'css' ) );

		$this->assertSame( 'a > b{color:red}', Fields::sanitize( $f, '</style><script></script>a > b{color:red}' ) );
	}

	public function test_js_textarea_cannot_close_the_script_tag(): void {
		$f = $this->field( 'textarea', array( 'format' => 'js' ) );

		$this->assertStringNotContainsString( '</script', Fields::sanitize( $f, 'a();</SCRIPT><b>' ) );
	}

	public function test_html_textarea_removes_scripts(): void {
		$f = $this->field( 'textarea', array( 'format' => 'html' ) );

		$clean = Fields::sanitize( $f, '<b>hi</b><script>alert(1)</script>' );

		// WordPress 7 kses also drops the script body; older versions keep the text.
		$this->assertStringStartsWith( '<b>hi</b>', $clean );
		$this->assertStringNotContainsString( '<script', $clean );
	}

	public function test_raw_textarea_needs_the_unfiltered_html_capability(): void {
		$f = $this->field( 'textarea', array( 'format' => 'raw' ) );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'author' ) ) );
		$editor = Fields::sanitize( $f, '<script>a()</script>' );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$admin = Fields::sanitize( $f, '<script>a()</script>' );

		$this->assertStringNotContainsString( '<script', $editor );
		$this->assertSame( '<script>a()</script>', $admin );
	}

	public function test_url_and_image_accept_urls_and_clear_to_empty(): void {
		foreach ( array( 'url', 'image' ) as $type ) {
			$f = $this->field( $type );

			$this->assertSame( 'https://example.com/a.png', Fields::sanitize( $f, 'https://example.com/a.png' ) );
			$this->assertSame( '', Fields::sanitize( $f, '' ) );
			$this->assertSame( '', Fields::sanitize( $f, 'javascript:alert(1)' ) );
		}
	}

	public function test_controls_render(): void {
		$this->assertStringContainsString( '<textarea', Fields::render( 's', $this->field( 'textarea' ), 'a<b' ) );
		$this->assertStringContainsString( 'a&lt;b', Fields::render( 's', $this->field( 'textarea' ), 'a<b' ) );
		$this->assertStringContainsString( 'type="url"', Fields::render( 's', $this->field( 'url' ), '' ) );
		$this->assertStringContainsString( 'data-weeo-media', Fields::render( 's', $this->field( 'image' ), '' ) );
	}
}
