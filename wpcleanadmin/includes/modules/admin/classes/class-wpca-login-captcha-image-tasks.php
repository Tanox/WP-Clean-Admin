<?php
/**
 * WPCleanAdmin Login Captcha Image Tasks
 *
 * 负责渲染登录验证码 PNG 图像（GD 缺失时返回 500）。
 * 主类 `Login_Captcha` 通过 `use LoginCaptchaImageTasks;` 组合。
 *
 * @package WPCleanAdmin
 * @version 1.9.20
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.9.18
 */

namespace WPCleanAdmin\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Login captcha image tasks
 */
trait LoginCaptchaImageTasks {

    /**
     * Generate CAPTCHA image
     */
    public function generate_captcha_image(): void {
        // GD 扩展缺失时直接返回 500，避免调用未定义函数导致致命错误
        if ( ! function_exists( 'imagecreatetruecolor' ) ) {
            if ( function_exists( '\status_header' ) ) {
                \status_header( 500 );
            }
            exit;
        }

        // Generate CAPTCHA code
        $code = $this->generate_captcha();

        // Create image
        $width  = 120;
        $height = 40;

        $image = imagecreatetruecolor( $width, $height );

        // Set colors
        $bg_color   = imagecolorallocate( $image, 240, 240, 240 );
        $text_color = imagecolorallocate( $image, 30, 30, 30 );
        $line_color = imagecolorallocate( $image, 150, 150, 150 );

        // Fill background
        imagefilledrectangle( $image, 0, 0, $width, $height, $bg_color );

        // Add noise lines
        for ( $i = 0; $i < 5; $i++ ) {
            imageline( $image, rand( 0, $width ), rand( 0, $height ), rand( 0, $width ), rand( 0, $height ), $line_color );
        }

        // Add text
        $font        = 5;
        $text_width  = imagefontwidth( $font ) * strlen( $code );
        $text_height = imagefontheight( $font );
        $x           = ( $width - $text_width ) / 2;
        $y           = ( $height - $text_height ) / 2;

        imagestring( $image, $font, $x, $y, $code, $text_color );

        // Output image
        header( 'Content-type: image/png' );
        imagepng( $image );
        imagedestroy( $image );
        exit;
    }
}
