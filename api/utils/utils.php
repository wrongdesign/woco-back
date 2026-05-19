<?php

function getPwdHash($email, $pwd) {
    $final_access_line = $email.$pwd;

    return hash('SHA256', $final_access_line);
}

function checkFields($fields): void
{
    foreach ($fields as $field) {
        if (!$field) {
            http_response_code(400);
            echo json_encode([
                "status" => 400,
                "message" => "Пропущен обязательный параметр."
            ]);
            exit;
        }
    }
}

function detailedFieldCheck($field, $message) {
    $isEmpty = false;
    
    if (is_array($field)) {
        $isEmpty = empty($field);
    } elseif (is_string($field)) {
        $isEmpty = trim($field) === '';
    } elseif (is_numeric($field)) {
        $isEmpty = false;
    } elseif (is_bool($field)) {
        $isEmpty = false;
    } elseif (is_object($field)) {
        $isEmpty = false;
    } else {
        $isEmpty = is_null($field) || $field === '';
    }
    
    if ($isEmpty) {
        http_response_code(400);
        echo json_encode([
            "status" => 400,
            "message" => $message
        ]);
        exit;
    }
}

function separateStringToArray($string): array
{
    $array = array_map('intval', explode(',', $string));
    return array_filter($array);
}

function arrayToQueryString($array, $mysqli): string
{
    $additionalArray = array_map([$mysqli, 'real_escape_string'], $array);
    return implode("','", $additionalArray);
}

function getUserFromDesctructureComment($comment) {
    return [
        'id' => $comment['user_id'] ?? null,
        'first_name' => $comment['first_name'] ?? '',
        'last_name' => $comment['last_name'] ?? '',
        'email' => $comment['email'] ?? '',
        'phone' => $comment['phone'] ?? '',
        'role' => $comment['role'] ?? '',
        'departments' => isset($comment['departments']) ? json_decode($comment['departments'], true) : []
    ];
}

function structuredComment($comment) {
    return [
        'id' => $comment['id'],
        'task_id' => $comment['task_id'],
        'content' => $comment['content'],
        'author' => getUserFromDesctructureComment($comment),
        'created_at' => $comment['created_at'],
        'updated_at' => $comment['updated_at'] ?? null,
        'is_edited' => (bool)($comment['is_edited'] ?? 0),
        'parent_id' => $comment['parent_id'] ?? null,
        'replies' => []
    ];
}

function buildCommentTree($comments) {
    $tree = [];
    $map = [];
    
    foreach ($comments as $comment) {        
        $structuredComment = structuredComment($comment);
        
        $map[$comment['id']] = $structuredComment;
    }
    
    foreach ($map as $commentId => $comment) {
        if ($comment['parent_id'] && isset($map[$comment['parent_id']])) {
            $map[$comment['parent_id']]['replies'][] = &$map[$commentId];
        } elseif (!$comment['parent_id']) {
            $tree[] = &$map[$commentId];
        }
    }
    
    return $tree;
}

function methodCheck($checker) {
    if ($checker) {
        http_response_code(405);
        echo json_encode([
            'status' => 405,
            'message' => 'Method Not Allowed',
        ]);
        exit;
    }
}