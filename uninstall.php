<?php
/**
 * Uninstall Search Permalink
 *
 * Removes plugin options from the database when the plugin is deleted.
 *
 * @package Search_Permalink
 */

// Exit if accessed directly or not uninstalling
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// Delete plugin options
delete_option( 'search_permalink_base' );
delete_option( 'search_permalink_flush_rules' );
