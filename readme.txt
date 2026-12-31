=== Posts Like Dislike ===
Contributors: Happy Coders,regankhadgi
Donate link: http://wphappycoders.com/
Tags: like button, dislike button, post voting, upvote, post likes
Requires at least: 6.0
Tested up to: 7.2
Stable tag: 1.1.8
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Add like and dislike buttons with vote counts to WordPress posts, pages, and custom post types. Show them automatically or use a shortcode.

== Description ==

Posts Like Dislike lets readers vote on your content without leaving the page. Add a thumbs up and thumbs down below a tutorial to ask "Was this helpful?" or show a single like button on each blog post.

Each post has its own vote counts. Readers see the totals update as they vote, without reloading the page.

= Choose where voting buttons appear =

* Add buttons before or after the content on selected post types.
* Show both buttons, only the like button, or only the dislike button.
* Change the button order and the text readers see when they hover over each icon.
* Use a shortcode to place buttons inside an article or a theme template.

= Customize the icons and counts =

Choose from four icon pairs: thumbs up and down, heart and heartbeat, check mark and cross, or smiling and frowning faces. You can also upload your own icons.

Set separate colors for the icons, vote counts, and selected button. Choose whether to show a zero before the first vote.

= Control who can vote =

Allow guest voting with cookie or IP restrictions, require a logged-in account, or allow unrestricted voting. If you require an account, you can set a login link for visitors.

= Add voting buttons with a shortcode =

Insert a Shortcode block where you want readers to vote. For the current post or page, use `[posts_like_dislike]`.

To collect votes for a specific post, use `[posts_like_dislike id="123"]`. Replace `123` with the post ID. For example, you can let readers vote for a featured article from your homepage and count those votes toward the article's total.

== Installation ==

1. In your WordPress dashboard, go to Plugins > Add New Plugin and search for "Posts Like Dislike".
2. Install and activate the plugin.
3. Open Settings > Posts Like Dislike > Basic Settings. For automatic placement, enable Status, select the post types, and choose where to show the buttons.
4. Choose a voting restriction and click Save settings.
5. Open Design Settings to choose icons and colors. Save your changes and visit a published post to check the buttons.

== Frequently Asked Questions ==

= Can I add just a like button to my posts? =

Yes. In Basic Settings, change Like Dislike Display to show only the like button. You can also show only the dislike button or display both.

= How do I limit repeat votes? =

Under Like Dislike Restriction, choose cookies to limit votes in the same browser or IP addresses to limit votes from the same address. Visitors on a shared network may share an IP address. To limit voting by account, choose the logged-in user option.

= Can readers undo a like or dislike? =

Yes, with cookie, IP, or account restrictions. Select the same button again to undo the vote. With No Restriction, each click adds a vote.

= Why are the buttons missing or appearing twice? =

For automatic placement, check that Status is enabled and the post type is selected. Your theme must apply the WordPress `the_content` filter. If it doesn't, use the shortcode instead.

If you see two sets of buttons, check whether the shortcode and automatic placement are both active. Remove the shortcode or deselect that post type in Basic Settings.

= How do I add the buttons to a PHP theme template? =

Inside the WordPress Loop, use `<?php echo do_shortcode( '[posts_like_dislike]' ); ?>` to display voting buttons for the current post.

= Can I use custom icons without loading Font Awesome? =

Yes. In Design Settings, choose the custom template, upload both icons, and enable Disable Fontawesome to stop the plugin from loading its copy.

= Where can I find the plugin's hooks? =

Open Settings > Posts Like Dislike > Help for the available actions and filters.

== Screenshots ==

1. Thumbs up and thumbs down buttons with vote counts.
2. Heart and heartbeat icons.
3. Check mark and cross icons.
4. Smiling and frowning face icons.
5. Basic Settings for button placement, voting restrictions, and display order.
6. Design Settings for icon templates and colors.

== Changelog ==
= 1.1.8 =
* Load voting styles in the page header so like and dislike icons appear even on posts without comments or with Comments Like Dislike deactivated.

= 1.1.7 =
* Requires WordPress 6.0 or later.
* Validate vote and undo requests before saving. Undo uses the recorded reaction and keeps counts at zero or above.
* Keep voting controls usable after a request fails and display an error message.
* Keep vote counts out of automatically generated excerpts.
* Use accessible buttons for voting and preserve links for configured login pages.
* Load public voting scripts and styles when controls are displayed.
* Remove the Facebook embed from the settings screen.

= 1.1.6 = 
* Fix: User IP being saved in comments meta instead of post meta

= 1.1.5 = 
* Fix: Ommitted like dislike icon being appended in RSS content 

= 1.1.4 = 
* Fixed user ip related issue

= 1.1.3 = 
* Fixed a security issue

= 1.1.2 = 
* Fixed security issue

= 1.1.1 = 
* Fixed security issue

= 1.1.0 = 
* Added undo feature for like and dislike action
* Added already liked disliked icon color option

= 1.0.9 = 
* Fixed few undefined index warnings
* Added fontawesome loading disable in the frontend option

= 1.0.8 = 
* WP 6.0 compatibility checked

= 1.0.6 = 
* WP 5.7 compatibility checked

= 1.0.5 = 
* Fixed login restriction mode issue
* Fixed ajax load issue
* Fixed some security issues

= 1.0.4 = 
* WP 5.6 compatibility checked

= 1.0.3 = 
* Added Post Like Dislike Count Info Metabox
* Added an option to display 0 by default
* Added alt tag in the custom image
* Removed default post type select 
* Added [posts_like_dislike] shortcode

= 1.0.2 = 
* WP 5.4 compatibility checked

= 1.0.1 = 
* Added custom post type support
* Updated the backend settings save mechanism
* Added array sanitization functions

= 1.0.0 =
* Initial plugin commit to wordpress.org repository

== Upgrade Notice ==
There is a new update. Please update to the latest version to get the new features and bug fixes.





