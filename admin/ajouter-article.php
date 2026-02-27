<?php
include '../includes/header.php';
include '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = $_POST['titre'] ?? '';
    $contenu = $_POST['contenu'] ?? '';
    if ($titre && $contenu) {
        $stmt = $pdo->prepare('INSERT INTO articles (titre, contenu) VALUES (?, ?)');
        $stmt->execute([$titre, $contenu]);
        echo '<div class="alert alert-success">Article ajouté avec succès.</div>';
    } else {
        echo '<div class="alert alert-danger">Veuillez remplir tous les champs.</div>';
    }
}
?>
<h2>Ajouter un article</h2>
<form method="post">
    <div class="mb-3">
        <label for="titre" class="form-label">Titre</label>
        <input type="text" class="form-control" id="titre" name="titre" required>
    </div>
    <div class="mb-3">
        <label for="contenu" class="form-label">Contenu</label>
        <textarea class="form-control" id="contenu" name="contenu" rows="5" required></textarea>
    </div>
    <button type="submit" class="btn btn-success">Ajouter</button>
</form>
<?php
include '../includes/footer.php';
