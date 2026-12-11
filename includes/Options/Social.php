<?php
/**
 * Social icon list and post share links (Avada parity, patch 276).
 *
 * @package WeeCore
 */

namespace WeeCore\Options;

defined( 'ABSPATH' ) || exit;

final class Social {

	/** @var array<string,array{0:string,1:string,2:string}> Network => label, short badge text, brand colour (Avada's list, same order). */
	public const NETWORKS = array(
		'blogger'    => array( 'Blogger', 'B', '#f57d00' ),
		'bluesky'    => array( 'Bluesky', 'Bs', '#1185fe' ),
		'deviantart' => array( 'Deviantart', 'Da', '#4dc47d' ),
		'discord'    => array( 'Discord', 'D', '#5865f2' ),
		'digg'       => array( 'Digg', 'Dg', '#000000' ),
		'dribbble'   => array( 'Dribbble', 'Dr', '#ea4c89' ),
		'dropbox'    => array( 'Dropbox', 'Db', '#007ee5' ),
		'facebook'   => array( 'Facebook', 'f', '#3b5998' ),
		'flickr'     => array( 'Flickr', 'Fl', '#0063dc' ),
		'forrst'     => array( 'Forrst', 'Fo', '#5b9a68' ),
		'github'     => array( 'GitHub', 'Gh', '#24292e' ),
		'instagram'  => array( 'Instagram', 'Ig', '#c13584' ),
		'linkedin'   => array( 'LinkedIn', 'in', '#0077b5' ),
		'mastodon'   => array( 'Mastodon', 'Ma', '#6364ff' ),
		'myspace'    => array( 'Myspace', 'My', '#000000' ),
		'paypal'     => array( 'Paypal', 'Pp', '#003087' ),
		'pinterest'  => array( 'Pinterest', 'P', '#bd081c' ),
		'reddit'     => array( 'Reddit', 'R', '#ff4500' ),
		'rss'        => array( 'RSS', 'rss', '#f26522' ),
		'skype'      => array( 'Skype', 'S', '#00aff0' ),
		'snapchat'   => array( 'Snapchat', 'Sc', '#fffc00' ),
		'soundcloud' => array( 'Soundcloud', 'Sd', '#ff7700' ),
		'spotify'    => array( 'Spotify', 'Sp', '#1db954' ),
		'teams'      => array( 'Teams', 'T', '#6264a7' ),
		'telegram'   => array( 'Telegram', 'Tg', '#0088cc' ),
		'threads'    => array( 'Threads', 'Th', '#000000' ),
		'tiktok'     => array( 'Tiktok', 'Tt', '#010101' ),
		'tumblr'     => array( 'Tumblr', 't', '#35465c' ),
		'twitter'    => array( 'X', 'X', '#000000' ),
		'twitch'     => array( 'Twitch', 'Tw', '#9146ff' ),
		'vimeo'      => array( 'Vimeo', 'V', '#1ab7ea' ),
		'vk'         => array( 'VK', 'vk', '#45668e' ),
		'wechat'     => array( 'WeChat', 'Wc', '#7bb32e' ),
		'whatsapp'   => array( 'WhatsApp', 'Wa', '#25d366' ),
		'xing'       => array( 'Xing', 'Xi', '#026466' ),
		'yahoo'      => array( 'Yahoo', 'Y!', '#410093' ),
		'yelp'       => array( 'Yelp', 'Ye', '#af0606' ),
		'youtube'    => array( 'Youtube', 'Yt', '#ff0000' ),
		'email'      => array( 'Email Address', '@', '#000000' ),
		'phone'      => array( 'Phone', 'Ph', '#000000' ),
		'custom'     => array( 'Custom', '', '' ),
		// Kept so links saved before patch 276 are not lost (not in Avada's list).
		'behance'    => array( 'Behance', 'Be', '#1769ff' ),
		'medium'     => array( 'Medium', 'M', '#000000' ),
	);

	/** @var array<string,array{0:string,1:string}> Social Sharing networks (Avada's list and order) => label, badge. */
	public const SHARE = array(
		'facebook'  => array( 'Facebook', 'f' ),
		'twitter'   => array( 'X', 'X' ),
		'bluesky'   => array( 'Bluesky', 'Bs' ),
		'reddit'    => array( 'Reddit', 'R' ),
		'linkedin'  => array( 'LinkedIn', 'in' ),
		'mastodon'  => array( 'Mastodon', 'Ma' ),
		'whatsapp'  => array( 'WhatsApp', 'Wa' ),
		'telegram'  => array( 'Telegram', 'Tg' ),
		'threads'   => array( 'Threads', 'Th' ),
		'tumblr'    => array( 'Tumblr', 't' ),
		'pinterest' => array( 'Pinterest', 'P' ),
		'vk'        => array( 'VK', 'vk' ),
		'xing'      => array( 'Xing', 'Xi' ),
		'email'     => array( 'Email', '@' ),
		'copy_link' => array( 'Copy Link', '&#10697;' ),
	);

	/** Location => field prefix map. @var array<string,array<string,string>> */
	public const LOC = array(
		'hdr'   => array( 'boxed' => 'hdr_boxed', 'type' => 'hdr_color_type', 'tip' => 'hdr_tip' ),
		'ftr'   => array( 'boxed' => 'ftr_boxed', 'type' => 'ftr_color_type', 'tip' => 'ftr_tip' ),
		'share' => array( 'boxed' => 'share_boxed', 'type' => 'share_color_type', 'tip' => 'share_tip' ),
	);

	/** @return array<string,string> Network => label for the Social Network select. */
	public static function network_choices(): array {
		$out = array();

		foreach ( self::NETWORKS as $id => $net ) {
			$out[ $id ] = $net[0];
		}

		return $out;
	}

	/** @return array<string,string> Network => label for the Social Sharing multi-select. */
	public static function share_choices(): array {
		$out = array();

		foreach ( self::SHARE as $id => $net ) {
			$out[ $id ] = $net[0];
		}

		return $out;
	}

	/**
	 * Clean the Social Media Icons repeater JSON.
	 *
	 * @param mixed $raw JSON string or list.
	 */
	public static function clean_icons( $raw ): string {
		$rows = is_array( $raw ) ? $raw : json_decode( (string) $raw, true );
		$out  = array();

		foreach ( is_array( $rows ) ? $rows : array() as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}

			$icon = isset( $row['icon'] ) ? sanitize_key( (string) $row['icon'] ) : '';
			$icon = 'x' === $icon ? 'twitter' : $icon;

			if ( ! isset( self::NETWORKS[ $icon ] ) ) {
				continue;
			}

			$url = isset( $row['url'] ) ? trim( (string) $row['url'] ) : '';
			$url = in_array( $icon, array( 'email', 'phone' ), true ) ? sanitize_text_field( $url ) : esc_url_raw( $url );

			$out[] = array(
				'icon'  => $icon,
				'url'   => $url,
				'title' => isset( $row['title'] ) ? sanitize_text_field( (string) $row['title'] ) : '',
				'image' => isset( $row['image'] ) ? esc_url_raw( (string) $row['image'] ) : '',
			);
		}

		return (string) wp_json_encode( $out );
	}

	/**
	 * @param array<string,mixed> $v Social values.
	 * @return array<int,array<string,string>>
	 */
	public static function icons( array $v ): array {
		$v    = \WeeCore\Options\Parity\Legacy::social( $v );
		$rows = json_decode( isset( $v['icons'] ) ? (string) $v['icons'] : '[]', true );

		return is_array( $rows ) ? $rows : array();
	}

	/**
	 * List classes for one location.
	 *
	 * @param array<string,mixed> $v   Social values.
	 * @param string              $loc hdr, ftr or share.
	 */
	public static function classes( array $v, string $loc ): string {
		$keys  = isset( self::LOC[ $loc ] ) ? self::LOC[ $loc ] : self::LOC['hdr'];
		$tip   = isset( $v[ $keys['tip'] ] ) ? (string) $v[ $keys['tip'] ] : 'none';
		$tip   = in_array( $tip, array( 'top', 'right', 'bottom', 'left' ), true ) ? $tip : 'none';
		$boxed = isset( $v[ $keys['boxed'] ] ) && '1' === (string) $v[ $keys['boxed'] ];
		$brand = isset( $v[ $keys['type'] ] ) && 'brand' === (string) $v[ $keys['type'] ];

		return 'weelloow-social weelloow-social--' . $loc . ( $boxed ? ' is-boxed' : ' is-plain' ) . ( $brand ? ' is-brand' : '' ) . ( 'none' === $tip ? '' : ' weelloow-social--tip-' . $tip );
	}

	/**
	 * Icon list.
	 *
	 * @param array<string,mixed> $v   Social section values.
	 * @param string              $loc hdr (header, shortcode), ftr (footer).
	 */
	public static function html( array $v, string $loc = 'hdr' ): string {
		$v     = \WeeCore\Options\Parity\Legacy::social( $v );
		$items = '';
		$x     = \WeeCore\Options\Parity\Extras::v();
		$blank = '1' === (string) ( $x['new_tab'] ?? ( $v['new_tab'] ?? '1' ) );
		$nofol = '1' === (string) ( $x['nofollow'] ?? ( $v['nofollow'] ?? '0' ) );

		foreach ( self::icons( $v ) as $row ) {
			$icon = isset( $row['icon'] ) ? (string) $row['icon'] : '';
			$url  = isset( $row['url'] ) ? trim( (string) $row['url'] ) : '';

			if ( ! isset( self::NETWORKS[ $icon ] ) || '' === $url ) {
				continue;
			}

			$net   = self::NETWORKS[ $icon ];
			$label = 'custom' === $icon && '' !== (string) $row['title'] ? (string) $row['title'] : $net[0];
			$rel   = array();
			$attr  = '';

			if ( 'email' === $icon ) {
				$mail = 0 === strpos( $url, 'mailto:' ) ? substr( $url, 7 ) : $url;

				if ( ! is_email( $mail ) ) {
					continue;
				}

				$href = 'mailto:' . antispambot( $mail );
			} elseif ( 'phone' === $icon ) {
				$href = 'tel:' . preg_replace( '/[^0-9+]/', '', $url );
			} else {
				$href = esc_url( $url );

				if ( '' === $href ) {
					continue;
				}

				if ( $blank ) {
					$attr .= ' target="_blank"';
					$rel[] = 'noopener noreferrer';
				}

				if ( $nofol ) {
					$rel[] = 'nofollow';
				}
			}

			$attr  .= array() === $rel ? '' : ' rel="' . esc_attr( implode( ' ', $rel ) ) . '"';
			$img    = 'custom' === $icon && '' !== (string) $row['image'] ? '<img src="' . esc_url( (string) $row['image'] ) . '" alt="" width="16" height="16">' : '';
			$badge  = '' !== $img ? $img : esc_html( '' !== $net[1] ? $net[1] : mb_strtoupper( mb_substr( $label, 0, 2 ) ) );
			$style  = '' !== $net[2] ? ' style="--ws-brand:' . esc_attr( $net[2] ) . '"' : '';
			$items .= '<li><a class="weelloow-social__link weelloow-social__link--' . esc_attr( $icon ) . '" href="' . $href . '" aria-label="' . esc_attr( $label ) . '"' . $style . $attr . '>' . $badge . '</a></li>';
		}

		return '' === $items ? '' : '<ul class="' . esc_attr( self::classes( $v, in_array( $loc, array( 'hdr', 'ftr' ), true ) ? $loc : 'hdr' ) ) . '">' . $items . '</ul>';
	}

	/**
	 * Social Sharing box.
	 *
	 * @param array<string,mixed> $v Social section values.
	 */
	public static function share_html( array $v, string $url, string $title ): string {
		$v     = \WeeCore\Options\Parity\Legacy::social( $v );
		$u     = rawurlencode( $url );
		$t     = rawurlencode( $title );
		$links = array(
			'facebook'  => 'https://www.facebook.com/sharer/sharer.php?u=' . $u,
			'twitter'   => 'https://x.com/intent/post?url=' . $u . '&text=' . $t,
			'bluesky'   => 'https://bsky.app/intent/compose?text=' . $t . '%20' . $u,
			'reddit'    => 'https://www.reddit.com/submit?url=' . $u . '&title=' . $t,
			'linkedin'  => 'https://www.linkedin.com/sharing/share-offsite/?url=' . $u,
			'mastodon'  => 'https://mastodonshare.com/?text=' . $t . '&url=' . $u,
			'whatsapp'  => 'https://api.whatsapp.com/send?text=' . $t . '%20' . $u,
			'telegram'  => 'https://t.me/share/url?url=' . $u . '&text=' . $t,
			'threads'   => 'https://www.threads.net/intent/post?text=' . $t . '%20' . $u,
			'tumblr'    => 'https://www.tumblr.com/share/link?url=' . $u . '&name=' . $t,
			'pinterest' => 'https://pinterest.com/pin/create/button/?url=' . $u . '&description=' . $t,
			'vk'        => 'https://vk.com/share.php?url=' . $u . '&title=' . $t,
			'xing'      => 'https://www.xing.com/spi/shares/new?url=' . $u,
			'email'     => 'mailto:?subject=' . $t . '&body=' . $u,
			'copy_link' => $url,
		);
		$brand = array(
			'facebook' => '#3b5998', 'twitter' => '#000000', 'bluesky' => '#1185fe', 'reddit' => '#ff4500', 'linkedin' => '#0077b5', 'mastodon' => '#6364ff', 'whatsapp' => '#25d366',
			'telegram' => '#0088cc', 'threads' => '#000000', 'tumblr' => '#35465c', 'pinterest' => '#bd081c', 'vk' => '#45668e', 'xing' => '#026466', 'email' => '#000000', 'copy_link' => '#000000',
		);
		$pick  = array_filter( explode( ',', isset( $v['share_networks'] ) ? (string) $v['share_networks'] : '' ), 'strlen' );
		$items = '';

		foreach ( $pick as $id ) {
			if ( ! isset( $links[ $id ], self::SHARE[ $id ] ) ) {
				continue;
			}

			$label  = self::SHARE[ $id ][0];
			$attr   = 'copy_link' === $id ? ' data-weelloow-copy="' . esc_attr( $url ) . '"' : ( 'email' === $id ? '' : ' target="_blank" rel="noopener noreferrer"' );
			$items .= '<li><a class="weelloow-social__link weelloow-social__link--' . esc_attr( $id ) . '" href="' . esc_url( $links[ $id ], array( 'http', 'https', 'mailto' ) ) . '" aria-label="' . esc_attr( $label ) . '" style="--ws-brand:' . esc_attr( $brand[ $id ] ) . '"' . $attr . '>' . wp_kses( self::SHARE[ $id ][1], array() ) . '</a></li>';
		}

		$tag = isset( $v['share_title'] ) ? trim( (string) $v['share_title'] ) : '';

		return '<div class="weelloow-share">' . ( '' === $tag ? '' : '<h2 class="weelloow-share__tagline">' . esc_html( $tag ) . '</h2>' ) . ( '' === $items ? '' : '<ul class="' . esc_attr( self::classes( $v, 'share' ) ) . '">' . $items . '</ul>' ) . '</div>';
	}
}
