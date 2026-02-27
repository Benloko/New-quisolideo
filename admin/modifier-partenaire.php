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
    $nom = $_POST['nom'] ?? '';
    $type = $_POST['type'] ?? '';
    $description = $_POST['description'] ?? '';
    if ($nom && $type) {
        $stmt = $pdo->prepare('UPDATE partenaires SET nom = ?, type = ?, description = ? WHERE id = ?');
        $stmt->execute([$nom, $type, $description, $id]);
        echo '<div class="alert alert-success">Partenaire modifié avec succès.</div>';
    } else {
        echo '<div class="alert alert-danger">Veuillez remplir tous les champs obligatoires.</div>';
    }
}

$stmt = $pdo->prepare('SELECT * FROM partenaires WHERE id = ?');
$stmt->execute([$id]);
$partenaire = $stmt->fetch();
if (!$partenaire) {
    echo '<div class="alert alert-danger">Partenaire introuvable.</div>';
    include '../includes/footer.php';
    exit;
}
?>
<h2>Modifier un partenaire</h2>
<form method="post">
    <div class="mb-3">
        <label for="nom" class="form-label">Nom</label>
        <input type="text" class="form-control" id="nom" name="nom" value="<?= htmlspecialchars($partenaire['nom']) ?>" required>
    </div>
    <div class="mb-3">
        <label for="type" class="form-label">Type</label>
        <input type="text" class="form-control" id="type" name="type" value="<?= htmlspecialchars($partenaire['type']) ?>" required>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($partenaire['description']) ?></textarea>
    </div>
    <button type="submit" class="btn btn-warning">Modifier</button>
</form>
<?php
include '../includes/footer.php';
