<?php
/**
 * Options section extension (Avada parity layer I, patch 296): Builder Elements batch 2c.
 * New Wee-Builder elements Carousel, Chart, OpenStreetMap and User Login with Avada's rows.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Parity\ElementsE;

defined( 'ABSPATH' ) || exit;

$yn = array( 'yes' => __( 'Yes', 'wee-core' ), 'no' => __( 'No', 'wee-core' ) );
$ch = static function ( string $label, string $group, array $choices, string $default ): array {
	return F::choice( $label, $choices, $default, array( 'group' => $group ) );
};

$styles = array( 'osm-carto' => 'OSM Carto', 'osm-fr' => 'OSM France', 'osm-de' => 'OSM Deutschland', 'stamen-toner' => 'Stamen Toner', 'stamen-terrain' => 'Stamen Terrain', 'stamen-watercolor' => 'Stamen Watercolor', 'topomap' => __( 'Topography', 'wee-core' ), 'carto-db' => 'Carto Light', 'carto-dark' => 'Carto Dark', 'esri-world' => 'Esri World Street', 'esri-imagery' => 'Esri Imagery', 'esri-topo' => 'Esri Topo Map', 'mb-streets-v12' => 'Mapbox Streets', 'mb-outdoors-v12' => 'Mapbox Outdoors', 'mb-light-v11' => 'Mapbox Light', 'mb-dark-v11' => 'Mapbox Dark', 'mb-satellite-streets-v12' => 'Mapbox Satellite Streets' );

$rows = array(
	// Carousel.
	'carousel_nav_color'   => array( F::c( __( 'Carousel Navigation Box Color', 'wee-core' ), 'carousel' ), __( 'Controls the color of the navigation box for carousel sliders.', 'wee-core' ) ),
	'carousel_hover_color' => array( F::c( __( 'Carousel Hover Navigation Box Color', 'wee-core' ), 'carousel' ), __( 'Controls the color of the hover navigation box for carousel sliders.', 'wee-core' ) ),
	'carousel_speed'       => array( F::n( __( 'Carousel Autoplay Speed', 'wee-core' ), 'carousel', '2500', '', '', '', array( 'min' => 500, 'max' => 20000, 'step' => 250 ) ), __( 'Controls the autoplay speed of all carousel elements. ex: 1000 = 1 second.', 'wee-core' ) ),

	// Chart.
	'chart_legend_position' => array( $ch( __( 'Legend Position', 'wee-core' ), 'chart', array( 'top' => __( 'Top', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ), 'bottom' => __( 'Bottom', 'wee-core' ), 'left' => __( 'Left', 'wee-core' ), 'off' => __( 'Off', 'wee-core' ) ), 'top' ), __( 'Set chart legend position. Note that on mobile devices legend will be positioned below the chart when left or right position is used.', 'wee-core' ) ),
	'chart_show_tooltips'   => array( $ch( __( 'Show Tooltips', 'wee-core' ), 'chart', $yn, 'yes' ), __( 'Choose whether tooltips should be displayed on hover. If your chart is in a column and the column has a hover type or link, tooltips are disabled.', 'wee-core' ) ),
	'chart_bg_color'        => array( F::c( __( 'Chart Background Color', 'wee-core' ), 'chart' ), __( 'Controls the background of the chart.', 'wee-core' ) ),
	'chart_axis_text_color' => array( F::c( __( 'Chart Axis Text Color', 'wee-core' ), 'chart' ), __( 'Controls the text color of the x-axis and y-axis.', 'wee-core' ) ),
	'chart_gridline_color'  => array( F::c( __( 'Chart Gridline Color', 'wee-core' ), 'chart' ), __( 'Controls the color of the chart background grid lines and values.', 'wee-core' ) ),

	// OpenStreetMap.
	'openstreetmap_map_style'           => array( F::s( __( 'Map Style', 'wee-core' ), 'openstreetmap', $styles, 'osm-carto' ), __( 'Select the map style. For more information about licensing, please see the documentation Raster Tile Providers . The Mapbox, Carto and Stamen styles are served by providers that require a free API key, entered below.', 'wee-core' ) ),
	'openstreetmap_retina_tiles'        => array( F::t( __( 'High-DPI Map Tiles', 'wee-core' ), 'openstreetmap', false ), __( 'Turn on to request sharper tiles on high-DPI (retina) screens. Only the Carto, Stamen and Mapbox styles serve them; the OpenStreetMap, Topography and Esri styles are unaffected. This doubles the number of tile requests made on high-DPI screens, which counts against the free allowance on your API key.', 'wee-core' ) ),
	'openstreetmap_mapbox_access_token' => array( F::text( __( 'MapBox Access Token', 'wee-core' ), '', array( 'group' => 'openstreetmap' ) ), __( 'Enter your MapBox Access Token to use custom MapBox tiles. For more information please see MapBox Access Token Guide. Tile requests are made by the visitor\'s browser, so this token is visible in the page source -- restrict it to your own domain in your MapBox account so it cannot be used elsewhere.', 'wee-core' ) ),
	'openstreetmap_carto_api_key'       => array( F::text( __( 'Carto API Key', 'wee-core' ), '', array( 'group' => 'openstreetmap' ) ), __( 'Required for the Carto Light and Carto Dark styles. Carto now stamps "API Key Required" across every tile it serves without a key. The key is free and is emailed to you immediately, with no account needed; request one at Carto Basemaps API Key. Each site needs its own key. Tile requests are made by the visitor\'s browser, so this key is visible in the page source -- give Carto the domain it will be used on when you request it.', 'wee-core' ) ),
	'openstreetmap_stadia_api_key'      => array( F::text( __( 'Stadia Maps API Key', 'wee-core' ), '', array( 'group' => 'openstreetmap' ) ), __( 'Required for the Stamen Toner, Stamen Terrain and Stamen Watercolor styles. Stamen retired its own tile servers and handed these styles to Stadia Maps, which serves them on a free tier. Sign up at Stadia Maps to get a key. Tile requests are made by the visitor\'s browser, so this key is visible in the page source -- add your domain to the property allowlist in your Stadia account so it cannot be used elsewhere.', 'wee-core' ) ),

	// User Login.
	'user_login_text_align'             => array( $ch( __( 'User Login Text Align', 'wee-core' ), 'user-login', array( 'textflow' => __( 'Text Flow', 'wee-core' ), 'center' => __( 'Center', 'wee-core' ) ), 'center' ), __( 'Controls the alignment of all user login content. "Text Flow" follows the default text align of the site. "Center" will center all elements.', 'wee-core' ) ),
	'user_login_form_field_layout'      => array( $ch( __( 'User Login Form Field Layout', 'wee-core' ), 'user-login', array( 'stacked' => __( 'Stacked', 'wee-core' ), 'floated' => __( 'Floated', 'wee-core' ) ), 'stacked' ), __( 'Choose if form fields should be stacked and full width, or if they should be floated. IMPORTANT: This option only works for the login and the register form.', 'wee-core' ) ),
	'user_login_form_show_labels'       => array( $ch( __( 'User Login Show Labels', 'wee-core' ), 'user-login', $yn, 'no' ), __( 'Controls if the form field labels should be shown.', 'wee-core' ) ),
	'user_login_form_show_placeholders' => array( $ch( __( 'User Login Show Placeholders', 'wee-core' ), 'user-login', $yn, 'yes' ), __( 'Controls if the form field placeholders should be shown.', 'wee-core' ) ),
	'user_login_form_show_remember_me'  => array( $ch( __( 'User Login Show Remember Me Checkbox', 'wee-core' ), 'user-login', $yn, 'no' ), __( 'Controls if the remenber me checkbox should be displayed in the login form.', 'wee-core' ) ),
	'user_login_form_background_color'  => array( F::c( __( 'User Login Form Background Color', 'wee-core' ), 'user-login' ), __( 'Controls the color of the form background.', 'wee-core' ) ),
);

$fields = array();
$descs  = array();

foreach ( $rows as $id => $row ) {
	$fields[ $id ] = $row[0];
	$descs[ $id ]  = $row[1];
}

return array(
	// avada-elements v5 (batch 2c)
	'groups_after' => array(
		'button'    => array( 'carousel' => __( 'Carousel', 'wee-core' ), 'chart' => __( 'Chart', 'wee-core' ) ),
		'modal'     => array( 'openstreetmap' => __( 'OpenStreetMap', 'wee-core' ) ),
		'accordion' => array( 'user-login' => __( 'User Login', 'wee-core' ) ),
	),
	'fields'       => $fields,
	'descs'        => $descs,
	'field_order'  => array_keys( $rows ),
	'hooks'        => array( ElementsE::class, 'hooks' ),
	'css'          => array( ElementsE::class, 'css' ),
);
