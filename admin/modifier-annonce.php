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
    $date_expiration = $_POST['date_expiration'] ?? '';
    if ($titre && $contenu && $date_expiration) {
        $stmt = $pdo->prepare('UPDATE annonces SET titre = ?, contenu = ?, date_expiration = ? WHERE id = ?');
        $stmt->execute([$titre, $contenu, $date_expiration, $id]);
        echo '<div class="alert alert-success">Annonce modifiée avec succès.</div>';
    } else {
        echo '<div class="alert alert-danger">Veuillez remplir tous les champs.</div>';
    }
}

$stmt = $pdo->prepare('SELECT * FROM annonces WHERE id = ?');
$stmt->execute([$id]);
$annonce = $stmt->fetch();
if (!$annonce) {
    echo '<div class="alert alert-danger">Annonce introuvable.</div>';
    include '../includes/footer.php';
    exit;
}
?>
<h2>Modifier une annonce</h2>
<form method="post">
    <div class="mb-3">
        <label for="titre" class="form-label">Titre</label>
        <input type="text" class="form-control" id="titre" name="titre" value="<?= htmlspecialchars($annonce['titre']) ?>" required>
    </div>
    <div class="mb-3">
        <label for="contenu" class="form-label">Contenu</label>
        <textarea class="form-control" id="contenu" name="contenu" rows="3" required><?= htmlspecialchars($annonce['contenu']) ?></textarea>
    </div>
    <div class="mb-3">
        <label for="date_expiration" class="form-label">Date d\'expiration</label>
        <input type="date" class="form-control" id="date_expiration" name="date_expiration" value="<?= htmlspecialchars($annonce['date_expiration']) ?>" required>
    </div>
    <button type="submit" class="btn btn-warning">Modifier</button>
</form>
<?php
include '../includes/footer.php';
