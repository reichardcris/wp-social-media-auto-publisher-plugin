<?php

namespace WpSocialMediaAutoPublisher\Postypes;

class SocialPublisherLogger
{
  const SLUG = 'social-publisher-log';

  public static function register()
  {
    $params = [
      'labels' => [
        'name' => 'Social Publisher Loggers',
        'singular_name' => 'Social Publisher Logger',
      ],
      'public' => false,
      'show_ui' => true,
      'show_in_menu' => false,
      'supports' => ['title', 'editor'],
      'capability_type' => 'post',
      'menu_icon' => 'dashicons-twitter',
    ];

    register_post_type(self::SLUG, $params);
  }

  /**
   * Create a new log entry.
   *
   * @param string $title
   * @param string $message
   * @param int|null $status_code Optional status code
   * @return int|WP_Error
   */
  public static function log($title, $message, $status_code = null, $service = '')
  {
    $post_id = wp_insert_post([
      'post_type'    => self::SLUG,
      'post_title'   => $title,
      'post_content' => $message,
      'post_status'  => 'publish',
    ]);

    if (!is_wp_error($post_id) && $status_code !== null) {
      update_post_meta($post_id, 'status_code', $status_code);
      update_post_meta($post_id, 'service', $service);
    }

    return $post_id;
  }
}
