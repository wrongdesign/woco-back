<?php

require $_SERVER['DOCUMENT_ROOT'].'/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/headers.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/utils/utils.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);

$task_id = $data['task_id'] ?? "";
$file_name = $data['file_name'] ?? "";
$base64 = $data['base64'] ?? "";

checkFields([$task_id, $file_name, $base64]);

$stmt = $mysqli -> prepare("INSERT INTO files (task_id, file_name, base64) VALUES (?, ?, ?)");
$stmt -> bind_param("sss", $task_id, $file_name, $base64);
$stmt -> execute();
$stmt -> close();

header('Content-Type: application/json');
http_response_code(204);