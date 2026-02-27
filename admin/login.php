<?php
include '../includes/header.php';
include '../includes/config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    if ($username && $password) {
        $stmt = $pdo->prepare('SELECT * FROM admin_users WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['admin'] = $user['username'];
            header('Location: dashboard.php');
            exit;
        } else {
            echo '<div class="alert alert-danger">Identifiants incorrects.</div>';
        }
    } else {
        echo '<div class="alert alert-danger">Veuillez remplir tous les champs.</div>';
    }
}
?>
<h2>Connexion administrateur</h2>
<form method="post">
    <div class="mb-3">
        <label for="username" class="form-label">Nom d\'utilisateur</label>
        <input type="text" class="form-control" id="username" name="username" required>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Mot de passe</label>
        <input type="password" class="form-control" id="password" name="password" required>
    </div>
    <button type="submit" class="btn btn-success">Se connecter</button>
</form>
<?php
include '../includes/footer.php';
