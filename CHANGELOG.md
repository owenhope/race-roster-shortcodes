# Changelog

All notable changes to the Race Roster Results plugin will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2025-01-XX

### Added
- Initial release of Race Roster Results WordPress Plugin
- OAuth2 authentication with automatic token refresh
- Event management system with admin interface
- Multiple shortcodes:
  - `[race_roster_results]` - Display race results
  - `[race_roster_participants]` - Display participants list
- Admin pages:
  - Events management page (table view)
  - Add/Edit Event page
  - Settings page for API credentials
- Automatic shortcode generation for saved events
- Support for event_key parameter in shortcodes
- Click-to-copy shortcode functionality
- Responsive table and list display formats
- Filtering and search capabilities for participants
- Error handling and user-friendly messages
- CSS styling for results display
- Support for multiple events with unique keys
- Version tracking system

### Features
- Create, edit, and delete events
- Generate shortcodes automatically for each event
- Filter participants by team, product, or search term
- Display results in table or list format
- Support for multiple races per event
- Token caching for improved performance

