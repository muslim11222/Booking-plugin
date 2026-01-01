<?php 



if(!defined('ABSPATH')){
    exit; // Exit if accessed directly
 }

 class Booking_Plugin_Admin {

    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        add_action('wp_enqueue_scripts', array($this, 'hsb_enqueue_frontend_styles'));

        // Add Booking shortcode
        add_shortcode('Home_Service_booking', array($this, 'render_booking_options'));
    }

    /**
     * Render Booking Options Shortcode
     */
    public function render_booking_options() {
       ob_start(); // Start output buffering
         require BOOKING_PLUGIN_PATH . 'all-shortcode/home-booking-service.php';
       return ob_get_clean(); // Return everything as a string
    }

    /**
     * Enqueue Frontend Styles
     */
     public function hsb_enqueue_frontend_styles() {
        wp_enqueue_style('hsb-frontend-style', BOOKING_PLUGIN_URL . 'assets/css/home-shortcode.css');
      }


    // Enqueue admin scripts and styles
     public function enqueue_admin_scripts() {
       wp_enqueue_style('booking-plugin-admin-style', BOOKING_PLUGIN_URL . 'assets/css/admin-style.css');
     }

    public function add_admin_menu() {
        add_menu_page(
            'Booking Plugin Settings',
            'Booking Plugin',
            'manage_options',
            'flexi-booking-system',
            array($this, 'settings_page_content'),
            'dashicons-calendar-alt',
            6
        );
    }

    public function settings_page_content() {
        require_once BOOKING_PLUGIN_PATH . 'includes/admin-page.php';
    }

 }
?>