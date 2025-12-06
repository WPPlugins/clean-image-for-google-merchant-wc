<?php
/**
 * Plugin Name: Clean Image for Google Merchant (WC)
 * Plugin URI: https://www.e-service-online.com/
 * Description: Adds a dedicated clean image field to WooCommerce products, designed for Google Merchant Center feeds and other product data feeds.
 * Version: 1.2.1
 * Author: Davide Puzzo
 * Author URI: https://www.e-service-online.com
 * Text Domain: clean-image-for-google-merchant-wc
 * Domain Path: /languages
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * Requires at least: 5.0
 * Requires PHP: 7.2
 * Requires Plugins: woocommerce
 * WC requires at least: 5.0
 * WC tested up to: 9.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Check if WooCommerce is active.
 *
 * @return bool
 */
function cigmwc_is_wc_active() {
    return class_exists( 'WooCommerce' ) || defined( 'WC_VERSION' );
}

/**
 * Admin notice if WooCommerce is not active.
 */
function cigmwc_admin_notice_woocommerce_required() {
    if ( cigmwc_is_wc_active() ) {
        return;
    }

    if ( ! current_user_can( 'activate_plugins' ) ) {
        return;
    }

    echo '<div class="notice notice-error"><p>';
    echo esc_html__(
        'Clean Image for Google Merchant (WC) requires WooCommerce to be installed and active.',
        'clean-image-for-google-merchant-wc'
    );
    echo '</p></div>';
}
add_action( 'admin_notices', 'cigmwc_admin_notice_woocommerce_required' );

/**
 * Main plugin class.
 */
if ( ! class_exists( 'CIGMWC_GM_Image_Field' ) && cigmwc_is_wc_active() ) {

    class CIGMWC_GM_Image_Field {

        const META_ID = '_gm_image_id';
        const META_URL = '_gm_image_url';
        const NONCE   = 'gm_image_nonce';

        public function __construct() {

            if ( is_admin() ) {
                add_action( 'add_meta_boxes', array( $this, 'add_metabox' ) );
                add_action( 'admin_enqueue_scripts', array( $this, 'enqueue' ) );

                add_action( 'woocommerce_process_product_meta', array( $this, 'save_wc' ), 10, 1 );
                add_action( 'save_post_product', array( $this, 'save_wp' ), 10, 2 );

                add_filter(
                    'woocommerce_product_export_product_default_columns',
                    array( $this, 'export_add_column' )
                );
                add_filter(
                    'woocommerce_product_export_product_column_cigmwc_clean_image',
                    array( $this, 'export_column_content' ),
                    10,
                    2
                );
            }

            add_action( 'init', array( $this, 'register_meta_for_rest' ) );
        }

        public function add_metabox() {
            add_meta_box(
                'cigmwc-gm-image-field',
                esc_html__( 'Google Merchant – Clean Image', 'clean-image-for-google-merchant-wc' ),
                array( $this, 'metabox_html' ),
                'product',
                'side',
                'default'
            );
        }

        public function metabox_html( $post ) {

            $meta_id_key  = apply_filters( 'cigmwc_meta_id_key', self::META_ID );
            $meta_url_key = apply_filters( 'cigmwc_meta_url_key', self::META_URL );

            $img_id  = (int) get_post_meta( $post->ID, $meta_id_key, true );
            $img_url = get_post_meta( $post->ID, $meta_url_key, true );

            wp_nonce_field( self::NONCE, self::NONCE );
            ?>
            <div id="cigmwc-gm-image-field">
                <p class="cigmwc-thumb">
                    <?php
                    if ( $img_id ) {
                        echo wp_get_attachment_image( $img_id, array( 120, 120 ) );
                    }
                    ?>
                </p>

                <input type="hidden" id="cigmwc_image_id" name="cigmwc_image_id" value="<?php echo esc_attr( $img_id ); ?>" />

                <p>
                    <label for="cigmwc_image_url">
                        <?php esc_html_e( 'Clean image URL for Google Merchant', 'clean-image-for-google-merchant-wc' ); ?>
                    </label>
                    <input type="text"
                           class="widefat"
                           id="cigmwc_image_url"
                           name="cigmwc_image_url"
                           value="<?php echo esc_attr( $img_url ); ?>"
                           placeholder="<?php esc_attr_e( 'Leave empty to use the product featured image as fallback.', 'clean-image-for-google-merchant-wc' ); ?>" />
                </p>

                <p>
                    <button type="button" class="button" id="cigmwc_image_select">
                        <?php esc_html_e( 'Select / Upload clean image', 'clean-image-for-google-merchant-wc' ); ?>
                    </button>
                    <button type="button" class="button" id="cigmwc_image_remove">
                        <?php esc_html_e( 'Remove image', 'clean-image-for-google-merchant-wc' ); ?>
                    </button>
                </p>

                <p class="description">
                    <?php esc_html_e(
                        'Use this image as a clean product picture for Google Shopping and other feeds, without logos or promotional text.',
                        'clean-image-for-google-merchant-wc'
                    ); ?>
                </p>
            </div>
            <?php
        }

        /**
         * Enqueue admin script and styles.
         *
         * @param string $hook
         */
        public function enqueue( $hook ) {

            if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
                return;
            }

            $screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
            if ( ! $screen || 'product' !== $screen->id ) {
                return;
            }

            wp_enqueue_media();

            $version = '1.2.1';

            wp_enqueue_script(
                'cigmwc-admin',
                plugins_url( 'assets/admin.js', __FILE__ ),
                array( 'jquery', 'media-editor' ),
                $version,
                true
            );

            wp_enqueue_style(
                'cigmwc-admin',
                plugins_url( 'assets/admin.css', __FILE__ ),
                array(),
                $version
            );
        }

        public function save_wc( $post_id ) {
            $this->do_save( $post_id );
        }

        public function save_wp( $post_id, $post ) {

            if ( 'product' !== $post->post_type ) {
                return;
            }

            $this->do_save( $post_id );
        }

        protected function do_save( $post_id ) {

            if ( ! isset( $_POST[ self::NONCE ] ) ) {
                return;
            }

            $nonce = sanitize_text_field( wp_unslash( $_POST[ self::NONCE ] ) );
            if ( ! wp_verify_nonce( $nonce, self::NONCE ) ) {
                return;
            }

            if ( ! current_user_can( 'edit_post', $post_id ) ) {
                return;
            }

            $meta_id_key  = apply_filters( 'cigmwc_meta_id_key', self::META_ID );
            $meta_url_key = apply_filters( 'cigmwc_meta_url_key', self::META_URL );

            $img_id  = isset( $_POST['cigmwc_image_id'] ) ? intval( $_POST['cigmwc_image_id'] ) : 0;
            $img_url = isset( $_POST['cigmwc_image_url'] ) ? esc_url_raw( wp_unslash( $_POST['cigmwc_image_url'] ) ) : '';

            if ( $img_id ) {
                $derived_url = wp_get_attachment_url( $img_id );
                if ( $derived_url ) {
                    $img_url = $derived_url;
                }
            }

            $enable_fallback = apply_filters( 'cigmwc_enable_featured_fallback', true, $post_id );
            if ( $enable_fallback && empty( $img_url ) ) {
                $thumb_id = get_post_thumbnail_id( $post_id );
                if ( $thumb_id ) {
                    $thumb_url = wp_get_attachment_url( $thumb_id );
                    if ( $thumb_url ) {
                        $img_id  = $thumb_id;
                        $img_url = $thumb_url;
                    }
                }
            }

            $img_url = apply_filters( 'cigmwc_final_url', $img_url, $post_id, $img_id );

            if ( $img_id ) {
                update_post_meta( $post_id, $meta_id_key, $img_id );
            } else {
                delete_post_meta( $post_id, $meta_id_key );
            }

            if ( $img_url ) {
                update_post_meta( $post_id, $meta_url_key, $img_url );
            } else {
                delete_post_meta( $post_id, $meta_url_key );
            }

            do_action( 'cigmwc_after_save', $post_id, $img_id, $img_url );
        }

        public function register_meta_for_rest() {

            $meta_id_key  = apply_filters( 'cigmwc_meta_id_key', self::META_ID );
            $meta_url_key = apply_filters( 'cigmwc_meta_url_key', self::META_URL );

            $auth_callback = function() {
                return apply_filters(
                    'cigmwc_rest_can_read',
                    current_user_can( 'edit_posts' )
                );
            };

            register_post_meta(
                'product',
                $meta_url_key,
                array(
                    'type'              => 'string',
                    'single'            => true,
                    'show_in_rest'      => true,
                    'sanitize_callback' => 'esc_url_raw',
                    'auth_callback'     => $auth_callback,
                )
            );

            register_post_meta(
                'product',
                $meta_id_key,
                array(
                    'type'         => 'integer',
                    'single'       => true,
                    'show_in_rest' => true,
                    'auth_callback'=> $auth_callback,
                )
            );
        }

        public function export_add_column( $columns ) {
            $columns['cigmwc_clean_image'] = __( 'Clean image URL (Google Merchant)', 'clean-image-for-google-merchant-wc' );
            return $columns;
        }

        public function export_column_content( $value, $product ) {

            $meta_url_key = apply_filters( 'cigmwc_meta_url_key', self::META_URL );
            $post_id      = $product instanceof WC_Product ? $product->get_id() : 0;

            if ( ! $post_id ) {
                return '';
            }

            $url = get_post_meta( $post_id, $meta_url_key, true );
            return $url ? $url : '';
        }
    }

    new CIGMWC_GM_Image_Field();
}
