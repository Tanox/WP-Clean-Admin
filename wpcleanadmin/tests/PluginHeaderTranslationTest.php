<?php
/**
 * Plugin header translation tests
 *
 * 插件列表读取 admin-clean-kit.php 的插件头 Description，而非 readme.txt。
 * 本测试锁定该描述在 POT / PO / MO 三处均有对应译文，避免语言包升级时漏译。
 *
 * @package WPCleanAdmin
 * @version 1.10.7
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use PHPUnit\Framework\TestCase;

/**
 * PluginHeaderTranslationTest 类。
 */
class PluginHeaderTranslationTest extends TestCase {

    /**
     * 返回插件头描述原文与中文译文。
     *
     * @return array
     */
    public function translationProvider(): array {
        return array(
            array( 'A comprehensive WordPress admin cleanup and optimization plugin', '一个全面的 WordPress 后台清理与优化插件' ),
        );
    }

    /**
     * 断言 POT 与两种 PO 目录均包含插件头描述条目。
     *
     * @dataProvider translationProvider
     * @param string $source  插件头描述原文.
     * @param string $zh_text 中文译文.
     * @return void
     */
    public function test_catalogs_contain_plugin_header_description( string $source, string $zh_text ): void {
        $dir  = dirname( __DIR__ ) . '/languages/';
        $pot  = (string) file_get_contents( $dir . 'admin-clean-kit.pot' );
        $zh   = (string) file_get_contents( $dir . 'admin-clean-kit-zh_CN.po' );
        $en   = (string) file_get_contents( $dir . 'admin-clean-kit-en_US.po' );
        $line = 'msgid "' . $source . '"';

        $this->assertStringContainsString( $line, $pot );
        $this->assertStringContainsString( $line, $zh );
        $this->assertStringContainsString( $line, $en );
        $this->assertStringContainsString( 'msgstr "' . $zh_text . '"', $zh );
        $this->assertStringContainsString( 'msgstr "' . $source . '"', $en );
    }

    /**
     * 断言编译后的中文 MO 包含插件头描述译文。
     *
     * @dataProvider translationProvider
     * @param string $source  插件头描述原文.
     * @param string $zh_text 中文译文.
     * @return void
     */
    public function test_compiled_zh_mo_contains_translation( string $source, string $zh_text ): void {
        unset( $source );

        $mo = (string) file_get_contents( dirname( __DIR__ ) . '/languages/admin-clean-kit-zh_CN.mo' );
        $this->assertStringContainsString( $zh_text, $mo );
    }
}
