<?php

namespace FacebookLogin\Menu;

class Page {

	public static function register(\Elgg\Event $event) {
		$user = elgg_get_page_owner_entity();
		if (!$user instanceof \ElggUser || !elgg_in_context('settings') || $user->guid !== elgg_get_logged_in_user_guid()) {
			return;
		}

		$return = $event->getValue();

		$return[] = \ElggMenuItem::factory([
			'name' => 'facebook_usersettings',
			'text' => elgg_echo('facebook_login'),
			'href' => \FacebookLogin\Service::settingsUrl($user),
			'section' => 'configure',
		]);

		return $return;
	}
}
