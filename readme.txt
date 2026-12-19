=== Tujo - Quick Order for WooCommerce ===
Contributors: motylanogha
Tags: woocommerce, quick order, bulk order, b2b, wholesale
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Requires Plugins: woocommerce
Stable tag: 1.1.12
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A fast bulk order form so B2B and wholesale buyers can add many products at once.

== Description ==

Tujo adds a searchable quick-order form to your WooCommerce store. Customers
find products by **name or SKU**, set quantities in a compact table and add many
products to the cart in a **single submit**, no clicking through product pages.

It is built for B2B, wholesale, trade and reorder workflows, where buyers know
what they want and value speed over browsing.

The code lives on GitHub at [github.com/wppoland/tujo](https://github.com/wppoland/tujo); that is the
place to read the source, file a bug or send a patch.

= Documentation and links =

* **Documentation**: [plogins.com/tujo/docs/](https://plogins.com/tujo/docs/)
* **Plugin page**: [plogins.com/tujo/](https://plogins.com/tujo/)
* **Source code**: [github.com/wppoland/tujo](https://github.com/wppoland/tujo)
* **Bug reports and feature requests**: [github.com/wppoland/tujo/issues](https://github.com/wppoland/tujo/issues)


= Features =

* A `[rapid_order]` shortcode that renders a searchable product table/form.
* Live AJAX product search by name or SKU (debounced, no page reload).
* Configurable product scope: **all products** or **selected categories only**.
* Batched add-to-cart: set quantities on many products and add them all in one submit, with a notice summarising how many went into the cart.
* Choose which columns to show: image, SKU, price, stock.
* Configurable number of products the table shows, also per search (no paging).
* Works without JavaScript: the first page of products renders as a plain table and the submit still batches into the cart.
* Accessible, mobile-friendly markup (the table collapses to cards on small screens), visible focus states and screen-reader labels.
* Translation ready (POT included) and clean uninstall.
* HPOS and cart/checkout blocks compatible.

= The [rapid_order] shortcode =

Create a page (e.g. "Quick Order") and add the shortcode:

`[rapid_order]`

Reporting a security issue: email security@wppoland.com, and under our [coordinated disclosure policy](https://plogins.com/security/) we acknowledge reports within 72 hours, assess within 5 working days, and aim to patch or withdraw a confirmed critical issue within 7 days. Security updates are provided for 5 years from the release of each major version.

== Tujo Pro ==

Tujo Pro is a separate paid plugin that extends Tujo.

Included in Tujo:

* [rapid_order] shortcode
* AJAX search
* Product scope
* Batched add-to-cart
* Selectable columns

Tujo Pro adds:

* Bulk SKU paste
* Saved order lists
* Customer-specific pricing
* Per-role forms

The free edition is not a trial and its features stay available without a time limit.

* **Tujo Pro** - [plogins.com/tujo-pro/](https://plogins.com/tujo-pro/)
* **Compare editions and pricing** - [plogins.com/tujo-pro/pricing/](https://plogins.com/tujo-pro/pricing/)
* **PRO documentation** - [plogins.com/tujo-pro/docs/](https://plogins.com/tujo-pro/docs/)

== Installation ==

1. Upload the plugin to `/wp-content/plugins/tujo`, or install via Plugins > Add New.
2. Activate it. WooCommerce must be installed and active.
3. Go to **WooCommerce > Tujo** to choose the product scope and which columns to show.
4. Create a page with the `[rapid_order]` shortcode to host the form.

== Frequently Asked Questions ==

= Does it require WooCommerce? =

Yes. WooCommerce must be installed and active.

= Can I limit the form to certain categories? =

Yes. Set the product scope to "Selected categories only" and tick the categories
you want to offer. Tick none and the form falls back to showing all products.
Choose "All products" to cover the whole catalogue, minus products with options
(see below).

= Are products with options (size, colour) included? =

No. Variable products are left out of the quick order form, because a single
quantity box cannot say which variation the customer wants; they choose that on
the product page. The settings screen tells you how many of your published
products this affects.

= Does it work without JavaScript? =

Yes. Without JavaScript the form shows the first page of in-scope products and the
submit button still adds the selected quantities to the cart server-side. The
live search is a progressive enhancement.

= How does adding to the cart work? =

Enter a quantity for each product you want, then click "Add selected to cart".
Every product with a quantity is added in one submit, and you get a notice
saying how many were added (and how many, if any, could not be).

= Do shoppers need an account? =

No. The form works for guests and logged-in customers; cart behaviour follows your normal WooCommerce guest-checkout settings.


= Does this plugin work on WordPress Multisite? =

Yes. This plugin is compatible with WordPress Multisite. Network activate it or activate it on individual sites; each site keeps its own settings and data.

== Screenshots ==

1. Quick order form: search, stock and quantities for many products on one page.
2. Settings under WooCommerce > Tujo: product scope and columns.
3. The quick order form on a phone.

== External Services ==

Tujo does not connect to any external services. The live product search runs against your own store: the form posts to your site's `admin-ajax.php` and queries your existing WooCommerce products by name or SKU, and the batched add-to-cart uses WooCommerce's own cart. Tujo stores only two options in your WordPress database (`rapid_settings` and `rapid_db_version`); it creates no custom tables and sends no email.

== Translations ==

Tujo is fully translatable and ships the `tujo.pot` template. Translations are delivered by WordPress.org language packs from translate.wordpress.org, which is where Polish, German and Spanish are being contributed; the package itself carries no compiled translation files.

== Privacy ==

Tujo stores its settings in your WordPress database and adds the products a shopper picks to the normal WooCommerce cart; it stores no personal data of its own, sets no cookies and sends nothing off-site. Full details: [plogins.com/tujo/privacy/](https://plogins.com/tujo/privacy/)

== Changelog ==

= 1.1.12 =
* Removed an unused field from the PRO notice config that still carried old release wording.

= 1.1.11 =
* PRO notice on the settings screen: plainer wording and plain quotes in the feature cards.

= 1.1.10 =
* Fixed: a quantity typed before a new search was lost when that product left the results. Every typed quantity now reaches the cart.
* Fixed: the table showed fewer products than "Results per page" when variable or unpriced products were among them.
* Fixed: on block themes the live search did nothing, because its settings never reached the page.
* The "Results per page" help text says how the form behaves: there is no paging, customers reach other products by searching.

= 1.1.9 =
* Plugins list shows a shortcut to the settings screen.

= 1.1.8 =
* Fixed: after "Add selected to cart" the shopper now returns to the order form page with the cart notice, instead of landing on the home page.

= 1.1.7 =
* Fixed: deleting the plugin on a multisite network now removes its settings from every site, not only the main one.

= 1.1.6 =
* Security (low): the quick order form and its search no longer list password-protected products, which showed their name and price to every visitor.

= 1.1.5 =
* Links point at the new plogins.com address and the renamed GitHub repository.

= 1.1.4 =
* The quick-order template now receives the visitor context; it used to get the whole template variable array, so the rapid/form_fields action passed settings, products and notice as its visitor context.

= 1.1.3 =
* The upgrade notice's "Coming soon" and "Get notified" labels are English source strings for every language; Polish sites used to get their own Polish source text, which translators in other languages then saw untranslated.

= 1.1.2 =
* The quick order form now checks its security token before reading anything from the submission, and the posted quantities are sanitised as they are read.

= 1.1.1 =
* The sidebar upgrade promo now follows the same dismissal as the banner. Dismissing the banner used to leave a full-height advert on the settings screen for good, which is not what the WordPress.org guideline on upgrade prompts means by used with moderation.

= 1.1.0 =
* Renamed to Tujo. The WordPress.org review team asks a plugin name to lead with a distinctive, coined identifier rather than a generic descriptive word. Tuj is Esperanto for immediately. The text domain follows the name; the stored data, the settings and every hook are unchanged.

= 1.0.13 =
* Fixed: the PRO upgrade promo kept selling to people who had already bought the paid edition. Only the banner could be dismissed, so the sidebar promo and the locked feature cards followed a paying customer around for good. The promo now checks whether the paid edition is active and steps aside when it is.
* Fixed: arrow glyphs in the admin menu paths, and in the strings handed to translators. An arrow inside a translatable string makes the glyph every translator's problem and changes the layout in any locale that drops it.

= 1.0.12 =
* Fixed: deleting the plugin left the per-user "dismiss" flag from the PRO notice in the database. Uninstall now removes it for every user, not just the one who dismissed it.

= 1.0.11 =
* The translation template was regenerated. It still named an older version of the plugin and pointed at source lines that had since moved, which is what translation tools read to show a string in context.

= 1.0.10 =
* Renamed to Plogins Rapid - Quick Order for WooCommerce so the name leads with the brand rather than a generic word, which is what the WordPress.org plugin review team asks for. The plugin slug is unchanged.

= 1.0.9 =
* Fixed: searching the quick-order form by SKU returned nothing. The lookup passed only WooCommerce's `s` argument, which searches the title, content and excerpt but never the SKU, so the "search by name or SKU" the form promised only ever worked by name. It now resolves matches through WooCommerce's own product search, which ORs title and SKU in one query, then applies the form's own status, category and limit rules to that result.

= 1.0.8 =
* Tested against WordPress 7.1. Verified by activating this build on a clean 7.1 install with WooCommerce 11.1, not by editing the header.

= 1.0.7 =
* Fixed the PRO promo on the settings screen quoting a price in PLN. PRO is priced and charged in EUR, so an admin on a Polish site was shown a zloty amount and then billed in euro, and the zloty figure was a fixed conversion that drifted from the real charge as the rate moved. The promo now shows the euro price that is actually taken.

= 1.0.6 =
* "Selected categories only" with nothing ticked now shows all products, as the settings screen promises, instead of an empty form.
* Quantities entered on that form now reach the cart again, instead of every line being refused on submit.
* The settings screen now says that products with options (size, colour and so on) are not listed in the form, and how many of your published products that affects.

= 1.0.4 =
* Translations: completed Polish, German and Spanish for the PRO upgrade panel.

= 1.0.3 =
* Fixed low-contrast admin headings under an OS dark-mode preference.

= 1.0.2 =
* Added bundled Polish, German and Spanish translations for the plugin interface.

= 1.0.1 =
* First stable release.

= 0.1.4 =
* Renamed to Plogins Rapid for WooCommerce for a more distinctive plugin name.

= 0.1.3 =
* `rapid/order_settings` filter and `rapid/form_fields` action for PRO per-role quick-order forms.
* `OrderContext` helper exposes visitor role context to templates and filters.

= 0.1.2 =
* Add `rapid/product_price_html` filter so PRO and custom code can override prices in the quick-order table.

= 0.1.1 =
* Add `rapid/bulk_paste_prefill` filter and `rapid/bulk_paste_form_extra` / `rapid/bulk_paste_after_form` actions for PRO bulk-paste integrations (saved SKU lists).

= 0.1.0 =
* Initial release: `[rapid_order]` shortcode with AJAX product search by name or SKU, configurable product scope (all / selected categories), batched add-to-cart with a single notice, selectable columns (image / SKU / price / stock) and results-per-page.

== Upgrade Notice ==

= 1.1.6 =
Security release. The quick order form listed password-protected products with their prices. Update, nothing else to do.
