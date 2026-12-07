<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Single-folder layout: the Laravel app and its public files both live in this folder.
$appRoot = __DIR__;

if (file_exists($maintenance = $appRoot . '/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $appRoot . '/vendor/autoload.php';

/** @var \Illuminate\Foundation\Application $app */
$app = require_once $appRoot . '/bootstrap/app.php';

// public_path() = this folder (fonts/images used by PDFs live here)
$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
