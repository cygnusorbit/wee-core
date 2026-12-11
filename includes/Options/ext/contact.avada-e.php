<?php
/**
 * Options section extension (Avada parity layer E, patch 281): Contact Template, field for field.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Parity\Map;

defined( 'ABSPATH' ) || exit;

$weeo_custom = array( 'map_styling' => 'custom' );

return array(
	// avada-contact v1
	'groups' => array(
		'form'     => __( 'Contact Template', 'wee-core' ),
		'map'      => __( 'Google Map', 'wee-core' ),
		'mapstyle' => __( 'Google Map Styling', 'wee-core' ),
		'privacy'  => __( 'Privacy', 'wee-core' ),
	),
	'assign' => array(
		'privacy_on'     => 'form',
		'privacy_label'  => 'form',
		'switch_on'      => 'form',
		'map_margin_top' => 'map',
	),
	'fields' => array(
		'note_form'        => F::note( '<strong>IMPORTANT NOTE:</strong> ' . __( 'The options on this tab are only for the contact form that displays with the [weelloow_contact] shortcode (for example on your "Contact" page).', 'wee-core' ), 'form' ),
		'comment_pos'      => F::choice( __( 'Contact Form Comment Area Position', 'wee-core' ), array( 'above' => __( 'Above', 'wee-core' ), 'below' => __( 'Below', 'wee-core' ) ), 'below', array( 'group' => 'form' ) ),
		'note_map'         => F::note( '<strong>IMPORTANT NOTE:</strong> ' . __( 'The options on this tab are for the google map that displays with the [weelloow_map] shortcode (for example on your "Contact" page). The Google Maps API Key is also used by the builder map element.', 'wee-core' ), 'map' ),
		'map_api'          => F::text( __( 'Google Maps API Key', 'wee-core' ), '', array( 'group' => 'map' ) ),
		'map_api_type'     => F::choice( __( 'Google API Type', 'wee-core' ), array( 'js' => __( 'JS API', 'wee-core' ), 'embed' => __( 'Embed API', 'wee-core' ) ), 'js', array( 'group' => 'map' ) ),
		'map_embed_type'   => F::choice( __( 'Map Type', 'wee-core' ), array( 'roadmap' => __( 'Roadmap', 'wee-core' ), 'satellite' => __( 'Satellite', 'wee-core' ) ), 'roadmap', array( 'group' => 'map' ) ),
		'map_addresses'    => F::area( __( 'Google Map Address', 'wee-core' ), 'text', '', array( 'group' => 'map' ) ),
		'map_dims'         => F::dims( __( 'Google Map Dimensions', 'wee-core' ), 'map', '100%|415px' ),
		'map_pin'          => F::toggle( __( 'Address Pin', 'wee-core' ), true, array( 'group' => 'map' ) ),
		'map_pin_anim'     => F::toggle( __( 'Address Pin Animation', 'wee-core' ), true, array( 'group' => 'map' ) ),
		'map_popup'        => F::toggle( __( 'Map Popup On Click', 'wee-core' ), false, array( 'group' => 'map' ) ),
		'map_scroll'       => F::toggle( __( 'Map Zoom With Scrollwheel', 'wee-core' ), true, array( 'group' => 'map' ) ),
		'map_scale'        => F::toggle( __( 'Map Scale', 'wee-core' ), true, array( 'group' => 'map' ) ),
		'map_zoomctl'      => F::toggle( __( 'Map Zoom Control Icons', 'wee-core' ), true, array( 'group' => 'map' ) ),
		'note_mapstyle'    => F::note( '<strong>IMPORTANT NOTE:</strong> ' . __( 'The options on this tab are only for the google map of the [weelloow_map] shortcode, they do not control the builder map element. These options are only available for the JS API type.', 'wee-core' ), 'mapstyle' ),
		'map_styling'      => F::select( __( 'Select the Map Styling', 'wee-core' ), array( 'default' => __( 'Default Styling', 'wee-core' ), 'theme' => __( 'Theme Styling', 'wee-core' ), 'custom' => __( 'Custom Styling', 'wee-core' ) ), 'default', array( 'group' => 'mapstyle' ) ),
		'map_infobox'      => F::select( __( 'Info Box Styling', 'wee-core' ), array( 'default' => __( 'Default Infobox', 'wee-core' ), 'custom' => __( 'Custom Infobox', 'wee-core' ) ), 'default', array( 'group' => 'mapstyle' ) ),
		'map_info_content' => F::area( __( 'Info Box Content', 'wee-core' ), 'text', '', array( 'group' => 'mapstyle' ) ),
		'map_info_bg'      => F::c( __( 'Info Box Background Color', 'wee-core' ), 'mapstyle' ),
		'map_info_color'   => F::c( __( 'Info Box Text Color', 'wee-core' ), 'mapstyle' ),
		'map_marker'       => F::area( __( 'Custom Marker Icon', 'wee-core' ), 'text', '', array( 'group' => 'mapstyle' ) ),
	),
	'fields_override' => array(
		'privacy_label'  => F::area( __( 'Agreement text', 'wee-core' ), 'html', 'By checking this box, you confirm that you have read and are agreeing to our {privacy} regarding the storage of the data submitted through this form.', array( 'group' => 'form' ) ),
		'map_address'    => F::text( __( 'Address or place', 'wee-core' ), '', array( 'group' => 'map' ) ),
		'map_type'       => F::select( __( 'Map type', 'wee-core' ), array( 'roadmap' => __( 'Roadmap', 'wee-core' ), 'satellite' => __( 'Satellite', 'wee-core' ), 'hybrid' => __( 'Hybrid', 'wee-core' ), 'terrain' => __( 'Terrain', 'wee-core' ) ), 'roadmap', array( 'group' => 'map' ) ),
		'map_zoom'       => F::n( __( 'Zoom (1 to 21)', 'wee-core' ), 'map', '8', '', '', '', array( 'min' => 0, 'max' => 22, 'step' => 1 ) ),
		'map_margin_top' => F::d( __( 'Space above the map', 'wee-core' ), 'map', '', 'margin-top', '55px' ),
		'map_overlay'    => F::c( __( 'Colour laid over the map', 'wee-core' ), 'mapstyle', '.weelloow-map:not(.weelloow-map--js)::after', 'background' ),
	),
	'descs' => array(
		'recipient'        => __( 'Enter the email address the form should be sent to. This only works for the form on the contact page template.', 'wee-core' ),
		'comment_pos'      => __( 'Controls the position of the comment field with respect to the other fields.', 'wee-core' ),
		'privacy_on'       => __( 'Turn on to display a checkbox and custom label that has to be checked in order to confirm data privacy terms and that the form can be sent.', 'wee-core' ),
		'privacy_label'    => __( 'Enter the contents that should be displayed as label for the data privacy checkbox. Can contain HTML.', 'wee-core' ),
		'map_api'          => __( 'Follow the steps in the Google docs to get the API key. This key applies to both the contact page map and Avada Builder google map element.', 'wee-core' ),
		'map_api_type'     => __( 'Select the Google API type that should be used to load your map. The JavaScript API allows for more options and custom styling, but could be charged for by Google depending on map loads, while the embed API can be used for free regardless of map loads. For more information please see the Google Maps Users Guide.', 'wee-core' ),
		'map_address'      => __( "Add the address of the location you wish to display. Leave empty, if you don't want to display a map on the contact page. Address example: 775 New York Ave, Brooklyn, Kings, New York 11203. If the location is off, please try to use long/lat coordinates. ex: 12.381068,-1.492711.", 'wee-core' ),
		'map_embed_type'   => __( 'Select the type of google map to display.', 'wee-core' ),
		'map_addresses'    => __( "Add the address to the location you wish to display. Leave empty, if you don't want to display a map on the contact page. Single address example: 775 New York Ave, Brooklyn, Kings, New York 11203. If the location is off, please try to use long/lat coordinates with latlng=. ex: latlng=12.381068,-1.492711. For multiple addresses, separate addresses by using the | symbol. ex: Address 1|Address 2|Address 3.", 'wee-core' ),
		'map_type'         => __( 'Controls the type of google map that displays.', 'wee-core' ),
		'map_dims'         => __( 'Controls the width and height of the google map. NOTE: height does not accept percentage value. Enter values including any valid CSS unit, ex: 100%, 415px.', 'wee-core' ),
		'map_margin_top'   => __( 'This is only applied to google maps that are not 100% width. It controls the distance to menu/page title. Enter value including any valid CSS unit, ex: 55px.', 'wee-core' ),
		'map_zoom'         => __( 'Choose the zoom level for the map. 0 corresponds to a map of the earth fully zoomed out, and larger zoom levels zoom in at a higher resolution.', 'wee-core' ),
		'map_pin'          => __( 'Turn on to display the google map address pin.', 'wee-core' ),
		'map_pin_anim'     => __( 'Turn on to enable address pin animation when the map first loads.', 'wee-core' ),
		'map_popup'        => __( 'Turn on to require a click to display the popup graphic with address info for the pin on the map.', 'wee-core' ),
		'map_scroll'       => __( 'Turn on to enable zooming using the mouse scroll wheel. Use Cmd/Ctrl key + scroll to zoom. If set to no, zooming through two-finger movements (cooperative gesture handling) will be enabled.', 'wee-core' ),
		'map_scale'        => __( 'Turn on to display the google map scale.', 'wee-core' ),
		'map_zoomctl'      => __( 'Turn on to display the google map zoom control icons.', 'wee-core' ),
		'map_styling'      => __( 'Controls the google map styles. Default is google style, Theme is our style, or choose Custom to select your own style options below.', 'wee-core' ),
		'map_overlay'      => __( 'Custom styling setting only. Pick any overlaying color for the map besides pure black or white. Works best with "roadmap" type.', 'wee-core' ),
		'map_infobox'      => __( 'Custom styling setting only. Controls the styling of the info box.', 'wee-core' ),
		'map_info_content' => __( 'Custom styling setting only. Type in custom info box content to replace the default address string. For multiple addresses, separate info box contents by using the | symbol. ex: InfoBox 1|InfoBox 2|InfoBox 3', 'wee-core' ),
		'map_info_bg'      => __( 'Custom styling setting only. Controls the info box background color.', 'wee-core' ),
		'map_info_color'   => __( 'Custom styling setting only. Controls the info box text color.', 'wee-core' ),
		'map_marker'       => __( 'Custom styling setting only. Use full image urls for custom marker icons or input "theme" for our custom marker. For multiple addresses, separate icons by using the | symbol or use one for all. ex: Icon 1|Icon 2|Icon 3', 'wee-core' ),
	),
	'deps' => array(
		'recipient'      => array(),
		'privacy_label'  => array( 'privacy_on' => '1' ),
		'map_address'    => array( 'map_api_type' => 'embed' ),
		'map_embed_type' => array( 'map_api_type' => 'embed' ),
	),
	'field_order' => array(
		'note_form', 'recipient', 'comment_pos', 'privacy_on', 'privacy_label',
		'note_map', 'map_api', 'map_api_type', 'map_address', 'map_embed_type', 'map_addresses', 'map_type', 'map_dims', 'map_margin_top', 'map_zoom', 'map_pin', 'map_pin_anim', 'map_popup', 'map_scroll', 'map_scale', 'map_zoomctl',
		'note_mapstyle', 'map_styling', 'map_overlay', 'map_infobox', 'map_info_content', 'map_info_bg', 'map_info_color', 'map_marker',
	),
	'css' => static function ( array $v ): string {
		return Map::css( $v );
	},
);
