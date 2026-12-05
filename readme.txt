=== Search Permalink ===
Contributors: randomwire
Donate link: https://ko-fi.com/randomwire
Tags: search, permalink, seo, url, rewrite
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.2
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Transform search URLs from /?s=search+term to /search/search-term/ for better SEO and user experience.

== Description ==

Search Permalink transforms your WordPress search URLs from the default query string format (`/?s=search+term`) to clean, SEO-friendly permalinks (`/search/search-term/`).

**Features:**

* Clean, readable search URLs
* Automatic 301 redirect from old-style URLs
* Customizable search base slug
* Pagination support (`/search/term/page/2/`)
* Settings field on the Permalinks page
* Developer filter for programmatic customization
* Lightweight with no external dependencies

**Example:**

Before: `https://example.com/?s=hello+world`
After: `https://example.com/search/hello-world/`

**For Developers:**

You can customize the search base programmatically using the `search_permalink_base` filter:

`
add_filter( 'search_permalink_base', function( $base ) {
    return 'find';
});
`

== Installation ==

1. Upload the `search-permalink` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. (Optional) Go to Settings → Permalinks to customize the search base slug

**Note:** After activation, the plugin automatically flushes rewrite rules. If search URLs don't work immediately, visit Settings → Permalinks and click "Save Changes" to manually flush rewrite rules.

== Frequently Asked Questions ==

= Do I need to configure anything? =

No, the plugin works out of the box with the default "search" base. However, you can customize the base slug in Settings → Permalinks.

= Will this affect my existing search functionality? =

No, the plugin only changes the URL format. All search functionality remains the same.

= What happens to old search URLs? =

Old-style URLs (`/?s=term`) are automatically redirected to the new clean format with a 301 (permanent) redirect, preserving any SEO value.

= Does this work with pagination? =

Yes, pagination is fully supported. Paginated search results use the format `/search/term/page/2/`.

= How are multi-word searches handled? =

Spaces are converted to hyphens in the URL. For example, "hello world" becomes `/search/hello-world/`.

= Can I change the search base from "search" to something else? =

Yes, go to Settings → Permalinks and look for the "Search base" field. You can also use the `search_permalink_base` filter for programmatic customization.

= What happens if I deactivate the plugin? =

The plugin cleans up its rewrite rules on deactivation. Your site will revert to using the default WordPress search URLs.

= What happens if I uninstall the plugin? =

The plugin removes its settings from the database on uninstall for a complete cleanup.

== Screenshots ==

1. Settings field on the Permalinks page

== Changelog ==

= 1.0.2 =
* Updated the bundled Plugin Update Checker library to 6.0 (newer Markdown parser for release notes, a security precaution).
* Tested with WordPress 7.1.
* Packaging uses the current shared build script.

= 1.0.1 =
* Add a Donate link to the plugin's row on the Plugins admin page, matching other Randomwire plugins.

= 1.0.0 =
* Initial release
* SEO-friendly search URLs with customizable base
* Automatic redirect from legacy `/?s=` format
* Settings field on Permalinks page
* Developer filter for programmatic customization
* Pagination support

== Upgrade Notice ==

= 1.0.0 =
Initial release.
