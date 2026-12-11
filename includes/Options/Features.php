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
		$values = Store::values();

		foreach ( Registry::sections() as $id => $section ) {
			if ( null !== $section['hooks'] && isset( $values[ $id ] ) ) {
				call_user_func( $section['hooks'], $values[ $id ] );
			}
		}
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
	}
}
