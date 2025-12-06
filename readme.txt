=== Clean Image for Google Merchant (WC) ===
Contributors: merchantpure, davidepuzzo
Tags: woocommerce, google merchant, google shopping, product image, feed
Requires at least: 5.0
Tested up to: 6.9
Requires PHP: 7.2
Stable tag: 1.2.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A small but powerful plugin that adds a dedicated clean image field to WooCommerce products, designed for Google Merchant Center feeds.

== Description ==

Clean Image for Google Merchant (WC) lets you assign a dedicated, policy-compliant product image that is used only for Google Merchant Center and other feeds.

This is ideal when:
* Your storefront uses promotional images with badges, logos or text.
* Google Merchant requires a clean, neutral image without overlays.

The plugin adds a metabox inside the product edit screen with:
* A clean image selector (using the WordPress Media Library).
* A hidden attachment ID field.
* A clean image URL field.
* A simple fallback to the product featured image if no clean image is set.

It also adds a "Clean image URL (Google Merchant)" column to WooCommerce's CSV product export and registers the meta in the REST API, making it easy to integrate with any feed plugin or custom integration.

== Installation ==

1. Upload the plugin ZIP file via Plugins → Add New → Upload Plugin.
2. Click Install Now, then Activate.
3. Ensure WooCommerce is installed and activated.
4. Edit any product and look for the Google Merchant – Clean Image metabox in the sidebar.
5. Select or upload a clean product image (without text or logos) and save the product.

== Changelog ==

= 1.2.1 =
* Improved JS/CSS loading using wp_enqueue_script() and wp_enqueue_style().
* Added "Requires Plugins: woocommerce" header for dependency declaration.

= 1.2.0 =
* Initial public release.
