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

function buildCommentTree($comments) {
    $tree = [];
    $map = [];
    
    foreach ($comments as $comment) {
        $map[$comment['id']] = $comment;
        $map[$comment['id']]['replies'] = [];
    }
    
    foreach ($comments as $comment) {
        if ($comment['parent_id'] && isset($map[$comment['parent_id']])) {
            $map[$comment['parent_id']]['replies'][] = &$map[$comment['id']];
        } elseif (!$comment['parent_id']) {
            $tree[] = &$map[$comment['id']];
        }
    }
    
    return $tree;
}