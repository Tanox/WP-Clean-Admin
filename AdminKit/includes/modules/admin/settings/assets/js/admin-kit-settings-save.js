/**
 * Admin Kit Settings — 保存提示与 AJAX
 *
 * @package AdminKit\Modules\Admin\Settings
 * @version 3.1.0
 * @author Tanox
 * @since 1.9.19
 */

(function ($) {
    'use strict';

    var Settings = window.AdminKit && window.AdminKit.Settings ? window.AdminKit.Settings : {};

    var l10n = window.adminKitSettingsLocalize || {
        savingText: 'Saving...',
        successText: 'Settings saved successfully.',
        errorText: 'Error saving settings.'
    };

    /**
     * Show saving message
     */
    Settings.showSaving = function () {
        $('#admin-kit-save-message').empty().append($('<span>').addClass('admin-kit-saving').text(l10n.savingText)).show();
    };

    /**
     * Show success message
     */
    Settings.showSuccess = function () {
        $('#admin-kit-save-message').empty().append($('<span>').addClass('admin-kit-success').text(l10n.successText));

        setTimeout(function () {
            Settings.hideSaveMessage();
        }, 3000);
    };

    /**
     * Show error message
     */
    Settings.showError = function () {
        $('#admin-kit-save-message').empty().append($('<span>').addClass('admin-kit-error').text(l10n.errorText));
    };

    /**
     * Hide save message
     */
    Settings.hideSaveMessage = function () {
        $('#admin-kit-save-message').hide().empty();
    };

    window.AdminKit = window.AdminKit || {};
    window.AdminKit.Settings = Settings;
    window.AdminKitSettings = Settings;

})(jQuery);
