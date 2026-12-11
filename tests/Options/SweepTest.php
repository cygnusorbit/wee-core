<?php
/**
 * Every declarative option really reaches the page: its CSS, body class or script flag.
 *
 * @package WeeCore
 */

use WeeCore\Options\Features;
use WeeCore\Options\Output;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class SweepTest extends WP_UnitTestCase {

	/** @return array{0:array<string,array<string,string>>,1:array<string,array<string,string>>} values and expected declarations */
	private function sentinel_values(): array {
		$values = array();
		$expect = array();
		$i      = 0;

		foreach ( Registry::sections() as $sid => $section ) {
			foreach ( $section['fields'] as $fid => $f ) {
				++$i;
				$val  = '';
				$decl = '';

				switch ( $f['type'] ) {
					case 'color':
						$val  = sprintf( '#%06x', 0x100000 + $i );
						$decl = '' !== $f['sel'] && '' !== $f['prop'] ? $f['prop'] . ':' . $val : '';
						break;
					case 'dimension':
						$val  = ( 100 + $i ) . 'px';
						$decl = '' !== $f['sel'] && '' !== $f['prop'] ? $f['prop'] . ':' . $val : '';
						break;
					case 'number':
						$num = ( isset( $f['min'] ) && is_numeric( $f['min'] ) ? (float) $f['min'] : 0.0 ) + 1 + ( $i % 7 );

						if ( isset( $f['max'] ) && is_numeric( $f['max'] ) && $num > (float) $f['max'] ) {
							$num = (float) $f['max'];
						}

						$val  = (string) ( floor( $num ) === $num ? (int) $num : $num );
						$decl = '' !== $f['sel'] && '' !== $f['prop'] ? $f['prop'] . ':' . $val . $f['unit'] : '';
						break;
					case 'toggle':
						$val  = '1';
						$decl = '' !== $f['sel'] && '' !== trim( (string) $f['on'] ) ? rtrim( trim( (string) $f['on'] ), ';' ) : '';
						break;
					case 'select':
					case 'choice':
						$keys = array_values( array_filter( array_map( 'strval', array_keys( (array) $f['choices'] ) ), 'strlen' ) );
						$val  = $keys ? $keys[ count( $keys ) - 1 ] : '';
						if ( '' !== $f['sel'] && '' !== $val ) {
							$decl = isset( $f['map'][ $val ] ) ? rtrim( trim( (string) $f['map'][ $val ] ), ';' ) : ( '' !== $f['prop'] ? $f['prop'] . ':' . $val : '' );
						}
						break;
				}

				if ( '' !== $val ) {
					$values[ $sid ][ $fid ] = $val;
				}

				if ( '' !== $decl ) {
					$expect[ $sid ][ $fid ] = $decl;
				}
			}
		}

		return array( $values, $expect );
	}

	public function test_every_declarative_field_reaches_the_css(): void {
		list( $values, $expect ) = $this->sentinel_values();

		Store::save_all( $values );
		Registry::flush();
		Features::reset();
		Features::run();

		$css     = Output::css();
		$missing = array();
		$checked = 0;

		foreach ( $expect as $sid => $fields ) {
			foreach ( $fields as $fid => $decl ) {
				++$checked;

				if ( false === strpos( $css, $decl ) ) {
					$missing[] = "$sid.$fid ($decl)";
				}
			}
		}

		$this->assertGreaterThan( 400, $checked, 'the sweep should cover hundreds of fields' );
		$this->assertSame( array(), $missing, 'fields that did not reach the CSS' );
	}

	public function test_body_class_and_script_flag_fields_reach_the_page(): void {
		$values = array();

		foreach ( Registry::sections() as $sid => $section ) {
			foreach ( $section['fields'] as $fid => $f ) {
				if ( ( '' !== $f['cls'] || '' !== $f['jskey'] ) && 'toggle' === $f['type'] ) {
					$values[ $sid ][ $fid ] = '1';
				}
			}
		}

		Store::save_all( $values );
		Registry::flush();
		Features::reset();
		Features::run();

		$classes = Output::body_class( array() );
		$js      = Features::js_options();
		$missing = array();

		foreach ( Registry::sections() as $sid => $section ) {
			foreach ( $section['fields'] as $fid => $f ) {
				if ( 'toggle' !== $f['type'] || ! isset( $values[ $sid ][ $fid ] ) ) {
					continue;
				}

				if ( '' !== $f['cls'] && ! in_array( $f['cls'], $classes, true ) ) {
					$missing[] = "$sid.$fid class {$f['cls']}";
				}

				if ( '' !== $f['jskey'] && ! isset( $js[ $sid ][ $f['jskey'] ] ) ) {
					$missing[] = "$sid.$fid js {$f['jskey']}";
				}
			}
		}

		$this->assertSame( array(), $missing );
	}
}
