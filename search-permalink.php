<?php
/**
 * Plugin Name:       Search Permalink
 * Plugin URI:        https://github.com/randomwire/search-permalink
 * Description:       Transform search URLs from /?s=search+term to /search/search-term/ for better SEO.
 * Version:           1.0.2
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            David Gilbert
 * Author URI:        https://randomwire.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       search-permalink
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/includes/updater.php';
randomwire_init_github_updater( __FILE__ );

/**
 * Get the search base slug.
 *
 * @return string The search base slug.
 */
function search_permalink_get_base() {
    $base = get_option( 'search_permalink_base', 'search' );
    $base = ! empty( $base ) ? $base : 'search';

    /**
     * Filter the search permalink base.
     *
     * @param string $base The search base slug.
     */
    return apply_filters( 'search_permalink_base', $base );
}

/**
 * Register rewrite rules for search permalinks.
 */
function search_permalink_add_rewrite_rules() {
    $base = search_permalink_get_base();

    // Pattern: /search/term/
    add_rewrite_rule(
        '^' . preg_quote( $base, '/' ) . '/([^/]+)/?$',
        'index.php?s=$matches[1]',
        'top'
    );

    // Pattern: /search/term/page/2/
    add_rewrite_rule(
        '^' . preg_quote( $base, '/' ) . '/([^/]+)/page/([0-9]+)/?$',
        'index.php?s=$matches[1]&paged=$matches[2]',
        'top'
    );
}
add_action( 'init', 'search_permalink_add_rewrite_rules' );

/**
 * Redirect legacy /?s= URLs to clean permalinks.
 */
function search_permalink_redirect() {
    if ( is_admin() || ! is_search() ) {
        return;
    }

    // Check if we're using the old-style URL
    if ( isset( $_GET['s'] ) ) {
        $search_query = get_search_query( false );

        // Don't redirect empty searches
        if ( empty( $search_query ) ) {
            return;
        }

        $base = search_permalink_get_base();
        $slug = search_permalink_sanitize_search_term( $search_query );
        $paged = get_query_var( 'paged' );

        $redirect_url = home_url( '/' . $base . '/' . $slug . '/' );

        if ( $paged > 1 ) {
            $redirect_url = home_url( '/' . $base . '/' . $slug . '/page/' . $paged . '/' );
        }

        wp_safe_redirect( $redirect_url, 301 );
        exit;
    }
}
add_action( 'template_redirect', 'search_permalink_redirect' );

/**
 * Convert hyphens back to spaces for the search query.
 *
 * @param WP $wp The WordPress environment instance.
 */
function search_permalink_parse_request( $wp ) {
    if ( isset( $wp->query_vars['s'] ) && ! isset( $_GET['s'] ) ) {
        // This is a clean URL, convert hyphens to spaces
        $wp->query_vars['s'] = str_replace( '-', ' ', $wp->query_vars['s'] );
    }
}
add_action( 'parse_request', 'search_permalink_parse_request' );

/**
 * Sanitize search term for use in URL.
 *
 * @param string $term The search term.
 * @return string The sanitized term.
 */
function search_permalink_sanitize_search_term( $term ) {
    // Use sanitize_title to create URL-friendly slug
    return sanitize_title( $term );
}

/**
 * Filter the search link to return clean URL.
 *
 * @param string $link The search permalink.
 * @return string The filtered search permalink.
 */
function search_permalink_filter_link( $link ) {
    $base = search_permalink_get_base();

    // Parse the URL to get the search query
    $parsed = wp_parse_url( $link );

    if ( isset( $parsed['query'] ) ) {
        parse_str( $parsed['query'], $query_vars );

        if ( isset( $query_vars['s'] ) && ! empty( $query_vars['s'] ) ) {
            $slug = search_permalink_sanitize_search_term( $query_vars['s'] );
            return home_url( '/' . $base . '/' . $slug . '/' );
        }
    }

    return $link;
}
add_filter( 'search_link', 'search_permalink_filter_link' );

/**
 * Register settings and add field to Permalinks page.
 */
function search_permalink_settings_init() {
    // Register the setting
    register_setting(
        'permalink',
        'search_permalink_base',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'search_permalink_settings_sanitize',
            'default'           => 'search',
        )
    );

    // Add settings field to Permalinks page
    add_settings_field(
        'search_permalink_base',
        __( 'Search base', 'search-permalink' ),
        'search_permalink_settings_field',
        'permalink',
        'optional'
    );
}
add_action( 'admin_init', 'search_permalink_settings_init' );

/**
 * Render the settings field.
 */
function search_permalink_settings_field() {
    $value = get_option( 'search_permalink_base', 'search' );
    ?>
    <input type="text"
           name="search_permalink_base"
           id="search_permalink_base"
           value="<?php echo esc_attr( $value ); ?>"
           class="regular-text"
           placeholder="search" />
    <p class="description">
        <?php
        printf(
            /* translators: %s: example URL */
            esc_html__( 'The base for search permalinks. Example: %s', 'search-permalink' ),
            '<code>' . esc_html( home_url( '/' . ( $value ?: 'search' ) . '/your-search-term/' ) ) . '</code>'
        );
        ?>
    </p>
    <?php
}

/**
 * Sanitize the settings input.
 *
 * @param string $input The input value.
 * @return string The sanitized value.
 */
function search_permalink_settings_sanitize( $input ) {
    // Sanitize as URL slug
    $sanitized = sanitize_title( $input );

    // If empty after sanitization, return default
    if ( empty( $sanitized ) ) {
        return 'search';
    }

    return $sanitized;
}

/**
 * Flush rewrite rules on settings save.
 */
function search_permalink_flush_rules_on_save() {
    // Note: Nonce verification handled by Settings API (register_setting).
    if ( isset( $_POST['search_permalink_base'] ) ) {
        // Schedule flush for next page load
        update_option( 'search_permalink_flush_rules', true );
    }
}
add_action( 'admin_init', 'search_permalink_flush_rules_on_save', 5 );

/**
 * Flush rewrite rules if scheduled.
 */
function search_permalink_maybe_flush_rules() {
    if ( get_option( 'search_permalink_flush_rules' ) ) {
        flush_rewrite_rules();
        delete_option( 'search_permalink_flush_rules' );
    }
}
add_action( 'init', 'search_permalink_maybe_flush_rules', 99 );

/**
 * Plugin activation.
 */
function search_permalink_activate() {
    search_permalink_add_rewrite_rules();
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'search_permalink_activate' );

/**
 * Plugin deactivation.
 */
function search_permalink_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'search_permalink_deactivate' );

/**
 * Append a Donate link to this plugin's row on the Plugins page.
 *
 * @param string[] $links Existing row meta.
 * @param string   $file  Plugin file being filtered.
 * @return string[]
 */
function search_permalink_plugin_row_meta( $links, $file ) {
    if ( plugin_basename( __FILE__ ) === $file ) {
        $links[] = '<a href="https://ko-fi.com/randomwire" target="_blank" rel="noopener noreferrer">'
            . esc_html__( 'Donate', 'search-permalink' )
            . '</a>';
    }
    return $links;
}
add_filter( 'plugin_row_meta', 'search_permalink_plugin_row_meta', 10, 2 );
