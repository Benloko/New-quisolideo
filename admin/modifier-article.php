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
    $titre = $_POST['titre'] ?? '';
    $contenu = $_POST['contenu'] ?? '';
    if ($titre && $contenu) {
        $stmt = $pdo->prepare('UPDATE articles SET titre = ?, contenu = ?, date_modification = NOW() WHERE id = ?');
        $stmt->execute([$titre, $contenu, $id]);
        echo '<div class="alert alert-success">Article modifié avec succès.</div>';
    } else {
        echo '<div class="alert alert-danger">Veuillez remplir tous les champs.</div>';
    }
}

$stmt = $pdo->prepare('SELECT * FROM articles WHERE id = ?');
$stmt->execute([$id]);
$article = $stmt->fetch();
if (!$article) {
    echo '<div class="alert alert-danger">Article introuvable.</div>';
    include '../includes/footer.php';
    exit;
}
?>
<h2>Modifier un article</h2>
<form method="post">
    <div class="mb-3">
        <label for="titre" class="form-label">Titre</label>
        <input type="text" class="form-control" id="titre" name="titre" value="<?= htmlspecialchars($article['titre']) ?>" required>
    </div>
    <div class="mb-3">
        <label for="contenu" class="form-label">Contenu</label>
        <textarea class="form-control" id="contenu" name="contenu" rows="5" required><?= htmlspecialchars($article['contenu']) ?></textarea>
    </div>
    <button type="submit" class="btn btn-warning">Modifier</button>
</form>
<?php
include '../includes/footer.php';
