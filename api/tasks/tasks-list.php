<?php

require $_SERVER['DOCUMENT_ROOT'] . '/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'] . '/api/headers.php';
require $_SERVER['DOCUMENT_ROOT'] . '/api/utils/utils.php';

$departments = $_GET['departments'] ?? null;
$user_id = $_GET['user_id'] ?? null;
$role = $_GET['role'] ?? null;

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

$conditions = [];

switch ($role) {
    case "admin":
        break;
    case "support":
        $conditions[] = "creator = '" . $mysqli->real_escape_string($user_id) . "'";
        break;
    case "executor":
        $escapedUserId = $mysqli->real_escape_string($user_id);
        $conditions[] = "(executor = '$escapedUserId' OR executor IS NULL OR executor = '')";

        if (!empty($departmentIds)) {
            $escapedIds = array_map([$mysqli, 'real_escape_string'], $departmentIds);
            $idsString = implode("','", $escapedIds);

            $deptQuery = "SELECT dep_id FROM departments WHERE dep_head = '$escapedUserId' AND dep_id IN ('$idsString')";
            $deptResult = $mysqli->query($deptQuery);

            if ($deptResult && $deptResult->num_rows > 0) {
                $headDeptIds = [];
                while ($deptRow = $deptResult->fetch_assoc()) {
                    $headDeptIds[] = $deptRow['dep_id'];
                }

                if (!empty($headDeptIds)) {
                    $headIdsString = implode("','", array_map([$mysqli, 'real_escape_string'], $headDeptIds));
                    $conditions[] = "department IN ('$headIdsString')";
                }
            }
        }
        break;
    default:
        http_response_code(404);
        echo json_encode([
            "status" => 404,
            "message" => "Указанная роль не существует"
        ]);
        exit;
}

if (!empty($departmentIds) && $role !== 'admin') {
    $escapedIds = array_map([$mysqli, 'real_escape_string'], $departmentIds);
    $idsString = implode("','", $escapedIds);
    $conditions[] = "department IN ('$idsString')";
}

if (!empty($conditions)) {
    $whereClause = "WHERE " . implode(" AND ", $conditions);
    $query = "SELECT * FROM tasks $whereClause";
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

echo json_encode($tasks);