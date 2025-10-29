<?php
function redirect($url) {
    header("Location: $url");
    exit;
}

function sanitizeInput($data) {
    return htmlspecialchars(trim($data));
}

function displayError($message) {
    return '<div class="error">' . htmlspecialchars($message) . '</div>';
}
?>