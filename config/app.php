<?php
/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 1.1.1 
 * Date 18-09-2024
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */

$appUrl = env('APP_URL');
if (empty($appUrl)) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $appUrl = $scheme . '://' . $host . '/';
}
$appUrl = rtrim($appUrl, '/') . '/';
$sitePath = '/' . trim(env('SITE_PATH', '/'), '/') . '/';
$sitePath = ($sitePath === '//') ? '/' : $sitePath;
$databaseName = env('DB_DATABASE', '');
$randomKey = env('APP_RANDOM_KEY');
$randomKey = !empty($randomKey)
    ? $randomKey
    : md5('$$#*d*934FD546' . $databaseName . '$$#fdsDFDsfd84348fDF8f*d*');

return [
    'timezone' => env('APP_TIMEZONE'),
    'site_path' => $sitePath,
    'asset' => $appUrl,
    'admin' => $appUrl . "admin/",
    "token" => md5(env('MSHD')),
    "author" => env('AUTHOR'),
    "environment" => env('ENVIRONMENT', 'dev'),
    "mobile" => env('MOBILE', 'false'),
    'random_key' => $randomKey,
    'recaptcha' => [
        'active' => env('GG_RECAPTCHA', false),
        'urlapi' => env('GG_URLAPI'),
        'sitekey' => env('GG_SITEKEY'),
        'secretkey' => env('GG_SECRETKEY')
    ],
    'langs' => [
        "vi" => 'Tiếng Việt'
    ],
    'slugs' => [
        "vi" => 'Tiếng Việt'
    ],
    'lang_default' => env('LANG_DEFAULT', 'vi'),
    'seo_default' => env('LANG_SEO_DEFAULT', 'vi'),
    'langconfig' => env('LANG_CONFIG', 'session'),
    'cache_file' => env('CACHE_HTML', false),
    'cache_pages_time' => env('CACHE_HTML_TIME', 10),
    'nocache' => [],
    'web_prefix' => substr($sitePath, 0, -1) . ((env('LANG_CONFIG') == 'link') ? '/{language}' : ''),
    'admin_prefix' => ($sitePath . 'admin'),
    'aliases' => [
        "Auth" => \NINA\Core\Support\Facades\Auth::class,
        "Email" => \NINA\Core\Support\Facades\Email::class,
        "Comment" => \NINA\Core\Support\Facades\Comment::class,
        "Cart" => \NINA\Facade\Cart::class
    ],
    'providers' => [
        \NINA\Providers\EmailServiceProvider::class,
        \NINA\Providers\CommentServiceProvider::class,
        \NINA\Cart\CartServiceProvider::class
    ]
];
