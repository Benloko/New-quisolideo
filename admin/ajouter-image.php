<?php
include '../includes/header.php';
include '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $description = $_POST['description'] ?? '';
    $image_url = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['image']['tmp_name'];
        $name = basename($_FILES['image']['name']);
        $target_dir = '../public/assets/';
        $target_file = $target_dir . $name;
        if (move_uploaded_file($tmp_name, $target_file)) {
            $image_url = '/public/assets/' . $name;
        }
    }
    if ($image_url) {
        $stmt = $pdo->prepare('INSERT INTO galerie (image_url, description) VALUES (?, ?)');
        $stmt->execute([$image_url, $description]);
        echo '<div class="alert alert-success">Image ajoutée avec succès.</div>';
    } else {
        echo '<div class="alert alert-danger">Erreur lors de l\'upload de l\'image.</div>';
    }
}
?>
<h2>Ajouter une image à la galerie</h2>
<form method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="image" class="form-label">Image</label>
        <input type="file" class="form-control" id="image" name="image" required>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="2"></textarea>
    </div>
    <button type="submit" class="btn btn-success">Ajouter</button>
</form>
<?php
include '../includes/footer.php';
