<?php
/**
 * The "Builder Options" screen (WeellooW menu): which builder elements and post types are on.
 *
 * It edits the same stored values as Options > Builder Elements (section `builder`), so the
 * two places never disagree. Layout follows Avada's "Avada Builder Options" screen.
 *
 * @package WeeCore
 */

namespace WeeCore\Options;

defined( 'ABSPATH' ) || exit;

final class BuilderOptions {

	public const SLUG = 'wee-builder-options';

	public const SECTION = 'builder';

	/** Post type fields of the `builder` section, in Avada's order. */
	private const POST_TYPES = array( 'posts', 'pages', 'portfolio' );

	private static bool $hooked = false;

	public static function hooks(): void {
		if ( self::$hooked ) {
			return;
		}

		self::$hooked = true;
		add_filter( 'wee_builder_admin_pages', array( self::class, 'shell_pages' ) );
		add_action( 'admin_post_weelloow_builder_options', array( self::class, 'handle' ) );
	}

	/**
	 * @param mixed $pages Screens.
	 * @return mixed
	 */
	public static function shell_pages( $pages ) {
		if ( ! is_array( $pages ) ) {
			return $pages;
		}

		$pages[ self::SLUG ] = array(
			'title'      => __( 'Builder Options', 'wee-core' ),
			'capability' => 'manage_options',
			'callback'   => array( self::class, 'render' ),
			'group'      => 'secondary',
			'order'      => 75,
			'icon'       => 'dashicons-layout',
		);

		return $pages;
	}

	/**
	 * The element switches: field id => element label.
	 *
	 * @return array<string,string>
	 */
	public static function element_fields(): array {
		$sections = Registry::sections();
		$fields   = isset( $sections[ self::SECTION ]['fields'] ) ? (array) $sections[ self::SECTION ]['fields'] : array();
		$labels   = array();

		if ( class_exists( '\\WeeBuilder\\Elements\\Registry' ) ) {
			foreach ( \WeeBuilder\Elements\Registry::instance()->all() as $element ) {
				if ( is_object( $element ) && method_exists( $element, 'type' ) && method_exists( $element, 'label' ) ) {
					$labels[ (string) $element->type() ] = (string) $element->label();
				}
			}
		}

		$out = array();

		foreach ( $fields as $id => $field ) {
			if ( 0 !== strpos( (string) $id, 'el_' ) || ! is_array( $field ) || 'toggle' !== ( $field['type'] ?? '' ) ) {
				continue;
			}

			$group        = (string) ( $field['group'] ?? '' );
			$out[ $id ] = isset( $labels[ $group ] ) ? $labels[ $group ] : ucwords( str_replace( array( '-', '_' ), ' ', $group ) );
		}

		asort( $out, SORT_NATURAL | SORT_FLAG_CASE );

		return $out;
	}

	/**
	 * Post type switches: field id => label.
	 *
	 * @return array<string,string>
	 */
	public static function post_type_fields(): array {
		$sections = Registry::sections();
		$fields   = isset( $sections[ self::SECTION ]['fields'] ) ? (array) $sections[ self::SECTION ]['fields'] : array();
		$out      = array();

		foreach ( self::POST_TYPES as $id ) {
			if ( isset( $fields[ $id ]['label'] ) ) {
				$out[ $id ] = (string) $fields[ $id ]['label'];
			}
		}

		return $out;
	}

	/**
	 * One slide toggle (same markup and values as Options).
	 */
	private static function switch_row( string $id, string $label ): string {
		$on  = '1' === Store::get( self::SECTION, $id );
		$dom = 'wee-bo-' . $id;

		return '<div class="wee-bo-row"><span class="wee-bo-label">' . esc_html( $label ) . '</span>'
			. '<input type="hidden" name="opt[' . esc_attr( self::SECTION ) . '][' . esc_attr( $id ) . ']" id="' . esc_attr( $dom ) . '" value="' . ( $on ? '1' : '0' ) . '">'
			. '<button type="button" class="wee-switch" role="switch" aria-checked="' . ( $on ? 'true' : 'false' ) . '" aria-label="' . esc_attr( $label ) . '" data-wee-bo="' . esc_attr( $dom ) . '"><span class="wee-switch__thumb"></span></button></div>';
	}

	public static function render(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'wee-core' ), '', array( 'response' => 403 ) );
		}

		wp_enqueue_style( 'weelloow-options', plugins_url( 'assets/options.css', WEE_CORE_FILE ), array(), WEE_CORE_VERSION . '.' . (int) filemtime( WEE_CORE_PATH . 'assets/options.css' ) );

		$saved = isset( $_GET['weebo'] ) && 'saved' === $_GET['weebo']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		echo '<div class="wrap wee-adm-wrap wee-st wee-bo"><h1 class="screen-reader-text">' . esc_html__( 'Builder Options', 'wee-core' ) . '</h1>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		echo '<input type="hidden" name="action" value="weelloow_builder_options">';
		wp_nonce_field( 'weelloow_builder_options' );

		echo '<section class="wee-adm-card wee-st-card"><h2 class="wee-st-heading">' . esc_html__( 'Wee-Builder Options', 'wee-core' ) . '</h2>';

		if ( $saved ) {
			echo '<p class="wee-bo-saved" role="status">' . esc_html__( 'Settings saved.', 'wee-core' ) . '</p>';
		}

		echo '<h3>' . esc_html__( 'Wee-Builder Elements', 'wee-core' ) . '</h3>';
		echo '<p class="wee-st-intro">' . esc_html__( 'Each Wee-Builder element can be enabled or disabled. This can increase performance if you are not using a specific element. Use the switch to enable or disable it.', 'wee-core' ) . '</p>';
		echo '<p class="wee-st-intro"><strong>' . esc_html__( 'WARNING:', 'wee-core' ) . '</strong> ' . esc_html__( 'Use with caution. Disabling an element will remove it from the builder and any content that already uses it will no longer show it.', 'wee-core' ) . '</p>';
		echo '<div class="wee-bo-grid">';

		foreach ( self::element_fields() as $id => $label ) {
			echo self::switch_row( $id, $label ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts.
		}

		echo '</div></section>';

		echo '<section class="wee-adm-card wee-st-card"><h3>' . esc_html__( 'Post Types', 'wee-core' ) . '</h3>';
		echo '<p class="wee-st-intro">' . esc_html__( 'Wee-Builder can be enabled or disabled on registered post types. Use the switch to enable or disable it.', 'wee-core' ) . '</p>';
		echo '<div class="wee-bo-grid">';

		foreach ( self::post_type_fields() as $id => $label ) {
			echo self::switch_row( $id, $label ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts.
		}

		echo '</div></section>';

		echo '<p class="wee-bo-actions"><button type="submit" class="button button-primary wee-st-btn">' . esc_html__( 'Save Changes', 'wee-core' ) . '</button></p>';
		echo '</form>';
		?>
		<style>
		.wee-bo .wee-bo-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:0 27.2px}
		.wee-bo .wee-bo-row{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:8px 0;border-bottom:1px solid #f0f0f1;font-size:16px;line-height:27.2px;color:#32373c}
		.wee-bo .wee-switch{position:relative;flex:none;width:44px;height:24px;padding:0;border:0;border-radius:12px;background:#c8c8c8;cursor:pointer;transition:background-color .2s cubic-bezier(.21,.6,.35,1)}
		.wee-bo .wee-switch[aria-checked=true]{background:#198fd9}
		.wee-bo .wee-switch:focus-visible{outline:2px solid #198fd9;outline-offset:2px}
		.wee-bo .wee-switch__thumb{position:absolute;top:3px;left:3px;width:18px;height:18px;border-radius:50%;background:#fff;box-shadow:0 1px 2px rgba(0,0,0,.3);transition:transform .2s cubic-bezier(.21,.6,.35,1)}
		.wee-bo .wee-switch[aria-checked=true] .wee-switch__thumb{transform:translateX(20px)}
		.wee-bo .wee-bo-saved{margin:0 0 16px;padding:10px 16px;border-radius:5.6px;background:#f0f9f1;color:#1d6b32;font-size:16px}
		.wee-bo .wee-bo-actions{margin:27.2px 0 0}
		@media (max-width:782px){.wee-bo .wee-st-card{padding:22.4px}.wee-bo .wee-bo-grid{grid-template-columns:1fr}}
		</style>
		<script>
		document.addEventListener('click',function(e){var b=e.target.closest('[data-wee-bo]');if(!b){return;}var i=document.getElementById(b.getAttribute('data-wee-bo'));if(!i){return;}var on='1'!==i.value;i.value=on?'1':'0';b.setAttribute('aria-checked',on?'true':'false');});
		</script>
		<?php
		echo '</div>';
	}

	public static function handle(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'wee-core' ), '', array( 'response' => 403 ) );
		}

		check_admin_referer( 'weelloow_builder_options' );

		$raw     = isset( $_POST['opt'][ self::SECTION ] ) && is_array( $_POST['opt'][ self::SECTION ] ) ? wp_unslash( $_POST['opt'][ self::SECTION ] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- cleaned field by field in Store::save_all.
		$allowed = array_merge( array_keys( self::element_fields() ), array_keys( self::post_type_fields() ) );
		$clean   = array();

		foreach ( $allowed as $id ) {
			if ( array_key_exists( $id, $raw ) ) {
				$clean[ $id ] = $raw[ $id ];
			}
		}

		Store::save_all( array( self::SECTION => $clean ) );

		wp_safe_redirect( add_query_arg( 'weebo', 'saved', admin_url( 'admin.php?page=' . self::SLUG ) ) );

		if ( ! defined( 'WEE_CORE_TESTING' ) ) {
			exit;
		}
	}
}
