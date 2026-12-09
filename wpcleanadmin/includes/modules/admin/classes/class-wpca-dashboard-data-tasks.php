<?php
/**
 * WPCleanAdmin Dashboard Data Tasks
 *
 * 仪表盘数据委托与快捷操作执行，公开 API 不变。
 * 主类 `Dashboard` 通过 `use DashboardDataTasks;` 组合。
 *
 * @package WPCleanAdmin
 * @version 1.10.7
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace WPCleanAdmin\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Dashboard data tasks
 */
trait DashboardDataTasks {

    /**
     * Get dashboard statistics (delegated to data handler)
     *
     * @return array
     */
    public function get_dashboard_stats(): array {
        return $this->data->get_dashboard_stats();
    }

    /**
     * Get system information (delegated to data handler)
     *
     * @return array
     */
    public function get_system_info(): array {
        return $this->data->get_system_info();
    }
}
