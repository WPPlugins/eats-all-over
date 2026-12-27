<?php
/**
 * Removes what the plugin saved. Pages the owner created stay: they are their content.
 *
 * @package EatsAllOver
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'eatsallover_settings' );
