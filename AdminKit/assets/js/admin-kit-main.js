/**
 * Admin Kit — 全局 AJAX 错误提示
 *
 * 设置页 Tab / 表单 / 保存提示分别由 settings 目录下的脚本负责。
 * 本文件仅提供跨页面统一的 AJAX 失败提示，避免各模块重复 alert。
 *
 * @package Admin Kit
 * @version 3.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */
(function ($) {
    'use strict';

    window.AdminKit = window.AdminKit || {};

    $(document).ajaxError(function (event, xhr, settings, error) {
        console.error('Admin Kit AJAX Error:', error);

        var l10n = window.adminKitSettingsLocalize || {};
        var $notice = $('#admin-kit-ajax-notice');
        if (!$notice.length) {
            $notice = $('<div>')
                .attr('id', 'admin-kit-ajax-notice')
                .attr('role', 'status')
                .attr('aria-live', 'polite')
                .addClass('admin-kit-inline-message admin-kit-inline-error');
            $('body').append($notice);
        }
        $notice.text(l10n.ajax_error || 'An AJAX request failed. Please try again.').show();
    });
})(jQuery);
