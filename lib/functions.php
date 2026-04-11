<?php
/**
 * check admin has enabled Sign-On-With-Facebook
 * Admins can disable or enable
 *
 * @access public
 * @return void
 */
function facebook_login_allow_sign_on_with_facebook() {
	if (!$app_id = elgg_get_plugin_setting('app_id', 'facebook_login')) {
		return false;
	}
	if (!$app_secret = elgg_get_plugin_setting('app_secret', 'facebook_login')) {
		return false;
	}
	return elgg_get_plugin_setting('sign_on', 'facebook_login') == 'yes';
}

/**
 * Checks if this site is accepting new users.
 * Admins can disable manual registration, but some might want to allow
 *
 * @access public
 * @return void
 */
function facebook_login_allow_new_users_with_facebook() {
	$site_reg = elgg_get_config('allow_registration');
	$facebook_reg = elgg_get_plugin_setting('new_users', 'facebook_login');
	if ($site_reg || (!$site_reg && $facebook_reg == 'yes')) {
		return true;
	}
	return false;
}
