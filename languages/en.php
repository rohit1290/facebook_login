<?php
/**
 * English language definitions
 */

return [
	'facebook_login' => 'Facebook Login',

	'facebook_login:requires_oauth' => 'Facebook services require the OAuth Libraries plugin to be enabled.',

	'facebook_login:app_id' => 'Facebook Application ID',
	'facebook_login:app_secret' => 'Facebook Application Secret',
	'facebook_login:default_graph_version' => 'Facebook Default Graph Version',
	'facebook_login:permissions' => 'Facebook Permissions',

	'facebook_login:settings:instructions' => 'To use Facebook Login, you must obtain an App ID and App Secret from <a href="http://www.facebook.com/developers/" target="_blank">Facebook Developers</a>. Most fields are self-explanatory. The key information required is the callback URL, which should be in the format: http://[yoursite]/action/facebooklogin/return, where [yoursite] is the URL of your Elgg network.',

	'facebook_login:usersettings:description' => "Link your %s account with Facebook.",
	'facebook_login:usersettings:request' => "You must first <a href=\"%s\">authorize</a> %s to access your Facebook account.",
	'facebook_login:usersettings:logout_required' => 'To authorize %s to access your Facebook account, please log out and log in again using the Facebook Login button.',
	'facebook_login:authorize:error' => 'Unable to authorize Facebook access.',
	'facebook_login:authorize:success' => 'Facebook access has been successfully authorized.',

	'facebook_login:usersettings:authorized' => "You have authorized %s to access your Facebook account: @%s.",
	'facebook_login:usersettings:revoke' => 'Click <a href="%s">here</a> to revoke access.',
	'facebook_login:revoke:success' => 'Facebook access has been successfully revoked.',

	'facebook_login:login' => 'Allow existing users who have connected their Facebook account to sign in using Facebook?',
	'facebook_login:new_users' => 'Allow new users to register using their Facebook account, even if manual registration is disabled?',
	'facebook_login:login:success' => 'You have been successfully logged in.',
	'facebook_login:login:error' => 'Unable to log in using Facebook.',
	'facebook_login:login:email' => "A valid email address is required to create your new %s account.",
	
	'facebook_login:login:disabled' => 'Facebook registration is currently disabled.',
	'facebook_login:accountlink:error' => 'Please log out and then log in using Facebook to link your account.',
	'facebook_login:api:noemail' => 'Facebook did not return an email address. Please ensure your account has a verified email and the necessary permissions have been granted.',
	'facebook_login:api:nodata' => 'No user data was returned from Facebook.',
	'facebook_login:api:permissionerror' => 'There was an error with the requested permissions. Please try again.',
	'facebook_login:api:notoken' => 'No access token was found. Please try again.',
	'facebook_login:api:loginerror' => 'An error occurred during login. Please try again.',
	'facebook_login:api:noauthcode' => 'Authorization code not found.',
];