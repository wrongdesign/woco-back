<?php

require $_SERVER['DOCUMENT_ROOT'].'/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/headers.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/utils/utils.php';

methodCheck($_SERVER['REQUEST_METHOD'] !== 'POST');

$json = file_get_contents('php://input');
$data = json_decode($json, true);

$task_id = $data['task_id'] ?? null;
$hours = $data['hours'] ?? null;
$minuties = $data['minuties'] ?? null;
$comment = $data['comment'] ?? null;

checkFields([$task_id, $hours ?? $minuties ?? $comment]);

$params = "task_id";
$values =  "'$task_id'";

$message = "Трудозатрата: ";

if ($hours) {
    $params .= ", hours";
    $values .=  ", '$hours'";
    $message .= "$hours часов ";
}

if ($minuties) {
    $params .= ", minuties";
    $values .=  ", '$minuties'";
    $message .= "$minuties минут.";
}

if ($comment) {
    $params .= ", comment";
    $values .=  ", '$comment'";
    $message .= "Действия: $comment";
}

$result = $mysqli->query("INSERT INTO task_trackings ($params) VALUES ($values)");

if (!$result) {
    http_response_code(500);
    echo json_encode([
        'status' => 500,
        'message' => "Ошибка добавления трудозатрат.",
    ]);
    exit;
}

$mysqli->query("INSERT INTO task_history (task_id, title, operation) VALUES ('$task_id', 'Добавление трудозатрат', '$message')");

http_response_code(204);