<?php

require $_SERVER['DOCUMENT_ROOT'].'/api/read-db.php';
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

$json = file_get_contents('php://input');
$data = json_decode($json, true);

$id = $data['id'] ?? "";
$email = $data['email'] ?? "";
$password = $data['password'] ?? "";

$final_access_line_hash = getPwdHash($email, $password);

$mysqli->query("UPDATE users SET pwd='$final_access_line_hash' WHERE id='$id'");

header('Content-Type: application/json');
http_response_code(200);
echo json_encode([
    "status" => 200,
    "message" => "Пароль успешно изменен",
]);