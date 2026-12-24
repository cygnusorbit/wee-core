<?php
/**
 * Options section: Typography (font stacks, sizes, headings, link underline).
 *
 * @package WeeCore
 */

defined( 'ABSPATH' ) || exit;

$weelloow_stacks = array(
	'theme'    => __( 'Theme default', 'wee-core' ),
	'system'   => __( 'System sans-serif', 'wee-core' ),
	'humanist' => __( 'Humanist sans-serif', 'wee-core' ),
	'serif'    => __( 'Serif', 'wee-core' ),
	'mono'     => __( 'Monospace', 'wee-core' ),
	'custom'   => __( 'Custom font stack', 'wee-core' ),
);

$weelloow_saved_font = static function ( string $slug ): string {
	if ( ! class_exists( '\\WeeBuilder\\Style\\GlobalStyles' ) ) {
		return '';
	}

	foreach ( (array) ( \WeeBuilder\Style\GlobalStyles::get()['fonts'] ?? array() ) as $item ) {
		if ( is_array( $item ) && ( $item['slug'] ?? '' ) === $slug ) {
			return (string) ( $item['stack'] ?? '' );
		}
	}

	return '';
};

$weelloow_size = static function ( string $label, string $default ): array {
	return array(
		'type'    => 'dimension',
		'label'   => $label,
		'default' => $default,
	);
};

return array(
	'title'  => __( 'Typography', 'wee-core' ),
	'icon'   => 'dashicons-editor-textcolor',
	'order'  => 90,
	'fields' => array(
		'body_font'         => array(
			'type'    => 'select',
			'label'   => __( 'Body font', 'wee-core' ),
			'choices' => $weelloow_stacks,
			'default' => 'theme',
		),
		'body_font_custom'  => array(
			'type'    => 'font',
			'label'   => __( 'Body font stack', 'wee-core' ),
			'desc'    => __( 'For example: "Inter", Arial, sans-serif. The font must already be loaded on the site.', 'wee-core' ),
			'default' => '',
			'depends' => array( 'body_font' => 'custom' ),
		),
		'body_size'         => $weelloow_size( __( 'Body font size', 'wee-core' ), '16px' ),
		'body_line_height'  => array(
			'type'    => 'number',
			'label'   => __( 'Body line height', 'wee-core' ),
			'default' => 1.6,
			'min'     => 1,
			'max'     => 3,
			'step'    => 0.05,
		),
		'heading_font'      => array(
			'type'    => 'select',
			'label'   => __( 'Heading font', 'wee-core' ),
			'choices' => $weelloow_stacks,
			'default' => 'theme',
		),
		'heading_font_custom' => array(
			'type'    => 'font',
			'label'   => __( 'Heading font stack', 'wee-core' ),
			'default' => '',
			'depends' => array( 'heading_font' => 'custom' ),
		),
		'heading_weight'    => array(
			'type'    => 'select',
			'label'   => __( 'Heading weight', 'wee-core' ),
			'choices' => array(
				'theme' => __( 'Theme default', 'wee-core' ),
				'400'   => '400',
				'500'   => '500',
				'600'   => '600',
				'700'   => '700',
				'800'   => '800',
			),
			'default' => 'theme',
		),
		'heading_line_height' => array(
			'type'    => 'number',
			'label'   => __( 'Heading line height', 'wee-core' ),
			'default' => 1.2,
			'min'     => 0.8,
			'max'     => 2.5,
			'step'    => 0.05,
		),
		'h1_size'           => $weelloow_size( __( 'H1 size', 'wee-core' ), '2em' ),
		'h2_size'           => $weelloow_size( __( 'H2 size', 'wee-core' ), '1.5em' ),
		'h3_size'           => $weelloow_size( __( 'H3 size', 'wee-core' ), '1.17em' ),
		'h4_size'           => $weelloow_size( __( 'H4 size', 'wee-core' ), '1em' ),
		'h5_size'           => $weelloow_size( __( 'H5 size', 'wee-core' ), '0.83em' ),
		'h6_size'           => $weelloow_size( __( 'H6 size', 'wee-core' ), '0.67em' ),
		'scale_s'          => array(
			'type'    => 'text',
			'label'   => __( 'Small text size', 'wee-core' ),
			'desc'    => __( 'A length such as 1rem or clamp(1rem, 2vw, 2rem). Available as var(--wee-size-s) in the builder.', 'wee-core' ),
			'default' => '0.875rem',
		),
		'scale_m'          => array(
			'type'    => 'text',
			'label'   => __( 'Medium text size', 'wee-core' ),
			'desc'    => __( 'A length such as 1rem or clamp(1rem, 2vw, 2rem). Available as var(--wee-size-m) in the builder.', 'wee-core' ),
			'default' => '1rem',
		),
		'scale_l'          => array(
			'type'    => 'text',
			'label'   => __( 'Large text size', 'wee-core' ),
			'desc'    => __( 'A length such as 1rem or clamp(1rem, 2vw, 2rem). Available as var(--wee-size-l) in the builder.', 'wee-core' ),
			'default' => '1.25rem',
		),
		'scale_xl'          => array(
			'type'    => 'text',
			'label'   => __( 'Extra large text size', 'wee-core' ),
			'desc'    => __( 'A length such as 1rem or clamp(1rem, 2vw, 2rem). Available as var(--wee-size-xl) in the builder.', 'wee-core' ),
			'default' => '2rem',
		),
		'scale_xxl'          => array(
			'type'    => 'text',
			'label'   => __( 'Huge text size', 'wee-core' ),
			'desc'    => __( 'A length such as 1rem or clamp(1rem, 2vw, 2rem). Available as var(--wee-size-xxl) in the builder.', 'wee-core' ),
			'default' => 'clamp(2rem, 1.5rem + 2vw, 3rem)',
		),
		'mono_font_custom'         => array( 'type' => 'font', 'label' => __( 'Monospace font stack', 'wee-core' ), 'default' => $weelloow_saved_font( 'mono' ), 'desc' => __( 'Code, numbers and labels. Available as var(--wee-font-mono) in the builder. Empty leaves the token unset.', 'wee-core' ) ),
		'accent_font_custom'       => array( 'type' => 'font', 'label' => __( 'Accent font stack', 'wee-core' ), 'default' => $weelloow_saved_font( 'accent' ), 'desc' => __( 'Display and decorative text. Available as var(--wee-font-accent) in the builder. Empty leaves the token unset.', 'wee-core' ) ),
		'set_headings_family'      => array( 'type' => 'font', 'label' => __( 'Headings font', 'wee-core' ), 'default' => '', 'desc' => __( 'Font stack of the Headings typography set. Empty keeps the theme font.', 'wee-core' ) ),
		'set_headings_weight'      => array( 'type' => 'select', 'label' => __( 'Headings weight', 'wee-core' ), 'choices' => array( '' => __( 'Not set', 'wee-core' ), '100' => '100', '200' => '200', '300' => '300', '400' => '400', '500' => '500', '600' => '600', '700' => '700', '800' => '800', '900' => '900' ), 'default' => '' ),
		'set_headings_size'        => array( 'type' => 'text', 'label' => __( 'Headings size', 'wee-core' ), 'default' => '' ),
		'set_headings_line_height' => array( 'type' => 'text', 'label' => __( 'Headings line height', 'wee-core' ), 'default' => '' ),
		'set_headings_spacing'     => array( 'type' => 'text', 'label' => __( 'Headings letter spacing', 'wee-core' ), 'default' => '' ),
		'set_headings_case'        => array( 'type' => 'select', 'label' => __( 'Headings text transform', 'wee-core' ), 'choices' => array( '' => __( 'Not set', 'wee-core' ), 'none' => __( 'None', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'lowercase' => __( 'Lowercase', 'wee-core' ), 'capitalize' => __( 'Capitalize', 'wee-core' ) ), 'default' => '' ),
		'set_subheadings_family'      => array( 'type' => 'font', 'label' => __( 'Subheadings font', 'wee-core' ), 'default' => '', 'desc' => __( 'Font stack of the Subheadings typography set. Empty keeps the theme font.', 'wee-core' ) ),
		'set_subheadings_weight'      => array( 'type' => 'select', 'label' => __( 'Subheadings weight', 'wee-core' ), 'choices' => array( '' => __( 'Not set', 'wee-core' ), '100' => '100', '200' => '200', '300' => '300', '400' => '400', '500' => '500', '600' => '600', '700' => '700', '800' => '800', '900' => '900' ), 'default' => '' ),
		'set_subheadings_size'        => array( 'type' => 'text', 'label' => __( 'Subheadings size', 'wee-core' ), 'default' => '' ),
		'set_subheadings_line_height' => array( 'type' => 'text', 'label' => __( 'Subheadings line height', 'wee-core' ), 'default' => '' ),
		'set_subheadings_spacing'     => array( 'type' => 'text', 'label' => __( 'Subheadings letter spacing', 'wee-core' ), 'default' => '' ),
		'set_subheadings_case'        => array( 'type' => 'select', 'label' => __( 'Subheadings text transform', 'wee-core' ), 'choices' => array( '' => __( 'Not set', 'wee-core' ), 'none' => __( 'None', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'lowercase' => __( 'Lowercase', 'wee-core' ), 'capitalize' => __( 'Capitalize', 'wee-core' ) ), 'default' => '' ),
		'set_lead_family'      => array( 'type' => 'font', 'label' => __( 'Lead font', 'wee-core' ), 'default' => '', 'desc' => __( 'Font stack of the Lead typography set. Empty keeps the theme font.', 'wee-core' ) ),
		'set_lead_weight'      => array( 'type' => 'select', 'label' => __( 'Lead weight', 'wee-core' ), 'choices' => array( '' => __( 'Not set', 'wee-core' ), '100' => '100', '200' => '200', '300' => '300', '400' => '400', '500' => '500', '600' => '600', '700' => '700', '800' => '800', '900' => '900' ), 'default' => '' ),
		'set_lead_size'        => array( 'type' => 'text', 'label' => __( 'Lead size', 'wee-core' ), 'default' => '' ),
		'set_lead_line_height' => array( 'type' => 'text', 'label' => __( 'Lead line height', 'wee-core' ), 'default' => '' ),
		'set_lead_spacing'     => array( 'type' => 'text', 'label' => __( 'Lead letter spacing', 'wee-core' ), 'default' => '' ),
		'set_lead_case'        => array( 'type' => 'select', 'label' => __( 'Lead text transform', 'wee-core' ), 'choices' => array( '' => __( 'Not set', 'wee-core' ), 'none' => __( 'None', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'lowercase' => __( 'Lowercase', 'wee-core' ), 'capitalize' => __( 'Capitalize', 'wee-core' ) ), 'default' => '' ),
		'set_body_family'      => array( 'type' => 'font', 'label' => __( 'Body font', 'wee-core' ), 'default' => '', 'desc' => __( 'Font stack of the Body typography set. Empty keeps the theme font.', 'wee-core' ) ),
		'set_body_weight'      => array( 'type' => 'select', 'label' => __( 'Body weight', 'wee-core' ), 'choices' => array( '' => __( 'Not set', 'wee-core' ), '100' => '100', '200' => '200', '300' => '300', '400' => '400', '500' => '500', '600' => '600', '700' => '700', '800' => '800', '900' => '900' ), 'default' => '' ),
		'set_body_size'        => array( 'type' => 'text', 'label' => __( 'Body size', 'wee-core' ), 'default' => '' ),
		'set_body_line_height' => array( 'type' => 'text', 'label' => __( 'Body line height', 'wee-core' ), 'default' => '' ),
		'set_body_spacing'     => array( 'type' => 'text', 'label' => __( 'Body letter spacing', 'wee-core' ), 'default' => '' ),
		'set_body_case'        => array( 'type' => 'select', 'label' => __( 'Body text transform', 'wee-core' ), 'choices' => array( '' => __( 'Not set', 'wee-core' ), 'none' => __( 'None', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'lowercase' => __( 'Lowercase', 'wee-core' ), 'capitalize' => __( 'Capitalize', 'wee-core' ) ), 'default' => '' ),
		'set_small_family'      => array( 'type' => 'font', 'label' => __( 'Small font', 'wee-core' ), 'default' => '', 'desc' => __( 'Font stack of the Small typography set. Empty keeps the theme font.', 'wee-core' ) ),
		'set_small_weight'      => array( 'type' => 'select', 'label' => __( 'Small weight', 'wee-core' ), 'choices' => array( '' => __( 'Not set', 'wee-core' ), '100' => '100', '200' => '200', '300' => '300', '400' => '400', '500' => '500', '600' => '600', '700' => '700', '800' => '800', '900' => '900' ), 'default' => '' ),
		'set_small_size'        => array( 'type' => 'text', 'label' => __( 'Small size', 'wee-core' ), 'default' => '' ),
		'set_small_line_height' => array( 'type' => 'text', 'label' => __( 'Small line height', 'wee-core' ), 'default' => '' ),
		'set_small_spacing'     => array( 'type' => 'text', 'label' => __( 'Small letter spacing', 'wee-core' ), 'default' => '' ),
		'set_small_case'        => array( 'type' => 'select', 'label' => __( 'Small text transform', 'wee-core' ), 'choices' => array( '' => __( 'Not set', 'wee-core' ), 'none' => __( 'None', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'lowercase' => __( 'Lowercase', 'wee-core' ), 'capitalize' => __( 'Capitalize', 'wee-core' ) ), 'default' => '' ),
		'link_underline'    => array(
			'type'    => 'toggle',
			'label'   => __( 'Underline links', 'wee-core' ),
			'default' => true,
		),
	),
	'hooks'  => static function ( array $v ): void {
		// wee-patch-431: load the Google families chosen in any Options font field (Local hosting applies).
		add_action(
			'wp_head',
			static function (): void {
				$href = \WeeCore\Options\Parity\Typo::google_href();

				if ( '' === $href ) {
					return;
				}

				$href = \WeeCore\Options\Parity\Privacy::font_href( $href );

				if ( 0 === strpos( $href, 'https://fonts.googleapis.com/' ) ) {
					echo '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
				}

				echo '<link rel="stylesheet" id="weelloow-google-fonts" href="' . esc_url( $href ) . '">' . "\n";
			},
			6
		);

		$stacks = array(
			'system'   => '-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif',
			'humanist' => 'Optima,Candara,"Noto Sans",Helvetica,Arial,sans-serif',
			'serif'    => 'Georgia,"Times New Roman",serif',
			'mono'     => 'ui-monospace,SFMono-Regular,Menlo,Consolas,monospace',
		);
		$stack  = static function ( string $choice, string $custom ) use ( $stacks ): string {
			return 'custom' === $choice ? $custom : ( isset( $stacks[ $choice ] ) ? $stacks[ $choice ] : '' );
		};

		// The builder's body and heading fonts and the body/heading sizes follow this page.
		add_filter(
			'wee_builder_managed_fonts',
			static function ( $fonts ) use ( $v, $stack ) {
				$fonts = is_array( $fonts ) ? $fonts : array();

				$fonts['body']    = array(
					'stack'      => ( '' !== $v['body_font_custom'] ? $v['body_font_custom'] : $stack( $v['body_font'], '' ) ),
					'size'       => $v['body_size'],
					'lineHeight' => $v['body_line_height'],
				);

				if ( '' !== $v['body_font_custom'] && ! empty( $v['body_font_custom_backup'] ) ) { // wee-patch-1187
					$fonts['body']['backup'] = $v['body_font_custom_backup'];
				}
				$fonts['heading'] = array(
					'stack'      => ( '' !== $v['heading_font_custom'] ? $v['heading_font_custom'] : $stack( $v['heading_font'], '' ) ),
					'variant'    => 'theme' === $v['heading_weight'] ? '' : $v['heading_weight'],
					'lineHeight' => $v['heading_line_height'],
				);

				return $fonts;
			}
		);

		// Global typography sets: Headings, Subheadings, Lead, Body and Small become the
		// builder's typography sets (var(--wee-font-<slug>) + var(--wee-fontset-<slug>-*)).
		// The Body and Heading Typography tabs win where they differ from their defaults.
		add_filter(
			'wee_builder_managed_fonts',
			static function ( $fonts ) use ( $v, $stack ) {
				$fonts = is_array( $fonts ) ? $fonts : array();
				$names = array( 'headings' => array( 'heading', __( 'Headings', 'wee-core' ) ), 'subheadings' => array( 'subheading', __( 'Subheadings', 'wee-core' ) ), 'lead' => array( 'lead', __( 'Lead', 'wee-core' ) ), 'body' => array( 'body', __( 'Body', 'wee-core' ) ), 'small' => array( 'small', __( 'Small', 'wee-core' ) ) );

				foreach ( $names as $set => $def ) {
					$p    = 'set_' . $set . '_';
					$spec = array(
						'name'          => $def[1],
						'stack'         => $v[ $p . 'family' ],
						'variant'       => $v[ $p . 'weight' ],
						'size'          => $v[ $p . 'size' ],
						'lineHeight'    => $v[ $p . 'line_height' ],
						'letterSpacing' => $v[ $p . 'spacing' ],
						'transform'     => $v[ $p . 'case' ],
						'backup'        => isset( $v[ $p . 'backup' ] ) ? $v[ $p . 'backup' ] : '',
					);
					$old  = isset( $fonts[ $def[0] ] ) && is_array( $fonts[ $def[0] ] ) ? $fonts[ $def[0] ] : array();

					// A new set without a font follows the body font (a token needs a stack).
					if ( '' === $spec['stack'] && ! in_array( $def[0], array( 'heading', 'body' ), true ) ) {
						$body          = ( '' !== $v['body_font_custom'] ? $v['body_font_custom'] : $stack( $v['body_font'], '' ) );
						$spec['stack'] = '' !== $body ? $body : 'system-ui, sans-serif';
					}

					// A value the dedicated tab sets (already in $fonts) wins over the set.
					$fonts[ $def[0] ] = array_merge( array_filter( $spec, static fn( $x ) => '' !== (string) $x ), array_filter( $old, static fn( $x ) => '' !== (string) $x ) );
				}

				// wee-patch-431: "Add New Typography Set" rows become more typography sets.
				foreach ( \WeeCore\Options\Parity\Typo::extra_sets( isset( $v['extra_sets'] ) ? (string) $v['extra_sets'] : '' ) as $slug => $spec ) {
					if ( ! isset( $fonts[ $slug ] ) ) {
						$fonts[ $slug ] = $spec;
					}
				}

				return $fonts;
			},
			20
		);

		// Monospace and accent font tokens (the Design Tokens page used to set these).
		add_filter(
			'wee_builder_managed_fonts',
			static function ( $fonts ) use ( $v ) {
				$fonts = is_array( $fonts ) ? $fonts : array();

				foreach ( array( 'mono' => array( 'mono_font_custom', __( 'Monospace', 'wee-core' ) ), 'accent' => array( 'accent_font_custom', __( 'Accent', 'wee-core' ) ) ) as $slug => $def ) {
					if ( '' !== (string) ( $v[ $def[0] ] ?? '' ) ) {
						$fonts[ $slug ] = array( 'name' => $def[1], 'stack' => (string) $v[ $def[0] ] );
					}
				}

				return $fonts;
			},
			25
		);

		add_filter(
			'wee_builder_managed_sizes',
			static function ( $sizes ) use ( $v ) {
				$sizes = is_array( $sizes ) ? $sizes : array();

				foreach ( array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ) as $tag ) {
					if ( '' !== $v[ $tag . '_size' ] ) {
						$sizes[ $tag ] = $v[ $tag . '_size' ];
					}
				}
				if ( '' !== $v['body_size'] ) {
					$sizes['body'] = $v['body_size'];
				}
				foreach ( array( 's', 'm', 'l', 'xl', 'xxl' ) as $step ) {
					if ( '' !== $v[ 'scale_' . $step ] ) {
						$sizes[ $step ] = $v[ 'scale_' . $step ];
					}
				}

				return $sizes;
			}
		);
	},
	'css'    => static function ( array $v ): string {
		$stacks = array(
			'system'   => '-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif',
			'humanist' => 'Optima,Candara,"Noto Sans",Helvetica,Arial,sans-serif',
			'serif'    => 'Georgia,"Times New Roman",serif',
			'mono'     => 'ui-monospace,SFMono-Regular,Menlo,Consolas,monospace',
		);

		$stack = static function ( string $choice, string $custom ) use ( $stacks ): string {
			if ( 'custom' === $choice ) {
				return $custom;
			}

			return isset( $stacks[ $choice ] ) ? $stacks[ $choice ] : '';
		};

		$body = ( '' !== $v['body_font_custom'] ? $v['body_font_custom'] : $stack( $v['body_font'], '' ) );

		if ( '' !== $v['body_font_custom'] && ! empty( $v['body_font_custom_backup'] ) ) { // wee-patch-1187
			$body .= ', ' . $v['body_font_custom_backup'];
		}

		$head = ( '' !== $v['heading_font_custom'] ? $v['heading_font_custom'] : $stack( $v['heading_font'], '' ) );
		$css  = 'body{' . ( '' !== $body ? 'font-family:' . $body . ';' : '' ) . 'font-size:' . $v['body_size'] . ';line-height:' . $v['body_line_height'] . '}';
		$rule = ( '' !== $head ? 'font-family:' . $head . ';' : '' ) . ( 'theme' !== $v['heading_weight'] ? 'font-weight:' . $v['heading_weight'] . ';' : '' ) . 'line-height:' . $v['heading_line_height'];
		$css .= 'h1,h2,h3,h4,h5,h6{' . $rule . '}';

		foreach ( array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ) as $tag ) {
			if ( '' !== $v[ $tag . '_size' ] ) {
				$css .= $tag . '{font-size:' . $v[ $tag . '_size' ] . '}';
			}
		}

		if ( '1' !== $v['link_underline'] ) {
			$css .= 'a:where(:not(.wp-element-button)){text-decoration:none}';
		}

		return $css;
	},
);
