<?php

require $_SERVER['DOCUMENT_ROOT'].'/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/headers.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/utils/utils.php';

$task_id = $_GET['task_id'] ?? "";
$file_id = $_GET['file_id'] ?? "";

checkFields([$task_id, $file_id]);

$result = $mysqli->query("SELECT * FROM files WHERE task_id='$task_id' AND id='$file_id'");

$services = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $services[] = $row;
    }
} else {
    http_response_code(404);
    echo json_encode([
        "status" => 404,
        "message" => "Файл не найден."
    ]);
    exit;
}

echo json_encode($services);