<?php

require $_SERVER['DOCUMENT_ROOT'].'/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/headers.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/utils/utils.php';

$task_id = $_GET['task_id'] ?? "";

checkFields([$task_id]);

$result = $mysqli->query("SELECT * FROM task_details WHERE task_id='$task_id' LIMIT 1");

if (!$result && !$result->num_rows > 0) {
   http_response_code(404);
    echo json_encode([
        "status" => 404,
        "message" => "Задача не найдена."
    ]);
    exit;
}

$details = $result->fetch_assoc();

$files = [];

$files_result = $mysqli->query("SELECT file_name FROM files WHERE task_id='$task_id'");

if ($files_result && $files_result->num_rows > 0) {
    while ($row = $files_result->fetch_assoc()) {
        $files[] = $row['file_name'];
    }
}

$combined = array_merge($details, ['files' => $files]);
echo json_encode($combined);
