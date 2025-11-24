<?php

require $_SERVER['DOCUMENT_ROOT'].'/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/headers.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/utils/utils.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);

$title = $data['title'] ?? "";
$description = $data['description'] ?? "";
$priority = $data['priority'] ?? "";
$services = $data['services'] ?? "";
$department = $data['department'] ?? "";
$deadline = $data['deadline'] ?? "";
$estimate = $data['estimate'] ?? "";
$creator = $data['creator'] ?? "";

checkFields([$title, $description, $priority, $services, $department, $deadline, $estimate, $creator]);

$stmt = $mysqli -> prepare("INSERT INTO tasks (title, status, priority, creator, department) VALUES (?, ?, ?, ?, ?)");
$stmt -> bind_param("sssss", $title, 'pending', $priority, $creator, $department);
$stmt -> execute();
$insertedId = $stmt->insert_id;
$stmt -> close();

$stmt = $mysqli -> prepare("INSERT INTO task_details (task_id, service, deadline, estimate) VALUES (?, ?, ?, ?)");
$stmt = bind_param("ssss", $insertedId, $services, $deadline, $estimate);
$stmt -> execute();
$stmt -> close();

header('Content-Type: application/json');
http_response_code(204);