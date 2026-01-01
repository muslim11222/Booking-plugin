<?php 

/**
 * 
 * Plugin Name: Booking Plugin
 * Description: Adds Home, Interview, and Mechanical Service Booking forms to your WordPress site, fully manageable from the Admin Dashboard.
 * Version: 1.0.0
 * Author: MD. Muslim
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: flexi-booking-system
 */
 

 if(!defined('ABSPATH')){
    exit; // Exit if accessed directly
 }


 define('BOOKING_PLUGIN_PATH', plugin_dir_path(__FILE__));
 define('BOOKING_PLUGIN_URL', plugin_dir_url(__FILE__));

// Include necessary files
require_once BOOKING_PLUGIN_PATH . 'includes/admin-booking-plugin.php';


new Booking_Plugin_Admin();


?>