function pld_setCookie(cname, cvalue, exdays) {
    var d = new Date();
    d.setTime(d.getTime() + (exdays * 24 * 60 * 60 * 1000));
    var expires = "expires=" + d.toUTCString();
    document.cookie = cname + "=" + cvalue + "; " + expires;
}

function pld_getCookie(cname) {
    var name = cname + "=";
    var ca = document.cookie.split(';');
    for (var i = 0; i < ca.length; i++) {
        var c = ca[i];
        while (c.charAt(0) == ' ') {
            c = c.substring(1);
        }
        if (c.indexOf(name) == 0) {
            return c.substring(name.length, c.length);
        }
    }
    return "";
}

jQuery(document).ready(function ($) {
    var pending = Object.create(null);

    $('body').on('click', 'button.pld-like-dislike-trigger, a.pld-like-dislike-trigger', function (event) {
        var trigger = $(this);
        if (trigger.is('a') && trigger.attr('href') !== 'javascript:void(0)') {
            return;
        }
        event.preventDefault();

        var postId = trigger.attr('data-post-id');
        var restriction = trigger.attr('data-restriction');
        var undo = trigger.hasClass('pld-undo-trigger');
        if (!postId || pending[postId] || (!undo && trigger.attr('data-already-liked') === '1')) {
            return;
        }

        var controls = $('.pld-like-dislike-trigger').filter(function () {
            return $(this).attr('data-post-id') === postId;
        });
        var status = trigger.closest('.pld-like-dislike-wrap').find('.pld-status');
        pending[postId] = true;
        controls.closest('.pld-like-dislike-wrap').find('.pld-status').text('');

        function showError(response) {
            status.text(response && response.message ? response.message : pld_js_object.vote_error);
        }

        $.ajax({
            type: 'POST',
            url: pld_js_object.admin_ajax_url,
            dataType: 'json',
            data: {
                action: undo ? 'pld_post_undo_ajax_action' : 'pld_post_ajax_action',
                post_id: postId,
                type: trigger.attr('data-trigger-type'),
                response_format: 'json',
                _wpnonce: pld_js_object.admin_ajax_nonce
            }
        }).done(function (response) {
            if (!response || !response.success || typeof response.latest_count !== 'number') {
                showError(response);
                return;
            }

            var voted = restriction !== 'no' && !undo;
            controls.each(function () {
                var control = $(this);
                var reaction = control.attr('data-trigger-type');
                var selected = voted && reaction === response.type;

                if (reaction === response.type) {
                    var showZero = control.closest('.pld-like-dislike-wrap').attr('data-display-zero') === '1';
                    control.closest('.pld-common-wrap').find('.pld-count-wrap')
                        .text(response.latest_count || showZero ? response.latest_count : '');
                }

                control.attr('data-already-liked', voted ? '1' : '0')
                    .data('already-liked', voted ? 1 : 0)
                    .toggleClass('pld-prevent', voted)
                    .toggleClass('pld-undo-trigger', selected)
                    .toggleClass('pld-undo-' + reaction + '-trigger', selected);
                if (restriction !== 'no' && control.is('button')) {
                    control.attr({
                        'aria-pressed': selected ? 'true' : 'false',
                        'aria-disabled': voted && !selected ? 'true' : 'false'
                    });
                }
            });
        }).fail(function (request) {
            showError(request.responseJSON);
        }).always(function () {
            delete pending[postId];
        });
    });

    $('.pld-like-dislike-wrap br, .pld-like-dislike-wrap p').remove();
});
