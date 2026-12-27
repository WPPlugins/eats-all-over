<?php
/**
 * Plugin Name:       Eats All Over: Online Ordering and Menu
 * Plugin URI:        https://eatsallover.com
 * Description:       Put your Eats All Over order button and menu on your website. For restaurants, cafés, bakeries and food shops.
 * Version:           1.0.1
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            All Over Apps
 * Author URI:        https://alloverapps.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       eats-all-over
 *
 * @package EatsAllOver
 */

defined( 'ABSPATH' ) || exit;

define( 'EATSALLOVER_VERSION', '1.0.1' );
define( 'EATSALLOVER_FILE', __FILE__ );
define( 'EATSALLOVER_DIR', plugin_dir_path( __FILE__ ) );
define( 'EATSALLOVER_URL', plugin_dir_url( __FILE__ ) );

require_once EATSALLOVER_DIR . 'includes/settings.php';
require_once EATSALLOVER_DIR . 'includes/shop.php';
require_once EATSALLOVER_DIR . 'includes/render.php';
require_once EATSALLOVER_DIR . 'includes/blocks.php';

if ( is_admin() ) {
	require_once EATSALLOVER_DIR . 'includes/admin.php';
}
