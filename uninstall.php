<?php
// Removes the plugin's settings when the plugin is deleted on the Plugins screen.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}
delete_option( 'beacel_site_key' );
delete_option( 'beacel_download_key' );
