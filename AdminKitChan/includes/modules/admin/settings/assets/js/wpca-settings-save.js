/**
 * Admin Kit Chan Settings — 保存提示与 AJAX
 *
 * @package WPCleanAdmin\Modules\Admin\Settings
 * @version 1.11.2
 * @author Tanox
 * @since 1.9.19
 */

(function ($) {
    'use strict';

    var Settings = window.WPCleanAdmin && window.WPCleanAdmin.Settings ? window.WPCleanAdmin.Settings : {};

    var l10n = window.wpakSettingsLocalize || {
        savingText: 'Saving...',
        successText: 'Settings saved successfully.',
        errorText: 'Error saving settings.'
    };

    /**
     * Show saving message
     */
    Settings.showSaving = function () {
        $('#wpak-save-message').empty().append($('<span>').addClass('wpak-saving').text(l10n.savingText)).show();
    };

    /**
     * Show success message
     */
    Settings.showSuccess = function () {
        $('#wpak-save-message').empty().append($('<span>').addClass('wpak-success').text(l10n.successText));

        setTimeout(function () {
            Settings.hideSaveMessage();
        }, 3000);
    };

    /**
     * Show error message
     */
    Settings.showError = function () {
        $('#wpak-save-message').empty().append($('<span>').addClass('wpak-error').text(l10n.errorText));
    };

    /**
     * Hide save message
     */
    Settings.hideSaveMessage = function () {
        $('#wpak-save-message').hide().empty();
    };

    window.WPCleanAdmin = window.WPCleanAdmin || {};
    window.WPCleanAdmin.Settings = Settings;
    window.WPCleanAdminSettings = Settings;

})(jQuery);
