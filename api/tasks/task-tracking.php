<?php

require $_SERVER['DOCUMENT_ROOT'].'/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/headers.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/utils/utils.php';

methodCheck($_SERVER['REQUEST_METHOD'] !== 'POST');

$json = file_get_contents('php://input');
$data = json_decode($json, true);

$task_id = $data['task_id'] ?? null;
$user_id = $data['user_id'] ?? null;
$user_name = $data['user_name'] ?? null;
$hours = $data['hours'] ?? null;
$minutes = $data['minutes'] ?? null;
$comment = $data['comment'] ?? null;

checkFields([$task_id, $user_id, $hours ?? $minutes ?? $comment]);

$params = "task_id, user_id";
$values =  "'$task_id', '$user_id'";

$message = "Пользователь - $user_name. Трудозатрата - ";

if ($hours) {
    $params .= ", hours";
    $values .=  ", '$hours'";
    $message .= "$hours часов ";
}

if ($minutes) {
    $params .= ", minutes";
    $values .=  ", '$minutes'";
    $message .= "$minutes минут.";
}

if ($comment) {
    $params .= ", comment";
    $values .=  ", '$comment'";
    $message .= " Действия - $comment";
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