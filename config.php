
<?php



// اطلاعات اصلی پروژه
define('SITE_NAME', 'Velvet Landing');

define('BASE_PATH', __DIR__);

// فایل ذخیره اطلاعات سایت
define('DATA_FILE', BASE_PATH . '/data.json');

// فایل مشخص‌کننده نصب اولیه
define('INSTALL_LOCK', BASE_PATH . '/installed.lock');

// محدودیت آپلود تصاویر
define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024);

// فرمت‌های مجاز تصاویر
define('ALLOWED_IMAGE_TYPES', [
    'image/jpeg',
    'image/png',
    'image/webp'
]);

// تنظیمات نشست کاربر
if (session_status() === PHP_SESSION_NONE) {

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_trans_sid', '0');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS'])
            && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}
