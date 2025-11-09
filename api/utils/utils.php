<?php

function getPwdHash($email, $pwd) {
    $final_access_line = $email.$pwd;

    return hash('SHA256', $final_access_line);
}