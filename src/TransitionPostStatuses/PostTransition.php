<?php

namespace WpSocialMediaAutoPublisher\TransitionPostStatuses;

use WpSocialMediaAutoPublisher\API\LinkedIn;
use WpSocialMediaAutoPublisher\API\Twitter;

class PostTransition
{
  public static function publish($new_status, $old_status, $post) {

    $selected_postypes = get_field('rds_custom_field_selected_post_type', 'options') ?? [];

  
    if (
        // Add a logic specify what type of post_type
        $new_status === 'publish' &&
        (in_array($post->post_type, $selected_postypes) && 
        ($old_status === 'publish' || $old_status === 'new')) &&
        $post->post_status === 'publish' &&
        get_post_status($post) === 'publish' &&
        $post->post_password === '') 
      {
        $linkedin = new LinkedIn();
        $linkedin->setPostAttribute($post);
        $linkedin->shareArticle();

        $twitter = new Twitter();
        $twitter->setPostAttribute($post);
        $twitter->publishTweet();  
    }
  }
}