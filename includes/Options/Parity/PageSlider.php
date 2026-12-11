<?php
/**
 * Page slider: a per-page shortcode/HTML box shown above or below the header (Header > Slider Position).
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

use WeeCore\Options\Features;

defined( 'ABSPATH' ) || exit;

final class PageSlider {

	public const META = 'weelloow_page_slider';

	/** Register the meta box + render hook. $pos is "above" or "below" (default below, as Avada). */
	public static function boot( string $pos ): void {
		static $metabox = false;

		if ( ! $metabox ) {
			$metabox = true;
			add_action( 'add_meta_boxes', array( self::class, 'add_box' ) );
			add_action( 'save_post', array( self::class, 'save' ), 10, 2 );
		}

		$where = 'above' === $pos ? 'before' : 'after';

		Features::inject(
			'header',
			$where,
			static function (): string {
				return self::html();
			},
			20
		);
	}

	/** Slider markup for the current singular request ('' when none). */
	public static function html(): string {
		if ( ! is_singular() ) {
			return '';
		}

		$code = (string) get_post_meta( (int) get_queried_object_id(), self::META, true );

		if ( '' === trim( $code ) ) {
			return '';
		}

		return '<div class="weelloow-page-slider">' . do_shortcode( $code ) . '</div>';
	}

	public static function add_box(): void {
		foreach ( get_post_types( array( 'public' => true ) ) as $type ) {
			if ( 'attachment' === $type ) {
				continue;
			}

			add_meta_box( 'weelloow-page-slider', __( 'Page Slider', 'wee-core' ), array( self::class, 'render_box' ), $type, 'normal', 'default' );
		}
	}

	public static function render_box( \WP_Post $post ): void {
		wp_nonce_field( 'weelloow_page_slider', 'weelloow_page_slider_nonce' );
		echo '<p>' . esc_html__( 'Shortcode or HTML of a slider. It shows above or below the header, as set in Theme Options > Header > Slider Position.', 'wee-core' ) . '</p>';
		echo '<textarea class="large-text code" rows="4" name="' . esc_attr( self::META ) . '" spellcheck="false">' . esc_textarea( (string) get_post_meta( $post->ID, self::META, true ) ) . '</textarea>';
	}

	public static function save( int $post_id, \WP_Post $post ): void {
		if ( ! isset( $_POST['weelloow_page_slider_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['weelloow_page_slider_nonce'] ) ), 'weelloow_page_slider' ) ) {
			return;
		}

		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$raw  = isset( $_POST[ self::META ] ) ? wp_unslash( $_POST[ self::META ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitised below.
		$code = current_user_can( 'unfiltered_html' ) ? (string) $raw : wp_kses_post( (string) $raw );

		if ( '' === trim( $code ) ) {
			delete_post_meta( $post_id, self::META );
			return;
		}

		update_post_meta( $post_id, self::META, $code );
	}
}
