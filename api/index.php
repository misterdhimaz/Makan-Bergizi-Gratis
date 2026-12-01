<?php

/**
 * Vercel Serverless Entrypoint untuk SIM-MBG SPPG Sungai Selayur 1.
 * Menyiapkan direktori /tmp yang writable sebelum mem-bootstrap Laravel.
 */
$tmpDirs = [
    '/tmp/views',
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
];

foreach ($tmpDirs as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

require __DIR__.'/../public/index.php';
