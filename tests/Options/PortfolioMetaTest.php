<?php
/**
 * Portfolio project options (patch 381).
 *
 * @package WeeCore
 */

use WeeCore\Options\Parity\PortfolioMeta;

class PortfolioMetaTest extends WP_UnitTestCase {

	public function test_clean_follows_the_field_type(): void {
		$choices = array( '' => 'Default', '1' => 'Show', '0' => 'Hide' );

		$this->assertSame( 'https://example.com/a', PortfolioMeta::clean( 'url', ' https://example.com/a ' ) );
		$this->assertSame( '', PortfolioMeta::clean( 'url', 'javascript:alert(1)' ) );
		$this->assertSame( 'Hello', PortfolioMeta::clean( 'text', '<b>Hello</b>' ) );
		$this->assertSame( '0', PortfolioMeta::clean( 'select', '0', $choices ) );
		$this->assertSame( '', PortfolioMeta::clean( 'select', 'nope', $choices ) );
		$this->assertSame( '', PortfolioMeta::clean( 'text', array( 'x' ) ) );
	}

	public function test_video_code_keeps_an_iframe_but_drops_scripts_for_editors(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'author' ) ) );

		$html = PortfolioMeta::clean( 'video', '<iframe src="https://www.youtube.com/embed/x" width="560"></iframe><script>alert(1)</script>' );

		$this->assertStringContainsString( '<iframe', $html );
		$this->assertStringNotContainsString( '<script', $html );
	}

	public function test_show_follows_the_global_option_until_the_project_overrides_it(): void {
		$id = self::factory()->post->create();

		$this->assertTrue( PortfolioMeta::show( $id, 'related', true ) );
		$this->assertFalse( PortfolioMeta::show( $id, 'related', false ) );

		update_post_meta( $id, PortfolioMeta::PREFIX . 'related', '0' );
		$this->assertFalse( PortfolioMeta::show( $id, 'related', true ) );

		update_post_meta( $id, PortfolioMeta::PREFIX . 'related', '1' );
		$this->assertTrue( PortfolioMeta::show( $id, 'related', false ) );
		$this->assertSame( '1', PortfolioMeta::get( $id, 'related' ) );
	}

	public function test_columns_put_the_image_first_and_name_the_terms_like_avada(): void {
		$cols = PortfolioMeta::columns( array( 'cb' => '', 'title' => 'Title', 'taxonomy-weelloow_portfolio_skill' => 'Portfolio Skills', 'date' => 'Date' ) );

		$this->assertSame( array( 'cb', 'weelloow_image', 'title', 'taxonomy-weelloow_portfolio_skill', 'date', 'weelloow_order' ), array_keys( $cols ) );
		$this->assertSame( 'Skills', $cols['taxonomy-weelloow_portfolio_skill'] );
	}

	public function test_tab_has_every_option_with_help_and_dims_are_checked(): void {
		$tab = PortfolioMeta::tab_fields();

		$this->assertSame( count( PortfolioMeta::fields() ), count( $tab ) );
		$this->assertArrayHasKey( 'pf_dims', $tab );
		$this->assertSame( 'btn', $tab['pf_pn_nav'][0] );
		$this->assertSame( 'select', $tab['pf_icons'][0] );
		$this->assertSame( '100%|auto', PortfolioMeta::clean( 'dims', '100%|auto' ) );
		$this->assertSame( '', PortfolioMeta::clean( 'dims', 'x|<b>' ) );
		$this->assertSame( 'Show', PortfolioMeta::default_label( 'pn_nav' ) );
	}
}
