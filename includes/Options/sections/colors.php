<?php
/**
 * Options section: Colors. Sets the theme palette presets, so blocks, links and
 * the builder's `var(--wp--preset--color--*)` follow.
 *
 * @package WeeCore
 */

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Colors', 'wee-core' ),
	'icon'   => 'dashicons-art',
	'order'  => 30,
	'fields' => array(
		'primary'    => array(
			'type'    => 'color',
			'label'   => __( 'Primary colour', 'wee-core' ),
			'desc'    => __( 'Buttons, accents and links (unless a link colour is set below).', 'wee-core' ),
			'default' => '#2b59ff',
		),
		'secondary'  => array(
			'type'    => 'color',
			'label'   => __( 'Secondary colour', 'wee-core' ),
			'default' => '#0f172a',
		),
		'accent'     => array(
			'type'    => 'color',
			'label'   => __( 'Accent colour', 'wee-core' ),
			'desc'    => __( 'Available as var(--weelloow-color-accent).', 'wee-core' ),
			'default' => '#e65054',
		),
		'light'      => array(
			'type'    => 'color',
			'label'   => __( 'Light colour', 'wee-core' ),
			'desc'    => __( 'Soft backgrounds and cards. Available as var(--wee-color-light) in the builder.', 'wee-core' ),
			'default' => '#f6f7f7',
		),
		'text'       => array(
			'type'    => 'color',
			'label'   => __( 'Text colour', 'wee-core' ),
			'default' => '#1e293b',
		),
		'background' => array(
			'type'    => 'color',
			'label'   => __( 'Page background', 'wee-core' ),
			'default' => '#ffffff',
		),
		'surface'    => array(
			'type'    => 'color',
			'label'   => __( 'Surface colour', 'wee-core' ),
			'desc'    => __( 'Cards and panels. Available as var(--wee-color-surface) in the builder.', 'wee-core' ),
			'default' => '#fff7fb',
		),
		'muted'      => array(
			'type'    => 'color',
			'label'   => __( 'Muted text colour', 'wee-core' ),
			'desc'    => __( 'Captions and secondary text. Available as var(--wee-color-muted).', 'wee-core' ),
			'default' => '#6b647d',
		),
		'line'       => array(
			'type'    => 'color',
			'label'   => __( 'Border colour', 'wee-core' ),
			'desc'    => __( 'Dividers and outlines. Available as var(--wee-color-line).', 'wee-core' ),
			'default' => '#eadff0',
		),
		'custom_palette' => array(
			'type'    => 'palette',
			'label'   => __( 'Additional palette colours', 'wee-core' ),
			'desc'    => __( 'Extra named colours. Each is available as var(--wee-color-ID) and in the builder colour picker.', 'wee-core' ),
			'default' => '[]',
		),
		'heading'    => array(
			'type'    => 'color',
			'label'   => __( 'Heading colour', 'wee-core' ),
			'desc'    => __( 'Leave empty to use the text colour.', 'wee-core' ),
			'default' => '',
		),
		'link'       => array(
			'type'    => 'color',
			'label'   => __( 'Link colour', 'wee-core' ),
			'desc'    => __( 'Leave empty to use the primary colour.', 'wee-core' ),
			'default' => '',
		),
		'link_hover' => array(
			'type'    => 'color',
			'label'   => __( 'Link hover colour', 'wee-core' ),
			'desc'    => __( 'Leave empty to keep the link colour.', 'wee-core' ),
			'default' => '',
		),
	),
	'hooks'  => static function ( array $v ): void {
		$v += array( 'link' => \WeeCore\Options\Store::get( 'typography', 'link' ), 'link_hover' => \WeeCore\Options\Store::get( 'typography', 'link_hover' ) ); // Moved to Typography (patch 275).
		// The builder's global colours follow this page (they are locked in the builder).
		add_filter(
			'wee_builder_managed_labels',
			static function ( $labels ) use ( $v ) {
				$labels = is_array( $labels ) ? $labels : array();
				$names  = array(
					'primary'    => __( 'Primary colour', 'wee-core' ),
					'secondary'  => __( 'Secondary colour', 'wee-core' ),
					'accent'     => __( 'Accent colour', 'wee-core' ),
					'light'      => __( 'Light colour', 'wee-core' ),
					'text'       => __( 'Text colour', 'wee-core' ),
					'bg'         => __( 'Page background', 'wee-core' ),
					'background' => __( 'Page background', 'wee-core' ),
					'surface'    => __( 'Surface colour', 'wee-core' ),
					'muted'      => __( 'Muted text colour', 'wee-core' ),
					'line'       => __( 'Border colour', 'wee-core' ),
					'heading'    => __( 'Heading colour', 'wee-core' ),
					'link'       => __( 'Link colour', 'wee-core' ),
					'link-hover' => __( 'Link hover colour', 'wee-core' ),
				);

				foreach ( (array) json_decode( (string) $v['custom_palette'], true ) as $item ) {
					if ( is_array( $item ) && isset( $item['id'], $item['label'] ) ) {
						$names[ (string) $item['id'] ] = (string) $item['label'];
					}
				}

				return $names + $labels;
			}
		);
		// Dark-mode values. A switch that was never saved leaves the dark value saved with
		// the builder tokens in force, so sites keep what the Design Tokens page stored.
		add_filter(
			'wee_builder_managed_dark',
			static function ( $dark ) use ( $v ) {
				$dark = is_array( $dark ) ? $dark : array();

				foreach ( array( 'primary', 'secondary', 'accent', 'light', 'text', 'background', 'surface', 'muted', 'line' ) as $id ) {
					$on = (string) ( $v[ 'dark_' . $id . '_on' ] ?? '' );

					if ( '' === $on ) {
						continue;
					}

					$value = '1' === $on ? (string) ( $v[ 'dark_' . $id ] ?? '' ) : '';

					foreach ( 'background' === $id ? array( 'background', 'bg' ) : array( $id ) as $slug ) {
						$dark[ $slug ] = $value;
					}
				}

				return $dark;
			}
		);
		add_filter(
			'wee_builder_managed_colors',
			static function ( $colors ) use ( $v ) {
				$colors = is_array( $colors ) ? $colors : array();

				foreach ( array( 'primary', 'secondary', 'accent', 'light', 'text', 'background', 'surface', 'muted', 'line' ) as $id ) {
					if ( '' !== $v[ $id ] ) {
						$colors[ $id ] = $v[ $id ];
					}
				}
				foreach ( (array) json_decode( (string) $v['custom_palette'], true ) as $item ) {
					if ( is_array( $item ) && isset( $item['id'], $item['color'] ) && '' !== $item['color'] ) {
						$colors[ (string) $item['id'] ] = (string) $item['color'];
					}
				}
				// (labels below)
				// The builder's page background token follows the page background.
				if ( '' !== $v['background'] ) {
					$colors['bg'] = $v['background'];
				}
				foreach ( array( 'heading', 'link' ) as $id ) {
					if ( '' !== $v[ $id ] ) {
						$colors[ $id ] = $v[ $id ];
					}
				}
				if ( '' !== $v['link_hover'] ) {
					$colors['link-hover'] = $v['link_hover'];
				}

				return $colors;
			}
		);
	},
	'css'    => static function ( array $v ): string {
		$v += array( 'link' => \WeeCore\Options\Store::get( 'typography', 'link' ), 'link_hover' => \WeeCore\Options\Store::get( 'typography', 'link_hover' ) ); // Moved to Typography (patch 275).
		$css  = ':root{--wp--preset--color--primary:' . $v['primary'] . ';--wp--preset--color--secondary:' . $v['secondary'] . ';--wp--preset--color--foreground:' . $v['text'] . ';--wp--preset--color--background:' . $v['background'] . ';';
		$css .= '--weelloow-color-primary:' . $v['primary'] . ';--weelloow-color-secondary:' . $v['secondary'] . ';--weelloow-color-accent:' . $v['accent'] . ';--weelloow-color-text:' . $v['text'] . ';--weelloow-color-background:' . $v['background'] . '}';

		if ( '' !== $v['heading'] ) {
			$css .= 'h1,h2,h3,h4,h5,h6{color:' . $v['heading'] . '}';
		}

		if ( '' !== $v['link'] ) {
			$css .= 'a:where(:not(.wp-element-button)){color:' . $v['link'] . '}';
		}

		if ( '' !== $v['link_hover'] ) {
			$css .= 'a:where(:not(.wp-element-button)):hover{color:' . $v['link_hover'] . '}';
		}

		return $css;
	},
);
