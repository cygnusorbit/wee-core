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
			'dims'         => array( 'dims', __( 'Featured Image Dimensions', 'wee-core' ) ),
			'video'        => array( 'video', __( 'Video Embed Code', 'wee-core' ) ),
			'video_url'    => array( 'url', __( 'Video URL for Lightbox', 'wee-core' ) ),
			'desc_title'   => array( 'select', __( 'Show Project Description Title', 'wee-core' ), $yes ),
			'details'      => array( 'select', __( 'Show Project Details', 'wee-core' ), $yes ),
			'project_url'  => array( 'url', __( 'Project URL', 'wee-core' ) ),
			'project_text' => array( 'text', __( 'Project URL Text', 'wee-core' ) ),
			'copy_url'     => array( 'url', __( 'Copyright URL', 'wee-core' ) ),
			'copy_text'    => array( 'text', __( 'Copyright URL Text', 'wee-core' ) ),
			'icons'        => array( 'select', __( 'Image Rollover Icons', 'wee-core' ), array( '' => $def, 'linkzoom' => __( 'Link + Zoom', 'wee-core' ), 'link' => __( 'Link', 'wee-core' ), 'zoom' => __( 'Zoom', 'wee-core' ), 'none' => __( 'No Icons', 'wee-core' ) ) ),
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

		if ( 'dims' === $type ) {
			return \WeeCore\Options\PageOptions::clean( array( 'dims' ), $value );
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
		add_action( 'wp_head', array( self::class, 'print_dims' ), 20 );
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

	/**
	 * Avada's help line under each option of the Portfolio tab.
	 *
	 * @return array<string,string>
	 */
	private static function help(): array {
		return array(
			'pn_nav'       => __( 'Choose to show or hide the post navigation.', 'wee-core' ),
			'image_width'  => __( 'Choose if the featured image is full or half width.', 'wee-core' ),
			'first_image'  => __( 'Show the 1st featured image on single post pages.', 'wee-core' ),
			'dims'         => __( 'In pixels or percentage, ex: 100% or 100px. Or Use "auto" for automatic resizing if you added either width or height.', 'wee-core' ),
			'video'        => __( 'Insert Youtube or Vimeo embed code.', 'wee-core' ),
			'video_url'    => __( 'Insert the video URL that will show in the lightbox. This can be a YouTube, Vimeo or a self-hosted video URL.', 'wee-core' ),
			'desc_title'   => __( 'Choose to show or hide the project description title.', 'wee-core' ),
			'details'      => __( 'Choose to show or hide the project details text.', 'wee-core' ),
			'project_url'  => __( 'The URL the project text links to.', 'wee-core' ),
			'project_text' => __( 'The custom project text that will link.', 'wee-core' ),
			'copy_url'     => __( 'The URL the copyright text links to.', 'wee-core' ),
			'copy_text'    => __( 'The custom copyright text that will link.', 'wee-core' ),
			'icons'        => __( 'Choose which icons display on this post. Leave empty for default value of Link & Zoom.', 'wee-core' ),
			'link_url'     => __( 'Link URL that will be used on archives either for the rollover link icon or on the image if rollover icons are disabled. Leave blank for post URL.', 'wee-core' ),
			'new_window'   => __( 'Choose to open the single post page, project url and copyright url links in a new window.', 'wee-core' ),
			'author'       => __( 'Choose to show or hide the author in the Project Details.', 'wee-core' ),
			'share'        => __( 'Choose to show or hide the social share box.', 'wee-core' ),
			'related'      => __( 'Choose to show or hide related projects on this post.', 'wee-core' ),
			'comments'     => __( 'Choose to show or hide comments area.', 'wee-core' ),
		);
	}

	/**
	 * What a project does when its option says Default: the text of "Default currently set to ...".
	 * Mirrors the fallbacks the single project page uses when the global option is not saved.
	 */
	public static function default_label( string $key ): string {
		$all = \WeeCore\Options\Store::values();
		$p   = isset( $all['portfolio'] ) ? $all['portfolio'] : array();
		$yn  = static function ( string $k, bool $def ) use ( $p ): string {
			return ( isset( $p[ $k ] ) ? '1' === (string) $p[ $k ] : $def ) ? __( 'Yes', 'wee-core' ) : __( 'No', 'wee-core' );
		};
		$sh  = static function ( string $k, bool $def ) use ( $p ): string {
			return ( isset( $p[ $k ] ) ? '1' === (string) $p[ $k ] : $def ) ? __( 'Show', 'wee-core' ) : __( 'Hide', 'wee-core' );
		};

		switch ( $key ) {
			case 'pn_nav':
				return __( 'Show', 'wee-core' );
			case 'image_width':
				return isset( $p['image_width'] ) && 'half' === (string) $p['image_width'] ? __( 'Half Width', 'wee-core' ) : __( 'Full Width', 'wee-core' );
			case 'first_image':
			case 'desc_title':
			case 'details':
				return $yn( $key, true );
			case 'new_window':
				return $yn( 'new_window', false );
			case 'author':
				return $sh( 'show_author', false );
			case 'share':
				return $sh( 'show_share', true );
			case 'related':
				return $sh( 'show_related', true );
			case 'comments':
				return $sh( 'comments', true );
		}

		return '';
	}

	/**
	 * The options as rows of the Portfolio tab in Page Options, drawn by the same controls as the other tabs.
	 *
	 * @return array<string,array<int,mixed>> "pf_<key>" => field definition of PageOptions.
	 */
	public static function tab_fields(): array {
		$out  = array();
		$help = self::help();

		foreach ( self::fields() as $key => $field ) {
			$desc = isset( $help[ $key ] ) ? $help[ $key ] : '';

			if ( 'select' === $field[0] ) {
				$out[ 'pf_' . $key ] = array( 'icons' === $key ? 'select' : 'btn', $field[1], $desc, $field[2], '' );
			} elseif ( 'video' === $field[0] ) {
				$out[ 'pf_' . $key ] = array( 'textarea', $field[1], $desc );
			} elseif ( 'dims' === $field[0] ) {
				$out[ 'pf_' . $key ] = array( 'dims', $field[1], $desc );
			} else {
				$out[ 'pf_' . $key ] = array( 'text', $field[1], $desc );
			}
		}

		return $out;
	}

	/** The Portfolio tab of Page Options. The values still save through save() below, as post meta "_weelloow_pf_*". */
	public static function panel( \WP_Post $post ): void {
		wp_nonce_field( self::NONCE, self::NONCE . '_field', false );
		$vals = array();

		foreach ( array_keys( self::fields() ) as $key ) {
			$vals[ 'pf_' . $key ] = self::get( (int) $post->ID, $key );
		}

		\WeeCore\Options\PageOptions::rows( self::tab_fields(), $vals );
	}

	/** Featured Image Dimensions of a project (width|height, checked on save) on its single page. */
	public static function print_dims(): void {
		if ( ! is_singular( self::TYPE ) ) {
			return;
		}

		$d = explode( '|', self::get( (int) get_queried_object_id(), 'dims' ) . '|' );

		if ( '' === $d[0] && '' === $d[1] ) {
			return;
		}

		echo '<style id="weelloow-portfolio-dims">.weelloow-project__media img{' . ( '' !== $d[0] ? 'width:' . $d[0] . ';' : '' ) . ( '' !== $d[1] ? 'height:' . $d[1] . ';' : '' ) . "}</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- both parts are validated on save.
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
