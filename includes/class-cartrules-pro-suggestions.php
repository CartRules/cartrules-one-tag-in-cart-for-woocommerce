<?php
/**
 * PRO suggestions shared by every CartRules plugin.
 *
 * Shown only inside the plugin's own CartRules settings section and as a
 * "PRO version" link on the Plugins screen. Never as an admin notice. One
 * checkbox ("Hide PRO suggestions") turns them off in every CartRules plugin.
 *
 * Bundled by each CartRules plugin; the first copy loaded wins.
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'CartRules_Pro_Suggestions' ) ) {

	class CartRules_Pro_Suggestions {

		/**
		 * Option shared by every CartRules plugin.
		 */
		const OPTION = 'cartrules_hide_pro_suggestions';

		/**
		 * PRO product page.
		 */
		const PRO_URL = 'https://cartrules.com/product/cartrules-one-in-cart-pro/';

		/**
		 * Hook the locked-row field type and the Plugins screen link.
		 *
		 * @param string $module      Module key, for example 'ocic'.
		 * @param string $plugin_file Main plugin file (__FILE__ of the plugin).
		 */
		public static function init( $module, $plugin_file ) {
			if ( ! has_action( 'woocommerce_admin_field_cartrules_pro_locked', array( __CLASS__, 'render_locked' ) ) ) {
				add_action( 'woocommerce_admin_field_cartrules_pro_locked', array( __CLASS__, 'render_locked' ) );
			}

			$basename = plugin_basename( $plugin_file );

			add_filter(
				'plugin_row_meta',
				function ( $links, $file ) use ( $basename, $module ) {
					if ( $basename !== $file || ! CartRules_Pro_Suggestions::show() ) {
						return $links;
					}

					$links[] = sprintf(
						'<a href="%s" target="_blank" rel="noopener noreferrer">%s</a>',
						esc_url( CartRules_Pro_Suggestions::url( 'plugins-screen', $module ) ),
						esc_html__( 'PRO version', 'cartrules-one-tag-in-cart-for-woocommerce' )
					);

					return $links;
				},
				10,
				2
			);
		}

		/**
		 * Whether suggestions show.
		 *
		 * @return bool
		 */
		public static function show() {
			/**
			 * Filters whether CartRules PRO suggestions show.
			 *
			 * @param bool $show False once "Hide PRO suggestions" is ticked.
			 */
			return (bool) apply_filters( 'cartrules_show_pro_suggestions', 'yes' !== get_option( self::OPTION, 'no' ) );
		}

		/**
		 * PRO link tagged with the plugin and the placement.
		 *
		 * @param string $placement Where the link sits.
		 * @param string $module    Module key.
		 * @return string
		 */
		public static function url( $placement, $module ) {
			$url = add_query_arg(
				array(
					'utm_source'   => 'cartrules-' . sanitize_key( $module ),
					'utm_medium'   => 'plugin',
					'utm_campaign' => 'pro',
					'utm_content'  => sanitize_key( $placement ),
				),
				self::PRO_URL
			);

			/**
			 * Filters a PRO link.
			 *
			 * @param string $url       Link.
			 * @param string $placement Placement key.
			 * @param string $module    Module key.
			 */
			return (string) apply_filters( 'cartrules_pro_url', $url, $placement, $module );
		}

		/**
		 * Settings fields to append to a module's section: the locked PRO rows
		 * (while suggestions show) and the hide checkbox (always, so it can be
		 * unticked again).
		 *
		 * @param string $module Module key.
		 * @param array  $items  Locked rows: each array( 'title' => ..., 'text' => ... ).
		 * @return array
		 */
		public static function fields( $module, $items ) {
			/**
			 * Filters the locked PRO rows of one module.
			 *
			 * @param array  $items  Rows with 'title' and 'text'.
			 * @param string $module Module key.
			 */
			$items  = (array) apply_filters( 'cartrules_pro_suggestions', $items, $module );
			$fields = array();

			if ( self::show() && $items ) {
				$fields[] = array(
					'title' => __( 'More with CartRules PRO', 'cartrules-one-tag-in-cart-for-woocommerce' ),
					'type'  => 'title',
					'desc'  => sprintf(
						/* translators: %s: link to the CartRules One in Cart PRO page. */
						esc_html__( 'These options come with %s.', 'cartrules-one-tag-in-cart-for-woocommerce' ),
						'<a href="' . esc_url( self::url( 'settings', $module ) ) . '" target="_blank" rel="noopener noreferrer">CartRules One in Cart PRO</a>'
					),
					'id'    => 'cartrules_' . $module . '_pro_title',
				);

				foreach ( $items as $item ) {
					$fields[] = array(
						'type'  => 'cartrules_pro_locked',
						'title' => $item['title'],
						'desc'  => $item['text'],
					);
				}

				$fields[] = array(
					'type' => 'sectionend',
					'id'   => 'cartrules_' . $module . '_pro_end',
				);
			}

			$fields[] = array(
				'title' => '',
				'type'  => 'title',
				'id'    => 'cartrules_' . $module . '_pro_toggle_title',
			);
			$fields[] = array(
				'title'   => __( 'PRO suggestions', 'cartrules-one-tag-in-cart-for-woocommerce' ),
				'desc'    => __( 'Hide PRO suggestions in all CartRules plugins', 'cartrules-one-tag-in-cart-for-woocommerce' ),
				'id'      => self::OPTION,
				'default' => 'no',
				'type'    => 'checkbox',
			);
			$fields[] = array(
				'type' => 'sectionend',
				'id'   => 'cartrules_' . $module . '_pro_toggle_end',
			);

			return $fields;
		}

		/**
		 * A grayed-out, disabled settings row with a PRO badge.
		 *
		 * @param array $field Field.
		 */
		public static function render_locked( $field ) {
			static $styled = false;

			if ( ! $styled ) {
				$styled = true;
				echo '<style>.cartrules-pro-locked th,.cartrules-pro-locked td{color:#646970}.cartrules-pro-badge{display:inline-block;margin-left:6px;padding:0 5px;border:1px solid #c3c4c7;border-radius:3px;font-size:10px;font-weight:600;line-height:16px;color:#50575e;vertical-align:middle}.cartrules-pro-locked .dashicons{font-size:14px;width:14px;height:14px;vertical-align:-2px}</style>';
			}

			printf(
				'<tr valign="top" class="cartrules-pro-locked"><th scope="row" class="titledesc">%1$s<span class="cartrules-pro-badge"><span class="dashicons dashicons-lock" aria-hidden="true"></span> PRO</span></th><td class="forminp"><fieldset disabled><label><input type="checkbox" disabled /> %2$s</label></fieldset></td></tr>',
				esc_html( $field['title'] ),
				esc_html( $field['desc'] )
			);
		}
	}
}
