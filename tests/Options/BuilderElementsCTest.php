<?php
/**
 * Avada parity, patch 292: Builder Elements batch 2a.
 *
 * @package WeeCore
 */

use WeeCore\Options\Parity\ElementsC;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class BuilderElementsCTest extends WP_UnitTestCase {

	public function set_up(): void {
		parent::set_up();
		Store::reset_all();
		Registry::flush();
	}

	public function test_new_groups_in_avada_order(): void {
		$g = array_keys( Registry::sections()['builder']['groups'] );

		$this->assertSame( array( 'alert', 'animations', 'audio', 'posts-grid' ), array_slice( $g, 0, 4 ) );
		$this->assertLessThan( array_search( 'pricing-plan', $g, true ), array_search( 'popover', $g, true ) );
	}

	public function test_variables_and_defaults(): void {
		$css = ElementsC::css( array( 'danger_accent_color' => '#ff0000', 'alert_border_size' => '2', 'alert_box_text_transform' => 'capitalize', 'person_pic_style' => 'glow' ) );

		$this->assertStringContainsString( '--wee-alert-error-accent:#ff0000;', $css );
		$this->assertStringContainsString( '--wee-alert-border-size:2px;', $css );
		$this->assertStringContainsString( '--wee-alert-case:uppercase;', $css );
		$this->assertStringContainsString( '--wee-person-shadow:0 0 3px', $css );

		ElementsC::hooks( array( 'person_alignment' => 'Center', 'popover_placement' => 'Bottom', 'alert_box_dismissable' => 'no' ) );

		$this->assertSame( 'center', apply_filters( 'wee_builder_element_defaults', array(), 'person' )['align'] );
		$this->assertSame( 'bottom', apply_filters( 'wee_builder_element_defaults', array(), 'popover' )['placement'] );
		$this->assertSame( 'no', apply_filters( 'wee_builder_element_defaults', array(), 'alert' )['dismiss'] );
	}
}
