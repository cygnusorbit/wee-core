<?php
/**
 * Footer and Background, Avada parity (patch 272).
 *
 * @package WeeCore
 */

use WeeCore\Options\Chrome;
use WeeCore\Options\Features;
use WeeCore\Options\Fields;
use WeeCore\Options\Output;
use WeeCore\Options\Parity\FooterBg;
use WeeCore\Options\Parity\Legacy;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class FooterBgTest extends WP_UnitTestCase {

	public function tear_down(): void {
		Store::reset_all();
		Registry::flush();
		Features::reset();
		Chrome::reset();

		parent::tear_down();
	}

	private function ids( string $section, string $group ): array {
		$out = array();

		foreach ( Registry::sections()[ $section ]['fields'] as $id => $f ) {
			if ( $group === $f['group'] ) {
				$out[] = $id;
			}
		}

		return $out;
	}

	public function test_avada_order(): void {
		$this->assertSame( array( 'note_content', 'widgets_on', 'columns', 'center_content', 'effect', 'copyright', 'copy_center', 'copyright_text' ), array_slice( $this->ids( 'footer', 'content' ), 0, 8 ) );
		$this->assertSame( array( 'note_bg', 'bg_img', 'bg_full', 'bg_repeat', 'bg_position' ), array_slice( $this->ids( 'footer', 'bg_image' ), 0, 5 ) );
		$this->assertSame( array( 'image', 'full', 'repeat', 'color', 'pattern_on', 'pattern' ), array_slice( $this->ids( 'background', 'page' ), 0, 6 ) );
		$this->assertSame( array( 'content_bg', 'content_img', 'content_full', 'content_repeat' ), array_slice( $this->ids( 'background', 'content' ), 0, 4 ) );
		$this->assertSame( 'typography', Registry::sections()['footer']['fields']['head_typo']['type'] );
	}

	public function test_old_values_are_mapped(): void {
		$f = Legacy::footer( array( 'effect' => 'sticky', 'parallax' => '1', 'pad_top' => '40px', 'pad_bottom' => '20px', 'border_width' => '2px', 'copy_align' => 'center', 'copy_pad' => '12px' ) );

		$this->assertSame( 'footer_sticky_with_parallax_bg_image', $f['effect'] );
		$this->assertSame( '40px||20px|', $f['padding'] );
		$this->assertSame( '2', $f['border_width'] );
		$this->assertSame( '1', $f['copy_center'] );
		$this->assertSame( '12px||12px|', $f['copy_pad'] );
		$this->assertSame( 'none', Legacy::footer( array( 'effect' => '' ) )['effect'] );
		$this->assertSame( '1', Legacy::background( array( 'pattern' => 'grid' ) )['pattern_on'] );
	}

	public function test_footer_css(): void {
		$css = FooterBg::footer_css( array( 'columns' => '3', 'effect' => 'footer_parallax_effect', 'divider_on' => '1', 'divider_size' => '2', 'divider_style' => 'dashed', 'divider_color' => '#f00', 'copy_center' => '1', 'copy_border_size' => '3' ) );

		$this->assertStringContainsString( 'grid-template-columns:repeat(3,minmax(0,1fr))', $css );
		$this->assertStringContainsString( 'position:sticky;bottom:0', $css );
		$this->assertStringContainsString( 'border-left:2px dashed #f00', $css );
		$this->assertStringContainsString( '.weelloow-copyright{text-align:center}', $css );
		$this->assertStringContainsString( 'border-top-width:3px', $css );
		$this->assertStringNotContainsString( 'border-left', FooterBg::footer_css( array( 'divider_size' => '2' ) ) );
	}

	public function test_background_css(): void {
		$css = FooterBg::bg_css( array( 'full' => '1', 'pattern_on' => '1', 'pattern' => 'grid' ) );

		$this->assertStringContainsString( 'background-size:cover;background-position:center center', $css );
		$this->assertStringContainsString( 'background-size:24px 24px', $css );
		$this->assertSame( '', FooterBg::bg_css( array( 'pattern' => 'grid' ) ) );
	}

	public function test_new_field_types_render(): void {
		$typo = Fields::render( 'footer', Fields::normalize( 'head_typo', \WeeCore\Options\F::typo( 'T', 'style', array( 'family' => 'head_font' ) ) ), '' );
		$this->assertStringContainsString( 'data-parts="{&quot;family&quot;:&quot;opt[footer][head_font]&quot;}"', $typo );

		$radio = Fields::render( 'footer', Fields::normalize( 'effect', \WeeCore\Options\F::choice( 'E', array( 'a' => 'A', 'b' => 'B' ), 'a', array( 'style' => 'radio', 'choice_desc' => array( 'b' => 'Bee' ) ) ) ), 'b' );
		$this->assertStringContainsString( 'weeo-radios__desc">Bee', $radio );

		$sp = Fields::render( 'footer', Fields::normalize( 'p', \WeeCore\Options\F::sp( 'P', 'style', '.x', 'padding', '', array( 'sides' => array( 0, 2 ) ) ) ), '1px||2px|' );
		$this->assertSame( 2, substr_count( $sp, 'data-weeo-side=' ) );
	}
}
