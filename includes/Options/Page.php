<?php
/**
 * The "Options" screen: section list on the left, settings on the right,
 * Save Changes / Reset Section / Reset All.
 *
 * Inside the WeellooW menu when Wee-Builder is active, otherwise under Appearance.
 *
 * @package WeeCore
 */

namespace WeeCore\Options;

defined( 'ABSPATH' ) || exit;

final class Page {

	public const SLUG = 'weelloow-options';

	private static bool $hooked = false;

	public static function hooks(): void {
		if ( self::$hooked ) {
			return;
		}

		self::$hooked = true;
		add_filter( 'wee_builder_admin_pages', array( self::class, 'shell_pages' ) );
		add_action( 'admin_menu', array( self::class, 'menu' ) );
		add_action( 'admin_post_weelloow_options', array( self::class, 'handle' ) );
		add_action( 'admin_post_weelloow_options_export', array( self::class, 'export' ) );
		add_action( 'admin_enqueue_scripts', array( self::class, 'assets' ) );
	}

	/**
	 * These are theme options: the screen exists only with the WeellooW theme (or a child of it).
	 */
	public static function theme_active(): bool {
		return 'weelloow' === get_template();
	}

	/**
	 * @param mixed $pages Screens.
	 * @return mixed
	 */
	public static function shell_pages( $pages ) {
		if ( ! is_array( $pages ) || ! self::theme_active() ) {
			return $pages;
		}

		$pages[ self::SLUG ] = array(
			'title'      => __( 'Options', 'wee-core' ),
			'capability' => 'manage_options',
			'callback'   => array( self::class, 'render' ),
			'group'      => 'primary',
			'order'      => 25,
			'icon'       => 'dashicons-admin-settings',
		);

		return $pages;
	}

	public static function menu(): void {
		if ( ! self::theme_active() || apply_filters( 'wee_builder_admin_shell_active', false ) ) {
			return;
		}

		add_theme_page( __( 'WeellooW Options', 'wee-core' ), __( 'WeellooW Options', 'wee-core' ), 'manage_options', self::SLUG, array( self::class, 'render' ) );
	}

	public static function url( string $section = '' ): string {
		$url = admin_url( apply_filters( 'wee_builder_admin_shell_active', false ) ? 'admin.php?page=' . self::SLUG : 'themes.php?page=' . self::SLUG );

		return '' === $section ? $url : add_query_arg( 'section', $section, $url );
	}

	public static function assets( string $hook ): void {
		if ( ! isset( $_GET['page'] ) || self::SLUG !== $_GET['page'] ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}

		wp_enqueue_media();
		wp_enqueue_style( 'weelloow-options', plugins_url( 'assets/options.css', WEE_CORE_FILE ), array(), WEE_CORE_VERSION . '.' . (int) filemtime( WEE_CORE_PATH . 'assets/options.css' ) );
		$code = wp_enqueue_code_editor( array( 'type' => 'text/html' ) ); // CodeMirror bundled with WordPress (false when the user disabled syntax highlighting).
		wp_enqueue_script( 'weelloow-options', plugins_url( 'assets/options.js', WEE_CORE_FILE ), $code ? array( 'code-editor' ) : array(), WEE_CORE_VERSION . '.' . (int) filemtime( WEE_CORE_PATH . 'assets/options.js' ), true );

		if ( $code ) {
			wp_add_inline_script( 'weelloow-options', 'window.weeoCode=' . wp_json_encode( $code ) . ';', 'before' );
		}

		wp_add_inline_script( 'weelloow-options', 'window.weeoFonts=' . wp_json_encode( \WeeCore\Options\Parity\Typo::picker_data() ) . ';', 'before' ); // wee-patch-431
	}

	public static function handle(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'wee-core' ), '', array( 'response' => 403 ) );
		}

		check_admin_referer( 'weelloow_options' );

		$op      = isset( $_POST['weeo_op'] ) ? sanitize_key( wp_unslash( $_POST['weeo_op'] ) ) : 'save';
		$section = isset( $_POST['section'] ) ? sanitize_key( wp_unslash( $_POST['section'] ) ) : '';
		$raw     = isset( $_POST['opt'] ) && is_array( $_POST['opt'] ) ? wp_unslash( $_POST['opt'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- cleaned field by field in Store::save_all().

		// The page sends all values as one JSON field so PHP's max_input_vars cannot cut options off.
		if ( isset( $_POST['weeo_json'] ) && is_string( $_POST['weeo_json'] ) ) {
			$decoded = json_decode( wp_unslash( $_POST['weeo_json'] ), true ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- cleaned field by field in Store::save_all().
			$raw     = is_array( $decoded ) ? $decoded : $raw;
		}

		$notice  = 'saved';

		if ( 'reset_all' === $op ) {
			Store::reset_all();
			$notice = 'reset_all';
		} elseif ( 'reset_section' === $op ) {
			Store::reset_section( $section );
			$notice = 'reset_section';
		} elseif ( 'import' === $op ) {
			$json   = isset( $_POST['weeo_import'] ) ? wp_unslash( $_POST['weeo_import'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- decoded and cleaned field by field in Transfer::import().
			$link   = isset( $_POST['weeo_import_link'] ) ? sanitize_text_field( wp_unslash( $_POST['weeo_import_link'] ) ) : '';
			$ok     = '' !== trim( (string) $json ) ? Transfer::import( $json ) : Transfer::import_url( $link );
			$notice = $ok ? 'imported' : 'import_failed';
		} else {
			Store::save_all( $raw );
		}

		wp_safe_redirect( add_query_arg( 'weeo', $notice, self::url( $section ) ) );

		if ( ! defined( 'WEE_CORE_TESTING' ) ) {
			exit;
		}
	}

	public static function export(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'wee-core' ), '', array( 'response' => 403 ) );
		}

		check_admin_referer( 'weelloow_options_export' );
		nocache_headers();
		header( 'Content-Type: application/json; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="weelloow-options.json"' );
		echo Transfer::export(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON download.

		if ( ! defined( 'WEE_CORE_TESTING' ) ) {
			exit;
		}
	}

	public static function render(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to access this page.', 'wee-core' ), '', array( 'response' => 403 ) );
		}

		$sections = Registry::sections();
		$values   = Store::values();
		$current  = isset( $_GET['section'] ) ? sanitize_key( wp_unslash( $_GET['section'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$current  = isset( $sections[ $current ] ) ? $current : (string) key( $sections );
		$notice   = isset( $_GET['weeo'] ) ? sanitize_key( wp_unslash( $_GET['weeo'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$messages = array(
			'saved'         => __( 'Options saved.', 'wee-core' ),
			'reset_section' => __( 'This section was reset to its defaults.', 'wee-core' ),
			'reset_all'     => __( 'All options were reset to their defaults.', 'wee-core' ),
			'imported'      => __( 'Options imported.', 'wee-core' ),
			'import_failed' => __( 'That is not a WeellooW options export.', 'wee-core' ),
		);

		echo '<div class="wrap weeo"><h1>' . esc_html__( 'Options', 'wee-core' ) . '</h1>';

		if ( isset( $messages[ $notice ] ) ) {
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( $messages[ $notice ] ) . '</p></div>';
		}

		echo '<form method="post" novalidate action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="weeo-form' . ( \WeeCore\Options\Parity\Advanced::flag( 'deps_on', true ) ? '' : ' weeo-form--nodeps' ) . '">';
		wp_nonce_field( 'weelloow_options' );
		echo '<input type="hidden" name="action" value="weelloow_options"><input type="hidden" name="section" value="' . esc_attr( $current ) . '" data-weeo-section>';
		echo '<div class="weeo-layout"><ul class="weeo-nav" role="tablist">';

		foreach ( $sections as $id => $section ) {
			echo '<li><button type="button" role="tab" class="weeo-nav__item' . ( $id === $current ? ' is-active' : '' ) . '" data-weeo-tab="' . esc_attr( $id ) . '" aria-selected="' . ( $id === $current ? 'true' : 'false' ) . '"><span class="dashicons ' . esc_attr( $section['icon'] ) . '" aria-hidden="true"></span>' . esc_html( $section['title'] ) . '</button>';

			if ( count( $section['groups'] ) > 1 && empty( $section['accordion'] ) ) { // wee-patch-1095
				$nfirst = (string) key( $section['groups'] );
				echo '<ul class="weeo-nav__sub" data-weeo-subnav="' . esc_attr( $id ) . '">';

				foreach ( $section['groups'] as $gid => $gtitle ) {
					echo '<li><button type="button" class="weeo-nav__subitem' . ( (string) $gid === $nfirst ? ' is-active' : '' ) . '" data-weeo-sub="' . esc_attr( (string) $gid ) . '" data-weeo-subof="' . esc_attr( $id ) . '">' . esc_html( $gtitle ) . '</button></li>';
				}

				echo '</ul>';
			}

			echo '</li>';
		}

		echo '</ul><div class="weeo-main">';
		self::bar();

		foreach ( $sections as $id => $section ) {
			echo '<section class="weeo-panel' . ( count( $section['groups'] ) > 1 ? ' weeo-panel--grouped' : '' ) . ( ! empty( $section['accordion'] ) ? ' weeo-panel--acc' : '' ) . ( $id === $current ? ' is-active' : '' ) . '" data-weeo-panel="' . esc_attr( $id ) . '" role="tabpanel"><h2>' . esc_html( $section['title'] ) . '</h2>';

			$first = (string) key( $section['groups'] );

			if ( count( $section['groups'] ) > 1 && empty( $section['accordion'] ) ) { // wee-patch-1095
				echo '<div class="weeo-subtabs" role="tablist">';

				foreach ( $section['groups'] as $gid => $gtitle ) {
					echo '<button type="button" role="tab" class="weeo-subtab' . ( $gid === $first ? ' is-active' : '' ) . '" data-weeo-sub="' . esc_attr( $gid ) . '" aria-selected="' . ( $gid === $first ? 'true' : 'false' ) . '">' . esc_html( $gtitle ) . '</button>';
				}

				echo '</div>';
			}

			foreach ( array() === $section['groups'] ? array( '' => '' ) : $section['groups'] as $gid => $gtitle ) {
				echo '<div class="weeo-group' . ( (string) $gid === $first || ! empty( $section['accordion'] ) ? ' is-active' : '' ) . '" data-weeo-group="' . esc_attr( (string) $gid ) . '" data-weeo-group-title="' . esc_attr( (string) $gtitle ) . '">';

				if ( ! empty( $section['accordion'] ) ) { // wee-patch-1095: Avada accordion header and body
					echo '<h3 class="weeo-acc__head"><button type="button" class="weeo-acc__btn" aria-expanded="false" data-weeo-acc><span class="weeo-acc__title">' . esc_html( (string) $gtitle ) . '</span><span class="weeo-acc__icon" aria-hidden="true"></span></button></h3><div class="weeo-acc__body">';
				} elseif ( count( $section['groups'] ) > 1 ) {
					echo '<h3 class="weeo-group__title">' . esc_html( (string) $gtitle ) . '</h3>';
				}

				foreach ( $section['fields'] as $fid => $field ) {
					if ( (string) $gid === $field['group'] || array() === $section['groups'] ) {
						echo Fields::render( $id, $field, $values[ $id ][ $fid ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in Fields::render().
					}
				}

				if ( ! empty( $section['accordion'] ) ) { // wee-patch-1095
					echo '</div>';
				}

				echo '</div>';
			}

			if ( null !== $section['render'] ) {
				call_user_func( $section['render'] );
			}

			echo '</section>';
		}

		self::bar( true ); // wee-patch-974: the Save bar again at the foot of the panel (Avada).
		echo '</div></div></form></div>';
	}

	private static function bar( bool $bottom = false ): void { // wee-patch-974
		echo '<div class="weeo-bar' . ( $bottom ? ' weeo-bar--bottom' : '' ) . '">'
			. ( $bottom ? '' : '<input type="search" class="weeo-search" placeholder="' . esc_attr__( 'Search for option(s)', 'wee-core' ) . '" aria-label="' . esc_attr__( 'Search options', 'wee-core' ) . '" data-weeo-search>' )
			. '<button type="submit" name="weeo_op" value="save" class="button button-primary">' . esc_html__( 'Save Changes', 'wee-core' ) . '</button>'
			. '<button type="submit" name="weeo_op" value="reset_section" class="button" data-weeo-confirm="' . esc_attr__( 'Click again to reset this section', 'wee-core' ) . '">' . esc_html__( 'Reset Section', 'wee-core' ) . '</button>'
			. '<button type="submit" name="weeo_op" value="reset_all" class="button" data-weeo-confirm="' . esc_attr__( 'Click again to reset everything', 'wee-core' ) . '">' . esc_html__( 'Reset All', 'wee-core' ) . '</button>'
			. '</div>';
	}
}
