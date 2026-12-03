<?php
/**
 * English language definitions
 */

return [
	'facebook_login' => 'Facebook Login',
	'facebook_login:or' => 'or',
	'facebook_login:login:button' => 'Continue with Facebook',

	// plugin settings
	'facebook_login:app_id' => 'Facebook Application ID',
	'facebook_login:app_secret' => 'Facebook Application Secret',
	'facebook_login:app_secret:help' => 'Leave empty to keep the currently saved secret.',
	'facebook_login:default_graph_version' => 'Facebook Graph API version',
	'facebook_login:default_graph_version:help' => 'Use a version number such as %s. The plugin uses this version when the field is blank or invalid. Check the current version in the Facebook developer dashboard.',
	'facebook_login:login' => 'Allow users who have linked their Facebook account to sign in using Facebook?',
	'facebook_login:new_users' => 'Allow new users to register using their Facebook account, even if manual registration is disabled?',
	'facebook_login:auto_link_email' => 'Automatically link a Facebook login to an existing account with the same email address?',
	'facebook_login:auto_link_email:help' => 'Keeping this setting off prevents someone with an unverified matching Facebook email address from signing in to an existing account. This setting applies only to non-administrator accounts. Users can link Facebook from their account settings.',
	'facebook_login:settings:instructions' => 'To use Facebook Login, create an app at <a href="https://developers.facebook.com/" target="_blank" rel="noopener">Facebook Developers</a> and add the "Facebook Login" product.<br />Valid OAuth Redirect URI: <code>%s</code><br />Data Deletion Request Callback URL: <code>%s</code>',

	// user settings
	'facebook_login:usersettings:description' => 'Link your %s account with Facebook.',
	'facebook_login:usersettings:not_linked' => 'Your %s account is not linked to Facebook yet.',
	'facebook_login:usersettings:link' => 'Link Facebook account',
	'facebook_login:usersettings:authorized' => 'Your %s account is linked to the Facebook account for %s.',
	'facebook_login:usersettings:revoke' => 'Unlink Facebook account',
	'facebook_login:revoke:warning' => 'If you never set a password for this site, use the password reset option before unlinking so you can still sign in.',
	'facebook_login:revoke:success' => 'Your Facebook account has been unlinked.',
	'facebook_login:revoke:error' => 'Could not unlink your Facebook account. Please try again.',
	'facebook_login:link:error' => 'Could not save the Facebook account link. Please try again.',
	'facebook_login:link:success' => 'Your Facebook account has been linked.',
	'facebook_login:link:taken' => 'This Facebook account is already linked to another user.',

	// login flow
	'facebook_login:login:success' => 'You are now signed in.',
	'facebook_login:login:error' => 'Unable to log in using Facebook.',
	'facebook_login:login:denied' => 'Facebook login was cancelled or permission was denied.',
	'facebook_login:login:disabled' => 'Facebook login or registration is currently disabled.',
	'facebook_login:login:badstate' => 'Your Facebook login session is invalid or has expired. Please try again.',
	'facebook_login:login:email_exists' => 'An account with this email address already exists. Please log in with your password and link Facebook from your account settings.',
	'facebook_login:api:noemail' => 'Facebook did not return a valid email address. Please ensure your Facebook account has a verified email and that you granted the email permission.',
	'facebook_login:api:nodata' => 'No user data was returned from Facebook.',
	'facebook_login:api:notoken' => 'Could not obtain an access token from Facebook. Please try again.',
	'facebook_login:api:noauthcode' => 'Facebook did not return an authorization code.',
	'facebook_login:profile:default_name' => 'Facebook user',

	// Diagnostic messages
	'facebook_login:log:login' => 'Facebook Login could not sign in the user (%s).',
	'facebook_login:log:registration' => 'Facebook Login could not register the user (%s).',
	'facebook_login:log:avatar' => 'Facebook Login could not import the profile picture (%s).',
	'facebook_login:log:picture_host' => 'Facebook Login rejected a profile picture from an unexpected host.',
	'facebook_login:log:picture_size' => 'The Facebook profile picture is too large.',
	'facebook_login:log:request' => 'A Facebook Graph API %s request failed (%s).',
	'facebook_login:log:graph' => 'Facebook Graph API returned HTTP %d and Graph error code %d.',
];
