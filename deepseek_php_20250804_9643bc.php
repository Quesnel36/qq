<?php
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function get_bearer_token() {
    $headers = get_authorization_header();
    if (!empty($headers)) {
        if (preg_match('/Bearer\s(\S+)/', $headers, $matches)) {
            return $matches[1];
        }
    }
    return null;
}

function get_authorization_header() {
    if (isset($_SERVER['Authorization'])) {
        return trim($_SERVER['Authorization']);
    } elseif (isset($_SERVER['HTTP_AUTHORIZATION'])) {
        return trim($_SERVER['HTTP_AUTHORIZATION']);
    }
    return null;
}