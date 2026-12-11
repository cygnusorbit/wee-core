<?php
/**
 * Options section: Privacy and Consent (cookie notice, avatars, comment IPs).
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Privacy & Consent', 'wee-core' ),
	'icon'   => 'dashicons-privacy',
	'order'  => 140,
	'fields' => array(
		'enabled'        => F::toggle( __( 'Show a cookie notice', 'wee-core' ), false ),
		'message'        => F::area( __( 'Notice text', 'wee-core' ), 'html', 'We use cookies to improve your experience.', array( 'rows' => 3, 'depends' => array( 'enabled' => '1' ) ) ),
		'accept'         => F::text( __( 'Accept button text', 'wee-core' ), 'Accept', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'show_decline'   => F::toggle( __( 'Show a decline button', 'wee-core' ), true, array( 'depends' => array( 'enabled' => '1' ) ) ),
		'decline'        => F::text( __( 'Decline button text', 'wee-core' ), 'Decline', array( 'depends' => array( 'show_decline' => '1' ) ) ),
		'policy_url'     => F::url( __( 'Privacy policy link', 'wee-core' ), '', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'policy_label'   => F::text( __( 'Privacy policy link text', 'wee-core' ), 'Privacy policy', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'position'       => F::choice(
			__( 'Position', 'wee-core' ),
			array(
				'bottom' => __( 'Bottom', 'wee-core' ),
				'top'    => __( 'Top', 'wee-core' ),
			),
			'bottom',
			array( 'depends' => array( 'enabled' => '1' ) )
		),
		'days'           => F::number( __( 'Remember the choice for (days)', 'wee-core' ), 180, array( 'min' => 1, 'max' => 730, 'step' => 1, 'depends' => array( 'enabled' => '1' ) ) ),
		'bg'             => F::color( __( 'Notice background', 'wee-core' ), '#111827', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'text'           => F::color( __( 'Notice text colour', 'wee-core' ), '#ffffff', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'btn_bg'         => F::color( __( 'Accept button background', 'wee-core' ), '#2b59ff', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'btn_text'       => F::color( __( 'Accept button text', 'wee-core' ), '#ffffff', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'no_gravatar'    => F::toggle( __( 'Do not load Gravatar images', 'wee-core' ), false, array( 'desc' => __( 'Stops requests to gravatar.com for commenter avatars.', 'wee-core' ) ) ),
		'anonymize_ip'   => F::toggle( __( 'Anonymise commenter IP addresses', 'wee-core' ), false, array( 'desc' => __( 'Stores a shortened IP address with new comments.', 'wee-core' ) ) ),
	),
	'hooks'  => static function ( array $v ): void {
		if ( '1' === $v['no_gravatar'] ) {
			add_filter( 'pre_option_show_avatars', '__return_zero' );
		}

		if ( '1' === $v['anonymize_ip'] ) {
			add_filter(
				'pre_comment_user_ip',
				static function ( $ip ) {
					return is_string( $ip ) && '' !== $ip ? wp_privacy_anonymize_ip( $ip ) : $ip;
				}
			);
		}

		// Consent bar: Parity\Privacy (patch 283).
	},
	'js'     => static function ( array $v ): array {
		return '1' === $v['enabled'] ? array(
			'cookie' => 'weelloow_consent',
			'days'   => (int) $v['days'],
		) : array();
	},
	'css'    => static function ( array $v ): string {
		if ( '1' !== $v['enabled'] ) {
			return '';
		}

		return '.weelloow-cookie{background:' . $v['bg'] . ';color:' . $v['text'] . '}.weelloow-cookie__accept{background:' . $v['btn_bg'] . ';color:' . $v['btn_text'] . '}';
	},
);
