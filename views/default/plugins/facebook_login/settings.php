<?php

/* @var $plugin \ElggPlugin */
$plugin = elgg_extract('entity', $vars);

echo elgg_format_element('div', ['class' => 'elgg-text-help'], elgg_echo('facebook_login:settings:instructions', [
	htmlspecialchars(\FacebookLogin\Service::redirectUri(), ENT_QUOTES, 'UTF-8'),
	htmlspecialchars(elgg_generate_url('facebook_login:data_deletion'), ENT_QUOTES, 'UTF-8'),
]));

echo elgg_view_field([
	'#type' => 'text',
	'#label' => elgg_echo('facebook_login:app_id'),
	'name' => 'params[app_id]',
	'value' => $plugin->app_id,
]);

// never echo the secret back into the page; an empty submit keeps the stored one
echo elgg_view_field([
	'#type' => 'password',
	'#label' => elgg_echo('facebook_login:app_secret'),
	'#help' => elgg_echo('facebook_login:app_secret:help'),
	'name' => 'params[app_secret]',
	'autocomplete' => 'off',
	'placeholder' => $plugin->app_secret ? '••••••••••••' : '',
]);

echo elgg_view_field([
	'#type' => 'text',
	'#label' => elgg_echo('facebook_login:default_graph_version'),
	'#help' => elgg_echo('facebook_login:default_graph_version:help', [\FacebookLogin\Service::DEFAULT_GRAPH_VERSION]),
	'name' => 'params[default_graph_version]',
	'value' => $plugin->default_graph_version,
	'placeholder' => \FacebookLogin\Service::DEFAULT_GRAPH_VERSION,
]);

echo elgg_view_field([
	'#type' => 'select',
	'#label' => elgg_echo('facebook_login:login'),
	'name' => 'params[sign_on]',
	'options_values' => [
		'yes' => elgg_echo('option:yes'),
		'no' => elgg_echo('option:no'),
	],
	'value' => $plugin->sign_on ?: 'yes',
]);

echo elgg_view_field([
	'#type' => 'select',
	'#label' => elgg_echo('facebook_login:new_users'),
	'name' => 'params[new_users]',
	'options_values' => [
		'yes' => elgg_echo('option:yes'),
		'no' => elgg_echo('option:no'),
	],
	'value' => $plugin->new_users ?: 'no',
]);

echo elgg_view_field([
	'#type' => 'select',
	'#label' => elgg_echo('facebook_login:auto_link_email'),
	'#help' => elgg_echo('facebook_login:auto_link_email:help'),
	'name' => 'params[auto_link_email]',
	'options_values' => [
		'no' => elgg_echo('option:no'),
		'yes' => elgg_echo('option:yes'),
	],
	'value' => $plugin->auto_link_email ?: 'no',
]);
