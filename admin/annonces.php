<?php
include '../includes/header.php';
include '../includes/config.php';
echo '<h2>Gestion des annonces</h2>';
echo '<p>Ajouter, modifier ou supprimer des annonces.</p>';
echo '<a href="ajouter-annonce.php" class="btn btn-success mb-3">Ajouter une annonce</a>';

$stmt = $pdo->query('SELECT * FROM annonces ORDER BY date_creation DESC');
echo '<table class="table table-bordered"><thead><tr><th>Titre</th><th>Date création</th><th>Date expiration</th><th>Actions</th></tr></thead><tbody>';
while ($row = $stmt->fetch()) {
	echo '<tr>';
	echo '<td>' . htmlspecialchars($row['titre']) . '</td>';
	echo '<td>' . htmlspecialchars($row['date_creation']) . '</td>';
	echo '<td>' . htmlspecialchars($row['date_expiration']) . '</td>';
	echo '<td>';
	echo '<a href="modifier-annonce.php?id=' . $row['id'] . '" class="btn btn-warning btn-sm me-2">Modifier</a>';
	echo '<a href="supprimer-annonce.php?id=' . $row['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Supprimer cette annonce ?\')">Supprimer</a>';
	echo '</td>';
	echo '</tr>';
}
echo '</tbody></table>';
include '../includes/footer.php';
