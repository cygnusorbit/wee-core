<?php
/**
 * Export and import of every saved option as one JSON file (Avada-style Import / Export, Transfer v2).
 *
 * @package WeeCore
 */

namespace WeeCore\Options;

defined( 'ABSPATH' ) || exit;

final class Transfer {

	public static function boot(): void {
		add_action( 'wp_ajax_weelloow_options_link', array( self::class, 'link' ) );
		add_action( 'wp_ajax_nopriv_weelloow_options_link', array( self::class, 'link' ) );
	}

	public static function export( bool $public = false ): string {
		$values = Store::values();

		if ( $public && class_exists( Parity\ElementsF::class ) ) {
			foreach ( Parity\ElementsF::SECRETS as $secret ) {
				unset( $values['builder'][ $secret ] );
			}
		}

		return (string) wp_json_encode(
			array(
				'weelloow_options' => 1,
				'values'           => $values,
			),
			JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
		);
	}

	/**
	 * Save the values of an export. Each value is cleaned by its own field,
	 * unknown sections and fields are dropped.
	 *
	 * @param mixed $json Contents of an export file.
	 */
	public static function import( $json ): bool {
		if ( ! is_string( $json ) || '' === trim( $json ) ) {
			return false;
		}

		$data = json_decode( trim( $json ), true );

		if ( ! is_array( $data ) || empty( $data['weelloow_options'] ) || empty( $data['values'] ) || ! is_array( $data['values'] ) ) {
			return false;
		}

		Store::save_all( $data['values'] );

		return true;
	}

	/**
	 * Load the options from another site's Export URL.
	 *
	 * @param mixed $url Export URL.
	 */
	public static function import_url( $url ): bool {
		$url = is_string( $url ) ? esc_url_raw( trim( $url ) ) : '';

		if ( '' === $url ) {
			return false;
		}

		$res = wp_safe_remote_get( $url, array( 'timeout' => 20 ) );

		if ( is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
			return false;
		}

		return self::import( wp_remote_retrieve_body( $res ) );
	}

	/** Secret that makes the Export URL readable without signing in (like Avada's export link). */
	public static function secret(): string {
		return md5( wp_salt( 'auth' ) . '|weelloow-options-link' );
	}

	public static function link_url(): string {
		return add_query_arg(
			array(
				'action' => 'weelloow_options_link',
				'secret' => self::secret(),
			),
			admin_url( 'admin-ajax.php' )
		);
	}

	/** The Export URL: the export as JSON when the secret matches. */
	public static function link(): void {
		$secret = isset( $_GET['secret'] ) ? sanitize_text_field( wp_unslash( $_GET['secret'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification -- the secret is the key.

		if ( '' === $secret || ! hash_equals( self::secret(), $secret ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'wee-core' ), '', array( 'response' => 403 ) );
		}

		if ( ! headers_sent() ) {
			nocache_headers();
			header( 'Content-Type: application/json; charset=utf-8' );
		}

		echo self::export( true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON.

		if ( ! defined( 'WEE_CORE_TESTING' ) ) {
			exit;
		}
	}

	/** Import Options and Export Options, laid out like Avada's Import / Export section. */
	public static function panel(): void {
		$download = wp_nonce_url( admin_url( 'admin-post.php?action=weelloow_options_export' ), 'weelloow_options_export' );
		$link     = self::link_url();

		echo '<div class="weeo-tool weeo-ie" data-weeo-ie>';
		echo '<h4>' . esc_html__( 'Import Options', 'wee-core' ) . '</h4>';
		echo '<p class="description">' . esc_html__( 'Important: Only Global Options settings exported from WeellooW can be imported.', 'wee-core' ) . '</p>';
		echo '<p class="weeo-ie__buttons"><button type="button" class="button" data-weeo-ie-show="code">' . esc_html__( 'Import Contents from File', 'wee-core' ) . '</button> <button type="button" class="button" data-weeo-ie-show="link">' . esc_html__( 'Import from URL', 'wee-core' ) . '</button></p>';
		echo '<div class="weeo-ie__box" data-weeo-ie-box="code" hidden><p class="description">' . esc_html__( 'Copy the contents of the json file and paste it below. Then click "Import" to restore your settings.', 'wee-core' ) . '</p>';
		echo '<textarea name="weeo_import" id="weeo-import" rows="2" spellcheck="false"></textarea>';
		echo '<p><label class="button weeo-ie__file">' . esc_html__( 'Choose file', 'wee-core' ) . '<input type="file" accept=".json,application/json" data-weeo-ie-file hidden></label></p></div>';
		echo '<div class="weeo-ie__box" data-weeo-ie-box="link" hidden><p class="description">' . esc_html__( "Input the URL to another sites options set and hit Import to load the options from that site.", 'wee-core' ) . '</p>';
		echo '<textarea name="weeo_import_link" id="weeo-import-link" rows="2" spellcheck="false"></textarea></div>';
		echo '<p class="weeo-ie__action" hidden><button type="submit" name="weeo_op" value="import" class="button button-primary" data-weeo-confirm="' . esc_attr__( 'Click again to import', 'wee-core' ) . '">' . esc_html__( 'Import', 'wee-core' ) . '</button> <span class="weeo-ie__warn">' . esc_html__( 'WARNING! This will overwrite all existing option values, please proceed with caution!', 'wee-core' ) . '</span></p>';
		echo '<hr>';
		echo '<h4>' . esc_html__( 'Export Options', 'wee-core' ) . '</h4>';
		echo '<p class="description">' . esc_html__( 'Here you can copy/download your current Global Options settings. Keep this safe as you can use it as a backup should anything go wrong, or you can use it to restore your settings on this site (or any other site).', 'wee-core' ) . '</p>';
		echo '<p class="weeo-ie__buttons"><button type="button" class="button" data-weeo-ie-copy="data">' . esc_html__( 'Copy Data', 'wee-core' ) . '</button> <a class="button button-primary" href="' . esc_url( $download ) . '">' . esc_html__( 'Download Data File', 'wee-core' ) . '</a> <button type="button" class="button" data-weeo-ie-copy="link">' . esc_html__( 'Copy Export URL', 'wee-core' ) . '</button></p>';
		echo '<textarea readonly rows="8" spellcheck="false" data-weeo-ie-out="data" hidden>' . esc_textarea( self::export() ) . '</textarea>';
		echo '<textarea readonly rows="2" spellcheck="false" data-weeo-ie-out="link" hidden>' . esc_textarea( $link ) . '</textarea>';
		echo '</div>';
	}
}
