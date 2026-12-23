<?php
defined('ABSPATH') or exit;

$target_id = isset($atts['id']) ? $atts['id'] : get_the_ID();
$target_post = $this->get_vote_post($target_id);
if (!$target_post) {
    return;
}

$post_id = (int) $target_post->ID;
$pld_settings = get_option('pld_settings');
if (empty($pld_settings['basic_settings']['status']) && empty($shortcode)) {
    return;
}

do_action('pld_enqueue_vote_assets');

$like_count = get_post_meta($post_id, 'pld_like_count', true);
$dislike_count = get_post_meta($post_id, 'pld_dislike_count', true);
$restriction = $this->get_vote_restriction($pld_settings);
$vote_state = $this->get_vote_state($post_id, $restriction);
$login_link = '';
if ($restriction === 'user' && !is_user_logged_in() && !empty($pld_settings['basic_settings']['login_link'])) {
    $login_link = esc_url($pld_settings['basic_settings']['login_link']);
    if ($login_link === '#') {
        $login_link = '';
    }
}

$display_zero = !empty($pld_settings['basic_settings']['display_zero']);
if (!$like_count) {
    $like_count = $display_zero ? 0 : '';
}
if (!$dislike_count) {
    $dislike_count = $display_zero ? 0 : '';
}

/**
 * Filters like count
 *
 * @param type int $like_count
 * @param type int $post_id
 *
 * @since 1.0.0
 */
$like_count = apply_filters('pld_like_count', $like_count, $post_id);

/**
 * Filters dislike count
 *
 * @param type int $dislike_count
 * @param type int $post_id
 *
 * @since 1.0.0
 */
$dislike_count = apply_filters('pld_dislike_count', $dislike_count, $post_id);

$like_title = !empty($pld_settings['basic_settings']['like_hover_text'])
    ? $pld_settings['basic_settings']['like_hover_text']
    : __('Like', 'posts-like-dislike');
$dislike_title = !empty($pld_settings['basic_settings']['dislike_hover_text'])
    ? $pld_settings['basic_settings']['dislike_hover_text']
    : __('Dislike', 'posts-like-dislike');
?>
<div class="pld-like-dislike-wrap pld-<?php echo esc_attr($pld_settings['design_settings']['template']); ?>" data-display-zero="<?php echo $display_zero ? '1' : '0'; ?>">
    <?php
    /**
     * Like Dislike Order
     */
    if ($pld_settings['basic_settings']['display_order'] == 'like-dislike') {
        if ($pld_settings['basic_settings']['like_dislike_display'] != 'dislike_only') {
            include(PLD_PATH . 'inc/views/frontend/like.php');
        }
        if ($pld_settings['basic_settings']['like_dislike_display'] != 'like_only') {
            include(PLD_PATH . 'inc/views/frontend/dislike.php');
        }
    } else {
        /**
         * Dislike Like Order
         */
        if ($pld_settings['basic_settings']['like_dislike_display'] != 'like_only') {
            include(PLD_PATH . 'inc/views/frontend/dislike.php');
        }
        if ($pld_settings['basic_settings']['like_dislike_display'] != 'dislike_only') {
            include(PLD_PATH . 'inc/views/frontend/like.php');
        }
    }
    ?>
    <span class="pld-status" role="status"></span>
</div>
