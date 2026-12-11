<?php
/**
 * The [weelloow_contact] shortcode: a simple contact form that emails the site owner.
 *
 * @package WeeCore
 */

namespace WeeCore\Options;

defined( 'ABSPATH' ) || exit;

final class Contact {

	public static function hooks(): void {
		add_action( 'admin_post_nopriv_weelloow_contact', array( self::class, 'handle' ) );
		add_action( 'admin_post_weelloow_contact', array( self::class, 'handle' ) );
	}

	private static function stamp( int $time ): string {
		return $time . '.' . substr( wp_hash( 'weelloow_contact|' . $time ), 0, 16 );
	}

	/**
	 * @param array<string,string> $v Contact section values.
	 */
	public static function form( array $v ): string {
		$state = isset( $_GET['weelloow_contact'] ) ? sanitize_key( wp_unslash( $_GET['weelloow_contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$out   = '<form class="weelloow-contact" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';

		if ( 'sent' === $state ) {
			$out .= '<div class="weelloow-contact__notice weelloow-contact__notice--ok" role="status">' . esc_html( $v['success'] ) . '</div>';
		} elseif ( '' !== $state ) {
			$out .= '<div class="weelloow-contact__notice weelloow-contact__notice--error" role="alert">' . esc_html( $v['error'] ) . '</div>';
		}

		$out .= '<input type="hidden" name="action" value="weelloow_contact"><input type="hidden" name="weelloow_stamp" value="' . esc_attr( self::stamp( time() ) ) . '">';
		$out .= wp_nonce_field( 'weelloow_contact', '_wpnonce', true, false );
		$out .= '<input type="hidden" name="weelloow_back" value="' . esc_url( get_permalink() ? get_permalink() : home_url( '/' ) ) . '">';
		$weeo_at = 0;
		$out .= '<div class="weelloow-hp" aria-hidden="true"><label>Website<input type="text" name="weelloow_website" tabindex="-1" autocomplete="off"></label></div>';
		$weeo_at = strlen( $out );
		$out .= '<p><label for="weelloow-c-name">' . esc_html__( 'Name', 'wee-core' ) . '</label><input type="text" id="weelloow-c-name" name="weelloow_name" required></p>';
		$out .= '<p><label for="weelloow-c-email">' . esc_html__( 'Email', 'wee-core' ) . '</label><input type="email" id="weelloow-c-email" name="weelloow_email" required></p>';

		if ( '1' === $v['phone'] ) {
			$out .= '<p><label for="weelloow-c-phone">' . esc_html__( 'Phone', 'wee-core' ) . '</label><input type="tel" id="weelloow-c-phone" name="weelloow_phone"></p>';
		}

		$msg  = '<p><label for="weelloow-c-message">' . esc_html__( 'Message', 'wee-core' ) . '</label><textarea id="weelloow-c-message" name="weelloow_message" rows="6" required></textarea></p>';
		$out  = isset( $v['comment_pos'] ) && 'above' === $v['comment_pos'] ? substr( $out, 0, $weeo_at ) . $msg . substr( $out, $weeo_at ) : $out . $msg;
		if ( isset( $v['privacy_on'] ) && '1' === $v['privacy_on'] ) {
			$url   = (string) get_privacy_policy_url();
			$tags  = array( 'a' => array( 'href' => true, 'target' => true, 'rel' => true ), 'strong' => array(), 'b' => array(), 'em' => array(), 'i' => array(), 'br' => array() );
			$label = wp_kses( (string) $v['privacy_label'], $tags );
			$label = str_replace( '{privacy}', '' !== $url ? '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html__( 'privacy policy', 'wee-core' ) . '</a>' : esc_html__( 'privacy policy', 'wee-core' ), $label );
			$out  .= '<p class="weelloow-contact__privacy"><label class="weelloow-switch"><input type="checkbox" name="weelloow_privacy" value="1" required><span class="weelloow-switch__track" aria-hidden="true"></span><span class="weelloow-switch__text">' . wp_kses( $label, $tags ) . '</span></label></p>';
		}

		$out .= Captcha::widget() . \WeeCore\Options\Parity\FormsX::view_mark();
		$out .= '<p><button type="submit" class="wp-element-button">' . esc_html( $v['button'] ) . '</button></p></form>';

		return $out;
	}

	/**
	 * Check and send one submission.
	 *
	 * @param array<string,string> $in Cleaned input: name, email, phone, message, stamp, website.
	 * @param array<string,string> $v  Contact section values.
	 * @return string sent, spam, invalid or error.
	 */
	public static function process( array $in, array $v ): string {
		if ( '' !== $in['website'] ) {
			return 'spam';
		}

		$parts = explode( '.', $in['stamp'] );
		$time  = (int) $parts[0];

		if ( 2 !== count( $parts ) || ! hash_equals( self::stamp( $time ), $in['stamp'] ) || ( time() - $time ) < (int) $v['min_seconds'] || ( time() - $time ) > DAY_IN_SECONDS ) {
			return 'spam';
		}

		if ( isset( $v['privacy_on'] ) && '1' === $v['privacy_on'] && ( ! isset( $in['privacy'] ) || '1' !== $in['privacy'] ) ) {
			return 'invalid';
		}

		if ( '' === $in['name'] || ! is_email( $in['email'] ) || '' === $in['message'] ) {
			return 'invalid';
		}

		$to      = is_email( $v['recipient'] ) ? $v['recipient'] : get_option( 'admin_email' );
		$subject = str_replace( '{site}', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $v['subject'] );
		$body    = sprintf( "%s: %s\n%s: %s\n", __( 'Name', 'wee-core' ), $in['name'], __( 'Email', 'wee-core' ), $in['email'] );
		$body   .= '' !== $in['phone'] ? sprintf( "%s: %s\n", __( 'Phone', 'wee-core' ), $in['phone'] ) : '';
		$body   .= "\n" . $in['message'] . "\n";
		$headers = array( 'Reply-To: ' . $in['name'] . ' <' . $in['email'] . '>' );
		$ok      = wp_mail( $to, $subject, $body, $headers );

		if ( $ok && '1' === $v['send_copy'] ) {
			wp_mail( $in['email'], $subject, $body );
		}

		return $ok ? 'sent' : 'error';
	}

	public static function handle(): void {
		check_admin_referer( 'weelloow_contact' );

		$all = Store::values();
		$v   = isset( $all['contact'] ) ? $all['contact'] : array();
		$get = static function ( string $key, bool $multiline = false ): string {
			$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification,WordPress.Security.ValidatedSanitizedInput

			if ( ! is_scalar( $raw ) ) {
				return '';
			}

			return $multiline ? sanitize_textarea_field( (string) $raw ) : sanitize_text_field( (string) $raw );
		};
		$state = 'invalid';

		if ( isset( $v['enabled'] ) && '1' === $v['enabled'] ) {
			$state = ! Captcha::passes() ? 'spam' : self::process(
				array(
					'name'    => $get( 'weelloow_name' ),
					'email'   => sanitize_email( $get( 'weelloow_email' ) ),
					'phone'   => $get( 'weelloow_phone' ),
					'message' => $get( 'weelloow_message', true ),
					'stamp'   => $get( 'weelloow_stamp' ),
					'website' => $get( 'weelloow_website' ),
					'privacy' => $get( 'weelloow_privacy' ),
				),
				$v
			);
		}

		if ( 'sent' === $state ) {
			\WeeCore\Options\Parity\FormsX::hubspot(
				array(
					'name'    => $get( 'weelloow_name' ),
					'email'   => sanitize_email( $get( 'weelloow_email' ) ),
					'phone'   => $get( 'weelloow_phone' ),
					'message' => $get( 'weelloow_message', true ),
				)
			);
		}

		$back = isset( $_POST['weelloow_back'] ) ? esc_url_raw( wp_unslash( $_POST['weelloow_back'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$back = wp_validate_redirect( $back, home_url( '/' ) );

		wp_safe_redirect( add_query_arg( 'weelloow_contact', 'sent' === $state ? 'sent' : $state, $back ) );

		if ( ! defined( 'WEE_CORE_TESTING' ) ) {
			exit;
		}
	}
}
