<?php
/**
 * Options section extension: search.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'form' => __( 'Search Form', 'wee-core' ),
		'page' => __( 'Search Page', 'wee-core' ),
	),
	'assign' => array(
		'placeholder' => 'form',
		'posts' => 'page',
		'pages' => 'page',
		'portfolio' => 'page',
		'per_page' => 'page',
		'exclude_ids' => 'page',
	),
	'fields' => array(
		'form_width' => F::d( __( 'Form width', 'wee-core' ), 'form', '.wp-block-search', 'max-width' ),
		'input_bg' => F::c( __( 'Field background', 'wee-core' ), 'form', '.wp-block-search__input', 'background' ),
		'input_text' => F::c( __( 'Field text colour', 'wee-core' ), 'form', '.wp-block-search__input', 'color' ),
		'input_border' => F::c( __( 'Field border colour', 'wee-core' ), 'form', '.wp-block-search__input', 'border-color' ),
		'input_radius' => F::d( __( 'Field corner radius', 'wee-core' ), 'form', '.wp-block-search__input', 'border-radius' ),
		'input_pad' => F::d( __( 'Field padding', 'wee-core' ), 'form', '.wp-block-search__input', 'padding' ),
		'btn_bg' => F::c( __( 'Button background', 'wee-core' ), 'form', '.wp-block-search__button', 'background' ),
		'btn_color' => F::c( __( 'Button text colour', 'wee-core' ), 'form', '.wp-block-search__button', 'color' ),
		'btn_radius' => F::d( __( 'Button corner radius', 'wee-core' ), 'form', '.wp-block-search__button', 'border-radius' ),
		'res_columns' => F::m( __( 'Result columns', 'wee-core' ), 'page', array( '' => __( '1', 'wee-core' ), '2' => __( '2', 'wee-core' ), '3' => __( '3', 'wee-core' ) ), '', 'body.search .wp-block-post-template', array( '2' => 'display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:2rem;list-style:none;padding:0', '3' => 'display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:2rem;list-style:none;padding:0' ) ),
		'res_card_bg' => F::c( __( 'Result background', 'wee-core' ), 'page', 'body.search .wp-block-post-template>li', 'background' ),
		'res_card_pad' => F::d( __( 'Result padding', 'wee-core' ), 'page', 'body.search .wp-block-post-template>li', 'padding' ),
		'res_title_size' => F::d( __( 'Result title size', 'wee-core' ), 'page', 'body.search .wp-block-post-title', 'font-size' ),
		'res_title_color' => F::c( __( 'Result title colour', 'wee-core' ), 'page', 'body.search .wp-block-post-title a', 'color' ),
	),
);
