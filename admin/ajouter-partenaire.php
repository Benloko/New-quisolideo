<?php
include '../includes/header.php';
include '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $type = $_POST['type'] ?? '';
    $description = $_POST['description'] ?? '';
    if ($nom && $type) {
        $stmt = $pdo->prepare('INSERT INTO partenaires (nom, type, description) VALUES (?, ?, ?)');
        $stmt->execute([$nom, $type, $description]);
        echo '<div class="alert alert-success">Partenaire ajouté avec succès.</div>';
    } else {
        echo '<div class="alert alert-danger">Veuillez remplir tous les champs obligatoires.</div>';
    }
}
?>
<h2>Ajouter un partenaire</h2>
<form method="post">
    <div class="mb-3">
        <label for="nom" class="form-label">Nom</label>
        <input type="text" class="form-control" id="nom" name="nom" required>
    </div>
    <div class="mb-3">
        <label for="type" class="form-label">Type</label>
        <input type="text" class="form-control" id="type" name="type" required>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
    </div>
    <button type="submit" class="btn btn-success">Ajouter</button>
</form>
<?php
include '../includes/footer.php';
