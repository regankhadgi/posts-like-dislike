# Posts Like Dislike

Add like and dislike buttons with vote counts to WordPress posts, pages, and custom post types. Show both buttons or just one, and let readers undo a vote.

[Get the plugin](https://wordpress.org/plugins/posts-like-dislike/) · [View screenshots](https://wordpress.org/plugins/posts-like-dislike/#screenshots) · [Ask for help](https://wordpress.org/support/plugin/posts-like-dislike/) · [Changelog](readme.txt)

![Posts Like Dislike banner](.wordpress-org/banner-1544x500.png)

## Set up automatic voting buttons

Requires WordPress 6.0 or later.

1. In **Plugins → Add New Plugin**, search for **Posts Like Dislike**. Install and activate it.
2. Go to **Settings → Posts Like Dislike → Basic Settings**. Enable **Status** and select the post types where you want buttons.
3. Choose whether buttons appear before or after the content. Select which buttons to show and in what order.
4. Under **Like Dislike Restriction**, choose how to limit repeat votes. You can use cookies, IP addresses, or logged-in accounts, or allow unrestricted voting.
5. In **Design Settings**, choose one of four icon sets or upload your own icons. Set the icon and count colors, then click **Save settings**.

Open a published post of a selected type to check the buttons and vote counts.

## Place buttons with a shortcode

Add a **Shortcode** block where you want the buttons to appear. If you already use automatic placement, deselect that post type in **Basic Settings** to avoid showing two sets of buttons.

| What readers vote on | Shortcode |
| --- | --- |
| The current post | `[posts_like_dislike]` |
| A specific post, even when the buttons appear on another page | `[posts_like_dislike id="123"]` |

Replace `123` with the target post ID. For example, use the same ID on a landing page and a post to share one set of vote counts.

In a PHP theme template, use this inside the WordPress Loop to show buttons for the current post.

```php
<?php echo do_shortcode( '[posts_like_dislike]' ); ?>
```

## Development

Clone this repository into `wp-content/plugins/posts-like-dislike` on a local WordPress site and activate the plugin. The PHP, CSS, and JavaScript files run directly, with no build step.

Before submitting a change, run these checks from the plugin directory.

```sh
git ls-files -z -- '*.php' | xargs -0 -n 1 php -l
git diff --check
```

Check automatic placement and the shortcode on the front end. Test voting and undoing votes both signed in and signed out. When [reporting a bug](https://github.com/regankhadgi/posts-like-dislike/issues), include your WordPress and PHP versions, voting settings, and steps to reproduce it.

Licensed under [GPL v2 or later](LICENSE).
