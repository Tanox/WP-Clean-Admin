/**
 * Admin Clean Kit Dashboard JS
 *
 * @package WPCA
 * @version 1.11.1
 */
jQuery(document).ready(function($) {
    /**
     * DOC-010A: lazy-fill the dashboard stats skeleton via AJAX.
     * Uses .text() only so server values are never injected as HTML.
     */
    var $stats = $('#wpca-dashboard-stats');
    if ($stats.length && window.wpca_dashboard_vars) {
        $.ajax({
            url: wpca_dashboard_vars.ajax_url,
            type: 'POST',
            data: {
                action: 'wpca_dashboard_stats',
                _wpnonce: wpca_dashboard_vars.nonce
            },
            dataType: 'json',
            success: function(response) {
                if (!response || !response.success || !response.data) {
                    $stats.attr('aria-busy', 'false');
                    $stats.find('.wpca-stat-value').text('—');
                    return;
                }
                $.each(response.data, function(key, value) {
                    var $field = $stats.find('.wpca-stat-value[data-stat="' + key + '"]');
                    if ($field.length) {
                        $field.text(value === null || value === undefined ? '' : String(value));
                    }
                });
                $stats.find('.wpca-stat-skeleton').removeClass('wpca-stat-skeleton');
                $stats.attr('aria-busy', 'false');
            },
            error: function() {
                $stats.attr('aria-busy', 'false');
                $stats.find('.wpca-stat-value').text('—');
            }
        });
    }
});
