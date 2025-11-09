<?php

if (php_sapi_name() !== 'cli' && $_SERVER['SCRIPT_FILENAME'] === __FILE__) {
    header('HTTP/1.0 403 Forbidden');
    die('Доступ запрещен');
}

$mysqli = new mysqli(
    "localhost:3306",
    "root",
    "A12345678!a",
    "woco"
);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$mysqli->set_charset("utf8mb4");