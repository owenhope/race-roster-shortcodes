<?php
/**
 * Race Roster OAuth2 Authentication Handler
 */

if (!defined('ABSPATH')) {
    exit;
}

class Race_Roster_Auth {
    
    /**
     * OAuth authorize URL
     */
    const OAUTH_AUTHORIZE_URL = 'https://raceroster.com/oauth/authorize';
    
    /**
     * OAuth token URL
     */
    const OAUTH_TOKEN_URL = 'https://raceroster.com/oauth/token';
    
    /**
     * Get access token from stored credentials
     */
    public static function get_access_token() {
        $client_id = get_option('rrr_client_id');
        $client_secret = get_option('rrr_client_secret');
        $access_token = get_transient('rrr_access_token');
        $refresh_token = get_option('rrr_refresh_token');
        
        // If we have a valid access token, return it
        if ($access_token) {
            return $access_token;
        }
        
        // If we have a refresh token, try to refresh
        if ($refresh_token && $client_id && $client_secret) {
            $new_token = self::refresh_access_token($refresh_token, $client_id, $client_secret);
            if ($new_token) {
                return $new_token;
            }
        }
        
        // Otherwise, try to get a new token
        if ($client_id && $client_secret) {
            $new_token = self::request_access_token($client_id, $client_secret);
            if ($new_token) {
                return $new_token;
            }
        }
        
        return false;
    }
    
    /**
     * Request new access token using client credentials
     */
    private static function request_access_token($client_id, $client_secret) {
        $response = wp_remote_post(self::OAUTH_TOKEN_URL, array(
            'body' => array(
                'grant_type' => 'client_credentials',
                'client_id' => $client_id,
                'client_secret' => $client_secret,
            ),
            'headers' => array(
                'Content-Type' => 'application/x-www-form-urlencoded',
            ),
        ));
        
        if (is_wp_error($response)) {
            return false;
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        if (isset($data['access_token'])) {
            // Store access token (typically expires in 1 hour, store for 55 minutes)
            $expires_in = isset($data['expires_in']) ? intval($data['expires_in']) : 3300;
            set_transient('rrr_access_token', $data['access_token'], $expires_in - 300);
            
            // Store refresh token if provided
            if (isset($data['refresh_token'])) {
                update_option('rrr_refresh_token', $data['refresh_token']);
            }
            
            return $data['access_token'];
        }
        
        return false;
    }
    
    /**
     * Refresh access token using refresh token
     */
    private static function refresh_access_token($refresh_token, $client_id, $client_secret) {
        $response = wp_remote_post(self::OAUTH_TOKEN_URL, array(
            'body' => array(
                'grant_type' => 'refresh_token',
                'refresh_token' => $refresh_token,
                'client_id' => $client_id,
                'client_secret' => $client_secret,
            ),
            'headers' => array(
                'Content-Type' => 'application/x-www-form-urlencoded',
            ),
        ));
        
        if (is_wp_error($response)) {
            return false;
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        if (isset($data['access_token'])) {
            // Store access token
            $expires_in = isset($data['expires_in']) ? intval($data['expires_in']) : 3300;
            set_transient('rrr_access_token', $data['access_token'], $expires_in - 300);
            
            // Update refresh token if new one provided
            if (isset($data['refresh_token'])) {
                update_option('rrr_refresh_token', $data['refresh_token']);
            }
            
            return $data['access_token'];
        }
        
        return false;
    }
    
    /**
     * Clear stored tokens
     */
    public static function clear_tokens() {
        delete_transient('rrr_access_token');
        delete_option('rrr_refresh_token');
    }
}

