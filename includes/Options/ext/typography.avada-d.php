<?php
/**
 * Options section extension: typography, layer d (patch 431, Avada parity).
 *
 * Backup Font of every typography set and "Add New Typography Set".
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'fields' => array(
		'set_headings_backup' => array( 'type' => 'font', 'label' => __( 'Headings backup font', 'wee-core' ), 'default' => '', 'group' => 'global', 'desc' => __( 'Used while the font of the Headings typography set loads, or when it is missing. Empty adds none.', 'wee-core' ) ),
		'set_subheadings_backup' => array( 'type' => 'font', 'label' => __( 'Subheadings backup font', 'wee-core' ), 'default' => '', 'group' => 'global', 'desc' => __( 'Used while the font of the Subheadings typography set loads, or when it is missing. Empty adds none.', 'wee-core' ) ),
		'set_lead_backup' => array( 'type' => 'font', 'label' => __( 'Lead backup font', 'wee-core' ), 'default' => '', 'group' => 'global', 'desc' => __( 'Used while the font of the Lead typography set loads, or when it is missing. Empty adds none.', 'wee-core' ) ),
		'set_body_backup' => array( 'type' => 'font', 'label' => __( 'Body backup font', 'wee-core' ), 'default' => '', 'group' => 'global', 'desc' => __( 'Used while the font of the Body typography set loads, or when it is missing. Empty adds none.', 'wee-core' ) ),
		'set_small_backup' => array( 'type' => 'font', 'label' => __( 'Small backup font', 'wee-core' ), 'default' => '', 'group' => 'global', 'desc' => __( 'Used while the font of the Small typography set loads, or when it is missing. Empty adds none.', 'wee-core' ) ),
		'extra_sets' => F::rows(
			__( 'Additional Typography Sets', 'wee-core' ),
			'global',
			array(
				'name'        => array( 'text', __( 'Set Name', 'wee-core' ) ),
				'family'      => array( 'font', __( 'Font Family', 'wee-core' ) ),
				'backup'      => array( 'font', __( 'Backup Font', 'wee-core' ) ),
				'weight'      => array( 'select', __( 'Variant', 'wee-core' ), \WeeCore\Options\Parity\Typo::WEIGHTS ),
				'size'        => array( 'text', __( 'Font Size', 'wee-core' ) ),
				'line_height' => array( 'text', __( 'Line Height', 'wee-core' ) ),
				'spacing'     => array( 'text', __( 'Letter Spacing', 'wee-core' ) ),
				'case'        => array( 'select', __( 'Text Transform', 'wee-core' ), array( 'none' => __( 'None', 'wee-core' ), 'uppercase' => __( 'Uppercase', 'wee-core' ), 'lowercase' => __( 'Lowercase', 'wee-core' ), 'capitalize' => __( 'Capitalize', 'wee-core' ) ) ),
			),
			array(
				'title_key' => 'name',
				'add_label' => __( 'Add New Typography Set', 'wee-core' ),
				'desc'      => __( 'More typography sets, offered in the builder font picker and as var(--wee-font-<name>). The name makes the variable name (lower case, dashes), so renaming a set changes it. A name already used by a set above is skipped.', 'wee-core' ),
			)
		),
	),
);
