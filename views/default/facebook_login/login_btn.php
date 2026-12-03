<?php

if (!elgg_is_logged_in() && \FacebookLogin\Service::isLoginEnabled()) {
	$divider = elgg_format_element('div', [
		'style' => 'display: flex; align-items: center; text-align: center; margin: 20px 0;',
	],
		elgg_format_element('hr', [
			'style' => 'flex: 1; border: none; border-top: 1px solid #ccc;',
		]) .
		elgg_format_element('span', [
			'style' => 'padding: 0 10px; color: #999;',
		], elgg_echo('facebook_login:or')) .
		elgg_format_element('hr', [
			'style' => 'flex: 1; border: none; border-top: 1px solid #ccc;',
		])
	);

	$loginbtn = elgg_view('output/url', [
		'href' => elgg_generate_url('facebook_login:connect'),
		'text' => elgg_echo('facebook_login:login:button'),
		'class' => 'elgg-button elgg-button-action',
	]);

	echo elgg_format_element('div', [
		'class' => 'elgg-form-login',
		'style' => 'text-align: center;',
	], $divider . $loginbtn);
}
