<?php

require $_SERVER['DOCUMENT_ROOT'].'/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/headers.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/utils/utils.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);

$title = $data['title'] ?? "";
$description = $data['description'] ?? "";
$priority = $data['priority'] ?? "";
$service = $data['service'] ?? "";
$department = $data['department'] ?? "";
$deadline = $data['deadline'] ?? "";
$estimate = $data['estimate'] ?? "";
$creator = $data['creator'] ?? "";

checkFields([$title, $description, $priority, $service, $department, $deadline, $estimate, $creator]);

$status = "pending";

$stmt = $mysqli -> prepare("INSERT INTO tasks (title, status, priority, creator, department) VALUES (?, ?, ?, ?, ?)");
$stmt -> bind_param("sssss", $title, $status, $priority, $creator, $department);
$stmt -> execute();
$insertedId = $stmt->insert_id;
$stmt -> close();

$stmt = $mysqli -> prepare("INSERT INTO task_details (task_id, service, deadline, estimate, description) VALUES (?, ?, ?, ?, ?)");
$stmt -> bind_param("sssss", $insertedId, $service, $deadline, $estimate, $description);
$stmt -> execute();
$stmt -> close();

$result = $mysqli->query("SELECT first_name, last_name FROM users WHERE id='$creator'");

$message = "";

if ($result) {
    $user = $result->fetch_assoc();

    $message = $user['first_name']." ".$user['last_name']." создал задачу №$insertedId - $title";
} else {
    $message = "Создана задача №$insertedId - $title";
}

$mysqli->query("INSERT INTO task_history (task_id, title, operation) VALUES ('$insertedId', 'Создание задачи', '$message')");

header('Content-Type: application/json');
http_response_code(200);
echo json_encode([
    "task_id" => $insertedId,
]);