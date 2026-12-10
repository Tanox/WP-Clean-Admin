/**
 * Admin Kit Chan Dashboard JS
 *
 * @package WPAK
 * @version 1.11.2
 */
jQuery(document).ready(function($) {
    /**
     * DOC-010A: lazy-fill the dashboard stats skeleton via AJAX.
     * Uses .text() only so server values are never injected as HTML.
     */
    var $stats = $('#wpak-dashboard-stats');
    if ($stats.length && window.wpak_dashboard_vars) {
        $.ajax({
            url: wpak_dashboard_vars.ajax_url,
            type: 'POST',
            data: {
                action: 'wpak_dashboard_stats',
                _wpnonce: wpak_dashboard_vars.nonce
            },
            dataType: 'json',
            success: function(response) {
                if (!response || !response.success || !response.data) {
                    $stats.attr('aria-busy', 'false');
                    $stats.find('.wpak-stat-value').text('—');
                    return;
                }
                $.each(response.data, function(key, value) {
                    var $field = $stats.find('.wpak-stat-value[data-stat="' + key + '"]');
                    if ($field.length) {
                        $field.text(value === null || value === undefined ? '' : String(value));
                    }
                });
                $stats.find('.wpak-stat-skeleton').removeClass('wpak-stat-skeleton');
                $stats.attr('aria-busy', 'false');
            },
            error: function() {
                $stats.attr('aria-busy', 'false');
                $stats.find('.wpak-stat-value').text('—');
            }
        });
    }
});
