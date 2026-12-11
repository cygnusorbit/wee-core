<?php
/**
 * Options section: Page Title Bar.
 *
 * @package WeeCore
 */

use WeeCore\Options\Chrome;
use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'title'      => __( 'Page Title Bar', 'wee-core' ),
	'icon'       => 'dashicons-slides',
	'order'      => 65,
	'fields'     => array(
		'enabled'            => F::toggle( __( 'Show the page title bar', 'wee-core' ), false ),
		'show_on'            => F::select(
			__( 'Show on', 'wee-core' ),
			array(
				'all'      => __( 'Everything', 'wee-core' ),
				'pages'    => __( 'Pages only', 'wee-core' ),
				'posts'    => __( 'Single posts only', 'wee-core' ),
				'archives' => __( 'Blog, archives and search', 'wee-core' ),
			),
			'all',
			array( 'depends' => array( 'enabled' => '1' ) )
		),
		'hide_on_front'      => F::toggle( __( 'Hide on the front page', 'wee-core' ), true, array( 'depends' => array( 'enabled' => '1' ) ) ),
		'hide_content_title' => F::toggle( __( 'Hide the title inside the content', 'wee-core' ), true, array( 'desc' => __( 'Avoids showing the title twice.', 'wee-core' ), 'depends' => array( 'enabled' => '1' ) ) ),
		'align'              => F::choice(
			__( 'Alignment', 'wee-core' ),
			array(
				'left'   => __( 'Left', 'wee-core' ),
				'center' => __( 'Centre', 'wee-core' ),
			),
			'left',
			array( 'depends' => array( 'enabled' => '1' ) )
		),
		'height'             => F::dim( __( 'Minimum height', 'wee-core' ), '120px', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'title_size'         => F::dim( __( 'Title size', 'wee-core' ), '2rem', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'bg'                 => F::color( __( 'Background colour', 'wee-core' ), '#f3f4f6', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'text'               => F::color( __( 'Text colour', 'wee-core' ), '#111827', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'border_width'       => F::dim( __( 'Bottom border width', 'wee-core' ), '0px', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'border_color'       => F::color( __( 'Bottom border colour', 'wee-core' ), '#e5e7eb', array( 'depends' => array( 'enabled' => '1' ) ) ),
	),
	'hooks'      => static function ( array $v ): void {
		Chrome::register();
	},
	'body_class' => static function ( array $v ): array {
		return '1' === $v['hide_content_title'] && Chrome::titlebar_applies( $v ) ? array( 'weelloow-has-titlebar' ) : array();
	},
	'css'        => static function ( array $v ): string {
		if ( ! \WeeCore\Options\Parity\Bars::titlebar_on( $v ) ) {
			return '';
		}

		$css  = '.weelloow-titlebar{display:flex;align-items:center;min-height:' . $v['height'] . ';background:' . $v['bg'] . ';color:' . $v['text'] . ';border-bottom:' . $v['border_width'] . ' solid ' . $v['border_color'] . '}';
		$css .= '.weelloow-titlebar__title{margin:0;font-size:' . $v['title_size'] . ';color:inherit}';
		$css .= 'body.weelloow-has-titlebar .wp-block-post-title,body.weelloow-has-titlebar .wp-block-query-title{display:none}';

		return $css;
	},
);
