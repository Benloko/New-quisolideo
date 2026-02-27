<?php
include '../includes/header.php';
include '../includes/config.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    echo '<div class="alert alert-danger">ID manquant.</div>';
    include '../includes/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $description = $_POST['description'] ?? '';
    $image_url = $_POST['image_url'] ?? '';
    if ($description && $image_url) {
        $stmt = $pdo->prepare('UPDATE galerie SET description = ? WHERE id = ?');
        $stmt->execute([$description, $id]);
        echo '<div class="alert alert-success">Image modifiée avec succès.</div>';
    } else {
        echo '<div class="alert alert-danger">Veuillez remplir tous les champs.</div>';
    }
}

$stmt = $pdo->prepare('SELECT * FROM galerie WHERE id = ?');
$stmt->execute([$id]);
$image = $stmt->fetch();
if (!$image) {
    echo '<div class="alert alert-danger">Image introuvable.</div>';
    include '../includes/footer.php';
    exit;
}
?>
<h2>Modifier une image</h2>
<form method="post">
    <div class="mb-3">
        <label for="image_url" class="form-label">Image</label><br>
        <img src="<?= htmlspecialchars($image['image_url']) ?>" alt="Image" style="max-width:200px;">
        <input type="hidden" name="image_url" value="<?= htmlspecialchars($image['image_url']) ?>">
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="2" required><?= htmlspecialchars($image['description']) ?></textarea>
    </div>
    <button type="submit" class="btn btn-warning">Modifier</button>
</form>
<?php
include '../includes/footer.php';
