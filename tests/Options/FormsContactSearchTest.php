<?php
/**
 * Avada parity, patch 281: Forms, Contact Template, Search.
 *
 * @package WeeCore
 */

use WeeCore\Options\Captcha;
use WeeCore\Options\Contact;
use WeeCore\Options\Features;
use WeeCore\Options\Output;
use WeeCore\Options\Parity\FormsX;
use WeeCore\Options\Parity\Legacy;
use WeeCore\Options\Parity\Map;
use WeeCore\Options\Parity\SearchX;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class FormsContactSearchTest extends WP_UnitTestCase {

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

	/** @return array<int,string> Field ids of one sub-tab, in order. */
	private function rows( string $sid, string $group ): array {
		$out = array();

		foreach ( Registry::sections()[ $sid ]['fields'] as $fid => $f ) {
			if ( $group === $f['group'] ) {
				$out[] = $fid;
			}
		}

		return $out;
	}

	public function test_rows_follow_avada_order(): void {
		$this->assertSame( array( 'note_styling', 'height', 'input_font', 'input_bg', 'input_text', 'border_width', 'border_color', 'focus', 'radius', 'form_views', 'views_counting', 'date_l10n' ), array_slice( $this->rows( 'forms', 'styling' ), 0, 12 ) );
		$this->assertSame( array( 'ts_site', 'ts_secret', 'ts_appearance', 'ts_theme', 'ts_size', 'ts_lang', 'captcha_comments' ), array_slice( $this->rows( 'forms', 'turnstile' ), 0, 7 ) );
		$this->assertSame( array( 'rc_version', 'rc_site', 'rc_secret', 'rc_theme', 'rc_score', 'rc_badge', 'rc_login', 'rc_comments' ), array_slice( $this->rows( 'forms', 'recaptcha' ), 0, 8 ) );
		$this->assertSame( array( 'note_form', 'recipient', 'comment_pos', 'privacy_on', 'privacy_label' ), array_slice( $this->rows( 'contact', 'form' ), 0, 5 ) );
		$this->assertSame( 'map_api', $this->rows( 'contact', 'map' )[1] );
		$this->assertSame( array( 'limit_types', 'types', 'titles_only', 'woo_sku', 'form_design', 'live' ), array_slice( $this->rows( 'search', 'form' ), 0, 6 ) );
		$this->assertSame( 'res_field_pos', $this->rows( 'search', 'page' )[11] );
		$this->assertArrayNotHasKey( 'rc_hide_badge', Registry::sections()['forms']['fields'] );
	}

	public function test_legacy_values_keep_their_meaning(): void {
		$f = Legacy::forms( array( 'radius' => '6px', 'border_width' => '2px', 'ts_appearance' => 'execute', 'ts_lang' => 'de', 'rc_hide_badge' => '1', 'captcha_comments' => '1', 'rc_on' => '1' ) );
		$this->assertSame( '6', $f['radius'] );
		$this->assertSame( '2px|2px|2px|2px', $f['border_width'] );
		$this->assertSame( 'interaction-only', $f['ts_appearance'] );
		$this->assertSame( 'de-de', $f['ts_lang'] );
		$this->assertSame( 'hide', $f['rc_badge'] );
		$this->assertSame( '1', $f['rc_comments'] );

		$c = Legacy::contact( array( 'map_type' => 'k', 'map_height' => '300px' ) );
		$this->assertSame( 'satellite', $c['map_type'] );
		$this->assertSame( '100%|300px', $c['map_dims'] );

		$s = Legacy::search( array( 'posts' => '0', 'pages' => '1', 'form_design' => 'pill', 'res_columns' => '3', 'res_gap' => '2rem', 'res_hide_thumb' => '1', 'res_meta' => 'date', 'res_page_type' => 'prevnext' ) );
		$this->assertSame( 'page', $s['types'] );
		$this->assertSame( '1', $s['limit_types'] );
		$this->assertSame( 'pill', $s['form_shape'] );
		$this->assertSame( 'classic', $s['form_design'] );
		$this->assertSame( 'grid', $s['res_layout'] );
		$this->assertSame( '32', $s['res_gap'] );
		$this->assertSame( '0', $s['res_featured'] );
		$this->assertSame( 'date', $s['res_meta_items'] );
		$this->assertSame( 'numbers', $s['res_page_type'] );
	}

	public function test_forms_css_badge_and_views(): void {
		$css = $this->boot( array( 'forms' => array( 'border_width' => '1px|2px|3px|4px', 'radius' => '8', 'rc_badge' => 'hide' ) ) );

		$this->assertStringContainsString( 'border-width:1px 2px 3px 4px', $css );
		$this->assertStringContainsString( 'border-radius:8px', $css );
		$this->assertStringContainsString( '.grecaptcha-badge{visibility:hidden!important}', $css );

		update_option( FormsX::VIEWS, 0 );
		$this->boot( array( 'forms' => array( 'form_views' => 'page_load' ) ) );
		FormsX::view_mark();
		$this->assertSame( 1, FormsX::views() );
		$this->boot( array( 'forms' => array( 'form_views' => 'ajax' ) ) );
		$this->assertStringContainsString( 'weelloow_form_view', FormsX::view_mark() );
	}

	public function test_turnstile_language_select_reaches_the_widget(): void {
		Store::save_all( array( 'forms' => array( 'ts_on' => '1', 'ts_site' => 'k', 'ts_secret' => 's', 'ts_appearance' => 'interaction-only', 'ts_lang' => 'fr-fr' ) ) );
		Registry::flush();
		$html = Captcha::widget();

		$this->assertStringContainsString( 'data-appearance="interaction-only"', $html );
		$this->assertStringContainsString( 'data-language="fr-fr"', $html );
	}

	public function test_contact_comment_position_and_html_label(): void {
		$v    = array_merge( Store::values()['contact'], array( 'enabled' => '1', 'comment_pos' => 'above', 'privacy_on' => '1', 'privacy_label' => 'I <strong>agree</strong> to the {privacy}' ) );
		$html = Contact::form( $v );

		$this->assertLessThan( strpos( $html, 'weelloow-c-name' ), strpos( $html, 'weelloow-c-message' ) );
		$this->assertStringContainsString( '<strong>agree</strong>', $html );

		$below = Contact::form( array_merge( $v, array( 'comment_pos' => 'below' ) ) );
		$this->assertGreaterThan( strpos( $below, 'weelloow-c-email' ), strpos( $below, 'weelloow-c-message' ) );
	}

	public function test_map_modes(): void {
		$v = Store::values()['contact'];

		$this->assertStringContainsString( 'maps.google.com/maps?q=Paris', Map::html( array_merge( $v, array( 'map_address' => 'Paris', 'map_type' => 'satellite' ) ) ) );
		$this->assertStringContainsString( 'maps/embed/v1/place?key=abc', Map::html( array_merge( $v, array( 'map_api' => 'abc', 'map_api_type' => 'embed', 'map_address' => 'Paris' ) ) ) );

		$js = Map::html( array_merge( $v, array( 'map_api' => 'abc', 'map_api_type' => 'js', 'map_addresses' => 'Paris|latlng=1,2', 'map_pin_anim' => '0' ) ) );
		$this->assertStringContainsString( 'weelloow-gmap', $js );
		$this->assertStringContainsString( '&quot;pinAnimation&quot;:false', $js );
		$this->assertStringContainsString( 'data-api="https://maps.googleapis.com/maps/api/js?key=abc', $js );

		$css = Map::css( array_merge( $v, array( 'map_dims' => '80%|300px', 'map_margin_top' => '55px' ) ) );
		$this->assertStringContainsString( 'width:80%', $css );
		$this->assertStringContainsString( 'height:300px', $css );
		$this->assertStringContainsString( 'margin-top:55px', $css );
	}

	public function test_search_options(): void {
		$page = self::factory()->post->create( array( 'post_type' => 'page', 'post_title' => 'needle page' ) );
		$css  = $this->boot( array( 'search' => array( 'limit_types' => '1', 'types' => 'page', 'res_layout' => 'grid', 'res_columns' => '2', 'res_gap' => '30', 'res_field_pos' => 'hidden', 'live' => '1', 'live_type' => '1' ) ) );

		$this->go_to( home_url( '/?s=needle' ) );
		$this->assertSame( array( 'page' ), get_query_var( 'post_type' ) );
		$this->assertStringContainsString( 'repeat(2,minmax(0,1fr));gap:30px', $css );
		$this->assertStringContainsString( 'body.search main .wp-block-search{display:none}', $css );
		$this->assertTrue( Features::js_options()['search']['liveType'] );

		$item = SearchX::title( '<h2>t</h2>', $page );
		$this->assertStringContainsString( 'weelloow-meta', $item );
	}
}
