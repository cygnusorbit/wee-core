<?php
/**
 * Abilities (MCP phase 5): read and change the WeellooW theme options.
 *
 * - weelloow/list-option-sections  sections with their groups
 * - weelloow/get-options           fields of a section with value, default, choices
 * - weelloow/update-options        change fields of one section (dry_run available)
 * - weelloow/restore-options       undo the last update
 *
 * Needs `manage_options`, like the options page. Values go through the same
 * Fields::sanitize() and Store::save_all() as the page. Not changeable here:
 * code boxes (css/js/html/raw), the Custom CSS and Import/Export sections,
 * composite typography fields, and anything that looks like a secret (those
 * are also masked when read).
 *
 * @package WeeCore
 */

namespace WeeCore\Options;

use WP_Error;

defined( 'ABSPATH' ) || exit;

final class Abilities {

	public const CATEGORY = 'weelloow-options';

	/**
	 * Option: all values as they were before the last update-options.
	 */
	public const PREV = 'weelloow_options_prev';

	/**
	 * Sections the abilities never touch.
	 */
	public const BLOCKED_SECTIONS = array( 'customcss', 'importexport' );

	/**
	 * Field types that are not changed here.
	 */
	public const BLOCKED_TYPES = array( 'note', 'typography', 'typosets' );

	/**
	 * Hook into the Abilities API init actions.
	 */
	public static function hooks(): void {
		add_action( 'wp_abilities_api_categories_init', array( self::class, 'register_category' ) );
		add_action( 'wp_abilities_api_init', array( self::class, 'register_abilities' ) );
	}

	public static function register_category(): void {
		if ( function_exists( 'wp_register_ability_category' ) ) {
			wp_register_ability_category(
				self::CATEGORY,
				array(
					'label'       => __( 'WeellooW Options', 'wee-core' ),
					'description' => __( 'Read and change the WeellooW theme options.', 'wee-core' ),
				)
			);
		}
	}

	public static function can_manage(): bool {
		return current_user_can( 'manage_options' );
	}

	public static function register_abilities(): void {
		// The shared on/off switch (Settings > AI in Wee-Builder). Default on.
		if ( ! function_exists( 'wp_register_ability' ) || '0' === (string) get_option( 'wee_builder_ai_access', '1' ) ) {
			return;
		}
		$meta = static fn( bool $readonly, bool $destructive, bool $idempotent ): array => array(
			'show_in_rest' => true,
			'mcp'          => array( 'public' => true ),
			'annotations'  => array(
				'readonly'    => $readonly,
				'destructive' => $destructive,
				'idempotent'  => $idempotent,
			),
		);
		$any  = array( 'type' => 'object', 'additionalProperties' => true );

		wp_register_ability(
			'weelloow/list-option-sections',
			array(
				'label'               => __( 'List theme option sections', 'wee-core' ),
				'description'         => __( 'Lists the WeellooW option sections (header, footer, typography, ...) with their groups and number of fields.', 'wee-core' ),
				'category'            => self::CATEGORY,
				'input_schema'        => array( 'type' => 'object', 'additionalProperties' => false, 'default' => array() ),
				'output_schema'       => $any,
				'execute_callback'    => array( self::class, 'list_sections' ),
				'permission_callback' => array( self::class, 'can_manage' ),
				'meta'                => $meta( true, false, true ),
			)
		);
		wp_register_ability(
			'weelloow/get-options',
			array(
				'label'               => __( 'Get theme options', 'wee-core' ),
				'description'         => __( 'Returns the fields of one option section: id, label, type, group, description, choices, default and current value. Secrets are masked.', 'wee-core' ),
				'category'            => self::CATEGORY,
				'input_schema'        => array(
					'type'                 => 'object',
					'properties'           => array(
						'section' => array( 'type' => 'string' ),
						'group'   => array( 'type' => 'string' ),
					),
					'required'             => array( 'section' ),
					'additionalProperties' => false,
				),
				'output_schema'       => $any,
				'execute_callback'    => array( self::class, 'get_options' ),
				'permission_callback' => array( self::class, 'can_manage' ),
				'meta'                => $meta( true, false, true ),
			)
		);
		wp_register_ability(
			'weelloow/update-options',
			array(
				'label'               => __( 'Update theme options', 'wee-core' ),
				'description'         => __( 'Changes fields of one section: { section, values: { field_id: value } }. Toggles take true/false or "1"/"0". Invalid values are rejected or fall back to the default, and the result lists every change and warning. Use dry_run to preview. Code boxes, secrets and the Custom CSS / Import-Export sections cannot be changed here.', 'wee-core' ),
				'category'            => self::CATEGORY,
				'input_schema'        => array(
					'type'                 => 'object',
					'properties'           => array(
						'section' => array( 'type' => 'string' ),
						'values'  => array( 'type' => 'object', 'additionalProperties' => true ),
						'dry_run' => array( 'type' => 'boolean' ),
					),
					'required'             => array( 'section', 'values' ),
					'additionalProperties' => false,
				),
				'output_schema'       => $any,
				'execute_callback'    => array( self::class, 'update_options' ),
				'permission_callback' => array( self::class, 'can_manage' ),
				'meta'                => $meta( false, true, true ),
			)
		);
		wp_register_ability(
			'weelloow/restore-options',
			array(
				'label'               => __( 'Undo the last options update', 'wee-core' ),
				'description'         => __( 'Puts all theme options back as they were before the last update-options. Calling it again redoes the update.', 'wee-core' ),
				'category'            => self::CATEGORY,
				'input_schema'        => array( 'type' => 'object', 'additionalProperties' => false, 'default' => array() ),
				'output_schema'       => $any,
				'execute_callback'    => array( self::class, 'restore_options' ),
				'permission_callback' => array( self::class, 'can_manage' ),
				'meta'                => $meta( false, true, false ),
			)
		);
	}

	/**
	 * A field holding a secret (key, token, password)?
	 *
	 * @param string $id Field id.
	 */
	public static function is_secret( string $id, string $type = 'text' ): bool {
		// Switches and pick-lists hold no secret (e.g. a "disable app passwords" toggle).
		if ( in_array( $type, array( 'toggle', 'choice', 'select', 'multi', 'imageselect' ), true ) ) {
			return false;
		}

		return 1 === preg_match( '/(secret|token|password|passwd|api[_-]?key|private[_-]?key)/i', $id );
	}

	/**
	 * Why a field cannot be changed here, or '' when it can.
	 *
	 * @param string              $section Section id.
	 * @param string              $fid     Field id.
	 * @param array<string,mixed> $field   Normalized field.
	 */
	public static function blocked_reason( string $section, string $fid, array $field ): string {
		if ( in_array( $section, self::BLOCKED_SECTIONS, true ) ) {
			return 'section not available to AI';
		}
		if ( in_array( (string) $field['type'], self::BLOCKED_TYPES, true ) ) {
			return 'composite field: edit it in the options page';
		}
		if ( 'textarea' === $field['type'] && in_array( (string) $field['format'], array( 'css', 'js', 'html', 'raw' ), true ) ) {
			return 'code box: edit it in the options page';
		}
		if ( self::is_secret( $fid, (string) $field['type'] ) ) {
			return 'secret: edit it in the options page';
		}

		return '';
	}

	/**
	 * @return array<string,mixed>
	 */
	public static function list_sections(): array {
		$out = array();
		foreach ( Registry::sections() as $sid => $section ) {
			if ( in_array( $sid, self::BLOCKED_SECTIONS, true ) ) {
				continue;
			}
			$out[] = array(
				'id'     => $sid,
				'title'  => (string) ( $section['title'] ?? $sid ),
				'groups' => isset( $section['groups'] ) && is_array( $section['groups'] ) ? $section['groups'] : (object) array(),
				'fields' => isset( $section['fields'] ) && is_array( $section['fields'] ) ? count( $section['fields'] ) : 0,
			);
		}

		return array( 'sections' => $out );
	}

	/**
	 * @param mixed $input Input.
	 * @return array<string,mixed>|WP_Error
	 */
	public static function get_options( mixed $input = null ): array|WP_Error {
		$input    = is_array( $input ) ? $input : array();
		$sid      = isset( $input['section'] ) && is_string( $input['section'] ) ? sanitize_key( $input['section'] ) : '';
		$sections = Registry::sections();

		if ( '' === $sid || ! isset( $sections[ $sid ] ) || in_array( $sid, self::BLOCKED_SECTIONS, true ) ) {
			return new WP_Error( 'weelloow_unknown_section', __( 'Unknown option section. Use list-option-sections.', 'wee-core' ), array( 'status' => 404 ) );
		}

		$group  = isset( $input['group'] ) && is_string( $input['group'] ) ? sanitize_key( $input['group'] ) : '';
		$values = Store::values();
		$fields = array();

		foreach ( (array) $sections[ $sid ]['fields'] as $fid => $field ) {
			if ( '' !== $group && (string) ( $field['group'] ?? '' ) !== $group ) {
				continue;
			}
			$secret   = self::is_secret( (string) $fid, (string) $field['type'] );
			$fields[] = array(
				'id'      => (string) $fid,
				'label'   => (string) $field['label'],
				'type'    => (string) $field['type'],
				'group'   => (string) $field['group'],
				'desc'    => (string) $field['desc'],
				'choices' => $field['choices'],
				'default' => $secret ? '' : (string) $field['default'],
				'value'   => $secret ? ( '' !== ( $values[ $sid ][ $fid ] ?? '' ) ? '(set)' : '' ) : ( $values[ $sid ][ $fid ] ?? (string) $field['default'] ),
				'locked'  => self::blocked_reason( $sid, (string) $fid, $field ),
			);
		}

		return array(
			'section' => $sid,
			'title'   => (string) ( $sections[ $sid ]['title'] ?? $sid ),
			'fields'  => $fields,
		);
	}

	/**
	 * @param mixed $input Input.
	 * @return array<string,mixed>|WP_Error
	 */
	public static function update_options( mixed $input = null ): array|WP_Error {
		$input    = is_array( $input ) ? $input : array();
		$sid      = isset( $input['section'] ) && is_string( $input['section'] ) ? sanitize_key( $input['section'] ) : '';
		$sections = Registry::sections();

		if ( '' === $sid || ! isset( $sections[ $sid ] ) || in_array( $sid, self::BLOCKED_SECTIONS, true ) ) {
			return new WP_Error( 'weelloow_unknown_section', __( 'Unknown option section. Use list-option-sections.', 'wee-core' ), array( 'status' => 404 ) );
		}
		if ( ! isset( $input['values'] ) || ! is_array( $input['values'] ) || array() === $input['values'] ) {
			return new WP_Error( 'weelloow_no_values', __( 'Pass `values` with at least one field.', 'wee-core' ), array( 'status' => 400 ) );
		}

		$current = Store::values();
		$accept  = array();
		$changes = array();
		$errors  = array();
		$warn    = array();

		foreach ( $input['values'] as $fid => $raw ) {
			$fid = (string) $fid;
			if ( ! isset( $sections[ $sid ]['fields'][ $fid ] ) ) {
				$errors[] = sprintf( 'Unknown field "%s".', $fid );
				continue;
			}
			$field  = $sections[ $sid ]['fields'][ $fid ];
			$reason = self::blocked_reason( $sid, $fid, $field );
			if ( '' !== $reason ) {
				$errors[] = sprintf( 'Field "%s" not changed: %s.', $fid, $reason );
				continue;
			}
			if ( is_bool( $raw ) ) {
				$raw = $raw ? '1' : '0';
			}
			if ( ! is_scalar( $raw ) ) {
				$errors[] = sprintf( 'Field "%s" needs a single value (text, number or true/false).', $fid );
				continue;
			}

			$clean = Fields::sanitize( $field, $raw );
			if ( 'toggle' !== $field['type'] && 'extra_sets' !== $fid /* wee-patch-433: rows are normalised, row-level warnings follow */ && trim( (string) $raw ) !== $clean ) {
				$warn[] = sprintf( 'Field "%s": "%s" is not valid here and became "%s".', $fid, (string) $raw, $clean );
			}
			// wee-patch-432: say which Additional Typography Set rows were dropped instead of dropping them silently.
			if ( 'extra_sets' === $fid ) {
				$given = json_decode( (string) $raw, true );
				$kept  = \WeeCore\Options\Parity\Typo::extra_sets( $clean );
				foreach ( is_array( $given ) ? $given : array() as $i => $row ) {
					$slug = is_array( $row ) ? substr( sanitize_title( (string) ( $row['name'] ?? '' ) ), 0, 38 ) : '';
					if ( '' === $slug || ! isset( $kept[ $slug ] ) ) {
						$warn[] = sprintf( 'Field "extra_sets": row %d ("%s") was not saved: it needs a unique name (not headings, subheadings, lead, body, small, mono or accent) and a font family of letters, digits, spaces, commas, quotes, dots, dashes.', (int) $i + 1, is_array( $row ) ? (string) ( $row['name'] ?? '' ) : '' );
					}
				}
			}
			$accept[ $fid ] = $clean;
			$before         = (string) ( $current[ $sid ][ $fid ] ?? '' );
			if ( $before !== $clean ) {
				$changes[] = array( 'field' => $fid, 'from' => $before, 'to' => $clean );
			}
		}

		$result = array( 'section' => $sid, 'changes' => $changes, 'warnings' => $warn, 'errors' => $errors );

		if ( array() === $accept ) {
			return new WP_Error( 'weelloow_nothing_to_save', implode( ' ', $errors ), array( 'status' => 400 ) );
		}
		if ( ! empty( $input['dry_run'] ) ) {
			return array( 'dry_run' => true ) + $result;
		}
		if ( array() === $changes ) {
			return $result + array( 'saved' => false );
		}

		update_option( self::PREV, $current, false );
		Store::save_all( array( $sid => $accept ) );

		return $result + array( 'saved' => true );
	}

	/**
	 * @return array<string,mixed>|WP_Error
	 */
	public static function restore_options(): array|WP_Error {
		$prev = get_option( self::PREV, null );

		if ( ! is_array( $prev ) || array() === $prev ) {
			return new WP_Error( 'weelloow_no_previous', __( 'There is no earlier update to go back to.', 'wee-core' ), array( 'status' => 409 ) );
		}

		$current = Store::values();
		update_option( Store::OPTION, $prev, true );
		update_option( self::PREV, $current, false );

		return array( 'restored' => true );
	}
}
