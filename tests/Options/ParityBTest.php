<?php
/**
 * Avada parity, phase B: blog, portfolio, search, pagination, rollover, view counter.
 *
 * @package WeeCore
 */

use WeeCore\Options\Chrome;
use WeeCore\Options\Features;
use WeeCore\Options\Output;
use WeeCore\Options\Parity\Content;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class ParityBTest extends WP_UnitTestCase {

	public function tear_down(): void {
		Store::reset_all();
		Registry::flush();
		Features::reset();
		Chrome::reset();
		remove_all_filters( 'weelloow_view_count' );
		remove_all_filters( 'excerpt_length' );
		remove_all_filters( 'render_block_data' );
		remove_all_filters( 'posts_search' );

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

	public function test_phase_b_fields_load(): void {
		$sections = Registry::sections();

		foreach ( array( 'search' => 'woo_sku', 'extras' => 'pv_mode', 'blog' => 'page_type', 'portfolio' => 'page_type' ) as $sid => $fid ) {
			$this->assertArrayHasKey( $fid, $sections[ $sid ]['fields'], "$sid.$fid missing" );
		}
	}

	public function test_search_meta_and_pagination_css(): void {
		$css = $this->boot( array( 'search' => array( 'res_field_pos' => 'bottom', 'res_layout' => 'medium' ) ) );

		$this->assertStringContainsString( 'body.search main.wp-block-group>.wp-block-search', $css );
		$this->assertStringContainsString( 'body.search .wp-block-post-template>li', $css );
	}

	public function test_pagination_border_and_rollover_gradient(): void {
		$css = $this->boot( array( 'extras' => array( 'pg_border_width' => '2', 'ro_on' => '1', 'ro_grad_top' => '#ff0000', 'ro_grad_bottom' => '#0000ff' ) ) );

		$this->assertStringContainsString( 'border-width:2px', $css );
		$this->assertStringContainsString( 'linear-gradient(to bottom,#ff0000,#0000ff)', $css );
	}

	public function test_fuzzy_views_are_steady_and_in_range(): void {
		Content::fuzzy_views( 100, 200 );

		$a = apply_filters( 'weelloow_view_count', 5, 42 );
		$b = apply_filters( 'weelloow_view_count', 9, 42 );

		$this->assertSame( $a, $b );
		$this->assertGreaterThanOrEqual( 100, $a );
		$this->assertLessThanOrEqual( 200, $a );
	}

	public function test_page_range_sets_mid_size(): void {
		Content::page_range( 4 );

		$block = apply_filters( 'render_block_data', array( 'blockName' => 'core/query-pagination-numbers', 'attrs' => array() ), array(), null );

		$this->assertSame( 4, $block['attrs']['midSize'] );
	}

	public function test_search_excerpt_length_only_on_search(): void {
		Content::search_excerpt( 12 );

		$this->assertSame( 55, apply_filters( 'excerpt_length', 55 ) );

		$this->go_to( home_url( '/?s=test' ) );
		$this->assertSame( 12, apply_filters( 'excerpt_length', 55 ) );
	}

	public function test_sku_search_keeps_password_clause_outside_the_or(): void {
		Content::sku_search();
		global $wpdb;

		$this->go_to( home_url( '/?s=abc' ) );
		$q      = $GLOBALS['wp_query'];
		$search = " AND (((wp_posts.post_title LIKE '%abc%') OR (wp_posts.post_content LIKE '%abc%'))) AND (wp_posts.post_password = '') ";
		$out    = apply_filters( 'posts_search', $search, $q );

		$this->assertStringContainsString( '_sku', $out );
		$this->assertMatchesRegularExpression( "/\\) AND \\(wp_posts\\.post_password = ''\\)\\s*\$/", $out );
		$this->assertNotFalse( $wpdb );
	}

	public function test_date_format_filter_cleans_input(): void {
		$this->assertSame( 'F j, Y', Content::clean_date_format( 'F j, Y' ) );
		$this->assertStringNotContainsString( '<', Content::clean_date_format( 'Y<script>' ) );
	}
}
