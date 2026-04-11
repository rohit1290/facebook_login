<?php
namespace FacebookLogin\Menu;

class Page {
  
  public static function register(\Elgg\Event $event) {
    $user = elgg_get_page_owner_entity();
    if (!$user instanceof \ElggUser || !elgg_in_context('settings') || !$user->canEdit()) {
      return;
    }
    $return = $event->getValue();
    
    $return[] = \ElggMenuItem::factory([
      'name' => 'facebook_usersettings',
      'text' => elgg_echo('facebook_login'),
      'href' => elgg_generate_url('usersettings:facebook_login', [
        'username' => $user->username,
      ]),
      'section' => 'configure',
    ]);
    
    return $return;
  }
  
}