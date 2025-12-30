<?php
/**
 * Plugin Name: Race Roster Results
 * Plugin URI: https://github.com/yourusername/race-roster-results
 * Description: Display Race Roster event results via shortcode using the Race Roster API
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://yourwebsite.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: race-roster-results
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('RRR_VERSION', '1.0.0');
define('RRR_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('RRR_PLUGIN_URL', plugin_dir_url(__FILE__));
define('RRR_PLUGIN_BASENAME', plugin_basename(__FILE__));

// Include required files
require_once RRR_PLUGIN_DIR . 'includes/class-race-roster-api.php';
require_once RRR_PLUGIN_DIR . 'includes/class-race-roster-auth.php';
require_once RRR_PLUGIN_DIR . 'includes/class-race-roster-events.php';
require_once RRR_PLUGIN_DIR . 'includes/class-race-roster-update-checker.php';
require_once RRR_PLUGIN_DIR . 'includes/class-race-roster-updater.php';
require_once RRR_PLUGIN_DIR . 'includes/class-race-roster-admin.php';
require_once RRR_PLUGIN_DIR . 'includes/class-race-roster-shortcode.php';

/**
 * Main plugin class
 */
class Race_Roster_Results {
    
    /**
     * Instance of this class
     */
    private static $instance = null;
    
    /**
     * Get instance of this class
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        $this->init();
    }
    
    /**
     * Initialize plugin
     */
    private function init() {
        // Initialize version updater
        if (is_admin()) {
            new Race_Roster_Updater();
            new Race_Roster_Admin();
        }
        
        // Initialize shortcode
        new Race_Roster_Shortcode();
        
        // Enqueue styles
        add_action('wp_enqueue_scripts', array($this, 'enqueue_styles'));
    }
    
    /**
     * Enqueue plugin styles
     */
    public function enqueue_styles() {
        wp_enqueue_style(
            'race-roster-results',
            RRR_PLUGIN_URL . 'assets/css/style.css',
            array(),
            RRR_VERSION
        );
    }
}

// Initialize the plugin
function race_roster_results_init() {
    return Race_Roster_Results::get_instance();
}

// Start the plugin
race_roster_results_init();

