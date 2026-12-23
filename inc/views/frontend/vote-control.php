<?php
defined('ABSPATH') or exit;

$selected = $vote_state['type'] === $reaction;
$blocked = $vote_state['voted'] && !$selected;
$classes = 'pld-' . $reaction . '-trigger pld-like-dislike-trigger';
if ($vote_state['voted']) {
    $classes .= ' pld-prevent';
}
if ($selected) {
    $classes .= ' pld-undo-' . $reaction . '-trigger pld-undo-trigger';
}
$template = $pld_settings['design_settings']['template'];
$custom_icon = $template === 'custom' && !empty($pld_settings['design_settings'][$reaction . '_icon'])
    ? $pld_settings['design_settings'][$reaction . '_icon']
    : '';
?>
<div class="pld-<?php echo esc_attr($reaction); ?>-wrap pld-common-wrap">
    <?php if ($login_link) : ?>
        <a href="<?php echo esc_url($login_link); ?>"
    <?php else : ?>
        <button type="button"
            <?php if ($restriction !== 'no') : ?>
                aria-pressed="<?php echo $selected ? 'true' : 'false'; ?>"
                aria-disabled="<?php echo $blocked ? 'true' : 'false'; ?>"
            <?php endif; ?>
    <?php endif; ?>
        class="<?php echo esc_attr($classes); ?>"
        title="<?php echo esc_attr($label); ?>"
        aria-label="<?php echo esc_attr($label); ?>"
        data-post-id="<?php echo esc_attr($post_id); ?>"
        data-trigger-type="<?php echo esc_attr($reaction); ?>"
        data-restriction="<?php echo esc_attr($restriction); ?>"
        data-already-liked="<?php echo $vote_state['voted'] ? '1' : '0'; ?>">
        <?php if (isset($icons[$template])) : ?>
            <i class="<?php echo esc_attr($icons[$template]); ?>" aria-hidden="true"></i>
        <?php elseif ($custom_icon) : ?>
            <img src="<?php echo esc_url($custom_icon); ?>" alt="" />
        <?php endif; ?>
        <?php
        /**
         * Renders additional icons or text inside a vote control.
         *
         * @param array $pld_settings Plugin settings.
         */
        do_action('pld_' . $reaction . '_template', $pld_settings);
        ?>
    <?php if ($login_link) : ?>
        </a>
    <?php else : ?>
        </button>
    <?php endif; ?>
    <span class="pld-<?php echo esc_attr($reaction); ?>-count-wrap pld-count-wrap" aria-live="polite"><?php echo esc_html($count); ?></span>
</div>
