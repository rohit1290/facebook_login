<?php

namespace FacebookLogin\Controllers;

use FacebookLogin\GraphClient;
use FacebookLogin\Service;

/**
 * OAuth redirect URI: validates state, exchanges the code and signs in / registers / links.
 */
class Callback {

	/** seconds a state value stays valid */
	const STATE_TTL = 600;

	protected string $fail_url;

	public function __invoke(\Elgg\Request $request) {
		$session = elgg_get_session();
		$oauth = $session->get(Service::SESSION_KEY);
		$session->remove(Service::SESSION_KEY); // single use, whatever happens next

		$this->fail_url = elgg_get_login_url();

		if (!Service::isLoginEnabled()) {
			return $this->fail('facebook_login:login:disabled');
		}

		// --- CSRF: state must match the one stored in this session -------------------------
		if (!is_array($oauth) || empty($oauth['state']) || empty($oauth['mode'])) {
			return $this->fail('facebook_login:login:badstate');
		}

		$mode = $oauth['mode'];
		$current = elgg_get_logged_in_user_entity();

		if ($mode === 'link' && $current instanceof \ElggUser) {
			$this->fail_url = Service::settingsUrl($current);
		}

		$given = $request->getParam('state', '', false);
		if (!is_string($given) || !hash_equals((string) $oauth['state'], $given) || (time() - (int) ($oauth['time'] ?? 0)) > self::STATE_TTL) {
			return $this->fail('facebook_login:login:badstate');
		}

		if (!in_array($mode, ['login', 'link'], true) || ($oauth['user_guid'] ?? null) !== $current?->guid) {
			return $this->fail('facebook_login:login:badstate');
		}

		// --- user cancelled / Facebook error ---------------------------------------------
		if ($request->getParam('error')) {
			return $this->fail('facebook_login:login:denied');
		}

		$code = $request->getParam('code', '', false);
		if (!is_string($code) || $code === '') {
			return $this->fail('facebook_login:api:noauthcode');
		}

		// --- talk to Facebook -------------------------------------------------------------
		$client = new GraphClient();

		$token = $client->exchangeCode($code);
		if ($token === null) {
			return $this->fail('facebook_login:api:notoken');
		}

		$profile = $client->profile($token);
		$fbid = (string) ($profile['id'] ?? '');
		$fbname = trim((string) ($profile['name'] ?? ''));
		if (!ctype_digit($fbid)) {
			return $this->fail('facebook_login:api:nodata');
		}

		$linked = Service::findUserByFbid($fbid);

		// --- link an account to the logged in user ----------------------------------------
		if ($mode === 'link') {
			if ($linked instanceof \ElggUser && $linked->guid !== $current->guid) {
				return $this->fail('facebook_login:link:taken');
			}

			if (!Service::link($current, $fbid, $fbname)) {
				return $this->fail('facebook_login:link:error');
			}
			Service::importAvatar($current, $client, $token);

			elgg_register_success_message(elgg_echo('facebook_login:link:success'));
			return elgg_redirect_response(Service::settingsUrl($current));
		}

		// --- sign in -----------------------------------------------------------------------
		$user = $linked;

		if (!$user instanceof \ElggUser) {
			$email = (string) ($profile['email'] ?? '');
			if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
				return $this->fail('facebook_login:api:noemail');
			}

			$user = $this->resolveByEmail($email, $fbid);
			if ($user === false) {
				return $this->fail('facebook_login:login:email_exists');
			}

			if ($user === null) {
				// brand new account
				if (!Service::isRegistrationAllowed()) {
					return $this->fail('facebook_login:login:disabled');
				}

				$user = $this->register($email, $fbname);
				if (!$user instanceof \ElggUser) {
					return $this->fail('registerbad');
				}
			}
		}

		try {
			elgg_login($user, false);
		} catch (\Elgg\Exceptions\Http\LoginException $e) {
			// banned / not yet validated users etc. The message is a localized string
			elgg_register_error_message($e->getMessage() ?: elgg_echo('facebook_login:login:error'));
			return elgg_redirect_response(elgg_get_login_url());
		} catch (\Throwable $e) {
			elgg_log(elgg_echo('facebook_login:log:login', [get_class($e)]), \Psr\Log\LogLevel::ERROR);
			return $this->fail('facebook_login:login:error');
		}

		if (!Service::link($user, $fbid, $fbname)) {
			elgg_logout();
			return $this->fail('facebook_login:link:error');
		}
		Service::importAvatar($user, $client, $token);

		elgg_register_success_message(elgg_echo('facebook_login:login:success'));
		return elgg_redirect_response(elgg_get_site_url());
	}

	/**
	 * An Elgg user with this email already exists. Only continue when it is safe:
	 *  - the account was already linked to this very Facebook id by an older plugin version, or
	 *  - the admin explicitly allowed linking by email (never for admins).
	 *
	 * @return \ElggUser|false|null user to log in, false = refuse, null = no such user
	 */
	protected function resolveByEmail(string $email, string $fbid) {
		$user = elgg_call(ELGG_IGNORE_ACCESS | ELGG_SHOW_DISABLED_ENTITIES, fn() => elgg_get_user_by_email($email));
		if (!$user instanceof \ElggUser) {
			return null;
		}

		$existing_id = Service::getFbid($user);
		if ($existing_id !== '') {
			return hash_equals($existing_id, $fbid) ? $user : false;
		}

		if (Service::setting('auto_link_email', 'no') === 'yes' && !$user->isAdmin()) {
			return $user;
		}

		return false;
	}

	protected function register(string $email, string $fbname): ?\ElggUser {
		try {
			$user = elgg_register_user([
				'username' => Service::generateUsername($fbname),
				'password' => elgg_generate_password(), // never sent anywhere, user can use "forgot password"
				'name' => $fbname !== '' ? $fbname : elgg_echo('facebook_login:profile:default_name'),
				'email' => $email,
				'language' => elgg_get_config('language'),
			]);
		} catch (\Throwable $e) {
			elgg_log(elgg_echo('facebook_login:log:registration', [get_class($e)]), \Psr\Log\LogLevel::NOTICE);
			return null;
		}

		return $user instanceof \ElggUser ? $user : null;
	}

	protected function fail(string $language_key) {
		elgg_register_error_message(elgg_echo($language_key));
		return elgg_redirect_response($this->fail_url);
	}
}
