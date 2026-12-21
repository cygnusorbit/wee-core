<?php
/**
 * Portfolio structure (patch 381): the Avada-style per-project "Portfolio Options" box, the
 * Image / Order columns on the project list and the helpers the single project page and the
 * Portfolio element read those options through.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

defined( 'ABSPATH' ) || exit;

final class PortfolioMeta {

	public const TYPE   = 'weelloow_portfolio';
	public const PREFIX = '_weelloow_pf_';
	public const NONCE  = 'weelloow_pf_save';

	/**
	 * Every project option: key => array( type, label, choices ).
	 *
	 * @return array<string,array<int,mixed>>
	 */
	public static function fields(): array {
		$def  = __( 'Default', 'wee-core' );
		$show = array( '' => $def, '1' => __( 'Show', 'wee-core' ), '0' => __( 'Hide', 'wee-core' ) );
		$yes  = array( '' => $def, '1' => __( 'Yes', 'wee-core' ), '0' => __( 'No', 'wee-core' ) );

		return array(
			'pn_nav'       => array( 'select', __( 'Show Previous/Next Pagination', 'wee-core' ), $show ),
			'image_width'  => array( 'select', __( 'Width (Content Columns for Featured Image)', 'wee-core' ), array( '' => $def, 'full' => __( 'Full Width', 'wee-core' ), 'half' => __( 'Half Width', 'wee-core' ) ) ),
			'first_image'  => array( 'select', __( 'Show First Featured Image', 'wee-core' ), $yes ),
			'video'        => array( 'video', __( 'Video Embed Code', 'wee-core' ) ),
			'video_url'    => array( 'url', __( 'Video URL for Lightbox', 'wee-core' ) ),
			'desc_title'   => array( 'select', __( 'Show Project Description Title', 'wee-core' ), $show ),
			'details'      => array( 'select', __( 'Show Project Details', 'wee-core' ), $show ),
			'project_url'  => array( 'url', __( 'Project URL', 'wee-core' ) ),
			'project_text' => array( 'text', __( 'Project URL Text', 'wee-core' ) ),
			'copy_url'     => array( 'url', __( 'Copyright URL', 'wee-core' ) ),
			'copy_text'    => array( 'text', __( 'Copyright URL Text', 'wee-core' ) ),
			'icons'        => array( 'select', __( 'Image Rollover Icons', 'wee-core' ), array( '' => $def, 'linkzoom' => __( 'Link & Zoom', 'wee-core' ), 'link' => __( 'Link', 'wee-core' ), 'zoom' => __( 'Zoom', 'wee-core' ), 'none' => __( 'No Icons', 'wee-core' ) ) ),
			'link_url'     => array( 'url', __( 'Custom Link URL On Archives', 'wee-core' ) ),
			'new_window'   => array( 'select', __( 'Open Portfolio Links In New Window', 'wee-core' ), $yes ),
			'author'       => array( 'select', __( 'Show Author', 'wee-core' ), $show ),
			'share'        => array( 'select', __( 'Show Social Share Box', 'wee-core' ), $show ),
			'related'      => array( 'select', __( 'Show Related Projects', 'wee-core' ), $show ),
			'comments'     => array( 'select', __( 'Show Comments', 'wee-core' ), $show ),
		);
	}

	/** A saved value ('' when the project follows the global option). */
	public static function get( int $post_id, string $key ): string {
		return (string) get_post_meta( $post_id, self::PREFIX . $key, true );
	}

	/** Show/Hide (or Yes/No) option: '' follows the global option. */
	public static function show( int $post_id, string $key, bool $global ): bool {
		$value = self::get( $post_id, $key );

		return '' === $value ? $global : '1' === $value;
	}

	/**
	 * Clean one value for its field type.
	 *
	 * @param string              $type    url, text, video or select.
	 * @param mixed               $value   Raw value.
	 * @param array<string,mixed> $choices Allowed values of a select.
	 */
	public static function clean( string $type, $value, array $choices = array() ): string {
		$value = is_scalar( $value ) ? (string) $value : '';

		if ( 'url' === $type ) {
			return esc_url_raw( trim( $value ) );
		}

		if ( 'text' === $type ) {
			return sanitize_text_field( $value );
		}

		if ( 'video' === $type ) {
			return current_user_can( 'unfiltered_html' ) ? trim( $value ) : trim( wp_kses( $value, self::video_tags() ) );
		}

		if ( 'select' === $type ) {
			return array_key_exists( $value, $choices ) ? $value : '';
		}

		return '';
	}

	/** @return array<string,mixed> */
	private static function video_tags(): array {
		return array_merge(
			wp_kses_allowed_html( 'post' ),
			array(
				'iframe' => array( 'src' => true, 'width' => true, 'height' => true, 'title' => true, 'allow' => true, 'allowfullscreen' => true, 'frameborder' => true, 'loading' => true, 'referrerpolicy' => true ),
				'video'  => array( 'src' => true, 'controls' => true, 'poster' => true, 'width' => true, 'height' => true, 'loop' => true, 'muted' => true, 'playsinline' => true, 'preload' => true ),
				'source' => array( 'src' => true, 'type' => true ),
			)
		);
	}

	public static function boot(): void {
		self::register_meta();
		add_action( 'add_meta_boxes_' . self::TYPE, array( self::class, 'box' ) );
		add_action( 'save_post_' . self::TYPE, array( self::class, 'save' ), 10, 2 );
		add_filter( 'manage_' . self::TYPE . '_posts_columns', array( self::class, 'columns' ) );
		add_action( 'manage_' . self::TYPE . '_posts_custom_column', array( self::class, 'column' ), 10, 2 );
	}

	/** Every option is a post meta value, so the REST API and dynamic tags can read it too. */
	public static function register_meta(): void {
		foreach ( self::fields() as $key => $field ) {
			$type    = $field[0];
			$choices = isset( $field[2] ) ? $field[2] : array();

			register_post_meta(
				self::TYPE,
				self::PREFIX . $key,
				array(
					'type'              => 'string',
					'single'            => true,
					'show_in_rest'      => true,
					'default'           => '',
					'sanitize_callback' => static function ( $value ) use ( $type, $choices ): string {
						return self::clean( $type, $value, $choices );
					},
					'auth_callback'     => static function (): bool {
						return current_user_can( 'edit_posts' );
					},
				)
			);
		}
	}

	public static function box(): void {
		add_meta_box( 'weelloow-portfolio-options', __( 'Portfolio Options', 'wee-core' ), array( self::class, 'render' ), self::TYPE, 'normal', 'high' );
	}

	/** @param \WP_Post $post Project. */
	public static function render( $post ): void {
		wp_nonce_field( self::NONCE, self::NONCE . '_field' );
		echo '<table class="form-table" role="presentation"><tbody>';

		foreach ( self::fields() as $key => $field ) {
			$id    = 'weelloow-pf-' . $key;
			$name  = 'weelloow_pf[' . $key . ']';
			$value = self::get( (int) $post->ID, $key );

			echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $field[1] ) . '</label></th><td>';

			if ( 'select' === $field[0] ) {
				echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';

				foreach ( $field[2] as $choice => $label ) {
					echo '<option value="' . esc_attr( (string) $choice ) . '"' . selected( $value, (string) $choice, false ) . '>' . esc_html( $label ) . '</option>';
				}

				echo '</select>';
			} elseif ( 'video' === $field[0] ) {
				echo '<textarea class="large-text code" rows="4" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">' . esc_textarea( $value ) . '</textarea>';
			} else {
				echo '<input type="' . ( 'url' === $field[0] ? 'url' : 'text' ) . '" class="large-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '">';
			}

			echo '</td></tr>';
		}

		echo '</tbody></table>';
	}

	/**
	 * @param int      $post_id Project id.
	 * @param \WP_Post $post    Project.
	 */
	public static function save( $post_id, $post ): void {
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! isset( $_POST[ self::NONCE . '_field' ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ self::NONCE . '_field' ] ) ), self::NONCE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$in = isset( $_POST['weelloow_pf'] ) && is_array( $_POST['weelloow_pf'] ) ? wp_unslash( $_POST['weelloow_pf'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- each value is cleaned by field type below.

		foreach ( self::fields() as $key => $field ) {
			$clean = self::clean( $field[0], isset( $in[ $key ] ) ? $in[ $key ] : '', isset( $field[2] ) ? $field[2] : array() );

			if ( '' === $clean ) {
				delete_post_meta( $post_id, self::PREFIX . $key );
			} else {
				update_post_meta( $post_id, self::PREFIX . $key, $clean );
			}
		}
	}

	/**
	 * Image first, then Avada's names for the term columns, and the Order column.
	 *
	 * @param array<string,string> $cols Columns.
	 * @return array<string,string>
	 */
	public static function columns( array $cols ): array {
		$out   = array();
		$names = array(
			'taxonomy-weelloow_portfolio_cat'   => __( 'Categories', 'wee-core' ),
			'taxonomy-weelloow_portfolio_skill' => __( 'Skills', 'wee-core' ),
			'taxonomy-weelloow_portfolio_tag'   => __( 'Tags', 'wee-core' ),
		);

		foreach ( $cols as $key => $label ) {
			if ( 'title' === $key ) {
				$out['weelloow_image'] = __( 'Image', 'wee-core' );
			}

			$out[ $key ] = isset( $names[ $key ] ) ? $names[ $key ] : $label;
		}

		$out['weelloow_order'] = __( 'Order', 'wee-core' );

		return $out;
	}

	/**
	 * @param string $column  Column key.
	 * @param int    $post_id Project id.
	 */
	public static function column( $column, $post_id ): void {
		if ( 'weelloow_image' === $column ) {
			echo get_the_post_thumbnail( (int) $post_id, array( 60, 60 ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- core builds the image tag.
		} elseif ( 'weelloow_order' === $column ) {
			echo (int) get_post_field( 'menu_order', (int) $post_id );
		}
	}
}
