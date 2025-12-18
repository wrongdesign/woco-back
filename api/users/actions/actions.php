<?php

require $_SERVER['DOCUMENT_ROOT'].'/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/headers.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/utils/utils.php';

if (!isset($mysqli) || !($mysqli instanceof mysqli)) {
    http_response_code(500);
    echo json_encode([
        "status" => 500,
        "message" => "Ошибка подключения к базе данных"
    ]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$type = $data['type'] ?? null;

checkFields([$type]);

$query = "";

$error = "";

switch ($type) {
    case "create":
        methodCheck($_SERVER['REQUEST_METHOD'] !== 'POST');

        $first_name = $data['first_name'] ?? null;
        $last_name = $data['last_name'] ?? null;
        $email = $data['email'] ?? null;
        $phone = $data['phone'] ?? null;
        $role = $data['role'] ?? null;
        $departments = $data['departments'] ?? null;

        checkFields([$first_name, $last_name, $email, $phone, $role, $departments]);

        $emailCheck = $mysqli->query("SELECT id FROM users WHERE email = '$email'");
            
        if ($emailCheck->num_rows > 0) {
            http_response_code(400);
            echo json_encode([
                'status' => 400,
                'message' => 'Email уже используется другим пользователем',
            ]);
            exit;
        }

        $departments = json_encode($departments);

        $query = "INSERT INTO users (first_name, last_name, email, phone, role, departments) VALUES 
        ('$first_name', '$last_name', '$email', '$phone', '$role', '$departments')";

        $error = "Пользователь не создан.";
    break;
    case "edit":
        methodCheck($_SERVER['REQUEST_METHOD'] !== 'PATCH');

        $id = $data['id'] ?? null;
        $first_name = $data['first_name'] ?? null;
        $last_name = $data['last_name'] ?? null;
        $email = $data['email'] ?? null;
        $phone = $data['phone'] ?? null;
        $role = $data['role'] ?? null;
        $departments = $data['departments'] ?? null;

        checkFields([$id]);

        $checkUser = $mysqli->query("SELECT id FROM users WHERE id = '$id'");
        
        if ($checkUser->num_rows === 0) {
            http_response_code(404);
            echo json_encode([
                'status' => 404,
                'message' => 'Пользователь не найден',
            ]);
            exit;
        }

        $updateFields = [];

        if ($email !== null) {
            $emailCheck = $mysqli->query("SELECT id FROM users WHERE email = '$email' AND id != '$id'");
            
            if ($emailCheck->num_rows > 0) {
                http_response_code(400);
                echo json_encode([
                    'status' => 400,
                    'message' => 'Email уже используется другим пользователем',
                ]);
                exit;
            }

            $updateFields[] = "email = '$email'";
        }

        if ($first_name !== null) {
            $updateFields[] = "first_name = '$first_name'";
        }

        if ($last_name !== null) {
            $updateFields[] = "last_name = '$last_name'";
        }

        if ($phone !== null) {
            $updateFields[] = "phone = '$phone'";
        }

        if ($role !== null) {
            $updateFields[] = "role = '$role'";
        }

        if ($departments !== null) {
            if (is_array($departments)) {
                $departments = json_encode($departments);
            }
            $updateFields[] = "departments = '$departments'";
        }

        if (count($updateFields) === 0) {
            http_response_code(400);
            echo json_encode([
                'status' => 400,
                'message' => 'Нет данных для обновления',
            ]);
            exit;
        }

        $query = "UPDATE users SET " . implode(", ", $updateFields) . " WHERE id = '$id'";

        $error = "Пользователь не обновлен.";

    break;
    case "delete":
        methodCheck($_SERVER['REQUEST_METHOD'] !== 'PATCH');
        
        $id = $data['id'] ?? null;

        checkFields([$id]);

        $query = "UPDATE users SET status='block' WHERE id = '$id'";

        $error = "Пользователь не заблокирован.";
    break;
    case "restore":
        methodCheck($_SERVER['REQUEST_METHOD'] !== 'PATCH');

        $id = $data['id'] ?? null;

        checkFields([$id]);

        $query = "UPDATE users SET status='active' WHERE id = '$id'";

        $error = "Пользователь не разблокирован.";
    break;
    default:
    http_response_code(404);
    echo json_encode([
        'status' => 404,
        'message' => 'Неизвестный тип изменений',
    ]);
    exit;
}

$result = $mysqli->query($query);

if (!$result) {
    http_response_code(500);
    echo json_encode([
        'status' => 500,
        'message' => "Ошибка. $error",
    ]);
    exit;
}

http_response_code(204);
exit;