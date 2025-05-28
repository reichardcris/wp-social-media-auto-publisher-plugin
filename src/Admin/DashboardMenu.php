<?php

namespace RedskySocialPublisher\Admin;

use RedskySocialPublisher\API\LinkedIn;

class DashboardMenu
{
  private $PARENT_SLUG = 'redsky-social-media-publisher';

  public function init() {
    $this->parentMenu();
    $this->subMenu();
  }

  private function parentMenu() {
    add_menu_page(
        'Redsky Social Media Publisher',
        'Redsky Social Media Publisher',
        'manage_options',
        $this->PARENT_SLUG,
        [$this, 'parentTemplate'],
        'dashicons-twitter',
        20
    );
  }

  private function subMenu() {
    $hook_suffix = add_submenu_page(
      $this->PARENT_SLUG,
      'Settings',
      'Settings',
      'manage_options',
      'settings-page',
      [$this, 'settingsTemplate']
    );

    add_submenu_page(
      $this->PARENT_SLUG,
      'Logs',
      'Logs',
      'manage_options',
      'logger-page',
      [$this, 'loggerTemplate']
    );
    $this->loadAcfHeader($hook_suffix);
  }

  public function loggerTemplate() {
    ?>
      <div class="wrap">
          <h1>Redsky Social Media Publisher</h1>
          
          <h2>Logs</h2>
          
          <p>See Published Tweets In Table Logs below...</p>
          <table class="widefat fixed striped">
              <thead>
                  <tr>
                      <th>ID</th>
                      <th>Service</th>
                      <th>Title</th>
                      <th>Message</th>
                      <th>Status Code</th>
                      <th>Published Date</th>
                  </tr>
              </thead>
              <tbody>
                  <?php
                  
                  // Example: get posts from a custom post type 'tweet'
                  $publications_logs = get_posts([
                      'post_type' => 'social-publisher-log',
                      'post_status' => 'publish',
                      'numberposts' => -1,
                  ]);

                  if ($publications_logs) {
                      foreach ($publications_logs as $logg) {
                          echo '<tr>';
                          echo '<td>' . esc_html($logg->ID) . '</td>';
                          echo '<td>' . esc_html(get_post_field('service', $logg->ID)) . '</td>';
                          echo '<td>' . esc_html(get_the_title($logg)) . '</td>';
                          echo '<td>' . esc_html(get_post_field('post_content', $logg->ID)) . '</td>';
                          echo '<td>' . esc_html(get_post_field('status_code', $logg->ID)) . '</td>';
                          echo '<td>' . esc_html(get_the_date('Y-m-d H:i:s', $logg)) . '</td>';
                          echo '</tr>';
                      }
                  } else {
                      echo '<tr><td colspan="3">No tweets found.</td></tr>';
                  }
                  ?>
              </tbody>
          </table>
      </div>
      <?php
  }

  private function loadAcfHeader($suffix) {
    add_action('load-'.$suffix, function () {
        if (function_exists('acf_form_head')) acf_form_head();

        wp_enqueue_script(
          'redsky-social-media-publisher-hooked-scripts',
          plugin_dir_url(__FILE__).'../JS/linkedin_auth.js',
        );


        echo '<script type="text/javascript">
           var ajaxurl = "' . admin_url('admin-ajax.php') . '";
           var LINKED_IN_CALLBACK = "'.LinkedIn::getCallBackURL().'";
         </script>';
         
    });

  }

  public function parentTemplate()  {
    ?>
      <div class="wrap">
        <h1>Redsky Social Media Publisher</h1>
        <h2>Welcome to Social Media Automation Publisher for Wordpress Plugin!</h2>
        <p>
          Seamlessly connect your WordPress site to LinkedIn and Twitter and automate your content sharing. With just a few clicks, 
          your new posts will instantly reach your audience across social media—no copy-pasting or switching tabs required.
        </p>
        <p>
        Auto Social Publisher helps you streamline your social media workflow by automatically publishing your WordPress content to LinkedIn and Twitter (X) 
        the moment it’s published.

        Configure your preferred post types, authenticate securely with OAuth, and customise your message templates using smart variables like {post_title} and 
        {post_url}. Whether you're managing a blog, news site, or custom post types—this plugin makes sure your latest content never goes unnoticed.
        <br/><br/>
        Get started by connecting your accounts and choosing what to publish.
        </p>
      </div>
    <?php
  }


  public function settingsTemplate()  {
    ?>
      <div class="wrap">
          <h1>Redsky Social Media Publisher</h1>
          
          <h2>Settings</h2>
          


          <form method="post" action="">
              <?php

                  if (function_exists('acf_form')) {
                      acf_form([
                          'post_id' => 'options', // or 'option' or a specific post ID
                          'field_groups' => ['group_rds_custom_form_fields'], // (optional) specific field group ID(s)
                          'form' => true,
                          'submit_value' => 'Save Settings'
                      ]);
                  }


              ?>
          </form>

      </div>
      <?php 
  }
}