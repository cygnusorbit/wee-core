<?php
/**
 * Typography, Avada parity (patch 275).
 *
 * @package WeeCore
 */

use WeeCore\Options\Chrome;
use WeeCore\Options\Features;
use WeeCore\Options\Fields;
use WeeCore\Options\Output;
use WeeCore\Options\Parity\Legacy;
use WeeCore\Options\Parity\Typo;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class TypoTest extends WP_UnitTestCase {

	public function tear_down(): void {
		Store::reset_all();
		Registry::flush();
		Features::reset();
		Chrome::reset();

		parent::tear_down();
	}

	private function ids( string $group ): array {
		$out = array();

		foreach ( Registry::sections()['typography']['fields'] as $id => $f ) {
			if ( $group === $f['group'] && ! in_array( $f['type'], array(), true ) ) {
				$out[] = $id;
			}
		}

		return $out;
	}

	public function test_link_colours_moved_after_the_body_box(): void {
		$body = $this->ids( 'body' );

		$this->assertSame( array( 'note_body', 'body_typo', 'link', 'link_hover' ), array_slice( $body, 0, 4 ) );
		$this->assertArrayNotHasKey( 'link', Registry::sections()['colors']['fields'] );
		$this->assertSame( 'Controls the color of all text links.', Registry::sections()['typography']['fields']['link']['desc'] );
	}

	public function test_link_colour_still_written_by_colors(): void {
		Store::save_all( array( 'typography' => array( 'link' => '#123456' ) ) );
		Registry::flush();

		$this->assertStringContainsString( 'a:where(:not(.wp-element-button)){color:#123456}', Output::css() );
	}

	public function test_sets_box_and_heading_boxes(): void {
		$f = Registry::sections()['typography']['fields'];

		$this->assertSame( 'typosets', $f['sets_box']['type'] );
		$this->assertSame( 'h3_margin_top', $f['h3_typo']['parts']['margin_top'] );
		$this->assertSame( 'sets_box', $this->ids( 'global' )[0] );
		$this->assertSame( array( 'note_custom', 'custom_fonts', 'adobe_id' ), $this->ids( 'custom' ) );
	}

	public function test_fonts_repeater_clean_and_font_faces(): void {
		$json = Typo::clean_fonts( '[{"name":"Brand\"Sans","weight":"700","style":"italic","woff2":"https://e.test/b.woff2","ttf":"javascript:alert(1)"},"x"]' );
		$rows = json_decode( $json, true );

		$this->assertSame( 'BrandSans', $rows[0]['name'] );
		$this->assertSame( '', $rows[0]['ttf'] );
		$css = Typo::font_faces( $json );
		$this->assertStringContainsString( '@font-face{font-family:"BrandSans";src:url("https://e.test/b.woff2") format("woff2");font-display:swap;font-weight:700;font-style:italic}', $css );
	}

	public function test_old_values_are_mapped(): void {
		$t = Legacy::typography( array( 'body_font' => 'serif', 'body_font_custom' => 'Old', 'link_exclude_nav' => '1', 'cf_name' => 'Brand', 'cf_woff2' => 'https://e.test/a.woff2' ) );

		$this->assertSame( '', $t['body_font_custom'] );
		$this->assertSame( 'buttons,menus', $t['link_exclusions'] );
		$this->assertSame( 'Brand', json_decode( $t['custom_fonts'], true )[0]['name'] );
		$this->assertSame( 'Keep', Legacy::typography( array( 'body_font' => 'custom', 'body_font_custom' => 'Keep' ) )['body_font_custom'] );
	}

	public function test_multi_select_and_exclusions_css(): void {
		$field = Fields::normalize( 'm', \WeeCore\Options\F::multi( 'M', 'body', array( 'a' => 'A', 'b' => 'B' ) ) );

		$this->assertSame( 'a,b', Fields::sanitize( $field, 'a, x ,b' ) );
		$this->assertStringContainsString( '.wp-element-button', Typo::css( array( 'link_underline' => '1', 'link_exclusions' => 'buttons' ) ) );
		$this->assertSame( '', Typo::css( array( 'link_underline' => '0', 'link_exclusions' => 'buttons' ) ) );
	}
}
