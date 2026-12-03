<?php

return [
	'plugin' => [
		'name' => 'Facebook Login',
		'version' => '7.1',
	],
	// Legacy login image retained in graphics/. The button now uses a translated label.
	// 'views' => [
	// 	'default' => [
	// 		'fb/' => __DIR__ . '/graphics',
	// 	],
	// ],
	'routes' => [
		// NOTE: paths are unchanged so the redirect URI already registered in the Facebook app keeps working.
		'facebook_login:callback' => [
			'path' => '/facebook_login/login',
			'controller' => \FacebookLogin\Controllers\Callback::class,
			'walled' => false,
		],
		'facebook_login:connect' => [
			'path' => '/facebook_login/connect',
			'controller' => \FacebookLogin\Controllers\Connect::class,
			'walled' => false,
		],
		'facebook_login:data_deletion' => [
			'path' => '/facebook_login/data_deletion',
			'controller' => \FacebookLogin\Controllers\DataDeletion::class,
			'walled' => false,
		],
		'usersettings:facebook_login' => [
			'path' => 'settings/facebook_login/{username?}',
			'resource' => 'facebook_login/usersettings',
			'middleware' => [
				\Elgg\Router\Middleware\Gatekeeper::class,
			],
			'detect_page_owner' => true,
			'use_logged_in' => true,
		],
	],
	'actions' => [
		// state changing => real action with CSRF tokens, logged in users only
		'facebook_login/revoke' => [
			'access' => 'logged_in',
			'controller' => \FacebookLogin\Actions\Revoke::class,
		],
	],
	'events' => [
		'register' => [
			'menu:page' => [
				'\FacebookLogin\Menu\Page::register' => [],
			],
		],
		'setting' => [
			'plugin' => [
				'\FacebookLogin\Settings::preserveSecret' => [],
			],
		],
	],
	'view_extensions' => [
		'core/account/login_box' => [
			'facebook_login/login_btn' => [],
		],
		// Legacy sidebar view. Elgg 7 uses core/account/login_box.
		// 'login/sidebar/login' => [
		// 	'facebook_login/login_btn' => [],
		// ],
	],
];
