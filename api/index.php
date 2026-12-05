<?php

if (!is_dir('/tmp/views')) {
    mkdir('/tmp/views', 0777, true);
}

$dbSource = __DIR__ . '/../database/database.sqlite';
$dbTarget = '/tmp/database.sqlite';
if (file_exists($dbSource) && !file_exists($dbTarget)) {
    copy($dbSource, $dbTarget);
    chmod($dbTarget, 0666);
}

putenv('DB_DATABASE=/tmp/database.sqlite');
$_ENV['DB_DATABASE'] = '/tmp/database.sqlite';
$_SERVER['DB_DATABASE'] = '/tmp/database.sqlite';

require __DIR__ . '/../public/index.php';
