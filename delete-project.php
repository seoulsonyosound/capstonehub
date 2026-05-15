<?php
require_once 'config.php';
requireLogin();

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: dashboard.php');
    exit;
}

// Fetch Project and ensure it belongs to the user
$stmt = $pdo->prepare("SELECT * FROM capstone_projects WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$project = $stmt->fetch();

if ($project) {
    // Delete files
    if ($project['image'] && file_exists('uploads/images/' . $project['image'])) {
        unlink('uploads/images/' . $project['image']);
    }
    if ($project['document'] && file_exists('uploads/documents/' . $project['document'])) {
        unlink('uploads/documents/' . $project['document']);
    }

    // Delete from database
    $stmt = $pdo->prepare("DELETE FROM capstone_projects WHERE id = ?");
    $stmt->execute([$id]);
}

header('Location: dashboard.php');
exit;
?>
