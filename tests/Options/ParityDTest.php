<?php
/**
 * Avada parity, phase D: consent design and embeds, forms, contact, snippets, maintenance, sign-in pages, media.
 *
 * @package WeeCore
 */

use WeeCore\Options\Captcha;
use WeeCore\Options\Chrome;
use WeeCore\Options\Contact;
use WeeCore\Options\Features;
use WeeCore\Options\Maintenance;
use WeeCore\Options\Output;
use WeeCore\Options\Parity\Consent;
use WeeCore\Options\Parity\System;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class ParityDTest extends WP_UnitTestCase {

	public function tear_down(): void {
		Store::reset_all();
		Registry::flush();
		Features::reset();
		Chrome::reset();

		foreach ( array( 'the_content', 'login_url', 'register_url', 'lostpassword_url', 'image_editor_output_format', 'wp_editor_set_quality', 'intermediate_image_sizes_advanced', 'upload_mimes', 'wp_handle_upload_prefilter', 'wp_check_filetype_and_ext', 'wp_theme_json_data_theme' ) as $hook ) {
			remove_all_filters( $hook );
		}

		remove_all_actions( 'login_init' );
		remove_all_actions( 'wp_head' );
		remove_all_actions( 'wp_footer' );
		remove_all_actions( 'wp_body_open' );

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

	public function test_phase_d_fields_load(): void {
		$s = Registry::sections();

		foreach ( array( 'privacy' => 'embed_gate', 'forms' => 'input_font', 'contact' => 'privacy_on', 'advanced' => 'snippets', 'maintenance' => 'redirect_to', 'authpages' => 'login_id', 'performance' => 'font_display' ) as $sid => $fid ) {
			$this->assertArrayHasKey( $fid, $s[ $sid ]['fields'], "$sid.$fid missing" );
		}
	}

	public function test_consent_bar_and_panel_css(): void {
		$css = $this->boot( array( 'privacy' => array( 'layout' => 'modal', 'border_w' => '2px', 'switch_on' => '#00aa00', 'reopen_radius' => '14px', 'decline_style' => 'outline' ) ) );

		$this->assertStringContainsString( 'translate(-50%,-50%)', $css );
		$this->assertStringContainsString( '.weelloow-cookie{border-style:solid}', $css );
		$this->assertStringContainsString( '.weelloow-cc__check:checked+.weelloow-cc__switch{background:#00aa00', $css );
		$this->assertStringContainsString( 'border-radius:14px', $css );
		$this->assertStringContainsString( 'border:1px solid currentColor', $css );
	}

	public function test_embed_urls(): void {
		$this->assertTrue( Consent::is_embed_url( 'https://www.youtube.com/embed/abc' ) );
		$this->assertTrue( Consent::is_embed_url( '//player.vimeo.com/video/1' ) );
		$this->assertTrue( Consent::is_embed_url( 'https://www.google.com/maps/embed?pb=1' ) );
		$this->assertFalse( Consent::is_embed_url( 'https://www.google.com/recaptcha/api2' ) );
		$this->assertFalse( Consent::is_embed_url( 'https://evilyoutube.com/x' ) );
		$this->assertFalse( Consent::is_embed_url( 'https://example.test/embed' ) );
	}

	public function test_embeds_wait_for_consent_and_are_not_wrapped_twice(): void {
		$html = '<p>Hi</p><iframe src="https://www.youtube.com/embed/abc"></iframe><iframe src="https://example.test/x"></iframe>';
		$out  = Consent::gate( $html, 'Third party', 'Load', 'marketing' );

		$this->assertSame( 1, substr_count( $out, 'weelloow-embed-gate"' ) );
		$this->assertStringContainsString( '<template><iframe src="https://www.youtube.com/embed/abc"></iframe></template>', $out );
		$this->assertStringContainsString( '<iframe src="https://example.test/x"></iframe>', str_replace( '<template>', '', $out ) );
		$this->assertSame( $out, Consent::gate( $out, 'Third party', 'Load', 'marketing' ) );
		$this->assertStringContainsString( 'data-cat="marketing"', Consent::gate( $html, 'a', 'b', 'bogus' ) );
	}

	public function test_embed_gate_runs_on_content_when_switched_on(): void {
		$this->boot( array( 'privacy' => array( 'embed_gate' => '1', 'embed_types' => 'vimeo' ) ) );

		$out = apply_filters( 'the_content', '<iframe src="https://player.vimeo.com/video/9"></iframe>' );

		$this->assertStringContainsString( 'weelloow-embed-gate', $out );
		$this->assertStringContainsString( 'data-type="vimeo"', $out );
	}

	public function test_captcha_extras_reach_the_widget(): void {
		Store::save_all( array( 'forms' => array( 'ts_on' => '1', 'ts_site' => 'k', 'ts_secret' => 's', 'ts_appearance' => 'interaction-only', 'ts_lang' => 'de-de' ) ) );
		Registry::flush();

		$html = Captcha::widget();
		$this->assertStringContainsString( 'data-appearance="interaction-only"', $html );
		$this->assertStringContainsString( 'data-language="de-de"', $html );
		$this->assertStringNotContainsString( '<x', $html );

		Store::save_all( array( 'forms' => array( 'ts_on' => '0', 'rc_on' => '1', 'rc_version' => 'v2', 'rc_site' => 'k', 'rc_secret' => 's', 'rc_size' => 'compact', 'rc_lang' => 'fr' ) ) );
		Registry::flush();

		$html = Captcha::widget();
		$this->assertStringContainsString( 'data-size="compact"', $html );
		$this->assertStringContainsString( 'api.js?hl=fr', $html );
	}

	public function test_comment_captcha_filters(): void {
		Store::save_all( array( 'forms' => array( 'ts_on' => '1', 'ts_site' => 'k', 'ts_secret' => 's' ) ) );
		Registry::flush();
		Captcha::protect_comments();

		$this->assertStringContainsString( 'cf-turnstile', apply_filters( 'comment_form_submit_field', '<p>send</p>' ) );
		$this->assertNotFalse( has_filter( 'preprocess_comment' ) );
	}

	public function test_contact_privacy_switch_is_required(): void {
		$v    = array_merge( Store::values()['contact'], array( 'enabled' => '1', 'privacy_on' => '1', 'min_seconds' => '0' ) );
		$html = Contact::form( $v );

		$this->assertStringContainsString( 'name="weelloow_privacy"', $html );
		$this->assertStringContainsString( 'weelloow-switch__track', $html );
		$this->assertStringNotContainsString( 'weelloow_privacy', Contact::form( array_merge( $v, array( 'privacy_on' => '0' ) ) ) );

		$t  = time() - 600;
		$in = array( 'name' => 'Ann', 'email' => 'ann@example.com', 'phone' => '', 'message' => 'Hi', 'stamp' => $t . '.' . substr( wp_hash( 'weelloow_contact|' . $t ), 0, 16 ), 'website' => '', 'privacy' => '' );

		add_filter( 'pre_wp_mail', '__return_true' );
		$this->assertSame( 'invalid', Contact::process( $in, $v ) );
		$this->assertSame( 'sent', Contact::process( array_merge( $in, array( 'privacy' => '1' ) ), $v ) );
		remove_filter( 'pre_wp_mail', '__return_true' );
	}

	public function test_maintenance_open_paths_and_roles(): void {
		$v = array_merge( Store::values()['maintenance'], array( 'enabled' => '1', 'exclude' => "/contact/\n/shop", 'roles' => 'editor', 'allow_ips' => '' ) );

		$this->assertTrue( Maintenance::excluded( $v, '/contact/form' ) );
		$this->assertTrue( Maintenance::excluded( $v, '/shop' ) );
		$this->assertFalse( Maintenance::excluded( $v, '/about' ) );
		$this->assertFalse( Maintenance::excluded( array_merge( $v, array( 'exclude' => '/' ) ), '/anything' ) );

		wp_set_current_user( 0 );
		$this->assertTrue( Maintenance::blocks( $v, '203.0.113.1' ) );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$this->assertFalse( Maintenance::blocks( $v, '203.0.113.1' ) );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'subscriber' ) ) );
		$this->assertTrue( Maintenance::blocks( $v, '203.0.113.1' ) );
		$this->assertFalse( Maintenance::blocks( array_merge( $v, array( 'roles' => 'editor,author,contributor,subscriber' ) ), '203.0.113.1' ) );
	}

	public function test_snippets_go_where_they_are_told(): void {
		System::snippet( '<!--head-snippet-->', 'head', '' );
		System::snippet( '<!--gated-->', 'footer', 'analytics' );
		System::snippet( '   ', 'footer', '' );

		ob_start();
		do_action( 'wp_head' );
		$head = ob_get_clean();

		ob_start();
		do_action( 'wp_footer' );
		$foot = ob_get_clean();

		$this->assertStringContainsString( '<!--head-snippet-->', $head );
		$this->assertStringNotContainsString( '<!--gated-->', $head );
		$this->assertStringContainsString( '<template class="weelloow-consent-code" data-cat="analytics"><!--gated--></template>', $foot );
	}

	public function test_open_graph_and_article_data(): void {
		$id = self::factory()->post->create( array( 'post_title' => 'Hello world', 'post_content' => 'Body text here.' ) );
		$this->go_to( get_permalink( $id ) );

		$tags = System::og_tags();

		$this->assertSame( 'article', $tags['og:type'] );
		$this->assertSame( 'Hello world', $tags['og:title'] );
		$this->assertSame( get_permalink( $id ), $tags['og:url'] );

		$data = System::article_data( get_post( $id ) );
		$this->assertSame( 'Article', $data['@type'] );
		$this->assertSame( 'Hello world', $data['headline'] );
	}

	public function test_svg_safety(): void {
		$this->assertTrue( System::svg_is_safe( '<svg xmlns="http://www.w3.org/2000/svg"><path d="M0 0h1v1z"/></svg>' ) );
		$this->assertFalse( System::svg_is_safe( '<svg><script>alert(1)</script></svg>' ) );
		$this->assertFalse( System::svg_is_safe( '<svg onload="x()"></svg>' ) );
		$this->assertFalse( System::svg_is_safe( '<svg><a xlink:href="javascript:x()"/></svg>' ) );
		$this->assertFalse( System::svg_is_safe( '<svg><use xlink:href="https://evil.test/a.svg#x"/></svg>' ) );
		$this->assertFalse( System::svg_is_safe( 'not an svg' ) );
	}

	public function test_svg_upload_is_for_administrators_only(): void {
		System::svg_uploads();

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$this->assertArrayNotHasKey( 'svg', apply_filters( 'upload_mimes', array() ) );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$this->assertSame( 'image/svg+xml', apply_filters( 'upload_mimes', array() )['svg'] );
	}

	public function test_login_pages_replace_the_standard_screens(): void {
		System::login_pages( array( 'login' => 'https://example.test/sign-in/', 'register' => 'https://example.test/join/', 'lost' => '' ), 'wee_login' );

		$this->assertSame( 'https://example.test/sign-in/', apply_filters( 'login_url', 'x', '' ) );
		$this->assertStringContainsString( 'redirect_to=', apply_filters( 'login_url', 'x', 'https://example.test/a' ) );
		$this->assertSame( 'https://example.test/join/', apply_filters( 'register_url', 'x' ) );
		$this->assertSame( 'untouched', apply_filters( 'lostpassword_url', 'untouched' ) );
		$this->assertTrue( System::is_replaceable_login( 'lostpassword' ) );
		$this->assertFalse( System::is_replaceable_login( 'logout' ) );
		$this->assertFalse( System::is_replaceable_login( 'rp' ) );
	}

	public function test_media_webp_quality_and_dropped_sizes(): void {
		System::media( true, 70, 'medium_large, 2048x2048' );

		$this->assertSame( 'image/webp', apply_filters( 'image_editor_output_format', array() )['image/jpeg'] );
		$this->assertSame( 70, apply_filters( 'wp_editor_set_quality', 82, 'image/webp' ) );
		$this->assertSame( 82, apply_filters( 'wp_editor_set_quality', 82, 'image/jpeg' ) );

		$sizes = apply_filters( 'intermediate_image_sizes_advanced', array( 'thumbnail' => 1, 'medium_large' => 1, '2048x2048' => 1 ) );
		$this->assertSame( array( 'thumbnail' => 1 ), $sizes );
	}

	public function test_font_display_is_added_to_theme_fonts(): void {
		if ( ! class_exists( 'WP_Theme_JSON_Data' ) ) {
			$this->markTestSkipped( 'WP_Theme_JSON_Data is not available.' );
		}

		System::font_display( 'swap' );

		$in  = new WP_Theme_JSON_Data( array( 'version' => 2, 'settings' => array( 'typography' => array( 'fontFamilies' => array( 'theme' => array( array( 'slug' => 'a', 'name' => 'A', 'fontFamily' => 'A', 'fontFace' => array( array( 'fontFamily' => 'A', 'src' => array( 'file:./a.woff2' ) ) ) ) ) ) ) ) ), 'theme' );
		$out = apply_filters( 'wp_theme_json_data_theme', $in )->get_data();

		$this->assertSame( 'swap', $out['settings']['typography']['fontFamilies']['theme'][0]['fontFace'][0]['fontDisplay'] );
	}
}
