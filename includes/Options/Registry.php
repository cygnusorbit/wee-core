<?php
/**
 * The list of option sections. Each section is its own file under
 * includes/Options/sections/; add-ons add more with the `weelloow_options_sections` filter.
 *
 * A section file returns: title, icon (dashicon), order, fields, and optionally
 * `css` (callable that gets the section's values and returns CSS) and
 * `body_class` (callable that returns an array of classes).
 *
 * @package WeeCore
 */

namespace WeeCore\Options;

defined( 'ABSPATH' ) || exit;

final class Registry {

	/** @var array<string,array<string,mixed>>|null */
	private static ?array $cache = null;

	/** Files that ship with the plugin. */
	/**
	 * Sections Avada shows as one flat page (no sub-tabs). Their groups are only a
	 * layout detail; field ids, saved values and hooks do not change.
	 */
	public const FLAT = array( 'titlebar', 'breadcrumbs', 'sliding', 'performance', 'privacy', 'slideshows', 'elastic' );

	/** Sections Avada shows as one page of accordions (Builder Elements); no sub-menu entries. */
	public const ACCORDION = array( 'builder' ); // wee-patch-1095

	/** Sub-tabs Avada does not have: their fields move into another group of the same section (ids and values unchanged). */
	public const MERGE = array(
		'footer'   => array( 'copyright' => 'style' ),
		'lightbox' => array( 'behaviour' => 'general', 'skin' => 'appearance' ),
		'forms'    => array( 'fields2' => 'styling', 'notices' => 'styling' ),
		'social'   => array( 'custom' => 'icons', 'boxes' => 'icons' ),
		'contact'  => array( 'privacy' => 'form' ),
		'typography' => array( 'scale' => 'global' ),
	);

	/** Single fields shown in another section (old saved value is still read by Store). */
	/** Old dependency => the field and values that replace it in the new section. */
	private const MOVE_DEPENDS = array(
		'back_to_top' => array( 'totop_status', 'desktop_and_mobile|desktop|mobile' ),
	);

	public const MOVE = array(
		'tablet_font' => array( 'from' => 'responsive', 'to' => 'typography', 'group' => 'scale' ),
		'mobile_font' => array( 'from' => 'responsive', 'to' => 'typography', 'group' => 'scale' ),
		'tablet_h1'   => array( 'from' => 'responsive', 'to' => 'typography', 'group' => 'scale' ),
		'mobile_h1'   => array( 'from' => 'responsive', 'to' => 'typography', 'group' => 'scale' ),
		'mobile_h2'   => array( 'from' => 'responsive', 'to' => 'typography', 'group' => 'scale' ),
		'mobile_h3'   => array( 'from' => 'responsive', 'to' => 'typography', 'group' => 'scale' ),
		'link'        => array( 'from' => 'colors', 'to' => 'typography', 'group' => 'body', 'after' => 'body_typo', 'desc' => 'Controls the color of all text links.' ),
		'link_hover'  => array( 'from' => 'colors', 'to' => 'typography', 'group' => 'body', 'after' => 'link', 'desc' => 'Controls the link hover color throughout the website.' ),
		'nofollow'     => array( 'from' => 'social', 'to' => 'extras', 'group' => 'misc', 'after' => 'page_featured', 'desc' => 'Turn on to add "nofollow" attribute to all social links.' ),
		'new_tab'      => array( 'from' => 'social', 'to' => 'extras', 'group' => 'misc', 'after' => 'nofollow', 'desc' => 'Turn on to allow social icons to open in a new window.' ),
		'top_icon'     => array( 'from' => 'footer', 'to' => 'extras', 'group' => 'totop' ),
		'top_instant'  => array( 'from' => 'footer', 'to' => 'extras', 'group' => 'totop' ),
		'top_at'       => array( 'from' => 'footer', 'to' => 'extras', 'group' => 'totop' ),
		'top_size'     => array( 'from' => 'footer', 'to' => 'extras', 'group' => 'totop' ),
		'top_pad'      => array( 'from' => 'footer', 'to' => 'extras', 'group' => 'totop' ),
		'top_font'     => array( 'from' => 'footer', 'to' => 'extras', 'group' => 'totop' ),
		'top_border'   => array( 'from' => 'footer', 'to' => 'extras', 'group' => 'totop' ),
		'top_border_w' => array( 'from' => 'footer', 'to' => 'extras', 'group' => 'totop' ),
		'top_shadow'   => array( 'from' => 'footer', 'to' => 'extras', 'group' => 'totop' ),
		'top_pulse'    => array( 'from' => 'footer', 'to' => 'extras', 'group' => 'totop' ),
		'enabled'      => array( 'from' => 'portfolio', 'to' => 'advanced', 'group' => 'posttypes', 'after' => 'pt_offcanvas', 'desc' => 'Turn on to enable the WeellooW Portfolio.' ),
	);

	/** Fields of one section shown as their own section (storage moves; Store reads the old place as fallback). */
	public const SPLIT = array(
		'elastic' => array(
			'from'  => 'slideshows',
			'group' => 'elastic',
			'title' => 'Elastic Slider',
			'order' => 118,
		),
	);

	public const BUILT_IN = array( 'layout', 'responsive', 'colors', 'typography', 'header', 'menu', 'logo', 'titlebar', 'breadcrumbs', 'sliding', 'footer', 'background', 'blog', 'portfolio', 'social', 'slideshows', 'lightbox', 'forms', 'contact', 'search', 'genericpages', 'privacy', 'extras', 'advanced', 'maintenance', 'authpages', 'performance', 'customcss', 'builder', 'importexport' );

	/** Include a section file in its own scope so its variables cannot touch ours. */
	private static function load( string $file ) {
		return require $file;
	}

	/**
	 * Add an extension file to a section: more fields and groups, existing fields
	 * moved into groups (`assign`), and extra css / hooks / js / body_class that run
	 * after the section's own.
	 *
	 * @param array<string,mixed> $base Section.
	 * @param mixed               $ext  Extension.
	 * @return array<string,mixed>
	 */
	private static function merge( array $base, $ext ): array {
		if ( ! is_array( $ext ) ) {
			return $base;
		}

		if ( isset( $ext['groups'] ) && is_array( $ext['groups'] ) ) {
			$base['groups'] = $ext['groups'];
		}

		if ( isset( $ext['groups_add'] ) && is_array( $ext['groups_add'] ) ) {
			$base['groups'] = array_merge( isset( $base['groups'] ) && is_array( $base['groups'] ) ? $base['groups'] : array(), $ext['groups_add'] );
		}

		// groups_after: array( existing group => array( new id => title ) ) inserts new groups after that group.
		if ( isset( $ext['groups_after'] ) && is_array( $ext['groups_after'] ) && isset( $base['groups'] ) && is_array( $base['groups'] ) ) {
			foreach ( $ext['groups_after'] as $after => $add ) {
				$add = array_diff_key( (array) $add, $base['groups'] );
				$pos = array_search( $after, array_keys( $base['groups'] ), true );
				$pos = false === $pos ? count( $base['groups'] ) : $pos + 1;
				$base['groups'] = array_slice( $base['groups'], 0, $pos, true ) + $add + array_slice( $base['groups'], $pos, null, true );
			}
		}

		$base['fields'] = isset( $base['fields'] ) && is_array( $base['fields'] ) ? $base['fields'] : array();

		foreach ( isset( $ext['assign'] ) && is_array( $ext['assign'] ) ? $ext['assign'] : array() as $fid => $gid ) {
			if ( isset( $base['fields'][ $fid ] ) ) {
				$base['fields'][ $fid ]['group'] = $gid;
			}
		}

		foreach ( isset( $ext['fields'] ) && is_array( $ext['fields'] ) ? $ext['fields'] : array() as $fid => $field ) {
			if ( ! isset( $base['fields'][ $fid ] ) ) {
				$base['fields'][ $fid ] = $field;
			}
		}

		foreach ( isset( $ext['fields_override'] ) && is_array( $ext['fields_override'] ) ? $ext['fields_override'] : array() as $fid => $field ) {
			if ( isset( $base['fields'][ $fid ] ) && is_array( $field ) ) {
				if ( ! isset( $field['group'] ) && isset( $base['fields'][ $fid ]['group'] ) ) {
					$field['group'] = $base['fields'][ $fid ]['group'];
				}

				$base['fields'][ $fid ] = $field;
			}
		}

		foreach ( isset( $ext['descs'] ) && is_array( $ext['descs'] ) ? $ext['descs'] : array() as $fid => $text ) {
			if ( isset( $base['fields'][ $fid ] ) ) {
				$base['fields'][ $fid ]['desc'] = (string) $text;
			}
		}

		foreach ( isset( $ext['deps'] ) && is_array( $ext['deps'] ) ? $ext['deps'] : array() as $fid => $deps ) {
			if ( isset( $base['fields'][ $fid ] ) && is_array( $deps ) ) {
				$base['fields'][ $fid ]['depends'] = $deps;
			}
		}

		// hide: rows left out of the panel (an Avada row with no Wee-Builder feature behind it). Delete the id
		// from the list to bring the row back; its saved value is not used while it is hidden.
		foreach ( isset( $ext['hide'] ) && is_array( $ext['hide'] ) ? $ext['hide'] : array() as $fid ) {
			unset( $base['fields'][ $fid ] );
		}

		// field_order: listed field ids come first, in that order; the rest keep their order after them.
		if ( isset( $ext['field_order'] ) && is_array( $ext['field_order'] ) ) {
			$sorted = array();

			foreach ( $ext['field_order'] as $fid ) {
				if ( isset( $base['fields'][ $fid ] ) ) {
					$sorted[ $fid ] = $base['fields'][ $fid ];
				}
			}

			$base['fields'] = $sorted + $base['fields'];
		}

		foreach ( array( 'css', 'hooks', 'js', 'body_class' ) as $key ) {
			if ( empty( $ext[ $key ] ) || ! is_callable( $ext[ $key ] ) ) {
				continue;
			}

			$first  = isset( $base[ $key ] ) && is_callable( $base[ $key ] ) ? $base[ $key ] : null;
			$second = $ext[ $key ];

			$base[ $key ] = null === $first ? $second : static function ( array $v ) use ( $key, $first, $second ) {
				$a = call_user_func( $first, $v );
				$b = call_user_func( $second, $v );

				return 'css' === $key ? (string) $a . (string) $b : ( is_array( $a ) || is_array( $b ) ? array_merge( (array) $a, (array) $b ) : null );
			};
		}

		return $base;
	}

	public static function flush(): void {
		self::$cache = null;
	}

	/**
	 * @return array<string,array<string,mixed>>
	 */
	public static function sections(): array {
		if ( null !== self::$cache ) {
			return self::$cache;
		}

		$sections = array();

		foreach ( self::BUILT_IN as $id ) {
			$file = WEE_CORE_PATH . 'includes/Options/sections/' . $id . '.php';

			if ( is_readable( $file ) ) {
				$sections[ $id ] = self::load( $file );

				$ext = WEE_CORE_PATH . 'includes/Options/ext/' . $id . '.php';

				if ( is_readable( $ext ) ) {
					$sections[ $id ] = self::merge( $sections[ $id ], self::load( $ext ) );
				}

				foreach ( array( '.avada.php', '.avada-c.php', '.avada-d.php', '.avada-e.php', '.avada-f.php', '.avada-g.php', '.avada-h.php', '.avada-i.php', '.avada-j.php', '.avada-k.php' ) as $layer ) {
					$avada = WEE_CORE_PATH . 'includes/Options/ext/' . $id . $layer;

					if ( is_readable( $avada ) ) {
						$sections[ $id ] = self::merge( $sections[ $id ], self::load( $avada ) );
					}
				}
			}
		}

		$sections = apply_filters( 'weelloow_options_sections', $sections );
		$clean    = array();

		foreach ( is_array( $sections ) ? $sections : array() as $id => $section ) {
			$id = sanitize_key( (string) $id );

			if ( '' === $id || ! is_array( $section ) || ( empty( $section['fields'] ) && empty( $section['render'] ) ) || ( isset( $section['fields'] ) && ! is_array( $section['fields'] ) ) ) {
				continue;
			}

			$fields = array();
			$groups = array();

			foreach ( isset( $section['groups'] ) && is_array( $section['groups'] ) ? $section['groups'] : array() as $gid => $gtitle ) {
				$gid = sanitize_key( (string) $gid );

				if ( '' !== $gid ) {
					$groups[ $gid ] = (string) $gtitle;
				}
			}

			if ( in_array( $id, self::FLAT, true ) ) {
				$groups = array();
			}

			$merge = isset( self::MERGE[ $id ] ) ? self::MERGE[ $id ] : array();

			foreach ( $merge as $from => $to ) {
				unset( $groups[ $from ] );
			}

			foreach ( isset( $section['fields'] ) ? $section['fields'] : array() as $field_id => $field ) {
				$field_id = sanitize_key( (string) $field_id );

				if ( '' !== $field_id && is_array( $field ) ) {
					$fields[ $field_id ] = Fields::normalize( $field_id, $field );

					if ( isset( $merge[ $fields[ $field_id ]['group'] ] ) ) {
						$fields[ $field_id ]['group'] = $merge[ $fields[ $field_id ]['group'] ];
					}

					if ( array() !== $groups && ! isset( $groups[ $fields[ $field_id ]['group'] ] ) ) {
						$fields[ $field_id ]['group'] = (string) key( $groups );
					}
				}
			}

			$fields = Parity\Typo::with_backups( $fields ); // wee-patch-1187

			$clean[ $id ] = array(
				'id'         => $id,
				'title'      => isset( $section['title'] ) ? (string) $section['title'] : $id,
				'icon'       => isset( $section['icon'] ) ? sanitize_html_class( (string) $section['icon'] ) : 'dashicons-admin-generic',
				'order'      => isset( $section['order'] ) ? (int) $section['order'] : 50,
				'fields'     => $fields,
				'groups'     => $groups,
				'accordion'  => in_array( $id, self::ACCORDION, true ) && count( $groups ) > 1, // wee-patch-1095
				'css'        => isset( $section['css'] ) && is_callable( $section['css'] ) ? $section['css'] : null,
				'body_class' => isset( $section['body_class'] ) && is_callable( $section['body_class'] ) ? $section['body_class'] : null,
				'hooks'      => isset( $section['hooks'] ) && is_callable( $section['hooks'] ) ? $section['hooks'] : null,
				'render'     => isset( $section['render'] ) && is_callable( $section['render'] ) ? $section['render'] : null,
				'js'         => isset( $section['js'] ) && is_callable( $section['js'] ) ? $section['js'] : null,
			);
		}

		foreach ( self::SPLIT as $new_id => $rule ) {
			if ( ! isset( $clean[ $rule['from'] ] ) || isset( $clean[ $new_id ] ) ) {
				continue;
			}

			$moved = array();

			foreach ( $clean[ $rule['from'] ]['fields'] as $fid => $field ) {
				if ( $field['group'] === $rule['group'] ) {
					$field['group'] = '';
					$moved[ $fid ]  = $field;
					unset( $clean[ $rule['from'] ]['fields'][ $fid ] );
				}
			}

			if ( array() === $moved ) {
				continue;
			}

			unset( $clean[ $rule['from'] ]['groups'][ $rule['group'] ] );

			$clean[ $new_id ] = array_merge(
				$clean[ $rule['from'] ],
				array(
					'id'     => $new_id,
					'title'  => $rule['title'],
					'order'  => $rule['order'],
					'fields' => $moved,
					'groups' => array(),
					'css'        => null,
					'body_class' => null,
					'hooks'      => null,
					'render'     => null,
					'js'         => null,
				)
			);
		}

		foreach ( self::MOVE as $fid => $rule ) {
			if ( ! isset( $clean[ $rule['from'] ]['fields'][ $fid ], $clean[ $rule['to'] ] ) ) {
				continue;
			}

			$field          = $clean[ $rule['from'] ]['fields'][ $fid ];
			$field['group'] = isset( $clean[ $rule['to'] ]['groups'][ $rule['group'] ] ) ? $rule['group'] : (string) key( $clean[ $rule['to'] ]['groups'] );
			unset( $clean[ $rule['from'] ]['fields'][ $fid ] );

			// A dependency on a field left behind in the old section is moved to its new home, or dropped.
			foreach ( (array) ( $field['depends'] ?? array() ) as $on => $want ) {
				if ( isset( $clean[ $rule['to'] ]['fields'][ $on ] ) ) {
					continue;
				}

				unset( $field['depends'][ $on ] );

				if ( isset( self::MOVE_DEPENDS[ $on ] ) && isset( $clean[ $rule['to'] ]['fields'][ self::MOVE_DEPENDS[ $on ][0] ] ) ) {
					$field['depends'][ self::MOVE_DEPENDS[ $on ][0] ] = self::MOVE_DEPENDS[ $on ][1];
				}
			}

			if ( isset( $rule['desc'] ) ) {
				$field['desc'] = __( $rule['desc'], 'wee-core' ); // phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralText -- Avada help text kept in MOVE.
			}

			$to = $clean[ $rule['to'] ]['fields'];

			if ( isset( $rule['after'] ) && isset( $to[ $rule['after'] ] ) ) {
				$placed = array();

				foreach ( $to as $k => $f ) {
					$placed[ $k ] = $f;

					if ( $k === $rule['after'] ) {
						$placed[ $fid ] = $field;
					}
				}

				$clean[ $rule['to'] ]['fields'] = $placed;
			} else {
				$clean[ $rule['to'] ]['fields'][ $fid ] = $field;
			}
		}

		uasort(
			$clean,
			static function ( array $a, array $b ): int {
				return array( $a['order'], $a['id'] ) <=> array( $b['order'], $b['id'] );
			}
		);

		self::$cache = $clean;

		return $clean;
	}
}
