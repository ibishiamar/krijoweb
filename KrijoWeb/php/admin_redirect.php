<?php
session_start();
require_once 'config.php';

// Check if user is logged in as admin
if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}

// If logged in, redirect to admin panel
header("Location: admin.php");
exit;
?>