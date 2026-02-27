<?php
include '../includes/header.php';
include '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = $_POST['titre'] ?? '';
    $contenu = $_POST['contenu'] ?? '';
    $date_expiration = $_POST['date_expiration'] ?? '';
    if ($titre && $contenu && $date_expiration) {
        $stmt = $pdo->prepare('INSERT INTO annonces (titre, contenu, date_expiration) VALUES (?, ?, ?)');
        $stmt->execute([$titre, $contenu, $date_expiration]);
        echo '<div class="alert alert-success">Annonce ajoutée avec succès.</div>';
    } else {
        echo '<div class="alert alert-danger">Veuillez remplir tous les champs.</div>';
    }
}
?>
<h2>Ajouter une annonce</h2>
<form method="post">
    <div class="mb-3">
        <label for="titre" class="form-label">Titre</label>
        <input type="text" class="form-control" id="titre" name="titre" required>
    </div>
    <div class="mb-3">
        <label for="contenu" class="form-label">Contenu</label>
        <textarea class="form-control" id="contenu" name="contenu" rows="3" required></textarea>
    </div>
    <div class="mb-3">
        <label for="date_expiration" class="form-label">Date d\'expiration</label>
        <input type="date" class="form-control" id="date_expiration" name="date_expiration" required>
    </div>
    <button type="submit" class="btn btn-success">Ajouter</button>
</form>
<?php
include '../includes/footer.php';
