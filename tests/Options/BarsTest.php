<?php
/**
 * Page Title Bar, Breadcrumbs and Sliding Bar, Avada parity (patch 269).
 *
 * @package WeeCore
 */

use WeeCore\Options\Chrome;
use WeeCore\Options\Features;
use WeeCore\Options\Output;
use WeeCore\Options\Parity\Bars;
use WeeCore\Options\Parity\Legacy;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class BarsTest extends WP_UnitTestCase {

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

	private function first_ids( string $section, int $n ): array {
		return array_slice( array_keys( Registry::sections()[ $section ]['fields'] ), 0, $n );
	}

	public function test_fields_follow_avada_order(): void {
		$this->assertSame( array( 'note_tpl', 'enabled', 'bar_extra', 'headings', 'head_style', 'full_width', 'height', 'height_mobile', 'bg', 'border_color', 'title_size', 'title_line_height', 'text', 'sub_size', 'sub_color', 'align', 'head_bg', 'bg_img', 'bg_img_retina', 'bg_full', 'parallax', 'fade' ), $this->first_ids( 'titlebar', 22 ) );
		$this->assertSame( array( 'on_mobile', 'prefix', 'home_label', 'separator', 'font_size', 'text', 'link_hover', 'prefix_color', 'current_color', 'sep_color', 'show_cats', 'show_archive', 'show_current' ), $this->first_ids( 'breadcrumbs', 13 ) );
		$this->assertSame( array( 'note_off', 'enabled', 'on_mobile', 'open', 'position', 'width', 'sticky', 'columns', 'col_align', 'padding', 'text_align', 'head_style', 'toggle_style', 'bg', 'divider', 'toggle_color', 'heading_size', 'heading_color', 'text', 'link', 'link_hover', 'border_on' ), $this->first_ids( 'sliding', 22 ) );

		$tb = Registry::sections()['titlebar']['fields'];
		$this->assertSame( 'select', $tb['enabled']['type'] );
		$this->assertSame( array(), $tb['height']['depends'] );
		$this->assertArrayNotHasKey( 'hide_title', $tb );
		$this->assertArrayNotHasKey( 'sep_custom', Registry::sections()['breadcrumbs']['fields'] );
		$this->assertSame( 'spacing', Registry::sections()['sliding']['fields']['padding']['type'] );
	}

	public function test_old_values_are_mapped(): void {
		$this->assertSame( '0', Legacy::titlebar( array( 'hide_title' => '1' ) )['headings'] );
		$this->assertSame( "\u{BB}", Legacy::breadcrumbs( array( 'separator' => 'raquo' ) )['separator'] );
		$this->assertSame( '::', Legacy::breadcrumbs( array( 'separator' => 'slash', 'sep_custom' => '::' ) )['separator'] );
		$this->assertSame( '0', Legacy::breadcrumbs( array( 'enabled' => '1', 'hide_mobile' => '1' ) )['on_mobile'] );
		$this->assertSame( '1', Legacy::breadcrumbs( array( 'enabled' => '1' ) )['on_mobile'] );
		$this->assertSame( '1', Legacy::sliding( array( 'enabled' => '1' ) )['on_mobile'] );
		$this->assertSame( '12px|12px|12px|12px', Legacy::sliding( array( 'padding' => '12px' ) )['padding'] );
	}

	public function test_separator_is_safe_text(): void {
		$this->assertSame( '/', Bars::sep( 'slash' ) );
		$this->assertSame( 'xht', Bars::sep( 'x}html{outline' ) );
		$this->assertSame( '>', Bars::sep( '>' ) );
	}

	public function test_title_bar_content_only_and_headings_off(): void {
		$page = self::factory()->post->create( array( 'post_type' => 'page', 'post_title' => 'Bar page' ) );
		$this->boot( array( 'titlebar' => array( 'enabled' => 'content', 'align' => 'right', 'headings' => '0' ), 'breadcrumbs' => array( 'enabled' => '1', 'hide_on_front' => '0' ) ) );
		$this->go_to( get_permalink( $page ) );

		$html = Chrome::after_header();
		$this->assertStringContainsString( 'weelloow-titlebar--content-only', $html );
		$this->assertStringContainsString( 'weelloow-titlebar--right', $html );
		$this->assertStringNotContainsString( 'weelloow-titlebar__title', $html );
		$this->assertStringContainsString( 'weelloow-titlebar__extra', $html );
	}

	public function test_sliding_bar_markup_and_css(): void {
		$v    = array( 'enabled' => '1', 'on_mobile' => '0', 'content' => 'Hi', 'position' => 'right', 'width' => '320px', 'toggle_style' => 'circle', 'label' => 'Info', 'divider' => '#123456', 'border_on' => '1' );
		$html = Bars::sliding_html( $v );
		$css  = Bars::sliding_css( $v );

		$this->assertStringContainsString( 'weelloow-sliding--right weelloow-sliding--t-circle', $html );
		$this->assertStringContainsString( 'weelloow-sliding__close', $html );
		$this->assertStringContainsString( 'width:320px', $css );
		$this->assertStringContainsString( '@media(max-width:640px){.weelloow-sliding{display:none}}', $css );
		$this->assertStringContainsString( 'column-rule:1px solid #123456', $css );
		$this->assertStringContainsString( 'border-left:1px solid #123456', $css );
		$this->assertSame( '', Bars::sliding_css( array( 'enabled' => '0', 'on_mobile' => '0' ) ) );
	}

	public function test_breadcrumbs_hidden_on_mobile_by_default(): void {
		$this->assertStringContainsString( '@media(max-width:640px){.weelloow-breadcrumbs,.weelloow-crumbbar{display:none}}', Bars::crumbs_css( array() ) );
		$this->assertSame( '', Bars::crumbs_css( array( 'on_mobile' => '1' ) ) );
	}
}
