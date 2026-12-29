<?php

defined('ABSPATH') or exit;

if (!class_exists('PLD_Enqueue')) {

    class PLD_Enqueue {

        /**
         * Includes all the frontend and backend JS and CSS enqueues
         * 
         * @since 1.0.0
         */
        function __construct() {
            add_action('wp_enqueue_scripts', array($this, 'maybe_enqueue_frontend_assets'));
            add_action('pld_enqueue_vote_assets', array($this, 'register_frontend_assets'));
            add_action('admin_enqueue_scripts', array($this, 'register_backend_assets'));
        }

        public function maybe_enqueue_frontend_assets() {
            /**
             * Load vote assets before any controls render on the current page.
             *
             * Use this for integrations that first insert controls through an AJAX response.
             *
             * @param bool $enqueue Whether to load the vote assets early.
             */
            if (apply_filters('pld_enqueue_frontend_assets', false)) {
                $this->register_frontend_assets();
                return;
            }

            // Print icon styles in the head even when controls render after wp_head.
            global $wp_query;
            $settings = get_option('pld_settings');
            $types = !empty($settings['basic_settings']['status'])
                ? (array) ($settings['basic_settings']['post_types'] ?? array()) : array();
            foreach ($wp_query->posts ?? array() as $post) {
                if ($post instanceof WP_Post && (in_array($post->post_type, $types, true)
                    || has_shortcode($post->post_content, 'posts_like_dislike'))) {
                    $this->enqueue_frontend_styles($settings);
                    break;
                }
            }
        }

        private function enqueue_frontend_styles($pld_settings) {
            if (empty($pld_settings['design_settings']['disable_fontawesome'])) {
                /**
                 * Fontawesome 5 support 
                 * 
                 * @version 1.0.6
                 */
                wp_enqueue_style('pld-font-awesome', PLD_CSS_DIR . '/fontawesome/css/all.min.css', array(), PLD_VERSION);
            }
            wp_enqueue_style('pld-frontend', PLD_CSS_DIR . '/pld-frontend.css', array(), PLD_VERSION);
        }

        public function register_frontend_assets() {
            if (wp_script_is('pld-frontend', 'enqueued')) {
                return;
            }

            // Keep the render-time fallback for widgets and secondary queries.
            $pld_settings = get_option('pld_settings');
            $this->enqueue_frontend_styles($pld_settings);
            wp_enqueue_script('pld-frontend', PLD_JS_DIR . '/pld-frontend.js', array('jquery'), PLD_VERSION, true);
            $ajax_nonce = wp_create_nonce('pld-ajax-nonce');

            $js_object = array(
                'admin_ajax_url' => admin_url('admin-ajax.php'),
                'admin_ajax_nonce' => $ajax_nonce,
                'vote_error' => __('Your vote could not be saved. Please try again.', 'posts-like-dislike'),
            );
            wp_localize_script('pld-frontend', 'pld_js_object', $js_object);
        }

        function register_backend_assets($hook) {
            wp_enqueue_style('wp-color-picker');
            wp_enqueue_media();
            wp_enqueue_style('pld-admin-css', PLD_CSS_DIR . '/pld-backend.css', array(), PLD_VERSION);
            wp_enqueue_script('pld-admin-js', PLD_JS_DIR . '/pld-backend.js', array('jquery', 'wp-color-picker'), PLD_VERSION, false);
            $ajax_nonce = wp_create_nonce('pld-backend-ajax-nonce');
            $messages = array('wait' => __('Please wait', 'posts-like-dislike'), 'restore_confirm' => __('Are you sure you want to restore default settings?', 'posts-like-dislike'));
            $js_object = array('admin_ajax_url' => admin_url('admin-ajax.php'), 'admin_ajax_nonce' => $ajax_nonce, 'messages' => $messages);
            wp_localize_script('pld-admin-js', 'pld_admin_js_object', $js_object);
        }
    }

    new PLD_Enqueue();
}
