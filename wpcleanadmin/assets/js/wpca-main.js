/**
 * Admin Clean Kit — 全局 AJAX 错误提示
 *
 * 设置页 Tab / 表单 / 保存提示分别由 settings 目录下的脚本负责。
 * 本文件仅提供跨页面统一的 AJAX 失败提示，避免各模块重复 alert。
 *
 * @package WPCA
 * @version 1.11.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */
(function ($) {
    'use strict';

    window.WPCleanAdmin = window.WPCleanAdmin || {};

    $(document).ajaxError(function (event, xhr, settings, error) {
        console.error('WPCA AJAX Error:', error);

        var l10n = window.wpcaSettingsLocalize || {};
        var $notice = $('#wpca-ajax-notice');
        if (!$notice.length) {
            $notice = $('<div>')
                .attr('id', 'wpca-ajax-notice')
                .attr('role', 'status')
                .attr('aria-live', 'polite')
                .addClass('wpca-inline-message wpca-inline-error');
            $('body').append($notice);
        }
        $notice.text(l10n.ajax_error || 'An AJAX request failed. Please try again.').show();
    });
})(jQuery);
