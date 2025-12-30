# Race Roster Results WordPress Plugin

**Version:** 1.0.0

A WordPress plugin that displays Race Roster event results via shortcode using the Race Roster API.

## Installation

1. Upload the `Race Roster` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to Settings > Race Roster and enter your API credentials

## Configuration

1. Navigate to **Race Roster > Settings** in your WordPress admin
2. Enter your **Client ID** and **Client Secret** from your Race Roster account
3. Optionally set a **Default Event ID** to use if not specified in shortcodes
4. Click **Save Settings**
5. Use the **Test API Connection** button to verify your credentials

## Event Management

The plugin includes an event management system that makes it easy to create and manage multiple events, with automatically generated shortcodes for each.

### Creating Events

1. Navigate to **Race Roster > Events** in your WordPress admin
2. Fill in the form:
   - **Event Name**: A friendly name (e.g., "2024 Marathon")
   - **Event ID**: The Race Roster Event ID
   - **Race ID** (optional): Specific race ID if the event has multiple races
3. Click **Add Event**
4. The plugin will automatically generate shortcodes for both Results and Participants

### Using Generated Shortcodes

Once you create an event, you'll see two shortcodes in the events table:

- **Results Shortcode**: `[race_roster_results event_key="event-name"]`
- **Participants Shortcode**: `[race_roster_participants event_key="event-name"]`

Simply click on any shortcode to copy it to your clipboard, then paste it into your posts or pages.

### Managing Events

- **Edit**: Click the Edit button to modify an event's details
- **Delete**: Click Delete to remove an event (this won't affect your Race Roster account)

## Usage

### Using Saved Events (Recommended)

The easiest way to use shortcodes is to create events in the admin panel. Each event automatically generates shortcodes:

```
[race_roster_results event_key="event-name"]
[race_roster_participants event_key="event-name"]
```

### Results Shortcode

Display race results using the `[race_roster_results]` shortcode.

#### Basic Usage

Using event_key (from saved events):

```
[race_roster_results event_key="event-name"]
```

Or using event_id directly:

```
[race_roster_results event_id="123"]
```

#### Parameters

- **event_key** (recommended): Key from a saved event
- **event_id**: The Race Roster event ID. If not specified, uses the default from settings.
- **race_id** (optional): Specific race ID to display
- **limit** (optional): Number of results to display (default: 50)
- **format** (optional): Display format - `table` or `list` (default: `table`)

#### Examples

Display results in table format:

```
[race_roster_results event_id="123" format="table"]
```

Display results in list format with limit:

```
[race_roster_results event_id="123" format="list" limit="25"]
```

Display specific race results:

```
[race_roster_results event_id="123" race_id="456"]
```

### Participants Shortcode

Display participants list using the `[race_roster_participants]` shortcode.

#### Basic Usage

Using event_key (from saved events):

```
[race_roster_participants event_key="event-name"]
```

Or using event_id directly:

```
[race_roster_participants event_id="123"]
```

#### Parameters

- **event_key** (recommended): Key from a saved event
- **event_id**: The Race Roster event ID. If not specified, uses the default from settings.
- **limit** (optional): Number of participants to display (default: 50)
- **format** (optional): Display format - `table` or `list` (default: `table`)
- **search** (optional): Search term to filter participants
- **team_id** (optional): Filter by team ID
- **product_id** (optional): Filter by product ID

#### Examples

Display participants in table format:

```
[race_roster_participants event_id="123" format="table"]
```

Display participants in list format:

```
[race_roster_participants event_id="123" format="list" limit="100"]
```

Display participants filtered by team:

```
[race_roster_participants event_id="123" team_id="456"]
```

Search for specific participants:

```
[race_roster_participants event_id="123" search="John"]
```

## API Credentials

To obtain your Race Roster API credentials:

1. Log in to your Race Roster account at [https://raceroster.com](https://raceroster.com)
2. Navigate to your Dashboard
3. Look for **API Settings** (may be under Account → API Settings, or Settings → API)
4. Create a new OAuth client to generate your **Client ID** and **Client Secret**

**Note:** If you cannot find the API Settings section:

- Your account type may need API access enabled
- Contact Race Roster support to enable API access for your account
- Check the [Race Roster API Documentation](https://developers.raceroster.com/docs/api/results/#section/I.-General-information) for the latest instructions

## Features

- **Event Management System**: Create and manage multiple events with automatically generated shortcodes
- **OAuth2 Authentication**: Automatic token refresh and caching
- **Multiple Shortcodes**: Results and Participants shortcodes
- **Easy Shortcode Generation**: Click-to-copy shortcodes for each saved event
- **Responsive Design**: Table and list display formats that work on all devices
- **Filtering & Search**: Filter participants by team, product, or search term
- **Error Handling**: User-friendly error messages and validation

## Requirements

- WordPress 5.0 or higher
- PHP 7.2 or higher
- Valid Race Roster API credentials

## Automatic Updates via GitHub

This plugin supports automatic updates via GitHub Releases. See [GITHUB-UPDATES-SETUP.md](GITHUB-UPDATES-SETUP.md) for setup instructions.

### Quick Setup:

1. Create a GitHub repository
2. Create releases with zip files attached
3. Enter repository name in **Race Roster > Settings** (format: `username/repository`)
4. WordPress will automatically check for updates!

## Version History

See [CHANGELOG.md](CHANGELOG.md) for a detailed version history.

### Current Version: 1.0.0

Initial release with full event management, shortcode generation, and results/participants display functionality.
