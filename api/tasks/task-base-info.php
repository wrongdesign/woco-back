<?php

require $_SERVER['DOCUMENT_ROOT'] . '/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'] . '/api/headers.php';
require $_SERVER['DOCUMENT_ROOT'] . '/api/utils/utils.php';

$task_id = $_GET['task_id'] ?? null;

checkFields([$task_id]);

if (!isset($mysqli) || !($mysqli instanceof mysqli)) {
    http_response_code(500);
    echo json_encode([
        "status" => 500,
        "message" => "Ошибка подключения к базе данных"
    ]);
    exit;
}

$result = $mysqli->query("SELECT * FROM tasks WHERE id='$task_id' LIMIT 1");

$task = $result->fetch_assoc();

echo json_encode($task);