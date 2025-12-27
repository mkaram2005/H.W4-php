<?php
session_start();
$type = $_GET['type'] ?? 'user';

$allowed_types = ['user', 'admin'];
if (!in_array($type, $allowed_types)) {
    $type = 'user'; 
}

$role = $_SESSION['role'] ?? 'user'; 

if ($type === "admin" && $role !== "admin") {
    http_response_code(403);
    echo "Access Denied: You don't have permission to view admin reports";
    exit;
}
if ($type === "admin") {
    echo "Admin Report - Welcome, Administrator!";
} else {
    echo "User Report - Welcome, User!";
}

?>