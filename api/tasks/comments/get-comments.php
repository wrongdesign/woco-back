<?php

require $_SERVER['DOCUMENT_ROOT'].'/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/headers.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/utils/utils.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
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

$task_id = $_GET['task_id'] ?? null;

checkFields([$task_id]);

$query = "SELECT 
                tc.*,
                u.id AS user_id,
                u.first_name,
                u.last_name,
                u.email,
                u.role,
                u.phone,
                u.departments
            FROM task_comments tc
            LEFT JOIN users u ON tc.author_id = u.id
            WHERE tc.task_id = '$task_id'
            ORDER BY tc.created_at DESC";

$result = $mysqli->query($query);

if (!$result) {
    http_response_code(500);
    echo json_encode([
        'status' => 500,
        'message' => 'Ошибка получения списка комментариев.',
    ]);
    exit;
}

$comments = [];
while ($row = $result->fetch_assoc()) {
    $comments[] = $row;
}

$commentsTree = buildCommentTree($comments);

header('Content-Type: application/json');
echo json_encode($commentsTree);