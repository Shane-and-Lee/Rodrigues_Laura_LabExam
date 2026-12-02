<?php
session_start();

define('USERS_FILE', __DIR__ . '/data/users.json');

function get_users() {
    if (!file_exists(USERS_FILE)) return [];
    $data = json_decode(file_get_contents(USERS_FILE), true);
    return is_array($data) ? $data : [];
}

function save_users($users) {
    file_put_contents(USERS_FILE, json_encode($users, JSON_PRETTY_PRINT), LOCK_EX);
}

// escapes user input so it cant break the page
function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function find_user($email) {
    foreach (get_users() as $user) {
        if (strtolower($user['email']) === strtolower($email)) return $user;
    }
    return null;
}
