<?php
/**
 * Race Roster Plugin Updater
 * Handles version checking and update notifications
 */

if (!defined('ABSPATH')) {
    exit;
}

class Race_Roster_Updater {
    
    /**
     * Option name for storing installed version
     */
    const VERSION_OPTION = 'rrr_installed_version';
    
    /**
     * Update checker instance
     */
    private $update_checker;
    
    /**
     * Constructor
     */
    public function __construct() {
        add_action('admin_init', array($this, 'check_version'));
        add_action('admin_notices', array($this, 'version_notice'));
        
        // Initialize update checker if update URL is configured
        $update_url = get_option('rrr_update_url', '');
        if (!empty($update_url)) {
            $this->update_checker = new Race_Roster_Update_Checker();
            $this->update_checker->set_update_url($update_url);
        } else {
            // Initialize with default (can be configured later)
            $this->update_checker = new Race_Roster_Update_Checker();
        }
    }
    
    /**
     * Check if version has changed
     */
    public function check_version() {
        $installed_version = get_option(self::VERSION_OPTION, '0.0.0');
        
        if (version_compare($installed_version, RRR_VERSION, '<')) {
            // Version has been updated
            $this->update_version();
            
            // Run any upgrade routines if needed
            $this->run_upgrade_routines($installed_version, RRR_VERSION);
        }
    }
    
    /**
     * Update stored version
     */
    private function update_version() {
        update_option(self::VERSION_OPTION, RRR_VERSION);
    }
    
    /**
     * Run upgrade routines between versions
     */
    private function run_upgrade_routines($old_version, $new_version) {
        // Add upgrade routines here as needed
        // Example:
        // if (version_compare($old_version, '1.1.0', '<')) {
        //     $this->upgrade_to_1_1_0();
        // }
    }
    
    /**
     * Show version notice in admin
     */
    public function version_notice() {
        $screen = get_current_screen();
        if (!$screen || strpos($screen->id, 'race-roster') === false) {
            return;
        }
        
        $installed_version = get_option(self::VERSION_OPTION, '0.0.0');
        if (version_compare($installed_version, RRR_VERSION, '<')) {
            echo '<div class="notice notice-info is-dismissible">';
            echo '<p><strong>' . __('Race Roster Results Updated!', 'race-roster-results') . '</strong> ';
            printf(__('Plugin has been updated from version %s to %s.', 'race-roster-results'), $installed_version, RRR_VERSION);
            echo '</p>';
            echo '</div>';
        }
    }
    
    /**
     * Get installed version
     */
    public static function get_installed_version() {
        return get_option(self::VERSION_OPTION, '0.0.0');
    }
    
    /**
     * Get current version
     */
    public static function get_current_version() {
        return RRR_VERSION;
    }
}

