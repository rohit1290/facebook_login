<?php

namespace FacebookLogin\Actions;

use FacebookLogin\GraphClient;
use FacebookLogin\Service;

/**
 * Unlink the Facebook account of the logged in user (CSRF protected action).
 */
class Revoke {

	public function __invoke(\Elgg\Request $request) {
		$user = elgg_get_logged_in_user_entity();
		if (!$user instanceof \ElggUser) {
			return elgg_error_response(elgg_echo('loggedinrequired'), REFERRER, ELGG_HTTP_FORBIDDEN);
		}

		$fbid = Service::getFbid($user);
		if (!Service::unlink($user)) {
			return elgg_error_response(elgg_echo('facebook_login:revoke:error'), Service::settingsUrl($user));
		}

		if ($fbid !== '' && Service::isConfigured()) {
			// also remove the permissions on Facebook's side (best effort)
			(new GraphClient())->deauthorize($fbid);
		}

		return elgg_ok_response('', elgg_echo('facebook_login:revoke:success'), Service::settingsUrl($user));
	}
}
