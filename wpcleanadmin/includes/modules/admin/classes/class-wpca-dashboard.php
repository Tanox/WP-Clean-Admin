<?php
/**
 * WPCleanAdmin Dashboard Class
 *
 * @package WPCleanAdmin
 * @version 1.10.2
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace WPCleanAdmin\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/class-wpca-dashboard-data.php';
require_once __DIR__ . '/class-wpca-dashboard-widget-tasks.php';
require_once __DIR__ . '/class-wpca-dashboard-data-tasks.php';
require_once __DIR__ . '/class-wpca-dashboard-ajax-tasks.php';

/**
 * Dashboard class
 */
class Dashboard {

    use DashboardWidgetTasks;
    use DashboardDataTasks;
    use DashboardAjaxTasks;

    /**
     * Singleton instance
     *
     * @var Dashboard
     */
    private static $instance = null;

    /**
     * 仪表盘数据获取器
     *
     * @var Dashboard_Data
     */
    private $data;

    /**
     * Get singleton instance
     *
     * @return Dashboard
     */
    public static function getInstance() {
        if ( ! isset( self::$instance ) ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     *
     * @return mixed
     */
    private function __construct() {
        $this->data = new Dashboard_Data();
        $this->init();
    }

    /**
     * Initialize the dashboard module
     *
     * @return mixed
     */
    public function init() {
        // Register dashboard widgets
        if ( function_exists( '\add_action' ) ) {
            \add_action( 'wp_dashboard_setup', array( $this, 'register_dashboard_widgets' ) );

            // Enqueue dashboard scripts and styles
            \add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_dashboard_scripts' ) );

            // Lazy stats endpoint (skeleton is rendered first, filled via AJAX)
            \add_action( 'wp_ajax_wpca_dashboard_stats', array( $this, 'ajax_get_stats' ) );
        }
    }
}
