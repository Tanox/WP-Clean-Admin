/**
 * Admin Kit — 后台菜单管理核心
 *
 * 收集表单状态并通过 AJAX 保存/重置；界面交互见 admin-kit-menu-manager-ui.js。
 *
 * @package AdminKit
 * @version 2.0.1
 * @author Tanox
 * @since 1.10.0
 */

(function ($) {
    'use strict';

    window.AdminKit = window.AdminKit || {};

    var Menu = window.AdminKit.Menu = window.AdminKit.Menu || {};
    var data = window.adminKitMenuManager || {};
    var messages = data.messages || {};
    var saving = false;

    function showMessage(text, isError) {
        var $box = $('#admin-kit-menu-message');

        if (!$box.length) {
            return;
        }

        $box.removeClass('is-error is-success')
            .addClass(isError ? 'is-error' : 'is-success')
            .text(text || '');
    }

    Menu.collect = function () {
        var settings = $.extend(true, {}, data.settings || {});
        var items = settings.menu_items || {};
        // 子菜单设置必须以普通对象承载 slug 键；数组会被 jQuery 序列化丢弃。
        var subItems = $.extend(true, {}, settings.submenu_items || {});
        var subOrder = {};
        var cleanItems = {};

        settings.enabled = true;
        settings.menu_order = [];

        $('#admin-kit-menu-list .admin-kit-menu-item').each(function () {
            var $item = $(this);
            var slug = $item.attr('data-slug');

            if (!slug) {
                return;
            }

            settings.menu_order.push(slug);

            cleanItems[slug] = $.extend({}, items[slug] || {});
            cleanItems[slug].hidden = $item.find('.admin-kit-menu-visible').is(':checked') ? 0 : 1;

            var children = [];

            $item.find('.admin-kit-menu-subitem').each(function () {
                var $sub = $(this);
                var parent = $sub.attr('data-parent');
                var childSlug = $sub.attr('data-slug');

                if (!parent || !childSlug) {
                    return;
                }

                children.push(childSlug);

                subItems[parent] = subItems[parent] || {};
                subItems[parent][childSlug] = $.extend({}, subItems[parent][childSlug] || {});
                subItems[parent][childSlug].hidden = $sub.find('.admin-kit-menu-sub-visible').is(':checked') ? 0 : 1;
            });

            // 二级菜单顺序按当前 DOM 顺序保存，后端只在同一父菜单内重排。
            if (children.length) {
                subOrder[slug] = children;
            }
        });

        settings.menu_items = cleanItems;
        settings.submenu_items = subItems;
        settings.submenu_order = subOrder;

        return settings;
    };

    function request(action, extraData, onSuccess, errorText) {
        if (saving || !data.ajaxUrl) {
            return;
        }

        saving = true;
        $('#admin-kit-menu-save, #admin-kit-menu-reset').prop('disabled', true);

        $.ajax({
            url: data.ajaxUrl,
            type: 'POST',
            dataType: 'json',
            data: $.extend({
                action: action,
                _wpnonce: data.nonce
            }, extraData || {})
        }).done(function (response) {
            if (response && response.success) {
                onSuccess(response);
                return;
            }

            showMessage((response && response.message) || errorText || messages.error, true);
        }).fail(function () {
            showMessage(errorText || messages.error, true);
        }).always(function () {
            saving = false;
            $('#admin-kit-menu-save, #admin-kit-menu-reset').prop('disabled', false);
        });
    }

    Menu.save = function () {
        showMessage(messages.saving, false);

        request('admin_kit_save_menu_customizer', { settings: Menu.collect() }, function () {
            showMessage(messages.saved, false);
            window.setTimeout(function () {
                window.location.reload();
            }, 700);
        });
    };

    Menu.reset = function () {
        if (!window.confirm(messages.confirmReset)) {
            return;
        }

        showMessage(messages.resetting, false);

        request('admin_kit_reset_menu_customizer', {}, function () {
            showMessage(messages.reset, false);
            window.setTimeout(function () {
                window.location.reload();
            }, 700);
        }, messages.resetError);
    };
})(jQuery);
