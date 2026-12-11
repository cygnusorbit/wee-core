<?php
/**
 * Options section extension (Avada parity layer E, patch 287): Maintenance Mode, field for field.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Parity\Auth;

defined( 'ABSPATH' ) || exit;

return array(
	// avada-maintenance v1
	'fields' => array(
		'mode'     => F::choice( __( 'Mode', 'wee-core' ), array( '' => __( 'Off', 'wee-core' ), 'maintenance' => __( 'Maintenance', 'wee-core' ), 'coming_soon' => __( 'Coming Soon', 'wee-core' ) ), '' ),
		'template' => F::select( __( 'Page Template', 'wee-core' ), Auth::pages( __( 'Default Template', 'wee-core' ) ), '0' ),
		'roles'    => F::multi( __( 'User Roles For Access', 'wee-core' ), '', array( 'editor' => __( 'Editor', 'wee-core' ), 'author' => __( 'Author', 'wee-core' ), 'contributor' => __( 'Contributor', 'wee-core' ), 'subscriber' => __( 'Subscriber', 'wee-core' ) ), '' ),
		'robots'   => F::choice( __( 'Robots Meta Tag', 'wee-core' ), array( 'index' => __( 'Index/Follow', 'wee-core' ), 'noindex' => __( 'Noindex/Nofollow', 'wee-core' ) ), 'noindex' ),
	),
	'descs' => array(
		'mode'        => __( 'Set your site to Maintenance Mode to take it offline temporarily (status code 503), or to Coming Soon mode (status code 200), taking it offline until it is ready to be launched.', 'wee-core' ),
		'redirect_to' => __( 'If set, this option will redirect users without access to the URL given. Enter with protocol (e.g. https://).', 'wee-core' ),
		'template'    => __( 'Select a WeellooW Library template for the Maintenance or Coming Soon page. Any published page can be used as the template.', 'wee-core' ),
		'roles'       => __( 'Select the user roles that should be able to access the site when maintenance mode is turned on. NOTE: Administrators will always have access.', 'wee-core' ),
		'exclude'     => __( 'Exclude parts of your site like feed, pages, or archives from Maintenance or Coming Soon mode. Add one slug or URL per line.', 'wee-core' ),
		'title'       => __( 'This will also be used in the default page template. Leave empty for default title.', 'wee-core' ),
		'robots'      => __( 'Decide whether the Maintenance or Coming Soon page should get indexed by search engines.', 'wee-core' ),
	),
	'deps' => array(
		'retry' => array(), 'title' => array(), 'message' => array(), 'bg' => array(), 'text' => array(), 'allow_ips' => array(),
	),
	'field_order' => array( 'mode', 'redirect_to', 'template', 'roles', 'exclude', 'title', 'robots' ),
);
