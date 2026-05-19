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

$user_id = $_GET['user_id'] ?? null;
$pin = $_GET['pin'] ?? null;
$type = $_GET['type'] ?? null;

checkFields([$user_id, $pin, $type]);

$getOtpCheck = $mysqli->query("SELECT user_id FROM session WHERE user_id='$user_id' AND otp='$pin'");

$otpSelect = $getOtpCheck->fetch_assoc();

if ($otpSelect === null) {
    http_response_code(404);
    echo json_encode([
        'status' => 404,
        'message' => 'Неверный код.',
    ]);
    exit;
}

$result = $mysqli->query("SELECT id, first_name, last_name, email, phone, role, departments FROM users WHERE id='$user_id' LIMIT 1");

$user = $result->fetch_assoc();

if ($user === null) {
    http_response_code(404);
    echo json_encode([
        'status' => 404,
        'message' => 'Пользователь не найден.',
    ]);
    exit;
}

$user['departments'] = json_decode($user['departments'], true);

$code = rand(100000, 999999);
$token = hash('SHA256', $code.$email);

if($type == "reset") {
    $token = "";
} else {
    $mysqli->query("UPDATE session SET token='$token' WHERE user_id='$user_id'");
}

header('Content-Type: application/json');
echo json_encode([
    "user" => $user,
    "access_token" => $token,
]);