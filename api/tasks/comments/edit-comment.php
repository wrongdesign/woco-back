<?php

require $_SERVER['DOCUMENT_ROOT'].'/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/headers.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/utils/utils.php';

if ($_SERVER['REQUEST_METHOD'] !== 'PATCH') {
    http_response_code(405);
    echo json_encode([
        'status' => 405,
        'message' => 'Method Not Allowed',
    ]);
    exit;
}

if (!isset($mysqli) || !($mysqli instanceof mysqli)) {
    http_response_code(500);
    echo json_encode([
        "status" => 500,
        "message" => "Ошибка подключения к базе данных"
    ]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$comment_id = $data['comment_id'] ?? null;
$task_id = $data['task_id'] ?? null;
$content = $data['content'] ?? null;

checkFields([$comment_id, $task_id, $content]);

$result = $mysqli->query("UPDATE task_comments SET content='$content' WHERE id='$comment_id' AND task_id='$task_id'");

if (!$result) {
    http_response_code(500);
    echo json_encode([
        'status' => 500,
        'message' => 'Ошибка обновления комментария.',
    ]);
    exit;
}

http_response_code(204);