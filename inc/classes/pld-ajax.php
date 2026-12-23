<?php

defined('ABSPATH') or exit;

if (!class_exists('PLD_Ajax')) {
    class PLD_Ajax extends PLD_Library {

        function __construct() {
            add_action('wp_ajax_pld_post_ajax_action', array($this, 'like_dislike_action'));
            add_action('wp_ajax_nopriv_pld_post_ajax_action', array($this, 'like_dislike_action'));
            add_action('wp_ajax_pld_post_undo_ajax_action', array($this, 'like_dislike_undo_action'));
            add_action('wp_ajax_nopriv_pld_post_undo_ajax_action', array($this, 'like_dislike_undo_action'));
        }

        function like_dislike_action() {
            $this->handle_vote(false);
        }

        function like_dislike_undo_action() {
            $this->handle_vote(true);
        }

        private function handle_vote($undo) {
            $nonce = isset($_POST['_wpnonce']) && is_string($_POST['_wpnonce'])
                ? sanitize_text_field(wp_unslash($_POST['_wpnonce']))
                : '';
            if (!$nonce || !wp_verify_nonce($nonce, 'pld-ajax-nonce')) {
                $this->send_response(array(
                    'success' => false,
                    'message' => __('Your voting session has expired. Reload the page and try again.', 'posts-like-dislike'),
                ), 403);
            }

            $requested_id = isset($_POST['post_id']) && is_string($_POST['post_id'])
                ? filter_var(wp_unslash($_POST['post_id']), FILTER_VALIDATE_REGEXP, array('options' => array('regexp' => self::POST_ID_PATTERN)))
                : false;
            $type = isset($_POST['type']) && is_string($_POST['type'])
                ? filter_var(wp_unslash($_POST['type']), FILTER_VALIDATE_REGEXP, array('options' => array('regexp' => self::VOTE_TYPE_PATTERN)))
                : false;
            $post = $this->get_vote_post($requested_id);
            if (!$post || !$type) {
                $this->send_response(array(
                    'success' => false,
                    'message' => __('This vote could not be accepted.', 'posts-like-dislike'),
                ), 400);
            }

            $post_id = (int) $post->ID;
            $settings = get_option('pld_settings');
            $restriction = $this->get_vote_restriction($settings);
            if ($restriction === 'user' && !is_user_logged_in()) {
                $this->send_response(array(
                    'success' => false,
                    'message' => __('Log in to vote.', 'posts-like-dislike'),
                ), 403);
            }

            $display = !empty($settings['basic_settings']['like_dislike_display'])
                ? $settings['basic_settings']['like_dislike_display']
                : 'both';
            if (!$undo && ($display === 'like_only' || $display === 'dislike_only') && $display !== $type . '_only') {
                $this->send_response(array(
                    'success' => false,
                    'message' => __('This vote could not be accepted.', 'posts-like-dislike'),
                ), 400);
            }

            do_action($undo ? 'pld_before_undo_ajax_process' : 'pld_before_ajax_process', $post_id);
            $response = $this->apply_vote($post_id, $type, $restriction, $undo);
            if ($response['success']) {
                do_action($undo ? 'pld_after_undo_ajax_process' : 'pld_after_ajax_process', $post_id);
            }
            $this->send_response($response, $response['success'] ? 200 : 409);
        }

        private function apply_vote($post_id, $type, $restriction, $undo) {
            global $wpdb;

            // Serialize count and voter changes for each post without changing the existing metadata schema.
            $lock = 'pld_vote_' . md5(DB_NAME . ':' . $wpdb->posts . ':' . $post_id);
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- MySQL advisory locks have no WordPress API and must execute on this connection.
            $locked = $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 2)', $lock));
            if ((string) $locked !== '1') {
                return $this->save_error();
            }

            $response = $this->save_error();
            $failure = null;
            try {
                $response = $this->apply_locked_vote($post_id, $type, $restriction, $undo);
            } catch (Exception $exception) {
                $failure = $exception;
            } catch (Throwable $error) {
                $failure = $error;
            }
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Release must execute on the same connection that acquired the lock.
            $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));

            if ($failure !== null) {
                throw $failure;
            }
            return $response;
        }

        private function apply_locked_vote($post_id, $type, $restriction, $undo) {
            // A request can have cached the post metadata before acquiring the lock.
            wp_cache_delete($post_id, 'post_meta');
            $state = $this->get_vote_state($post_id, $restriction);
            if ($undo) {
                if (!$state['type']) {
                    return array(
                        'success' => false,
                        'message' => __('There is no recorded vote to undo.', 'posts-like-dislike'),
                    );
                }
                $type = $state['type'];
            } elseif ($state['voted']) {
                return array(
                    'success' => false,
                    'message' => __('You have already voted. Reload the page to see your vote.', 'posts-like-dislike'),
                );
            }

            $count_key = 'pld_' . $type . '_count';
            $value = get_post_meta($post_id, $count_key, true);
            $count = is_numeric($value) ? max(0, (int) $value) : 0;
            if (!$undo && $count === PHP_INT_MAX) {
                return $this->save_error();
            }

            $next_count = $undo ? max(0, $count - 1) : $count + 1;
            $changes = array($count_key => $next_count);
            if (isset($state['member_meta'])) {
                if ($undo) {
                    $state['members'] = array_values(array_diff($state['members'], array($state['voter'])));
                    unset($state['types'][$state['key']]);
                } else {
                    $state['members'][] = $state['voter'];
                    $state['types'][$state['key']] = $type;
                }
                $changes[$state['member_meta']] = $state['members'];
                $changes[$state['type_meta']] = $state['types'];
            }

            if (!$this->save_vote_meta($post_id, $changes, $restriction === 'cookie', $type, $undo)) {
                return $this->save_error();
            }

            return array(
                'success' => true,
                'latest_count' => $next_count,
                'type' => $type,
            );
        }

        /**
         * Restore earlier writes if a later write or the cookie operation fails.
         */
        private function save_vote_meta($post_id, $changes, $cookie, $type, $undo) {
            $saved = array();
            foreach ($changes as $key => $value) {
                $exists = metadata_exists('post', $post_id, $key);
                $previous = get_post_meta($post_id, $key, true);
                if ($exists && ($previous === $value || (is_int($value) && $previous === (string) $value))) {
                    continue;
                }

                if (!update_post_meta($post_id, $key, $value)) {
                    $this->restore_vote_meta($post_id, $saved);
                    return false;
                }
                $saved[$key] = array($exists, $previous);
            }

            if ($cookie && (headers_sent() || !setcookie(
                'pld_' . $post_id,
                $undo ? '' : $type,
                $undo ? time() - DAY_IN_SECONDS : time() + YEAR_IN_SECONDS,
                '/',
                '',
                is_ssl(),
                true
            ))) {
                $this->restore_vote_meta($post_id, $saved);
                return false;
            }

            return true;
        }

        private function restore_vote_meta($post_id, $saved) {
            foreach (array_reverse($saved, true) as $key => $entry) {
                list($exists, $value) = $entry;
                if ($exists) {
                    update_post_meta($post_id, $key, wp_slash($value));
                } else {
                    delete_post_meta($post_id, $key);
                }
            }
        }

        private function save_error() {
            return array(
                'success' => false,
                'message' => __('Your vote could not be saved. Please try again.', 'posts-like-dislike'),
            );
        }

        private function send_response($response, $status) {
            // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Response format selection must also work when the vote nonce is invalid.
            if (isset($_POST['response_format']) && sanitize_key(wp_unslash($_POST['response_format'])) === 'json') {
                wp_send_json($response, $status);
            }

            // Cached 1.1.6 scripts expect a JSON string and parse the response themselves.
            echo wp_json_encode($response);
            wp_die();
        }
    }

    new PLD_Ajax();
}
