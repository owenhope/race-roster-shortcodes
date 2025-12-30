<?php
/**
 * Race Roster Admin Settings
 */

if (!defined('ABSPATH')) {
    exit;
}

class Race_Roster_Admin {
    
    /**
     * Constructor
     */
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_menu_page(
            __('Race Roster', 'race-roster-results'),
            __('Race Roster', 'race-roster-results'),
            'manage_options',
            'race-roster-results',
            array($this, 'render_events_page'),
            'dashicons-groups',
            30
        );
        
        add_submenu_page(
            'race-roster-results',
            __('Events', 'race-roster-results'),
            __('Events', 'race-roster-results'),
            'manage_options',
            'race-roster-results',
            array($this, 'render_events_page')
        );
        
        add_submenu_page(
            'race-roster-results',
            __('Add Event', 'race-roster-results'),
            __('Add Event', 'race-roster-results'),
            'manage_options',
            'race-roster-add-event',
            array($this, 'render_add_event_page')
        );
        
        add_submenu_page(
            'race-roster-results',
            __('Settings', 'race-roster-results'),
            __('Settings', 'race-roster-results'),
            'manage_options',
            'race-roster-settings',
            array($this, 'render_settings_page')
        );
    }
    
    /**
     * Register settings
     */
    public function register_settings() {
        register_setting('rrr_settings', 'rrr_client_id');
        register_setting('rrr_settings', 'rrr_client_secret');
        register_setting('rrr_settings', 'rrr_default_event_id');
        register_setting('rrr_settings', 'rrr_github_repo');
        
        add_settings_section(
            'rrr_credentials_section',
            __('API Credentials', 'race-roster-results'),
            array($this, 'render_credentials_section'),
            'race-roster-results'
        );
        
        add_settings_field(
            'rrr_client_id',
            __('Client ID', 'race-roster-results'),
            array($this, 'render_client_id_field'),
            'race-roster-results',
            'rrr_credentials_section'
        );
        
        add_settings_field(
            'rrr_client_secret',
            __('Client Secret', 'race-roster-results'),
            array($this, 'render_client_secret_field'),
            'race-roster-results',
            'rrr_credentials_section'
        );
        
        add_settings_field(
            'rrr_default_event_id',
            __('Default Event ID', 'race-roster-results'),
            array($this, 'render_default_event_id_field'),
            'race-roster-results',
            'rrr_credentials_section'
        );
        
        add_settings_section(
            'rrr_updates_section',
            __('Automatic Updates (GitHub)', 'race-roster-results'),
            array($this, 'render_updates_section'),
            'race-roster-results'
        );
        
        add_settings_field(
            'rrr_github_repo',
            __('GitHub Repository', 'race-roster-results'),
            array($this, 'render_github_repo_field'),
            'race-roster-results',
            'rrr_updates_section'
        );
    }
    
    /**
     * Render credentials section
     */
    public function render_credentials_section() {
        echo '<p>' . __('Enter your Race Roster API credentials. You can obtain these from your Race Roster account.', 'race-roster-results') . '</p>';
        echo '<p><strong>' . __('How to get your credentials:', 'race-roster-results') . '</strong></p>';
        echo '<ol>';
        echo '<li>' . __('Log in to your Race Roster account at', 'race-roster-results') . ' <a href="https://raceroster.com" target="_blank">raceroster.com</a></li>';
        echo '<li>' . __('Navigate to your Dashboard', 'race-roster-results') . '</li>';
        echo '<li>' . __('Look for <strong>API Settings</strong> (may be under Account → API Settings, or Settings → API)', 'race-roster-results') . '</li>';
        echo '<li>' . __('Create a new OAuth client to generate your Client ID and Client Secret', 'race-roster-results') . '</li>';
        echo '</ol>';
        echo '<p class="description">' . __('<strong>Note:</strong> If you cannot find API Settings, your account may need API access enabled. Contact Race Roster support for assistance.', 'race-roster-results') . '</p>';
        echo '<p><a href="https://developers.raceroster.com/docs/api/results/#section/I.-General-information" target="_blank">' . __('View Race Roster API Documentation', 'race-roster-results') . '</a></p>';
    }
    
    /**
     * Render client ID field
     */
    public function render_client_id_field() {
        $value = get_option('rrr_client_id', '');
        echo '<input type="text" name="rrr_client_id" value="' . esc_attr($value) . '" class="regular-text" />';
        echo '<p class="description">' . __('Your Race Roster API Client ID', 'race-roster-results') . '</p>';
    }
    
    /**
     * Render client secret field
     */
    public function render_client_secret_field() {
        $value = get_option('rrr_client_secret', '');
        echo '<input type="password" name="rrr_client_secret" value="' . esc_attr($value) . '" class="regular-text" />';
        echo '<p class="description">' . __('Your Race Roster API Client Secret', 'race-roster-results') . '</p>';
    }
    
    /**
     * Render default event ID field
     */
    public function render_default_event_id_field() {
        $value = get_option('rrr_default_event_id', '');
        echo '<input type="number" name="rrr_default_event_id" value="' . esc_attr($value) . '" class="regular-text" />';
        echo '<p class="description">' . __('Default Event ID to use if not specified in shortcode', 'race-roster-results') . '</p>';
    }
    
    /**
     * Render updates section
     */
    public function render_updates_section() {
        echo '<p>' . __('Configure automatic updates from GitHub Releases. Enter your GitHub repository in the format: username/repository', 'race-roster-results') . '</p>';
        echo '<p class="description">' . __('Example: <code>yourusername/race-roster-results</code>', 'race-roster-results') . '</p>';
    }
    
    /**
     * Render GitHub repo field
     */
    public function render_github_repo_field() {
        $value = get_option('rrr_github_repo', '');
        echo '<input type="text" name="rrr_github_repo" value="' . esc_attr($value) . '" class="regular-text" placeholder="username/repository" />';
        echo '<p class="description">' . __('GitHub repository in format: username/repository (e.g., yourusername/race-roster-results)', 'race-roster-results') . '</p>';
        echo '<p class="description"><strong>' . __('Current Version:', 'race-roster-results') . '</strong> ' . RRR_VERSION . '</p>';
        if (!empty($value)) {
            $repo_url = 'https://github.com/' . esc_attr($value);
            echo '<p class="description">' . __('Repository:', 'race-roster-results') . ' <a href="' . esc_url($repo_url) . '" target="_blank">' . esc_html($repo_url) . '</a></p>';
        }
    }
    
    /**
     * Render add/edit event page
     */
    public function render_add_event_page() {
        if (!current_user_can('manage_options')) {
            return;
        }
        
        // Get event to edit
        $edit_event = null;
        $edit_key = null;
        if (isset($_GET['edit']) && !empty($_GET['edit'])) {
            $edit_key = sanitize_text_field($_GET['edit']);
            $edit_event = Race_Roster_Events::get_event($edit_key);
        }
        
        // Handle form submissions
        if (isset($_POST['rrr_action'])) {
            check_admin_referer('rrr_events_action');
            
            $action = sanitize_text_field($_POST['rrr_action']);
            
            if ($action === 'add' || $action === 'edit') {
                $name = sanitize_text_field($_POST['event_name']);
                $event_id = intval($_POST['event_id']);
                $race_id = !empty($_POST['race_id']) ? intval($_POST['race_id']) : '';
                
                if (empty($name) || empty($event_id)) {
                    echo '<div class="notice notice-error"><p>' . __('Error: Event name and Event ID are required.', 'race-roster-results') . '</p></div>';
                } else {
                    if ($action === 'add') {
                        $key = Race_Roster_Events::generate_key($name);
                        Race_Roster_Events::save_event($key, array(
                            'name' => $name,
                            'event_id' => $event_id,
                            'race_id' => $race_id,
                        ));
                        // Redirect to events list after successful add
                        wp_redirect(admin_url('admin.php?page=race-roster-results&added=1'));
                        exit;
                    } else {
                        $key = sanitize_text_field($_POST['event_key']);
                        Race_Roster_Events::update_event($key, array(
                            'name' => $name,
                            'event_id' => $event_id,
                            'race_id' => $race_id,
                        ));
                        // Redirect to events list after successful update
                        wp_redirect(admin_url('admin.php?page=race-roster-results&updated=1'));
                        exit;
                    }
                }
            }
        }
        
        ?>
        <div class="wrap">
            <h1><?php echo $edit_event ? __('Edit Event', 'race-roster-results') : __('Add New Event', 'race-roster-results'); ?></h1>
            <p class="description"><?php printf(__('Plugin Version: %s', 'race-roster-results'), RRR_VERSION); ?></p>
            
            <p>
                <a href="<?php echo admin_url('admin.php?page=race-roster-results'); ?>" class="button">
                    <?php _e('← Back to Events', 'race-roster-results'); ?>
                </a>
            </p>
            
            <form method="post" action="">
                <?php wp_nonce_field('rrr_events_action'); ?>
                <input type="hidden" name="rrr_action" value="<?php echo $edit_event ? 'edit' : 'add'; ?>">
                <?php if ($edit_event): ?>
                    <input type="hidden" name="event_key" value="<?php echo esc_attr($edit_key); ?>">
                <?php endif; ?>
                
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="event_name"><?php _e('Event Name', 'race-roster-results'); ?></label>
                        </th>
                        <td>
                            <input type="text" name="event_name" id="event_name" value="<?php echo $edit_event ? esc_attr($edit_event['name']) : ''; ?>" class="regular-text" required />
                            <p class="description"><?php _e('A friendly name for this event (e.g., "2024 Marathon")', 'race-roster-results'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="event_id"><?php _e('Event ID', 'race-roster-results'); ?></label>
                        </th>
                        <td>
                            <input type="number" name="event_id" id="event_id" value="<?php echo $edit_event ? esc_attr($edit_event['event_id']) : ''; ?>" class="regular-text" required />
                            <p class="description"><?php _e('The Race Roster Event ID', 'race-roster-results'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="race_id"><?php _e('Race ID (Optional)', 'race-roster-results'); ?></label>
                        </th>
                        <td>
                            <input type="number" name="race_id" id="race_id" value="<?php echo $edit_event && !empty($edit_event['race_id']) ? esc_attr($edit_event['race_id']) : ''; ?>" class="regular-text" />
                            <p class="description"><?php _e('Specific race ID if this event has multiple races', 'race-roster-results'); ?></p>
                        </td>
                    </tr>
                </table>
                
                <p class="submit">
                    <input type="submit" name="submit" class="button button-primary" value="<?php echo $edit_event ? __('Update Event', 'race-roster-results') : __('Add Event', 'race-roster-results'); ?>">
                    <a href="<?php echo admin_url('admin.php?page=race-roster-results'); ?>" class="button"><?php _e('Cancel', 'race-roster-results'); ?></a>
                </p>
            </form>
        </div>
        <?php
    }
    
    /**
     * Render events management page
     */
    public function render_events_page() {
        if (!current_user_can('manage_options')) {
            return;
        }
        
        // Show success messages
        if (isset($_GET['added']) && $_GET['added'] == '1') {
            echo '<div class="notice notice-success is-dismissible"><p>' . __('Event added successfully!', 'race-roster-results') . '</p></div>';
        }
        if (isset($_GET['updated']) && $_GET['updated'] == '1') {
            echo '<div class="notice notice-success is-dismissible"><p>' . __('Event updated successfully!', 'race-roster-results') . '</p></div>';
        }
        
        // Handle delete action
        if (isset($_POST['rrr_action']) && $_POST['rrr_action'] === 'delete') {
            check_admin_referer('rrr_events_action');
            $key = sanitize_text_field($_POST['event_key']);
            if (Race_Roster_Events::delete_event($key)) {
                echo '<div class="notice notice-success is-dismissible"><p>' . __('Event deleted successfully!', 'race-roster-results') . '</p></div>';
            } else {
                echo '<div class="notice notice-error is-dismissible"><p>' . __('Error: Could not delete event.', 'race-roster-results') . '</p></div>';
            }
        }
        
        // Get all events
        $events = Race_Roster_Events::get_all_events();
        
        ?>
        <div class="wrap">
            <h1><?php _e('Race Roster Events', 'race-roster-results'); ?></h1>
            <p class="description"><?php printf(__('Plugin Version: %s', 'race-roster-results'), RRR_VERSION); ?></p>
            
            <p>
                <a href="<?php echo admin_url('admin.php?page=race-roster-add-event'); ?>" class="button button-primary">
                    <?php _e('+ Add New Event', 'race-roster-results'); ?>
                </a>
            </p>
            
            <?php if (empty($events)): ?>
                <p><?php _e('No events saved yet.', 'race-roster-results'); ?> <a href="<?php echo admin_url('admin.php?page=race-roster-add-event'); ?>"><?php _e('Add your first event', 'race-roster-results'); ?></a>.</p>
            <?php else: ?>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th><?php _e('Event Name', 'race-roster-results'); ?></th>
                            <th><?php _e('Event ID', 'race-roster-results'); ?></th>
                            <th><?php _e('Race ID', 'race-roster-results'); ?></th>
                            <th><?php _e('Results Shortcode', 'race-roster-results'); ?></th>
                            <th><?php _e('Participants Shortcode', 'race-roster-results'); ?></th>
                            <th><?php _e('Actions', 'race-roster-results'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($events as $key => $event): ?>
                            <tr>
                                <td><strong><?php echo esc_html($event['name']); ?></strong></td>
                                <td><?php echo esc_html($event['event_id']); ?></td>
                                <td><?php echo !empty($event['race_id']) ? esc_html($event['race_id']) : '—'; ?></td>
                                <td>
                                    <code style="font-size: 11px; background: #f0f0f0; padding: 3px 6px; border-radius: 3px; cursor: pointer;" onclick="copyToClipboard(this)" title="Click to copy">
                                        <?php echo esc_html(Race_Roster_Events::get_results_shortcode($key)); ?>
                                    </code>
                                </td>
                                <td>
                                    <code style="font-size: 11px; background: #f0f0f0; padding: 3px 6px; border-radius: 3px; cursor: pointer;" onclick="copyToClipboard(this)" title="Click to copy">
                                        <?php echo esc_html(Race_Roster_Events::get_participants_shortcode($key)); ?>
                                    </code>
                                </td>
                                <td>
                                    <a href="<?php echo admin_url('admin.php?page=race-roster-add-event&edit=' . urlencode($key)); ?>" class="button button-small"><?php _e('Edit', 'race-roster-results'); ?></a>
                                    <form method="post" action="" style="display: inline;" onsubmit="return confirm('<?php _e('Are you sure you want to delete this event?', 'race-roster-results'); ?>');">
                                        <?php wp_nonce_field('rrr_events_action'); ?>
                                        <input type="hidden" name="rrr_action" value="delete">
                                        <input type="hidden" name="event_key" value="<?php echo esc_attr($key); ?>">
                                        <input type="submit" class="button button-small button-link-delete" value="<?php _e('Delete', 'race-roster-results'); ?>">
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <script>
                function copyToClipboard(element) {
                    const text = element.textContent.trim();
                    navigator.clipboard.writeText(text).then(function() {
                        const originalText = element.textContent;
                        element.textContent = '<?php _e('Copied!', 'race-roster-results'); ?>';
                        element.style.background = '#d4edda';
                        setTimeout(function() {
                            element.textContent = originalText;
                            element.style.background = '#f0f0f0';
                        }, 2000);
                    });
                }
                </script>
            <?php endif; ?>
        </div>
        <?php
    }
    
    /**
     * Render settings page
     */
    public function render_settings_page() {
        if (!current_user_can('manage_options')) {
            return;
        }
        
        // Handle token clearing
        if (isset($_POST['clear_tokens']) && check_admin_referer('rrr_clear_tokens')) {
            Race_Roster_Auth::clear_tokens();
            echo '<div class="notice notice-success"><p>' . __('Tokens cleared successfully.', 'race-roster-results') . '</p></div>';
        }
        
        // Test API connection
        if (isset($_POST['test_connection']) && check_admin_referer('rrr_test_connection')) {
            $this->test_api_connection();
        }
        
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            <p class="description"><?php printf(__('Plugin Version: %s', 'race-roster-results'), RRR_VERSION); ?></p>
            <form action="options.php" method="post">
                <?php
                settings_fields('rrr_settings');
                do_settings_sections('race-roster-results');
                submit_button(__('Save Settings', 'race-roster-results'));
                ?>
            </form>
            
            <hr>
            
            <h2><?php _e('Tools', 'race-roster-results'); ?></h2>
            
            <form method="post" action="">
                <?php wp_nonce_field('rrr_test_connection'); ?>
                <p>
                    <input type="submit" name="test_connection" class="button" value="<?php _e('Test API Connection', 'race-roster-results'); ?>" />
                    <span class="description"><?php _e('Test your API credentials by attempting to connect to Race Roster API.', 'race-roster-results'); ?></span>
                </p>
            </form>
            
            <form method="post" action="">
                <?php wp_nonce_field('rrr_clear_tokens'); ?>
                <p>
                    <input type="submit" name="clear_tokens" class="button" value="<?php _e('Clear Stored Tokens', 'race-roster-results'); ?>" />
                    <span class="description"><?php _e('Clear cached access tokens. This will force a new token request on the next API call.', 'race-roster-results'); ?></span>
                </p>
            </form>
            
            <hr>
            
            <h2><?php _e('Quick Links', 'race-roster-results'); ?></h2>
            <p>
                <a href="<?php echo admin_url('admin.php?page=race-roster-results'); ?>" class="button button-primary">
                    <?php _e('Manage Events & Get Shortcodes', 'race-roster-results'); ?>
                </a>
            </p>
            <p class="description">
                <?php _e('Go to the Events page to create and manage events. Each event automatically generates shortcodes that you can copy and use.', 'race-roster-results'); ?>
            </p>
            
            <hr>
            
            <h2><?php _e('Shortcode Usage', 'race-roster-results'); ?></h2>
            <p class="description">
                <?php _e('The easiest way to get shortcodes is to create events on the Events page. However, you can also use shortcodes directly with event_id or event_key parameters.', 'race-roster-results'); ?>
            </p>
            
            <h3><?php _e('Results Shortcode', 'race-roster-results'); ?></h3>
            <p><?php _e('Using event_key (recommended - from saved events):', 'race-roster-results'); ?></p>
            <code>[race_roster_results event_key="event-name"]</code>
            <p><?php _e('Or using event_id directly:', 'race-roster-results'); ?></p>
            <code>[race_roster_results event_id="123"]</code>
            <p class="description">
                <?php _e('Parameters:', 'race-roster-results'); ?><br>
                - <strong>event_key</strong>: <?php _e('Key from a saved event (recommended)', 'race-roster-results'); ?><br>
                - <strong>event_id</strong>: <?php _e('The Race Roster event ID (optional if default is set)', 'race-roster-results'); ?><br>
                - <strong>race_id</strong>: <?php _e('Specific race ID to display (optional)', 'race-roster-results'); ?><br>
                - <strong>limit</strong>: <?php _e('Number of results to display (default: 50)', 'race-roster-results'); ?><br>
                - <strong>format</strong>: <?php _e('Display format: table, list (default: table)', 'race-roster-results'); ?>
            </p>
            
            <h3><?php _e('Participants Shortcode', 'race-roster-results'); ?></h3>
            <p><?php _e('Using event_key (recommended - from saved events):', 'race-roster-results'); ?></p>
            <code>[race_roster_participants event_key="event-name"]</code>
            <p><?php _e('Or using event_id directly:', 'race-roster-results'); ?></p>
            <code>[race_roster_participants event_id="123"]</code>
            <p class="description">
                <?php _e('Parameters:', 'race-roster-results'); ?><br>
                - <strong>event_key</strong>: <?php _e('Key from a saved event (recommended)', 'race-roster-results'); ?><br>
                - <strong>event_id</strong>: <?php _e('The Race Roster event ID (optional if default is set)', 'race-roster-results'); ?><br>
                - <strong>limit</strong>: <?php _e('Number of participants to display (default: 50)', 'race-roster-results'); ?><br>
                - <strong>format</strong>: <?php _e('Display format: table, list (default: table)', 'race-roster-results'); ?><br>
                - <strong>search</strong>: <?php _e('Search term to filter participants (optional)', 'race-roster-results'); ?><br>
                - <strong>team_id</strong>: <?php _e('Filter by team ID (optional)', 'race-roster-results'); ?><br>
                - <strong>product_id</strong>: <?php _e('Filter by product ID (optional)', 'race-roster-results'); ?>
            </p>
        </div>
        <?php
    }
    
    /**
     * Test API connection
     */
    private function test_api_connection() {
        $events = Race_Roster_API::get_events();
        
        if (is_wp_error($events)) {
            echo '<div class="notice notice-error"><p><strong>' . __('Connection Failed:', 'race-roster-results') . '</strong> ' . esc_html($events->get_error_message()) . '</p></div>';
        } else {
            echo '<div class="notice notice-success"><p><strong>' . __('Connection Successful!', 'race-roster-results') . '</strong> ' . __('API credentials are working correctly.', 'race-roster-results') . '</p></div>';
        }
    }
}

