<?php
/**
 * Declarative field output, groups and the sticky bar.
 *
 * @package WeeCore
 */

use WeeCore\Options\Auto;
use WeeCore\Options\Fields;
use WeeCore\Options\Page;
use WeeCore\Options\Registry;

class AutoTest extends WP_UnitTestCase {

	/** @param array<string,array<string,mixed>> $fields */
	private function norm( array $fields ): array {
		$out = array();

		foreach ( $fields as $id => $f ) {
			$out[ $id ] = Fields::normalize( $id, $f );
		}

		return $out;
	}

	public function test_backup_font_follows_the_family(): void { // wee-patch-1187
		$f = $this->norm(
			array(
				'fam'  => array( 'type' => 'font', 'sel' => '.a', 'prop' => 'font-family', 'backup' => 'bk' ),
				'bk'   => array( 'type' => 'font' ),
				'fam2' => array( 'type' => 'font', 'sel' => '.b', 'prop' => 'font-family', 'backup' => 'bk2' ),
				'bk2'  => array( 'type' => 'font' ),
			)
		);

		$css = Auto::css( $f, array( 'fam' => 'Inter', 'bk' => 'Arial, sans-serif', 'fam2' => '', 'bk2' => 'Arial' ) );

		$this->assertStringContainsString( '.a{font-family:Inter, Arial, sans-serif}', $css );
		$this->assertStringNotContainsString( '.b{', $css );
	}

	public function test_values_become_css_and_empty_ones_are_skipped(): void {
		$f = $this->norm(
			array(
				'size'  => array( 'type' => 'dimension', 'sel' => '.a', 'prop' => 'font-size' ),
				'color' => array( 'type' => 'color', 'sel' => '.a', 'prop' => 'color' ),
				'none'  => array( 'type' => 'color', 'sel' => '.b', 'prop' => 'color' ),
				'hide'  => array( 'type' => 'toggle', 'sel' => '.c', 'on' => 'display:none;' ),
				'show'  => array( 'type' => 'toggle', 'sel' => '.d', 'off' => 'display:none' ),
				'case'  => array( 'type' => 'select', 'sel' => '.e', 'map' => array( 'up' => 'text-transform:uppercase' ), 'choices' => array( 'up' => 'Up', 'no' => 'No' ) ),
				'w'     => array( 'type' => 'number', 'sel' => '.f', 'prop' => 'width', 'unit' => 'px' ),
				'img'   => array( 'type' => 'image', 'sel' => '.g', 'prop' => 'background-image' ),
				'tab'   => array( 'type' => 'dimension', 'sel' => '.h', 'prop' => 'gap', 'media' => 'tablet' ),
			)
		);

		$css = Auto::css(
			$f,
			array( 'size' => '14px', 'color' => '#fff', 'none' => '', 'hide' => '1', 'show' => '0', 'case' => 'up', 'w' => '20', 'img' => 'https://x.test/a.png', 'tab' => '4px' )
		);

		$this->assertStringContainsString( '.a{font-size:14px;color:#fff}', $css );
		$this->assertStringNotContainsString( '.b{', $css );
		$this->assertStringContainsString( '.c{display:none}', $css );
		$this->assertStringContainsString( '.d{display:none}', $css );
		$this->assertStringContainsString( '.e{text-transform:uppercase}', $css );
		$this->assertStringContainsString( '.f{width:20px}', $css );
		$this->assertStringContainsString( '.g{background-image:url("https://x.test/a.png")}', $css );
		$this->assertStringContainsString( '@media(max-width:1024px){.h{gap:4px}}', $css );
	}

	public function test_classes_and_js_flags(): void {
		$f = $this->norm(
			array(
				'a' => array( 'type' => 'toggle', 'cls' => 'has-a', 'jskey' => 'a' ),
				'b' => array( 'type' => 'select', 'cls' => 'b', 'choices' => array( 'x' => 'X' ) ),
				'n' => array( 'type' => 'number', 'jskey' => 'n' ),
			)
		);

		$this->assertSame( array( 'has-a', 'b-x' ), Auto::classes( $f, array( 'a' => '1', 'b' => 'x', 'n' => '' ) ) );
		$this->assertSame( array(), Auto::classes( $f, array( 'a' => '0', 'b' => '', 'n' => '' ) ) );
		$this->assertSame( array( 'a' => true, 'n' => 3.0 ), Auto::js( $f, array( 'a' => '1', 'b' => '', 'n' => '3' ) ) );
		$this->assertSame( array(), Auto::js( $f, array( 'a' => '0', 'b' => '', 'n' => '' ) ) );
	}

	public function test_fields_fall_back_to_the_first_group(): void {
		add_filter(
			'weelloow_options_sections',
			static function ( $s ) {
				$s['grouped'] = array(
					'title'  => 'Grouped',
					'groups' => array( 'one' => 'One', 'two' => 'Two' ),
					'fields' => array(
						'a' => array( 'type' => 'toggle', 'label' => 'A' ),
						'b' => array( 'type' => 'toggle', 'label' => 'B', 'group' => 'two' ),
						'c' => array( 'type' => 'toggle', 'label' => 'C', 'group' => 'nope' ),
					),
				);
				return $s;
			}
		);
		Registry::flush();
		$sec = Registry::sections()['grouped'];

		$this->assertSame( 'one', $sec['fields']['a']['group'] );
		$this->assertSame( 'two', $sec['fields']['b']['group'] );
		$this->assertSame( 'one', $sec['fields']['c']['group'] );
	}

	public function test_page_has_one_sticky_bar_with_search_and_sub_tabs(): void {
		add_filter(
			'weelloow_options_sections',
			static function ( $s ) {
				$s['grouped'] = array(
					'title'  => 'Grouped',
					'groups' => array( 'one' => 'One', 'two' => 'Two' ),
					'fields' => array( 'a' => array( 'type' => 'toggle', 'label' => 'A' ) ),
				);
				return $s;
			}
		);
		Registry::flush();
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		ob_start();
		Page::render();
		$html = ob_get_clean();

		$this->assertSame( 1, substr_count( $html, 'class="weeo-bar"' ) );
		$this->assertStringContainsString( 'data-weeo-search', $html );
		$this->assertStringContainsString( 'data-weeo-sub="two"', $html );
		$this->assertStringContainsString( 'data-weeo-group="one"', $html );
	}
}
