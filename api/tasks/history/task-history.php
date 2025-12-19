<?php

require $_SERVER['DOCUMENT_ROOT'].'/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/headers.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/utils/utils.php';

$task_id = $_GET['task_id'] ?? null;

checkFields([$task_id]);

$history = [];

$result = $mysqli->query("SELECT * FROM task_history WHERE task_id='$task_id' ORDER BY updated_at DESC");

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $history[] = $row;
    }
}

echo json_encode($history);