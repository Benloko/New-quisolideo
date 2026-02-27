<?php
include '../includes/config.php';
$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare('DELETE FROM formations WHERE id = ?');
    $stmt->execute([$id]);
}
header('Location: formations.php');
exit;
