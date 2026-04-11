<?php
require_once __DIR__ . "/lib/functions.php";

return [
	'plugin' => [
		'name' => 'Facebook Login',
		'version' => '7.0',
	],
	'views' => [
		'default' => [
			'fb/' => __DIR__ . '/graphics',
		],
	],
	'routes' => [
		'collection:object:facebook_login:login' => [
			'path' => '/facebook_login/login',
			'resource' => 'facebook_login/login',
			'walled' => false,
		],
		'collection:object:facebook_login:connect' => [
			'path' => '/facebook_login/connect',
			'resource' => 'facebook_login/connect',
			'walled' => false,
		],
		'collection:object:facebook_login:revoke' => [
			'path' => '/facebook_login/revoke',
			'resource' => 'facebook_login/revoke',
		],
		'usersettings:facebook_login' => [
			'path' => 'settings/facebook_login/{username?}',
			'resource' => 'facebook_login/usersettings',
			'middleware' => [
				\Elgg\Router\Middleware\Gatekeeper::class,
			],
			'detect_page_owner' => true,
		],
	],
	'events' => [
		'register' => [
			'menu:page' => [
				'\FacebookLogin\Menu\Page::register' => [],
			],
		],
	],
	'view_extensions' => [
		'core/account/login_box' => [
			'facebook_login/login_btn' => [],
		],
		'login/sidebar/login' => [
			'facebook_login/login_btn' => [],
		],
	],
];