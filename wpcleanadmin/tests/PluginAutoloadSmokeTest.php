<?php
/**
 * Autoload smoke tests
 *
 * 验证 modules 子命名空间（modular，运行期唯一权威体系）的关键类均可被
 * autoloader 正确加载。历史上 modules/** 曾误写根命名空间，与根版同名类
 * 产生 FQCN 冲突（Cannot declare class fatal），本测试用于回归防护。
 * 注：根命名空间 legacy 类已于 1.9.12 归档至 archive/（运行期不加载），
 * 相关断言随之移除。
 *
 * @package WPCleanAdmin
 * @version 1.9.19
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use PHPUnit\Framework\TestCase;

/**
 * PluginAutoloadSmokeTest 类。
 */
class PluginAutoloadSmokeTest extends TestCase {

    /**
	 * 提供应由 autoloader 加载成功的类清单。
	 *
	 * @return array
	 */
    public function classProvider(): array {
        return array(
            // modules 子命名空间（modular 类体系）。
            array( 'WPCleanAdmin\\Modules\\Core\\Classes\\Core' ),
            array( 'WPCleanAdmin\\Modules\\Core\\Classes\\Module_Loader' ),
            array( 'WPCleanAdmin\\Modules\\Core\\Classes\\Error_Handler' ),
            array( 'WPCleanAdmin\\Modules\\Admin\\Classes\\Dashboard' ),
            array( 'WPCleanAdmin\\Modules\\Admin\\Classes\\Login' ),
            array( 'WPCleanAdmin\\Modules\\Admin\\Classes\\Menu_Customizer' ),
            array( 'WPCleanAdmin\\Modules\\Admin\\Classes\\Menu_Manager' ),
            array( 'WPCleanAdmin\\Modules\\Admin\\Classes\\Permissions' ),
            array( 'WPCleanAdmin\\Modules\\Admin\\Classes\\User_Roles' ),
            array( 'WPCleanAdmin\\Modules\\Admin\\Settings\\Settings' ),
            array( 'WPCleanAdmin\\Modules\\Utilities\\Classes\\Helpers' ),
            array( 'WPCleanAdmin\\Modules\\Utilities\\Classes\\Cache' ),
            array( 'WPCleanAdmin\\Modules\\Utilities\\Classes\\Resources' ),
            array( 'WPCleanAdmin\\Modules\\Utilities\\Classes\\I18n' ),
        );
    }

    /**
	 * 断言类可被 autoloader 加载且声明成功。
	 *
	 * @dataProvider classProvider
	 * @param string $fqcn 完整类名.
	 * @return void
	 */
    public function test_class_is_autoloadable( string $fqcn ): void {
        $this->assertTrue(
            class_exists( $fqcn, true ),
            sprintf( 'Autoloader failed to load class: %s', $fqcn )
        );
    }
}
