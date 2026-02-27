<?php
include '../includes/config.php';
$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare('SELECT image_url FROM galerie WHERE id = ?');
    $stmt->execute([$id]);
    $image = $stmt->fetch();
    if ($image) {
        $file = '..' . $image['image_url'];
        if (file_exists($file)) {
            unlink($file);
        }
    }
    $stmt = $pdo->prepare('DELETE FROM galerie WHERE id = ?');
    $stmt->execute([$id]);
}
header('Location: galerie.php');
exit;
