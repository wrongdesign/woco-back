<?php

require $_SERVER['DOCUMENT_ROOT'].'/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/headers.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/utils/utils.php';

$departments = $_GET['departments'] ?? null;

if (!isset($mysqli) || !($mysqli instanceof mysqli)) {
    http_response_code(500);
    echo json_encode([
        "status" => 500,
        "message" => "Ошибка подключения к базе данных"
    ]);
    exit;
}

$departmentIds = [];
if ($departments) {
    $departmentIds = array_map('intval', explode(',', $departments));
    $departmentIds = array_filter($departmentIds);
}

if (!empty($departmentIds)) {
    $escapedIds = array_map([$mysqli, 'real_escape_string'], $departmentIds);
    $idsString = implode("','", $escapedIds);
    
    $query = "SELECT * FROM tasks WHERE department IN ('$idsString')";
} else {
    $query = "SELECT * FROM tasks";
}

$result = $mysqli->query($query);

$tasks = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $tasks[] = $row;
    }
}

echo json_encode($services);
