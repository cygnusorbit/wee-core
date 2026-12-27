<?php
/**
 * Options > Logo, Avada parity (patch 265).
 *
 * @package WeeCore
 */

use WeeCore\Options\Chrome;
use WeeCore\Options\Features;
use WeeCore\Options\Output;
use WeeCore\Options\Parity\Legacy;
use WeeCore\Options\Parity\Logo;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class LogoTest extends WP_UnitTestCase {

	public function tear_down(): void {
		Store::reset_all();
		Registry::flush();
		Features::reset();
		Chrome::reset();

		parent::tear_down();
	}

	/** @param array<string,array<string,string>> $values Section values. */
	private function boot( array $values ): string {
		Store::save_all( $values );
		Registry::flush();
		Features::reset();
		Chrome::reset();
		Features::run();

		return Output::css();
	}

	public function test_fields_follow_avada_order(): void {
		$logo = Registry::sections()['logo'];
		$ids  = array_keys( $logo['fields'] );

		$this->assertSame(
			array( 'logo_align', 'margin', 'width', 'max_height', 'logo_bg_on', 'logo_bg', 'custom_link', 'head_default', 'logo', 'logo_retina', 'head_sticky', 'sticky_logo', 'sticky_logo_retina', 'head_mobile', 'mobile_logo', 'mobile_logo_retina', 'head_dark', 'dark_logo', 'dark_logo_retina', 'favicon', 'apple_icon', 'android_icon', 'tile_icon' ),
			array_slice( $ids, 0, 23 ) // wee-patch-1431
		
		);
		$this->assertSame( 'choice', $logo['fields']['logo_align']['type'] );
		$this->assertSame( 'spacing', $logo['fields']['margin']['type'] );
		$this->assertSame( array( 'logo_bg_on' => '1' ), $logo['fields']['logo_bg']['depends'] );
		$this->assertArrayNotHasKey( 'margin_top', $logo['fields'] );
		$this->assertArrayNotHasKey( 'logo_margin_x', $logo['fields'] );
	}

	public function test_old_margins_map_to_the_box(): void {
		$this->assertSame( '5px|8px|6px|8px', Legacy::logo( array( 'margin_top' => '5px', 'margin_bottom' => '6px', 'logo_margin_x' => '8px' ) )['margin'] );
		$this->assertSame( '1px|||', Legacy::logo( array( 'margin' => '1px|||', 'margin_top' => '9px' ) )['margin'] );
		$this->assertArrayNotHasKey( 'logo_align', Legacy::logo( array( 'logo_align' => '' ) ) );
	}

	public function test_core_site_logo_gets_sticky_and_mobile_variants(): void {
		$v    = array( 'sticky_logo' => 'https://e.test/s.png', 'sticky_logo_retina' => 'https://e.test/s2.png', 'mobile_logo' => 'https://e.test/m.png' );
		$core = '<div class="wp-block-site-logo"><a href="/" class="custom-logo-link" rel="home"><img width="120" src="l.png" class="custom-logo" alt="x"></a></div>';
		$out  = Logo::decorate( $core, $v );

		$this->assertStringContainsString( 'custom-logo weelloow-logo__img weelloow-logo__img--default', $out );
		$this->assertStringContainsString( 'weelloow-logo__img--sticky', $out );
		$this->assertStringContainsString( 's2.png 2x', $out );
		$this->assertStringContainsString( 'weelloow-logo__img--mobile', $out );
		$this->assertStringContainsString( 'width="120"', substr( $out, (int) strpos( $out, '--sticky' ) ) );
		$this->assertSame( $out, Logo::decorate( $out, $v ) );
		$this->assertSame( $core, Logo::decorate( $core, array() ) );
	}

	public function test_css_for_alignment_margins_background_and_variants(): void {
		$css = $this->boot(
			array(
				'logo' => array(
					'logo'        => 'https://e.test/l.png',
					'sticky_logo' => 'https://e.test/s.png',
					'mobile_logo' => 'https://e.test/m.png',
					'logo_bg_on'  => '1',
					'logo_align'  => 'center',
					'margin'      => '10px|0px|10px|0px',
				),
			)
		);

		$this->assertStringContainsString( 'header .wp-block-site-logo,header .weelloow-logo{margin-left:auto;margin-right:auto', $css );
		$this->assertStringContainsString( 'margin-top:10px', $css );
		$this->assertStringContainsString( 'background:var(--wee-color-primary);padding:8px 14px', $css );
		$this->assertStringContainsString( '.is-stuck .weelloow-logo__img--sticky', $css );
		$this->assertStringContainsString( '@media(max-width:600px)', $css );
	}

	public function test_dark_logo_is_added_and_swapped_in_dark_mode(): void {
		$this->assertStringContainsString( 'weelloow-logo__img--dark', Logo::extras( array( 'dark_logo' => 'https://e.test/d.png' ) ) );
		$this->assertStringContainsString( ':root[data-wee-theme="dark"] .weelloow-logo__img--dark{display:block!important}', Logo::css( array( 'dark_logo' => 'https://e.test/d.png' ) ) );
		$this->assertStringNotContainsString( '--dark', Logo::css( array() ) );
	}

	public function test_logo_background_off_writes_no_background(): void {
		$css = $this->boot( array( 'logo' => array( 'logo_bg' => '#ff0000' ) ) );

		$this->assertStringNotContainsString( '#ff0000', $css );
	}

	public function test_logo_fills_the_wee_builder_site_logo_element(): void {
		$hdr  = '<header><div class="wee-site-logo wee-n-1"><a class="wee-site-logo__link" href="/" rel="home"><span class="wee-site-logo__title">Site</span></a></div><nav>n</nav></header>';
		$out  = Logo::place( $hdr, array( 'show_title' => '0' ), '<a class="weelloow-logo" href="/"><img src="l.png"></a>' );

		$this->assertStringContainsString( '<div class="wee-site-logo wee-n-1"><a class="weelloow-logo"', $out );
		$this->assertStringNotContainsString( 'wee-site-logo__title', $out );
		$this->assertSame( '<header><nav>n</nav></header>', Logo::place( '<header><nav>n</nav></header>', array(), '<a class="weelloow-logo"></a>' ) );
	}

	public function test_wee_builder_custom_logo_gets_variants_but_title_does_not(): void {
		$v   = array( 'mobile_logo' => 'https://e.test/m.png' );
		$img = '<div class="wee-site-logo"><a class="wee-site-logo__link" href="/"><img class="wee-site-logo__img" src="c.png"></a></div>';
		$txt = '<div class="wee-site-logo"><a class="wee-site-logo__link" href="/"><span class="wee-site-logo__title">Site</span></a></div>';

		$this->assertStringContainsString( 'wee-site-logo__img weelloow-logo__img weelloow-logo__img--default', Logo::decorate( $img, $v ) );
		$this->assertSame( $txt, Logo::decorate( $txt, $v ) );
	}

	public function test_header_logo_markup_has_the_variants(): void {
		$this->boot( array( 'logo' => array( 'logo' => 'https://e.test/l.png', 'mobile_logo' => 'https://e.test/m.png' ) ) );

		$html = Features::render_block( '<header class="wp-block-template-part"><p class="wp-block-site-title">Site</p></header>', array( 'blockName' => 'core/template-part', 'attrs' => array( 'slug' => 'header', 'theme' => get_stylesheet() ) ) );

		$this->assertStringContainsString( 'weelloow-logo__img--default', $html );
		$this->assertStringContainsString( 'weelloow-logo__img--mobile', $html );
	}
}
