<?php

namespace RedskySocialPublisher\Route;

use RedskySocialPublisher\API\LinkedIn;

class ReWriteRule {

    public function __construct() {
        add_action('init', [$this, 'addRewriteRule']);
        add_filter('query_vars', [$this, 'addQueryVar']);
        add_action('template_redirect', [$this, 'handleCallbackRedirect']);
    }

    public function addRewriteRule() {
        add_rewrite_rule(
            '^linkedin/callback/?$',
            'index.php?linkedin_callback=1',
            'top'
        );
    }

    public function addQueryVar($query_vars) {
        $query_vars[] = 'linkedin_callback';
        return $query_vars;
    }

    public function handleCallbackRedirect() {
        if (get_query_var('linkedin_callback')) {
            $this->handleLinkedInCallback();
            exit;
        }
    }

    public function handleLinkedInCallback() {
        $bearer_token = $_GET['code'] ?? null;

        if ($bearer_token) {
            // Exchange code for refresh token
            $code = LinkedIn::requestRfreshToken($bearer_token); // Make sure this method exists and is working

            if ($code && isset($code->refresh_token)) {
                update_field('rds_linked_in_bearer_auth_token', $code->refresh_token, 'options');
                ?>
                <script>
                    const code = "<?php echo esc_js($code->refresh_token); ?>";
                    if (code) {
                        setTimeout(() => {
                            window.opener?.postMessage({
                                source: 'linkedinAuth',
                                code,
                            });
                            window.close();
                        }, 1000);
                    }
                </script>
                <?php
            } else {
                ?>
                <script>
                    alert("Invalid Bearer Auth Code");
                    window.close();
                </script>
                <?php
            }
        } elseif (isset($_GET['error_description'])) {
            ?>
            <script>
                window.close();
            </script>
            <?php
        }
    }
}
