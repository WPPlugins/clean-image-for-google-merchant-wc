<?php
/**
 * Plugin Name: Clean Image for Google Merchant (WC)
 * Plugin URI: https://www.e-service-online.com/
 * Description: Adds a dedicated clean image field to WooCommerce products, designed for Google Merchant Center feeds with an automatic featured image fallback.
 * Author: Davide Puzzo
 * Author URI: https://www.e-service-online.com
 * Version: 1.2.2
 * Text Domain: clean-image-for-google-merchant-wc
 * Domain Path: /languages
 * Requires at least: 5.0
 * Tested up to: 6.9
 * Requires PHP: 7.2
 * Requires Plugins: woocommerce
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class WC_GM_Image_Field_112_Fallback {
    const META_ID  = '_gm_image_id';
    const META_URL = '_gm_image_url';
    const NONCE    = 'gm_image_nonce';

    public function __construct() {
        // UI admin
        if ( is_admin() ) {
            add_action('add_meta_boxes', [ $this, 'add_metabox' ]);
            add_action('admin_enqueue_scripts', [ $this, 'enqueue' ]);
            // Salvataggi
            add_action('woocommerce_process_product_meta', [ $this, 'save_wc' ], 10, 1);
            add_action('save_post_product', [ $this, 'save_wp' ], 10, 2);
        }
        // REST
        add_action('init', [ $this, 'register_meta_for_rest' ]);
    }

    public function register_meta_for_rest() {
        register_post_meta( 'product', self::META_URL, array(
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'esc_url_raw',
            'auth_callback'     => function() { return current_user_can('edit_posts'); },
        ) );
        register_post_meta( 'product', self::META_ID, array(
            'type'              => 'integer',
            'single'            => true,
            'show_in_rest'      => true,
            'auth_callback'     => function() { return current_user_can('edit_posts'); },
        ) );
    }

    public function enqueue($hook) {
        if ( $hook !== 'post.php' && $hook !== 'post-new.php' ) return;
        if ( function_exists('get_current_screen') ) {
            $screen = get_current_screen();
            if ( empty($screen) || $screen->id !== 'product' ) return;
        }
        wp_enqueue_media();
        wp_register_script('clean-image-for-google-merchant-wc-inline', '', [], false, true);
        wp_enqueue_script('clean-image-for-google-merchant-wc-inline');
        wp_add_inline_script('clean-image-for-google-merchant-wc-inline', $this->inline_js());
        wp_register_style('clean-image-for-google-merchant-wc-inline-style', '');
        wp_enqueue_style('clean-image-for-google-merchant-wc-inline-style');
        wp_add_inline_style('clean-image-for-google-merchant-wc-inline-style', $this->inline_css());
    }

    public function add_metabox() {
        add_meta_box(
            'wc_gm_image',
            __('Google Merchant – Clean Image', 'clean-image-for-google-merchant-wc'),
            [ $this, 'metabox_html' ],
            'product',
            'side',
            'default'
        );
    }

    public function metabox_html($post) {
        $img_id  = get_post_meta($post->ID, self::META_ID, true);
        $img_url = get_post_meta($post->ID, self::META_URL, true);
        wp_nonce_field(self::NONCE, self::NONCE);
        ?>
        <div id="gm-image-field">
            <div class="gm-thumb">
                <?php if ( $img_id ) : echo wp_get_attachment_image( $img_id, array(120,120) ); endif; ?>
            </div>
            <input type="hidden" id="gm_image_id" name="gm_image_id" value="<?php echo esc_attr($img_id); ?>" />
            <input type="url" class="widefat" id="gm_image_url" name="gm_image_url" value="<?php echo esc_attr($img_url); ?>" placeholder="<?php esc_attr_e('Image URL (automatically filled)', 'clean-image-for-google-merchant-wc'); ?>" />
            <p>
                <button type="button" class="button" id="gm_image_select"><?php esc_html_e('Select / Upload image', 'clean-image-for-google-merchant-wc'); ?></button>
                <button type="button" class="button" id="gm_image_remove"><?php esc_html_e('Remove', 'clean-image-for-google-merchant-wc'); ?></button>
            </p>
            <small><?php esc_html_e('WP All Export: export the meta key "_gm_image_url" as image_link.', 'clean-image-for-google-merchant-wc'); ?></small>
        </div>
        <?php
    }

    public function save_wc($post_id) { $this->do_save($post_id); }
    public function save_wp($post_id, $post) { if ( $post->post_type === 'product' ) $this->do_save($post_id); }

    private function do_save($post_id) {
        if ( ! isset($_POST[self::NONCE]) || ! wp_verify_nonce($_POST[self::NONCE], self::NONCE) ) return;
        if ( ! current_user_can('edit_post', $post_id) ) return;

        $img_id  = isset($_POST['gm_image_id'])  ? intval($_POST['gm_image_id']) : 0;
        $img_url = isset($_POST['gm_image_url']) ? esc_url_raw($_POST['gm_image_url']) : '';

        // Se è stato scelto un ID, deriviamo l'URL
        if ( $img_id ) {
            $derived_url = wp_get_attachment_url( $img_id );
            if ( $derived_url ) $img_url = $derived_url;
        }

        // FALLBACK: se URL ancora vuoto, usa Featured Image (full)
        if ( empty($img_url) ) {
            $thumb_id = get_post_thumbnail_id( $post_id );
            if ( $thumb_id ) {
                $fallback_url = wp_get_attachment_image_url( $thumb_id, 'full' );
                if ( $fallback_url ) {
                    $img_id  = $thumb_id;
                    $img_url = $fallback_url;
                }
            }
        }

        // Salva / pulisci meta
        if ( $img_id ) update_post_meta($post_id, self::META_ID, $img_id);
        else delete_post_meta($post_id, self::META_ID);

        if ( $img_url ) update_post_meta($post_id, self::META_URL, $img_url);
        else delete_post_meta($post_id, self::META_URL);
    }

    private function inline_js() {
        return <<<JS
jQuery(function($){
  var frame;
  $(document).on('click', '#gm_image_select', function(e){
    e.preventDefault();
    if (frame) { frame.open(); return; }
    frame = wp.media({
      title: 'Seleziona immagine Google Merchant',
      button: { text: 'Usa questa immagine' },
      multiple: false
    });
    frame.on('select', function(){
      var attachment = frame.state().get('selection').first().toJSON();
      $('#gm_image_id').val(attachment.id);
      $('#gm_image_url').val(attachment.url);
      var thumb = (attachment.sizes && attachment.sizes.thumbnail) ? attachment.sizes.thumbnail.url : attachment.url;
      $('#gm-image-field .gm-thumb').html('<img src="'+thumb+'" style="max-width:120px;height:auto;border-radius:6px;" />');
    });
    frame.open();
  });

  $(document).on('click', '#gm_image_remove', function(e){
    e.preventDefault();
    $('#gm_image_id').val('');
    $('#gm_image_url').val('');
    $('#gm-image-field .gm-thumb').empty();
  });
});
JS;
    }

    private function inline_css() {
        return <<<CSS
#gm-image-field .gm-thumb{margin-bottom:8px;min-height:10px}
CSS;
    }
}

new WC_GM_Image_Field_112_Fallback();
