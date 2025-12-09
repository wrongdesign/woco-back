<?php

require $_SERVER['DOCUMENT_ROOT'].'/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/headers.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/utils/utils.php';

$file_id = $_GET['file_id'] ?? "";

checkFields([$file_id]);

$result = $mysqli->query("SELECT file_name, base64 FROM files WHERE id='$file_id' LIMIT 1");

$file = $result->fetch_assoc();

if ($file === null) {
    http_response_code(404);
    echo json_encode([
        'status' => 404,
        'message' => 'Файл не найден',
    ]);
    exit;
}

echo json_encode($file);