<?php

namespace WpSocialMediaAutoPublisher\API;

use Abraham\TwitterOAuth\TwitterOAuth;
use WpSocialMediaAutoPublisher\Postypes\SocialPublisherLogger;
use WpSocialMediaAutoPublisher\API\AbstractAPI;

class Twitter extends AbstractAPI
{

  public function __construct() {
    
  }

  public function setPostAttribute($post) {
    $this->ID = $post->ID;
    $this->title = $post->post_title;
    $this->post_excerpt = $post->post_excerpt;
    $this->permalink = get_permalink($post->ID);
    $this->postype = $post->post_type;
    $this->IS_ENABLED = get_field('rds_twitter_enable_twitter_autopublish', 'options') ?? false;
  }

  public function publishTweet () {
    if (!$this->IS_ENABLED) {
      return;
    }
    // Initialize Abraham twitteroath
    $twitter = new TwitterOAuth(
      get_field('rds_twitter_api_key', 'option'),
      get_field('rds_twitter_api_key_secret', 'option'),
      get_field('rds_twitter_access_token', 'option'),
      get_field('rds_twitter_access_token_secret', 'option'),
    );
    $twitter->setTimeouts( 10, 30 );
    $twitter->setApiVersion('2');

    // Replace the site URL with a new URL using preg_replace
    $url = $this->permalink;
    $string_regex = "#" . preg_quote(get_site_url(), '#') . "#";
    $modified_permalink = preg_replace($string_regex, env('LIVE_SITE_URL'), $url);

    $raw = "{$this->title}";
    $decoded = html_entity_decode($raw);               // Decode HTML entities
    $normalized = preg_replace('/\s+/', ' ', $decoded); // Normalize whitespace
    $final_string = trim($normalized);      

    $twitter->setApiVersion('2');
    // Manage post, tweet request
    $result = $twitter->post(
        'tweets',
        array(
          'text' => $this->sanitizedString("{$final_string}")."\n{$modified_permalink}",
        ),
    );
    
    // Log results
    if (in_array($twitter->getLastHttpCode(), [201, 200])) {
      SocialPublisherLogger::log(
        $this->title,
        'Successfully published tweet',
        $twitter->getLastHttpCode(),
        'X/Twitter'
      );
      info("Tweet posted $this->ID, $this->title");
    } else {
      SocialPublisherLogger::log(
        $this->title,
        'Failed to published tweet\n'.json_encode($twitter->getLastBody()),
        $twitter->getLastHttpCode(),
        'X/Twitter'
      );
      error_log('Tweet Failed to post');
      error_log(json_encode($twitter->getLastBody()));
    }
  }

}
