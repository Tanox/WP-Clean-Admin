<?php
/**
 * WPCleanAdmin Helpers Format Time Tasks
 *
 * 承载时间格式化逻辑，由 HelpersFormatTasks 以组合 trait 方式引入。
 *
 * @package WPCleanAdmin
 * @version  1.11.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.11.0
 */

namespace WPCleanAdmin\Modules\Utilities\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 时间格式化任务（trait）。
 */
trait HelpersFormatTimeTasks {

    /**
     * Format seconds to human readable time
     *
     * @param int $seconds Seconds to format.
     * @return string Human readable time
     */
    public function format_seconds( int $seconds ): string {
        $days    = floor( $seconds / 86400 );
        $hours   = floor( ( $seconds % 86400 ) / 3600 );
        $minutes = floor( ( $seconds % 3600 ) / 60 );
        $seconds = $seconds % 60;

        $result = array();

        if ( $days > 0 ) {
            /* translators: %d: number of days. */
            $result[] = sprintf( \_n( '%d day', '%d days', $days, 'admin-clean-kit' ), $days );
        }
        if ( $hours > 0 ) {
            /* translators: %d: number of hours. */
            $result[] = sprintf( \_n( '%d hour', '%d hours', $hours, 'admin-clean-kit' ), $hours );
        }
        if ( $minutes > 0 ) {
            /* translators: %d: number of minutes. */
            $result[] = sprintf( \_n( '%d minute', '%d minutes', $minutes, 'admin-clean-kit' ), $minutes );
        }
        if ( $seconds > 0 ) {
            /* translators: %d: number of seconds. */
            $result[] = sprintf( \_n( '%d second', '%d seconds', $seconds, 'admin-clean-kit' ), $seconds );
        }

        return implode( ', ', $result );
    }
}
