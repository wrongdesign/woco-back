<?php

require $_SERVER['DOCUMENT_ROOT'] . '/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'] . '/api/headers.php';
require $_SERVER['DOCUMENT_ROOT'] . '/api/utils/utils.php';


$role = $_GET['role'] ?? null;
$limit = $_GET['limit'] ?? null;

checkFields([$role, $limit]);

$query = "SELECT id, first_name, last_name, email, phone, role, departments, status FROM users WHERE role='$role' ORDER BY RAND() LIMIT ".intval($limit);

$result = $mysqli->query($query);

$admins = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $row['departments'] = json_decode($row['departments'], true);
        $admins[] = $row;
    }
}

echo json_encode($admins);