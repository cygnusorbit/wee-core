<?php
/**
 * Options section: Footer.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Features;

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Footer', 'wee-core' ),
	'icon'   => 'dashicons-align-center',
	'order'  => 80,
	'fields' => array(
		'bg'             => F::color( __( 'Background colour', 'wee-core' ) ),
		'text'           => F::color( __( 'Text colour', 'wee-core' ) ),
		'link'           => F::color( __( 'Link colour', 'wee-core' ) ),
		'align'          => F::choice(
			__( 'Text alignment', 'wee-core' ),
			array(
				'left'   => __( 'Left', 'wee-core' ),
				'center' => __( 'Centre', 'wee-core' ),
				'right'  => __( 'Right', 'wee-core' ),
			),
			'left'
		),
		'border_width'   => F::dim( __( 'Top border width', 'wee-core' ), '0px' ),
		'border_color'   => F::color( __( 'Top border colour', 'wee-core' ), '#e5e7eb' ),
		'copyright'      => F::toggle( __( 'Show a copyright line', 'wee-core' ), false ),
		'copyright_text' => F::area( __( 'Copyright text', 'wee-core' ), 'html', '© {year} {site}', array( 'desc' => __( '{year} and {site} are replaced.', 'wee-core' ), 'rows' => 3, 'depends' => array( 'copyright' => '1' ) ) ),
	),
	'hooks'  => static function ( array $v ): void {
		if ( '1' === $v['copyright'] && '' !== trim( $v['copyright_text'] ) ) {
			Features::inject(
				'footer',
				'after',
				static function () use ( $v ): string {
					$text = str_replace( array( '{year}', '{site}' ), array( gmdate( 'Y' ), esc_html( get_bloginfo( 'name' ) ) ), $v['copyright_text'] );

					return '<div class="weelloow-copyright">' . wp_kses_post( $text ) . '</div>';
				}
			);
		}

	},
	'css'    => static function ( array $v ): string {
		$f   = 'footer.wp-block-template-part';
		$css = $f . '{text-align:' . $v['align'] . '}.weelloow-copyright{text-align:' . $v['align'] . ';padding:0 0 16px}';

		if ( '' !== $v['bg'] ) {
			$css .= $f . ',.weelloow-copyright{background:' . $v['bg'] . '}';
		}

		if ( '' !== $v['text'] ) {
			$css .= $f . ',.weelloow-copyright{color:' . $v['text'] . '}';
		}

		if ( '' !== $v['link'] ) {
			$css .= $f . ' a,.weelloow-copyright a{color:' . $v['link'] . '}';
		}

		if ( (float) $v['border_width'] > 0 ) {
			$css .= $f . '{border-top:' . (float) $v['border_width'] . 'px solid ' . $v['border_color'] . '}';
		}

		return $css;
	},
);
