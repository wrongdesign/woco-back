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

echo json_encode($result->fetch_assoc());

