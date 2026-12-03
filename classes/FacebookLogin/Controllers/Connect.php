<?php

namespace FacebookLogin\Controllers;

use FacebookLogin\GraphClient;
use FacebookLogin\Service;

/**
 * Starts the OAuth flow. Logged out => sign in, logged in => link account.
 */
class Connect {

	public function __invoke(\Elgg\Request $request) {
		$user = elgg_get_logged_in_user_entity();
		$mode = $user instanceof \ElggUser ? 'link' : 'login';
		$back = $user instanceof \ElggUser ? Service::settingsUrl($user) : elgg_get_login_url();

		if (!Service::isLoginEnabled()) {
			elgg_register_error_message(elgg_echo('facebook_login:login:disabled'));
			return elgg_redirect_response($back);
		}

		// unguessable, single use, bound to this session
		$state = bin2hex(random_bytes(16));
		elgg_get_session()->set(Service::SESSION_KEY, [
			'state' => $state,
			'mode' => $mode,
			'user_guid' => $user?->guid,
			'time' => time(),
		]);

		return elgg_redirect_response((new GraphClient())->authorizeUrl($state), ELGG_HTTP_FOUND, false);
	}
}
