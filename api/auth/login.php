<?php

require $_SERVER['DOCUMENT_ROOT'].'/api/read-db.php';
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

$email = $_GET['email'] ?? null;
$password = $_GET['password'] ?? null;

$final_access_line_hash = getPwdHash($email, $password);

$result = $mysqli->query("SELECT id, first_name, last_name, email, phone, role, departments FROM users WHERE email='$email' AND pwd='$final_access_line_hash' LIMIT 1");

$user = $result->fetch_assoc();

if ($user === null) {
    http_response_code(404);
    echo json_encode([
        'status' => 404,
        'message' => 'Авторизационные данные неверные',
    ]);
    exit;
}

$user['departments'] = json_decode($user['departments'], true);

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