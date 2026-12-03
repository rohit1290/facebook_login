<?php

echo elgg_view_field([
	'#type' => 'submit',
	'text' => elgg_echo('facebook_login:usersettings:revoke'),
	'confirm' => true,
	'class' => 'elgg-button-delete',
]);
