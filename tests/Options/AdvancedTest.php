<?php
/**
 * Avada parity, patch 286: Advanced.
 *
 * @package WeeCore
 */

use WeeCore\Options\Features;
use WeeCore\Options\Output;
use WeeCore\Options\Parity\Advanced;
use WeeCore\Options\Parity\Legacy;
use WeeCore\Options\Parity\Privacy;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class AdvancedTest extends WP_UnitTestCase {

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

		foreach ( Registry::sections()['advanced']['fields'] as $fid => $f ) {
			if ( $group === $f['group'] ) {
				$out[] = $fid;
			}
		}

		return $out;
	}

	public function test_rows_follow_avada_order(): void {
		$this->assertSame( 'block_styles', $this->rows( 'features' )[24] );
		$this->assertSame( array( 'snippets', 'head_code', 'body_code', 'footer_code' ), array_slice( $this->rows( 'code' ), 0, 4 ) );
		$this->assertSame( array( 'pt_slider', 'pt_elastic', 'pt_forms', 'pt_offcanvas', 'enabled', 'pt_faq' ), array_slice( $this->rows( 'posttypes' ), 0, 6 ) );
		$this->assertArrayNotHasKey( 'snip1_on', Registry::sections()['advanced']['fields'] );
		$this->assertArrayNotHasKey( 'enabled', Registry::sections()['portfolio']['fields'] );
	}

	public function test_legacy_snippets(): void {
		$a    = Legacy::advanced( array( 'disable_xmlrpc' => '0', 'snip1_on' => '1', 'snip1_label' => 'GA', 'snip1_where' => 'head', 'snip1_cat' => 'analytics', 'snip1_code' => '<script>ga()</script>', 'snip2_on' => '0', 'snip2_code' => 'x' ) );
		$rows = json_decode( $a['snippets'], true );

		$this->assertCount( 1, $rows );
		$this->assertSame( 'statistics', $rows[0]['category'] );
		$this->assertSame( 'head', $rows[0]['placement'] );
		$this->assertSame( '', $a['fa_subsets'] );
		$this->assertSame( '1', $a['pt_elastic'] );
	}

	public function test_snippets_and_consent(): void {
		$snips = wp_json_encode(
			array(
				array( 'label' => 'Stats', 'code' => '<script>window.s=1</script>', 'category' => 'statistics', 'placement' => 'head', 'lifespan' => '1 year', 'snippet_description' => 'Counts visits', 'block_type' => 'hard_block', 'prechecked' => '1' ),
				array( 'label' => 'Always', 'code' => '<!-- always -->', 'category' => 'no_group', 'placement' => 'body_close', 'lifespan' => '', 'snippet_description' => '', 'block_type' => 'hard_block', 'prechecked' => '0' ),
			)
		);
		$this->boot( array( 'advanced' => array( 'snippets' => $snips ), 'privacy' => array( 'embed_gate' => '1' ) ) );

		ob_start();
		do_action( 'wp_head' );
		$head = (string) ob_get_clean();
		ob_start();
		do_action( 'wp_footer' );
		$foot = (string) ob_get_clean();

		$key = Advanced::snippets()[0]['key'];
		$this->assertStringNotContainsString( 'window.s=1', $head );
		$this->assertStringContainsString( 'data-cat="' . $key . '"', $foot );
		$this->assertStringContainsString( '<!-- always -->', $foot );
		$this->assertContains( $key, Privacy::js( Store::values()['privacy'] )['defaults'] );

		$items = Privacy::items( 'statistics', Store::values()['privacy'] );
		$this->assertSame( 'Stats', $items[0]['label'] );
		$this->assertSame( '1 year', $items[0]['life'] );
	}

	public function test_feature_switches(): void {
		$css = $this->boot( array( 'advanced' => array( 'dropdown_styles' => '1', 'mobile_hovers' => '0', 'css_outlines' => '0', 'meta_sep' => '|', 'block_styles' => 'auto', 'lang_updates' => '0' ) ) );

		$this->assertStringContainsString( 'appearance:none', $css );
		$this->assertStringContainsString( '@media(hover:none)', $css );
		$this->assertStringContainsString( ':focus:not(:focus-visible){outline:none}', $css );
		$this->assertSame( '|', apply_filters( 'document_title_separator', '-' ) );
		$this->assertTrue( apply_filters( 'should_load_separate_core_block_assets', false ) );
		$this->assertFalse( apply_filters( 'auto_update_translation', true ) );
	}
}
