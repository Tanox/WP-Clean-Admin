/**
 * Admin Kit Dashboard JS
 *
 * @package Admin Kit
 * @version 3.0.0
 */
jQuery(document).ready(function($) {
    /**
     * DOC-010A: lazy-fill the dashboard stats skeleton via AJAX.
     * Uses .text() only so server values are never injected as HTML.
     */
    var $stats = $('#admin-kit-dashboard-stats');
    if ($stats.length && window.admin_kit_dashboard_vars) {
        $.ajax({
            url: admin_kit_dashboard_vars.ajax_url,
            type: 'POST',
            data: {
                action: 'admin_kit_dashboard_stats',
                _wpnonce: admin_kit_dashboard_vars.nonce
            },
            dataType: 'json',
            success: function(response) {
                if (!response || !response.success || !response.data) {
                    $stats.attr('aria-busy', 'false');
                    $stats.find('.admin-kit-stat-value').text('—');
                    return;
                }
                $.each(response.data, function(key, value) {
                    var $field = $stats.find('.admin-kit-stat-value[data-stat="' + key + '"]');
                    if ($field.length) {
                        $field.text(value === null || value === undefined ? '' : String(value));
                    }
                });
                $stats.find('.admin-kit-stat-skeleton').removeClass('admin-kit-stat-skeleton');
                $stats.attr('aria-busy', 'false');
            },
            error: function() {
                $stats.attr('aria-busy', 'false');
                $stats.find('.admin-kit-stat-value').text('—');
            }
        });
    }
});
