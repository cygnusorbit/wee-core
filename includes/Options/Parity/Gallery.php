<?php
/**
 * Avada parity (patch 279): "Posts Slideshow Images" - extra featured images for posts, pages
 * and projects. The featured image stays image 1; images 2..N are picked in a meta box and the
 * single post / project shows them as a slideshow.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

use WeeCore\Options\Slider;
use WeeCore\Options\Store;

defined( 'ABSPATH' ) || exit;

final class Gallery {

	public const META = '_weelloow_featured_';

	/** @var array<int,string> */
	public const TYPES = array( 'post', 'page', 'weelloow_portfolio' );

	public static function count(): int {
		$n = (int) Store::get( 'slideshows', 'post_images' );

		return max( 1, min( 30, $n > 0 ? $n : 5 ) );
	}

	/**
	 * Featured image first, then the extra images that still exist.
	 *
	 * @return array<int,int>
	 */
	public static function ids( int $post_id ): array {
		$out   = array();
		$thumb = (int) get_post_thumbnail_id( $post_id );

		if ( $thumb > 0 ) {
			$out[] = $thumb;
		}

		for ( $i = 2; $i <= self::count(); $i++ ) {
			$id = (int) get_post_meta( $post_id, self::META . $i, true );

			if ( $id > 0 && 'attachment' === get_post_type( $id ) && ! in_array( $id, $out, true ) ) {
				$out[] = $id;
			}
		}

		return $out;
	}

	/**
	 * Featured image or slideshow for a single post / project.
	 *
	 * @param array<int,int> $ids Attachment ids.
	 */
	public static function html( array $ids ): string {
		if ( array() === $ids ) {
			return '';
		}

		$all = Store::values();
		$v   = isset( $all['slideshows'] ) ? $all['slideshows'] : array();

		if ( 1 === count( $ids ) ) {
			return '<figure class="wp-block-post-featured-image weelloow-featured">' . wp_get_attachment_image( $ids[0], 'full' ) . '</figure>';
		}

		return '<figure class="wp-block-post-featured-image weelloow-featured weelloow-featured--slideshow">' . Slider::render( array_merge( $v, array( 'effect' => 'elastic' === ( $v['effect'] ?? '' ) ? 'slide' : ( $v['effect'] ?? 'slide' ) ) ), array( 'ids' => implode( ',', $ids ) ) ) . '</figure>';
	}

	public static function boot(): void {
		add_action( 'add_meta_boxes', array( self::class, 'box' ) );
		add_action( 'save_post', array( self::class, 'save' ), 10, 2 );
	}

	public static function box(): void {
		if ( self::count() < 2 ) {
			return;
		}

		foreach ( self::TYPES as $type ) {
			if ( post_type_exists( $type ) ) {
				add_meta_box( 'weelloow-featured-images', __( 'Featured Images', 'wee-core' ), array( self::class, 'render' ), $type, 'side', 'low' );
			}
		}
	}

	/** @param \WP_Post $post Post. */
	public static function render( $post ): void {
		wp_enqueue_media();
		wp_nonce_field( 'weelloow_featured', 'weelloow_featured_nonce' );
		echo '<p class="description">' . esc_html__( 'Image 1 is the featured image. Add more to show a slideshow on the single post.', 'wee-core' ) . '</p><div class="weelloow-fimgs">';

		for ( $i = 2; $i <= self::count(); $i++ ) {
			$id  = (int) get_post_meta( $post->ID, self::META . $i, true );
			$src = $id > 0 ? (string) wp_get_attachment_image_url( $id, 'thumbnail' ) : '';
			/* translators: %d: image number */
			$label = sprintf( __( 'Featured image %d', 'wee-core' ), $i );
			echo '<div class="weelloow-fimg" style="margin:0 0 10px"><strong style="display:block;margin:0 0 4px">' . esc_html( $label ) . '</strong>'
				. '<input type="hidden" name="weelloow_featured[' . (int) $i . ']" value="' . ( $id > 0 ? (int) $id : '' ) . '">'
				. '<img src="' . esc_url( $src ) . '" alt="" style="display:' . ( '' === $src ? 'none' : 'block' ) . ';max-width:100%;height:auto;margin:0 0 6px">'
				. '<button type="button" class="button weelloow-fimg__set">' . esc_html__( 'Set image', 'wee-core' ) . '</button> '
				. '<button type="button" class="button-link-delete weelloow-fimg__rm"' . ( $id > 0 ? '' : ' hidden' ) . '>' . esc_html__( 'Remove', 'wee-core' ) . '</button></div>';
		}

		echo '</div>';
		?>
		<script>
		(function () {
			document.querySelectorAll('.weelloow-fimg').forEach(function (row) {
				var input = row.querySelector('input'), img = row.querySelector('img'), rm = row.querySelector('.weelloow-fimg__rm');
				row.querySelector('.weelloow-fimg__set').addEventListener('click', function () {
					if (!window.wp || !wp.media) { return; }
					var frame = wp.media({ multiple: false, library: { type: ['image', 'video'] } });
					frame.on('select', function () {
						var a = frame.state().get('selection').first().toJSON();
						input.value = a.id;
						img.src = (a.sizes && a.sizes.thumbnail ? a.sizes.thumbnail.url : (a.icon || a.url));
						img.style.display = 'block';
						rm.hidden = false;
					});
					frame.open();
				});
				rm.addEventListener('click', function () { input.value = ''; img.style.display = 'none'; rm.hidden = true; });
			});
		})();
		</script>
		<?php
	}

	/**
	 * @param int      $post_id Post id.
	 * @param \WP_Post $post    Post.
	 */
	public static function save( $post_id, $post ): void {
		if ( ! isset( $_POST['weelloow_featured_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['weelloow_featured_nonce'] ) ), 'weelloow_featured' ) ) {
			return;
		}

		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', (int) $post_id ) || ! in_array( $post->post_type, self::TYPES, true ) ) {
			return;
		}

		$raw = isset( $_POST['weelloow_featured'] ) && is_array( $_POST['weelloow_featured'] ) ? array_map( 'absint', wp_unslash( $_POST['weelloow_featured'] ) ) : array();

		for ( $i = 2; $i <= self::count(); $i++ ) {
			$id = isset( $raw[ $i ] ) ? (int) $raw[ $i ] : 0;

			if ( $id > 0 && 'attachment' === get_post_type( $id ) ) {
				update_post_meta( (int) $post_id, self::META . $i, $id );
			} else {
				delete_post_meta( (int) $post_id, self::META . $i );
			}
		}
	}
}
