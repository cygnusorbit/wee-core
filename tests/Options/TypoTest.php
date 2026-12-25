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

	public function test_a_part_can_link_to_a_global_typography_set(): void { // wee-patch-1190
		$size = Registry::sections()['typography']['fields']['body_size'];

		$this->assertSame( 'var(--wee-fontset-body-size)', Fields::sanitize( $size, 'var(--wee-fontset-body-size)' ) );
		$this->assertSame( 'var(--wee-fontset-my-set-lh)', Fields::sanitize( $size, ' var(--wee-fontset-my-set-lh) ' ) );
		$this->assertSame( (string) $size['default'], Fields::sanitize( $size, 'var(--evil)' ) );
		$this->assertSame( (string) $size['default'], Fields::sanitize( $size, 'var(--wee-fontset-body-size);color:red' ) );
		$this->assertSame( (string) $size['default'], Fields::sanitize( $size, 'var(--wee-fontset-body-size)}' ) );
	}

	public function test_options_font_picker_uses_the_one_standard_list(): void { // wee-patch-1192
		$stacks = Typo::standard_stacks();

		$this->assertCount( 20, $stacks );
		$this->assertSame( $stacks, Typo::picker_data()['standard'] );

		if ( class_exists( '\\WeeBuilder\\Style\\GoogleFonts' ) && method_exists( '\\WeeBuilder\\Style\\GoogleFonts', 'standard' ) ) {
			$this->assertSame( \WeeBuilder\Style\GoogleFonts::standard(), $stacks );
		}

		$this->assertSame( Typo::STANDARD, $stacks, 'the fallback copy has drifted from the shared list' );
	}

	public function test_a_set_cannot_point_at_a_set(): void { // wee-patch-1190
		$set = Registry::sections()['typography']['fields']['set_body_size'];

		$this->assertSame( (string) $set['default'], Fields::sanitize( $set, 'var(--wee-fontset-heading-size)' ) );
	}

	public function test_every_typography_box_gets_a_backup_font_part(): void { // wee-patch-1187
		$fields = array(
			'x_family' => Fields::normalize( 'x_family', array( 'type' => 'font', 'label' => 'X font', 'group' => 'g' ) ),
			'x_typo'   => Fields::normalize( 'x_typo', array( 'type' => 'typography', 'group' => 'g', 'parts' => array( 'family' => 'x_family', 'size' => 'x_size' ) ) ),
			'y_typo'   => Fields::normalize( 'y_typo', array( 'type' => 'typography', 'group' => 'g', 'parts' => array( 'family' => 'y_family', 'backup' => 'y_bk' ) ) ),
		);

		$out = Typo::with_backups( $fields );

		$this->assertSame( 'x_family_backup', $out['x_typo']['parts']['backup'] );
		$this->assertSame( 'font', $out['x_family_backup']['type'] );
		$this->assertSame( 'g', $out['x_family_backup']['group'] );
		$this->assertSame( 'x_family_backup', $out['x_family']['backup'] );
		$this->assertArrayNotHasKey( 'y_family_backup', $out );
		$this->assertSame( $out, Typo::with_backups( $out ) );
	}

	public function test_registry_boxes_all_have_a_backup_font(): void { // wee-patch-1187
		$boxes = 0;

		foreach ( Registry::sections() as $section ) {
			foreach ( $section['fields'] as $id => $f ) {
				if ( 'typography' === $f['type'] && ! empty( $f['parts']['family'] ) ) {
					++$boxes;
					$this->assertNotEmpty( $f['parts']['backup'] ?? '', $id );
					$this->assertArrayHasKey( $f['parts']['backup'], $section['fields'], $id );
				}
			}
		}

		$this->assertGreaterThanOrEqual( 17, $boxes );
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
		$this->assertStringContainsString( '@font-face{font-family:"BrandSans";src:url("https://e.test/b.woff2") format("woff2");font-display:' . Typo::display() . ';font-weight:700;font-style:italic}', $css );
	}

	public function test_font_display_follows_font_face_rendering(): void { // wee-patch-1194
		$this->assertContains( Typo::display(), array( 'block', 'swap' ) );

		foreach ( array( 'block' => 'block', 'swap' => 'swap', 'swap-all' => 'swap' ) as $saved => $expect ) {
			Store::save_all( array( 'performance' => array( 'font_display' => $saved ) ) );
			Registry::flush();

			$this->assertSame( $expect, Typo::display(), "saved $saved" );
			$this->assertStringContainsString( 'font-display:' . $expect . '}', Typo::font_faces( Typo::clean_fonts( '[{"name":"Brand","woff2":"https://e.test/b.woff2"}]' ) ) ); // wee-patch-1252
		}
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
