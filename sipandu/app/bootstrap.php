<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));

foreach (glob(ROOT . '/app/Core/*.php') as $f) require $f;
foreach (glob(ROOT . '/app/Controllers/*.php') as $f) require $f;

Env::load(ROOT . '/.env');
date_default_timezone_set(Env::get('APP_TIMEZONE', 'Asia/Jakarta'));

ini_set('display_errors', Env::get('APP_DEBUG') === 'true' ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', ROOT . '/storage/logs/php-error.log');
