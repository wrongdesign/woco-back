<?php

require $_SERVER['DOCUMENT_ROOT'].'/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/headers.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/utils/utils.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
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

$task_id = $data['task_id'] ?? null;
$author_id = $data['author_id'] ?? null;
$content = $data['content'] ?? null;
$parent_id = $data['parent_id'] ?? null;

checkFields([$task_id, $author_id, $content]);

$id = uniqid('', true);

$content = $mysqli->real_escape_string(trim($content));

if ($parent_id) {
    $sql = "INSERT INTO task_comments 
            (id, task_id, author_id, content, parent_id) 
            VALUES ('$id', '$task_id', '$author_id', '$content', '$parent_id')";
} else {
    $sql = "INSERT INTO task_comments 
            (id, task_id, author_id, content) 
            VALUES ('$id', '$task_id', '$author_id', '$content')";
}

if ($mysqli->query($sql)) {
    $get_sql = "SELECT 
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
            WHERE tc.id = '$id'
            LIMIT 1";
    
    $result = $mysqli->query($get_sql);
    
    if ($result && $comment = $result->fetch_assoc()) {
        $comment = structuredComment($comment);
        http_response_code(204);
        exit;
    } else {
        http_response_code(500);
        echo json_encode([
            'status' => 500,
            'message' => 'Ошибка выборки созданного комментария.',
        ]);
    }
} else {
    http_response_code(500);
    echo json_encode([
        'status' => 500,
        'message' => 'Ошибка создания комментария.',
    ]);
}