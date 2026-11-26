# reading-time

Show estimated reading time for a WordPress article.

## Install and try

Copy this repository into `wp-content/plugins/wp-reading-time` on a WordPress test site (PHP 7.4+). Activate it in Plugins.

Place [article_minutes] in a post template or Shortcode block. The estimate assumes 220 whitespace-separated words per minute.

## Check

From the WordPress installation root, run:

```sh
wp plugin activate wp-reading-time
wp eval-file wp-content/plugins/wp-reading-time/checks/smoke.php
```

The smoke check exercises the plugin in a loaded WordPress environment. Deactivate from Plugins to disable the feature.
