<?php
/**
 * Uninstall Xuân Media Button Contact Plugin
 * 
 * This file is executed when the plugin is uninstalled.
 * It removes all plugin data from the database.
 */

// If uninstall not called from WordPress, exit
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// Remove plugin options
delete_option( 'xuanmedia_btnc_options' );

// Remove any transients
delete_transient( 'xuanmedia_btnc_cache' );

// Clean up any other plugin data if needed
// Note: This is a simple plugin, so we only need to remove the options
