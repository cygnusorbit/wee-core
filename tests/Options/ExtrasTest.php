<?php
/**
 * Avada parity, patch 285: Extras.
 *
 * @package WeeCore
 */

use WeeCore\Options\Features;
use WeeCore\Options\Output;
use WeeCore\Options\Parity\Extras;
use WeeCore\Options\Parity\Legacy;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class ExtrasTest extends WP_UnitTestCase {

	public function set_up(): void {
		parent::set_up();
		Store::reset_all();
		Registry::flush();
	}

	/** @param array<string,array<string,string>> $values Values. */
	private function boot( array $values ): string {
		Store::save_all( $values );
		Registry::flush();
		Features::reset();
		Features::run();

		return Output::css();
	}

	/** @return array<int,string> */
	private function rows( string $group ): array {
		$out = array();

		foreach ( Registry::sections()['extras']['fields'] as $fid => $f ) {
			if ( $group === $f['group'] ) {
				$out[] = $fid;
			}
		}

		return $out;
	}

	public function test_sub_tabs_follow_avada_order(): void {
		$this->assertSame( array( 'misc', 'transitions', 'related', 'rollover', 'pagination', 'grid', 'totop', 'views' ), array_keys( Registry::sections()['extras']['groups'] ) );
		$this->assertSame( array( 'img_placeholder', 'ex_base', 'ex_more_on', 'ex_more', 'ex_more_link', 'avatar', 'page_comments', 'page_featured', 'nofollow', 'new_tab', 'scrollbar_on' ), array_slice( $this->rows( 'misc' ), 0, 11 ) );
		$this->assertSame( array( 'pt_effect', 'pt_ms', 'pt_exclude' ), array_slice( $this->rows( 'transitions' ), 0, 3 ) );
		$this->assertSame( 'totop_down_only', $this->rows( 'totop' )[12] );
		$this->assertContains( 'top_at', $this->rows( 'totop' ) );
		$this->assertArrayNotHasKey( 'back_to_top', Registry::sections()['footer']['fields'] );
		$this->assertArrayNotHasKey( 'new_tab', Registry::sections()['social']['fields'] );
	}

	public function test_legacy_values(): void {
		$e = Legacy::extras( array( 'pt_on' => '1', 'pt_type' => 'up', 'rel_layout' => '2', 'ro_on' => '1', 'ro_icon' => '+', 'ro_bg' => 'rgba(0,0,0,.5)', 'avatar' => 'round', 'pg_pad' => '4px 10px', 'pg_radius' => '6px', 'gm_sep_style' => 'dashed', 'pv_on' => '1', 'pv_skip_admins' => '1', 'pv_fuzzy_min' => '5', 'pv_fuzzy_max' => '9' ) );

		$this->assertSame( 'slide_up', $e['pt_effect'] );
		$this->assertSame( '2', $e['rel_columns'] );
		$this->assertSame( 'link', $e['ro_icon'] );
		$this->assertSame( 'rgba(0,0,0,.5)', $e['ro_grad_top'] );
		$this->assertSame( 'circle', $e['avatar'] );
		$this->assertSame( '10px|4px', $e['pg_pad'] );
		$this->assertSame( '6', $e['pg_radius'] );
		$this->assertSame( 'single|dashed', $e['gm_sep_style'] );
		$this->assertSame( 'page_load', $e['pv_method'] );
		$this->assertSame( 'non_admins', $e['pv_counting'] );
		$this->assertSame( '9||5|', $e['pv_fuzzy'] );

		$x = Legacy::extras_cross( array( 'footer' => array( 'back_to_top' => '1', 'top_side' => 'left', 'top_bg' => '#111111', 'top_label' => 'Up' ), 'advanced' => array( 'duplicate_post' => '0' ) ) );
		$this->assertSame( 'desktop_and_mobile', $x['extras']['totop_status'] );
		$this->assertSame( 'left_floating', $x['extras']['totop_position'] );
		$this->assertSame( '#111111', $x['extras']['totop_bg'] );
		$this->assertSame( 'Up', $x['extras']['totop_text'] );
		$this->assertSame( '0', $x['extras']['clone_on'] );
	}

	public function test_css_and_totop(): void {
		$css = $this->boot( array( 'extras' => array( 'pt_effect' => 'zoom', 'pt_exclude' => 'header', 'scrollbar_on' => '1', 'scroll_thumb' => '#ff0000', 'pg_sizing' => 'width_height', 'pg_box' => '40', 'totop_status' => 'mobile', 'totop_text' => 'Top', 'gm_sep_style' => 'shadow' ) ) );

		$this->assertStringContainsString( '@view-transition{navigation:auto}', $css );
		$this->assertStringContainsString( 'view-transition-name:weelloow-header', $css );
		$this->assertStringContainsString( 'scrollbar-color:#ff0000', $css );
		$this->assertStringContainsString( 'min-width:40px;height:40px', $css );
		$this->assertStringContainsString( '@media(min-width:801px){.weelloow-totop{display:none!important}}', $css );
		$this->assertStringContainsString( 'box-shadow:0 -6px 6px -6px', $css );

		remove_action( 'wp_footer', 'the_block_template_skip_link' ); // Deprecated in WordPress 6.4, still hooked by core.
		ob_start();
		do_action( 'wp_footer' );
		$out = (string) ob_get_clean();
		$this->assertStringContainsString( 'weelloow-totop__text">Top', $out );
	}

	public function test_rollover_placeholder_and_related(): void {
		$cat = self::factory()->category->create();
		$a   = self::factory()->post->create( array( 'post_title' => 'Alpha', 'post_category' => array( $cat ) ) );
		self::factory()->post->create( array( 'post_title' => 'Beta', 'post_category' => array( $cat ) ) );
		$this->boot( array( 'extras' => array( 'ro_on' => '1', 'ro_icon' => 'link', 'img_placeholder' => '1', 'rel_layout' => 'title_below_image', 'rel_autoplay' => '1' ) ) );

		$img = Extras::image( $a, true, 'large', false );
		$this->assertStringContainsString( 'weelloow-ph', $img );
		$this->assertStringContainsString( 'weelloow-ro--left', $img );
		$this->assertStringContainsString( 'weelloow-ro__link', $img );

		$rel = Extras::related( $a, 'post', 'category', 'Related' );
		$this->assertStringContainsString( 'weelloow-rel__title', $rel );
		$this->assertStringContainsString( 'Beta', $rel );
		$this->assertStringContainsString( '&quot;autoplay&quot;:true', $rel );

		$this->boot( array( 'extras' => array( 'img_placeholder' => '0' ) ) );
		$this->assertSame( '', Extras::image( $a, true, 'large', false ) );
	}

	public function test_visitors_fuzzy_and_real(): void {
		$p = self::factory()->post->create();
		$v = array( 'pv_mode' => 'fuzzy', 'pv_fuzzy' => '7||7|' );
		$this->assertSame( 7, \WeeCore\Options\Parity\Extras::visitors( 1, array( 'pv_mode' => 'fuzzy', 'pv_fuzzy' => '7px||7px|' ), false ) );
		$this->assertSame( 7, Extras::visitors( $p, $v, false ) );

		$_SERVER['REMOTE_ADDR'] = '10.0.0.1';
		$this->assertSame( 1, Extras::visitors( $p, array( 'pv_mode' => 'real', 'vis_hash' => '1' ), true ) );
		$_SERVER['REMOTE_ADDR'] = '10.0.0.2';
		$this->assertSame( 2, Extras::visitors( $p, array( 'pv_mode' => 'real', 'vis_hash' => '1' ), true ) );
	}
}
