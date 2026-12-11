<?php
/**
 * Options section: Extras.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Extras', 'wee-core' ),
	'icon'   => 'dashicons-admin-generic',
	'order'  => 145,
	'fields' => array(
		'smooth'          => F::toggle( __( 'Smooth scrolling', 'wee-core' ), false, array( 'desc' => __( 'Only for visitors who have not asked their system for reduced motion.', 'wee-core' ) ) ),
		'progress'        => F::toggle( __( 'Reading progress bar', 'wee-core' ), false ),
		'progress_color'  => F::color( __( 'Progress bar colour', 'wee-core' ), '#2b59ff', array( 'depends' => array( 'progress' => '1' ) ) ),
		'selection_bg'    => F::color( __( 'Text selection background', 'wee-core' ) ),
		'selection_text'  => F::color( __( 'Text selection colour', 'wee-core' ) ),
		'focus_color'     => F::color( __( 'Keyboard focus outline colour', 'wee-core' ) ),
		'image_zoom'      => F::toggle( __( 'Zoom content images slightly on hover', 'wee-core' ), false ),
		'external_blank'  => F::toggle( __( 'Open external links in a new tab', 'wee-core' ), false, array( 'desc' => __( 'Applies to links inside post and page content.', 'wee-core' ) ) ),
	),
	'hooks'  => static function ( array $v ): void {
		if ( '1' !== $v['external_blank'] ) {
			return;
		}

		add_filter(
			'the_content',
			static function ( $content ) {
				if ( ! is_string( $content ) || false === stripos( $content, '<a ' ) ) {
					return $content;
				}

				$host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
				$tags = new WP_HTML_Tag_Processor( $content );

				while ( $tags->next_tag( 'a' ) ) {
					$href = $tags->get_attribute( 'href' );
					$to   = is_string( $href ) && 1 === preg_match( '#^https?://#i', $href ) ? (string) wp_parse_url( $href, PHP_URL_HOST ) : '';

					if ( '' !== $to && 0 !== strcasecmp( $to, $host ) && null === $tags->get_attribute( 'target' ) ) {
						$tags->set_attribute( 'target', '_blank' );
						$tags->set_attribute( 'rel', 'noopener noreferrer' );
					}
				}

				return $tags->get_updated_html();
			},
			30
		);
	},
	'js'     => static function ( array $v ): array {
		$out = array();

		if ( '1' === $v['smooth'] ) {
			$out['smooth'] = true;
		}

		if ( '1' === $v['progress'] ) {
			$out['progress'] = true;
		}

		return $out;
	},
	'css'    => static function ( array $v ): string {
		$css = '1' === $v['progress'] ? ':root{--weelloow-progress:' . $v['progress_color'] . '}' : '';
		$css .= \WeeCore\Options\F::rule( '::selection', array( 'background' => $v['selection_bg'], 'color' => $v['selection_text'] ) );
		$css .= '' !== $v['focus_color'] ? ':focus-visible{outline:2px solid ' . $v['focus_color'] . ';outline-offset:2px}' : '';

		if ( '1' === $v['image_zoom'] ) {
			$css .= '.wp-block-post-content img,.entry-content img{transition:transform .3s ease}.wp-block-post-content a:hover img,.entry-content a:hover img{transform:scale(1.03)}.wp-block-post-content figure,.entry-content figure{overflow:hidden}';
		}

		return $css;
	},
);
