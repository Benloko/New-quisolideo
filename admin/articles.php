<?php
include '../includes/header.php';
session_start();
if (!isset($_SESSION['admin'])) {
	header('Location: login.php');
	exit;
}
include '../includes/config.php';
echo '<h2>Gestion des articles</h2>';
echo '<p>Ajouter, modifier ou supprimer des articles pour le site.</p>';
echo '<a href="ajouter-article.php" class="btn btn-success mb-3">Ajouter un article</a>';

$stmt = $pdo->query('SELECT * FROM articles ORDER BY date_creation DESC');
echo '<table class="table table-bordered"><thead><tr><th>Titre</th><th>Date</th><th>Actions</th></tr></thead><tbody>';
while ($row = $stmt->fetch()) {
	echo '<tr>';
	echo '<td>' . htmlspecialchars($row['titre']) . '</td>';
	echo '<td>' . htmlspecialchars($row['date_creation']) . '</td>';
	echo '<td>';
	echo '<a href="modifier-article.php?id=' . $row['id'] . '" class="btn btn-warning btn-sm me-2">Modifier</a>';
	echo '<a href="supprimer-article.php?id=' . $row['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Supprimer cet article ?\')">Supprimer</a>';
	echo '</td>';
	echo '</tr>';
}
echo '</tbody></table>';
include '../includes/footer.php';
