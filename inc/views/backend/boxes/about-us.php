<?php
defined('ABSPATH') or exit;
?>
<div class="pld-settings-section" data-settings-ref="about" style="display:none;">
	<h3><?php esc_html_e( 'Who we are ?', 'posts-like-dislike' ); ?></h3>
	<p><?php echo wp_kses_post( __( 'We are WP Happy Coders {:)} ,bunch of <strong>WordPress Developers</strong> with enthusiasm towards <strong>WordPress</strong> trying to spread happiness through WordPress by developing some Handy Wordpress Plugins.', 'posts-like-dislike' ) ); ?></p>
	<p><?php echo wp_kses_post( __( 'If you really liked our plugin then please give us a rating from <a href="https://wordpress.org/support/plugin/posts-like-dislike/reviews/#form" target="_blank">here</a>. That\'s the only way to keep us motivated to make the plugin even better.', 'posts-like-dislike' ) ); ?></p>
	<h3><?php esc_html_e( 'Like us on facebook for latest updates', 'posts-like-dislike' ); ?></h3>
	<p><a href="https://www.facebook.com/wphappycoders"><?php esc_html_e('WP Happy Coders on Facebook', 'posts-like-dislike'); ?></a></p>
</div>
