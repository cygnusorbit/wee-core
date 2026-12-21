<?php
/**
 * Every toggle must change something you can observe.
 *
 * With every toggle on, each one is switched off alone. Between runs the hooks the options added are
 * removed again, so a run only sees its own options. A toggle counts as alive when the CSS, body classes,
 * script flags, page head and footer, post content, login screen, shortcodes, registered content types,
 * the builder's element list or a core filter result differ.
 *
 * @package WeeCore
 */

use WeeCore\Options\Features;
use WeeCore\Options\Output;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class HookSweepTest extends WP_UnitTestCase {

	private int $post_id = 0;

	private int $page_id = 0;

	/** A post without a featured image. */
	private int $plain_id = 0;

	/** @var int[] */
	private array $portfolio = array();

	/** @var array<string,callable> */
	private array $shortcodes = array();

	/** @var int[] */
	private array $att = array();

	public function set_up(): void {
		parent::set_up();

		$user          = self::factory()->user->create( array( 'role' => 'editor', 'display_name' => 'Sweep Author' ) );
		$this->post_id = self::factory()->post->create( array( 'post_author' => $user, 'post_title' => 'Sweep post', 'post_content' => '<p>Body <strong>text</strong>.</p>', 'post_excerpt' => '', 'tags_input' => array( 'alpha' ) ) );
		$this->plain_id = self::factory()->post->create( array( 'post_title' => 'Sweep neighbour' ) );
		$this->page_id = self::factory()->post->create( array( 'post_type' => 'page', 'post_title' => 'Sweep page', 'post_content' => 'Page body.' ) );

		foreach ( array( 'First project', 'Middle project', 'Last project' ) as $i => $title ) {
			$this->portfolio[] = self::factory()->post->create( array( 'post_type' => 'weelloow_portfolio', 'post_title' => $title, 'post_content' => '<p>Project <strong>body</strong>.</p>', 'post_excerpt' => '', 'post_date' => '2024-01-0' . ( $i + 1 ) . ' 10:00:00' ) );
		}

		update_option( 'wp_page_for_privacy_policy', self::factory()->post->create( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Privacy', 'post_content' => 'Policy.' ) ) );

		foreach ( array( 'a.jpg', 'b.jpg' ) as $file ) {
			$id = self::factory()->attachment->create( array( 'post_mime_type' => 'image/jpeg', 'post_title' => 'Slide ' . $file, 'post_excerpt' => 'Caption ' . $file ) );
			update_post_meta( $id, '_wp_attached_file', $file );
			$this->att[] = $id;
		}

		// Featured images from the start, so every snapshot sees the same posts.
		set_post_thumbnail( $this->post_id, $this->att[0] );
		set_post_thumbnail( $this->portfolio[1], $this->att[1] );
	}

	public function tear_down(): void {
		$this->drop_types();
		Store::reset_all();
		Registry::flush();
		Features::reset();
		\WeeBuilder\Elements\Registry::reset();

		parent::tear_down();
	}

	private function drop_types(): void {
		foreach ( get_post_types() as $type ) {
			if ( 0 === strpos( $type, 'weelloow_' ) ) {
				unregister_post_type( $type );
			}
		}

		foreach ( get_taxonomies() as $tax ) {
			if ( 0 === strpos( $tax, 'weelloow_' ) ) {
				unregister_taxonomy( $tax );
			}
		}
	}

	/** @return array<string,\WP_Hook> */
	private function save_hooks(): array {
		global $wp_filter;

		$saved            = array();
		$this->shortcodes = $GLOBALS['shortcode_tags'];

		foreach ( $wp_filter as $name => $hook ) {
			$saved[ $name ] = clone $hook;
		}

		return $saved;
	}

	/** @param array<string,\WP_Hook> $saved */
	private function restore_hooks( array $saved ): void {
		global $wp_filter;

		$GLOBALS['shortcode_tags'] = $this->shortcodes; // phpcs:ignore WordPress.WP.GlobalVariablesOverride

		foreach ( array_keys( $wp_filter ) as $name ) {
			if ( ! isset( $saved[ $name ] ) ) {
				unset( $wp_filter[ $name ] );
			}
		}

		foreach ( $saved as $name => $hook ) {
			if ( ! isset( $wp_filter[ $name ] ) || $wp_filter[ $name ] !== $hook ) {
				$wp_filter[ $name ] = clone $hook;
			}
		}
	}

	private function out( string $action ): string {
		ob_start();
		do_action( $action );

		return (string) ob_get_clean();
	}

	/** @return array<string,mixed> */
	private function snapshot( array $values ): array {
		global $wp_filter, $post;

		$GLOBALS['wp_styles']  = null; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		$GLOBALS['wp_scripts'] = null; // phpcs:ignore WordPress.WP.GlobalVariablesOverride

		$saved   = $this->save_hooks();
		$init_in = isset( $wp_filter['init'] ) ? $wp_filter['init']->callbacks : array();

		Store::save_all( $values );
		Registry::flush();
		Features::reset();
		Features::run();

		// Content types register on init: run only the callbacks the options added.
		if ( isset( $wp_filter['init'] ) ) {
			foreach ( $wp_filter['init']->callbacks as $prio => $cbs ) {
				foreach ( $cbs as $key => $cb ) {
					if ( ! isset( $init_in[ $prio ][ $key ] ) && is_callable( $cb['function'] ) ) {
						call_user_func( $cb['function'] );
					}
				}
			}
		}

		$hooks = 0;

		foreach ( $wp_filter as $hook ) {
			foreach ( $hook->callbacks as $cbs ) {
				$hooks += count( $cbs );
			}
		}

		$header = array( 'blockName' => 'core/template-part', 'attrs' => array( 'slug' => 'header', 'theme' => get_stylesheet() ) );
		$footer = array( 'blockName' => 'core/template-part', 'attrs' => array( 'slug' => 'footer', 'theme' => get_stylesheet() ) );
		$ctx    = array();

		$this->go_to( home_url( '/' ) );
		$ctx['list'] = \WeeCore\Options\Parity\Posts::list_excerpt( '<p>x</p>', $this->post_id, Store::values()['blog'] ?? array(), array() );
		$ctx['extras'] = \WeeCore\Options\Parity\Extras::image( $this->post_id, true, 'large', false ) . \WeeCore\Options\Parity\Extras::image( $this->plain_id, true, 'large', false ) . apply_filters( 'excerpt_more', ' [&hellip;]' );
		$ctx['home'] = Features::render_block( '<header class="wp-block-template-part"></header>', $header ) . Features::render_block( '<footer class="wp-block-template-part"></footer>', $footer ) . $this->out( 'wp_head' ) . $this->out( 'wp_footer' );

		$ctx['logo']    = Features::render_block( '<header class="wp-block-template-part"><p class="wp-block-site-title">Site</p><nav class="wp-block-navigation"><ul></ul></nav></header>', $header );
		$ctx['sliding'] = $this->out( 'wp_body_open' );
		$ctx['chrome']  = array( \WeeCore\Options\Chrome::after_header() );

		$this->go_to( get_permalink( $this->page_id ) );
		$ctx['chrome'][] = \WeeCore\Options\Chrome::after_header();
		$ctx['page'] = Features::render_block( '<header class="wp-block-template-part"></header>', $header ) . Features::render_block( '<footer class="wp-block-template-part"></footer>', $footer ) . $this->out( 'wp_head' );

		$this->go_to( home_url( '/?s=sweep' ) );
		$ctx['search']   = Features::render_block( '<header class="wp-block-template-part"></header>', $header );
		$ctx['search_q'] = $GLOBALS['wp_query']->get( 'post_type' );
		$ctx['search_r'] = \WeeCore\Options\Parity\SearchX::title( '<h2>t</h2>', $this->post_id ) . \WeeCore\Options\Parity\SearchX::excerpt( '<p>x</p>', $this->post_id );
		$ctx['chrome'][] = \WeeCore\Options\Chrome::after_header();

		if ( post_type_exists( 'weelloow_portfolio' ) ) {
			if ( taxonomy_exists( 'weelloow_portfolio_cat' ) ) {
				$term = term_exists( 'Sweep cat', 'weelloow_portfolio_cat' );
				$term = $term ? $term : wp_insert_term( 'Sweep cat', 'weelloow_portfolio_cat' );

				if ( is_array( $term ) ) {
					wp_set_object_terms( $this->portfolio[1], array( (int) $term['term_id'] ), 'weelloow_portfolio_cat' );
				}
			}

			$this->go_to( home_url( '/?post_type=weelloow_portfolio' ) );
			$ctx['pf_list'] = \WeeCore\Options\Parity\Posts::list_excerpt( '<p>x</p>', $this->portfolio[1], array(), Store::values()['portfolio'] ?? array() ) . \WeeCore\Options\Parity\Posts::list_title( '<h2>t</h2>', $this->portfolio[1], array(), Store::values()['portfolio'] ?? array() );
			set_post_thumbnail( $this->portfolio[1], $this->att[1] );
			$this->go_to( home_url( '/?post_type=weelloow_portfolio&p=' . $this->portfolio[1] ) );
			$pf = get_post( $this->portfolio[1] );
			setup_postdata( $pf );
			$ctx['portfolio'] = apply_filters( 'the_content', 'Project body.' );
			$ctx['project']   = \WeeCore\Options\Parity\Posts::project( '<p>Project body.</p>', $this->portfolio[1], Store::values()['portfolio'] ?? array(), Store::values()['social'] ?? array() );
			$ctx['chrome'][]  = \WeeCore\Options\Chrome::after_header();
			wp_reset_postdata();
		}

		$ctx['supports'] = array(
			apply_filters( 'wee_builder_supports_post', true, get_post( $this->post_id ) ),
			apply_filters( 'wee_builder_supports_post', true, get_post( $this->page_id ) ),
			apply_filters( 'wee_builder_supports_post', true, get_post( $this->portfolio[1] ) ),
		);

		$cv = Store::values();
		$ctx['mails'] = 0;

		if ( isset( $cv['contact'] ) ) {
			$count = static function () use ( &$ctx ) {
				++$ctx['mails'];

				return true;
			};
			add_filter( 'pre_wp_mail', $count );
			// Once without and once with the privacy agreement, so the agreement toggle and the mail toggles both show.
			foreach ( array( 'contact' => '', 'contact_agreed' => '1' ) as $key => $agreed ) {
				$ctx[ $key ] = \WeeCore\Options\Contact::process(
					array( 'name' => 'Ann', 'email' => 'ann@example.com', 'phone' => '', 'message' => 'Hi', 'stamp' => ( time() - 600 ) . '.' . substr( wp_hash( 'weelloow_contact|' . ( time() - 600 ) ), 0, 16 ), 'website' => '', 'privacy' => $agreed ),
					array_merge( $cv['contact'], array( 'min_seconds' => '0' ) )
				);
			}
			remove_filter( 'pre_wp_mail', $count );
		}

		$this->go_to( get_permalink( $this->post_id ) );
		$ctx['chrome'][] = \WeeCore\Options\Chrome::after_header();
		$post = get_post( $this->post_id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		setup_postdata( $post );
		set_post_thumbnail( $this->post_id, $this->att[0] );
		$ctx['single'] = \WeeCore\Options\Parity\Posts::single_title( '<h1>Sweep post</h1>', $this->post_id, Store::values()['blog'] ?? array() );

		$snap = array(
			'hooks'  => $hooks,
			'ctx'    => $ctx,
			'css'    => Output::css(),
			'class'  => Output::body_class( array() ),
			'js'     => Features::js_options(),
			'head'   => $this->out( 'wp_head' ),
			'foot'   => $this->out( 'wp_footer' ),
			'login'  => $this->out( 'login_head' ) . $this->out( 'login_footer' ),
			'adm'    => $this->out( 'admin_head' ),
			'body'   => apply_filters( 'the_content', 'Body text.' ),
			'excerpt' => apply_filters( 'the_excerpt', 'Short.' ),
			'short'  => do_shortcode( '[weelloow_slider ids="' . implode( ',', $this->att ) . '"][weelloow_slider effect="elastic" ids="' . implode( ',', $this->att ) . '"][weelloow_contact][weelloow_map address="Paris"][weelloow_mailchimp][weelloow_social]' ),
			'types'  => md5( serialize( array_map( static fn( $t ) => get_post_type_object( $t ), array_filter( get_post_types(), static fn( $t ) => 0 === strpos( $t, 'weelloow_' ) ) ) ) ),
			'filters' => array(
				apply_filters( 'comments_open', true, $this->post_id ),
				apply_filters( 'pings_open', true, $this->post_id ),
				apply_filters( 'xmlrpc_enabled', true ),
				apply_filters( 'wp_is_application_passwords_available', true ),
				apply_filters( 'auto_core_update_send_email', true ),
				apply_filters( 'admin_footer_text', 'x' ),
				apply_filters( 'get_avatar_url', 'http://x/a.png', 1, array() ),
				apply_filters( 'pre_comment_user_ip', '1.2.3.4' ),
				apply_filters( 'rest_endpoints', array( '/wp/v2/users' => array() ) ),
				apply_filters( 'wp_revisions_to_keep', -1, get_post( $this->post_id ) ),
				apply_filters( 'map_meta_cap', array( 'edit_themes' ), 'edit_themes', 1, array() ),
				apply_filters( 'show_admin_bar', true ),
				apply_filters( 'style_loader_src', 'http://x/a.css?ver=1', 'probe' ),
				apply_filters( 'script_loader_tag', '<script src="http://x/a.js"></script>', 'probe' ),
				apply_filters( 'wp_get_attachment_image_attributes', array( 'src' => 'http://x/a.jpg' ), get_post( $this->post_id ), 'thumbnail' ),
				apply_filters( 'login_errors', 'Wrong password' ),
				apply_filters( 'post_row_actions', array(), get_post( $this->post_id ) ),
				apply_filters( 'wp_resource_hints', array(), 'dns-prefetch' ),
				apply_filters( 'wp_headers', array( 'X-Pingback' => 'x' ), $GLOBALS['wp'] ),
				apply_filters( 'the_content', '<p>A <a href="https://elsewhere.test/">link</a><iframe src="https://elsewhere.test/v"></iframe><img src="a.jpg"></p>' ),
				apply_filters( 'embed_oembed_html', '<iframe src="https://www.youtube.com/embed/abcdefghijk?feature=oembed"></iframe>', 'https://www.youtube.com/watch?v=abcdefghijk', array(), $this->post_id ),
				apply_filters( 'embed_oembed_html', '<iframe src="https://player.vimeo.com/video/1?dnt=1"></iframe>', 'https://vimeo.com/1', array(), $this->post_id ),
				has_action( 'wp_print_scripts', array( \WeeCore\Options\Parity\Perf::class, 'combine_js' ) ),
				wp_scripts()->registered['jquery']->deps ?? array(),
				isset( wp_styles()->registered['dashicons'] ),
				isset( wp_scripts()->registered['heartbeat'] ),
			),
			'inj'    => Features::render_block( '<header class="wp-block-template-part"></header>', array( 'blockName' => 'core/template-part', 'attrs' => array( 'slug' => 'header', 'theme' => get_stylesheet() ) ) ) . Features::render_block( '<footer class="wp-block-template-part"></footer>', array( 'blockName' => 'core/template-part', 'attrs' => array( 'slug' => 'footer', 'theme' => get_stylesheet() ) ) ),
			'builder' => $this->builder_types(),
			'core'   => array(
				has_action( 'wp_head', 'print_emoji_detection_script' ),
				has_action( 'wp_head', 'wp_generator' ),
				has_action( 'wp_head', 'rsd_link' ),
				has_action( 'wp_head', 'feed_links' ),
				has_action( 'wp_head', 'wp_oembed_add_host_js' ),
				has_filter( 'comment_form_defaults' ),
				has_action( 'wp_enqueue_scripts' ),
			),
		);

		$this->drop_types();
		$this->restore_hooks( $saved );
		wp_reset_postdata();

		return $this->normalize( $snap );
	}

	/** Remove values that change on every call (time stamps, nonces) so equal settings give equal snapshots. */
	private function normalize( $value ) {
		if ( is_array( $value ) ) {
			return array_map( array( $this, 'normalize' ), $value );
		}

		if ( is_string( $value ) ) {
			$value = (string) preg_replace( '/\d{10}\.[0-9a-f]{8,}/', 'STAMP', $value );
			// WordPress gives only the first images of a request fetchpriority / eager loading.
			$value = (string) preg_replace( '/ (?:fetchpriority|loading|decoding)="[a-z]+"/', '', $value );

			return (string) preg_replace( '/value="[0-9a-f]{10}"/', 'value="NONCE"', $value );
		}

		return $value;
	}

	/** @return array<string,string> */
	private function builder_types(): array {
		\WeeBuilder\Elements\Registry::reset();
		add_action( 'wee_builder_register_elements', array( \WeeBuilder\Elements\Registry::class, 'register_core' ), 5 );

		$out = array();

		// Element defaults too: builder options can change what a new element starts with.
		foreach ( \WeeBuilder\Elements\Registry::instance()->all() as $type => $element ) {
			$d = $element->content_defaults();
			unset( $d['target'] ); // Countdown: "a week from now", to the minute.
			$out[ $type ] = wp_json_encode( $d );
		}

		return $out;
	}

	public function test_no_toggle_is_dead(): void {
		Store::reset_all();

		// Printed once per request (emoji script, form views marker): do it now, so no snapshot is the first.
		ob_start();
		print_emoji_detection_script();
		ob_end_clean();
		\WeeCore\Options\Parity\FormsX::view_mark();

		$all = array();
		$map = array();

		foreach ( Registry::sections() as $sid => $section ) {
			foreach ( $section['fields'] as $fid => $f ) {
				if ( 'toggle' === $f['type'] ) {
					$all[ $sid ][ $fid ] = '1';
					$map[]               = array( $sid, $fid );
				}
			}
		}

		$all['social']['icons']    = wp_json_encode( array( array( 'icon' => 'facebook', 'url' => 'https://facebook.test/weelloow', 'title' => '', 'image' => '' ) ) );
		$all['blog']['layout']     = 'grid';
		$all['logo']['logo']       = 'https://example.test/logo.png';
		$all['sliding']['content'] = 'Hello from the bar';
		$all['contact']['map_api']  = 'sweep-key';
		foreach ( array( 1, 2, 3 ) as $n ) {
			$all['advanced'][ 'snip' . $n . '_code' ] = '<!-- snippet ' . $n . ' -->';
		}

		foreach ( array( 'ts_site' => 'site-key', 'ts_secret' => 'secret-key', 'rc_site' => 'rc-site', 'rc_secret' => 'rc-secret', 'hs_portal' => '123456' ) as $k => $val ) {
			$all['forms'][ $k ] = $val;
		}

		// Settings that are not toggles but decide whether a group of toggles shows at all.
		$all['titlebar']['enabled']      = '1';
		$all['advanced']['fa_subsets']   = 'fab,far,fas';
		$all['privacy']['consent_cats']  = wp_json_encode( array( array( 'type' => 'necessary', 'title' => 'Necessary', 'description' => 'Needed.' ), array( 'type' => 'embeds', 'title' => 'Embeds', 'description' => 'Videos.' ) ) );
		$all['privacy']['embed_types']   = 'youtube';

		$on = $this->snapshot( $all );

		$this->assertSame( $on, $this->snapshot( $all ), 'the same settings must give the same snapshot, otherwise this check proves nothing' );

		$dead = array();

		// Turnstile wins over reCAPTCHA, so reCAPTCHA is compared with Turnstile off.
		$rc_base                    = $all;
		$rc_base['forms']['ts_on'] = '0';
		$rc_on                      = $this->snapshot( $rc_base );

		// Avada: boxed mode only works with the divider line off.
		$needs = array(
			'builder.accordion_boxed_mode'     => array( 'builder', 'accordion_divider_line' ),
			'builder.faq_accordion_boxed_mode' => array( 'builder', 'faq_accordion_divider_line' ),
		);

		foreach ( $map as list( $sid, $fid ) ) {
			$rc   = in_array( "$sid.$fid", array( 'forms.rc_on', 'forms.rc_login', 'forms.rc_comments' ), true );
			$base = $rc ? $rc_base : $all;

			if ( isset( $needs[ "$sid.$fid" ] ) ) {
				$base[ $needs[ "$sid.$fid" ][0] ][ $needs[ "$sid.$fid" ][1] ] = '0';
			}

			$ref                  = $rc ? $rc_on : ( isset( $needs[ "$sid.$fid" ] ) ? $this->snapshot( $base ) : $on );
			$test                 = $base;
			$test[ $sid ][ $fid ] = '0';

			if ( $this->snapshot( $test ) === $ref ) {
				$dead[] = "$sid.$fid";
			}
		}

		$this->assertSame( $on, $this->snapshot( $all ), 'the snapshot must not drift while the sweep runs, otherwise every late toggle looks alive' );

		// Request-time toggles that need a real visit; ViewCountTest and the Maintenance test cover them.
		$dead = array_values( array_diff( $dead, array( 'extras.pv_skip_bots', 'extras.pv_unique', 'extras.vis_hash', 'extras.vis_live', 'extras.rel_autoplay', 'extras.rel_nav', 'extras.rel_swipe', 'advanced.deps_on', 'advanced.code_encoding', 'advanced.mega_legacy', 'advanced.studio_on', 'advanced.rev_styles', 'advanced.pt_offcanvas', 'advanced.rich_faq', 'performance.gzip', 'performance.persist_cache', 'performance.mq_async', 'performance.critical_on' ) ) );

		// DarkColorsTest covers the dark colour switches (their values are empty by default, so the sweep sees no change).
		$dead = array_values( array_diff( $dead, array( 'colors.dark_primary_on', 'colors.dark_secondary_on', 'colors.dark_accent_on', 'colors.dark_light_on', 'colors.dark_text_on', 'colors.dark_background_on', 'colors.dark_surface_on', 'colors.dark_muted_on', 'colors.dark_line_on' ) ) );

		// BootHooksTest covers these: the hooks booted with the default options stay during the sweep.
		$dead = array_values( array_diff( $dead, array( 'advanced.yt_api', 'advanced.vimeo_api', 'performance.js_compiler', 'builder.openstreetmap_retina_tiles' ) ) );

		// Known dead switches (patch 299/300 notes), kept visible here until they are wired or removed:
		// Avada rows Wee-Builder has no feature for yet (100% height containers, legacy modes).
		$pending = array(
			'builder.button_presets',
			'builder.container_hundred_percent_dots_navigation',
			'builder.container_hundred_percent_height_mobile',
			'builder.container_legacy_support',
		);

		$this->assertSame( array(), array_values( array_diff( $pending, $dead ) ), 'a pending switch works now: take it off the pending list' );
		$dead = array_values( array_diff( $dead, $pending ) );

		$this->assertGreaterThan( 200, count( $map ) );
		$this->assertSame( array(), $dead, 'toggles that change nothing when switched' );
	}
}
