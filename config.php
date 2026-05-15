<?php
session_start();

// Database connection
require_once 'includes/db.php';

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// Get Color for Project Category
function getCategoryColor($category) {
    $colors = [
        'Education' => '#0d6efd',      // Blue
        'Healthcare' => '#dc3545',     // Red
        'Business' => '#198754',       // Green
        'Government' => '#6c757d',     // Gray
        'Environment' => '#20c997',    // Teal
        'Agriculture' => '#8B4513',    // Brown
        'Tourism' => '#ffc107',        // Yellow
        'Technology' => '#212529',     // Dark
        'Finance' => '#6610f2',        // Indigo
        'Transportation' => '#fd7e14', // Orange
        'Security' => '#d63384',       // Pink
        'Entertainment' => '#6f42c1',  // Purple
        'Others' => '#adb5bd'          // Light Gray
    ];
    return $colors[$category] ?? '#000080'; // Default Navy
}
?>
