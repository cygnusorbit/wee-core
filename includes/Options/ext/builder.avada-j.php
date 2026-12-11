<?php
/**
 * Options section extension (Avada parity layer J, patch 297): Builder Elements batch 2d.
 * New Wee-Builder elements Google Map, Instagram, Portfolio and Stripe Button with Avada's rows.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Parity\ElementsF;
use WeeCore\Options\Parity\FormsX;

defined( 'ABSPATH' ) || exit;

$yn = array( 'yes' => __( 'Yes', 'wee-core' ), 'no' => __( 'No', 'wee-core' ) );
$ch = static function ( string $label, string $group, array $choices, string $default ): array {
	return F::choice( $label, $choices, $default, array( 'group' => $group ) );
};
$r  = static function ( int $min, int $max ): array {
	return array( 'min' => $min, 'max' => $max, 'step' => 1 );
};
$p  = static function ( string $title, string $text, string $button, string $which ): string {
	return FormsX::reset_note( $which, $title, $text, $button );
};

$rows = array(
	// Google Map.
	'google_map_api_type' => array( $ch( __( 'Google API Type', 'wee-core' ), 'google-map', array( 'js' => __( 'JS API', 'wee-core' ), 'embed' => __( 'Embed API', 'wee-core' ), 'static' => __( 'Static API', 'wee-core' ) ), 'js' ), __( 'Select the Google API type that should be used to load your map. The JavaScript API allows for more options and custom styling, but could be charged for by Google depending on the amount of map loads. The embed and the static API can be used for free regardless of map loads. For more information please see the Google Maps Users Guide.', 'wee-core' ) ),

	// Instagram.
	'instagram_oauth'         => array( F::note( '<strong>' . esc_html__( 'Instagram account', 'wee-core' ) . '</strong> ' . esc_html__( 'Paste a long-lived access token from your Meta app (Instagram API with Instagram Login) in "Instagram Access Token" at the end of this group and save. WeellooW refreshes it every 30 days. Instagram element documentation.', 'wee-core' ), 'instagram' ), '' ),
	'instagram_cache_timeout' => array( F::s( __( 'Check For New Posts', 'wee-core' ), 'instagram', array( 'half_hour' => __( 'Every 30 Minutes', 'wee-core' ), 'hour' => __( 'Every Hour', 'wee-core' ), 'six_hours' => __( 'Every 6 Hours', 'wee-core' ), 'half_day' => __( 'Every 12 Hours', 'wee-core' ), 'day' => __( 'Daily', 'wee-core' ) ), 'hour' ), __( 'Select when check instagram for new posts.', 'wee-core' ) ),
	'reset_instagram_caches'  => array( F::note( $p( __( 'Reset Instagram Caches', 'wee-core' ), __( 'Reset all Instagram data.', 'wee-core' ), __( 'Reset Instagram Caches', 'wee-core' ), 'instagram' ), 'instagram' ), '' ),

	// Portfolio.
	'portfolio_featured_image_size' => array( $ch( __( 'Portfolio Featured Image Size', 'wee-core' ), 'portfolio', array( 'cropped' => __( 'Fixed', 'wee-core' ), 'full' => __( 'Auto', 'wee-core' ) ), 'full' ), __( 'Controls if the featured image size is fixed (cropped) or auto (full image ratio) for portfolio elements. IMPORTANT: Fixed works best with a standard 940px site width. Auto works best with larger site widths.', 'wee-core' ) ),
	'portfolio_columns'             => array( F::n( __( 'Number of Columns', 'wee-core' ), 'portfolio', '3', '', '', '', $r( 1, 6 ) ), __( 'Set the number of columns per row. With Carousel layout this specifies the maximum amount of columns. IMPORTANT: Masonry layout does not work with 1 column.', 'wee-core' ) ),
	'portfolio_column_spacing'      => array( F::n( __( 'Column Spacing', 'wee-core' ), 'portfolio', '30', '', '', '', $r( 0, 300 ) ), __( 'Controls the column spacing for portfolio items. In pixels.', 'wee-core' ) ),
	'portfolio_items'               => array( F::n( __( 'Number of Portfolio Items Per Page', 'wee-core' ), 'portfolio', '10', '', '', '', $r( -1, 50 ) ), __( 'Controls the number of posts that display per page for portfolio elements. Set to -1 to display all. Set to 0 to use the number of posts from Settings > Reading.', 'wee-core' ) ),
	'portfolio_text_layout'         => array( $ch( __( 'Portfolio Text Layout', 'wee-core' ), 'portfolio', array( 'no_text' => __( 'No Text', 'wee-core' ), 'boxed' => __( 'Boxed', 'wee-core' ), 'unboxed' => __( 'Unboxed', 'wee-core' ) ), 'unboxed' ), __( 'Controls if the portfolio text content is displayed boxed or unboxed or is completely disabled for portfolio elements.', 'wee-core' ) ),
	'portfolio_content_length'      => array( $ch( __( 'Portfolio Text Display', 'wee-core' ), 'portfolio', array( 'full_content' => __( 'Full Content', 'wee-core' ), 'excerpt' => __( 'Excerpt', 'wee-core' ), 'no_text' => __( 'No Text', 'wee-core' ) ), 'excerpt' ), __( 'Choose how to display the post excerpt for portfolio elements. Does not apply to image rollovers.', 'wee-core' ) ),
	'portfolio_excerpt_length'      => array( F::n( __( 'Excerpt Length', 'wee-core' ), 'portfolio', '10', '', '', '', $r( 0, 500 ) ), __( 'Controls the number of words in the excerpts for portfolio elements.', 'wee-core' ) ),
	'portfolio_strip_html_excerpt'  => array( F::t( __( 'Strip HTML from Excerpt', 'wee-core' ), 'portfolio', true ), __( 'Turn on to strip HTML content from the excerpt for portfolio elements.', 'wee-core' ) ),
	'portfolio_title_display'       => array( F::s( __( 'Portfolio Title Display', 'wee-core' ), 'portfolio', array( 'all' => __( 'Title and Categories', 'wee-core' ), 'title' => __( 'Only Title', 'wee-core' ), 'cats' => __( 'Only Categories', 'wee-core' ), 'none' => __( 'None', 'wee-core' ) ), 'all' ), __( 'Controls what displays with the portfolio post title for portfolio elements.', 'wee-core' ) ),
	'portfolio_text_alignment'      => array( $ch( __( 'Portfolio Text Alignment', 'wee-core' ), 'portfolio', array( 'left' => __( 'Left', 'wee-core' ), 'center' => __( 'Center', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ) ), 'left' ), __( 'Controls the alignment of the portfolio title, categories and excerpt text when using the Portfolio Text layouts in portfolio elements.', 'wee-core' ) ),
	'portfolio_layout_padding'      => array( F::sp( __( 'Portfolio Text Layout Padding', 'wee-core' ), 'portfolio' ), __( 'Controls the padding for the portfolio text layout when using boxed mode in portfolio elements. Enter values including any valid CSS unit, ex: 25px, 25px, 25px, 25px.', 'wee-core' ) ),
	'portfolio_pagination_type'     => array( F::s( __( 'Pagination Type', 'wee-core' ), 'portfolio', array( 'pagination' => __( 'Pagination', 'wee-core' ), 'infinite_scroll' => __( 'Infinite Scroll', 'wee-core' ), 'load_more_button' => __( 'Load More Button', 'wee-core' ) ), 'pagination' ), __( 'Controls the pagination type for portfolio elements.', 'wee-core' ) ),
	'portfolio_element_load_more_posts_button_bg_color'         => array( F::c( __( 'Load More Posts Button Background Color', 'wee-core' ), 'portfolio' ), __( 'Controls the background color of the load more button for ajax post loading for portfolio elements.', 'wee-core' ) ),
	'portfolio_element_load_more_posts_button_text_color'       => array( F::c( __( 'Load More Posts Button Text Color', 'wee-core' ), 'portfolio' ), __( 'Controls the text color of the load more button for ajax post loading for portfolio elements.', 'wee-core' ) ),
	'portfolio_element_load_more_posts_hover_button_bg_color'   => array( F::c( __( 'Load More Posts Button Hover Background Color', 'wee-core' ), 'portfolio' ), __( 'Controls the hover background color of the load more button for ajax post loading for portfolio elements.', 'wee-core' ) ),
	'portfolio_element_load_more_posts_hover_button_text_color' => array( F::c( __( 'Load More Posts Hover Button Text Color', 'wee-core' ), 'portfolio' ), __( 'Controls the hover text color of the load more button for ajax post loading for portfolio elements.', 'wee-core' ) ),

	// Stripe Button.
	'stripe_button_shortcode_important_note_info' => array( F::note( '<strong>' . esc_html__( 'IMPORTANT NOTE:', 'wee-core' ) . '</strong> ' . esc_html__( 'Insert API keys to authenticate requests with Stripe. You can find the keys in your Stripe Dashboard under Developers > API keys. Secret keys are kept out of the public Export URL.', 'wee-core' ), 'stripe-button' ), '' ),
	'stripe_button_api_mode'          => array( $ch( __( 'API Mode', 'wee-core' ), 'stripe-button', array( 'live' => __( 'Live', 'wee-core' ), 'test' => __( 'Test', 'wee-core' ) ), 'test' ), __( 'Build your integration in Test mode, and switch to Live mode when you are ready.', 'wee-core' ) ),
	'stripe_button_test_secret_key'   => array( F::text( __( 'Stripe Test Secret Key', 'wee-core' ), '', array( 'group' => 'stripe-button' ) ), __( 'Enter your Stripe Test Secret Key. For more information please see Stripe API Guide.', 'wee-core' ) ),
	'stripe_button_validate_test_sk'  => array( F::note( $p( __( 'Test Secret Key Status.', 'wee-core' ), __( 'Save first, then test.', 'wee-core' ), __( 'Test Connection', 'wee-core' ), 'stripe_test' ), 'stripe-button' ), '' ),
	'stripe_button_live_secret_key'   => array( F::text( __( 'Stripe Live Secret Key', 'wee-core' ), '', array( 'group' => 'stripe-button' ) ), __( 'Enter your Live Secret Key. For more information please see Stripe API Guide.', 'wee-core' ) ),
	'stripe_button_validate_live_sk'  => array( F::note( $p( __( 'Live Secret Key Status.', 'wee-core' ), __( 'Save first, then test.', 'wee-core' ), __( 'Test Connection', 'wee-core' ), 'stripe_live' ), 'stripe-button' ), '' ),

	// Our extra row, after Avada's Instagram rows.
	'instagram_access_token' => array( F::text( __( 'Instagram Access Token', 'wee-core' ), '', array( 'group' => 'instagram' ) ), __( 'Long-lived access token of the Instagram account to show (Meta app, Instagram API with Instagram Login). Kept out of the public Export URL.', 'wee-core' ) ),
);

$fields = array();
$descs  = array();

foreach ( $rows as $id => $row ) {
	$fields[ $id ] = $row[0];

	if ( '' !== $row[1] ) {
		$descs[ $id ] = $row[1];
	}
}

return array(
	// avada-elements v6 (batch 2d)
	'groups_after' => array(
		'gallery'      => array( 'google-map' => __( 'Google Map', 'wee-core' ) ),
		'image'        => array( 'instagram' => __( 'Instagram', 'wee-core' ) ),
		'popover'      => array( 'portfolio' => __( 'Portfolio', 'wee-core' ) ),
		'social-icons' => array( 'stripe-button' => __( 'Stripe Button', 'wee-core' ) ),
	),
	'fields'       => $fields,
	'descs'        => $descs,
	'field_order'  => array_keys( $rows ),
	'hooks'        => array( ElementsF::class, 'hooks' ),
	'css'          => array( ElementsF::class, 'css' ),
);
