<?php
/**
 * Options section: Contact Template (the [weelloow_contact] form).
 *
 * @package WeeCore
 */

use WeeCore\Options\Contact;
use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Contact Template', 'wee-core' ),
	'icon'   => 'dashicons-email-alt',
	'order'  => 130,
	'fields' => array(
		'enabled'     => F::toggle( __( 'Enable the contact form', 'wee-core' ), false, array( 'desc' => __( 'Add it to any page with the shortcode [weelloow_contact].', 'wee-core' ) ) ),
		'recipient'   => F::text( __( 'Send messages to', 'wee-core' ), '', array( 'desc' => __( 'Empty uses the site admin email.', 'wee-core' ), 'depends' => array( 'enabled' => '1' ) ) ),
		'subject'     => F::text( __( 'Email subject', 'wee-core' ), '[{site}] New message', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'phone'       => F::toggle( __( 'Ask for a phone number', 'wee-core' ), false, array( 'depends' => array( 'enabled' => '1' ) ) ),
		'button'      => F::text( __( 'Button text', 'wee-core' ), 'Send message', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'success'     => F::text( __( 'Message after sending', 'wee-core' ), 'Thank you. Your message was sent.', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'error'       => F::text( __( 'Message when sending fails', 'wee-core' ), 'Sorry, your message could not be sent. Please check the form and try again.', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'send_copy'   => F::toggle( __( 'Send a copy to the visitor', 'wee-core' ), false, array( 'depends' => array( 'enabled' => '1' ) ) ),
		'min_seconds' => F::number( __( 'Minimum seconds to fill in the form', 'wee-core' ), 3, array( 'min' => 0, 'max' => 60, 'step' => 1, 'desc' => __( 'Submissions faster than this are treated as spam.', 'wee-core' ), 'depends' => array( 'enabled' => '1' ) ) ),
	),
	'hooks'  => static function ( array $v ): void {
		if ( '1' !== $v['enabled'] || ! \WeeCore\Options\Parity\Advanced::flag( 'pt_forms', true ) ) {
			return;
		}

		add_shortcode(
			'weelloow_contact',
			static function () use ( $v ): string {
				return Contact::form( $v );
			}
		);
	},
);
