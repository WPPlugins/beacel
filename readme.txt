=== Beacel ===
Contributors: beacel
Tags: chat, chatbot, ai, leads, live chat
Requires at least: 5.7
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.1.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Your website answers customers in their language, day and night: an AI chat assistant that learns your pages and sends you the leads.

== Description ==

Beacel is an AI chat assistant for your website. You need a Beacel account to use this plugin: the plugin only adds the chat to your pages, and the assistant itself runs at beacel.com. Start and Pro have a 14-day free trial (https://beacel.com/pricing).

What the assistant does:

* It reads your website and answers visitors from it, in the language they write in, day and night.
* When the answer is not on your website, it says so and offers to pass the question to you.
* When a visitor wants to book or get a quote, it asks for their name and contact details and sends you the lead.

What this plugin does: it adds one script to the public pages of your website, and a Settings, Beacel page where you paste your site key. Nothing else. The look of the chat, its texts and where your leads go are set in your Beacel dashboard.

== Installation ==

1. In WordPress, open Plugins, then Add Plugin, search for "Beacel", press Install Now, then Activate.
2. In your Beacel dashboard, open Widget, then Placement, choose WordPress and copy your site key.
3. In WordPress, open Settings, then Beacel, paste it and press Save Changes.
4. Back in your Beacel dashboard, press Check my site.

== Frequently Asked Questions ==

= Where do I find my site key? =

In your Beacel dashboard, open Widget, then Placement. With WordPress chosen, your site key is shown under the download button. You can also paste the whole code line into Settings, Beacel: the plugin picks the key out of it.

= Does it slow down my website? =

The plugin adds one script, loaded asynchronously, to the public pages only. It adds no script to the admin screens or to feeds.

= Which languages does it answer in? =

It replies in the language your visitor writes in. Beacel checks it closely in English, Lithuanian, Polish and Russian, and it handles most other common languages too.

= What is sent to Beacel, and how long is it kept? =

See the External service section below for what is sent and when. How long Beacel keeps it is in the privacy policy: https://beacel.com/legal/privacy

== External service ==

The chat is a service of Beacel (https://beacel.com). This plugin adds one script tag, https://beacel.com/widget.js, to the public pages of your website. What is sent to Beacel, and when:

* On every public page view, the visitor's browser downloads the chat script and the chat's settings from Beacel. Beacel therefore receives the visitor's IP address and the address of the page, as with any web request. Beacel sets no cookies.
* The chat keeps the conversation in the browser's session storage and a random visitor ID in its local storage.
* When the visitor starts typing, their browser sends Beacel a warm-up request.
* When the visitor writes, their messages and any contact details they leave are sent to Beacel, which answers from your website and passes the enquiry to you.

The plugin itself makes no requests from your server and stores only the site key.

Terms of service: https://beacel.com/legal/terms
Privacy policy: https://beacel.com/legal/privacy

== Screenshots ==

1. The Beacel chat answering a visitor from the pages of beacel.com.
2. Paste your site key in Settings, Beacel.
3. Every enquiry arrives as a lead with the visitor's contact and what they want (sample data).
4. See the questions your website could not answer, and add the answer (sample data).

== Changelog ==

= 1.1.1 =
* Says where the site key is in your Beacel dashboard: Widget, then Placement.

= 1.1.0 =
* First version in the WordPress.org directory: paste your site key in Settings, Beacel.

= 1.0.0 =
* First version.
