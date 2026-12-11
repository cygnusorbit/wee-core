<?php
/**
 * Options section extension (Avada parity layer): search.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'groups_add' => array(
	),
	'assign' => array(
	),
	'fields' => array(
		'woo_sku' => F::toggle( __( 'Search WooCommerce product SKUs', 'wee-core' ), false, array( 'desc' => __( 'Also finds products by SKU. Only has an effect when WooCommerce is active.', 'wee-core' ), 'group' => 'page' ) ),
		'form_design' => F::m( __( 'Search form design', 'wee-core' ), 'form', array( '' => __( 'Theme default', 'wee-core' ), 'pill' => __( 'Rounded pill', 'wee-core' ), 'line' => __( 'Underline only', 'wee-core' ), 'square' => __( 'Square', 'wee-core' ) ), '', '.wp-block-search__input', array( 'pill' => 'border-radius:999px;padding-inline:1.2em', 'line' => 'border:0;border-bottom:2px solid currentColor;border-radius:0;background:transparent', 'square' => 'border-radius:0' ) ),
		'live' => F::tj( __( 'Live search', 'wee-core' ), 'form', 'liveSearch', false, array( 'desc' => __( 'Shows matching results under the field while typing.', 'wee-core' ) ) ),
		'live_min' => F::nj( __( 'Live search minimum characters', 'wee-core' ), 'form', 'liveMin', 3, array( 'min' => 1, 'max' => 10, 'step' => 1, 'depends' => array( 'live' => '1' ) ) ),
		'live_height' => F::nj( __( 'Live search results height (px)', 'wee-core' ), 'form', 'liveHeight', 320, array( 'min' => 120, 'max' => 800, 'step' => 10, 'depends' => array( 'live' => '1' ) ) ),
		'live_image' => F::tj( __( 'Live search shows featured images', 'wee-core' ), 'form', 'liveImage', false, array( 'depends' => array( 'live' => '1' ) ) ),
		'res_gap' => F::d( __( 'Space between results', 'wee-core' ), 'page', 'body.search .wp-block-post-template', 'gap' ),
		'res_excerpt_words' => F::n( __( 'Search excerpt length (words)', 'wee-core' ), 'page', '', '', '', '', array( 'min' => 5, 'max' => 150, 'step' => 1 ) ),
		'res_page_type' => F::choice( __( 'Search pagination type', 'wee-core' ), array( 'numbers' => __( 'Page numbers', 'wee-core' ), 'prevnext' => __( 'Previous and next links only', 'wee-core' ), 'loadmore' => __( 'Load more button', 'wee-core' ), 'infinite' => __( 'Infinite scroll', 'wee-core' ) ), 'numbers', array( 'jskey' => 'pageType', 'group' => 'page' ) ),
	),
	'css' => static function ( array $v ): string {
		$css  = '';
		$date = 'body.search .wp-block-post-date';
		$auth = 'body.search .wp-block-post-author,body.search .wp-block-post-author-name';
		$term = 'body.search .wp-block-post-terms';

		switch ( isset( $v['res_meta'] ) ? (string) $v['res_meta'] : '' ) {
			case 'date':
				$css .= $auth . ',' . $term . '{display:none}';
				break;
			case 'author':
				$css .= $date . ',' . $term . '{display:none}';
				break;
			case 'none':
				$css .= $date . ',' . $auth . ',' . $term . '{display:none}';
				break;
		}

		if ( isset( $v['res_page_type'] ) && 'prevnext' === $v['res_page_type'] ) {
			$css .= 'body.search .wp-block-query-pagination-numbers{display:none}';
		}

		return $css;
	},
	'js' => static function ( array $v ): array {
		return array(
			'restUrl'  => esc_url_raw( rest_url( '/' ) ),
			'loadText' => __( 'Load more', 'wee-core' ),
		);
	},
	'hooks' => static function ( array $v ): void {
		if ( isset( $v['woo_sku'] ) && '1' === $v['woo_sku'] ) {
			\WeeCore\Options\Parity\Content::sku_search();
		}

		if ( isset( $v['res_excerpt_words'] ) && is_numeric( $v['res_excerpt_words'] ) ) {
			\WeeCore\Options\Parity\Content::search_excerpt( (int) $v['res_excerpt_words'] );
		}
	},
);
