<?php

$user = elgg_get_logged_in_user_entity();
if (elgg_get_page_owner_guid() !== $user->guid) {
	throw new \Elgg\Exceptions\Http\EntityPermissionsException();
}

$site_name = elgg_get_site_entity()->getDisplayName();

$esc = function (string $text): string {
	return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
};

$fbid = \FacebookLogin\Service::getFbid($user);

$body = elgg_format_element('p', [], elgg_echo('facebook_login:usersettings:description', [$esc($site_name)]));

if ($fbid === '') {
	$body .= elgg_format_element('p', [], elgg_echo('facebook_login:usersettings:not_linked', [$esc($site_name)]));
	$body .= elgg_view('output/url', [
		'text' => elgg_echo('facebook_login:usersettings:link'),
		'href' => elgg_generate_url('facebook_login:connect'),
		'class' => 'elgg-button elgg-button-action',
	]);
} else {
	$name = \FacebookLogin\Service::getFbName($user);
	$body .= elgg_format_element('p', [], elgg_echo('facebook_login:usersettings:authorized', [
		$esc($site_name),
		$esc($name !== '' ? $name : $fbid),
	]));
	$body .= elgg_format_element('p', ['class' => 'elgg-text-help'], elgg_echo('facebook_login:revoke:warning'));
	$body .= elgg_view_form('facebook_login/revoke');
}

echo elgg_view_page(elgg_echo('facebook_login'), [
	'content' => $body,
	'show_owner_block_menu' => false,
	'filter_id' => 'settings',
	'filter_value' => 'account',
]);
