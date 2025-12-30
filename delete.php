<?php
require 'db.php';

try {
    $id = $_GET['id'] ?? '';

    $sql = "DELETE FROM students WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    header("Location: read.php");
} catch (PDOException $e) {
    die("Failed to delete student " . $e->getMessage());
}
?>
