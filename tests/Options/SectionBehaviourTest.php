<?php
/**
 * What each section does once its options are saved.
 *
 * @package WeeCore
 */

use WeeCore\Options\Chrome;
use WeeCore\Options\Contact;
use WeeCore\Options\Features;
use WeeCore\Options\Maintenance;
use WeeCore\Options\Output;
use WeeCore\Options\Registry;
use WeeCore\Options\Slider;
use WeeCore\Options\Social;
use WeeCore\Options\Store;
use WeeCore\Options\Transfer;

class SectionBehaviourTest extends WP_UnitTestCase {

	public function set_up(): void {
		parent::set_up();
		delete_option( Store::OPTION );
		Registry::flush();
		Features::reset();
		Chrome::reset();
		remove_action( 'wp_footer', 'the_block_template_skip_link' );
		add_filter(
			'wp_mail_from',
			static function () {
				return 'site@example.com';
			}
		);
	}

	private function boot( array $values ): void {
		Store::save_all( $values );
		Registry::flush();
		Features::reset();
		Features::run();
	}

	private function v( string $section ): array {
		return Store::values()[ $section ];
	}

	public function test_every_section_prints_css_js_and_classes_for_its_defaults(): void {
		foreach ( Registry::sections() as $id => $section ) {
			$v = $this->v( $id );

			if ( null !== $section['css'] ) {
				$this->assertIsString( call_user_func( $section['css'], $v ), $id );
			}

			if ( null !== $section['js'] ) {
				$this->assertIsArray( call_user_func( $section['js'], $v ), $id );
			}

			if ( null !== $section['body_class'] ) {
				$this->assertIsArray( call_user_func( $section['body_class'], $v ), $id );
			}
		}

		$this->assertStringNotContainsString( '</', Output::css() );
	}

	public function test_header_options_reach_the_css(): void {
		$this->boot( array( 'header' => array( 'sticky' => '1', 'bg' => '#101010', 'layout' => 'center', 'border_width' => '2px', 'shadow' => '1' ), 'menu' => array( 'uppercase' => '1', 'hover' => '#ff0000', 'hide_arrows' => '1', 'weight' => '600' ) ) );

		$css = Output::css();

		$this->assertStringContainsString( 'position:sticky', $css );
		$this->assertStringContainsString( 'background:#101010', $css );
		$this->assertStringContainsString( 'flex-direction:column', $css );
		$this->assertStringContainsString( 'border-bottom:2px solid', $css );
		$this->assertStringContainsString( 'text-transform:uppercase', $css );
		$this->assertStringContainsString( 'color:#ff0000', $css );
		$this->assertStringContainsString( 'submenu-icon{display:none}', $css );
		$this->assertStringContainsString( 'font-weight:600', $css );
	}

	public function test_footer_background_and_forms_and_extras_css(): void {
		$this->boot(
			array(
				'background' => array( 'color' => '#eeeeee', 'image' => 'https://example.com/b.jpg', 'attachment' => 'fixed' ),
				'forms'      => array( 'input_bg' => '#fafafa', 'btn_bg' => '#123456', 'btn_hover_bg' => '#654321', 'radius' => '6px' ),
				'extras'     => array( 'selection_bg' => '#ffee00', 'focus_color' => '#0000ff', 'image_zoom' => '1' ),
			)
		);

		$css = Output::css();

		$this->assertStringContainsString( 'background-color:#eeeeee', $css );
		$this->assertStringContainsString( 'url("https://example.com/b.jpg")', $css );
		$this->assertStringContainsString( 'background-attachment:fixed', $css );
		$this->assertStringContainsString( 'input[type=email]', $css );
		$this->assertStringContainsString( 'background:#123456', $css );
		$this->assertStringContainsString( ':hover{background:#654321', $css );
		$this->assertStringContainsString( '::selection{background:#ffee00', $css );
		$this->assertStringContainsString( ':focus-visible{outline:2px solid #0000ff', $css );
		$this->assertStringContainsString( 'scale(1.03)', $css );
	}

	public function test_custom_css_uses_the_responsive_breakpoints(): void {
		$this->boot(
			array(
				'responsive' => array( 'tablet_breakpoint' => '900', 'mobile_breakpoint' => '600' ),
				'customcss'  => array( 'css' => 'a{color:red}', 'css_tablet' => 'b{color:blue}', 'css_mobile' => 'c{color:green}', 'js' => 'console.log(1)' ),
			)
		);

		$css = Output::css();

		$this->assertStringContainsString( 'a{color:red}', $css );
		$this->assertStringContainsString( '@media(max-width:900px){b{color:blue}}', $css );
		$this->assertStringContainsString( '@media(max-width:600px){c{color:green}}', $css );

		ob_start();
		do_action( 'wp_footer' );
		$this->assertStringContainsString( '<script id="weelloow-custom-js">console.log(1)</script>', (string) ob_get_clean() );
	}

	public function test_blog_options(): void {
		$this->boot( array( 'blog' => array( 'per_page' => '3', 'excerpt_length' => '12', 'read_more' => 'Keep reading', 'comments' => '0', 'columns' => '3', 'layout' => 'grid', 'show_meta' => '0' ) ) );

		$this->assertSame( 12, apply_filters( 'excerpt_length', 55 ) );
		$post = self::factory()->post->create();
		$this->go_to( home_url( '/' ) );
		$this->assertSame( 3, (int) get_query_var( 'posts_per_page' ) );
		$this->assertStringContainsString( 'Keep reading', apply_filters( 'excerpt_more', ' [&hellip;]' ) );
		$this->assertFalse( apply_filters( 'comments_open', true, $post ) );
		$this->assertStringContainsString( 'repeat(3,minmax(0,1fr))', Output::css() );
		$this->assertStringContainsString( '.wp-block-post-date', Output::css() );
	}

	public function test_related_posts_and_share_links_appear_under_a_single_post(): void {
		$cat = self::factory()->category->create();
		$one = self::factory()->post->create( array( 'post_title' => 'One', 'post_category' => array( $cat ) ) );
		self::factory()->post->create( array( 'post_title' => 'Two', 'post_category' => array( $cat ) ) );
		$this->boot( array( 'blog' => array( 'related' => '1', 'related_title' => 'More like this', 'share_box' => '1' ), 'social' => array( 'share_title' => 'Pass it on' ) ) );
		$this->go_to( get_permalink( $one ) );

		$html = apply_filters( 'the_content', 'Body' );

		$this->assertStringContainsString( 'More like this', $html );
		$this->assertStringContainsString( '<span>Two</span>', $html );
		$this->assertStringNotContainsString( '<span>One</span>', $html );
		$this->assertStringContainsString( 'Pass it on', $html );
		$this->assertStringContainsString( 'facebook.com/sharer', $html );
	}

	public function test_portfolio_registers_its_post_type_only_when_enabled(): void {
		// Avada: the Portfolio switch lives in Advanced > Post Types.
		$this->boot( array( 'advanced' => array( 'enabled' => '0' ) ) );
		$this->assertFalse( post_type_exists( 'weelloow_portfolio' ) );

		$this->boot( array( 'advanced' => array( 'enabled' => '1' ), 'portfolio' => array( 'slug' => 'work', 'columns' => '2' ) ) );
		$this->assertTrue( post_type_exists( 'weelloow_portfolio' ) );
		$this->assertSame( 'work', get_post_type_object( 'weelloow_portfolio' )->rewrite['slug'] );
		$this->assertTrue( taxonomy_exists( 'weelloow_portfolio_cat' ) );
		$this->assertStringContainsString( 'repeat(2,minmax(0,1fr))', Output::css() );
		unregister_post_type( 'weelloow_portfolio' );
		unregister_taxonomy( 'weelloow_portfolio_cat' );
	}

	public function test_social_icons_skip_empty_and_bad_networks(): void {
		$rows = array(
			array( 'icon' => 'facebook', 'url' => 'https://facebook.com/x' ),
			array( 'icon' => 'email', 'url' => 'not-an-email' ),
			array( 'icon' => 'github', 'url' => '' ),
		);
		$html = Social::html( array_merge( $this->v( 'social' ), array( 'icons' => wp_json_encode( $rows ), 'hdr_boxed' => '1' ) ) );

		$this->assertStringContainsString( 'is-boxed', $html );
		$this->assertStringContainsString( 'aria-label="Facebook"', $html );
		$this->assertStringContainsString( 'target="_blank"', $html );
		$this->assertStringNotContainsString( 'Email', $html );
		$this->assertStringNotContainsString( 'GitHub', $html );
		$this->assertSame( '', Social::html( $this->v( 'social' ) ) );
	}

	public function test_social_shortcode_and_header_footer_placement(): void {
		$this->boot( array( 'social' => array( 'icons' => wp_json_encode( array( array( 'icon' => 'facebook', 'url' => 'https://facebook.com/x' ) ) ), 'in_footer' => '1' ) ) );

		$this->assertStringContainsString( 'facebook.com/x', do_shortcode( '[weelloow_social]' ) );
		$this->assertStringContainsString( 'weelloow-social', (string) Features::render_block( '<footer></footer>', array( 'blockName' => 'core/template-part', 'attrs' => array( 'slug' => 'footer' ) ) ) );
	}

	public function test_slider_shortcode_uses_media_ids_and_the_chosen_effect(): void {
		$a = self::factory()->attachment->create( array( 'post_mime_type' => 'image/jpeg', 'post_excerpt' => 'First caption' ) );
		$b = self::factory()->attachment->create( array( 'post_mime_type' => 'image/jpeg' ) );
		$this->boot( array( 'slideshows' => array( 'effect' => 'fade', 'interval' => '3000', 'dots' => '1' ) ) );

		$html = do_shortcode( '[weelloow_slider ids="' . $a . ',' . $b . ',99999999"]' );

		$this->assertStringContainsString( 'weelloow-slider--fade', $html );
		$this->assertStringContainsString( 'data-interval="3000"', $html );
		$this->assertSame( 2, substr_count( $html, '<figure' ) );
		$this->assertStringContainsString( 'First caption', $html );
		$this->assertStringContainsString( 'weelloow-slider__dots', $html );
		$this->assertSame( '', Slider::render( $this->v( 'slideshows' ), array( 'ids' => '' ) ) );
	}

	public function test_lightbox_only_sends_its_options_when_enabled(): void {
		// The script only opens a lightbox when it gets a selector.
		$this->assertArrayNotHasKey( 'selector', Features::js_options()['lightbox'] ?? array() );

		$this->boot( array( 'lightbox' => array( 'enabled' => '1', 'scope' => 'galleries', 'post_images' => '0', 'opacity' => '0.5' ) ) );
		$js = Features::js_options();

		$this->assertSame( '.wp-block-gallery img,.gallery img', $js['lightbox']['selector'] );
		$this->assertSame( 0.5, $js['lightbox']['opacity'] );
		$this->assertTrue( $js['lightbox']['group'] );
	}

	public function test_extras_send_script_options_and_mark_external_links(): void {
		$this->boot( array( 'extras' => array( 'smooth' => '1', 'progress' => '1', 'external_blank' => '1' ) ) );

		$js = Features::js_options()['extras'];

		$this->assertSame( array( 'smooth' => true, 'progress' => true ), array_intersect_key( $js, array_flip( array( 'smooth', 'progress' ) ) ) );

		$html = apply_filters( 'the_content', '<a href="https://elsewhere.example/x">out</a> <a href="' . home_url( '/in' ) . '">in</a> <a href="https://e.example" target="_self">keep</a>' );

		preg_match( '#<a [^>]*href="https://elsewhere.example/x"[^>]*>#', $html, $out_tag );
		preg_match( '#<a [^>]*href="' . preg_quote( home_url( '/in' ), '#' ) . '"[^>]*>#', $html, $in_tag );

		$this->assertStringContainsString( 'target="_blank"', $out_tag[0] );
		$this->assertStringContainsString( 'rel="noopener noreferrer"', $out_tag[0] );
		$this->assertStringNotContainsString( 'target=', $in_tag[0] );
		$this->assertStringContainsString( 'target="_self"', $html );
	}

	public function test_contact_form_is_a_shortcode_that_needs_the_toggle(): void {
		$this->boot( array( 'contact' => array( 'enabled' => '1', 'phone' => '1', 'button' => 'Go' ) ) );

		$html = do_shortcode( '[weelloow_contact]' );

		$this->assertStringContainsString( 'name="weelloow_message"', $html );
		$this->assertStringContainsString( 'name="weelloow_phone"', $html );
		$this->assertStringContainsString( '>Go</button>', $html );
		$this->assertStringContainsString( 'weelloow_website', $html );
	}

	private function stamp( int $time ): string {
		return $time . '.' . substr( wp_hash( 'weelloow_contact|' . $time ), 0, 16 );
	}

	public function test_contact_submission_rules(): void {
		$v    = array_merge( $this->v( 'contact' ), array( 'enabled' => '1', 'recipient' => 'owner@example.com', 'send_copy' => '1' ) );
		$good = array( 'name' => 'Ann', 'email' => 'ann@example.com', 'phone' => '', 'message' => 'Hi there', 'stamp' => $this->stamp( time() - 20 ), 'website' => '' );

		$this->assertSame( 'spam', Contact::process( array_merge( $good, array( 'website' => 'http://spam' ) ), $v ) );
		$this->assertSame( 'spam', Contact::process( array_merge( $good, array( 'stamp' => $this->stamp( time() ) ) ), $v ), 'too fast' );
		$this->assertSame( 'spam', Contact::process( array_merge( $good, array( 'stamp' => '1.deadbeef' ) ), $v ), 'forged' );
		$this->assertSame( 'invalid', Contact::process( array_merge( $good, array( 'email' => 'nope' ) ), $v ) );
		$this->assertSame( 'invalid', Contact::process( array_merge( $good, array( 'message' => '' ) ), $v ) );

		reset_phpmailer_instance();
		$this->assertSame( 'sent', Contact::process( $good, $v ) );

		$mailer = tests_retrieve_phpmailer_instance();
		$this->assertSame( 'owner@example.com', $mailer->get_recipient( 'to' )->address );
		$this->assertStringContainsString( 'Hi there', $mailer->get_sent()->body );
	}

	public function test_search_limits_post_types_and_excludes_ids(): void {
		$page = self::factory()->post->create( array( 'post_type' => 'page', 'post_title' => 'needle page' ) );
		$this->boot( array( 'search' => array( 'limit_types' => '1', 'types' => 'page', 'per_page' => '4', 'exclude_ids' => '7, 9, x' ) ) );
		$this->go_to( home_url( '/?s=needle' ) );

		$this->assertSame( array( 'page' ), get_query_var( 'post_type' ) );
		$this->assertSame( 4, (int) get_query_var( 'posts_per_page' ) );
		$this->assertSame( array( 7, 9 ), get_query_var( 'post__not_in' ) );
		$this->assertNotEmpty( $page );
	}

	public function test_search_placeholder_replaces_the_block_attribute(): void {
		$this->boot( array( 'search' => array( 'placeholder' => 'Find $1 things' ) ) );

		$html = apply_filters( 'render_block_core/search', '<input type="search" placeholder="Search" name="s">' );

		$this->assertStringContainsString( 'placeholder="Find $1 things"', $html );
	}

	public function test_cookie_notice_and_its_script_options(): void {
		$this->boot( array( 'privacy' => array( 'enabled' => '1', 'message' => 'Cookies!', 'policy_url' => 'https://example.com/privacy', 'show_decline' => '0', 'days' => '30' ) ) );

		ob_start();
		do_action( 'wp_footer' );
		$out = (string) ob_get_clean();

		$this->assertStringContainsString( 'Cookies!', $out );
		$this->assertStringContainsString( 'example.com/privacy', $out );
		$this->assertStringContainsString( 'data-weelloow-consent="accepted"', $out );
		$this->assertStringNotContainsString( 'data-weelloow-consent="declined"', $out );
		$js = Features::js_options()['privacy'];
		$this->assertSame( 'weelloow_consent', $js['cookie'] );
		$this->assertSame( 30, $js['days'] );
		$this->assertFalse( $js['cats'] );
	}

	public function test_privacy_switches(): void {
		$this->boot( array( 'privacy' => array( 'no_gravatar' => '1', 'anonymize_ip' => '1' ) ) );

		$this->assertSame( 0, (int) get_option( 'show_avatars' ) );
		$this->assertSame( '203.0.113.0', apply_filters( 'pre_comment_user_ip', '203.0.113.77' ) );
	}

	public function test_advanced_code_is_printed_where_it_belongs(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$this->boot( array( 'advanced' => array( 'head_code' => '<meta name="x" content="h">', 'body_code' => '<!--b-->', 'footer_code' => '<!--f-->', 'disable_xmlrpc' => '1' ) ) );

		ob_start();
		do_action( 'wp_head' );
		$head = (string) ob_get_clean();

		$this->assertStringContainsString( '<meta name="x" content="h">', $head );
		ob_start();
		do_action( 'wp_body_open' );
		$this->assertStringContainsString( '<!--b-->', (string) ob_get_clean() );
		ob_start();
		do_action( 'wp_footer' );
		$this->assertStringContainsString( '<!--f-->', (string) ob_get_clean() );
		$this->assertFalse( apply_filters( 'xmlrpc_enabled', true ) );
	}

	public function test_toolbar_is_hidden_from_non_administrators_only(): void {
		$this->boot( array( 'advanced' => array( 'hide_admin_bar' => '1' ) ) );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'subscriber' ) ) );
		$this->assertFalse( apply_filters( 'show_admin_bar', true ) );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$this->assertTrue( apply_filters( 'show_admin_bar', true ) );
	}

	public function test_maintenance_blocks_visitors_but_not_admins_or_allowed_ips(): void {
		$v = array_merge( $this->v( 'maintenance' ), array( 'enabled' => '1', 'allow_ips' => '203.0.113.5, nonsense' ) );

		$this->assertTrue( Maintenance::blocks( $v, '198.51.100.1' ) );
		$this->assertFalse( Maintenance::blocks( $v, '203.0.113.5' ) );
		$this->assertFalse( Maintenance::blocks( array_merge( $v, array( 'enabled' => '0' ) ), '198.51.100.1' ) );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		// Avada: administrators always have access.
		$this->assertFalse( Maintenance::blocks( $v, '198.51.100.1' ) );
	}

	public function test_maintenance_page_markup(): void {
		$html = Maintenance::html( array_merge( $this->v( 'maintenance' ), array( 'title' => 'Back soon <b>', 'message' => 'Hello<script>x()</script>' ) ) );

		$this->assertStringContainsString( '<title>Back soon &lt;b&gt;</title>', $html );
		$this->assertStringContainsString( 'noindex', $html );
		$this->assertStringNotContainsString( '<script', $html );
	}

	public function test_login_screen_options(): void {
		$this->boot(
			array(
				'authpages' => array( 'logo' => 'https://example.com/login.png', 'button_bg' => '#abcdef', 'hide_back' => '1', 'message' => 'Welcome back', 'redirect' => 'https://example.org/welcome', 'logo_home' => '1' ),
			)
		);

		ob_start();
		do_action( 'login_head' );
		$out = (string) ob_get_clean();

		$this->assertStringContainsString( 'url("https://example.com/login.png")', $out );
		$this->assertStringContainsString( 'background:#abcdef', $out );
		$this->assertStringContainsString( '#backtoblog{display:none}', $out );
		$this->assertStringContainsString( 'Welcome back', apply_filters( 'login_message', '' ) );
		$this->assertSame( home_url( '/' ), apply_filters( 'login_headerurl', 'https://wordpress.org' ) );

		$subscriber = self::factory()->user->create_and_get( array( 'role' => 'subscriber' ) );
		$admin      = self::factory()->user->create_and_get( array( 'role' => 'administrator' ) );
		$this->assertSame( 'https://example.org/welcome', apply_filters( 'login_redirect', '/wp-admin/', '', $subscriber ) );
		$this->assertSame( '/wp-admin/', apply_filters( 'login_redirect', '/wp-admin/', '', $admin ) );
	}

	public function test_performance_switches(): void {
		$this->boot( array( 'performance' => array( 'emojis' => 'disabled', 'generator' => '1', 'versions' => '1', 'revisions' => '5', 'preconnect' => 'fonts.gstatic.com, bad host, -x.com' ) ) );

		$this->assertFalse( has_action( 'wp_head', 'print_emoji_detection_script' ) );
		$this->assertFalse( has_action( 'wp_head', 'wp_generator' ) );
		$this->assertSame( 'https://example.com/a.js', apply_filters( 'script_loader_src', 'https://example.com/a.js?ver=1.2', 'x' ) );
		$this->assertSame( 5, apply_filters( 'wp_revisions_to_keep', -1, get_post( self::factory()->post->create() ) ) );

		ob_start();
		do_action( 'wp_head' );
		$head = (string) ob_get_clean();

		$this->assertStringContainsString( 'href="https://fonts.gstatic.com"', $head );
		$this->assertStringNotContainsString( 'bad host', $head );
		$this->assertStringNotContainsString( '-x.com', $head );
	}

	public function test_builder_options_gate_what_the_builder_may_edit(): void {
		$this->boot( array( 'builder' => array( 'pages' => '0', 'templates_cap' => 'manage_options' ) ) );

		$page = self::factory()->post->create_and_get( array( 'post_type' => 'page' ) );
		$post = self::factory()->post->create_and_get();

		$this->assertFalse( apply_filters( 'wee_builder_supports_post', true, $page ) );
		$this->assertTrue( apply_filters( 'wee_builder_supports_post', true, $post ) );
		$this->assertSame( 'manage_options', apply_filters( 'wee_builder_templates_cap', 'edit_pages' ) );
	}

	public function test_builder_editor_choice_switches_the_block_editor_off(): void {
		// wee-patch-1188: Classic is the default editor, so nothing saved means the block editor is off.
		// wee-patch-1189: the plugin already ran with the test site's options; start from no editor filters.
		remove_filter( 'use_block_editor_for_post_type', '__return_false', 100 );
		remove_filter( 'use_block_editor_for_post', '__return_false', 100 );
		$this->boot( array() );
		$page = self::factory()->post->create_and_get( array( 'post_type' => 'page' ) );

		$this->assertFalse( apply_filters( 'use_block_editor_for_post_type', true, 'page' ) );
		$this->assertFalse( apply_filters( 'use_block_editor_for_post', true, $page ) );
	}

	public function test_block_editor_stays_on_when_block_is_chosen_after_the_one_time_switch(): void { // wee-patch-1188
		// wee-patch-1189: the plugin already ran with the test site's options; start from no editor filters.
		remove_filter( 'use_block_editor_for_post_type', '__return_false', 100 );
		remove_filter( 'use_block_editor_for_post', '__return_false', 100 );
		update_option( 'weelloow_classic_editor_forced', '1', false );
		$this->boot( array( 'builder' => array( 'editor' => 'block' ) ) );
		$page = self::factory()->post->create_and_get( array( 'post_type' => 'page' ) );

		$this->assertTrue( apply_filters( 'use_block_editor_for_post_type', true, 'page' ) );
		$this->assertTrue( apply_filters( 'use_block_editor_for_post', true, $page ) );
	}

	public function test_builder_device_hiding_follows_the_breakpoints(): void {
		$this->boot( array( 'responsive' => array( 'tablet_breakpoint' => '1000', 'mobile_breakpoint' => '500' ) ) );
		$css = Output::css();

		$this->assertStringContainsString( '@media(min-width:1001px){.wee-hidden-desktop', $css );
		$this->assertStringContainsString( '@media(min-width:501px) and (max-width:1000px){.wee-hidden-tablet', $css );
		$this->assertStringContainsString( '@media(max-width:500px){.wee-hidden-mobile', $css );

		$this->boot( array( 'builder' => array( 'device_hiding' => '0' ) ) );
		$this->assertStringNotContainsString( 'wee-hidden-desktop', Output::css() );
	}

	public function test_export_and_import_round_trip(): void {
		$this->boot( array( 'colors' => array( 'primary' => '#123456' ), 'blog' => array( 'columns' => '2' ) ) );
		$json = Transfer::export();

		$this->assertSame( 1, json_decode( $json, true )['weelloow_options'] );

		delete_option( Store::OPTION );
		Registry::flush();
		$this->assertTrue( Transfer::import( $json ) );
		$this->assertSame( '#123456', Store::get( 'colors', 'primary' ) );
		$this->assertSame( '2', Store::get( 'blog', 'columns' ) );
	}

	public function test_import_rejects_junk_and_cleans_values(): void {
		$this->assertFalse( Transfer::import( 'not json' ) );
		$this->assertFalse( Transfer::import( '{"values":{"colors":{"primary":"#000"}}}' ) );
		$this->assertFalse( Transfer::import( '' ) );

		$this->assertTrue( Transfer::import( '{"weelloow_options":1,"values":{"colors":{"primary":"red;}</style>","secondary":"#abcdef"},"nope":{"x":"1"}}}' ) );
		$this->assertSame( '#2b59ff', Store::get( 'colors', 'primary' ), 'a bad value falls back to its default' );
		$this->assertSame( '#abcdef', Store::get( 'colors', 'secondary' ) );
		$this->assertArrayNotHasKey( 'nope', Store::values() );
	}

	public function test_import_export_section_renders_its_tool_panel(): void {
		$section = Registry::sections()['importexport'];

		ob_start();
		call_user_func( $section['render'] );
		$out = (string) ob_get_clean();

		$this->assertStringContainsString( 'weelloow_options_export', $out );
		$this->assertStringContainsString( 'name="weeo_import"', $out );
		$this->assertStringContainsString( 'value="import"', $out );
	}
}
