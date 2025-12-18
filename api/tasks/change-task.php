<?php

require $_SERVER['DOCUMENT_ROOT'].'/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/headers.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/utils/utils.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!isset($data['id'])) {
    http_response_code(400);
    echo json_encode([
        'status' => 400,
        'message' => 'ID задачи обязателен'
    ]);
    exit;
}

$id = $data['id'];

$mysqli->begin_transaction();

try {
    function buildUpdateQuery(string $table, array $fields, array $data, string $whereField, $whereValue): array {
        $updates = [];
        $params = [];
        $types = '';
        
        foreach ($fields as $field) {
            if (isset($data[$field])) {
                $updates[] = "$field = ?";
                $params[] = $data[$field];
                $types .= 's';
            }
        }
        
        if (empty($updates)) {
            return [null, null, null];
        }
        
        $params[] = $whereValue;
        $types .= 'i';
        
        $sql = "UPDATE $table SET " . implode(', ', $updates) . " WHERE $whereField = ?";
        
        return [$sql, $params, $types];
    }
    
    $checkExecutorSql = "SELECT executor FROM tasks WHERE id = ?";
    $checkStmt = $mysqli->prepare($checkExecutorSql);
    $checkStmt->bind_param('i', $id);
    $checkStmt->execute();
    $checkStmt->bind_result($currentExecutor);
    $checkStmt->fetch();
    $checkStmt->close();
    
    $shouldUpdateStatus = false;
    if (isset($data['executor'])) {
        detailedFieldCheck($data['executor'], "Исполнителя невозможно удалить.");
        if (empty($currentExecutor) && !empty($data['executor'])) {
            $shouldUpdateStatus = true;
        }
    }
    
    $taskFields = ['title', 'priority', 'department', 'executor'];
    $taskData = $data;
    
    if ($shouldUpdateStatus) {
        $taskFields[] = 'status';
        $taskData['status'] = 'active';
    }
    
    [$taskSql, $taskParams, $taskTypes] = buildUpdateQuery(
        'tasks',
        $taskFields,
        $taskData,
        'id',
        $id
    );
    
    if ($taskSql) {
        $stmt = $mysqli->prepare($taskSql);
        $stmt->bind_param($taskTypes, ...$taskParams);
        $stmt->execute();
        $stmt->close();
    }
    
    [$detailsSql, $detailsParams, $detailsTypes] = buildUpdateQuery(
        'task_details',
        ['service', 'deadline', 'estimate', 'description'],
        $data,
        'task_id',
        $id
    );
    
    if ($detailsSql) {
        $stmt = $mysqli->prepare($detailsSql);
        $stmt->bind_param($detailsTypes, ...$detailsParams);
        $stmt->execute();
        $stmt->close();
    }
    
    $mysqli->commit();

    $message = "Задача успешно отредактирована";

    $mysqli->query("INSERT INTO task_history (task_id, title, operation) VALUES ('$id', 'Редактирование задачи', '$message')");
    
    http_response_code(200);
    echo json_encode([
        'status' => 200,
        'message' => 'Задача успешно обновлена'
    ]);
    
} catch (Exception $e) {
    $mysqli->rollback();
    
    http_response_code(500);
    echo json_encode([
        'status' => 500,
        'message' => $e->getMessage()
    ]);
}