<?php
/**
 * AdminKit Login Captcha Image Tasks
 *
 * 负责渲染登录验证码 PNG 图像（GD 缺失时返回 500）。
 * 主类 `Login_Captcha` 通过 `use LoginCaptchaImageTasks;` 组合。
 *
 * @package AdminKit
 * @version 3.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.9.18
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Login captcha image tasks
 */
trait LoginCaptchaImageTasks {

    /**
     * Generate CAPTCHA image
     *
     * @return void
     */
    public function generate_captcha_image(): void {
        // GD 扩展缺失时直接返回 500，避免调用未定义函数导致致命错误
        if ( ! method_exists( $this, 'is_available' ) || ! $this->is_available() ) {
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
            imageline( $image, random_int( 0, $width ), random_int( 0, $height ), random_int( 0, $width ), random_int( 0, $height ), $line_color );
        }

        // Add text
        $font        = 5;
        $text_width  = imagefontwidth( $font ) * strlen( $code );
        $text_height = imagefontheight( $font );
        $x           = (int) ( ( $width - $text_width ) / 2 );
        $y           = (int) ( ( $height - $text_height ) / 2 );
        $width       = (int) $width;
        $height      = (int) $height;

        imagestring( $image, $font, $x, $y, $code, $text_color );

        // Output image
        header( 'Content-type: image/png' );
        header( 'Cache-Control: no-store, no-cache, must-revalidate, max-age=0' );
        header( 'Pragma: no-cache' );
        imagepng( $image );
        imagedestroy( $image );
        exit;
    }
}
