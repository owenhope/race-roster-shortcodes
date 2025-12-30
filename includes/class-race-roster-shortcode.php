<?php
/**
 * Race Roster Shortcode Handler
 */

if (!defined('ABSPATH')) {
    exit;
}

class Race_Roster_Shortcode {
    
    /**
     * Constructor
     */
    public function __construct() {
        add_shortcode('race_roster_results', array($this, 'render_results_shortcode'));
        add_shortcode('race_roster_participants', array($this, 'render_participants_shortcode'));
    }
    
    /**
     * Render results shortcode
     */
    public function render_results_shortcode($atts) {
        // Parse shortcode attributes
        $atts = shortcode_atts(array(
            'event_id' => get_option('rrr_default_event_id', ''),
            'event_key' => '',
            'race_id' => '',
            'limit' => 50,
            'format' => 'table',
        ), $atts, 'race_roster_results');
        
        // If event_key is provided, get event details
        if (!empty($atts['event_key'])) {
            $event = Race_Roster_Events::get_event($atts['event_key']);
            if ($event) {
                $atts['event_id'] = $event['event_id'];
                if (empty($atts['race_id']) && !empty($event['race_id'])) {
                    $atts['race_id'] = $event['race_id'];
                }
            } else {
                return '<div class="rrr-error">' . __('Error: Invalid event key.', 'race-roster-results') . '</div>';
            }
        }
        
        // Validate event_id
        if (empty($atts['event_id'])) {
            return '<div class="rrr-error">' . __('Error: Event ID is required. Please specify event_id or event_key in the shortcode or set a default in settings.', 'race-roster-results') . '</div>';
        }
        
        // Get results from API
        $results = $this->get_results_data($atts['event_id'], $atts['race_id'], $atts['limit']);
        
        if (is_wp_error($results)) {
            return '<div class="rrr-error">' . __('Error: ', 'race-roster-results') . esc_html($results->get_error_message()) . '</div>';
        }
        
        // Render results based on format
        ob_start();
        if ($atts['format'] === 'list') {
            $this->render_list_format($results);
        } else {
            $this->render_table_format($results);
        }
        return ob_get_clean();
    }
    
    /**
     * Get results data from API
     */
    private function get_results_data($event_id, $race_id = '', $limit = 50) {
        // If race_id is specified, get specific race results
        if (!empty($race_id)) {
            // Get race segments first to understand the structure
            $segments = Race_Roster_API::get_race_segments($event_id, $race_id);
            if (is_wp_error($segments)) {
                return $segments;
            }
        }
        
        // Get results for the event
        $params = array();
        if (!empty($limit)) {
            $params['limit'] = intval($limit);
        }
        
        $results = Race_Roster_API::get_results($event_id, $params);
        
        return $results;
    }
    
    /**
     * Render table format
     */
    private function render_table_format($data) {
        if (empty($data) || !isset($data['results']) || empty($data['results'])) {
            echo '<div class="rrr-no-results">' . __('No results available.', 'race-roster-results') . '</div>';
            return;
        }
        
        $fields = isset($data['fields']) ? $data['fields'] : array();
        $results = $data['results'];
        
        echo '<div class="rrr-results-container">';
        echo '<table class="rrr-results-table">';
        echo '<thead><tr>';
        
        // Display field headers
        foreach ($fields as $field) {
            $label = isset($field['label']) ? $field['label'] : '';
            if ($field['isShownOnListing'] ?? true) {
                echo '<th>' . esc_html($label) . '</th>';
            }
        }
        
        echo '</tr></thead>';
        echo '<tbody>';
        
        // Display results
        foreach ($results as $result) {
            echo '<tr>';
            foreach ($fields as $index => $field) {
                if ($field['isShownOnListing'] ?? true) {
                    $value = $this->get_result_value($result, $index, $field);
                    echo '<td>' . esc_html($value) . '</td>';
                }
            }
            echo '</tr>';
        }
        
        echo '</tbody>';
        echo '</table>';
        echo '</div>';
    }
    
    /**
     * Render list format
     */
    private function render_list_format($data) {
        if (empty($data) || !isset($data['results']) || empty($data['results'])) {
            echo '<div class="rrr-no-results">' . __('No results available.', 'race-roster-results') . '</div>';
            return;
        }
        
        $fields = isset($data['fields']) ? $data['fields'] : array();
        $results = $data['results'];
        
        echo '<div class="rrr-results-container rrr-results-list">';
        echo '<ul class="rrr-results-list-items">';
        
        foreach ($results as $result) {
            echo '<li class="rrr-result-item">';
            foreach ($fields as $index => $field) {
                if ($field['isShownOnListing'] ?? true) {
                    $label = isset($field['label']) ? $field['label'] : '';
                    $value = $this->get_result_value($result, $index, $field);
                    echo '<span class="rrr-field"><strong>' . esc_html($label) . ':</strong> ' . esc_html($value) . '</span> ';
                }
            }
            echo '</li>';
        }
        
        echo '</ul>';
        echo '</div>';
    }
    
    /**
     * Get result value for a field
     */
    private function get_result_value($result, $index, $field) {
        if (!is_array($result)) {
            return '';
        }
        
        // Check if result has the value at the index
        if (isset($result[$index])) {
            $value = $result[$index];
            
            // Handle arrays (like categories, awards)
            if (is_array($value)) {
                return implode(', ', $value);
            }
            
            // Handle objects (like segment data)
            if (is_object($value)) {
                $value = (array) $value;
                return isset($value['value']) ? $value['value'] : '';
            }
            
            return $value;
        }
        
        // Try to find by fieldId
        $field_id = isset($field['fieldId']) ? $field['fieldId'] : '';
        if (!empty($field_id)) {
            foreach ($result as $item) {
                if (is_array($item) && isset($item['segmentId']) && isset($item['value'])) {
                    // This might be segment data, but we need the fieldId to match
                    // For now, just return the value
                }
            }
        }
        
        return '';
    }
    
    /**
     * Render participants shortcode
     */
    public function render_participants_shortcode($atts) {
        // Parse shortcode attributes
        $atts = shortcode_atts(array(
            'event_id' => get_option('rrr_default_event_id', ''),
            'event_key' => '',
            'limit' => 50,
            'format' => 'table',
            'search' => '',
            'team_id' => '',
            'product_id' => '',
        ), $atts, 'race_roster_participants');
        
        // If event_key is provided, get event details
        if (!empty($atts['event_key'])) {
            $event = Race_Roster_Events::get_event($atts['event_key']);
            if ($event) {
                $atts['event_id'] = $event['event_id'];
            } else {
                return '<div class="rrr-error">' . __('Error: Invalid event key.', 'race-roster-results') . '</div>';
            }
        }
        
        // Validate event_id
        if (empty($atts['event_id'])) {
            return '<div class="rrr-error">' . __('Error: Event ID is required. Please specify event_id or event_key in the shortcode or set a default in settings.', 'race-roster-results') . '</div>';
        }
        
        // Get participants from API
        $participants = $this->get_participants_data($atts['event_id'], $atts);
        
        if (is_wp_error($participants)) {
            return '<div class="rrr-error">' . __('Error: ', 'race-roster-results') . esc_html($participants->get_error_message()) . '</div>';
        }
        
        // Render participants based on format
        ob_start();
        if ($atts['format'] === 'list') {
            $this->render_participants_list_format($participants);
        } else {
            $this->render_participants_table_format($participants);
        }
        return ob_get_clean();
    }
    
    /**
     * Get participants data from API
     */
    private function get_participants_data($event_id, $atts) {
        $params = array();
        
        if (!empty($atts['limit'])) {
            $params['limit'] = intval($atts['limit']);
        }
        
        if (!empty($atts['search'])) {
            $params['search'] = sanitize_text_field($atts['search']);
        }
        
        if (!empty($atts['team_id'])) {
            $params['teamId'] = intval($atts['team_id']);
        }
        
        if (!empty($atts['product_id'])) {
            $params['productId'] = intval($atts['product_id']);
        }
        
        $participants = Race_Roster_API::get_participants($event_id, $params);
        
        return $participants;
    }
    
    /**
     * Render participants table format
     */
    private function render_participants_table_format($data) {
        if (empty($data) || !is_array($data) || empty($data)) {
            echo '<div class="rrr-no-results">' . __('No participants available.', 'race-roster-results') . '</div>';
            return;
        }
        
        // Handle both array of participants and object with participants property
        $participants = isset($data['participants']) ? $data['participants'] : $data;
        
        if (empty($participants) || !is_array($participants)) {
            echo '<div class="rrr-no-results">' . __('No participants available.', 'race-roster-results') . '</div>';
            return;
        }
        
        echo '<div class="rrr-results-container">';
        echo '<table class="rrr-results-table rrr-participants-table">';
        echo '<thead><tr>';
        echo '<th>' . __('Bib', 'race-roster-results') . '</th>';
        echo '<th>' . __('First Name', 'race-roster-results') . '</th>';
        echo '<th>' . __('Last Name', 'race-roster-results') . '</th>';
        echo '<th>' . __('Email', 'race-roster-results') . '</th>';
        echo '<th>' . __('Team', 'race-roster-results') . '</th>';
        echo '<th>' . __('Status', 'race-roster-results') . '</th>';
        echo '</tr></thead>';
        echo '<tbody>';
        
        foreach ($participants as $participant) {
            if (!is_array($participant)) {
                continue;
            }
            
            echo '<tr>';
            echo '<td>' . esc_html($participant['bib'] ?? $participant['bibNumber'] ?? '') . '</td>';
            echo '<td>' . esc_html($participant['firstName'] ?? $participant['first_name'] ?? '') . '</td>';
            echo '<td>' . esc_html($participant['lastName'] ?? $participant['last_name'] ?? '') . '</td>';
            echo '<td>' . esc_html($participant['email'] ?? '') . '</td>';
            echo '<td>' . esc_html($participant['teamName'] ?? $participant['team_name'] ?? $participant['team'] ?? '') . '</td>';
            echo '<td>' . esc_html($participant['status'] ?? $participant['registrationStatus'] ?? '') . '</td>';
            echo '</tr>';
        }
        
        echo '</tbody>';
        echo '</table>';
        echo '</div>';
    }
    
    /**
     * Render participants list format
     */
    private function render_participants_list_format($data) {
        if (empty($data) || !is_array($data) || empty($data)) {
            echo '<div class="rrr-no-results">' . __('No participants available.', 'race-roster-results') . '</div>';
            return;
        }
        
        // Handle both array of participants and object with participants property
        $participants = isset($data['participants']) ? $data['participants'] : $data;
        
        if (empty($participants) || !is_array($participants)) {
            echo '<div class="rrr-no-results">' . __('No participants available.', 'race-roster-results') . '</div>';
            return;
        }
        
        echo '<div class="rrr-results-container rrr-results-list">';
        echo '<ul class="rrr-results-list-items">';
        
        foreach ($participants as $participant) {
            if (!is_array($participant)) {
                continue;
            }
            
            echo '<li class="rrr-result-item">';
            
            $bib = $participant['bib'] ?? $participant['bibNumber'] ?? '';
            $first_name = $participant['firstName'] ?? $participant['first_name'] ?? '';
            $last_name = $participant['lastName'] ?? $participant['last_name'] ?? '';
            $email = $participant['email'] ?? '';
            $team = $participant['teamName'] ?? $participant['team_name'] ?? $participant['team'] ?? '';
            $status = $participant['status'] ?? $participant['registrationStatus'] ?? '';
            
            if (!empty($bib)) {
                echo '<span class="rrr-field"><strong>' . __('Bib', 'race-roster-results') . ':</strong> ' . esc_html($bib) . '</span> ';
            }
            if (!empty($first_name) || !empty($last_name)) {
                echo '<span class="rrr-field"><strong>' . __('Name', 'race-roster-results') . ':</strong> ' . esc_html(trim($first_name . ' ' . $last_name)) . '</span> ';
            }
            if (!empty($email)) {
                echo '<span class="rrr-field"><strong>' . __('Email', 'race-roster-results') . ':</strong> ' . esc_html($email) . '</span> ';
            }
            if (!empty($team)) {
                echo '<span class="rrr-field"><strong>' . __('Team', 'race-roster-results') . ':</strong> ' . esc_html($team) . '</span> ';
            }
            if (!empty($status)) {
                echo '<span class="rrr-field"><strong>' . __('Status', 'race-roster-results') . ':</strong> ' . esc_html($status) . '</span> ';
            }
            
            echo '</li>';
        }
        
        echo '</ul>';
        echo '</div>';
    }
}

