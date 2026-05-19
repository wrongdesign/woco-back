<?php

require $_SERVER['DOCUMENT_ROOT'] . '/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'] . '/api/headers.php';
require $_SERVER['DOCUMENT_ROOT'] . '/api/utils/utils.php';

$ids = $_GET['ids'] ?? null;

if (!isset($mysqli) || !($mysqli instanceof mysqli)) {
    http_response_code(500);
    echo json_encode([
        "status" => 500,
        "message" => "Ошибка подключения к базе данных"
    ]);
    exit;
}

$query = "SELECT id, first_name, last_name, email, phone, role, departments, status FROM users";

if ($ids && trim($ids) !== '') {
    $idsArray = separateStringToArray($ids);
    if (!empty($idsArray)) {
        $idsString = arrayToQueryString($idsArray, $mysqli);
        $query .= " WHERE id IN ('$idsString')";
    }
}

$result = $mysqli->query($query);

$admins = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $row['departments'] = json_decode($row['departments'], true);
        $admins[] = $row;
    }
}

echo json_encode($admins);