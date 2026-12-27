=== Eats All Over: Online Ordering and Menu ===
Contributors: alloverapps
Tags: food ordering, restaurant menu, online ordering, food delivery, bakery
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

An order button and your whole menu on your website. For restaurants, cafés, bakeries and food shops. No commission per order.

== Description ==

Take orders for pickup and delivery from your own website, without paying a commission per order.

This plugin connects your WordPress site with [Eats All Over](https://eatsallover.com), an online ordering service for restaurants, cafés, bakeries and small food shops. It adds:

* **An order button** on every page. You choose its text, color and corner.
* **Your whole menu** on any page. Change a dish or a price in Eats All Over and it changes on your website too.
* **Two blocks** for the editor, and two shortcodes for any other page builder.

Your customers order and pay on your Eats All Over site, which opens from the button. The money goes to your own payment account, not through us.

= What it costs =

The plugin is free. It needs an Eats All Over account, and there are two plans:

* **Menu**, free forever: your menu online, without orders.
* **Eats All Over**, 29 USD a month per location: orders, reservations, coupons, kitchen screens and the counter for shops. You can try it for 30 days without a card.

See [the prices](https://eatsallover.com/pricing/) for every detail.

= Coming from GloriaFood? =

When you create your account, paste the link of your menu and Eats All Over brings the dishes, prices and options. You check them before you publish.

= How to start =

1. Install the plugin and open **Eats All Over** in your dashboard.
2. Create your account and your menu, or skip this if you already have them.
3. Type the address of your shop, like `my-shop.eatsallover.page`. The button shows on your website right away.
4. Press **Create the menu page** if you also want the menu on your website.

= Shortcodes =

* `[eatsallover_button]` shows the order button. Change its text with `[eatsallover_button text="Order now"]`.
* `[eatsallover_menu]` shows the menu.

== External services ==

This plugin is an interface to Eats All Over, a service of All Over Apps. You need an account there to use it.

What it connects to, and when:

* **When you connect your shop**, your server asks the address you typed for its public menu page to check that it is a shop and to read its name. If it does not answer, it asks a second time. It sends no data about your website or its visitors besides the request itself.
* **When a visitor opens a page with your menu**, their browser loads that menu from your Eats All Over site (`your-shop.eatsallover.page` or your own domain) inside a frame. As with any page, that site receives their IP address, browser and language.
* **When a visitor presses the order button**, your Eats All Over site opens. What they write there to order is handled by that service.
* **When you press "Create my free account"** or "Open my dashboard", `dashboard.eatsallover.com` opens. The link to create an account says your language, that you come from this plugin and, if you press the GloriaFood one, that you come from there. We count how many accounts start here.

The order button by itself loads nothing from the service, and the plugin does not track you or your visitors.

* [Terms of service](https://dashboard.eatsallover.com/legal/terms/en)
* [Privacy policy](https://dashboard.eatsallover.com/legal/privacy/en)

== Installation ==

1. In your dashboard go to Plugins, Add Plugin, and search for "Eats All Over".
2. Install it and activate it.
3. Open **Eats All Over** in the menu on the left and follow the two steps.

== Frequently Asked Questions ==

= Do I need WooCommerce? =

No. The menu, the orders and the payments live in Eats All Over.

= Do you take a commission per order? =

No. Your payment provider charges its usual fee for each card payment, and it goes from your customer to your own account.

= Is it only for restaurants? =

No. Bakeries, delis, butchers, greengrocers and other food shops use the same menu as their catalog, with stock and prices by weight.

= Can I use my own domain? =

Yes. If your shop has its own domain in Eats All Over, type that address when you connect it.

= Does it work with Elementor or the classic editor? =

Yes. The button on every page needs nothing else. For the menu, paste the shortcode `[eatsallover_menu]`.

= What happens if I uninstall it? =

Its settings are deleted and the button disappears. The menu page stays in your pages, so you decide what to do with it. Your Eats All Over account does not change.

== Screenshots ==

1. The order button on your website.
2. Your menu inside a page, always up to date.
3. Two steps to start: create your shop and connect it.
4. Choose the text, the color and the corner of the button.
5. The blocks in the editor.

== Changelog ==

= 1.0.1 =
* First version: order button, menu, two blocks and two shortcodes.
