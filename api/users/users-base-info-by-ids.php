<?php

require $_SERVER['DOCUMENT_ROOT'] . '/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'] . '/api/headers.php';
require $_SERVER['DOCUMENT_ROOT'] . '/api/utils/utils.php';

$ids = $_GET['ids'];

checkFields([$ids]);

if (!isset($mysqli) || !($mysqli instanceof mysqli)) {
    http_response_code(500);
    echo json_encode([
        "status" => 500,
        "message" => "Ошибка подключения к базе данных"
    ]);
    exit;
}

$idsArray = [];
if ($ids) {
    $idsArray = separateStringToArray($ids);
}

$idsString = arrayToQueryString($idsArray, $mysqli);

$result = $mysqli->query("SELECT id, first_name, last_name, email, phone FROM users WHERE id IN ('$idsString')");

$admins = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $admins[] = $row;
    }
}

echo json_encode($admins);