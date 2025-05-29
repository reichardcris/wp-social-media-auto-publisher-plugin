🔄 Auto Social Publisher for WordPress
Auto Social Publisher is a WordPress plugin that automatically publishes your posts to LinkedIn and Twitter as soon as they are published on your website. Choose which post types to publish, craft a default message template, and manage your social media presence seamlessly.

🚀 Features
Automatically publish to LinkedIn and Twitter

Select specific post types to trigger social shares

Customizable message template for each platform

OAuth-based API authentication

Lightweight and easy to configure

⚙️ Installation
Upload the plugin files to the /wp-content/plugins/auto-social-publisher directory, or install the plugin through the WordPress plugins screen directly.

Activate the plugin through the ‘Plugins’ screen in WordPress.

Navigate to Settings > Auto Social Publisher to configure API keys and options.

🔐 API Configuration
LinkedIn Setup
Go to LinkedIn Developers and Create a New App

Fill in the required fields and provide a valid OAuth redirect URL:

pgsql
Copy
Edit
https://yourdomain.com/wp-admin/admin.php?page=auto_social_publisher
Once the app is created, go to Auth tab and generate:

Client ID

Client Secret

Set the following permissions:

r_liteprofile

w_member_social

Save and copy these credentials into the plugin settings in WordPress.

Twitter Setup (via X API)
Go to Twitter Developer Portal and create a new project + app.

Under "User authentication settings", enable OAuth 2.0 and provide a callback URL:

pgsql
Copy
Edit
https://yourdomain.com/wp-admin/admin.php?page=auto_social_publisher
Generate the following credentials:

Client ID

Client Secret

Set the required scopes:

tweet.read

tweet.write

users.read

Paste these keys into the plugin's Twitter section in the WordPress admin.

🧩 Usage
Go to Settings > Auto Social Publisher.

Select the post types (e.g., post, article, custom_post_type) you want to auto-publish.

Connect your LinkedIn and Twitter accounts via the provided authentication buttons.

Set your default publishing message (can include variables like {post_title}, {post_url}).

Save settings.

Now, whenever a post of the selected type is published, it will automatically be shared to your connected LinkedIn and Twitter accounts.

📌 Example Message Template
text
Copy
Edit
🆕 {post_title} is now live! Read more: {post_url}
🛠️ Troubleshooting
Ensure your API credentials are valid and match your callback URL exactly.

Make sure your social media accounts are authenticated through the plugin settings.

Check error logs at Tools > Site Health > Info > Auto Social Publisher Logs for more info.

📦 Create a Clean Plugin Archive
This plugin includes a lot of development dependencies (like node_modules and Composer's vendor), which should not be included when preparing the code for production, deployment, or sharing.

Use the following command to create a ZIP archive of the project excluding unnecessary files:

bash
Copy
Edit
zip -r project.zip . -x "node_modules/*" "package.json" "composer.json"
📝 Explanation:
zip -r redsky-social-media-publisher.zip .: Recursively zips the current directory into project.zip.

-x: Excludes the following from the archive:

"node_modules/*" – heavy Node.js dependencies

"package.json" – Node.js project metadata

"composer.json" – PHP dependency file (for Composer)

✅ Useful for preparing a clean version of your project for production or distribution.

📄 License
This plugin is open-sourced under the MIT License.

