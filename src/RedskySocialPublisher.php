<?php

namespace RedskySocialPublisher;

use RedskySocialPublisher\Admin\DashboardMenu;

class RedskySocialPublisher 
{
  
  public static function init() {
    // wp_die("welcome to RedskySocialPublisher");
    add_action('admin_menu', [DashboardMenu::class, 'init']);
  }

}