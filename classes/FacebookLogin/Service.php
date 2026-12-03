<?php

namespace FacebookLogin;

/**
 * Settings helpers and user <-> Facebook account linking.
 */
class Service {

	const PLUGIN_ID = 'facebook_login';

	/**
	 * Fallback Graph API version. Set the current one in the plugin settings.
	 */
	const DEFAULT_GRAPH_VERSION = 'v23.0';

	const SESSION_KEY = 'facebook_login_oauth';

	/**
	 * Metadata name that holds the linked Facebook user id
	 */
	const META_ID = 'facebook_login_id';
	const META_NAME = 'facebook_login_name';

	// Elgg 7 stores user plugin settings in namespaced metadata.
	const LEGACY_META_ID = 'plugin:user_setting:' . self::PLUGIN_ID . ':fbid';

	public static function setting(string $name, $default = null) {
		$value = elgg_get_plugin_setting($name, self::PLUGIN_ID);
		return ($value === null || $value === '') ? $default : $value;
	}

	public static function isConfigured(): bool {
		return !empty(self::setting('app_id')) && !empty(self::setting('app_secret'));
	}

	/**
	 * Is "sign in with Facebook" usable? (defaults match the settings form)
	 */
	public static function isLoginEnabled(): bool {
		return self::isConfigured() && self::setting('sign_on', 'yes') === 'yes';
	}

	/**
	 * May Facebook create new accounts?
	 */
	public static function isRegistrationAllowed(): bool {
		return (bool) elgg_get_config('allow_registration') || self::setting('new_users', 'no') === 'yes';
	}

	public static function graphVersion(): string {
		$version = trim((string) self::setting('default_graph_version', ''));
		return preg_match('/^v\d{1,2}\.\d{1,2}$/', $version) ? $version : self::DEFAULT_GRAPH_VERSION;
	}

	public static function redirectUri(): string {
		return elgg_generate_url('facebook_login:callback');
	}

	public static function settingsUrl(\ElggUser $user): string {
		return elgg_generate_url('usersettings:facebook_login', ['username' => $user->username]);
	}

	/**
	 * Facebook id linked to the user (new metadata, falling back to the pre-7.1 plugin setting)
	 */
	public static function getFbid(\ElggUser $user): string {
		$id = (string) $user->{self::META_ID};
		if ($id === '') {
			$id = (string) $user->getPluginSetting(self::PLUGIN_ID, 'fbid');
		}
		return $id;
	}

	public static function getFbName(\ElggUser $user): string {
		$name = (string) $user->{self::META_NAME};
		if ($name === '') {
			$name = (string) $user->getPluginSetting(self::PLUGIN_ID, 'fbname');
		}
		return $name;
	}

	public static function findUserByFbid(string $fbid): ?\ElggUser {
		if ($fbid === '') {
			return null;
		}

		return elgg_call(ELGG_IGNORE_ACCESS | ELGG_SHOW_DISABLED_ENTITIES, function () use ($fbid) {
			$users = elgg_get_entities([
				'type' => 'user',
				'metadata_name_value_pairs' => [
					['name' => self::META_ID, 'value' => $fbid],
					['name' => self::LEGACY_META_ID, 'value' => $fbid],
				],
				'metadata_name_value_pairs_operator' => 'OR',
				'limit' => 0,
			]);

			foreach ($users as $user) {
				if (self::getFbid($user) === $fbid) {
					return $user;
				}
			}

			return null;
		});
	}

	/**
	 * Link a Facebook account to a user. Also purges legacy (pre-7.1) plugin settings,
	 * including the stored access token which is no longer kept anywhere.
	 */
	public static function link(\ElggUser $user, string $fbid, string $name): bool {
		return elgg_call(ELGG_IGNORE_ACCESS, function () use ($user, $fbid, $name) {
			if (!$user->setMetadata(self::META_ID, $fbid)) {
				return false;
			}

			$user->setMetadata(self::META_NAME, $name);
			self::purgeLegacy($user);
			return true;
		});
	}

	public static function unlink(\ElggUser $user): bool {
		return elgg_call(ELGG_IGNORE_ACCESS, function () use ($user) {
			$id_removed = $user->deleteMetadata(self::META_ID);
			$name_removed = $user->deleteMetadata(self::META_NAME);
			$legacy_removed = self::purgeLegacy($user);

			return $id_removed && $name_removed && $legacy_removed;
		});
	}

	protected static function purgeLegacy(\ElggUser $user): bool {
		$removed = true;
		foreach (['fbid', 'fbname', 'fbaccess_token', 'last_update'] as $name) {
			$removed = $user->removePluginSetting(self::PLUGIN_ID, $name) && $removed;
		}

		return $removed;
	}

	/**
	 * Build a unique username from the Facebook display name.
	 * The email address is deliberately NOT used (it would leak publicly).
	 */
	public static function generateUsername(string $name): string {
		$base = strtolower(preg_replace('/[^a-z0-9]/i', '', (string) iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $name)));
		$base = substr($base, 0, 20);
		$min_length = max(3, (int) elgg_get_config('minusername'));
		if (strlen($base) < $min_length) {
			$base = str_pad('fbuser', min($min_length, 123), '0');
		}

		return elgg_call(ELGG_IGNORE_ACCESS | ELGG_SHOW_DISABLED_ENTITIES, function () use ($base) {
			$username = $base;
			$tries = 0;
			while (elgg_get_user_by_username($username) && $tries++ < 20) {
				$username = $base . random_int(1000, 99999);
			}
			return $username;
		});
	}

	/**
	 * Import the Facebook profile picture, but only if the user has no icon yet.
	 * Never fatal.
	 */
	public static function importAvatar(\ElggUser $user, GraphClient $client, string $token): void {
		try {
			if ($user->hasIcon('master')) {
				return;
			}

			$url = $client->pictureUrl($token);
			if (!$url) {
				return;
			}

			$tmp = $client->downloadImage($url);
			if (!$tmp) {
				return;
			}

			try {
				$user->saveIconFromLocalFile($tmp);
			} finally {
				@unlink($tmp);
			}
		} catch (\Throwable $e) {
			elgg_log(elgg_echo('facebook_login:log:avatar', [get_class($e)]), \Psr\Log\LogLevel::NOTICE);
		}
	}
}
