<?php
/**
 * Avada parity, patch 290: Builder Elements phase 1a.
 *
 * @package WeeCore
 */

use WeeCore\Options\Parity\Elements;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class BuilderElementsTest extends WP_UnitTestCase {

	public function set_up(): void {
		parent::set_up();
		Store::reset_all();
		Registry::flush();
	}

	public function test_groups_follow_avada_order(): void {
		$g = array_keys( Registry::sections()['builder']['groups'] );

		$this->assertSame( array( 'alert', 'animations', 'audio', 'posts-grid', 'button', 'carousel', 'chart', 'icon-list', 'column', 'container' ), array_slice( $g, 0, 10 ) );
		// Avada's groups end with Video and Visibility; our own groups follow.
		$v = array_search( 'video', $g, true );
		$this->assertSame( array( 'video', 'visibility', 'general' ), array_slice( $g, $v, 3 ) );
	}

	public function test_button_rows_come_first(): void {
		$ids = array_keys( array_filter( Registry::sections()['builder']['fields'], static fn( $f ) => 'button' === $f['group'] ) );

		$this->assertSame( array( 'button_padding', 'button_span', 'button_type' ), array_slice( $ids, 0, 3 ) );
	}

	public function test_css_is_zero_specificity(): void {
		$css = Elements::css( array( 'button_gradient_top_color' => '#111111', 'button_gradient_bottom_color' => '#222222', 'button_type' => '3d', 'separator_style_type' => 'double|dashed', 'title_style_type' => 'underline dotted' ) );

		$this->assertStringContainsString( ':where(.wee-button){background-color:#111111;background-image:linear-gradient(180deg,#111111 0%,#222222 100%)}', $css );
		$this->assertStringContainsString( 'border-top:1px dashed currentColor;border-bottom:1px dashed currentColor', $css );
		$this->assertStringContainsString( ':where(.wee-heading){padding-bottom:.35em;border-bottom:1px dotted currentColor}', $css );
		$this->assertStringNotContainsString( '}.wee-', $css );
	}

	public function test_column_fallbacks_filter(): void {
		Elements::hooks( array( 'col_width_medium' => '1_1', 'col_width_small' => 'inherit_from_large', 'col_spacing' => '30px', 'd_container_columngap' => '', 'video_controls' => 'no', 'video_preload' => 'none' ) );

		$this->assertSame( array( 'tablet' => '1_1', 'mobile' => '' ), apply_filters( 'wee_builder_column_fallbacks', array() ) );
		$this->assertSame( 30, apply_filters( 'wee_builder_element_defaults', array(), 'container' )['columnGap'] );
		$this->assertFalse( apply_filters( 'wee_builder_element_defaults', array(), 'video' )['controls'] );
		$this->assertSame( 'none', apply_filters( 'wee_builder_video_preload', 'metadata' ) );
	}
}
