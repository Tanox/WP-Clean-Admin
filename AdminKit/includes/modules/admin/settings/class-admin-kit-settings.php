<?php
/**
 * AdminKit Settings Class
 *
 * @package AdminKit\Modules\Admin\Settings
 * @version 2.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Settings;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/class-admin-kit-settings-page.php';
require_once __DIR__ . '/class-admin-kit-settings-registration-tasks.php';
require_once __DIR__ . '/class-admin-kit-settings-render-tasks.php';
require_once __DIR__ . '/class-admin-kit-settings-enqueue-tasks.php';

/**
 * Settings 类。
 */
class Settings {

    use SettingsRegistrationTasks;
    use SettingsRenderTasks;
    use SettingsEnqueueTasks;

    /**
     * 成员说明。
     *
     * @var self|null
     */
    private static $instance = null;

    /**
     * 执行 getInstance。
     *
     * @return mixed
     */
    public static function getInstance() {
        if ( ! isset( self::$instance ) ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * 执行 __construct。
     *
     * @return void
     */
    private function __construct() {
        $this->init();
    }

    /**
     * 执行 init。
     *
     * @return void
     */
    public function init() {
        if ( function_exists( 'add_action' ) ) {
            \add_action( 'admin_menu', array( $this, 'register_settings_page' ) );
            \add_action( 'admin_init', array( $this, 'register_settings' ) );
            \add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
        }
    }
}
