<?php

namespace FacebookLogin;

class Settings {

	/**
	 * The secret field is a password input that is never pre-filled, so an empty
	 * submit must not wipe the saved secret.
	 */
	public static function preserveSecret(\Elgg\Event $event) {
		if ($event->getParam('plugin_id') !== Service::PLUGIN_ID || $event->getParam('name') !== 'app_secret') {
			return;
		}

		if (trim((string) $event->getValue()) === '') {
			return $event->getParam('plugin')->getSetting('app_secret'); // Keep the saved value.
		}
	}
}
