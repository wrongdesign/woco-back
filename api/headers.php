<?php
header('Content-Type: application/json');

function getRequestHeaders()
{
    $headers = [];
    foreach ($_SERVER as $key => $value) {
        if (substr($key, 0, 5) == 'HTTP_') {
            $header = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($key, 5)))));
            $headers[$header] = $value;
        }
    }
    return $headers;
}

$headers = getRequestHeaders();

function getBearerToken($headers)
{
    if (empty($headers['Sessiontoken'])) {
        http_response_code(401);
        echo json_encode([
            'status' => 401,
            'message' => 'Токен отсутствует'
        ]);
        exit;
    }
    return $headers['Sessiontoken'];
}

$token = getBearerToken($headers);



function getUserId($headers)
{
    if (empty($headers['Userid'])) {
        http_response_code(401);
        echo json_encode([
                'status' => 401,
                'message' => 'Неверный идентификатор пользователя']
        );
        exit;
    }

    return $headers['Userid'];
}

$userId = getUserId($headers);

$result = $mysqli->query("SELECT user_id FROM session WHERE user_id='$userId' AND token='$token'");

$tokenCheck = $result->fetch_assoc();

if ($tokenCheck === null) {
    http_response_code(401);
    echo json_encode([
        'status' => 401,
        'message' => 'Токен просрочен',
    ]);
    exit;
}