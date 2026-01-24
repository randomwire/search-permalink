# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Overview

Search Permalink is a WordPress plugin that transforms search URLs from the default query string format (`/?s=search+term`) to clean, SEO-friendly permalinks (`/search/search-term/`).

## Requirements

- WordPress 5.0+
- PHP 7.2+

## Architecture

This is a single-file WordPress plugin (`search-permalink.php`) using WordPress hooks:

**URL Rewriting Flow:**
1. `search_permalink_add_rewrite_rules()` - Registers rewrite rules on `init` hook to match `/search/term/` and `/search/term/page/N/` patterns
2. `search_permalink_parse_request()` - Converts hyphens back to spaces in the search query during `parse_request`
3. `search_permalink_redirect()` - Redirects legacy `/?s=` URLs to clean format via 301 redirect on `template_redirect`
4. `search_permalink_filter_link()` - Filters `search_link` to output clean URLs

**Settings:**
- `search_permalink_base` option stores the customizable base slug (default: "search")
- Settings field added to WordPress Permalinks page via `admin_init`
- Rewrite rules are flushed on activation, deactivation, and settings save

**Developer Filter:**
```php
add_filter( 'search_permalink_base', function( $base ) {
    return 'find'; // Changes /search/ to /find/
});
```

## Testing

No automated test suite. Manual testing in a WordPress environment:
1. Activate plugin
2. Perform a search and verify URL changes to `/search/term/`
3. Navigate to `/?s=term` and verify 301 redirect
4. Test pagination with `/search/term/page/2/`
5. Change base slug in Settings → Permalinks and verify

If search URLs return 404, visit Settings → Permalinks and click "Save Changes" to flush rewrite rules.
