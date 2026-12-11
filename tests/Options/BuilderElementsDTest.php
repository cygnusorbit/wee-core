<?php
/**
 * Avada parity, patch 294: Builder Elements batch 2b.
 *
 * @package WeeCore
 */

use WeeCore\Options\Parity\ElementsD;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class BuilderElementsDTest extends WP_UnitTestCase {

	public function set_up(): void {
		parent::set_up();
		Store::reset_all();
		Registry::flush();
	}

	public function test_groups_after(): void {
		$g = array_keys( Registry::sections()['builder']['groups'] );

		$this->assertSame( array( 'counter', 'counter-circle', 'dropcap', 'faq', 'flip-box', 'gallery', 'google-map', 'icon' ), array_slice( $g, array_search( 'counter', $g, true ), 8 ) );
		$this->assertSame( 'modal', $g[ array_search( 'instagram', $g, true ) + 1 ] );
	}

	public function test_defaults_and_css(): void {
		ElementsD::hooks( array( 'gallery_columns' => '4', 'gallery_layout' => 'masonry', 'faq_accordion_type' => 'toggles', 'flip_boxes_flip_direction' => 'up' ) );

		$this->assertSame( 4, apply_filters( 'wee_builder_element_defaults', array(), 'gallery' )['columns'] );
		$this->assertSame( 'masonry', apply_filters( 'wee_builder_element_defaults', array(), 'gallery' )['layout'] );
		$this->assertFalse( apply_filters( 'wee_builder_element_defaults', array(), 'faq' )['singleOpen'] );
		$this->assertSame( 'up', apply_filters( 'wee_builder_element_defaults', array(), 'flip-box' )['direction'] );
		$this->assertStringContainsString( '--wee-cc-fill:#123456;', ElementsD::css( array( 'counter_filled_color' => '#123456', 'faq_accordion_divider_line' => '1' ) ) );
	}
}
