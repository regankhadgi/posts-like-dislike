<?php
defined('ABSPATH') or exit;
?>
<div class="pld-settings-section" data-settings-ref="basic">
    <div class="pld-field-wrap">
        <label><?php esc_html_e('Status', 'posts-like-dislike'); ?></label>
        <div class="pld-field">
            <input type="checkbox" name="pld_settings[basic_settings][status]" class="pld-form-field" value="1" <?php echo (!empty($pld_settings['basic_settings']['status'])) ? 'checked="checked"' : ''; ?>/>
            <p class="description"><?php esc_html_e('Please check to enable posts like and dislike in frontend', 'posts-like-dislike'); ?></p>
        </div>
    </div>
    <div class="pld-field-wrap">
        <label><?php esc_html_e('Post Types', 'posts-like-dislike'); ?></label>
        <div class="pld-field">
            <?php
            $post_types = get_post_types(array('public' => true), 'object');
            $checked_post_types = (!empty($pld_settings['basic_settings']['post_types'])) ? $pld_settings['basic_settings']['post_types'] : array();
            foreach ($post_types as $post_type_name => $post_type_object) {
                ?>
                <label class="pld-checkbox-label"><input type="checkbox" name="pld_settings[basic_settings][post_types][]" value="<?php echo esc_attr($post_type_name); ?>" <?php echo (in_array($post_type_name, $checked_post_types)) ? 'checked="checked"' : ''; ?> class="pld-form-field"/><?php echo esc_attr($post_type_object->label); ?></label>
                <?php
            }
            ?>
            <p class="description"><?php esc_html_e('Please uncheck all of these if you are wiling to generate the like dislike icon through custom function.', 'posts-like-dislike'); ?></p>
        </div>
    </div>
    <div class="pld-field-wrap">
        <label><?php esc_html_e('Like Dislike Positiion', 'posts-like-dislike'); ?></label>
        <div class="pld-field">
            <select name="pld_settings[basic_settings][like_dislike_position]" class="pld-form-field">
                <option value="after" <?php selected($pld_settings['basic_settings']['like_dislike_position'], 'after'); ?>><?php esc_html_e('After Post', 'posts-like-dislike'); ?></option>
                <option value="before" <?php selected($pld_settings['basic_settings']['like_dislike_position'], 'before'); ?>><?php esc_html_e('Before Post', 'posts-like-dislike'); ?></option>
            </select>
        </div>
    </div>
    <div class="pld-field-wrap">
        <label><?php esc_html_e('Like Dislike Display', 'posts-like-dislike'); ?></label>
        <div class="pld-field">
            <select name="pld_settings[basic_settings][like_dislike_display]" class="pld-form-field">
                <option value="both" <?php selected($pld_settings['basic_settings']['like_dislike_display'], 'both'); ?>><?php esc_html_e('Display Both', 'posts-like-dislike'); ?></option>
                <option value="like_only" <?php selected($pld_settings['basic_settings']['like_dislike_display'], 'like_only'); ?>><?php esc_html_e('Display Like Only', 'posts-like-dislike'); ?></option>
                <option value="dislike_only" <?php selected($pld_settings['basic_settings']['like_dislike_display'], 'dislike_only'); ?>><?php esc_html_e('Display Dislike Only', 'posts-like-dislike'); ?></option>
            </select>
            <p class="description"><?php esc_html_e('Please choose where you want to display the like dislike buttons', 'posts-like-dislike'); ?></p>
        </div>
    </div>
    <div class="pld-field-wrap">
        <label><?php esc_html_e('Like Dislike Restriction', 'posts-like-dislike'); ?></label>
        <div class="pld-field">
            <select name="pld_settings[basic_settings][like_dislike_resistriction]" class="pld-form-field pld-toggle-trigger" data-toggle-class="pld-login-link">
                <option value="cookie" <?php selected($pld_settings['basic_settings']['like_dislike_resistriction'], 'cookie'); ?>><?php esc_html_e('Cookie Restriction', 'posts-like-dislike'); ?></option>
                <option value="ip" <?php selected($pld_settings['basic_settings']['like_dislike_resistriction'], 'ip'); ?>><?php esc_html_e('IP Restriction', 'posts-like-dislike'); ?></option>
                <option value="user" <?php selected($pld_settings['basic_settings']['like_dislike_resistriction'], 'user'); ?>><?php esc_html_e('Logged In User Restriction', 'posts-like-dislike'); ?></option>
                <option value="no" <?php selected($pld_settings['basic_settings']['like_dislike_resistriction'], 'no'); ?>><?php esc_html_e('No Restriction', 'posts-like-dislike'); ?></option>
            </select>
            <p class="description"><?php esc_html_e('Please choose the restriction you want to assign to likers and dislikers', 'posts-like-dislike'); ?></p>
        </div>
    </div>
    <div class="pld-field-wrap pld-login-link" data-toggle-value="user" <?php $this->display_none($pld_settings['basic_settings']['like_dislike_resistriction'], 'user'); ?>>
        <label><?php esc_html_e('Login Link', 'posts-like-dislike'); ?></label>
        <div class="pld-field">
            <input type="text" name="pld_settings[basic_settings][login_link]" class="pld-form-field" value="<?php echo (!empty($pld_settings['basic_settings']['login_link'])) ? esc_url($pld_settings['basic_settings']['login_link']) : ''; ?>"/>
            <p class="description"><?php esc_html_e('Please enter the login link where users will be redirected while trying to like or dislike without logging in. Please leave blank if you don\'t want to redirect users to login page.', 'posts-like-dislike'); ?></p>
        </div>
    </div>
    <div class="pld-field-wrap">
        <label><?php esc_html_e('Like Dislike Display Order', 'posts-like-dislike'); ?></label>
        <div class="pld-field">
            <select name="pld_settings[basic_settings][display_order]" class="pld-form-field">
                <option value="like-dislike" <?php selected($pld_settings['basic_settings']['display_order'], 'like-dislike'); ?>><?php esc_html_e('Like Dislike', 'posts-like-dislike'); ?></option>
                <option value="dislike-like" <?php selected($pld_settings['basic_settings']['display_order'], 'dislike-like'); ?>><?php esc_html_e('Dislike Like', 'posts-like-dislike'); ?></option>
            </select>
        </div>
    </div>
    <div class="pld-field-wrap">
        <label><?php esc_html_e("Like hover text", 'posts-like-dislike'); ?></label>
        <div class="pld-field">
            <input type="text" name="pld_settings[basic_settings][like_hover_text]" class="pld-form-field" value="<?php echo isset($pld_settings['basic_settings']['like_hover_text']) ? esc_attr($pld_settings['basic_settings']['like_hover_text']) : ''; ?>" placeholder="<?php esc_attr_e("Like", 'posts-like-dislike'); ?>"/>
        </div>
    </div>
    <div class="pld-field-wrap">
        <label><?php esc_html_e("Dislike hover text", 'posts-like-dislike'); ?></label>
        <div class="pld-field">
            <input type="text" name="pld_settings[basic_settings][dislike_hover_text]" class="pld-form-field" value="<?php echo isset($pld_settings['basic_settings']['dislike_hover_text']) ? esc_attr($pld_settings['basic_settings']['dislike_hover_text']) : ''; ?>" placeholder="<?php esc_attr_e('Dislike', 'posts-like-dislike'); ?>"/>
        </div>
    </div>
    <div class="pld-field-wrap">
        <label><?php esc_html_e('Display 0(Zero) by default', 'posts-like-dislike'); ?></label>
        <div class="pld-field">
            <input type="checkbox" name="pld_settings[basic_settings][display_zero]" class="pld-form-field" value="1" <?php echo (!empty($pld_settings['basic_settings']['display_zero'])) ? 'checked="checked"' : ''; ?>/>
            <p class="description"><?php esc_html_e('Please check if you want to show 0 for no likes and dislikes', 'posts-like-dislike'); ?></p>
        </div>
    </div>
    <div class="pld-field-wrap">
        <label><?php esc_html_e('Hide Counter Info Metabox', 'posts-like-dislike'); ?></label>
        <div class="pld-field">
            <input type="checkbox" name="pld_settings[basic_settings][hide_counter_info_metabox]" class="pld-form-field" value="1" <?php echo (!empty($pld_settings['basic_settings']['hide_counter_info_metabox'])) ? 'checked="checked"' : ''; ?>/>
            <p class="description"><?php esc_html_e('Please check if you want to hide the counter info metabox in the post edit screen. ', 'posts-like-dislike'); ?></p>
        </div>
    </div>
</div>