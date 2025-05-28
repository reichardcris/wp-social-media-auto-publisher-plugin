<?php

namespace RedskySocialPublisher\TransitionPostStatuses;

use RedskySocialPublisher\API\LinkedIn;
use RedskySocialPublisher\API\Twitter;

class PostTransition
{
  public static function publish($new_status, $old_status, $post) {
      if ($new_status === 'publish' &&
          $old_status === 'publish' &&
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