<?php
/**
 * Avada parity, patch 283: Privacy & Consent.
 *
 * @package WeeCore
 */

use WeeCore\Options\Features;
use WeeCore\Options\Fields;
use WeeCore\Options\Output;
use WeeCore\Options\Parity\Legacy;
use WeeCore\Options\Parity\Privacy;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class PrivacyTest extends WP_UnitTestCase {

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

	public function test_rows_follow_avada_order(): void {
		$ids = array_keys( Registry::sections()['privacy']['fields'] );

		$this->assertSame( array( 'note_privacy', 'fonts_mode', 'embed_gate', 'days', 'embed_types', 'embed_defaults', 'info_embeds' ), array_slice( $ids, 0, 7 ) );
		$this->assertSame( 'decline', $ids[68] );
		$this->assertArrayNotHasKey( 'cat_on', Registry::sections()['privacy']['fields'] );
	}

	public function test_rows_field_is_cleaned(): void {
		$cols = array(
			'type'  => array( 'select', 'Type', array( 'embeds' => 'Embeds' ) ),
			'title' => array( 'text', 'Title' ),
			'on'    => array( 'toggle', 'On' ),
		);
		$out  = json_decode( Fields::clean_rows( '[{"type":"bogus","title":"<b>Hi</b>","on":"1","x":"y"},{"type":"embeds"},"junk"]', $cols ), true );

		$this->assertSame( array( 'type' => '', 'title' => 'Hi', 'on' => '1' ), $out[0] );
		$this->assertSame( 'embeds', $out[1]['type'] );
		$this->assertCount( 2, $out );
	}

	public function test_embed_types_are_gated_with_placeholders(): void {
		$v    = array_merge( Store::values()['privacy'], array( 'embed_gate' => '1', 'embed_types' => 'youtube,gmaps' ) );
		$html = '<iframe src="https://www.youtube.com/embed/a"></iframe><iframe src="https://player.vimeo.com/video/1"></iframe><iframe src="https://www.google.com/maps/embed?pb=1"></iframe>';
		$out  = Privacy::gate( $html, $v );

		$this->assertStringContainsString( 'data-type="youtube"', $out );
		$this->assertStringContainsString( 'data-type="gmaps"', $out );
		$this->assertStringContainsString( '<iframe src="https://player.vimeo.com/video/1"></iframe>', str_replace( '<template>', '', $out ) );
		$this->assertSame( $out, Privacy::gate( $out, $v ) );
		$this->assertSame( $html, Privacy::gate( $html, array_merge( $v, array( 'embed_gate' => '0' ) ) ) );
		$this->assertSame( 'twitter', Privacy::type_of( 'https://platform.twitter.com/embed' ) );
		$this->assertSame( '', Privacy::type_of( 'https://evilyoutube.com/x' ) );
	}

	public function test_bar_settings_panel_and_consent_mode(): void {
		$v = array_merge(
			Store::values()['privacy'],
			array(
				'enabled'        => '1',
				'embed_gate'     => '1',
				'embed_types'    => 'youtube,google_analytics_storage,google_ad_storage,hubspot',
				'more'           => '1',
				'more_style'     => 'button',
				'content_layout' => 'tabs',
				'consent_cats'   => '[{"type":"necessary","title":"Needed","description":""},{"type":"embeds","title":"","description":""},{"type":"tracking","title":"Ads","description":"<p>About ads</p>"}]',
				'accept_all'     => '1',
				'show_decline'   => '1',
				'show_lifespan'  => '1',
				'group_toggle'   => '1',
			)
		);
		$bar = Privacy::bar( $v );

		$this->assertStringContainsString( 'weelloow-cookie__prefs', $bar );
		$this->assertStringContainsString( 'role="tablist"', $bar );
		$this->assertStringContainsString( 'data-consent-key="youtube"', $bar );
		$this->assertStringContainsString( 'data-consent-key="google_ad_storage"', $bar );
		$this->assertStringContainsString( 'data-consent-key="hubspot"', $bar );
		$this->assertStringContainsString( 'weelloow_consent', $bar );
		$this->assertStringContainsString( 'weelloow-cookie__all', $bar );
		$this->assertStringContainsString( 'weelloow-cc__group', $bar );
		$this->assertStringContainsString( '<p>About ads</p>', $bar );

		$mode = Privacy::consent_mode( $v );
		$this->assertStringContainsString( 'gtag("consent","default"', $mode );
		$this->assertStringContainsString( 'ad_storage', $mode );
		$this->assertSame( '', Privacy::consent_mode( array_merge( $v, array( 'embed_gate' => '0' ) ) ) );
	}

	public function test_legacy_values(): void {
		$p = Legacy::privacy( array( 'enabled' => '1', 'accept' => 'Accept', 'days' => '730', 'pad' => '10px 20px', 'cat_on' => '1', 'cat_an_code' => '<script>x</script>', 'embed_gate' => '0' ) );

		$this->assertSame( '366', $p['days'] );
		$this->assertSame( '10px|20px|10px|20px', $p['pad'] );
		$this->assertSame( '1', $p['more'] );
		$this->assertSame( '1', $p['embed_gate'] );
		$this->assertSame( '', $p['embed_types'] );
		$this->assertSame( '1', $p['accept_all'] );
		$this->assertSame( 'Accept', $p['accept_all_text'] );
		$this->assertSame( 'OK', $p['accept'] );
	}

	public function test_bar_reaches_the_footer_and_script_options(): void {
		$css = $this->boot( array( 'privacy' => array( 'enabled' => '1', 'pad' => '5px|6px|7px|8px', 'link_hover' => '#ff0000', 'embed_types' => 'youtube' ) ) );

		remove_action( 'wp_footer', 'the_block_template_skip_link' ); // Deprecated in WordPress 6.4, still hooked by core.
		ob_start();
		do_action( 'wp_footer' );
		$out = (string) ob_get_clean();

		$this->assertStringContainsString( 'weelloow-cookie--v2', $out );
		$this->assertStringContainsString( '.weelloow-cookie--v2{padding:5px 6px 7px 8px}', $css );
		$this->assertStringContainsString( '.weelloow-cookie--v2 a:hover{color:#ff0000}', $css );
		$js = Features::js_options()['privacy'];
		$this->assertTrue( $js['v2'] );
		$this->assertSame( array( 'youtube' ), $js['types'] );
	}
}
