<?php

require $_SERVER['DOCUMENT_ROOT'].'/api/read-db.php';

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

$email = $_GET['email'] ?? null;

$result = $mysqli->query("SELECT id, status FROM users WHERE email='$email'");

$user = $result->fetch_assoc();

if ($user === null) {
    http_response_code(404);
    echo json_encode([
        'status' => 404,
        'message' => 'Пользователь не найден',
    ]);
    exit;
}

if ($user['status'] == "block") {
    http_response_code(404);
    echo json_encode([
        'status' => 404,
        'message' => 'Аккаунт заблокирован',
    ]);
    exit;
}

$user_id = $user['id'];

$mysqli->query("DELETE FROM session WHERE user_id='$user_id'");

$mysqli->query("INSERT INTO session (user_id, otp) VALUES ('$user_id', '111111')");

header('Content-Type: application/json');
echo json_encode([
    "user_id" => $user_id,
]);

