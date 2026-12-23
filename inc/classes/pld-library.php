<?php

defined('ABSPATH') or exit;

if (!class_exists('PLD_Library')) {

    class PLD_Library {

        const POST_ID_PATTERN = '/^[1-9][0-9]*$/D';
        const VOTE_TYPE_PATTERN = '/^(like|dislike)$/D';

        var $pld_settings;

        function __construct() {
            $this->pld_settings = get_option('pld_settings');
        }

        function print_array($array) {
            echo '<pre>' . esc_html(wp_json_encode($array, JSON_PRETTY_PRINT | JSON_PARTIAL_OUTPUT_ON_ERROR)) . '</pre>';
        }

        /**
         * Returns default settings array
         *
         * @return array
         *
         * @since 1.0.0
         */
        function get_default_settings() {
            $default_settings = array();
            $default_settings['basic_settings']['status'] = 0;
            $default_settings['basic_settings']['like_dislike_position'] = 'after';
            $default_settings['basic_settings']['like_dislike_display'] = 'both';
            $default_settings['basic_settings']['like_dislike_resistriction'] = 'cookie';
            $default_settings['basic_settings']['display_order'] = 'like-dislike';
            $default_settings['basic_settings']['like_hover_text'] = '';
            $default_settings['basic_settings']['dislike_hover_text'] = '';
            $default_settings['design_settings']['template'] = 'template-1';
            $default_settings['design_settings']['like_icon'] = '';
            $default_settings['design_settings']['dislike_icon'] = '';
            $default_settings['design_settings']['icon_color'] = '';
            $default_settings['design_settings']['count_color'] = '';
            /**
             * Filters deault settings
             *
             * @param array $default_settings Default settings.
             *
             * @since 1.0.0
             */
            return apply_filters('pld_default_settings', $default_settings);
        }

        /**
         * Returns visitors IP address
         *
         * @return string $ip
         *
         * @since 1.0.0
         */
        function get_user_IP() {
            $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '';

            // If the IP is in an unexpected format, fallback to a default
            if (filter_var($ip, FILTER_VALIDATE_IP) === false) {
                $ip = '127.0.0.1';
            }
            return $ip;
        }

        /**
         * Find a post that the current visitor can view and vote on.
         */
        protected function get_vote_post($post_id) {
            if ((!is_string($post_id) && !is_int($post_id)) || !preg_match(self::POST_ID_PATTERN, (string) $post_id)) {
                return null;
            }

            $post_id = filter_var($post_id, FILTER_VALIDATE_INT);
            $post = $post_id ? get_post($post_id) : null;
            if (!$post || post_password_required($post)) {
                return null;
            }

            $type = get_post_type_object($post->post_type);
            $status = get_post_status_object($post->post_status);
            if (!$type || !$status) {
                return null;
            }

            $public_type = $type->publicly_queryable || ($type->_builtin && $type->public);
            if ($public_type && $status->public) {
                return $post;
            }

            $capability = $public_type ? 'read_post' : 'edit_post';
            return ($status->public || $status->private) && is_user_logged_in() && current_user_can($capability, $post->ID)
                ? $post
                : null;
        }

        protected function get_vote_restriction($settings) {
            $restriction = isset($settings['basic_settings']['like_dislike_resistriction'])
                ? $settings['basic_settings']['like_dislike_resistriction']
                : 'cookie';
            return in_array($restriction, array('cookie', 'ip', 'user', 'no'), true) ? $restriction : 'cookie';
        }

        /**
         * Keep the existing vote identifiers and metadata keys for upgrades.
         */
        protected function get_vote_state($post_id, $restriction) {
            $state = array('voted' => false, 'type' => '');

            if ($restriction === 'cookie') {
                $cookie = 'pld_' . $post_id;
                $state['voted'] = isset($_COOKIE[$cookie]);
                $type = $state['voted'] && is_string($_COOKIE[$cookie])
                    ? filter_var(wp_unslash($_COOKIE[$cookie]), FILTER_VALIDATE_REGEXP, array('options' => array('regexp' => self::VOTE_TYPE_PATTERN)))
                    : '';
            } elseif ($restriction === 'ip' || $restriction === 'user') {
                $is_ip = $restriction === 'ip';
                $voter = $is_ip ? $this->get_user_IP() : get_current_user_id();
                if (!$voter) {
                    return $state;
                }

                $member_meta = $is_ip ? 'pld_ips' : 'pld_users';
                $type_meta = $member_meta . '_info';
                $members = get_post_meta($post_id, $member_meta, true);
                $types = get_post_meta($post_id, $type_meta, true);
                $members = is_array($members) ? $members : array();
                $types = is_array($types) ? $types : array();
                $key = $is_ip ? md5($voter) : $voter;

                // Older user metadata can contain either numeric IDs or strings.
                $state['voted'] = in_array($voter, $members, $is_ip);
                $type = $state['voted'] && isset($types[$key]) ? $types[$key] : '';
                $state += compact('voter', 'key', 'members', 'types', 'member_meta', 'type_meta');
            } else {
                return $state;
            }

            $state['type'] = in_array($type, array('like', 'dislike'), true) ? $type : '';
            return $state;
        }

        /**
         * Sanitizes Multi Dimensional Array
         * @param array $array
         * @param array $sanitize_rule
         * @return array
         *
         * @since 1.0.0
         */
        function sanitize_array($array = array(), $sanitize_rule = array()) {
            if (!is_array($array) || count($array) == 0) {
                return array();
            }

            foreach ($array as $k => $v) {
                if (!is_array($v)) {

                    $default_sanitize_rule = (is_numeric($k)) ? 'html' : 'text';
                    $sanitize_type = isset($sanitize_rule[$k]) ? $sanitize_rule[$k] : $default_sanitize_rule;
                    $array[$k] = $this->sanitize_value($v, $sanitize_type);
                }
                if (is_array($v)) {
                    $array[$k] = $this->sanitize_array($v, $sanitize_rule);
                }
            }

            return $array;
        }

        /**
         * Sanitizes Value
         *
         * @param type $value
         * @param type $sanitize_type
         * @return string
         *
         * @since 1.0.0
         */
        function sanitize_value($value = '', $sanitize_type = 'text') {
            switch ($sanitize_type) {
                case 'html':
                    return $this->sanitize_html($value);
                    break;
                default:
                    return sanitize_text_field($value);
                    break;
            }
        }

        /**
         * Sanitizes the content by bypassing allowed html
         *
         * @param string $text
         * @return string
         *
         * @since 1.0.0
         */
        function sanitize_html($text) {
            $allowed_html = wp_kses_allowed_html('post');
            return wp_kses($text, $allowed_html);
        }

        /**
         * Prints display none
         *
         * @param string $param1
         * @param string $param2
         *
         * @since 1.0.5
         */
        function display_none($param1, $param2) {
            if ($param1 != $param2) {
                echo 'style="display:none"';
            }
        }

        /**
         * Returns current page URL
         *
         * @since 1.0.5
         */
        function get_current_page_url() {
            if (!isset($_SERVER['HTTP_HOST'], $_SERVER['REQUEST_URI'])) {
                return home_url('/');
            }

            return esc_url_raw(
                (is_ssl() ? 'https://' : 'http://')
                . sanitize_text_field(wp_unslash($_SERVER['HTTP_HOST']))
                . esc_url_raw(wp_unslash($_SERVER['REQUEST_URI']))
            );
        }
    }
}
