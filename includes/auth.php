<?php
// includes/auth.php

function getUsersData() {
    return include dirname(__DIR__) . '/data/users.php';
}

function saveUsersData($data) {
    $content = "<?php\nreturn " . var_export($data, true) . ";\n";
    return file_put_contents(dirname(__DIR__) . '/data/users.php', $content);
}

function authenticateUser($email, $password) {
    $users = getUsersData();

    if (isset($users[$email]) && password_verify($password, $users[$email]['password'])) {
        $_SESSION['user'] = [
            'email' => $email,
            'name' => $users[$email]['name'],
            'role' => $users[$email]['role'] ?? 'user'
        ];
        return true;
    }
    return false;
}

function registerUser($name, $email, $password) {
    $users = getUsersData();

    if (isset($users[$email])) {
        return false;
    }

    $users[$email] = [
        'name' => $name,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'role' => 'user'
    ];

    return saveUsersData($users) && authenticateUser($email, $password);
}

function logoutUser() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

function isLoggedIn() {
    return isset($_SESSION['user']);
}

function isAdmin() {
    return isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin';
}
