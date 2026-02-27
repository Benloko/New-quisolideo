<?php
include '../includes/config.php';
$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare('DELETE FROM annonces WHERE id = ?');
    $stmt->execute([$id]);
}
header('Location: annonces.php');
exit;
