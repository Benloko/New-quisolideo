<?php
include '../includes/config.php';
$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare('DELETE FROM partenaires WHERE id = ?');
    $stmt->execute([$id]);
}
header('Location: partenaires.php');
exit;
