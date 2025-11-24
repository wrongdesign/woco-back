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