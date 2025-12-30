<?php
/**
 * Race Roster API Client
 */

if (!defined('ABSPATH')) {
    exit;
}

class Race_Roster_API {
    
    /**
     * Base API URL
     */
    const API_BASE_URL = 'https://raceroster.com/api/v1';
    
    /**
     * Get API response
     */
    private static function request($endpoint, $method = 'GET', $body = null) {
        $access_token = Race_Roster_Auth::get_access_token();
        
        if (!$access_token) {
            return new WP_Error('no_token', 'Unable to obtain access token. Please check your API credentials.');
        }
        
        $url = self::API_BASE_URL . $endpoint;
        
        $args = array(
            'method' => $method,
            'headers' => array(
                'Authorization' => 'Bearer ' . $access_token,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ),
            'timeout' => 30,
        );
        
        if ($body && in_array($method, array('POST', 'PUT', 'PATCH'))) {
            $args['body'] = json_encode($body);
        }
        
        $response = wp_remote_request($url, $args);
        
        if (is_wp_error($response)) {
            return $response;
        }
        
        $response_code = wp_remote_retrieve_response_code($response);
        $response_body = wp_remote_retrieve_body($response);
        $data = json_decode($response_body, true);
        
        // Handle error responses
        if ($response_code >= 400) {
            $error_message = isset($data['message']) ? $data['message'] : 'API request failed';
            return new WP_Error('api_error', $error_message, array('status' => $response_code));
        }
        
        return $data;
    }
    
    /**
     * Get list of events
     */
    public static function get_events($params = array()) {
        $query_string = !empty($params) ? '?' . http_build_query($params) : '';
        return self::request('/events' . $query_string);
    }
    
    /**
     * Get single event
     */
    public static function get_event($event_id) {
        return self::request('/events/' . intval($event_id));
    }
    
    /**
     * Get results for an event
     */
    public static function get_results($event_id, $params = array()) {
        $query_string = !empty($params) ? '?' . http_build_query($params) : '';
        return self::request('/events/' . intval($event_id) . '/results' . $query_string);
    }
    
    /**
     * Get results races for an event
     */
    public static function get_results_races($event_id) {
        return self::request('/events/' . intval($event_id) . '/results/races');
    }
    
    /**
     * Get race segments
     */
    public static function get_race_segments($event_id, $race_id) {
        return self::request('/events/' . intval($event_id) . '/results/races/' . intval($race_id) . '/segments');
    }
    
    /**
     * Get distances
     */
    public static function get_distances($event_id) {
        return self::request('/events/' . intval($event_id) . '/results/distances');
    }
    
    /**
     * Get list of participants for an event
     */
    public static function get_participants($event_id, $params = array()) {
        $query_string = !empty($params) ? '?' . http_build_query($params) : '';
        return self::request('/events/' . intval($event_id) . '/participants' . $query_string);
    }
    
    /**
     * Get single participant
     */
    public static function get_participant($event_id, $participant_id) {
        return self::request('/events/' . intval($event_id) . '/participants/' . intval($participant_id));
    }
}

