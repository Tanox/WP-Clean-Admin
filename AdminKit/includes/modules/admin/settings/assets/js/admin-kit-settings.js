/**
 * Admin Kit Settings — 核心交互（Tab / 表单 / 折叠）
 *
 * 保存提示与 AJAX 见 admin-kit-settings-save.js。
 *
 * @package AdminKit\Modules\Admin\Settings
 * @version 2.0.1
 * @author Tanox
 * @since 1.8.0
 */

(function ($) {
    'use strict';

    window.AdminKit = window.AdminKit || {};
    AdminKit.Settings = AdminKit.Settings || {};

    /**
     * Initialize settings functionality
     */
    AdminKit.Settings.init = function () {
        this.setupTabs();
        this.setupFormHandling();
        this.setupSectionToggle();
    };

    /**
     * Setup settings tabs functionality
     */
    AdminKit.Settings.setupTabs = function () {
        var tabButtons = $('.admin-kit-tab-button');
        var tabContents = $('.admin-kit-tab-content');

        function activateTab(tabId) {
            if (!$('#admin-kit-tab-' + tabId).length) {
                return;
            }

            tabButtons.removeClass('active').attr('aria-selected', 'false');
            tabContents.removeClass('active');

            tabButtons.filter('[data-tab="' + tabId + '"]').addClass('active').attr('aria-selected', 'true');
            $('#admin-kit-tab-' + tabId).addClass('active');
        }

        tabButtons.on('click', function () {
            var tabId = $(this).data('tab');

            activateTab(tabId);

            var $form = $('#admin-kit-settings-form');
            if ($form.length && $.fn.animate) {
                $('html, body').animate({
                    scrollTop: $form.offset().top - 20
                }, 300);
            }

            window.history.replaceState({ tab: tabId }, '', '?page=admin-kit&tab=' + encodeURIComponent(tabId));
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
    AdminKit.Settings.setupFormHandling = function () {
        var form = $('#admin-kit-settings-form');

        form.on('submit', function () {
            // 仅提示保存中，不禁用提交按钮（禁用会导致部分浏览器丢弃原生提交）
            if (typeof AdminKit.Settings.showSaving === 'function') {
                AdminKit.Settings.showSaving();
            }
        });

        form.on('reset', function () {
            setTimeout(function () {
                if (typeof AdminKit.Settings.hideSaveMessage === 'function') {
                    AdminKit.Settings.hideSaveMessage();
                }
            }, 100);
        });
    };

    /**
     * Setup section toggle functionality
     */
    AdminKit.Settings.setupSectionToggle = function () {
        $('.admin-kit-settings-section h3').on('click', function (e) {
            if ($(e.target).is('input, label, a, button')) {
                return;
            }

            var section = $(this).closest('.admin-kit-settings-section');
            section.toggleClass('collapsed');
            section.nextUntil('.admin-kit-settings-section').slideToggle(200);
        });
    };

    $(document).ready(function () {
        AdminKit.Settings.init();
    });

    window.AdminKitSettings = AdminKit.Settings;

})(jQuery);
