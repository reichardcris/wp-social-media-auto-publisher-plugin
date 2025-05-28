<?php

namespace RedskySocialPublisher;

use RedskySocialPublisher\Admin\DashboardMenu;
use RedskySocialPublisher\Fields\AcfBuilder;
use RedskySocialPublisher\Route\ReWriteRule;
use RedskySocialPublisher\TransitionPostStatuses\PostTransition;
use RedskySocialPublisher\Postypes\SocialPublisherLogger;

class RedskySocialPublisher 
{
  
  public static function init() {
    new ReWriteRule();
    add_action('init', [SocialPublisherLogger::class, 'register']);
    add_action('admin_menu', [new DashboardMenu(), 'init']);
    add_action('acf/init', [AcfBuilder::class, 'register']);
    add_action('transition_post_status', [PostTransition::class, 'publish'] , 10, 3);
  }
  

}