<?php

namespace RedskySocialPublisher;

use RedskySocialPublisher\Admin\DashboardMenu;
use RedskySocialPublisher\Fields\AcfBuilder;

class RedskySocialPublisher 
{
  
  public static function init() {
    add_action('admin_menu', [DashboardMenu::class, 'init']);
    add_action('acf/init', [AcfBuilder::class, 'register']);
  }

}