<?php

namespace RedskySocialPublisher\API;

use RedskySocialPublisher\API\AbstractAPI;
use RedskySocialPublisher\Postypes\SocialPublisherLogger;

class LinkedIn extends AbstractAPI
{

  protected $ACCESS_TOKEN;
  protected $BEARER_TOKEN;
  protected $URN;
  protected $IS_ENABLED = false;
  public static $linkedInURL = "https://api.linkedin.com";

  public function __construct() {
    $this->BEARER_TOKEN = get_field('rds_linked_in_bearer_auth_token', 'options');
    $this->ACCESS_TOKEN = get_transient('rds_linked_in_access_token') ?? '';
    $this->URN = get_field('rds_linked_in_choose_author_type', 'options');
    $this->IS_ENABLED = get_field('rds_linked_in_enable_linkedin_autopublish', 'options') ?? false;
  }
  
  public static function getCallBackURL() {
    return site_url().'/linkedin/callback';
  }

  public function setPostAttribute($post) {
    $this->ID = $post->ID;
    $this->title = $post->post_title;
    $this->post_excerpt = $post->post_excerpt;
    $this->permalink = get_permalink($post->ID);
    $this->postype = $post->post_type;
  }

  public static function requestRfreshToken($code) {
  
    $headers = [
      'Content-Type: application/x-www-form-urlencoded',
    ];

    $data = [
      'grant_type' => 'authorization_code',
      'client_id' => get_field('rds_linked_in_client_id', 'options'),
      'client_secret' => get_field('rds_linked_in_client_secret', 'options'),
      'code' => preg_replace("/[\n\r]/", "", $code),
      'redirect_uri' => self::getCallBackURL(),
    ];


    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, self::$linkedInURL.'/oauth/v2/accessToken');
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

    $response = json_decode(curl_exec($curl));

    if (isset($response->error)) {
      return false;
    }

    return $response;
    
  }

  public function requestAccessToken() {
    $headers = [
      'Content-Type: application/x-www-form-urlencoded',
    ];

    $data = [
      'grant_type' => 'refresh_token',
      'client_id' => get_field('rds_linked_in_client_id', 'options'),
      'client_secret' => get_field('rds_linked_in_client_secret', 'options'),
      'refresh_token' => preg_replace("/[\n\r]/", "", $this->BEARER_TOKEN),
      'redirect_uri' => self::getCallBackURL(),
    ];


    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, self::$linkedInURL.'/oauth/v2/accessToken');
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

    $response = json_decode(curl_exec($curl));
    set_transient('rds_linked_in_access_token', $response->access_token, $response->expires_in);
    return $response;
  }

  public function shareArticle() {
    if (!$this->IS_ENABLED) {
      return;
    }

    if (!$this->ACCESS_TOKEN) {
      $this->requestAccessToken();
    }

    $author_urn = $this->{"get".ucfirst("{$this->URN}InformationRequest")}();

    if ($author_urn && in_array($this->postype, $this->POST_TYPES)) {
      $this->ucgcPosts($author_urn);
    }

  }

  public function ucgcPosts($URN) {
    if (!$this->ACCESS_TOKEN) {
      return;
    }

    $url = $this->permalink;
    $string_regex = "#" . preg_quote(get_site_url(), '#') . "#";
    $modified_permalink = preg_replace($string_regex, env('LIVE_SITE_URL'), $url);
    
    // Get the featured image URL
    $image_url = get_the_post_thumbnail_url($this->ID, 'full');

    if ($image_url) {
      $string_regex = "#" . preg_quote(get_site_url(), '#') . "#";
      $image_url = preg_replace($string_regex, env('LIVE_SITE_URL'), $image_url);
    }

    $curl = curl_init();
    curl_setopt_array($curl, array(
      CURLOPT_URL => self::$linkedInURL.'/v2/ugcPosts',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => json_encode([
        "author" => $URN,
        "lifecycleState" => "PUBLISHED",
        "specificContent" => [
          "com.linkedin.ugc.ShareContent" => [
            "shareCommentary" => [
              "text" => $this->sanitizedString($this->title)
            ],
            "shareMediaCategory" => "ARTICLE",
            "media" => [
              [
                "status" => "READY",
                "description" => [
                  "text" => $this->sanitizedString($this->post_excerpt)
                ],
                "originalUrl" => $modified_permalink,
                "title" => [
                  "text" => $this->sanitizedString($this->title)
                ],
                "thumbnails" => $image_url ? [
                  [
                    "url" => $image_url
                  ]
                ] : []
              ]
            ]
          ]
        ],
        "visibility" => [
          "com.linkedin.ugc.MemberNetworkVisibility" => "PUBLIC"
        ]
      ]),
      CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json',
        'Authorization: Bearer '.$this->ACCESS_TOKEN,
        'X-Restli-Protocol-Version: 2.0.0'
      ),
    ));

    $response = json_decode(curl_exec($curl));
    curl_close($curl);

    if (isset($response->status)) {
      SocialPublisherLogger::log(
        $this->title,
        'Failed to publish article <br/>'.$response->message,
        $response->status,
        'LinkedIn'
      );
    } else {
      SocialPublisherLogger::log(
        $this->title,
        'Successfully published article',
        $response->id,
        'LinkedIn'
      );
    }
  }

  public function getPersonInformationRequest() {
    $curl = curl_init();
    curl_setopt_array($curl, array(
      CURLOPT_URL => self::$linkedInURL.'/v2/userinfo',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'GET',
      CURLOPT_HTTPHEADER => array(
        "Authorization: Bearer ".$this->ACCESS_TOKEN,
      ),
    ));

    $response = json_decode(curl_exec($curl));

    return "urn:li:person:".$response->sub;
  }

  public function getOrganizationInformationRequest() {
    $curl = curl_init();
    curl_setopt_array($curl, array(
      CURLOPT_URL => self::$linkedInURL.'/v2/organizationAcls?q=roleAssignee&role=ADMINISTRATOR',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'GET',
      CURLOPT_HTTPHEADER => array(
        "Authorization: Bearer ".$this->ACCESS_TOKEN,
      ),
    ));
    $response = json_decode(curl_exec($curl));
    $approved = array_filter(
        $response->elements,
        fn($el) => $el->state === 'APPROVED'
    );
    
    if (empty($approved)) {
      return null;
    }

    return reset($approved)->organization;
  }

  public function getSponsoredAccountInformationRequest() {
    return null;
  }
  
}
