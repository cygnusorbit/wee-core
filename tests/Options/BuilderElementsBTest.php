<?php
/**
 * Avada parity, patch 291: Builder Elements phase 1b.
 *
 * @package WeeCore
 */

use WeeCore\Options\Fields;
use WeeCore\Options\Parity\ElementsB;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class BuilderElementsBTest extends WP_UnitTestCase {

	public function set_up(): void {
		parent::set_up();
		Store::reset_all();
		Registry::flush();
	}

	public function test_rows_come_first_in_their_groups(): void {
		$first = array();

		foreach ( Registry::sections()['builder']['fields'] as $id => $f ) {
			$first[ $f['group'] ] = $first[ $f['group'] ] ?? $id;
		}

		$this->assertSame( 'blog_grid_columns', $first['posts-grid'] );
		$this->assertSame( 'checklist_icons_color', $first['icon-list'] );
		$this->assertSame( 'tabs_info', $first['tabs'] );
		$this->assertSame( 'accordion_type', $first['accordion'] );
	}

	public function test_defaults_and_css(): void {
		ElementsB::hooks( array( 'accordion_type' => 'toggles', 'd_accordion_singleopen' => '', 'counter_box_speed' => '3000', 'def_counter_duration' => '' ) );

		$this->assertFalse( apply_filters( 'wee_builder_element_defaults', array(), 'accordion' )['singleOpen'] );
		$this->assertSame( 3000, apply_filters( 'wee_builder_element_defaults', array(), 'counter' )['duration'] );

		$css = ElementsB::css( array( 'social_links_color_type' => 'brand', 'accordion_divider_line' => '0', 'accordion_boxed_mode' => '1', 'accordion_border_size' => '2' ) );

		$this->assertStringContainsString( '.wee-social-icons__link--facebook{color:#1877f2}', $css );
		$this->assertStringContainsString( 'border:2px solid', $css );
	}

	public function test_empty_spacing_is_saved_empty(): void {
		$this->assertSame( '', Fields::spacing( '|||' ) );
		$this->assertSame( '1px||2px|', Fields::spacing( '1px||2px|' ) );
	}
}
