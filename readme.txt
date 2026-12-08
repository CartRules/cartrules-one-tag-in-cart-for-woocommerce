=== CartRules One Tag in Cart for WooCommerce ===
Contributors: businessbloomer
Tags: woocommerce, cart, product tag, restrict cart, checkout
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

This plugin ensures customers can only buy products with one tag at a time.

== Description ==

This plugin stops customers from mixing products with different tags in the same order. If a product is already in the cart, adding a product with a different tag will either be blocked, or the cart will be emptied first, depending on the option you choose.

This is useful for stores that need to keep certain product groups separate at checkout, for example pre-orders, personalized items, or products fulfilled by a different process.

Once activated, go to WooCommerce > Settings > CartRules > One Tag in Cart to turn the restriction on and choose what should happen.

Works with both the classic, shortcode-based cart and checkout, and the newer WooCommerce Cart and Checkout blocks.

= Why upgrade to CartRules PRO? =

https://www.youtube.com/watch?v=8XDSIO5jqYE

This plugin only restricts the cart by tag. CartRules One in Cart PRO replaces it, and every other free CartRules plugin, with a single plugin that handles every rule type and gives you more control over how each one behaves.

**Every rule type, in one plugin**

* Category, tag, brand, shipping class, product type, any custom taxonomy, or individual products, instead of installing a separate plugin per rule type.
* Unlimited rules, each with its own settings, managed from one screen: WooCommerce > Settings > CartRules > One in Cart PRO.

**More control per rule**

* Scope a rule to specific groups instead of "any one at a time" (for example, only keep "Gift Cards" separate, and let everything else mix freely).
* Choose what happens when a rule is broken: block the new product with a message, or empty the cart and add it, decided separately for each rule.
* Flags other cart restrictions already running on your store, whether from a free CartRules plugin or your own custom code, so two rules never silently conflict.
* Works with both the classic cart and checkout and the WooCommerce Cart and Checkout blocks.

[Get CartRules One in Cart PRO →](https://cartrules.com/product/cartrules-one-in-cart-pro/)

== Frequently Asked Questions ==

= Is there a version that combines multiple rule types? =

Yes. CartRules One in Cart PRO lets you combine category, tag, brand, shipping class, and product type restrictions in one plugin, with unlimited rules and more advanced conditions.

= Which "tag" does this plugin use? =

WooCommerce's own built-in product tags (the native `product_tag` taxonomy).

= What happens if a product isn't tagged? =

It's not restricted. Only products that have at least one tag assigned are checked against what's already in the cart.

= What happens if a product has more than one tag? =

It's allowed, as long as it shares at least one tag with what's already in the cart.

= Does this work with variable products? =

Yes, it works with all product types.

= Does this work with the WooCommerce Cart and Checkout blocks, or only the classic shortcode-based cart? =

Both. The restriction is applied when a product is added to the cart, so it works the same way whether your store uses the classic cart/checkout pages or the block-based versions.

= Does this affect orders created or edited from wp-admin? =

No, the restriction only applies to the storefront cart. Orders added or changed from wp-admin are not affected.

= Can I hide the PRO suggestions? =

Yes. Tick "Hide PRO suggestions" at the bottom of the settings and they disappear from every CartRules plugin. They only ever appear in the CartRules settings and as a link on the Plugins screen, never as admin notices.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`, or install it through the Plugins menu in WordPress directly.
2. Activate the plugin through the Plugins menu in WordPress.
3. Go to WooCommerce > Settings > CartRules > One Tag in Cart to turn the restriction on and choose what should happen.

== Screenshots ==

1. The One Tag in Cart settings under WooCommerce > Settings > CartRules.
2. A customer trying to add a product with a different tag sees your message, and the cart stays as it was.

== Changelog ==

= 1.1.0 =
* New: a short "More with CartRules PRO" box in the settings, with the PRO options shown grayed out, and a "PRO version" link on the Plugins screen. One checkbox hides them in every CartRules plugin.
* Changed: the settings intro is now one sentence.

= 1.0.5 =
* Added the plugin homepage link.

= 1.0.4 =
* Tested with WooCommerce 11.3 and WordPress 7.1.

= 1.0.3 =
* Fixed: the rule is now checked again on the cart and checkout pages, so products that reached the cart another way (a guest cart merged at login, "Order again", or another plugin) can no longer be checked out together. Carts the rule allows are not affected.

= 1.0.2 =
* Fixed uneven spacing above the icon and below the plugin name on the plugin thumbnail

= 1.0.1 =
* New icon
* Added an "Upgrade to CartRules PRO" section to the description and settings page

= 1.0.0 =
* Initial release
