<?php

namespace RedskySocialPublisher\API;

abstract class AbstractAPI {

  protected $POST_TYPES = [
    'headline-news',
  ];

  protected $ID;
  protected $title;
  protected $post_excerpt;
  protected $permalink;
  protected $postype;


  abstract public function setPostAttribute($post);
  
  public function __construct() {

  }

  protected function sanitizedString($text, $limit = 250) {
    $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

    if (mb_strlen($text, 'UTF-8') > $limit) {
        $text = mb_substr($text, 0, $limit - 1, 'UTF-8') . '…';
    }

    return trim($text);
  }

}