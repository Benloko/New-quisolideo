<?php
include '../includes/header.php';
include '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $intitule = $_POST['intitule'] ?? '';
    $description = $_POST['description'] ?? '';
    $date_debut = $_POST['date_debut'] ?? '';
    $date_fin = $_POST['date_fin'] ?? '';
    if ($intitule && $date_debut && $date_fin) {
        $stmt = $pdo->prepare('INSERT INTO formations (intitulé, description, date_debut, date_fin) VALUES (?, ?, ?, ?)');
        $stmt->execute([$intitule, $description, $date_debut, $date_fin]);
        echo '<div class="alert alert-success">Formation ajoutée avec succès.</div>';
    } else {
        echo '<div class="alert alert-danger">Veuillez remplir tous les champs obligatoires.</div>';
    }
}
?>
<h2>Ajouter une formation</h2>
<form method="post">
    <div class="mb-3">
        <label for="intitule" class="form-label">Intitulé</label>
        <input type="text" class="form-control" id="intitule" name="intitule" required>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
    </div>
    <div class="mb-3">
        <label for="date_debut" class="form-label">Date de début</label>
        <input type="date" class="form-control" id="date_debut" name="date_debut" required>
    </div>
    <div class="mb-3">
        <label for="date_fin" class="form-label">Date de fin</label>
        <input type="date" class="form-control" id="date_fin" name="date_fin" required>
    </div>
    <button type="submit" class="btn btn-success">Ajouter</button>
</form>
<?php
include '../includes/footer.php';
