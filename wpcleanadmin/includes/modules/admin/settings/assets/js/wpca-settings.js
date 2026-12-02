/**
 * WP Clean Admin Settings — 核心交互（Tab / 表单 / 折叠）
 *
 * 保存提示与 AJAX 见 wpca-settings-save.js；菜单定制草图交互见 wpca-settings-menu.js。
 *
 * @package WPCleanAdmin\Modules\Admin\Settings
 * @version 1.9.19
 * @author Tanox
 * @since 1.8.0
 */

(function ($) {
    'use strict';

    window.WPCleanAdmin = window.WPCleanAdmin || {};
    WPCleanAdmin.Settings = WPCleanAdmin.Settings || {};

    /**
     * Initialize settings functionality
     */
    WPCleanAdmin.Settings.init = function () {
        this.setupTabs();
        this.setupFormHandling();
        this.setupSectionToggle();

        if (typeof this.setupMenuCustomization === 'function') {
            this.setupMenuCustomization();
        }

        if (typeof this.setupSaveMessage === 'function') {
            this.setupSaveMessage();
        }
    };

    /**
     * Setup settings tabs functionality
     */
    WPCleanAdmin.Settings.setupTabs = function () {
        var tabButtons = $('.wpca-tab-button');
        var tabContents = $('.wpca-tab-content');

        function activateTab(tabId) {
            if (!$('#wpca-tab-' + tabId).length) {
                return;
            }

            tabButtons.removeClass('active').attr('aria-selected', 'false');
            tabContents.removeClass('active');

            tabButtons.filter('[data-tab="' + tabId + '"]').addClass('active').attr('aria-selected', 'true');
            $('#wpca-tab-' + tabId).addClass('active');
        }

        tabButtons.on('click', function () {
            var tabId = $(this).data('tab');

            activateTab(tabId);

            var $form = $('#wpca-settings-form');
            if ($form.length && $.fn.animate) {
                $('html, body').animate({
                    scrollTop: $form.offset().top - 20
                }, 300);
            }

            window.history.replaceState({ tab: tabId }, '', '?page=wp-clean-admin&tab=' + encodeURIComponent(tabId));
        });

        // Handle hash change
        $(window).on('hashchange', function () {
            var hash = window.location.hash.substring(1);
            if (hash.indexOf('tab-') === 0) {
                activateTab(hash.replace('tab-', ''));
            }
        });

        // Initialize from URL parameter
        var initialTab = new URLSearchParams(window.location.search).get('tab');
        if (initialTab) {
            activateTab(initialTab);
        }
    };

    /**
     * Setup form submission handling
     */
    WPCleanAdmin.Settings.setupFormHandling = function () {
        var form = $('#wpca-settings-form');

        // AJAX 保存路径预留；原生提交时页面会重载
        form.on('submit_success', function () {
            if (typeof WPCleanAdmin.Settings.showSuccess === 'function') {
                WPCleanAdmin.Settings.showSuccess();
            }
        });

        form.on('submit_error', function () {
            if (typeof WPCleanAdmin.Settings.showError === 'function') {
                WPCleanAdmin.Settings.showError();
            }
        });

        form.on('submit', function () {
            // 仅提示保存中，不禁用提交按钮（禁用会导致部分浏览器丢弃原生提交）
            if (typeof WPCleanAdmin.Settings.showSaving === 'function') {
                WPCleanAdmin.Settings.showSaving();
            }
        });

        form.on('reset', function () {
            setTimeout(function () {
                if (typeof WPCleanAdmin.Settings.hideSaveMessage === 'function') {
                    WPCleanAdmin.Settings.hideSaveMessage();
                }
            }, 100);
        });
    };

    /**
     * Setup section toggle functionality
     */
    WPCleanAdmin.Settings.setupSectionToggle = function () {
        $('.wpca-settings-section h3').on('click', function (e) {
            if ($(e.target).is('input, label, a, button')) {
                return;
            }

            var section = $(this).closest('.wpca-settings-section');
            section.toggleClass('collapsed');
            section.nextUntil('.wpca-settings-section').slideToggle(200);
        });
    };

    $(document).ready(function () {
        WPCleanAdmin.Settings.init();
    });

    window.WPCleanAdminSettings = WPCleanAdmin.Settings;

})(jQuery);
