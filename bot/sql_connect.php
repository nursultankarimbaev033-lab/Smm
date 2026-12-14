<?php
ob_start();
// Barcha maxfiy qiymatlar Render "Environment" bo'limidan olinadi
define("DB_SERVER",   getenv('DB_HOST') ?: 'localhost');
define("DB_PORT",     (int)(getenv('DB_PORT') ?: 3306));
define("DB_USERNAME", getenv('DB_USER'));
define("DB_PASSWORD", getenv('DB_PASS'));
define("DB_NAME",     getenv('DB_NAME'));
$site_url = $_SERVER['HTTP_HOST'];

$connect = mysqli_init();
$flags = 0;
if (getenv('DB_SSL')) { $flags = MYSQLI_CLIENT_SSL | MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT; }
mysqli_real_connect($connect, DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME, DB_PORT, null, $flags);
if (mysqli_connect_errno()) { http_response_code(500); error_log("DB xato: ".mysqli_connect_error()); exit("DB ulanmadi"); }
mysqli_set_charset($connect,"utf8mb4");
$bot = getenv('BOT_USERNAME') ?: "ArzonSmmBot";

$th = mysqli_query($connect,"SELECT * FROM `settings` WHERE id = 1");
$row = mysqli_fetch_assoc($th);
$theme = $row['site_theme'];
$style =$row['site_style'];
?>
