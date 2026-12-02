/**
 * WP Clean Admin Settings — 保存提示与 AJAX
 *
 * @package WPCleanAdmin\Modules\Admin\Settings
 * @version 1.9.19
 * @author Tanox
 * @since 1.9.19
 */

(function ($) {
    'use strict';

    var Settings = window.WPCleanAdmin && window.WPCleanAdmin.Settings ? window.WPCleanAdmin.Settings : {};

    var l10n = window.wpcaSettingsLocalize || {
        savingText: 'Saving...',
        successText: 'Settings saved successfully.',
        errorText: 'Error saving settings.',
        ajaxurl: ''
    };

    /**
     * Show saving message
     */
    Settings.showSaving = function () {
        $('#wpca-save-message').empty().append($('<span>').addClass('wpca-saving').text(l10n.savingText)).show();
    };

    /**
     * Show success message
     */
    Settings.showSuccess = function () {
        $('#wpca-save-message').empty().append($('<span>').addClass('wpca-success').text(l10n.successText));

        setTimeout(function () {
            Settings.hideSaveMessage();
        }, 3000);
    };

    /**
     * Show error message
     */
    Settings.showError = function () {
        $('#wpca-save-message').empty().append($('<span>').addClass('wpca-error').text(l10n.errorText));
    };

    /**
     * Hide save message
     */
    Settings.hideSaveMessage = function () {
        $('#wpca-save-message').hide().empty();
    };

    /**
     * 样式由 assets/css/wpca-settings.css 提供，保留空方法兼容旧调用
     */
    Settings.setupSaveMessage = function () {
        return;
    };

    /**
     * Handle AJAX save
     */
    Settings.ajaxSave = function (data, callback) {
        $.ajax({
            url: l10n.ajaxurl,
            type: 'POST',
            data: data,
            dataType: 'json',
            beforeSend: function () {
                Settings.showSaving();
            },
            success: function (response) {
                if (response && response.success) {
                    Settings.showSuccess();
                } else {
                    Settings.showError();
                }
                if (callback) {
                    callback(response);
                }
            },
            error: function () {
                Settings.showError();
                if (callback) {
                    callback({ success: false });
                }
            }
        });
    };

    window.WPCleanAdmin = window.WPCleanAdmin || {};
    window.WPCleanAdmin.Settings = Settings;
    window.WPCleanAdminSettings = Settings;

})(jQuery);
