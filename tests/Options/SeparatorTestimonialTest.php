<?php
/**
 * Builder Elements: Separator icon (size, colour, Separator Circle) and Testimonials Random Order.
 *
 * @package WeeCore
 */

use WeeCore\Options\Features;
use WeeCore\Options\Output;
use WeeCore\Options\Parity\ElementsB;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class SeparatorTestimonialTest extends WP_UnitTestCase {

	public function tear_down(): void {
		Store::reset_all();
		Registry::flush();
		Features::reset();
		parent::tear_down();
	}

	/** @param array<string,string> $builder Builder values. */
	private function css( array $builder ): string {
		Store::reset_all();
		Store::save_all( array( 'builder' => $builder ) );
		Registry::flush();

		return Output::css();
	}

	public function test_separator_circle_size_and_colours(): void {
		$css = $this->css( array( 'separator_circle' => '1', 'separator_icon_size' => '22', 'separator_icon_color' => '#ff0000', 'sep_color' => '#00ff00', 'separator_circle_bg_color' => '#0000ff' ) );

		$this->assertStringContainsString( ':where(.wee-divider__icon){font-size:22px;color:#ff0000}', $css );
		$this->assertStringContainsString( ':where(.wee-divider__icon){padding:.75em;border-radius:50%;border:1px solid #00ff00;background-color:#0000ff}', $css );

		$css = $this->css( array( 'separator_circle' => '0' ) );

		$this->assertStringContainsString( ':where(.wee-divider__icon){font-size:16px}', $css );
		$this->assertStringNotContainsString( 'border-radius:50%;border:1px solid', $css );
	}

	public function test_random_order_hooks_in_only_when_on(): void {
		remove_all_filters( 'wee_builder_render_children' );

		ElementsB::hooks( array( 'testimonials_random' => '0' ) );
		$this->assertFalse( has_filter( 'wee_builder_render_children', array( ElementsB::class, 'shuffle_testimonials' ) ) );

		ElementsB::hooks( array( 'testimonials_random' => '1' ) );
		$this->assertNotFalse( has_filter( 'wee_builder_render_children', array( ElementsB::class, 'shuffle_testimonials' ) ) );
	}

	public function test_testimonials_swap_places_and_nothing_else_moves(): void {
		$kids = array( array( 'type' => 'heading' ) );

		for ( $i = 1; $i <= 6; $i++ ) {
			$kids[] = array( 'type' => 'testimonial', 'id' => 't' . $i );
		}

		$kids[] = array( 'type' => 'button' );
		$seen   = array();

		for ( $run = 0; $run < 40; $run++ ) {
			$out = ElementsB::shuffle_testimonials( $kids, array(), false );

			$this->assertSame( 'heading', $out[0]['type'] );
			$this->assertSame( 'button', $out[7]['type'] );
			$ids = array_column( array_slice( $out, 1, 6 ), 'id' );
			$sorted = $ids;
			sort( $sorted );
			$this->assertSame( array( 't1', 't2', 't3', 't4', 't5', 't6' ), $sorted );
			$seen[ implode( ',', $ids ) ] = true;
		}

		$this->assertGreaterThan( 1, count( $seen ), 'the order changes between page views' );
		$this->assertSame( $kids, ElementsB::shuffle_testimonials( $kids, array(), true ), 'never in the editor' );
		$this->assertSame( array( array( 'type' => 'testimonial' ) ), ElementsB::shuffle_testimonials( array( array( 'type' => 'testimonial' ) ), array(), false ) );
	}
}
