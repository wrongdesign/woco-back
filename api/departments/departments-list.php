<?php

require $_SERVER['DOCUMENT_ROOT'].'/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/headers.php';

if (!isset($mysqli) || !($mysqli instanceof mysqli)) {
    http_response_code(500);
    echo json_encode([
        "status" => 500,
        "message" => "Ошибка подключения к базе данных"
    ]);
    exit;
}

$result = $mysqli->query("SELECT * FROM departments");

$departments = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $departments[] = $row;
    }
}

echo json_encode($departments);