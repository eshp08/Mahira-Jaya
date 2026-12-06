<?php
declare(strict_types=1);
define('APP_NAME', 'Mahira Jaya');
define('BASE_URL', '/mahira_jaya/public/index.php');
date_default_timezone_set('Asia/Jakarta');
if (session_status() !== PHP_SESSION_ACTIVE) {
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params(['httponly'=>true,'secure'=>$https,'samesite'=>'Lax','path'=>'/']);
    session_start();
}
