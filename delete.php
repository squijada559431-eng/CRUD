<?php
include "pdo.php";

// Check if id is provided
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
}

// Redirect back to view.php
header("Location: view.php");
exit;
?>