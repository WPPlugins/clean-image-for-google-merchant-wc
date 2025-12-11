=== Clean Image for Google Merchant (WC) ===
Contributors: merchantpure
Tags: woocommerce, google merchant, google shopping, product image, feed
Requires at least: 5.0
Tested up to: 6.9
Requires PHP: 7.2
Stable tag: 1.2.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds a dedicated, policy-compliant product image field to WooCommerce products, designed for Google Merchant Center feeds and other feeds.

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

The image URL is also registered in the REST API as post meta "_gm_image_url", making it easy to integrate with any feed plugin (for example mapping it as image_link).

== Installation ==

1. Upload the plugin ZIP file via Plugins → Add New → Upload Plugin.
2. Click Install Now, then Activate.
3. Ensure WooCommerce is installed and activated.
4. Edit any product and look for the "Google Merchant – Clean Image" metabox in the sidebar.
5. Select or upload a clean product image (without text or logos) and save the product.

== Screenshots ==

1. The “Google Merchant – Clean Image” meta box inside the product edit page, showing the automatically filled URL field and buttons to upload or remove the clean product image.
2. The “Screen Settings” panel in the WooCommerce product edit screen, where the “Google Merchant – Clean Image” meta box can be enabled or disabled.

== Frequently Asked Questions ==
= What is a "clean" image for Google Merchant? =
A clean image is a product picture without logos, watermarks, discount badges, promotional text or any overlays that violate Google Merchant Center image policies.

= Why should I use WooCommerce Google Merchant Clean Image? =
Because many stores want promotional images on their website, but Google Merchant requires neutral and compliant images. This plugin lets you keep both: promotional images on your storefront and clean images for Google Merchant Center feeds.

= Does the plugin modify or overwrite my original product images? =
No. The plugin does not edit, crop or clean your images. It only stores an additional reference (ID + URL) to a separate "clean" image you choose or upload.

= What happens if I do not set a clean image for a product? =
If you do not set a clean image manually, the plugin falls back to the product featured image. You should still provide a true clean image to be fully compliant.

= Which meta keys are used by the base plugin? =
Base plugin meta keys:
- _gm_image_id
- _gm_image_url

= Is the plugin compatible with WP All Export / WP All Import? =
Yes. The clean image URL is stored as post meta and can be exported or imported using WP All Export/WP All Import.

= Does it work with CTX Feed, Product Feed PRO and other feed managers? =
Yes. Any feed manager that supports custom meta fields can use the "_gm_image_url" field.

= Can I bulk-edit clean images? =
Yes, using WP All Import, WP All Export, or custom scripts that update the meta keys.

= Does the plugin affect the frontend of my store? =
No. It only affects admin data and feed/export information, not the product display.

= What does the PRO version add? =
WooCommerce Clean Image PRO adds dedicated clean image fields for:
- Meta / Facebook & Instagram Shops
- Pinterest Catalog
- TikTok Shop

Each platform has its own ID + URL meta keys and CSV export columns.

= Which meta keys does the PRO version use? =
PRO meta keys:
- Meta/Facebook: _gm_image_id_meta / _gm_image_url_meta
- Pinterest: _gm_image_id_pinterest / _gm_image_url_pinterest
- TikTok: _gm_image_id_tiktok / _gm_image_url_tiktok

= Can I add my own custom channels in the PRO version? =
Yes. Developers can use the "wc_gm_image_pro_channels" filter to add or modify channels and meta keys.

= Are AI/automatic image cleaning features included? =
Not in this initial release. All images must be selected manually.

= What happens if I deactivate the plugin? =
The stored meta data remains in the database. Feeds may stop reading those fields, but nothing is deleted.

= What are the minimum requirements? =
- WordPress 5.0+
- WooCommerce 5.0+
- PHP 7.2+

== Changelog ==

= 1.2.2 =
* Restored the original, battle-tested metabox implementation from the legacy plugin.
* Fixed cases where the metabox did not appear on some installations.
* Translated the admin UI into English and prepared it for localization.

= 1.2.1 =
* Improved JS/CSS loading using wp_enqueue_script() and wp_enqueue_style().
* Added "Requires Plugins: woocommerce" header for dependency declaration.

= 1.2.0 =
* Initial public release.