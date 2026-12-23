<?php
/**
 * Runs what the saved options need at run time: each section's `hooks` callable,
 * the shared front-end files, and a helper to add markup to the header or footer.
 *
 * @package WeeCore
 */

namespace WeeCore\Options;

defined( 'ABSPATH' ) || exit;

final class Features {

	private static bool $hooked = false;

	private static bool $filtered = false;

	/** @var array<string,array<string,array<int,array<int,callable>>>> */
	private static array $inject = array();

	public static function hooks(): void {
		if ( self::$hooked ) {
			return;
		}

		self::$hooked = true;
		add_action( 'init', array( self::class, 'run' ), 1 );
		add_action( 'wp_enqueue_scripts', array( self::class, 'assets' ) );
	}

	/** Call every section's `hooks` callable with the section's saved values. */
	public static function run(): void {
		self::classic_editor_once(); // wee-patch-1088
		$values = Store::values();

		foreach ( Registry::sections() as $id => $section ) {
			if ( null !== $section['hooks'] && isset( $values[ $id ] ) ) {
				call_user_func( $section['hooks'], $values[ $id ] );
			}
		}
	}

	/**
	 * One time only: make Classic the Default editor on every site, including one that saved Block.
	 * A marker option stops it from running again, so a later choice of Block is kept.
	 */
	private static function classic_editor_once(): void {
		if ( '1' === (string) get_option( 'weelloow_classic_editor_forced', '' ) ) {
			return;
		}

		$saved = get_option( Store::OPTION, false );

		if ( is_array( $saved ) ) {
			if ( ! isset( $saved['builder'] ) || ! is_array( $saved['builder'] ) ) {
				$saved['builder'] = array();
			}

			if ( ! isset( $saved['builder']['editor'] ) || 'classic' !== $saved['builder']['editor'] ) {
				$saved['builder']['editor'] = 'classic';
				update_option( Store::OPTION, $saved );
			}
		}

		update_option( 'weelloow_classic_editor_forced', '1', false );
	}

	public static function reset(): void {
		self::$inject   = array();
		self::$filtered = false;

		if ( class_exists( '\\WeeCore\\Options\\Parity\\ThemeCore' ) ) {
			\WeeCore\Options\Parity\ThemeCore::reset();
		}
	}

	/**
	 * Add markup to a template part (header or footer).
	 *
	 * @param string   $slug     Template part slug.
	 * @param string   $where    before, after, or transform (gets and returns the part's HTML).
	 * @param callable $fn       Callback.
	 * @param int      $priority Lower runs first.
	 */
	public static function inject( string $slug, string $where, callable $fn, int $priority = 10 ): void {
		self::$inject[ $slug ][ $where ][ $priority ][] = $fn;

		if ( ! self::$filtered ) {
			self::$filtered = true;
			// Specific filter runs after the generic one, so it sees builder-replaced parts (Wee Builder Pro, prio 10).
			add_filter( 'render_block_core/template-part', array( self::class, 'render_block' ), 20, 2 );
		}
	}

	/**
	 * @param mixed $html  Block HTML.
	 * @param mixed $block Parsed block.
	 * @return mixed
	 */
	public static function render_block( $html, $block ) {
		if ( ! is_string( $html ) || ! is_array( $block ) || 'core/template-part' !== ( $block['blockName'] ?? '' ) ) {
			return $html;
		}

		$slug = isset( $block['attrs']['slug'] ) ? (string) $block['attrs']['slug'] : '';

		if ( empty( self::$inject[ $slug ] ) ) {
			return $html;
		}

		$parts = array(
			'before' => '',
			'after'  => '',
		);

		foreach ( array( 'transform', 'before', 'after' ) as $where ) {
			if ( empty( self::$inject[ $slug ][ $where ] ) ) {
				continue;
			}

			ksort( self::$inject[ $slug ][ $where ] );

			foreach ( self::$inject[ $slug ][ $where ] as $fns ) {
				foreach ( $fns as $fn ) {
					$out = (string) call_user_func( $fn, $html );

					if ( 'transform' === $where ) {
						$html = $out;
					} else {
						$parts[ $where ] .= $out;
					}
				}
			}
		}

		return $parts['before'] . $html . $parts['after'];
	}

	/**
	 * Options for the front-end script, one key per section that has a `js` callable.
	 *
	 * @return array<string,mixed>
	 */
	public static function js_options(): array {
		$values = Store::values();
		$out    = array();

		foreach ( Registry::sections() as $id => $section ) {
			if ( ! isset( $values[ $id ] ) ) {
				continue;
			}

			$data = null !== $section['js'] ? call_user_func( $section['js'], $values[ $id ] ) : array();
			$data = array_merge( is_array( $data ) ? $data : array(), Auto::js( $section['fields'], $values[ $id ] ) );

			if ( array() !== $data ) {
				$out[ $id ] = $data;
			}
		}

		return $out;
	}

	public static function assets(): void {
		wp_enqueue_style( 'weelloow-frontend', plugins_url( 'assets/frontend.css', WEE_CORE_FILE ), array(), WEE_CORE_VERSION . '.' . (int) filemtime( WEE_CORE_PATH . 'assets/frontend.css' ) );
		wp_enqueue_script(
			'weelloow-frontend',
			plugins_url( 'assets/frontend.js', WEE_CORE_FILE ),
			array(),
			WEE_CORE_VERSION . '.' . (int) filemtime( WEE_CORE_PATH . 'assets/frontend.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		wp_add_inline_script( 'weelloow-frontend', 'window.weelloowOpts=' . wp_json_encode( self::js_options() ) . ';', 'before' );
		self::intro();
	}

	/** Intro loader (patch 344): CSS-only overlay that removes itself; see Options > Layout. */
	public static function intro(): void {
		if ( is_admin() || is_customize_preview() ) {
			return;
		}

		if ( class_exists( '\\WeeBuilder\\Extras\\Settings' ) ) {
			$x    = \WeeBuilder\Extras\Settings::get();
			$on   = true === $x['intro_loader'];
			$ms   = (int) $x['intro_ms'];
			$text = trim( (string) $x['intro_text'] );
			$once = true === $x['intro_once'];
			$fg   = (string) $x['intro_color'];
			$bg   = (string) $x['intro_bg'];
		} else {
			$fg   = '';
			$bg   = '';
			$raw  = Store::get( 'layout', 'intro_ms' );
			$on   = '1' === Store::get( 'layout', 'intro_loader' );
			$ms   = '' === $raw ? 1200 : max( 300, min( 4000, (int) $raw ) );
			$text = trim( Store::get( 'layout', 'intro_text' ) );
			$once = '1' === Store::get( 'layout', 'intro_once' ) || '' === Store::get( 'layout', 'intro_once' );
		}

		if ( ! $on ) {
			return;
		}

		$text  = '' === $text ? get_bloginfo( 'name' ) : $text;
		$css   = '#wee-intro{position:fixed;inset:0;z-index:99999;display:flex;align-items:center;justify-content:center;background:' . ( '' !== $bg ? $bg : 'var(--wee-color-bg,#121316)' ) . ';color:' . ( '' !== $fg ? $fg : 'var(--wee-color-text,#f2f1ee)' ) . ';font:600 clamp(28px,6vw,72px)/1 var(--wee-font-heading,inherit);letter-spacing:-.03em;animation:wee-intro-out .5s ease ' . ( $ms / 1000 ) . 's forwards}'
			. '#wee-intro span{display:inline-block;opacity:0;transform:translateY(14px);animation:wee-intro-in .6s cubic-bezier(.2,.7,.2,1) .1s forwards}'
			. '@keyframes wee-intro-in{to{opacity:1;transform:none}}@keyframes wee-intro-out{to{opacity:0;visibility:hidden;pointer-events:none}}'
			. '@media (prefers-reduced-motion:reduce){#wee-intro{display:none}}';
		wp_register_style( 'weelloow-intro', false, array(), WEE_CORE_VERSION );
		wp_enqueue_style( 'weelloow-intro' );
		wp_add_inline_style( 'weelloow-intro', $css );

		add_action(
			'wp_body_open',
			static function () use ( $text, $once ): void {
				$js = $once ? '<script>try{if(sessionStorage.getItem("weeIntro")){document.getElementById("wee-intro").remove()}else{sessionStorage.setItem("weeIntro","1")}}catch(e){}</script>' : '';
				echo '<div id="wee-intro" role="presentation" aria-hidden="true"><span>' . esc_html( $text ) . '</span></div>' . $js; // phpcs:ignore WordPress.Security.EscapeOutput
			},
			1
		);
	}
}
