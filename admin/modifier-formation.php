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
    $intitule = $_POST['intitule'] ?? '';
    $description = $_POST['description'] ?? '';
    $date_debut = $_POST['date_debut'] ?? '';
    $date_fin = $_POST['date_fin'] ?? '';
    if ($intitule && $date_debut && $date_fin) {
        $stmt = $pdo->prepare('UPDATE formations SET intitulé = ?, description = ?, date_debut = ?, date_fin = ? WHERE id = ?');
        $stmt->execute([$intitule, $description, $date_debut, $date_fin, $id]);
        echo '<div class="alert alert-success">Formation modifiée avec succès.</div>';
    } else {
        echo '<div class="alert alert-danger">Veuillez remplir tous les champs obligatoires.</div>';
    }
}

$stmt = $pdo->prepare('SELECT * FROM formations WHERE id = ?');
$stmt->execute([$id]);
$formation = $stmt->fetch();
if (!$formation) {
    echo '<div class="alert alert-danger">Formation introuvable.</div>';
    include '../includes/footer.php';
    exit;
}
?>
<h2>Modifier une formation</h2>
<form method="post">
    <div class="mb-3">
        <label for="intitule" class="form-label">Intitulé</label>
        <input type="text" class="form-control" id="intitule" name="intitule" value="<?= htmlspecialchars($formation['intitulé']) ?>" required>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($formation['description']) ?></textarea>
    </div>
    <div class="mb-3">
        <label for="date_debut" class="form-label">Date de début</label>
        <input type="date" class="form-control" id="date_debut" name="date_debut" value="<?= htmlspecialchars($formation['date_debut']) ?>" required>
    </div>
    <div class="mb-3">
        <label for="date_fin" class="form-label">Date de fin</label>
        <input type="date" class="form-control" id="date_fin" name="date_fin" value="<?= htmlspecialchars($formation['date_fin']) ?>" required>
    </div>
    <button type="submit" class="btn btn-warning">Modifier</button>
</form>
<?php
include '../includes/footer.php';
