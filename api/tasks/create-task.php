<?php

require $_SERVER['DOCUMENT_ROOT'].'/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/headers.php';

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

$mysqli->query("INSERT INTO tasks (title, status, priority, creator, department) VALUES ('$title', 'pending', '$priority', '$creator', '$department')");

header('Content-Type: application/json');
http_response_code(204);