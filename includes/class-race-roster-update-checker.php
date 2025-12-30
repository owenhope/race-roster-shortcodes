<?php
/**
 * Race Roster Plugin Update Checker
 * Handles automatic updates from GitHub Releases
 */

if (!defined('ABSPATH')) {
    exit;
}

class Race_Roster_Update_Checker {
    
    /**
     * GitHub repository (format: username/repo)
     */
    private $github_repo = '';
    
    /**
     * Plugin slug
     */
    private $plugin_slug = 'race-roster-results';
    
    /**
     * Constructor
     */
    public function __construct() {
        // Get GitHub repo from settings
        $this->github_repo = get_option('rrr_github_repo', '');
        
        // Only hook into update system if repo is configured
        if (!empty($this->github_repo)) {
            // Hook into WordPress update system
            add_filter('pre_set_site_transient_update_plugins', array($this, 'check_for_updates'));
            add_filter('plugins_api', array($this, 'plugin_info'), 10, 3);
            add_action('upgrader_process_complete', array($this, 'after_update'), 10, 2);
        }
    }
    
    /**
     * Check for plugin updates
     */
    public function check_for_updates($transient) {
        if (empty($this->github_repo)) {
            return $transient;
        }
        
        if (empty($transient->checked)) {
            return $transient;
        }
        
        // Get latest release from GitHub
        $release = $this->get_latest_release();
        
        if ($release && isset($release['tag_name'])) {
            $remote_version = $this->normalize_version($release['tag_name']);
            $current_version = RRR_VERSION;
            
            if (version_compare($current_version, $remote_version, '<')) {
                $plugin_file = RRR_PLUGIN_BASENAME;
                
                // Find zip asset
                $zip_url = $this->get_zip_url($release);
                
                if ($zip_url) {
                    $obj = new stdClass();
                    $obj->slug = $this->plugin_slug;
                    $obj->plugin = $plugin_file;
                    $obj->new_version = $remote_version;
                    $obj->url = $release['html_url'];
                    $obj->package = $zip_url;
                    $obj->tested = get_bloginfo('version');
                    $obj->requires = '5.0';
                    $obj->requires_php = '7.2';
                    
                    $transient->response[$plugin_file] = $obj;
                }
            }
        }
        
        return $transient;
    }
    
    /**
     * Get plugin information for the update popup
     */
    public function plugin_info($false, $action, $args) {
        if (empty($this->github_repo)) {
            return $false;
        }
        
        if (!isset($args->slug) || $args->slug !== $this->plugin_slug) {
            return $false;
        }
        
        $release = $this->get_latest_release();
        
        if (!$release) {
            return $false;
        }
        
        $info = new stdClass();
        $info->name = 'Race Roster Results';
        $info->slug = $this->plugin_slug;
        $info->version = $this->normalize_version($release['tag_name']);
        $info->author = isset($release['author']['login']) ? $release['author']['login'] : '';
        $info->author_profile = isset($release['author']['html_url']) ? $release['author']['html_url'] : '';
        $info->homepage = $release['html_url'];
        $info->requires = '5.0';
        $info->tested = get_bloginfo('version');
        $info->requires_php = '7.2';
        $info->download_link = $this->get_zip_url($release);
        
        // Parse release notes
        $body = isset($release['body']) ? $release['body'] : '';
        $info->sections = array(
            'description' => 'Race Roster Results WordPress Plugin',
            'changelog' => $this->format_changelog($body),
        );
        
        return $info;
    }
    
    /**
     * Get latest release from GitHub
     */
    private function get_latest_release() {
        $cache_key = 'rrr_github_release';
        $cached = get_transient($cache_key);
        
        if ($cached !== false) {
            return $cached;
        }
        
        $api_url = 'https://api.github.com/repos/' . $this->github_repo . '/releases/latest';
        
        $response = wp_remote_get($api_url, array(
            'timeout' => 10,
            'headers' => array(
                'Accept' => 'application/vnd.github.v3+json',
                'User-Agent' => 'WordPress-Plugin-Update-Checker',
            ),
        ));
        
        if (is_wp_error($response)) {
            return false;
        }
        
        $response_code = wp_remote_retrieve_response_code($response);
        if ($response_code !== 200) {
            return false;
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        if ($data && isset($data['tag_name'])) {
            // Cache for 12 hours
            set_transient($cache_key, $data, 12 * HOUR_IN_SECONDS);
            return $data;
        }
        
        return false;
    }
    
    /**
     * Get zip download URL from release assets
     */
    private function get_zip_url($release) {
        if (!isset($release['assets']) || !is_array($release['assets'])) {
            return false;
        }
        
        // Look for zip file in assets
        foreach ($release['assets'] as $asset) {
            if (isset($asset['browser_download_url']) && 
                pathinfo($asset['name'], PATHINFO_EXTENSION) === 'zip') {
                return $asset['browser_download_url'];
            }
        }
        
        // If no zip found, return false
        return false;
    }
    
    /**
     * Normalize version string (remove 'v' prefix if present)
     */
    private function normalize_version($version) {
        return ltrim($version, 'v');
    }
    
    /**
     * Format changelog from release body
     */
    private function format_changelog($body) {
        if (empty($body)) {
            return 'No changelog available.';
        }
        
        // Convert markdown to HTML if needed, or return as-is
        return $body;
    }
    
    /**
     * After update hook
     */
    public function after_update($upgrader_object, $options) {
        if ($options['action'] === 'update' && $options['type'] === 'plugin') {
            if (isset($options['plugins']) && in_array(RRR_PLUGIN_BASENAME, $options['plugins'])) {
                // Clear caches
                delete_transient('rrr_github_release');
            }
        }
    }
}
