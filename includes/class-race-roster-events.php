<?php
/**
 * Race Roster Events Manager
 */

if (!defined('ABSPATH')) {
    exit;
}

class Race_Roster_Events {
    
    /**
     * Option name for storing events
     */
    const OPTION_NAME = 'rrr_saved_events';
    
    /**
     * Get all saved events
     */
    public static function get_all_events() {
        $events = get_option(self::OPTION_NAME, array());
        return is_array($events) ? $events : array();
    }
    
    /**
     * Get a single event by key
     */
    public static function get_event($key) {
        $events = self::get_all_events();
        return isset($events[$key]) ? $events[$key] : false;
    }
    
    /**
     * Save an event
     */
    public static function save_event($key, $data) {
        $events = self::get_all_events();
        $events[$key] = array(
            'name' => sanitize_text_field($data['name']),
            'event_id' => intval($data['event_id']),
            'race_id' => !empty($data['race_id']) ? intval($data['race_id']) : '',
            'created' => current_time('mysql'),
            'updated' => current_time('mysql'),
        );
        return update_option(self::OPTION_NAME, $events);
    }
    
    /**
     * Update an event
     */
    public static function update_event($key, $data) {
        $events = self::get_all_events();
        if (!isset($events[$key])) {
            return false;
        }
        
        $events[$key]['name'] = sanitize_text_field($data['name']);
        $events[$key]['event_id'] = intval($data['event_id']);
        $events[$key]['race_id'] = !empty($data['race_id']) ? intval($data['race_id']) : '';
        $events[$key]['updated'] = current_time('mysql');
        
        return update_option(self::OPTION_NAME, $events);
    }
    
    /**
     * Delete an event
     */
    public static function delete_event($key) {
        $events = self::get_all_events();
        if (!isset($events[$key])) {
            return false;
        }
        
        unset($events[$key]);
        return update_option(self::OPTION_NAME, $events);
    }
    
    /**
     * Generate a unique key from event name
     */
    public static function generate_key($name) {
        $key = sanitize_title($name);
        $events = self::get_all_events();
        $original_key = $key;
        $counter = 1;
        
        while (isset($events[$key])) {
            $key = $original_key . '-' . $counter;
            $counter++;
        }
        
        return $key;
    }
    
    /**
     * Get shortcode for results
     */
    public static function get_results_shortcode($key, $format = 'table', $limit = 50) {
        $event = self::get_event($key);
        if (!$event) {
            return '';
        }
        
        $shortcode = '[race_roster_results event_key="' . esc_attr($key) . '"';
        if ($format !== 'table') {
            $shortcode .= ' format="' . esc_attr($format) . '"';
        }
        if ($limit != 50) {
            $shortcode .= ' limit="' . intval($limit) . '"';
        }
        if (!empty($event['race_id'])) {
            $shortcode .= ' race_id="' . intval($event['race_id']) . '"';
        }
        $shortcode .= ']';
        
        return $shortcode;
    }
    
    /**
     * Get shortcode for participants
     */
    public static function get_participants_shortcode($key, $format = 'table', $limit = 50) {
        $event = self::get_event($key);
        if (!$event) {
            return '';
        }
        
        $shortcode = '[race_roster_participants event_key="' . esc_attr($key) . '"';
        if ($format !== 'table') {
            $shortcode .= ' format="' . esc_attr($format) . '"';
        }
        if ($limit != 50) {
            $shortcode .= ' limit="' . intval($limit) . '"';
        }
        $shortcode .= ']';
        
        return $shortcode;
    }
}

