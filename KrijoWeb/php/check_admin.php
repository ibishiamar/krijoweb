<?php
session_start();
require_once 'config.php';

// Return JSON response for AJAX calls
header('Content-Type: application/json');

$response = ['isLoggedIn' => false, 'isAdmin' => false];

if (isLoggedIn()) {
    $response['isLoggedIn'] = true;
    if (isAdmin()) {
        $response['isAdmin'] = true;
        $response['username'] = $_SESSION['username'];
    }
}

echo json_encode($response);
?>