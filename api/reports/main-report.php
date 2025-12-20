<?php
require $_SERVER['DOCUMENT_ROOT'].'/api/read-db.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/headers.php';
require $_SERVER['DOCUMENT_ROOT'].'/api/utils/utils.php';

methodCheck($_SERVER['REQUEST_METHOD'] !== 'GET');

$userId = $_GET['userId'] ?? null;
$dateFrom = $_GET['dateFrom'] ?? null;
$dateTo = $_GET['dateTo'] ?? null;

checkFields([$userId]);

$today = date('Y-m-d');

if (!$dateFrom && !$dateTo) {
    $dateFrom = date('Y-m-01');
    $dateTo = date('Y-m-t');
} elseif ($dateFrom && !$dateTo) {
    $dateFrom = $dateFrom;
    $dateTo = $today;
} elseif (!$dateFrom && $dateTo) {
    $dateFrom = date('Y-m-01', strtotime($dateTo));
    $dateTo = $dateTo;
}

$dateFromSql = $dateFrom . ' 00:00:00';
$dateToSql = $dateTo . ' 23:59:59';

function getTasksReport($mysqli, $userId, $dateFromSql, $dateToSql, $type) {
    if ($type === 'active') {
        $query = "SELECT 
            COUNT(*) as tasks_amount,
            SUM(CASE WHEN priority = 'high' THEN 1 ELSE 0 END) as high_amount,
            SUM(CASE WHEN priority = 'medium' THEN 1 ELSE 0 END) as medium_amount,
            SUM(CASE WHEN priority = 'low' THEN 1 ELSE 0 END) as low_amount
          FROM tasks 
          WHERE executor = ? 
            AND status = 'active' 
            AND created_at BETWEEN ? AND ?";
    } else {
        $query = "SELECT 
            COUNT(*) as tasks_amount,
            SUM(CASE WHEN priority = 'high' THEN 1 ELSE 0 END) as high_amount,
            SUM(CASE WHEN priority = 'medium' THEN 1 ELSE 0 END) as medium_amount,
            SUM(CASE WHEN priority = 'low' THEN 1 ELSE 0 END) as low_amount
          FROM tasks 
          WHERE executor = ? 
            AND status = 'closed' 
            AND closed BETWEEN ? AND ?";
    }
    
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('sss', $userId, $dateFromSql, $dateToSql);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $row = $result->fetch_assoc();
    $stmt->close();
    
    return [
        'tasks_amount' => (string)($row['tasks_amount'] ?? '0'),
        'high_amount' => (string)($row['high_amount'] ?? '0'),
        'medium_amount' => (string)($row['medium_amount'] ?? '0'),
        'low_amount' => (string)($row['low_amount'] ?? '0')
    ];
}

try {
    $closedTasks = getTasksReport($mysqli, $userId, $dateFromSql, $dateToSql, 'closed');
    
    $activeTasks = getTasksReport($mysqli, $userId, $dateFromSql, $dateToSql, 'active');
    
    $timeQuery = "SELECT 
        SUM(hours) as total_hours,
        SUM(minutes) as total_minutes
      FROM task_trackings 
      WHERE user_id = ? 
        AND created_at BETWEEN ? AND ?";
    
    $timeStmt = $mysqli->prepare($timeQuery);
    $timeStmt->bind_param('sss', $userId, $dateFromSql, $dateToSql);
    $timeStmt->execute();
    $timeResult = $timeStmt->get_result();
    $timeRow = $timeResult->fetch_assoc();
    $timeStmt->close();
    
    $totalMinutes = (int)($timeRow['total_minutes'] ?? 0);
    $totalHours = (int)($timeRow['total_hours'] ?? 0);
    
    $totalHours += floor($totalMinutes / 60);
    $totalMinutes = $totalMinutes % 60;
    
    $timeTracked = "{$totalHours}ч {$totalMinutes}м";
    
    $createdQuery = "SELECT COUNT(*) as created_count 
      FROM tasks 
      WHERE creator = ? 
        AND created_at BETWEEN ? AND ?";
    
    $createdStmt = $mysqli->prepare($createdQuery);
    $createdStmt->bind_param('sss', $userId, $dateFromSql, $dateToSql);
    $createdStmt->execute();
    $createdResult = $createdStmt->get_result();
    $createdRow = $createdResult->fetch_assoc();
    $createdStmt->close();
    
    $createdTasks = (string)($createdRow['created_count'] ?? '0');
    
    $response = [
        'closed' => $closedTasks,
        'active' => $activeTasks,
        'time_tracked' => $timeTracked,
        'created_tasks' => $createdTasks
    ];
    
    http_response_code(200);
    echo json_encode($response);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 500,
        'message' => 'Ошибка при получении отчета: ' . $e->getMessage()
    ]);
}
?>