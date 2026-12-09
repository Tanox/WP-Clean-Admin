<?php
/**
 * WPCleanAdmin Polyfill Loader
 *
 * @package WPCleanAdmin
 * @version 1.10.2
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.9.17
 */

// 按依赖顺序加载拆分后的测试填充声明块。
require_once __DIR__ . '/wp-polyfill-core.php';
require_once __DIR__ . '/wp-polyfill-core-part2.php';
require_once __DIR__ . '/wp-polyfill-core-part3.php';
require_once __DIR__ . '/wp-polyfill-admin.php';
require_once __DIR__ . '/wp-polyfill-admin-part2.php';
