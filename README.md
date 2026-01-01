# GitLab OAuth Login Plugin

Simple MantisBT plugin for automatic user creation and login via GitLab OAuth.

## Features
- Single Sign-On with GitLab
- Automatic user registration
- Secure OAuth 2.0 authentication

## Installation
1. Copy GitLabOAuth folder to plugins/
2. Go to Manage → Manage Plugins in MantisBT
3. Install and activate GitLabOAuth plugin

## Configuration

### 1. GitLab Application Setup
1. Go to your GitLab instance: Settings → Applications
2. Create new OAuth application
3. Set Redirect URI: https://your-mantis-site.com/plugin.php?page=GitLabOAuth/OAuthCallback
4. Grant permissions: profile and api scopes
5. Save and copy Application ID and Secret

### 2. MantisBT Configuration
Add to config/config_inc.php:

# GitLab OAuth Settings
- $g_plugin_gitlab_api_token = '<application-id>';
- $g_plugin_gitlab_secret_token = '<secret-token>';
- $g_plugin_redirect_url = 'https://your-mantis-site.com/plugin.php?page=GitLabOAuth/OAuthCallback';
- $g_plugin_gitlab_url = 'https://gitlab.com';  # or your GitLab instance URL

### 3. Plugin Activation
1. Go to Manage → GitLabOAuth in MantisBT
2. Enable the plugin
3. Test the connection

## Usage
- Login button appears on MantisBT login page
- First-time users are automatically created
- Existing users are linked to their GitLab accounts

## Requirements
- MantisBT 2.0+
- PHP 7.4+
- GitLab account with API access

## Security Notes
- Uses OAuth 2.0 protocol
- No passwords stored
- All communications over HTTPS