<?php
/**
 * WPCleanAdmin Login Captcha Tasks
 *
 * CAPTCHA 相关委托方法（转发至 `Login_Captcha`），公开 API 不变。
 * 主类 `Login` 通过 `use LoginCaptchaTasks;` 组合。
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

/**
 * Login captcha tasks
 */
trait LoginCaptchaTasks {

    /**
     * Initialize CAPTCHA (delegated)
     *
     * @return mixed
     */
    public function init_captcha() {
        $this->captcha->init();
    }

    /**
     * Generate CAPTCHA image (delegated)
     *
     * @return mixed
     */
    public function generate_captcha_image() {
        $this->captcha->generate_captcha_image();
    }

    /**
     * Render CAPTCHA form (delegated)
     *
     * @return mixed
     */
    public function render_captcha() {
        $this->captcha->render_captcha();
    }

    /**
     * Verify CAPTCHA (delegated)
     *
     * @param object $user 参数说明.
     * @param string $username 参数说明.
     * @param string $password 参数说明.
     * @return object
     */
    public function verify_captcha( $user, $username, $password ) {
        return $this->captcha->verify_captcha( $user, $username, $password );
    }
}
