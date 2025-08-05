<?php

namespace WpSocialMediaAutoPublisher;

use WpSocialMediaAutoPublisher\Admin\DashboardMenu;
use WpSocialMediaAutoPublisher\Fields\AcfBuilder;
use WpSocialMediaAutoPublisher\Route\ReWriteRule;
use WpSocialMediaAutoPublisher\TransitionPostStatuses\PostTransition;
use WpSocialMediaAutoPublisher\Postypes\SocialPublisherLogger;

class WpSocialMediaAutoPublisher 
{
  
  public static function init() {
    add_action('init', function() {
      new ReWriteRule();
      AcfBuilder::register();
      add_action('admin_menu', [new DashboardMenu(), 'init']);
      add_action('transition_post_status', [PostTransition::class, 'publish'] , 10, 3);
    });
  }
  

}