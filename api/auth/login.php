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
$password = $_GET['password'] ?? null;

$final_access_line = $email.$password;

$final_access_line_hash = hash('SHA256', $final_access_line);

$result = $mysqli->query("SELECT id, first_name, last_name, email, phone FROM users WHERE email='$email' AND pwd='$password' LIMIT 1");

$user = $result->fetch_assoc();

if ($user === null) {
    http_response_code(404);
    echo json_encode([
        'status' => 404,
        'message' => 'Авторизационные данные неверные',
    ]);
    exit;
}

$userId = $user['id'];
$code = rand(100000, 999999);
$token = hash('SHA256', $code.$email);

$mysqli->query("DELETE FROM session WHERE user_id='$userId'");

$mysqli->query("INSERT INTO session (user_id, token) VALUES ('$userId', '$token')");

header('Content-Type: application/json');
echo json_encode([
    "user" => $user,
    "access_token" => $token,
]);