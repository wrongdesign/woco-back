<?php

require $_SERVER['DOCUMENT_ROOT'].'/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/headers.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/utils/utils.php';

methodCheck($_SERVER['REQUEST_METHOD'] !== 'PATCH');

$json = file_get_contents('php://input');
$data = json_decode($json, true);

$task_id = $data['task_id'] ?? null;
$status = $data['status'] ?? null;

checkFields([$task_id, $status]);

$qeury = "";

$message = "";

switch($status) {
    case "active": $query = "UPDATE tasks SET status='closed', closed=CURRENT_TIMESTAMP() WHERE id='$task_id'";
    $message = "Задача закрывается";
    break;
    case "closed": $query = "UPDATE tasks SET status='active', closed=NULL WHERE id='$task_id'";
    $message = "Задача возвращается в работу";
    break;
    default: http_response_code(404);
    echo json_encode([
        'status' => 404,
        'message' => 'Невозможно обработать статус.',
    ]);
    exit;
}

$result = $mysqli->query($query);

if (!$result) {
    http_response_code(500);
    echo json_encode([
        'status' => 500,
        'message' => "Не получилось обновить статус задачи.",
    ]);
    exit;
}

$mysqli->query("INSERT INTO task_history (task_id, title, operation) VALUES ('$task_id', 'Редактирование задачи', '$message')");

http_response_code(200);
echo json_encode([
    'status' => 200,
    'message' => "$message",
]);
exit;